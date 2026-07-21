# Implementation Plan: Backup and Settings

**Branch**: `` | **Date**: 2026-07-08 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/011-backup-and-settings/spec.md`

## Summary

Implement a Backup and Settings module for the Senior Citizens Association Management System covering five functional areas: database backup (manual CSV/SQL export with timestamped filenames and folder selection), database restore (file upload with validation, confirmation prompt, and post-restore reload), account settings (password change with current password verification), system information display (8 environment fields), and general settings (association name, address, contact, logo, membership fee, currency). The module follows the existing Controller → Service → Repository pattern on the backend and adds a tabbed settings page on the frontend, all behind admin-only authorization.

## Technical Context

**Language/Version**: PHP 8.3+ (backend) / JavaScript (React 19.2.x, JSX, frontend)

**Primary Dependencies**: Laravel 12.x, Laravel Sanctum — existing; Symfony Process (already included with Laravel) for executing `mysqldump`; no new backend dependencies. Frontend: react-router-dom 7.x, axios 1.18.x, Bootstrap 5.3.x — existing; no new frontend dependencies.

**Storage**: MySQL 8.4 LTS (development), in-memory SQLite (test isolation) — existing. Backup files stored on local filesystem via Laravel Storage (`storage/app/backups/`).

**Testing**: Pest 3.x (backend) with RefreshDatabase + in-memory SQLite; Vitest 4.1.x (frontend) with jsdom.

**Target Platform**: Modern browsers (Chrome, Firefox, Safari, Edge — last 2 major versions).

**Project Type**: Web application (Laravel API backend + React SPA frontend).

**Performance Goals**:
- Backup complete within 30 seconds for databases up to 10K members + associated records
- Settings API responses <200ms p95 (with cache)
- File upload for restore processes within 30 seconds for files up to 100MB

**Constraints**:
- Backend: All code under `apps/backend/`; PSR-12 style; PHPStan level 6
- Frontend: Bootstrap 5 as CSS framework; WCAG 2.1 AA; responsive
- Existing Controller → Service → Repository pattern must be followed
- Sanctum token auth on all endpoints with admin gate
- Only one backup or restore operation may run at a time
- Backup operations must not modify existing records (read-only)

**Scale/Scope**: Single-organization deployment; all operations require authenticated admin user; backup files stored locally.

## Constitution Check

*GATE: Passed before Phase 0. Post-design re-evaluation complete.*

**Constitution Gates** (project conventions derived from existing features):

| Gate | Criteria | Status |
|------|----------|--------|
| **I - Code Quality** | PSR-12, PHPStan level 6, no dead code | ✅ (established conventions; follows existing patterns) |
| **II - Testing** | Pest backend, Vitest frontend; critical features tested | ✅ (backup/restore accuracy requires testing) |
| **III - Laravel & React Standards** | Thin controllers, Service classes, Form Requests, Eloquent | ✅ (follows existing patterns; new models + migrations needed) |
| **IV - UX Consistency** | Consistent design, error/loading/empty states, responsive, WCAG 2.1 AA | ✅ (Bootstrap components + existing page layout patterns) |
| **V - Frontend Standards** | CSS framework from package.json; never mix frameworks | ✅ (Bootstrap 5 confirmed in package.json) |
| **VI - Performance** | API <200ms p95 for standard endpoints, bundle <500KB gzipped, no N+1, eager loading | ✅ (settings cached; backup/restore are long-running by nature) |
| **VII - Security** | Sanctum + bcrypt, input validation, .env.example only, XSS/CSRF protection | ✅ (all endpoints behind sanctum auth + admin gate; file upload validated) |
| **VIII - AI Code Gen** | Inspect before modify, reuse existing patterns | ✅ (follows Member/Payment/Benefit patterns; no new architectural patterns) |
| **IX - Maintainability** | Follow existing architecture, avoid unnecessary abstractions | ✅ (services + controllers follow established patterns) |

**Complexity Justification**: No complexity violations. The module introduces two new models (Setting, BackupLog) with corresponding migrations, following the same pattern as existing features. The backup service uses Symfony Process (already a dependency) to execute `mysqldump` — this is the standard approach for MySQL backup and avoids adding new dependencies. The settings key-value store is a common, well-understood pattern.

## Project Structure

### Documentation (this feature)

```text
specs/011-backup-and-settings/
├── plan.md              # This file
├── spec.md              # Feature specification
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/
│   └── api.md           # API contract for all endpoints
├── checklists/
│   └── requirements.md  # Quality checklist
└── tasks.md             # Phase 2 output (created by /speckit.tasks)
```

### Source Code (repository root)

```text
apps/backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php              # [UPDATED] Add changePassword action
│   │   │   ├── BackupController.php            # [NEW] Backup create/list/download/restore
│   │   │   ├── SettingController.php           # [NEW] Settings get/update/logo upload
│   │   │   └── SystemInfoController.php        # [NEW] System information endpoint
│   │   └── Requests/
│   │       ├── ChangePasswordRequest.php       # [NEW] Current + new password validation
│   │       ├── RestoreRequest.php              # [NEW] Backup file upload validation
│   │       └── UpdateSettingsRequest.php       # [NEW] Settings update validation
│   ├── Models/
│   │   ├── Setting.php                         # [NEW] Settings Eloquent model
│   │   └── BackupLog.php                       # [NEW] Backup operation audit trail
│   ├── Services/
│   │   ├── AuthService.php                     # [UPDATED] Add changePassword method
│   │   ├── BackupService.php                   # [NEW] Backup/restore logic + mysqldump
│   │   └── SettingService.php                  # [NEW] Settings CRUD + cache management
│   └── Providers/
│       └── AppServiceProvider.php              # [UPDATED] Register admin gate
├── database/
│   └── migrations/
│       ├── YYYY_MM_DD_create_settings_table.php          # [NEW]
│       ├── YYYY_MM_DD_create_backup_logs_table.php       # [NEW]
│       └── YYYY_MM_DD_add_last_password_change_to_users.php  # [NEW]
├── database/seeders/
│   ├── DatabaseSeeder.php                      # [UPDATED] Call SettingsSeeder
│   └── SettingsSeeder.php                      # [NEW] Seed default settings
├── routes/
│   └── api.php                                 # [UPDATED] Add backup/settings/system/password routes
└── tests/
    └── Feature/
        └── Api/
            ├── BackupTest.php                  # [NEW] Backup create/restore/list/download tests
            ├── SettingTest.php                 # [NEW] Settings CRUD tests
            ├── PasswordChangeTest.php          # [NEW] Password change validation tests
            └── SystemInfoTest.php              # [NEW] System information endpoint tests

apps/frontend/
├── src/
│   ├── components/
│   │   ├── AdminRoute.jsx                      # [NEW] Admin-only route guard
│   │   ├── Sidebar.jsx                         # [UPDATED] Add Settings nav link
│   │   └── settings/
│   │       ├── BackupSection.jsx               # [NEW] Backup creation + history display
│   │       ├── RestoreSection.jsx              # [NEW] File upload + restore UI
│   │       ├── AccountSettings.jsx             # [NEW] Password change form
│   │       ├── SystemInfo.jsx                  # [NEW] System information display
│   │       └── GeneralSettings.jsx             # [NEW] General settings form
│   ├── pages/
│   │   └── SettingsPage.jsx                    # [NEW] Tabbed settings page
│   ├── services/
│   │   └── settingsService.js                  # [NEW] API calls for backup/settings
│   ├── App.jsx                                 # [UPDATED] Add /settings route
│   └── ...                                     # Existing files unchanged
└── tests/
    ├── components/
    │   └── settings/
    │       └── SettingsPage.test.jsx           # [NEW] Settings page tests
    └── services/
        └── settingsService.test.js             # [NEW] Settings service tests (optional)
```

**Structure Decision**: Web application with separate `apps/backend/` and `apps/frontend/` directories, matching the existing monorepo layout. Backend adds two new models (Setting, BackupLog) with corresponding controllers, services, form requests, and migrations following the established pattern. Frontend adds a `settings/` component directory and an `AdminRoute` guard component. The password change endpoint is added to the existing `AuthController`/`AuthService` since it belongs to the auth domain.

## Complexity Tracking

No complexity violations identified. The module follows existing architectural patterns — standard CRUD for settings, a service wrapping `mysqldump` for backup, and a new route guard for admin authorization.

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| Symfony Process for mysqldump | Reliable MySQL backup requires the native mysqldump tool | Eloquent row-by-row export is too slow and misses schema (indexes, FKs) |
| Settings key-value table | Runtime-editable configuration | .env files need server restart; config files need redeployment |

## Constitution Compliance

- [x] Follows Laravel & React standards
- [x] Uses existing project architecture
- [x] No unnecessary dependencies introduced (Symfony Process already bundled)
- [x] UI framework determined from package.json (Bootstrap 5)
- [x] Responsive design considered
- [x] Validation implemented (Form Requests for all mutations)
- [x] Security considerations addressed (Sanctum auth + admin gate on all endpoints)
- [x] Performance considerations addressed (settings cached, backup is background-appropriate)
