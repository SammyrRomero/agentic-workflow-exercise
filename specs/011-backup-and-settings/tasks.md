# Tasks: Backup and Settings

**Input**: Design documents from `specs/011-backup-and-settings/`

**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/api.md

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (US1-US5)
- Include exact file paths in descriptions

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Project initialization, scaffolding, and configuration

- [X] T001 Review existing `apps/backend/routes/api.php` and `apps/backend/app/Providers/AppServiceProvider.php` to understand current route structure and provider registrations
- [X] T002 Review existing `apps/frontend/src/App.jsx`, `apps/frontend/src/components/Sidebar.jsx`, and `apps/frontend/src/components/ProtectedRoute.jsx` to understand routing and auth guard patterns

**Checkpoint**: Codebase familiarization complete

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core infrastructure that MUST be complete before ANY user story can be implemented

**CRITICAL**: No user story work can begin until this phase is complete

### Backend - Migrations & Models

- [X] T003 [P] Create `settings` table migration in `apps/backend/database/migrations/YYYY_MM_DD_HHMMSS_create_settings_table.php` with fields: id, key (unique, varchar 100), value (text, nullable), group (varchar 50, default 'general'), description (text, nullable), timestamps
- [X] T004 [P] Create `backup_logs` table migration in `apps/backend/database/migrations/YYYY_MM_DD_HHMMSS_create_backup_logs_table.php` with fields: id, filename, file_path, file_size (nullable), type (default 'backup'), status, initiated_by (FK->users), error_message (nullable), timestamps; indexes on status and initiated_by
- [X] T005 [P] Create `add_last_password_change_to_users` migration in `apps/backend/database/migrations/YYYY_MM_DD_HHMMSS_add_last_password_change_to_users.php` adding nullable timestamp column `last_password_change` to users table
- [X] T006 [P] Create `Setting` model in `apps/backend/app/Models/Setting.php` with fillable fields, casts, and key scope
- [X] T007 [P] Create `BackupLog` model in `apps/backend/app/Models/BackupLog.php` with fillable fields, user relationship, and status scopes
- [X] T008 Create `SettingsSeeder` in `apps/backend/database/seeders/SettingsSeeder.php` seeding default settings: association_name, association_address, contact_number, email_address (null), default_membership_fee (0), currency_symbol (₱), system_name, system_version (1.0.0), last_backup_at (null)
- [X] T009 Update `apps/backend/database/seeders/DatabaseSeeder.php` to call `SettingsSeeder`

### Backend - Authorization & Service Foundation

- [X] T010 Register `admin` Gate in `apps/backend/app/Providers/AppServiceProvider.php` checking `$user->role === 'admin'`
- [X] T011 Create `BackupService` in `apps/backend/app/Services/BackupService.php` with skeleton methods: create(), getBackups(), getLastBackup(), restore()
- [X] T012 Create `SettingService` in `apps/backend/app/Services/SettingService.php` with skeleton methods: getAll(), get(), update()

### Backend - Routes

- [X] T013 Update `apps/backend/routes/api.php` adding routes for backup (POST /api/backup, GET /api/backup, GET /api/backup/{id}/download, POST /api/backup/restore), settings (GET /api/settings, PUT /api/settings, POST /api/settings/logo), system info (GET /api/system/info), and password change (POST /api/password/change); all inside auth:sanctum middleware group

### Frontend - Shared Components & Routing

- [X] T014 [P] Create `AdminRoute` component in `apps/frontend/src/components/AdminRoute.jsx` extending the ProtectedRoute pattern â€” checks `user.role === 'admin'`, redirects to /dashboard if not admin
- [X] T015 [P] Create `settingsService.js` in `apps/frontend/src/services/settingsService.js` with exported functions: getBackups(), createBackup(), downloadBackup(id), restoreBackup(file), getSettings(), updateSettings(data), uploadLogo(file), changePassword(data), getSystemInfo()
- [X] T016 Create `SettingsPage.jsx` skeleton in `apps/frontend/src/pages/SettingsPage.jsx` with tabbed navigation (Backup, Restore, Account, System Info, General Settings) using Bootstrap nav-tabs pattern
- [X] T017 Update `apps/frontend/src/App.jsx` to add `/settings` route wrapped in `<AdminRoute>`
- [X] T018 Update `apps/frontend/src/components/Sidebar.jsx` to add a "Settings" nav link pointing to `/settings`

**Checkpoint**: Foundation ready â€” all user stories can now be implemented independently

---

## Phase 3: User Story 1 - Create Database Backup (Priority: P1) MVP

**Goal**: Administrator can create a manual MySQL database backup that saves as a timestamped file and displays success/failure notifications plus last backup date.

**Independent Test**: POST to `/api/backup` returns backup record; verify file exists in `storage/app/backups/` with correct timestamped name; verify success message displayed.

### Backend Implementation

- [X] T019 [P] [US1] Implement `create()` method in `apps/backend/app/Services/BackupService.php` â€” execute `mysqldump` via Symfony Process, generate timestamped filename, save to `storage/app/backups/`, create BackupLog record, set `last_backup_at` setting
- [X] T020 [P] [US1] Implement `getBackups()` and `getLastBackup()` methods in `apps/backend/app/Services/BackupService.php` â€” query BackupLog records ordered by created_at desc, return last successful backup timestamp
- [X] T021 [US1] Create `BackupController` in `apps/backend/app/Http/Controllers/BackupController.php` with `store()` (calls BackupService.create()) and `index()` (calls BackupService.getBackups() + getLastBackup()) actions; catch exceptions for duplicate operation (409 conflict)
- [X] T022 [US1] Add concurrent-operation guard in `BackupService` â€” check for existing `in_progress` BackupLog before creating a new one; return conflict error if found

### Frontend Implementation

- [X] T023 [P] [US1] Create `BackupSection.jsx` in `apps/frontend/src/components/settings/BackupSection.jsx` with "Create Backup" button, loading state, success/error alert display, and last backup timestamp
- [X] T024 [US1] Wire `BackupSection.jsx` into `SettingsPage.jsx` Backup tab â€” call `createBackup()` from settingsService, display result in Bootstrap alert, update last backup display

**Checkpoint**: User Story 1 complete â€” administrator can create backups with feedback

---

## Phase 4: User Story 2 - Restore Database from Backup (Priority: P1)

**Goal**: Administrator can restore the database from a previously created backup file with file validation, confirmation dialog, and post-restore reload prompt.

**Independent Test**: Create a backup, modify a record, then restore; verify database returns to backed-up state. Upload invalid file â€” verify rejection with error.

### Backend Implementation

- [X] T025 [P] [US2] Create `RestoreRequest` in `apps/backend/app/Http/Requests/RestoreRequest.php` â€” validate uploaded file exists, is a .sql file, has reasonable size, and contains valid MySQL content (checks for `INSERT INTO` or `CREATE TABLE` patterns)
- [X] T026 [US2] Implement `restore()` method in `apps/backend/app/Services/BackupService.php` â€” accept uploaded file, validate via `mysqldump` compatibility check, execute `mysql` command via Symfony Process to import, create BackupLog record, handle failure with error message
- [X] T027 [US2] Add `restore()` action to `apps/backend/app/Http/Controllers/BackupController.php` â€” accept RestoreRequest, call BackupService.restore(), return success with reload prompt or error with details
- [X] T028 [US2] Extend concurrent-operation guard to also cover restore operations â€” both backup and restore share the same in_progress lock

### Frontend Implementation

- [X] T029 [P] [US2] Create `RestoreSection.jsx` in `apps/frontend/src/components/settings/RestoreSection.jsx` with file input, upload button, confirmation modal ("Are you sure? This will replace all existing data."), success/error alerts, and reload prompt button
- [X] T030 [US2] Wire `RestoreSection.jsx` into `SettingsPage.jsx` Restore tab â€” call `restoreBackup()` from settingsService, show confirmation before upload, display result, offer reload button

**Checkpoint**: User Story 2 complete â€” administrator can restore from backup with guardrails

---

## Phase 5: User Story 3 - Change Administrator Password (Priority: P2)

**Goal**: Administrator can change their password by providing current password, new password, and confirmation.

**Independent Test**: POST to `/api/password/change` with valid data returns success. Log out, log in with new password â€” verify new password works. Incorrect current password returns 422.

### Backend Implementation

- [X] T031 [P] [US3] Create `ChangePasswordRequest` in `apps/backend/app/Http/Requests/ChangePasswordRequest.php` â€” validate current_password (required, string), new_password (required, string, min:8, confirmed), authorization returns true
- [X] T032 [US3] Add `changePassword()` method to `apps/backend/app/Services/AuthService.php` â€” verify current password with `Hash::check()`, update with `Hash::make(new_password)`, set `last_password_change` timestamp, throw InvalidArgumentException on mismatch
- [X] T033 [US3] Add `changePassword()` action to `apps/backend/app/Http/Controllers/AuthController.php` â€” accept ChangePasswordRequest, call AuthService.changePassword(), return 200 with "Password updated successfully." or 422 with error

### Frontend Implementation

- [X] T034 [P] [US3] Create `AccountSettings.jsx` in `apps/frontend/src/components/settings/AccountSettings.jsx` with password change form: current password input, new password input, confirm password input, submit button, success/error alerts
- [X] T035 [US3] Wire `AccountSettings.jsx` into `SettingsPage.jsx` Account tab â€” call `changePassword()` from settingsService, display validation errors inline using Bootstrap is-invalid/invalid-feedback pattern

**Checkpoint**: User Story 3 complete â€” administrator can change password with validation

---

## Phase 6: User Story 4 - View System Information (Priority: P2)

**Goal**: Administrator can view system information displaying all 8 fields: System Name, System Version, Database Type, Database File Location, Laravel Version, PHP Version, Application Environment, Last Backup Date and Time.

**Independent Test**: GET `/api/system/info` returns all 8 fields with correct values matching actual environment. Verify last_backup_at matches after creating a backup.

### Backend Implementation

- [X] T036 [P] [US4] Create `SystemInfoController` in `apps/backend/app/Http/Controllers/SystemInfoController.php` with `index()` action returning: system_name and system_version from settings, database_type ('MySQL'), database name from config, laravel_version from `app()->version()`, php_version from `PHP_VERSION`, app_env from `config('app.env')`, last_backup_at from settings

### Frontend Implementation

- [X] T037 [P] [US4] Create `SystemInfo.jsx` in `apps/frontend/src/components/settings/SystemInfo.jsx` displaying all 8 fields in a read-only table using Bootstrap table styling with labels and values
- [X] T038 [US4] Wire `SystemInfo.jsx` into `SettingsPage.jsx` System Info tab â€” call `getSystemInfo()` on tab activation, display loading spinner while fetching, show data in read-only table, handle empty/error states

**Checkpoint**: User Story 4 complete â€” administrator can view all system information

---

## Phase 7: User Story 5 - Update General Settings (Priority: P2)

**Goal**: Administrator can update association name, address, contact number, email, logo, default membership fee, and currency symbol through a settings form.

**Independent Test**: PUT `/api/settings` with new values returns success; GET `/api/settings` returns updated values. Upload logo via POST `/api/settings/logo` â€” verify file saved and URL returned.

### Backend Implementation

- [X] T039 [P] [US5] Implement full CRUD methods in `apps/backend/app/Services/SettingService.php` â€” `getAll()` (return settings grouped by category), `get(key)`, `update(data)` (upsert each key with validation, flush cache), `uploadLogo(file)` (store image in storage/app/public/logos/, update association_logo setting)
- [X] T040 [P] [US5] Create `SettingController` in `apps/backend/app/Http/Controllers/SettingController.php` with `index()` (return all settings), `update()` (accept UpdateSettingsRequest, call SettingService.update()), `uploadLogo()` (handle file upload, call SettingService.uploadLogo())
- [X] T041 [P] [US5] Create `UpdateSettingsRequest` in `apps/backend/app/Http/Requests/UpdateSettingsRequest.php` â€” validate each known setting key with appropriate rules (e.g., association_name: required/string, default_membership_fee: numeric, email_address: nullable/email)

### Frontend Implementation

- [X] T042 [P] [US5] Create `GeneralSettings.jsx` in `apps/frontend/src/components/settings/GeneralSettings.jsx` with editable form fields for all settings: Association Name (text), Association Address (textarea), Contact Number (text), Email Address (email, optional), Logo (file upload with preview), Default Membership Fee (number), Currency Symbol (text, default â‚±); inline validation errors using Bootstrap invalid-feedback
- [X] T043 [US5] Wire `GeneralSettings.jsx` into `SettingsPage.jsx` General Settings tab â€” fetch current settings via `getSettings()` on mount, submit changes via `updateSettings()`, upload logo via `uploadLogo()`, show success alert on save, handle validation errors

**Checkpoint**: User Story 5 complete â€” administrator can update all general settings

---

## Phase 8: Polish & Cross-Cutting Concerns

**Purpose**: Improvements that affect multiple user stories

- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) [P] Create `BackupTest.php` in `apps/backend/tests/Feature/Api/BackupTest.php` testing: create backup (success + conflict), list backups, download backup, restore backup (success + invalid file + conflict), last backup display
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) [P] Create `SettingTest.php` in `apps/backend/tests/Feature/Api/SettingTest.php` testing: get settings, update settings (all fields), upload logo, validation errors
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) [P] Create `PasswordChangeTest.php` in `apps/backend/tests/Feature/Api/PasswordChangeTest.php` testing: successful password change, incorrect current password, mismatched confirmation, empty fields
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) [P] Create `SystemInfoTest.php` in `apps/backend/tests/Feature/Api/SystemInfoTest.php` testing: all 8 fields returned, last_backup_at updates after backup, non-admin access denied
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) [P] Create `SettingsPage.test.jsx` in `apps/frontend/tests/components/settings/SettingsPage.test.jsx` testing: page renders with all tabs, each tab content loads, success/error messages display
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) Run `cd apps/backend && php artisan test` to verify all backend tests pass
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) Run `cd apps/frontend && npm test` to verify all frontend tests pass
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) Run `cd apps/backend && vendor/bin/phpstan analyse --level=6` to verify static analysis passes
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) Run `cd apps/frontend && npx tsc --noEmit` to verify TypeScript strict mode passes
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) Run `cd apps/backend && ./vendor/bin/pint` to verify PSR-12 style compliance
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) Run `cd apps/frontend && npm run lint` to verify ESLint + Prettier compliance
- [X] T0$(& { param([string]$m) $m.Substring(6,3) }) Validate full workflow via `specs/011-backup-and-settings/quickstart.md` â€” execute all 8 validation scenarios

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies â€” codebase review only
- **Foundational (Phase 2)**: Depends on Setup â€” BLOCKS all user stories
- **User Stories (Phase 3-7)**: All depend on Foundational phase completion
- **Polish (Phase 8)**: Depends on all user stories being implemented

### User Story Dependencies

- **US1 (P1)**: No dependencies on other stories â€” can start immediately after Foundational
- **US2 (P1)**: Depends on US1 (restore needs backup files to exist) but independently testable with uploaded files
- **US3 (P2)**: No dependencies on other stories â€” independent
- **US4 (P2)**: Depends on setting `last_backup_at` being populated; independent otherwise
- **US5 (P2)**: No dependencies on other stories â€” independent

### Within Each User Story

- Models and Form Requests before Services
- Services before Controllers
- Backend before Frontend
- Backend endpoints before Frontend components
- Story complete before moving to next priority

### Parallel Opportunities

- T003-T007: All migrations and models can run in parallel
- T014-T015: Frontend AdminRoute and settingsService can run in parallel
- T019-T020: BackupService create() and getBackups() in parallel
- All [P] tasks within each phase can run in parallel
- US3, US4, and US5 can be implemented in parallel after Foundational

---

## Parallel Execution Examples

```text
# Phase 2 parallel batch:
Task: T003 - Create settings migration
Task: T004 - Create backup_logs migration
Task: T005 - Create last_password_change migration
Task: T006 - Create Setting model
Task: T007 - Create BackupLog model

# Phase 3 parallel batch:
Task: T019 - BackupService.create()
Task: T020 - BackupService.getBackups() + getLastBackup()
Task: T023 - BackupSection.jsx frontend

# Phase 5-7 parallel batch (P2 stories):
Task: T031 - ChangePasswordRequest
Task: T036 - SystemInfoController
Task: T039 - SettingService CRUD methods
Task: T034 - AccountSettings.jsx
Task: T037 - SystemInfo.jsx
Task: T042 - GeneralSettings.jsx
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup (codebase review)
2. Complete Phase 2: Foundational (CRITICAL â€” blocks all stories)
3. Complete Phase 3: User Story 1 (create backup)
4. **STOP and VALIDATE**: Test US1 independently â€” POST /api/backup, verify file created, verify success message

### Incremental Delivery

1. Complete Setup + Foundational â†’ Foundation ready
2. Add US1 (Create Backup) â†’ Test independently â†’ **MVP ready for demo**
3. Add US2 (Restore Backup) â†’ Test independently
4. Add US3 (Change Password) â†’ Test independently
5. Add US4 (System Info) â†’ Test independently
6. Add US5 (General Settings) â†’ Test independently
7. Phase 8: Polish, tests, linting, static analysis

### Parallel Team Strategy

With multiple developers:

1. Team completes Setup + Foundational together (Phase 1-2)
2. Once Foundational is done:
   - Developer A: US1 (Create Backup) + US2 (Restore Backup)
   - Developer B: US3 (Change Password) + US4 (System Info)
   - Developer C: US5 (General Settings)
3. All stories integrate independently into the shared SettingsPage tabs

