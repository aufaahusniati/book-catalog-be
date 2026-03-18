# Book Catalog API

A Laravel-based REST API for managing books, authors, and publishers.

## Requirements

- PHP 8.3+
- Composer
- Node.js 18+ and npm
- A database engine supported by Laravel (MySQL)

## Run Locally

### 1. Install dependencies

```bash
composer install
npm install
```

### 2. Configure environment

Copy the example environment file and generate the app key:

```bash
copy .env.example .env
php artisan key:generate
```

Then update database settings in `.env` if needed (for example `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

### 3. Run migrations

```bash
php artisan migrate
```

### 4. Seed the database

```bash
php artisan db:seed
```

If your seeders are already wired in `DatabaseSeeder`, this will populate initial data.

### 5. Start the API server

```bash
php artisan serve
```

The API will be available at:

`http://127.0.0.1:8000`

## Optional Shortcuts

This project includes convenience Composer scripts:

```bash
composer setup
composer dev
```

- `composer setup`: installs dependencies, creates `.env`, generates app key, runs migrations, and builds frontend assets.
- `composer dev`: runs the Laravel server, queue listener, log tail, and Vite dev server concurrently.
