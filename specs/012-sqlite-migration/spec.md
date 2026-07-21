# Feature Specification: SQLite Database Migration

**Created**: 2026-07-10

**Status**: Draft

## User Scenarios & Testing

### User Story 1 - Application Runs with SQLite (Priority: P1)

An administrator or staff user can use the application normally after the database engine has been changed from MySQL to SQLite. All existing features — authentication, member management, fee payments, benefits management, reports, analytics, backups, and settings — continue to function identically from the user's perspective. No user workflow changes are required.

**Why this priority**: The core purpose of this feature — replacing MySQL with SQLite — must work transparently so that users experience no disruption.

**Independent Test**: Install the application on a clean Windows PC with no MySQL or XAMPP installed. Configure it to use SQLite. Verify that all CRUD operations, authentication, reports, exports, and settings work correctly.

**Acceptance Scenarios**:

1. **Given** a fresh installation configured for SQLite, **When** a user registers and logs in, **Then** authentication succeeds and the dashboard loads without errors.
2. **Given** a fresh installation configured for SQLite, **When** a user performs member CRUD operations (create, read, update, delete), **Then** all operations complete successfully and data persists across page reloads.
3. **Given** a fresh installation configured for SQLite, **When** a user records and views membership fee payments, **Then** payments are saved and displayed correctly.
4. **Given** a fresh installation configured for SQLite, **When** a user manages benefits, **Then** benefit records are created, updated, and displayed correctly.
5. **Given** a fresh installation configured for SQLite, **When** a user views reports and exports them to PDF/Excel, **Then** reports display correct data and exports complete without errors.
6. **Given** a fresh installation configured for SQLite, **When** a user accesses the analytics dashboard, **Then** all charts and statistics display correct data.
7. **Given** a fresh installation configured for SQLite, **When** an administrator creates a backup and restores from it, **Then** the backup/restore process works correctly.

---

### User Story 2 - Fresh Installation on Clean Windows PC (Priority: P1)

A system administrator can set up the application on a clean Windows PC that has no MySQL, XAMPP, Laragon, or Node.js installed. The administrator copies the application folder, ensures PHP is installed, runs a start script, and the application is ready to use.

**Why this priority**: The acceptance criteria require the application to run on a clean Windows machine with minimal setup — this validates standalone deployment.

**Independent Test**: On a Windows PC without MySQL/XAMPP/Laragon/Node.js, copy the application folder, verify PHP is available, double-click start.bat, and confirm the application launches and is accessible in a web browser.

**Acceptance Scenarios**:

1. **Given** a clean Windows PC with only PHP installed, **When** the administrator copies the application folder and runs start.bat, **Then** the application starts without errors and is accessible at http://localhost:8000.
2. **Given** the application is running on a clean Windows PC, **When** the administrator opens the application in a web browser, **Then** the login page loads and all features work.
3. **Given** the application is running, **When** the database.sqlite file is examined, **Then** it exists in the database/ directory and contains all application tables.
4. **Given** the application folder is copied to a different directory on the same PC, **When** start.bat is run, **Then** a new SQLite database is created and the application works.

---

### User Story 3 - Migrate from MySQL to SQLite (Priority: P2)

An administrator can migrate existing data from a MySQL database to the new SQLite database using a provided migration script. The script exports all tables from MySQL and imports them into SQLite, preserving data integrity.

**Why this priority**: Organizations with existing MySQL data need a reliable migration path to SQLite without data loss.

**Independent Test**: Set up a MySQL database with test data, run the migration script, and verify that all records exist in the SQLite database with matching values.

**Acceptance Scenarios**:

1. **Given** a MySQL database contains test data (members, payments, benefits, users, settings), **When** the administrator runs the migration script, **Then** all tables and records are transferred to the SQLite database.
2. **Given** the migration completes, **When** the administrator launches the application using SQLite, **Then** all data is accessible and correct.
3. **Given** the migration script fails partway through, **When** the administrator checks, **Then** the script reports which step failed and the SQLite database is left in a clean state.

---

### Edge Cases

- What happens when a migration uses an ENUM column type? The migration replaces ENUM with VARCHAR/TEXT with check constraints, which SQLite supports.
- What happens when a migration uses full-text indexes? Full-text index creation statements are skipped or replaced with standard indexes.
- What happens when raw MySQL SQL (e.g., DATE_FORMAT, NOW()) is used in migrations? The raw SQL is replaced with SQLite-compatible equivalents (strftime, datetime('now')).
- What happens when foreign key constraints reference tables that don't exist yet? Migrations are reordered or foreign keys are added after table creation.
- What happens when a user tries to access the application and the SQLite file doesn't exist? The application creates the database file automatically on first migration.
- What happens when multiple users access the application simultaneously? SQLite handles concurrent reads; writes are serialized. For a single-user or small-team app, this is acceptable.
- What happens when the database file is corrupted? The application should handle the error gracefully and log the issue; no automated repair is attempted.
- What happens when a backup CSV file references MySQL-specific formats? The backup/restore system is updated to work with SQLite-compatible data formats.

## Requirements

### Functional Requirements

#### Database Migration

- **FR-001**: System MUST configure SQLite as the default database driver in the application configuration.
- **FR-002**: System MUST create the `database/database.sqlite` file automatically if it does not exist when migrations run.
- **FR-003**: All existing migrations MUST be reviewed and updated to remove MySQL-specific features (ENUM types, FULLTEXT indexes, raw MySQL SQL functions, stored procedures, triggers).
- **FR-004**: ENUM column types MUST be replaced with VARCHAR with check constraints or string validation at the application layer.
- **FR-005**: FULLTEXT indexes MUST be removed or replaced with LIKE-based searches with performance consideration.
- **FR-006**: Raw MySQL SQL in migrations (DATE_FORMAT, NOW(), UNIX_TIMESTAMP, etc.) MUST be replaced with SQLite equivalents (strftime, datetime('now'), strftime('%s', ...)).
- **FR-007**: Foreign key constraints MUST use SQLite's foreign key syntax, and `PRAGMA foreign_keys = ON` MUST be enabled at connection time.
- **FR-008**: The SQLite database file MUST reside in the `database/` directory of the Laravel application.
- **FR-009**: All test configurations MUST use SQLite in-memory database (as already configured in Pest tests).

#### Application Configuration

- **FR-010**: The `.env.example` file MUST be updated to use SQLite as the default database driver.
- **FR-011**: The `config/database.php` file MUST include a SQLite connection configuration with the correct path to `database/database.sqlite`.
- **FR-012**: All environment-specific `.env` configurations (local, testing, production) MUST use SQLite where applicable.
- **FR-013**: The application MUST start and function correctly without MySQL installed on the host machine.

#### Data Migration

- **FR-014**: A data migration script MUST be provided to transfer existing MySQL data to SQLite.
- **FR-015**: The migration script MUST export all tables from MySQL and import them into SQLite, preserving relationships and data types.
- **FR-016**: The migration script MUST report any errors encountered during the transfer.
- **FR-017**: The migration script MUST handle ENUM-to-VARCHAR conversion automatically.

#### Deployment

- **FR-018**: The built React frontend MUST be bundled and served by the Laravel backend (not requiring a separate Node.js dev server).
- **FR-019**: A `start.bat` file MUST be provided that launches the PHP built-in development server pointing to the Laravel application's `public/` directory.
- **FR-020**: All runtime dependencies MUST be documented in a README or deployment guide.
- **FR-021**: The application MUST be packaged as a self-contained folder that can be copied to another Windows PC.

#### Validation

- **FR-022**: All CRUD operations for members, payments, benefits, and settings MUST be verified against SQLite.
- **FR-023**: Authentication (register, login, logout, token management) MUST work correctly with SQLite.
- **FR-024**: Report generation, PDF/Excel export, and backup/restore MUST function correctly with SQLite.
- **FR-025**: The analytics dashboard MUST display correct data with SQLite.

### Key Entities

- **SQLite Database File**: The single file (`database/database.sqlite`) that stores all application data. No separate database server required.
- **Migration Files**: Laravel migration PHP files that define the database schema. Existing migrations must be updated to be SQLite-compatible.
- **Migration Script (MySQL to SQLite)**: A standalone PHP or Laravel command that exports data from MySQL and imports it into SQLite.
- **Backup File (existing)**: CSV backup file format — must continue to be importable/exportable with SQLite data.
- **Start Script (`start.bat`)**: Windows batch file that launches the PHP built-in server to serve the application.

## Success Criteria

### Measurable Outcomes

- **SC-001**: After running migrations with SQLite, all application tables are created in `database/database.sqlite` and are accessible via Eloquent models without errors.
- **SC-002**: All existing Pest tests pass when run with SQLite in-memory database (no MySQL dependency).
- **SC-003**: A user can complete the full authentication flow (register, login, logout) with SQLite without any errors.
- **SC-004**: A user can create, view, update, and delete at least one record in each entity (member, payment, benefit, setting) with SQLite.
- **SC-005**: A user can generate at least one report type and export to PDF and Excel without errors using SQLite data.
- **SC-006**: An administrator can create a backup and restore from it with SQLite data without errors.
- **SC-007**: The analytics dashboard loads with correct chart data when using SQLite.
- **SC-008**: The application starts and is accessible via `http://localhost:8000` by running `start.bat` on a clean Windows PC with only PHP installed.
- **SC-009**: The data migration script successfully transfers a MySQL database with test data (5+ tables, 100+ records) to SQLite with 100% data accuracy (verifiable by record count and spot-checking values).
- **SC-010**: No MySQL-related error messages appear in application logs during normal operation.

## Assumptions

- PHP 8.3+ with SQLite3 extension enabled is available on the target Windows PC (SQLite3 extension is bundled with PHP by default since PHP 5.4).
- The SQLite database file path is `database/database.sqlite` relative to the Laravel application root.
- Laravel's Eloquent ORM abstracts most database differences — the primary changes needed are in migration files and raw SQL queries.
- The application is accessed by a single user or a small concurrent user group — SQLite's write-locking behavior is acceptable for this scale.
- Foreign key support is enabled via `PRAGMA foreign_keys = ON` in the database connection configuration.
- No stored procedures, triggers, or views exist that need to be migrated — only table schemas and data.
- Existing Pest tests already use SQLite in-memory and will serve as the primary validation for migration correctness.
- The built-in PHP development server (`php artisan serve`) is sufficient for local/standalone deployment — no Apache/Nginx required.
