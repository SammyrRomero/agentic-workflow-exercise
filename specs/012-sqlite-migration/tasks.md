# Tasks: SQLite Database Migration

**Input**: Design documents from `/specs/012-sqlite-migration/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/

**Tests**: Tests are NOT explicitly requested in this feature spec. Test tasks are excluded. Validation is done via the existing test suite (`php artisan test`) and manual verification per quickstart.md.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3)
- Include exact file paths in descriptions

## Path Conventions

- **Backend**: `apps/backend/`
- **Frontend**: `apps/frontend/`
- **Feature docs**: `specs/012-sqlite-migration/`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Initial configuration and environment preparation for SQLite

- [X] T001 Remove unused database connections (mariadb, pgsql, sqlsrv) from `apps/backend/config/database.php`
- [X] T002 [P] Enable SQLite WAL mode, busy timeout, and synchronous pragmas in `apps/backend/app/Providers/AppServiceProvider.php`
- [X] T003 [P] Update `apps/backend/.env.example` to remove `MYSQLDUMP_PATH` and `MYSQL_PATH` env vars, and add comment documenting SQLite automatically creates the database file

**Checkpoint**: SQLite connection is optimally configured with WAL mode

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core infrastructure changes that must be complete before user story work

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [X] T004 [P] Remove MySQL-specific methods (`findMysqldump`, `dumpMysqlPhp`, `findMysql`, `restoreViaCli`, `restoreViaPhp`) from `apps/backend/app/Services/BackupService.php`
- [X] T005 [P] Implement SQLite-native backup in `apps/backend/app/Services/BackupService.php::create()` — file copy for file-based SQLite, `.dump` for in-memory
- [X] T006 [P] Implement SQLite-native restore in `apps/backend/app/Services/BackupService.php::restore()` — close connections, replace file, reconnect
- [X] T007 Update `apps/backend/config/backup.php` to remove MySQL CLI path options and add SQLite backup directory config
- [X] T008 Update System Information display in `apps/backend/app/Http/Controllers/SystemInfoController.php` to show "SQLite" instead of "MySQL" as the database type, and show the database file path
- [X] T009 [P] Update `apps/backend/app/Http/Controllers/SystemInfoController.php` to calculate database file size for SQLite

**Checkpoint**: Foundation ready — BackupService works with SQLite, System Information reflects SQLite

---

## Phase 3: User Story 1 - Application Runs with SQLite (Priority: P1) 🎯 MVP

**Goal**: The application runs fully on SQLite with no MySQL dependency, and all existing features (auth, CRUD, reports, exports, analytics, backup/restore, settings) continue to function

**Independent Test**: Run `php artisan test` — all existing tests pass. Then perform manual CRUD operations via the web UI and verify data persists.

### Implementation for User Story 1

- [X] T010 [P] [US1] Update `apps/backend/config/database.php` to set `sqlite` as the sole connection (remove MySQL, MariaDB, PostgreSQL, SQL Server connections) while keeping `redis`
- [X] T011 [P] [US1] Add `DB_FOREIGN_KEYS=true` and `DB_JOURNAL_MODE=WAL` to `apps/backend/.env.example`
- [X] T012 [US1] Verify all 15 migration files in `apps/backend/database/migrations/` run successfully against SQLite by executing `php artisan migrate:fresh`
- [X] T013 [US1] Verify all existing Pest tests pass with SQLite by running `php artisan test`

**Checkpoint**: US1 complete — app runs on SQLite, all tests pass, backup/restore works

---

## Phase 4: User Story 2 - Fresh Installation on Clean Windows PC (Priority: P1)

**Goal**: The application can be deployed to a clean Windows PC with only PHP installed. No MySQL, XAMPP, Laragon, or Node.js required.

**Independent Test**: On a Windows PC without MySQL/XAMPP/Laragon/Node.js, copy the app folder, double-click `start.bat`, and verify the app launches at `http://localhost:8000`.

### Implementation for User Story 2

- [X] T014 [P] [US2] Create `apps/backend/start.bat` — Windows batch file that runs `php artisan serve --host=localhost --port=8000`
- [X] T015 [P] [US2] Build the React frontend by running `cd apps/frontend && npm ci && npm run build`, then copy the `dist/` contents to `apps/backend/public/`
- [X] T016 [US2] Create `apps/backend/DEPLOYMENT.md` documenting: required PHP extensions (pdo_sqlite, sqlite3, gd, mbstring, xml, dom), how to start the app with `start.bat`, how to access the app at http://localhost:8000, and that no MySQL/Node.js is required
- [X] T017 [US2] Create `apps/backend/DEPLOYMENT.md` section on how to build/re-build the frontend when making frontend changes

**Checkpoint**: US2 complete — the app is a self-contained Windows-deployable package

---

## Phase 5: User Story 3 - Migrate from MySQL to SQLite (Priority: P2)

**Goal**: An administrator with existing MySQL data can transfer all data to SQLite using a provided script

**Independent Test**: Set up a MySQL database with test data (5+ tables, 100+ records), run the migration script, and verify all records exist in the SQLite database with matching values.

### Implementation for User Story 3

- [X] T018 [P] [US3] Create `apps/backend/app/Console/Commands/MigrateFromMySql.php` — Artisan command `migrate:from-mysql` with options for MySQL connection parameters
- [X] T019 [US3] Implement MySQL table discovery and schema extraction in `apps/backend/app/Console/Commands/MigrateFromMySql.php` — read all tables from MySQL via PDO, generate SQLite-compatible `CREATE TABLE` statements (convert ENUM to VARCHAR, strip engine/charset/collation)
- [X] T020 [US3] Implement batch data export/import in `apps/backend/app/Console/Commands/MigrateFromMySql.php` — batch of 500 rows per transaction, with error reporting per table
- [X] T021 [US3] Add record count verification and summary report in `apps/backend/app/Console/Commands/MigrateFromMySql.php` — compare source vs target record counts, report duration and file size

**Checkpoint**: US3 complete — MySQL data can be migrated to SQLite with verified accuracy

---

## Phase 6: Polish & Cross-Cutting Concerns

**Purpose**: Documentation, cleanup, and end-to-end validation

- [X] T022 [P] Update `apps/backend/README.md` to document SQLite as the database, remove MySQL setup instructions, and reference DEPLOYMENT.md for Windows deployment
- [X] T023 [P] Remove any remaining MySQL-specific comments or references in `apps/backend/.env.example`
- [X] T024 Run full end-to-end validation per `specs/012-sqlite-migration/quickstart.md`
- [X] T025 Add env var documentation for `DB_JOURNAL_MODE` and `DB_BUSY_TIMEOUT` in `apps/backend/.env.example`

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion — BLOCKS all user stories
- **US1 (Phase 3)**: Depends on Foundational — validates core app runs on SQLite
- **US2 (Phase 4)**: Depends on Foundational but independent of US1 — packaging for Windows
- **US3 (Phase 5)**: Depends on Foundational but independent of US1/US2 — data migration script can be built separately
- **Polish (Phase 6)**: Depends on all user stories being complete

### User Story Dependencies

- **US1 (P1)**: Can start after Foundational — No dependencies on other stories
- **US2 (P1)**: Can start after Foundational — No dependencies on US1 (independent concern)
- **US3 (P2)**: Can start after Foundational — No dependencies on US1 or US2

### Within Each Phase

- Models before services
- Services before endpoints
- Core implementation before integration
- Story complete before moving to next priority

### Parallel Opportunities

- All Phase 1 tasks marked [P] can run in parallel
- All Phase 2 tasks marked [P] can run in parallel
- US1, US2, and US3 can all be implemented in parallel once Foundational is complete
- Phase 6 tasks marked [P] can run in parallel

---

## Parallel Execution Examples

```bash
# Phase 1: Setup (T001-T003 can run in parallel)
Task: "Remove unused DB connections from apps/backend/config/database.php"
Task: "Enable SQLite pragmas in apps/backend/app/Providers/AppServiceProvider.php"
Task: "Update .env.example"

# Phase 2: Foundational (T004-T009 — T004-T006 and T008-T009 are parallel)
Task: "Remove MySQL-specific code from BackupService.php"
Task: "Implement SQLite backup in BackupService.php"
Task: "Implement SQLite restore in BackupService.php"
Task: "Update SystemInfoController for SQLite"

# Phase 3-5: User stories can run in parallel
# Team A: US1 tasks T010-T013
# Team B: US2 tasks T014-T017
# Team C: US3 tasks T018-T021
```

---

## Implementation Strategy

### MVP First (US1 Only)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational
3. Complete Phase 3: US1 (Application Runs with SQLite)
4. **STOP and VALIDATE**: Run `php artisan test`, verify backup/restore manually
5. Deploy/demo if ready

### Incremental Delivery

1. Complete Setup + Foundational → Foundation ready
2. Add US1 (app runs on SQLite) → Test → **MVP complete!**
3. Add US2 (Windows deployment) → Test → Self-contained Windows package
4. Add US3 (data migration script) → Test → Full migration capability

### Parallel Team Strategy

With multiple developers:
1. Team completes Phase 1 + Phase 2 together
2. Once Foundational is done:
   - Developer A: US1 (Phase 3)
   - Developer B: US2 (Phase 4)
   - Developer C: US3 (Phase 5) — if capacity allows, otherwise defer to second iteration
3. Each story delivers independent value and integrates without conflicts
