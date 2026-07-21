# Implementation Plan: SQLite Database Migration

**Branch**: `` | **Date**: 2026-07-10 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `/specs/012-sqlite-migration/spec.md`

**Note**: This template is filled in by the `/speckit.plan` command.

## Summary

Migrate the existing PSCA-MMS application from MySQL to SQLite as the primary database. The project is already well-prepared — migrations use only portable Laravel schema builder calls, `config/database.php` defaults to `sqlite`, and `.env.example` already sets `DB_CONNECTION=sqlite`. The primary work areas are: (1) rewrite the backup/restore service to use SQLite-native strategies (file copy, `VACUUM INTO`, `.dump`) instead of MySQL CLI tools and raw MySQL SQL; (2) update configuration and env vars accordingly; (3) provide a data migration script for teams with existing MySQL data; (4) create a `start.bat` for Windows standalone deployment with the built React frontend bundled into Laravel's `public/` directory.

## Technical Context

**Language/Version**: PHP 8.3+, Laravel 12.x

**Primary Dependencies**: SQLite3 PHP extension (bundled with PHP since 5.4), Laravel framework (full SQLite PDO support)

**Storage**: SQLite (replacing MySQL) — single file at `database/database.sqlite`

**Testing**: Pest 3.x (backend), Vitest 4.1.x (frontend)

**Target Platform**: Windows standalone (PHP built-in server via `start.bat`), also supports standard Laravel environments

**Project Type**: Web application (Laravel backend + React frontend)

**Performance Goals**: <200ms p95 API response time; SQLite write-serialization acceptable for single/small-team use

**Constraints**: No MySQL installed; single SQLite file; no Node.js runtime required on client machine

**Scale/Scope**: Single-user or small-team deployment; database up to ~100MB

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

- [x] Follows Laravel & React standards — uses Eloquent, migrations, service classes; no Blade views required
- [x] Uses existing project architecture — no new patterns introduced
- [x] No unnecessary dependencies introduced — SQLite support is built into PHP and Laravel
- [x] UI framework determined from package.json — Bootstrap (no impact)
- [x] Responsive design considered — no UI changes needed
- [x] Validation implemented — no new validation needed
- [x] Security considerations addressed — SQLite file permissions, no SQL injection vectors introduced
- [x] Performance considerations addressed — SQLite WAL mode, appropriate indexes

**Gate Result: PASS** — No violations. Constitution compliance confirmed.

## Project Structure

### Documentation (this feature)

```text
specs/012-sqlite-migration/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/           # Phase 1 output
└── tasks.md             # Phase 2 output (created by /speckit.tasks)
```

### Source Code (repository root)

```text
apps/backend/
├── app/
│   ├── Services/
│   │   └── BackupService.php          # REWRITE for SQLite
│   └── Console/Commands/
│       └── MigrateToSqlite.php        # NEW: MySQL-to-SQLite data migration script
├── config/
│   ├── database.php                   # UPDATE: ensure SQLite connection is primary
│   └── backup.php                     # UPDATE: SQLite backup strategy config
├── database/
│   └── database.sqlite                # NEW: auto-created by first migration
├── .env.example                       # UPDATE: remove MySQL references, document SQLite
├── public/
│   └── assets/                        # COPY: built React frontend bundle
├── start.bat                          # NEW: Windows launcher script
└── DEPLOYMENT.md                      # NEW: deployment guide
```

**Structure Decision**: Follows existing monorepo conventions. All changes are within `apps/backend/`. No new top-level directories.

## Complexity Tracking

> *No constitution violations detected — no complexity justification needed.*

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| — | — | — |

## Constitution Compliance

- [x] Follows Laravel & React standards
- [x] Uses existing project architecture
- [x] No unnecessary dependencies introduced
- [x] UI framework determined from package.json (Bootstrap)
- [x] Responsive design considered — no UI changes
- [x] Validation implemented — no new validation
- [x] Security considerations addressed
- [x] Performance considerations addressed
