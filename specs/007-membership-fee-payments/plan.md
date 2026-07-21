# Implementation Plan: Membership Fee Payments

**Branch**: `` | **Date**: 2026-07-05 | **Spec**: [spec.md](./spec.md)

**Input**: Feature specification from `specs/007-membership-fee-payments/spec.md`

## Summary

Implement monthly membership fee payment tracking for the Senior Citizens Association Management System. Staff users can record payments (preventing duplicates for the same member/month/year), view payment history with running totals, see outstanding unpaid months, and search/filter payment records.

## Technical Context

**Language/Version**: PHP 8.2+ (backend) / TypeScript with React 19.2.x (frontend)

**Primary Dependencies**:
- Backend: Laravel 12.x, Laravel Sanctum (API token auth)
- Frontend: react-router-dom 7.x (routing), axios 1.18.x (HTTP client), bootstrap 5.x (CSS framework), react-bootstrap 2.x (React components)

**Storage**: MySQL 8.4 LTS (development), in-memory SQLite (test isolation)

**Testing**: Pest 3.x (backend) with in-memory SQLite; Vitest 4.1.x (frontend)

**Target Platform**: Modern browsers (Chrome, Firefox, Safari, Edge — last 2 major versions); local-only installation on Windows/Linux/macOS

**Project Type**: Web application (Laravel backend API + React SPA frontend)

**Performance Goals**: Payment recording response <2s; payment history page load <2s for any member; duplicate detection response <1s

**Constraints**:
- Backend: All code under `apps/backend/`; PSR-12 style; PHPStan level 6
- Frontend: Bootstrap 5 as CSS framework; WCAG 2.1 AA; responsive mobile-first
- MySQL as primary database, SQLite for tests
- Repository + Service pattern on backend (established convention)
- Sanctum token-based auth (established from Phase 003)

**Scale/Scope**: Single-organization local deployment; up to several thousand members with monthly payments tracked over multiple years

## Constitution Check

*GATE: Passed before Phase 0. Post-design re-evaluation complete.*

**Constitution Gates** (from `.specify/memory/constitution.md`):

| Gate | Criteria | Status |
|------|----------|--------|
| **I - Code Quality** | PSR-12, PHPStan level 6, TypeScript strict, no dead code | ✅ (established conventions; no new code generated yet) |
| **II - Testing** | Pest backend, Vitest frontend; critical features tested | ✅ (payment recording and duplicate prevention are critical features — will be tested) |
| **III - Laravel & React Standards** | Thin controllers, Service classes, Form Requests, Eloquent, reusable components | ✅ (follows established patterns from previous features) |
| **IV - UX Consistency** | Consistent design, error/loading/empty states, responsive, WCAG 2.1 AA | ✅ (Bootstrap components will be used; existing Dashboard shell reused) |
| **V - Frontend Standards** | CSS framework from package.json; never mix frameworks | ✅ (Bootstrap 5 confirmed in package.json) |
| **VI - Performance** | API <200ms p95, bundle <500KB gzipped, no N+1, eager loading | ✅ (small dataset; eager loading for member+payment queries) |
| **VII - Security** | Sanctum + bcrypt, input validation, .env.example only, XSS/CSRF protection | ✅ (all operations behind sanctum auth; Form Request validation) |
| **VIII - AI Code Gen** | Inspect before modify, reuse existing patterns | ✅ (follows existing Member management patterns) |
| **IX - Maintainability** | Follow existing architecture, avoid unnecessary abstractions | ✅ (straightforward CRUD + validation; no new patterns needed) |

**Complexity Justification**: No complexity violations. Standard Laravel CRUD with composite uniqueness validation — same patterns already established in Member Management (006).

## Project Structure

### Documentation (this feature)

```text
specs/007-membership-fee-payments/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
└── contracts/           # Phase 1 output
```

### Source Code (repository root)

```text
apps/backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── PaymentController.php      # [NEW] Payment CRUD endpoints
│   │   └── Requests/
│   │       └── RecordPaymentRequest.php        # [NEW] Payment validation + duplicate check
│   ├── Models/
│   │   └── Payment.php                         # [NEW] Payment Eloquent model
│   ├── Repositories/
│   │   └── PaymentRepository.php               # [NEW] Payment data access
│   └── Services/
│       └── PaymentService.php                  # [NEW] Payment business logic
├── database/
│   └── migrations/
│       └── [timestamp]_create_payments_table.php # [NEW] Payments table migration
├── routes/
│   └── api.php                                 # [UPDATED] Add payment routes
└── tests/
    └── Feature/
        └── Api/
            └── PaymentTest.php                 # [NEW] Payment endpoint tests

apps/frontend/
├── src/
│   ├── components/
│   │   └── payments/
│   │       ├── PaymentForm.tsx                 # [NEW] Record payment form
│   │       ├── PaymentHistory.tsx              # [NEW] Payment history list with running total
│   │       ├── OutstandingMonths.tsx           # [NEW] Outstanding unpaid months display
│   │       └── PaymentFilters.tsx              # [NEW] Search/filter controls
│   ├── pages/
│   │   └── PaymentsPage.tsx                    # [NEW] Main payments page (tabs for record/history/outstanding)
│   ├── services/
│   │   └── paymentService.ts                   # [NEW] Payment API calls
│   └── types/
│       └── payment.ts                          # [NEW] Payment TypeScript interfaces
├── src/
│   └── App.tsx                                 # [UPDATED] Add /payments route
└── tests/
    └── components/
        └── payments/
            └── PaymentForm.test.tsx            # [NEW] Payment form tests
```

**Structure Decision**: Follows existing `apps/backend/` and `apps/frontend/` conventions. Backend adds Controller, Request, Model, Repository, Service, Migration, and Route files mirroring the Member Management (006) structure. Frontend adds a `payments/` component directory, a service module, and a type definition file — matching the established pattern of feature-based organization.

## Complexity Tracking

> **Fill ONLY if Constitution Check has violations that must be justified**

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| — | — | — |

## Constitution Compliance

- [x] Follows Laravel & React standards
- [x] Uses existing project architecture
- [x] No unnecessary dependencies introduced
- [x] UI framework determined from package.json (Bootstrap 5)
- [x] Responsive design considered
- [x] Validation implemented (Form Request for payment creation)
- [x] Security considerations addressed (Sanctum auth on all payment endpoints)
- [x] Performance considerations addressed (eager loading, pagination)
