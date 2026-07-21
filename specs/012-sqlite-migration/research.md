# Research: SQLite Migration

## Scope Assessment

### Migration Files — GREEN (No Changes Needed)

All 15 migration files use only portable Laravel schema builder calls (`$table->id()`, `string()`, `integer()`, `timestamps()`, `foreignId()->constrained()`, etc.). No MySQL-specific features found:

- No `ENUM` types (status/role fields use `string()`)
- No `FULLTEXT` indexes
- No `ENGINE=InnoDB` specifications
- No MySQL-specific SQL functions (`DATE_FORMAT`, `UNIX_TIMESTAMP`, `NOW()`)
- The one `DB::statement()` call (`UPDATE members SET psca_number = member_number`) is standard portable SQL
- Three `.after('column')` modifiers exist — MySQL-only, but Laravel silently ignores them on other drivers

**Decision**: No migration changes needed. Run `php artisan migrate` on SQLite directly.

### Database Configuration — GREEN (Already SQLite-First)

- `config/database.php` default: `env('DB_CONNECTION', 'sqlite')` — already SQLite
- `database/database.sqlite` auto-created by first migration
- Foreign key constraints enabled by default: `'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true)`
- `.env.example` already sets `DB_CONNECTION=sqlite` with MySQL credentials commented out

**Decision**: No config changes needed.

### Application Code — GREEN (Portable)

- `DB::raw()` usage limited to `SUM(amount)` — standard SQL aggregate, supported in SQLite
- `whereMonth()` / `whereYear()` used in DashboardService and ReportService — Laravel auto-translates for SQLite
- No MySQL-specific raw SQL in any controller or service

**Decision**: No application code changes needed.

### Backup/Restore Service — RED (Major Rewrite Needed)

`app/Services/BackupService.php` is heavily MySQL-specific:

| Method | Issue |
|--------|-------|
| `create()` SQLite path | Uses `file_get_contents()` to copy the SQLite file — this is acceptable for file-based databases |
| `create()` MySQL path | Uses `mysqldump` CLI or `dumpMysqlPhp()` with raw MySQL SQL (`SHOW TABLES`, `SHOW CREATE TABLE`, `SHOW COLUMNS`) |
| `dumpMysqlPhp()` | Raw MySQL `SHOW TABLES`, backtick quoting, `SET foreign_key_checks` |
| `restore()` | **Throws exception for SQLite**: "Restore is not supported in test environment." |
| `restoreViaCli()` | Invokes `mysql` CLI binary with MySQL connection args |
| `restoreViaPhp()` | MySQL syntax: `` DROP TABLE IF EXISTS `table` ``, `` SET foreign_key_checks = 0/1 `` |
| `findMysqldump()` | Searches hardcoded MySQL installation paths |
| `findMysql()` | Searches hardcoded MySQL installation paths |

**Strategy for SQLite Backup**:
1. **File-based backup** (current `create()` SQLite path): Copy the `.sqlite` file — simple and reliable. Acceptable for standalone deployment.
2. **SQL dump backup**: Use `SQLite3` PHP extension's `->backup()` or execute `.dump` via `DB::statement()` to generate a portable SQL file.
3. **Restore**: Close the connection, replace the `.sqlite` file, reopen. Or execute the `.dump` output via `DB::unprepared()`.
4. **Alternative**: Use SQLite's `VACUUM INTO 'backup.sqlite'` for an atomic online backup (SQLite 3.27+).

**Decision**: Rewrite `BackupService.php` to use SQLite-native backup strategies. Remove all MySQL-specific code.

### Windows Deployment

- PHP's built-in server (`php artisan serve`) is sufficient for standalone deployment
- React frontend is bundled via `vite build` into `dist/` — copy to Laravel's `public/` directory
- `start.bat` runs: `php artisan serve --host=localhost --port=8000`
- Runtime dependencies: PHP 8.3+ with SQLite3, GD, MBString, DOM (for PDF), XML extensions

**Alternatives considered**:
- Using `public/.htaccess` with PHP built-in server routing (not needed — `php artisan serve` handles this)
- Using Laravel Octane (overkill for standalone single-user deployment)

## Design Decisions

| Decision | Choice | Rationale |
|----------|--------|-----------|
| Backup strategy | Native SQLite `.sqlite` file copy + `.dump` SQL export | Simple, reliable, no external tools needed |
| Restore strategy | Replace `.sqlite` file + `DB::reconnect()` | File-level restore is atomic with proper locking |
| Data migration script | PHP Artisan command using raw PDO | No MySQL extension needed on target machine; script connects to remote MySQL and writes SQLite |
| Session driver | `database` (unchanged) | Already works with SQLite |
| Queue driver | `database` (unchanged) | Acceptable for single-user/small-team use |
| Cache store | `database` (unchanged) | Acceptable for standalone deployment |
