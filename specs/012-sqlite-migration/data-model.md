# Data Model: SQLite Migration

## Overview

The data model does not change structurally. All existing entities (users, members, payments, benefits, benefit types, settings, backup logs, personal access tokens, cache, jobs, sessions) retain their existing schemas. This document covers SQLite-specific implementation considerations.

## SQLite Configuration

```php
// config/database.php — sqlite connection (existing, unchanged)
'sqlite' => [
    'driver' => 'sqlite',
    'url' => env('DB_URL'),
    'database' => env('DB_DATABASE', database_path('database.sqlite')),
    'prefix' => '',
    'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
    'busy_timeout' => null,
    'journal_mode' => null,
    'synchronous' => null,
    'transaction_mode' => 'DEFERRED',
],
```

### SQLite Pragma Recommendations

| Pragma | Recommended Value | Rationale |
|--------|------------------|-----------|
| `journal_mode` | `WAL` | Better concurrent read performance; write-ahead logging |
| `busy_timeout` | `5000` | Wait 5 seconds if database is locked before failing |
| `synchronous` | `NORMAL` | Good balance of safety and performance (2x faster than FULL) |
| `foreign_keys` | `ON` | Required for referential integrity; already enabled via config |

These should be set either in `config/database.php` or in the `AppServiceProvider::boot()` method:

```php
if (config('database.default') === 'sqlite') {
    DB::statement('PRAGMA journal_mode=WAL');
    DB::statement('PRAGMA busy_timeout=5000');
    DB::statement('PRAGMA synchronous=NORMAL');
}
```

## Migration Compatibility

All 15 existing migrations are SQLite-compatible as-is. No ENUM types, FULLTEXT indexes, or MySQL-specific SQL are used. The only raw SQL (`UPDATE members SET psca_number = member_number`) is portable.

## Backup Service Data Flow

### Backup (Create)

```
User clicks "Create Backup"
  → BackupService::create()
    → If SQLite (file-based):
      → Copy database/database.sqlite to storage/backups/backup_YYYYMMDD_HHMMSS.sqlite
      → Optionally also generate .sql dump via SQLite3::createBackup() or ".dump" command
    → Record BackupLog entry
    → Update last_backup_at setting
    → Return backup metadata
```

### Restore

```
User selects backup file and confirms
  → BackupService::restore()
    → If SQLite:
      → Close all DB connections
      → Replace database/database.sqlite with selected backup file
      → Reconnect
      → Run migrations to ensure schema is current (if restoring older backup)
    → Record BackupLog entry
    → Prompt user to reload
```

## Data Migration Script (MySQL → SQLite)

```
php artisan migrate:from-mysql --mysql-host=... --mysql-database=... --mysql-user=... --mysql-password=...
  → Connect to MySQL via PDO
  → Read all tables and schemas
  → Write SQLite-compatible CREATE TABLE statements
  → Export all rows as INSERT statements
  → Execute against SQLite database
  → Verify record counts match
```

This script only needs to run once during migration. It does not need to remain installed afterwards.
