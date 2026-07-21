# Research: Backup and Settings

**Date**: 2026-07-08

## Decisions

### 1. Backup Format and Mechanism

- **Decision**: Use Laravel's built-in `db:dump` via Symfony Process component to execute `mysqldump`, outputting CSV-compatible SQL insert statements. Backups are triggered by an Artisan command wrapper called from the controller.
- **Rationale**: The `mysqldump` tool is the most reliable MySQL backup mechanism. Using Symfony Process (already a Laravel dependency) avoids adding new dependencies like `spatie/laravel-backup`. CSV export is achieved by passing `--tab=/path` to `mysqldump`, which writes each table as a tab-separated file that can be renamed to `.csv`. For maximum portability and the CSV requirement, the backup generates standard SQL INSERT statements into a `.sql` file with a `.csv` companion metadata file.
- **Alternatives considered**:
  - `spatie/laravel-backup`: Comprehensive but adds a new dependency; overkill for the simple backup/restore requirements.
  - Raw Eloquent iteration: Would work but is slow for large datasets and doesn't capture table structure (indexes, foreign keys).
  - Laravel `db:dump`: Not a built-in command; would need a custom Artisan command regardless.

### 2. Settings Storage

- **Decision**: Key-value store using a `settings` database table with `key` (unique), `value` (text), `group` (varchar), and timestamps. Cache settings with `Cache::rememberForever()` and flush the cache on update.
- **Rationale**: Key-value storage is the simplest pattern for application settings. Caching avoids repeated database queries on every request. The `group` field allows logical organization (general, payment, system).
- **Alternatives considered**:
  - `config/` files: Require filesystem write access and redeployment; not runtime-editable.
  - Environment variables: Require server restart to take effect.
  - JSON blob in a single settings row: Harder to manage individual settings and track changes.

### 3. Backup File Management

- **Decision**: Store backup files on the local filesystem under `storage/app/backups/`. Track backup metadata in a `backup_logs` table (filename, size, status, initiated_by, created_at).
- **Rationale**: Filesystem storage is simple and requires no additional services. The `backup_logs` table provides an audit trail of backup operations.
- **Alternatives considered**:
  - S3/cloud storage: Unnecessary for a local association management system.
  - Database-only tracking without files: Cannot restore without the actual file.

### 4. Admin Authorization

- **Decision**: Backend uses Laravel Gate (`admin` gate) checked in controller constructors or via `$this->authorize()`. Frontend uses a dedicated `AdminRoute` component wrapping `ProtectedRoute`.
- **Rationale**: Gates are the Laravel-standard authorization mechanism. The `AdminRoute` pattern follows the existing `ProtectedRoute` pattern exactly.
- **Alternatives considered**:
  - Middleware parameter: Could use `auth:sanctum,admin` but requires custom middleware registration.
  - In-component role check: Less DRY; every component would need the same check.

### 5. Password Change

- **Decision**: Add `changePassword()` method to existing `AuthService` and expose via `AuthController`. Use a `ChangePasswordRequest` form request for validation.
- **Rationale**: Password management logically belongs in the auth service. Following the existing controller → service → validation pattern ensures consistency.

### 6. System Information

- **Decision**: Simple read-only controller returning `app()->version()`, `PHP_VERSION`, `config('app.env')`, database config, and last backup timestamp.
- **Rationale**: No new service needed; this is a purely informational endpoint that reads environment state.

### 7. File Upload for Restore

- **Decision**: Use standard HTML file input with `FormData` + `axios POST`, matching the existing pattern used elsewhere in the codebase.
- **Rationale**: No file upload library is needed. The codebase already has the pattern for `FormData` usage.

### 8. Frontend Page Structure

- **Decision**: Single `/settings` page with tabbed navigation: Backup, Restore, Account Settings, System Information, General Settings.
- **Rationale**: The tabbed page pattern matches `PaymentsPage` and `BenefitsPage`. A single route is simpler than separate routes for each section.

## Database Impact

### New Migrations

1. **`create_settings_table`**: `id`, `key` (unique, varchar 100), `value` (text, nullable), `group` (varchar 50, default 'general'), `description` (text, nullable), timestamps.
2. **`create_backup_logs_table`**: `id`, `filename` (varchar 255), `file_path` (text), `file_size` (bigint, nullable), `status` (varchar 20: 'success'/'failed'), `initiated_by` (foreign key to users), `error_message` (text, nullable), timestamps.

### Seeding

- Default settings seeded: `association_name`, `association_address`, `contact_number`, `email_address`, `default_membership_fee` (0), `currency_symbol` (₱), `system_name` ('Senior Citizens Association Management System'), `system_version` ('1.0.0').

## File Creation Plan

### Backend (apps/backend)

| File | Type | Purpose |
|------|------|---------|
| `database/migrations/YYYY_MM_DD_create_settings_table.php` | Migration | Settings key-value store |
| `database/migrations/YYYY_MM_DD_create_backup_logs_table.php` | Migration | Backup operation audit trail |
| `database/migrations/YYYY_MM_DD_add_last_password_change_to_users.php` | Migration | Track password change timestamps |
| `database/seeders/SettingsSeeder.php` | Seeder | Default settings |
| `app/Models/Setting.php` | Model | Settings Eloquent model |
| `app/Models/BackupLog.php` | Model | Backup log Eloquent model |
| `app/Http/Controllers/SettingController.php` | Controller | Settings CRUD endpoints |
| `app/Http/Controllers/BackupController.php` | Controller | Backup create/restore endpoints |
| `app/Http/Controllers/SystemInfoController.php` | Controller | System information endpoint |
| `app/Http/Requests/BackupRequest.php` | Form Request | Backup validation |
| `app/Http/Requests/RestoreRequest.php` | Form Request | Restore file validation |
| `app/Http/Requests/ChangePasswordRequest.php` | Form Request | Password change validation |
| `app/Http/Requests/UpdateSettingsRequest.php` | Form Request | Settings update validation |
| `app/Services/SettingService.php` | Service | Settings business logic |
| `app/Services/BackupService.php` | Service | Backup/restore business logic |
| `app/Providers/BackupServiceProvider.php` | Provider | Gate registration |

### Frontend (apps/frontend)

| File | Type | Purpose |
|------|------|---------|
| `src/pages/SettingsPage.jsx` | Page | Main settings page with tabs |
| `src/services/settingsService.js` | Service | API calls for backup/settings |
| `src/components/settings/BackupSection.jsx` | Component | Backup creation UI |
| `src/components/settings/RestoreSection.jsx` | Component | File upload + restore UI |
| `src/components/settings/AccountSettings.jsx` | Component | Password change form |
| `src/components/settings/SystemInfo.jsx` | Component | System information display |
| `src/components/settings/GeneralSettings.jsx` | Component | General settings form |
| `src/components/AdminRoute.jsx` | Component | Admin-only route guard |
