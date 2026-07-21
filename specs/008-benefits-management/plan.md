# Implementation Plan: Benefits Management

**Branch**: `` | **Date**: 2026-07-05 | **Spec**: [spec.md](./spec.md)

**Input**: Feature specification from `specs/008-benefits-management/spec.md`

## Summary

Implement a complete Benefits Management module for the Senior Citizens Association Management System. The feature covers Benefit Types (CRUD with deactivation instead of deletion when referenced), Benefit Records (create/read/update/delete for benefits received by members), and a Benefits tab on the Member Profile displaying chronological history with totals. The feature follows the established Laravel backend (Repository + Service + Controller pattern) and React frontend (page + component + service pattern) conventions.

## Technical Context

**Language/Version**: PHP 8.2+ (backend) / JavaScript (React 19.2.x, JSX, frontend)

**Primary Dependencies**:
- Backend: Laravel 12.x, Laravel Sanctum (API token auth) — no new runtime dependencies
- Frontend: react-router-dom 7.x (routing), axios 1.18.x (HTTP client), bootstrap 5.3.x + react-bootstrap 2.x (CSS/components) — no new dependencies

**Storage**: MySQL 8.4 LTS (development), in-memory SQLite (test isolation)

**Testing**: Pest 3.x (backend) with RefreshDatabase + in-memory SQLite; Vitest (frontend) with jsdom

**Target Platform**: Modern browsers (Chrome, Firefox, Safari, Edge — last 2 major versions)

**Project Type**: Web application (Laravel backend API + React SPA frontend)

**Performance Goals**:
- Benefit type list (paginated) response <500ms p95 for page sizes up to 50 records
- Benefit history for any member <1s regardless of record count
- Benefit type search results <1s for up to 100 benefit types
- All API responses use existing JSON envelope pattern

**Constraints**:
- Backend: All code under `apps/backend/`; PSR-12 style; PHPStan level 6
- Frontend: Bootstrap 5 as CSS framework (no Tailwind); WCAG 2.1 AA; responsive mobile-first
- Existing Repository + Service pattern must be used for backend business logic
- Sanctum token auth on all benefit management endpoints
- Form Request classes for validation
- No new npm or Composer dependencies unless absolutely necessary

**Scale/Scope**: Single-organization deployment; dozens of benefit types, potentially thousands of benefit records; all operations require authenticated staff user

## Constitution Check

*GATE: Passed before Phase 0. Post-design re-evaluation complete.*

**Constitution Gates** (project conventions derived from existing features):

| Gate | Criteria | Status |
|------|----------|--------|
| **I - Code Quality** | PSR-12, PHPStan level 6, no dead code | ✅ (established conventions; follows existing patterns) |
| **II - Testing** | Pest backend, Vitest frontend; critical features tested | ✅ (Benefit Type CRUD + Benefit recording + Member Profile display are critical) |
| **III - Laravel & React Standards** | Thin controllers, Service classes, Form Requests, Eloquent, reusable components | ✅ (follows Member/Payment patterns established in 006/007) |
| **IV - UX Consistency** | Consistent design, error/loading/empty states, responsive, WCAG 2.1 AA | ✅ (Bootstrap components + existing page layout patterns) |
| **V - Frontend Standards** | CSS framework from package.json; never mix frameworks | ✅ (Bootstrap 5 confirmed in package.json) |
| **VI - Performance** | API <200ms p95, bundle <500KB gzipped, no N+1, eager loading | ✅ (small datasets; eager load relationships) |
| **VII - Security** | Sanctum + bcrypt, input validation, .env.example only, XSS/CSRF protection | ✅ (all operations behind sanctum auth; FormRequest validation) |
| **VIII - AI Code Gen** | Inspect before modify, reuse existing patterns | ✅ (follows Member/Payment management patterns) |
| **IX - Maintainability** | Follow existing architecture, avoid unnecessary abstractions | ✅ (straightforward CRUD + validation; no new patterns needed) |

**Complexity Justification**: No complexity violations. Standard Laravel CRUD with composite foreign key relationships — same patterns already established in Member Management (006) and Payments (007).

## Project Structure

### Documentation (this feature)

```text
specs/008-benefits-management/
├── plan.md              # This file
├── spec.md              # Feature specification
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/
│   └── api.md           # API contract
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
│   │   │   ├── BenefitTypeController.php           # [NEW] Benefit Type CRUD controller
│   │   │   └── BenefitController.php               # [NEW] Benefit record controller
│   │   └── Requests/
│   │       ├── StoreBenefitTypeRequest.php          # [NEW] Create benefit type validation
│   │       ├── UpdateBenefitTypeRequest.php         # [NEW] Update benefit type validation
│   │       └── StoreBenefitRequest.php              # [NEW] Create/update benefit validation
│   ├── Models/
│   │   ├── BenefitType.php                          # [NEW] Benefit Type Eloquent model
│   │   └── Benefit.php                              # [NEW] Benefit record Eloquent model
│   ├── Repositories/
│   │   ├── BenefitTypeRepository.php                # [NEW] Benefit Type data access
│   │   └── BenefitRepository.php                    # [NEW] Benefit record data access
│   └── Services/
│       ├── BenefitTypeService.php                   # [NEW] Benefit Type business logic
│       └── BenefitService.php                       # [NEW] Benefit record business logic
├── database/
│   └── migrations/
│       ├── [timestamp]_create_benefit_types_table.php # [NEW] Benefit Types table migration
│       └── [timestamp]_create_benefits_table.php      # [NEW] Benefits table migration
├── routes/
│   └── api.php                                      # [UPDATED] Add benefit type + benefit routes
└── tests/
    └── Feature/
        └── Api/
            ├── BenefitTypeTest.php                   # [NEW] Benefit Type CRUD tests
            └── BenefitTest.php                       # [NEW] Benefit record tests

apps/frontend/
├── src/
│   ├── components/
│   │   ├── benefits/
│   │   │   ├── BenefitTypeList.jsx                  # [NEW] Benefit type table with search
│   │   │   ├── BenefitTypeForm.jsx                  # [NEW] Create/edit benefit type form
│   │   │   ├── BenefitForm.jsx                      # [NEW] Record benefit for member form
│   │   │   └── MemberBenefits.jsx                   # [NEW] Benefits tab on member profile
│   │   └── Pagination.jsx                           # [UNCHANGED] Existing pagination
│   ├── pages/
│   │   └── BenefitsPage.jsx                         # [NEW] Benefit types management page
│   ├── services/
│   │   ├── benefitTypeService.js                    # [NEW] Benefit Type API calls
│   │   └── benefitService.js                        # [NEW] Benefit record API calls
│   ├── App.jsx                                      # [UPDATED] Add /benefits route
│   └── components/
│       ├── Sidebar.jsx                              # [UPDATED] Add Benefits nav link
│       └── pages/
│           └── MemberProfilePage.jsx                 # [UPDATED] Add Benefits tab
```

**Structure Decision**: Follows the existing `apps/backend/` and `apps/backend/` scaffold conventions. Backend adds two controllers, two models, two repositories, two services, three form requests, and two migrations — mirroring the Payment Management (007) structure. Frontend adds a `benefits/` component directory, two service modules, a new page, and updates to existing pages/routes.

## Complexity Tracking

No complexity violations identified. Standard Laravel backend + React frontend architecture. Repository + Service pattern is an existing convention established in Phase 1/006/007.

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| — | — | — |

## Constitution Compliance

- [x] Follows Laravel & React standards
- [x] Uses existing project architecture
- [x] No unnecessary dependencies introduced
- [x] UI framework determined from package.json (Bootstrap 5)
- [x] Responsive design considered
- [x] Validation implemented (FormRequest classes)
- [x] Security considerations addressed (Sanctum auth on all endpoints)
- [x] Performance considerations addressed (eager loading, pagination, search indexing)
