# Replay

Replay is a demonstration catalogue for books, music and games. It began as a software engineering module project. It uses Laravel 12, Blade, SQLite, Tailwind and Vite. The 24 sample titles and covers are fictional. Checkout and payments are disabled.

## Local setup

Use PHP 8.2 or newer with PDO SQLite, Composer and Node 22.12 or newer in the Node 22 series. From a fresh checkout in Laragon's command prompt, run the following commands. Keep any existing environment file, application key and database.

```bat
composer install
if not exist .env copy .env.example .env
if not exist database\database.sqlite type nul > database\database.sqlite
```

For a new installation with an empty APP_KEY, run `php artisan key:generate` once. Check that your environment points to a local demo database. Do not set DB_URL to a shared database.

```bat
php artisan migrate
php artisan db:seed
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Skip the storage link if it already exists. Seeding adds missing examples by title and creator. It preserves prices and covers for matching records. Renaming or removing an example makes it eligible to be added on the next seed. The sample data includes no staff accounts. Inventory requires a verified administrator. Keep elevated permissions out of registration forms.

## Checks

```bat
php artisan config:clear
composer validate --strict
composer audit --locked
npm audit
npm run build
php artisan test
```

Tests use in-memory SQLite. A guard checks the resolved connection before database refresh. If the guard stops a test, check the cached configuration and PHPUnit settings. Never reset a populated database to make tests pass. Test mail uses the array transport, and the local example logs mail. Keep local logs, environment files, uploaded files and database contents private.

On Linux CI, run `bash scripts/check.sh` from an isolated checkout. Use PHP 8.3 with SQLite and Node 22. The script never seeds or migrates a persistent database.
