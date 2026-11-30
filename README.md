# Laravel Practice Projects

A collection of Laravel coursework and practice projects, organized by topic. The examples use Laravel 12, PHP 8.2+, Blade, Eloquent ORM, and (where included) Vue/Inertia and Vite.

## Projects

| Folder | Focus |
| --- | --- |
| `01-laravel-routing-pages` | Routes, named routes, controllers, and Blade pages |
| `02-blade-directives` | Blade conditionals, loops, and empty-state handling |
| `03-database-product-list` | Eloquent model, migration, and database-backed product listing |
| `04-eloquent-relationships` | One-to-one, one-to-many, and many-to-many relationships; migrations, factories, and seeders |

Each project has its own README with a short overview. The projects are independent Laravel applications; open the relevant folder before running Composer, Artisan, or npm commands.

## Requirements

- PHP 8.2 or newer with the extensions required by Laravel
- Composer
- Node.js and npm
- SQLite or MySQL/MariaDB (depending on the local `.env` configuration)

## Run a project locally

1. Open a terminal in the folder of the project you want to run.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create a local environment file from the example. On Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   On macOS/Linux:

   ```bash
   cp .env.example .env
   ```

4. Generate an application key:

   ```bash
   php artisan key:generate
   ```

5. Configure the database in `.env`. For SQLite, create the file if it does not exist:

   ```powershell
   New-Item database/database.sqlite -ItemType File
   ```

   Then run migrations (and the sample seeder where appropriate):

   ```bash
   php artisan migrate --seed
   ```

6. Install front-end dependencies and start Vite:

   ```bash
   npm install
   npm run dev
   ```

7. In another terminal, start Laravel:

   ```bash
   php artisan serve
   ```

If you use MySQL/MariaDB instead of SQLite, set the database host, port, database name, username, and password in the local `.env` before running migrations. Do not commit that `.env` file.

## Repository hygiene

Dependency folders (`vendor`, `node_modules`), generated Vite output, local database files, cache/log files, and real `.env` files are intentionally excluded. Use `composer install` and `npm install` to restore dependencies after cloning.
