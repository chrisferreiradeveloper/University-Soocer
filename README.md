# My Crazy University — Universidade Global Draft

**Slogan:** Do mundo para o jogo. Do jogo para a glória.

## Integrantes

- Seu Nome Aqui

## Tema

Universidade fictícia que recruta jogadores de diversos países e os forma em cursos esportivos (Futebol de Campo, Futsal, E-Sports, Basquete e Vôlei).

## Descrição do sistema

Aplicação web com abas (Início, Instituição, Jogadores e Modalidades) e dois CRUDs completos:

- **Jogadores**: cadastro, consulta com busca por nome/e-mail (LIKE), filtros por país, modalidade e status, ordenação, paginação, edição e exclusão com confirmação.
- **Modalidades**: cadastro, consulta com busca (LIKE), ordenação, paginação, edição e exclusão com confirmação.

## Tecnologias

- PHP 8+ com PDO
- Supabase (PostgreSQL em nuvem) — também funciona com MySQL (ver abaixo)
- HTML e CSS

## Estrutura

```
config/database.php      conexão PDO
includes/funcoes.php     funções, validações e paginação
includes/header.php      cabeçalho e menu em abas
includes/footer.php      rodapé
jogadores/               CRUD de jogadores
modalidades/             CRUD de modalidades
assets/css/style.css     identidade visual
sql/schema.sql           script do banco (PostgreSQL / Supabase)
sql/schema_mysql.sql     script do banco (MySQL)
docs/DOCUMENTACAO.md     documentação sistêmica
index.php                página inicial
instituicao.php          página institucional
```

## Como criar o banco (Supabase)

1. Crie uma conta em https://supabase.com e um novo projeto (anote a senha do banco).
2. No painel, abra **SQL Editor**, cole o conteúdo de `sql/schema.sql` e clique em **Run**.
3. Abra **Connect** (topo da página) e copie os dados do **Session pooler** (host, porta, usuário, banco). Use o pooler porque a conexão direta do Supabase usa apenas IPv6 e pode falhar em algumas redes.

## Como configurar a conexão

1. Copie `.env.example` para `.env`.
2. Preencha:

```
DB_DRIVER=pgsql
DB_HOST=host-do-session-pooler
DB_PORT=5432
DB_NAME=postgres
DB_USER=postgres.SEU_PROJECT_REF
DB_PASS=sua_senha
```

O arquivo `.env` não é enviado ao GitHub (está no `.gitignore`).

## Como executar

Requisitos: PHP 8.0 ou superior com a extensão `pdo_pgsql` habilitada.

```
git clone URL_DO_REPOSITORIO
cd my-crazy-university
php -S localhost:8000
```

Acesse http://localhost:8000.

Se o PHP reclamar de `could not find driver`, abra o `php.ini` e remova o `;` da linha `extension=pdo_pgsql` (e `extension=pgsql`), depois reinicie o servidor.

### Usando MySQL (XAMPP)

1. Crie um banco `ugd` no phpMyAdmin e importe `sql/schema_mysql.sql`.
2. No `.env`:

```
DB_DRIVER=mysql
DB_HOST=localhost
DB_PORT=3306
DB_NAME=ugd
DB_USER=root
DB_PASS=
```

3. Copie a pasta do projeto para `htdocs` e acesse `http://localhost/my-crazy-university`.

## Documentação

Veja [docs/DOCUMENTACAO.md](docs/DOCUMENTACAO.md).
