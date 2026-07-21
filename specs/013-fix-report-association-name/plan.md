# Implementation Plan: Fix Report Association Name

**Branch**: `` | **Date**: 2026-07-12 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/013-fix-report-association-name/spec.md`

## Summary

Fix the Reports module to display the association name from General Settings (`settings` table, key `association_name`) instead of the currently hardcoded "Philippine Senior Citizens Association" string. Changes span the backend PDF layout, the backend report service, the frontend report header component, and the frontend reports page. No new models, migrations, or dependencies are required.

## Technical Context

**Language/Version**: PHP 8.3+ (backend) / JavaScript (React 19.2.x, JSX, frontend)

**Primary Dependencies**: Laravel 12.x, Laravel Sanctum, barryvdh/laravel-dompdf (PDF), maatwebsite/laravel-excel (Excel) — all existing; no new dependencies.

**Storage**: MySQL 8.4 LTS (development), in-memory SQLite (test isolation) — existing `settings` table stores the `association_name` key-value pair.

**Testing**: Pest 3.x (backend) with RefreshDatabase + in-memory SQLite; Vitest 4.1.x (frontend) with jsdom.

**Target Platform**: Modern browsers (Chrome, Firefox, Safari, Edge — last 2 major versions).

**Project Type**: Web application (Laravel API backend + React SPA frontend).

**Performance Goals**: Association name lookup must add <5ms overhead to report responses (single cached DB query or eager-loaded setting).

**Constraints**:
- Backend: All code under `apps/backend/`; PSR-12 style; PHPStan level 6
- Frontend: Bootstrap 5 as CSS framework; WCAG 2.1 AA; responsive
- Existing Controller → Service → Repository pattern must be followed
- Sanctum token auth on all report endpoints
- No new models, migrations, or dependencies
- Association name must resolve dynamically — no hardcoded fallbacks

**Scale/Scope**: Single-organization deployment; affects all 14 report types. This is a data-display fix with no data mutation.

## Constitution Check

*GATE: Passed before Phase 0. Post-design re-evaluation complete.*

**Constitution Gates** (project conventions derived from existing features):

| Gate | Criteria | Status |
|------|----------|--------|
| **I - Code Quality** | PSR-12, PHPStan level 6, no dead code | ✅ (minimal changes to existing code; follows established conventions) |
| **II - Testing** | Pest backend, Vitest frontend; critical features tested | ✅ (existing report tests should continue to pass; new assertions verify association name) |
| **III - Laravel & React Standards** | Thin controllers, Service classes, Form Requests, Eloquent, reusable components | ✅ (follows existing patterns; setting lookup via Eloquent; frontend prop passing) |
| **IV - UX Consistency** | Consistent design, error/loading/empty states, responsive, WCAG 2.1 AA | ✅ (only the header text content changes; no layout or behavior modifications) |
| **V - Frontend Standards** | CSS framework from package.json; never mix frameworks | ✅ (Bootstrap 5 confirmed in package.json) |
| **VI - Performance** | API <200ms p95 for standard endpoints, bundle <500KB gzipped, no N+1, eager loading | ✅ (single cached setting lookup — negligible overhead) |
| **VII - Security** | Sanctum + bcrypt, input validation, .env.example only, XSS/CSRF protection | ✅ (no new endpoints; no data mutation; read-only setting lookup) |
| **VIII - AI Code Gen** | Inspect before modify, reuse existing patterns | ✅ (modifies existing files only; follows existing pattern for setting access) |
| **IX - Maintainability** | Follow existing architecture, avoid unnecessary abstractions | ✅ (minimal changes; uses existing `Setting` model; no new patterns) |

**Complexity Justification**: No complexity violations identified. This is a targeted data-display fix with zero new architecture, dependencies, or patterns.

## Project Structure

### Documentation (this feature)

```text
specs/013-fix-report-association-name/
├── plan.md              # This file
├── spec.md              # Feature specification
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── contracts/
│   └── api.md           # API contract for report association name changes
├── checklists/
│   └── requirements.md  # Quality checklist
└── tasks.md             # Phase 2 output (created by /speckit.tasks)
```

### Source Code (repository root)

```text
apps/backend/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ReportController.php     # [UPDATED] 11 PDF export methods pass $associationName to Blade views
│   ├── Services/
│   │   └── ReportService.php            # [UPDATED] All report methods return association_name in response
│   └── Resources/views/reports/
│       └── layouts/
│           └── report.blade.php         # [UPDATED] Use $associationName variable instead of hardcoded string
├── routes/
│   └── api.php                          # [UNCHANGED]
└── tests/
    └── Feature/
        └── Api/
            └── ReportTest.php           # [UPDATED] Add assertions for association_name in responses

apps/frontend/
├── src/
│   ├── pages/
│   │   └── ReportsPage.jsx              # [UPDATED] Fetch association name and pass to ReportHeader
│   └── components/
│       └── reports/
│           └── ReportHeader.jsx          # [UPDATED] Accept associationName prop, remove hardcoded string
└── tests/
    └── components/
        └── reports/
            └── ReportsPage.test.jsx      # [UPDATED] Add tests for association name display
```

**Structure Decision**: Web application with separate `apps/backend/` and `apps/frontend/` directories, matching the existing monorepo layout. All changes are modifications to existing files — no new directories or files are created, and no existing structure is altered.

## Complexity Tracking

No complexity violations identified. This fix modifies existing files only and introduces zero new dependencies, models, migrations, or architectural patterns.

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| None | — | — |

## Constitution Compliance

- [x] Follows Laravel & React standards
- [x] Uses existing project architecture
- [x] No unnecessary dependencies introduced
- [x] UI framework determined from package.json (Bootstrap 5)
- [x] Responsive design considered (no layout changes)
- [x] Validation implemented (N/A — read-only fix)
- [x] Security considerations addressed (no new endpoints, no data mutation)
- [x] Performance considerations addressed (single cached setting lookup)
