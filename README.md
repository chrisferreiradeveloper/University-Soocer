# My Crazy University — Universidade Global Draft

**Slogan:** Do mundo para o jogo. Do jogo para a glória.

![Página inicial](docs/evidencias/00-inicio.png)

## Autor

- Christian Ferreira ([@chrisferreiradeveloper](https://github.com/chrisferreiradeveloper))

## Tema

Universidade fictícia que recruta jogadores de diversos países e os forma em cursos esportivos (Futebol de Campo, Futsal, E-Sports, Basquete e Vôlei).

A identidade visual usa azul, vermelho e branco, as cores do Paraná Clube, com um escudo próprio da universidade (`assets/img/escudo-ugd.svg`).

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

### Usando o XAMPP

O XAMPP pode rodar o sistema com o Supabase ou com o MySQL dele mesmo.

1. Clone o projeto dentro de `htdocs`:

```
cd C:\xampp\htdocs
git clone URL_DO_REPOSITORIO my-crazy-university
```

2. Escolha o banco no `.env`:
   - **Supabase:** use os mesmos dados da seção anterior. O PHP do XAMPP já traz o `pdo_pgsql`. Se aparecer `could not find driver`, habilite `extension=pdo_pgsql` no `php.ini` do XAMPP e reinicie o Apache.
   - **MySQL do XAMPP:** importe `sql/schema_mysql.sql` no phpMyAdmin (o script já cria o banco `ugd`) e use:

```
DB_DRIVER=mysql
DB_HOST=localhost
DB_PORT=3306
DB_NAME=ugd
DB_USER=root
DB_PASS=
```

3. Ligue o Apache (e o MySQL, se for usar o banco local) e acesse `http://localhost/my-crazy-university`.

## Documentação

Veja [docs/DOCUMENTACAO.md](docs/DOCUMENTACAO.md). Os prints dos testes estão em [docs/evidencias/](docs/evidencias/).
