# Documentação Sistêmica — Universidade Global Draft

## 1. Documentação da aplicação

### 1.1 Objetivo e funcionalidades

O sistema administra uma universidade fictícia que recruta jogadores de vários países. Resolve o problema de controlar quem foi recrutado, de onde vem, em qual curso está e em que estágio (em teste, ativo ou desligado), respeitando o limite de vagas de cada curso.

Funcionalidades: páginas inicial e institucional, CRUD de jogadores, CRUD de modalidades, busca com LIKE, filtros, ordenação, paginação, validações e confirmação de exclusão.

### 1.2 Organização dos arquivos

| Arquivo | Responsabilidade |
|---|---|
| `config/database.php` | Lê o `.env` e cria a conexão PDO (singleton) |
| `includes/funcoes.php` | `e()` (htmlspecialchars), flash messages, paginação, `vincular()`, `validarJogador()` e `validarModalidade()` |
| `includes/header.php` / `footer.php` | Layout e menu em abas |
| `index.php` / `instituicao.php` | Páginas institucionais |
| `jogadores/index.php` | Listagem com busca, filtros, ordenação e paginação |
| `jogadores/criar.php` / `editar.php` / `excluir.php` | INSERT, UPDATE e DELETE de jogadores |
| `jogadores/_form.php` | Formulário reaproveitado por criar e editar |
| `modalidades/*` | Mesmo conjunto de arquivos para modalidades |
| `sql/schema.sql` | Criação das tabelas e dados iniciais |

### 1.3 Funcionamento dos CRUDs

- **Create**: `criar.php` exibe o formulário (GET). No envio (POST) valida os dados e, se corretos, executa o INSERT e redireciona para a listagem com mensagem de sucesso.
- **Read**: `index.php` monta a consulta dinamicamente conforme busca, filtros, ordenação e página.
- **Update**: `editar.php?id=N` busca o registro pelo ID, preenche o formulário, valida as alterações e executa o UPDATE.
- **Delete**: `excluir.php?id=N` mostra uma tela de confirmação. Somente o POST confirmado executa o DELETE.

### 1.4 Envio dos dados

Os formulários usam `method="post"` e os campos chegam ao PHP em `$_POST`. Os filtros da listagem usam `method="get"`, e os valores chegam em `$_GET`, o que permite compartilhar e manter a URL com os filtros.

### 1.5 Validações

Executadas em `validarJogador()` e `validarModalidade()` antes de qualquer gravação:

- campos obrigatórios e tamanho mínimo/máximo (`mb_strlen`);
- e-mail com `filter_var(FILTER_VALIDATE_EMAIL)`;
- números com `filter_var(FILTER_VALIDATE_INT)` e faixa permitida;
- status dentro da lista permitida;
- existência de país e modalidade no banco;
- unicidade de e-mail e nome de modalidade;
- regras de negócio (seção 3).

Se houver erros, nada é gravado, os dados digitados são mantidos e as mensagens aparecem no topo do formulário.

### 1.6 PDO e banco

`conectar()` cria o objeto `PDO` com `ERRMODE_EXCEPTION`, `FETCH_ASSOC` e `EMULATE_PREPARES = false` (prepared statements nativos). Toda consulta com dado externo usa `prepare()`, `bindValue()` e `execute()`. O valor nunca é concatenado ao SQL. A única parte dinâmica do SQL é a cláusula `ORDER BY`, escolhida a partir de uma lista fixa (whitelist).

Para ser usado com o Supabase, o DSN é `pgsql:`; para MySQL basta trocar `DB_DRIVER` no `.env`. O restante do código é idêntico.

### 1.7 Pesquisa, filtros, ordenação e paginação

- **Pesquisa**: `LOWER(coluna) LIKE LOWER(:busca)` com `%termo%`, então basta digitar parte do nome ou e-mail.
- **Filtros**: país, modalidade e status (condições `AND` adicionadas apenas quando preenchidas).
- **Ordenação**: mais recente, mais antigo, nome A-Z, nome Z-A e maior nível.
- **Paginação**: 8 registros por página com `LIMIT :limite OFFSET :offset`. Um `COUNT(*)` com os mesmos filtros calcula o total de páginas. Os links de página usam `http_build_query` sobre `$_GET`, preservando busca, filtros e ordenação.

### 1.8 Fluxograma do caminho dos dados

```mermaid
flowchart TD
    A[Usuário preenche o formulário] --> B[Navegador envia POST]
    B --> C[PHP recebe em $_POST]
    C --> D[trim e normalização dos campos]
    D --> E{Validação<br/>validarJogador}
    E -- Inválido --> F[Reexibe formulário<br/>com mensagens de erro]
    F --> A
    E -- Válido --> G[conectar - PDO]
    G --> H[prepare com placeholders]
    H --> I[bindValue dos valores]
    I --> J[execute]
    J --> K{Banco aceitou?<br/>PK, FK, UNIQUE, CHECK}
    K -- Não --> F
    K -- Sim --> L[Dados gravados no banco]
    L --> M[flash de sucesso<br/>+ redirect para a listagem]
    M --> N[SELECT com LIKE, filtros,<br/>ORDER BY, LIMIT e OFFSET]
    N --> O[HTML com htmlspecialchars]
```

## 2. Modelagem do banco de dados

### 2.1 Modelo lógico

```mermaid
erDiagram
    PAISES ||--o{ JOGADORES : "origina"
    MODALIDADES ||--o{ JOGADORES : "recebe"
    PAISES {
        int id PK
        varchar nome
        char sigla
        varchar continente
    }
    MODALIDADES {
        int id PK
        varchar nome
        varchar descricao
        int vagas
    }
    JOGADORES {
        int id PK
        varchar nome
        varchar email
        smallint idade
        smallint nivel
        varchar status
        int pais_id FK
        int modalidade_id FK
        timestamp criado_em
    }
```

### 2.2 Chaves e cardinalidades

- **PK**: `paises.id`, `modalidades.id`, `jogadores.id`.
- **FK**: `jogadores.pais_id → paises.id` e `jogadores.modalidade_id → modalidades.id`.
- **Cardinalidades**: um país tem 0 ou N jogadores (1:N). Uma modalidade tem 0 ou N jogadores (1:N). Cada jogador pertence a exatamente 1 país e 1 modalidade.

### 2.3 Dicionário de dados

**paises**

| Campo | Tipo | Descrição |
|---|---|---|
| id | SERIAL, PK (no MySQL: INT AUTO_INCREMENT) | Identificador |
| nome | VARCHAR(60), UNIQUE, NOT NULL | Nome do país |
| sigla | CHAR(2), UNIQUE, NOT NULL | Código do país |
| continente | VARCHAR(30), NOT NULL | Continente |

**modalidades**

| Campo | Tipo | Descrição |
|---|---|---|
| id | SERIAL, PK | Identificador |
| nome | VARCHAR(60), UNIQUE, NOT NULL | Nome do curso esportivo |
| descricao | VARCHAR(255), NOT NULL | Descrição |
| vagas | INT, CHECK 1–500 | Limite de vagas |

**jogadores**

| Campo | Tipo | Descrição |
|---|---|---|
| id | SERIAL, PK | Identificador |
| nome | VARCHAR(100), NOT NULL | Nome completo |
| email | VARCHAR(120), UNIQUE, NOT NULL | E-mail institucional |
| idade | SMALLINT, CHECK 16–40 | Idade |
| nivel | SMALLINT, CHECK 1–100 | Nível técnico |
| status | VARCHAR(12), CHECK | `em_teste`, `ativo` ou `desligado` |
| pais_id | INT, FK, NOT NULL | País de origem |
| modalidade_id | INT, FK, NOT NULL | Curso do jogador |
| criado_em | TIMESTAMP, DEFAULT NOW() | Data de recrutamento |

### 2.4 Perguntas

**Por que as tabelas foram estruturadas assim?**
País e modalidade são entidades independentes que se repetem em muitos jogadores. Separá-las evita repetir texto (normalização), facilita filtros e permite mudar o nome de um país ou curso em um único lugar.

**Como o banco evita informações inconsistentes?**
Com PK, FK, `NOT NULL`, `UNIQUE` (e-mail e nomes), `CHECK` (idade, nível, status, vagas e a regra de nível para jogadores em teste) e índices nas FKs. Mesmo que a validação do PHP falhe, o banco recusa dados inválidos.

**O que acontece quando um registro relacionado é excluído?**
As FKs usam `ON DELETE RESTRICT`. Tentar excluir um país ou modalidade que possui jogadores é bloqueado. No sistema, a tela de exclusão de modalidade avisa o motivo e impede a ação. Excluir um jogador não afeta país nem modalidade.

**Quais melhorias poderiam ser feitas?**
Criar tabela de `usuarios` com login, tabela de `treinadores`, tabela `matriculas` (histórico do jogador por semestre), `status` como tabela própria, soft delete (`excluido_em`) em vez de exclusão física e uma tabela de auditoria.

## 3. Regras de negócio

**RN1 — Idade de ingresso entre 16 e 40 anos**
- Justificativa: a universidade recruta atletas em idade competitiva.
- Envolvidos: `includes/funcoes.php` (`validarJogador`), tabela `jogadores` (CHECK).
- Aplicação: `filter_var` com `min_range` e `max_range`, e CHECK no banco.
- Verificação: cadastrar um jogador com idade 15 ou 41 e observar a mensagem de erro.
- Evidência: teste 6 (`evidencias/teste6.png`, idade 99).

**RN2 — E-mail único por jogador**
- Justificativa: o e-mail identifica o recruta e impede cadastro duplicado.
- Envolvidos: `validarJogador`, `jogadores.email` (UNIQUE).
- Aplicação: `SELECT COUNT(*)` antes de gravar (ignorando o próprio ID na edição) e UNIQUE no banco.
- Verificação: cadastrar um jogador com o e-mail de outro. A comparação ignora maiúsculas (`LUCAS.ALMEIDA@ugd.edu` também é recusado).
- Evidência: `evidencias/rn2-email-duplicado.png`.

**RN3 — Jogador em teste tem nível máximo 70**
- Justificativa: apenas jogadores efetivados (ativos) podem ter nível de elite.
- Envolvidos: `validarJogador`, constraint `ck_teste_nivel`.
- Aplicação: se `status = em_teste` e `nivel > 70`, o cadastro/edição é recusado.
- Verificação: cadastrar jogador em teste com nível 85. Depois mudar o status para ativo e salvar.
- Evidência: `evidencias/rn3-teste-nivel.png` (recusado) e teste 3 (em teste → ativo com nível 85, aceito).

**RN4 — Modalidade respeita o limite de vagas**
- Justificativa: treino de qualidade exige turmas limitadas.
- Envolvidos: `validarJogador`, `validarModalidade`, tabelas `modalidades.vagas` e `jogadores`.
- Aplicação: conta jogadores não desligados da modalidade e recusa quando atinge `vagas`. Não é possível reduzir as vagas abaixo do número de ocupadas.
- Verificação: editar "Futebol de Campo" (5 vagas ocupadas) e tentar salvar 3 vagas, que é recusado. Depois criar uma modalidade com 1 vaga, recrutar um jogador nela e tentar recrutar um segundo, que é recusado. Jogadores desligados não ocupam vaga.
- Evidência: `evidencias/rn4-reduzir-vagas.png` e `evidencias/rn4-sem-vagas.png`.

**RN5 — Modalidade com jogadores não pode ser excluída**
- Justificativa: evita jogadores sem curso.
- Envolvidos: `modalidades/excluir.php`, FK `ON DELETE RESTRICT`.
- Aplicação: o PHP conta os jogadores vinculados e bloqueia. A FK garante a mesma regra no banco.
- Verificação: tentar excluir "Futebol de Campo" e depois criar uma modalidade nova sem jogadores e excluí-la.
- Evidência: `evidencias/rn5-modalidade-com-jogadores.png` e `evidencias/rn5-modalidade-sem-jogadores-confirmacao.png`.

## 4. Testes e auditoria

**Ambiente.** XAMPP (Apache + PHP 8.2 com `pdo_pgsql`) conectado ao banco do Supabase. Os testes foram executados no navegador (Chromium), e cada passo conferiu a mensagem esperada na tela antes do print. Os registros criados pelos testes foram excluídos no final, e o banco voltou a ter 20 jogadores, 5 modalidades e 16 países.

| # | Teste | Resultado esperado | Resultado obtido | Evidência |
|---|---|---|---|---|
| 1 | **Cadastro 1**: jogador válido (Bruno Teixeira, bruno.teixeira@ugd.edu, 22 anos, nível 60, em teste, Brasil, Futsal) | Registro gravado e mensagem "Jogador recrutado com sucesso!" | ✅ Mensagem exibida e jogador encontrado na busca "bruno" | `evidencias/teste1-form.png`, `evidencias/teste1.png` |
| 2 | **Cadastro 2**: modalidade válida ("Rugby", 10 vagas) | Modalidade aparece na listagem | ✅ "Modalidade cadastrada com sucesso!" e Rugby na lista com 0 / 10 vagas | `evidencias/teste2-form.png`, `evidencias/teste2.png` |
| 3 | **Edição**: Bruno de "em teste" nível 60 para "ativo" nível 85 | Formulário vem preenchido, UPDATE executado e novo valor na listagem | ✅ "Jogador atualizado com sucesso!", status Ativo e nível 85 | `evidencias/teste3-form.png`, `evidencias/teste3.png` |
| 4 | **Exclusão**: excluir o jogador do teste 1 | Tela de confirmação e, após confirmar, registro some da listagem | ✅ Confirmação exibida, "Jogador excluído com sucesso." e busca "bruno" vazia | `evidencias/teste4-confirmacao.png`, `evidencias/teste4.png` |
| 5 | **Pesquisa e paginação**: buscar "an"; depois filtrar status ativo, ordenar por maior nível e ir para a página 2 | 3 jogadores com "an" no nome ou e-mail; 13 ativos em 2 páginas, com filtro e ordem mantidos na página 2 | ✅ "3 jogador(es) encontrado(s)"; "13 jogador(es) · página 2 de 2" com os 5 de menor nível | `evidencias/teste5-busca.png`, `evidencias/teste5.png` |
| 6 | **Dados inválidos**: nome "Al", e-mail "abc", idade 99, nível 0, sem país e sem modalidade | Nada é gravado e todas as mensagens de erro aparecem | ✅ Seis mensagens no topo do formulário e nenhum INSERT | `evidencias/teste6.png` |

| Teste 1 | Teste 3 | Teste 5 | Teste 6 |
|---|---|---|---|
| ![T1](evidencias/teste1.png) | ![T3](evidencias/teste3.png) | ![T5](evidencias/teste5.png) | ![T6](evidencias/teste6.png) |

### Desafio: possível falha do sistema

**Falha:** não há proteção contra CSRF nem autenticação. Qualquer pessoa com acesso ao site pode editar ou excluir registros, e um site externo poderia induzir um usuário a enviar um POST para `excluir.php`.
**Consequência:** perda ou adulteração de dados.
**Prova.** Os comandos abaixo foram executados de fora do sistema, sem abrir nenhuma página e sem login nem token:

```
$ curl --data "nome=Teste+Externo&email=teste.externo@ugd.edu&idade=20&nivel=50&status=em_teste&pais_id=1&modalidade_id=2" http://localhost/my-crazy-university/jogadores/criar.php
HTTP 302 -> jogadores/index.php        (jogador criado, id 23)

$ curl --data "id=23" http://localhost/my-crazy-university/jogadores/excluir.php
HTTP 302 -> jogadores/index.php        (jogador excluído)
```

Qualquer página na internet pode fazer o navegador de quem está com o sistema aberto enviar esse mesmo POST.

**Solução:** criar login com sessão e papéis (administrador/consulta) e gerar um token CSRF por sessão, inserido como campo oculto nos formulários e conferido no POST. Outra falha possível é a corrida entre duas pessoas cadastrando na última vaga ao mesmo tempo. A solução seria usar transação com `SELECT ... FOR UPDATE` na modalidade.

## 5. Análise crítica

**Funcionalidade mais complexa:** a listagem de jogadores, por combinar busca com LIKE, três filtros, ordenação e paginação com `LIMIT/OFFSET`, preservando tudo na URL e montando o SQL dinamicamente sem perder a segurança dos prepared statements.

**Maior risco de inconsistência:** a regra de vagas é verificada no PHP, e não no banco. Dois cadastros simultâneos podem passar pela verificação ao mesmo tempo e exceder o limite.

**Por que PDO e prepared statements:** o PDO oferece uma interface única para vários bancos (aqui, a troca entre Supabase/PostgreSQL e MySQL só exigiu mudar o DSN). Os prepared statements separam o SQL dos dados, impedindo SQL Injection e tratando tipos corretamente.

**O que mudaria na arquitetura:** separaria o acesso a dados em classes (por exemplo `JogadorRepository`), usaria um front controller com rotas e templates, e moveria as regras de negócio para uma camada de serviço, reduzindo a repetição entre as páginas.

**Nova funcionalidade:** tabela `partidas` e tabela `escalacoes` (N:N entre jogadores e partidas), com resultado e desempenho. O banco ganharia duas tabelas e FKs para `jogadores`, permitindo ranking por desempenho e histórico do atleta.
