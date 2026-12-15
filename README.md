# PHP 8.5 knowledge base (sample)

Small **projects + articles** site with a **minimal admin CRUD** area. No framework and **zero runtime Composer dependencies** — same patterns as the router/controllers exercise (Kernel, declarative routes, DI container, plain PHP views, PDO).

## Setup

```bash
cd php_85_knowledge_base
composer install
cp .env.example .env
php bin/console db:migrate
php bin/console db:seed
php -S localhost:8080 -t public
```

Open [http://localhost:8080](http://localhost:8080).

### Admin

- URL: `/admin` (redirects to `/admin/login` when not signed in)
- Sign in at `/admin/login` with **username + password**, or register a new account on the same page
- Seeded account after `db:seed`: username **`admin`**, password **`admin`**
- `ADMIN_PASSWORD_HASH` in `.env` is an optional fallback when the password matches that hash (legacy single-password login); primary auth uses the `admin_users` table
- Generate a bcrypt hash: `php -r 'echo password_hash("your-password", PASSWORD_BCRYPT), PHP_EOL;'`

If you already have a database from before `admin_users` existed, run `php bin/console db:migrate` again, then apply the admin user row from `database/<driver>/seed.sql` or register via the UI.

## Layout

```
public/       Web entry
config/       routes.php, services.php
.env          Local settings (see .env.example)
database/     Per-driver schema + seed (sqlite/, mysql/, pgsql/)
src/          Domain, Application, Http, Infrastructure, Kernel
templates/    layouts, public pages, admin forms
tests/        Unit, Integration, Functional
```

## Features

- Public: home, project index/detail, published articles only
- Admin: session login, CSRF on POST, create/edit projects and articles (publish toggle)
- SQLite by default (`var/knowledge.db`); switch to MySQL or PostgreSQL via `DB_DRIVER` in `.env`
- Structured logging to `var/log/app.log` (see `LOG_LEVEL`, `LOG_PATH`, `LOG_DISABLED` in `.env.example`)

### Database drivers

Set `DB_DRIVER` to `sqlite`, `mysql`, or `pgsql`. Migrations and seeds load from `database/{driver}/` via `php bin/console db:migrate` and `db:seed`.

| Driver   | PHP extension | Typical env vars |
|----------|---------------|------------------|
| sqlite   | `pdo_sqlite`  | `DB_PATH` (file path or `:memory:`) |
| mysql    | `pdo_mysql`   | `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` |
| pgsql    | `pdo_pgsql`   | same as MySQL (default port 5432) |

Create the empty database once on the server (e.g. `createdb knowledge` for PostgreSQL, `CREATE DATABASE knowledge` for MySQL), then run migrate and seed.

## Tests

```bash
vendor/bin/phpunit
```

Optional PostgreSQL integration test (requires a reachable DB and `pdo_pgsql`):

```bash
RUN_PGSQL_TESTS=1 DB_NAME=knowledge_test vendor/bin/phpunit --filter PgsqlMigrationTest
```