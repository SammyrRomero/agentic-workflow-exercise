# Implementation Plan: Member Management

**Branch**: `` | **Date**: 2026-07-05 | **Spec**: [spec.md](./spec.md)

**Input**: Feature specification from `specs/006-member-management/spec.md`

## Summary

Implement full CRUD (Create, Read, Update, Soft Delete) for senior citizen member records with real-time age computation from birthdate, unique member_number validation, partial-match search by member number or name, and server-side paginated member listing. The feature spans a Laravel backend (Member model, migration, repository, service, form request, controller, API routes, Pest tests) and a React frontend (member list page, create/edit forms, profile view, search bar with pagination controls).

## Technical Context

**Language/Version**: PHP 8.3+ (backend) / JavaScript (React 19.2.x, JSX, frontend)

**Primary Dependencies**: 
- Backend: Laravel 12.x, Sanctum (API token auth) — no new runtime dependencies
- Frontend: react-router-dom 7.x (routing), axios 1.18.x (HTTP client), bootstrap 5.x + react-bootstrap 2.x (CSS) — no new dependencies

**Storage**: MySQL for development, SQLite in-memory for tests (existing project setup)

**Testing**: Pest 4.x (backend) with RefreshDatabase + in-memory SQLite; Vitest (frontend) with jsdom + React Testing Library

**Target Platform**: Modern browsers (Chrome, Firefox, Safari, Edge — last 2 major versions)

**Project Type**: Web application (Laravel API backend + React SPA frontend)

**Performance Goals**: 
- Member list paginated response <500ms p95 for page sizes up to 50 records
- Search results <1s for up to 10,000 member records
- Age computed on read (no storage overhead)
- All API responses use existing JSON envelope pattern

**Constraints**: 
- Backend: All code under `apps/backend/`; PSR-12 style; PHPStan level 6; thin controllers with Service layer
- Frontend: Bootstrap 5 CSS (no Tailwind); WCAG 2.1 AA; responsive mobile-first
- Existing Repository + Service pattern must be used for backend business logic
- Sanctum token auth on all member endpoints
- Form Request classes for validation
- No new npm or Composer dependencies unless absolutely necessary

**Scale/Scope**: Single-organization deployment; member records expected to grow to thousands; all operations require authenticated staff user

## Constitution Check

*GATE: Post-design re-evaluation complete.*

**Constitution Gates** (from `.specify/memory/constitution.md`):

| Gate | Criteria | Status |
|------|----------|--------|
| **I - Code Quality** | PSR-12, PHPStan level 6, TypeScript strict, no dead code | ✅ (PHP backend; frontend uses JSX not TSX; follow existing patterns) |
| **II - Testing** | Pest backend, Vitest frontend; critical features tested | ✅ (Pest for Member CRUD tests; Vitest + RTL for member pages) |
| **III - Laravel & React Standards** | Thin controllers, Service classes, Form Requests, Eloquent, reusable components | ✅ (MemberService for business logic, MemberRequest for validation, Member model with Eloquent, reusable form components) |
| **IV - UX Consistency** | Consistent design, error/loading/empty states, responsive, WCAG 2.1 AA | ✅ (Follow existing Bootstrap layout patterns; loading spinners; error alerts; empty state for no results) |
| **V - Frontend Standards** | CSS framework from package.json; never mix frameworks | ✅ (Bootstrap 5 confirmed in package.json; react-bootstrap available) |
| **VI - Performance** | API <200ms p95, bundle <500KB gzipped, no N+1, eager loading | ✅ (Server-side pagination; search indexing on name columns; eager load relationships if any) |
| **VII - Security** | Sanctum + bcrypt, input validation, .env.example only, XSS/CSRF protection | ✅ (Sanctum auth middleware on all member routes; FormRequest validation; search input sanitized) |
| **VIII - AI Code Gen** | Inspect before modify, reuse existing patterns | ✅ (Follow AuthController/AuthService/MemberRepository pattern established in Phase 1) |
| **IX - Maintainability** | Follow existing architecture, avoid unnecessary abstractions | ✅ (MemberService + MemberRepository mirrors existing AuthService + UserRepository) |

**Complexity Justification**: No complexity violations. MembersController delegates to MembersService which uses MemberRepository, matching the existing auth architecture. No new architectural patterns introduced.

## Project Structure

### Documentation (this feature)

```text
specs/006-member-management/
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
│   │   │   └── MemberController.php        # [NEW] CRUD + restore controller
│   │   └── Requests/
│   │       └── StoreMemberRequest.php       # [NEW] Create member validation
│   │       └── UpdateMemberRequest.php      # [NEW] Update member validation
│   ├── Models/
│   │   └── Member.php                       # [NEW] Member Eloquent model (SoftDeletes)
│   ├── Repositories/
│   │   └── MemberRepository.php             # [NEW] Member data access + search
│   └── Services/
│       └── MemberService.php                # [NEW] Member business logic
├── database/
│   └── migrations/
│       └── [timestamp]_create_members_table.php  # [NEW] Members table migration
├── routes/
│   └── api.php                              # [UPDATED] Add member routes
└── tests/
    └── Feature/
        └── Api/
            └── MemberTest.php               # [NEW] Member CRUD integration tests

apps/frontend/
├── src/
│   ├── components/
│   │   ├── members/
│   │   │   ├── MemberForm.jsx               # [NEW] Create/edit member form
│   │   │   ├── MemberList.jsx               # [NEW] Paginated member table
│   │   │   ├── MemberProfile.jsx            # [NEW] Member detail view
│   │   │   └── MemberSearchBar.jsx          # [NEW] Search input component
│   │   └── Pagination.jsx                   # [NEW] Reusable pagination controls
│   ├── pages/
│   │   ├── MembersPage.jsx                  # [NEW] Member list page
│   │   ├── MemberCreatePage.jsx             # [NEW] Create member page
│   │   ├── MemberEditPage.jsx               # [NEW] Edit member page
│   │   └── MemberProfilePage.jsx            # [NEW] Member profile page
│   ├── services/
│   │   └── memberService.js                 # [NEW] Member API service module
│   └── App.jsx                              # [UPDATED] Add member routes
├── src/context/
│   └── useAuth.js                           # [UNCHANGED] Existing auth hook
└── src/components/
    ├── Sidebar.jsx                          # [UPDATED] Add member nav links
    └── ProtectedRoute.jsx                   # [UNCHANGED] Existing auth guard
```

**Structure Decision**: Follows the existing `apps/backend/` and `apps/frontend/` scaffold conventions. Backend adds Member model, MemberController, MemberService, MemberRepository, StoreMemberRequest, UpdateMemberRequest — mirroring the existing auth architecture. Frontend adds feature modules under `src/components/members/` and `src/pages/`, with a new `memberService.js` following the pattern of `api.js`.

## Complexity Tracking

No complexity violations identified. Standard Laravel backend + React frontend architecture. Repository + Service pattern is an existing convention established in Phase 1.

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| — | — | — |

## Constitution Compliance

- [x] Follows Laravel & React standards
- [x] Uses existing project architecture
- [x] No unnecessary dependencies introduced
- [x] UI framework determined from package.json (Bootstrap 5 confirmed)
- [x] Responsive design considered
- [x] Validation implemented (FormRequest classes)
- [x] Security considerations addressed (Sanctum auth, input sanitization)
- [x] Performance considerations addressed (server-side pagination, search indexing)
