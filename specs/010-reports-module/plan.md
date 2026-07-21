# Implementation Plan: Reports Module

**Branch**: `` | **Date**: 2026-07-06 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/010-reports-module/spec.md`

## Summary

Implement a comprehensive Reports Module for the Senior Citizens Association Management System covering 12 report types across 3 categories: Member Reports (Complete Member List, Active, Inactive, Deceased, Birthdays by Month), Membership Fee Reports (Monthly Collection, Payment History, Unpaid Fees, Collection Summary by Month/Year), and Benefits Reports (Benefits Released, Benefits History, Benefits Summary by Type, Benefits Released by Date Range). Reports support on-screen paginated preview, print, PDF export, and Excel export with filters, sorting, and report totals. The backend follows the existing Controller → Service → Repository pattern, adding a ReportController and ReportService. The frontend adds a Reports page and report viewer component with export capabilities.

## Technical Context

**Language/Version**: PHP 8.3+ (backend) / JavaScript (React 19.2.x, JSX, frontend)

**Primary Dependencies**:
- Backend: Laravel 12.x, Laravel Sanctum — existing; barryvdh/laravel-dompdf (PDF), maatwebsite/laravel-excel (Excel)
- Frontend: react-router-dom 7.x, axios 1.18.x, bootstrap 5.3.x + react-bootstrap 2.x — existing; no new frontend dependencies expected

**Storage**: MySQL 8.4 LTS (development), in-memory SQLite (test isolation) — existing

**Testing**: Pest 3.x (backend) with RefreshDatabase + in-memory SQLite; Vitest 4.1.x (frontend) with jsdom

**Target Platform**: Modern browsers (Chrome, Firefox, Safari, Edge — last 2 major versions)

**Project Type**: Web application (Laravel API backend + React SPA frontend)

**Performance Goals**:
- Report API responses <3s p95 for filtered queries against 10K members / 50K payments / 20K benefits
- PDF/Excel exports generate within 10s for typical dataset sizes
- On-screen pagination loads within 2s per page
- All API responses use existing JSON envelope pattern

**Constraints**:
- Backend: All code under `apps/backend/`; PSR-12 style; PHPStan level 6
- Frontend: Bootstrap 5 as CSS framework (no Tailwind); WCAG 2.1 AA; responsive
- Existing Controller → Service → Repository pattern must be used
- Sanctum token auth on all report endpoints
- No new model migrations needed — all source entities (Member, Payment, Benefit, BenefitType) already exist
- Reports are read-only — no data mutation endpoints

**Scale/Scope**: 12 report types across 3 categories; single-organization deployment; all operations require authenticated staff user

## Constitution Check

*GATE: Passed before Phase 0. Post-design re-evaluation complete.*

**Constitution Gates** (project conventions derived from existing features):

| Gate | Criteria | Status |
|------|----------|--------|
| **I - Code Quality** | PSR-12, PHPStan level 6, no dead code | ✅ (established conventions; follows existing patterns) |
| **II - Testing** | Pest backend, Vitest frontend; critical features tested | ✅ (financial reports require accuracy testing) |
| **III - Laravel & React Standards** | Thin controllers, Service classes, Form Requests, Eloquent, reusable components | ✅ (follows existing patterns; no Form Requests needed — reports are read-only) |
| **IV - UX Consistency** | Consistent design, error/loading/empty states, responsive, WCAG 2.1 AA | ✅ (Bootstrap components + existing page layout patterns) |
| **V - Frontend Standards** | CSS framework from package.json; never mix frameworks | ✅ (Bootstrap 5 confirmed in package.json) |
| **VI - Performance** | API <200ms p95 for standard endpoints, bundle <500KB gzipped, no N+1, eager loading | ⚠️ (PDF/Excel libraries may impact backend performance; export time may exceed 200ms — acceptable for exports) |
| **VII - Security** | Sanctum + bcrypt, input validation, .env.example only, XSS/CSRF protection | ✅ (all endpoints behind sanctum auth; read-only queries; input sanitization via validated query params) |
| **VIII - AI Code Gen** | Inspect before modify, reuse existing patterns | ✅ (follows Member/Payment/Benefit patterns; no new architectural patterns) |
| **IX - Maintainability** | Follow existing architecture, avoid unnecessary abstractions | ✅ (reports are query-only; no new patterns needed) |

**Complexity Justification**: Minor performance gate note for VI — export endpoints (PDF/Excel) involve file generation which naturally exceeds the 200ms p95 target for standard endpoints. This is acceptable as exports are user-initiated actions with progress indication, not real-time API calls. PDF/Excel libraries are new dependencies but are essential for the report export feature requirements (cannot be achieved with existing dependencies).

## Project Structure

### Documentation (this feature)

```text
specs/010-reports-module/
├── plan.md              # This file
├── spec.md              # Feature specification
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/
│   └── api.md           # API contract for report endpoints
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
│   │   │   └── ReportController.php         # [NEW] Report endpoints (read-only)
│   │   └── Requests/                        # No new form requests (read-only queries)
│   ├── Models/
│   │   ├── Member.php                       # [UNCHANGED] Already has scopes (active/inactive/deceased/search)
│   │   ├── Payment.php                      # [UNCHANGED] Already has scopes (forYear/forMember)
│   │   ├── Benefit.php                      # [UNCHANGED] Already has scopes (forMember)
│   │   └── BenefitType.php                  # [UNCHANGED] Already has scopes
│   ├── Services/
│   │   └── ReportService.php                # [NEW] All report query + aggregation logic
│   ├── Exports/                             # [NEW directory] Export classes for PDF/Excel
│   │   ├── MembersExport.php                # [NEW] Member list Excel export
│   │   ├── PaymentsExport.php               # [NEW] Payments Excel export
│   │   └── BenefitsExport.php               # [NEW] Benefits Excel export
│   └── Reports/                             # [NEW directory] PDF report layout views
│       ├── layouts/
│       │   └── report.blade.php             # [NEW] Base report layout (header, footer, page numbers)
│       ├── members/
│       │   ├── member-list.blade.php        # [NEW] Complete/Active/Inactive/Deceased member list PDF
│       │   └── birthdays.blade.php          # [NEW] Birthdays by month PDF
│       ├── payments/
│       │   ├── monthly-collection.blade.php # [NEW] Monthly collection PDF
│       │   ├── payment-history.blade.php    # [NEW] Payment history by member PDF
│       │   ├── unpaid-fees.blade.php        # [NEW] Unpaid fees PDF
│       │   ├── summary-month.blade.php      # [NEW] Collection summary by month PDF
│       │   └── summary-year.blade.php       # [NEW] Collection summary by year PDF
│       └── benefits/
│           ├── benefits-released.blade.php  # [NEW] Benefits released PDF
│           ├── benefit-history.blade.php    # [NEW] Benefit history by member PDF
│           ├── summary-type.blade.php       # [NEW] Benefits summary by type PDF
│           └── date-range.blade.php         # [NEW] Benefits by date range PDF
├── database/
│   └── migrations/                          # No new migrations (no new tables)
├── config/
│   ├── dompdf.php                           # [NEW] DomPDF configuration (if using dompdf)
│   └── excel.php                            # [NEW] Laravel Excel configuration
├── routes/
│   └── api.php                              # [UPDATED] Add GET /api/reports/* routes
└── tests/
    └── Feature/
        └── Api/
            └── ReportTest.php               # [NEW] Report query and export tests

apps/frontend/
├── src/
│   ├── components/
│   │   ├── reports/
│   │   │   ├── ReportSelector.jsx           # [NEW] Report type dropdown with category groupings
│   │   │   ├── ReportTable.jsx              # [NEW] Generic paginated report data table
│   │   │   ├── ReportFilters.jsx            # [NEW] Filter controls (date range, member, status, month, year, type)
│   │   │   ├── ReportHeader.jsx             # [NEW] Report header (assoc name, title, date, totals)
│   │   │   ├── ReportActions.jsx            # [NEW] Print, PDF, Excel action buttons
│   │   │   └── ReportEmptyState.jsx         # [NEW] Empty state with configurable message
│   │   ├── Sidebar.jsx                      # [UPDATED] Add Reports nav link
│   │   └── Pagination.jsx                   # [UNCHANGED] Existing pagination component
│   ├── pages/
│   │   └── ReportsPage.jsx                  # [NEW] Main reports page with selector + viewer
│   ├── services/
│   │   ├── reportService.js                 # [NEW] Report API calls (query + export URLs)
│   │   └── ...                              # Existing services unchanged
│   ├── App.jsx                              # [UPDATED] Add /reports route
│   └── ...                                  # Existing files unchanged
├── package.json                             # No new frontend dependencies
└── tests/
    └── components/
        └── reports/
            └── ReportsPage.test.jsx         # [NEW] Report page tests
```

**Structure Decision**: Web application with separate `apps/backend/` and `apps/frontend/` directories, matching the existing monorepo layout. Backend introduces two new directories (`Exports/` for Laravel Excel export classes, `Reports/` for Blade PDF view templates) alongside the existing pattern. Frontend adds a `reports/` component directory following the feature-based convention used by `payments/` and `benefits/`.

## Complexity Tracking

No complexity violations identified. The reports module follows existing architectural patterns — query-only read operations, no new models or migrations needed.

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| New dependencies (PDF/Excel libs) | Required for report export feature | Existing dependencies cannot generate PDF/Excel files; these are the standard Laravel packages for this purpose |
| Blade views for PDF layouts | DomPDF renders HTML/CSS — Blade is the natural Laravel template engine for generating HTML-based PDF output | Building PDFs programmatically without templates would be less maintainable and harder to style |

## Constitution Compliance

- [x] Follows Laravel & React standards
- [x] Uses existing project architecture
- [x] PDF and Excel libraries justified — required for report export requirements
- [x] UI framework determined from package.json (Bootstrap 5)
- [x] Responsive design considered
- [x] Validation implemented (query parameter sanitization in ReportService)
- [x] Security considerations addressed (Sanctum auth on all report endpoints)
- [x] Performance considerations addressed (eager loading, pagination, optimized aggregation queries)
