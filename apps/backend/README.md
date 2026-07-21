# PSCA Member Management System

A member management system for the Senior Citizens Association, built with Laravel 12 and React 19.

## Database

This application uses **SQLite** as its database. No MySQL server is required. The database file is stored at `database/database.sqlite` and is automatically created when migrations run.

## Quick Start

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Windows Deployment

For standalone Windows deployment, see [DEPLOYMENT.md](DEPLOYMENT.md). Double-click `start.bat` to launch the application.

## Testing

```bash
php artisan test
```

The test suite uses an in-memory SQLite database.

## Migrating from MySQL

If you have existing MySQL data, use the migration command:

```bash
php artisan migrate:from-mysql \
    --mysql-host=127.0.0.1 \
    --mysql-database=your_database \
    --mysql-user=root \
    --mysql-password=your_password
```

## Commands

- `php artisan migrate` - Run database migrations
- `php artisan migrate:fresh` - Drop all tables and re-run migrations
- `php artisan db:seed` - Seed the database
- `php artisan test` - Run tests
- `php artisan migrate:from-mysql` - Migrate data from MySQL to SQLite

## Requirements

- PHP 8.3+ with extensions: pdo_sqlite, sqlite3, gd, mbstring, xml, dom
- Composer 2.x
- Node.js 22.x + npm 11.x (for frontend development only)
