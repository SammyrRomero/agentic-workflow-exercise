# Implementation Plan: Analytics Dashboard

**Branch**: `` | **Date**: 2026-07-05 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/009-analytics-dashboard/spec.md`

## Summary

Replace the placeholder dashboard with a functional analytics dashboard that aggregates data from the Member Management (006), Membership Fee Payments (007), and Benefits Management (008) modules. The dashboard displays summary statistics cards, recent activity lists, quick information panels (birthdays, unpaid fees), monthly charts for fee collections and benefits released, and quick action navigation buttons.

## Technical Context

**Language/Version**: PHP 8.3+ (backend), Node.js 22.x LTS (frontend)

**Primary Dependencies**: Laravel 12.x (backend), React 19.2.x + Bootstrap 5.3.x (frontend), Chart.js + react-chartjs-2 (new)

**Storage**: MySQL 8.4 LTS

**Testing**: Pest 4.x (backend), Vitest 4.1.x (frontend)

**Target Platform**: Web (server + browser)

**Project Type**: Web application (Laravel API backend + React SPA frontend)

**Performance Goals**: Dashboard API response <500ms at p95, dashboard page render <3 seconds

**Constraints**: Must use existing Bootstrap 5.x CSS framework; no mixing of CSS frameworks; no unnecessary dependencies

**Scale/Scope**: Single dashboard page aggregating data from 3 existing modules; read-only; responsive desktop layout

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

### Code Quality (Section I)
- [x] PHP code MUST adhere to PSR-12 — enforced via Pint
- [x] React code MUST follow ESLint + Prettier conventions
- [x] Static analysis MUST pass (PHPStan level 6, TypeScript strict)
- [ ] No dead code, commented-out code, or debug artifacts
- Reason: Standard enforcement. Dashboard will follow existing patterns.

### Testing Standards (Section II)
- [x] Backend tests SHOULD use Pest
- [x] Frontend tests SHOULD use Vitest
- [x] Critical features (financial calculations, data integrity) MUST be tested
- [ ] Test suite MUST pass before merging
- Reason: Dashboard aggregates financial data (fee collections, benefits). Tests required for accuracy.

### Laravel & React Standards (Section III)
- [x] Keep controllers thin — DashboardController delegates to DashboardService
- [x] Place business logic in Service classes — DashboardService handles all aggregation
- [x] Use Eloquent relationships — add hasMany to Member model
- [x] Build reusable React components — StatCard, RecentActivityList, etc.
- [x] Keep components focused on single responsibility

### User Experience Consistency (Section IV)
- [x] Handle error, loading, and empty states
- [x] Use consistent JSON envelope
- [x] No horizontal scrolling
- [x] Responsive (desktop-friendly)
- [x] Meet WCAG 2.1 AA accessibility standards
- [x] Use pagination for database-backed lists (recent activities limited to 10)

### Frontend Standards (Section V)
- [x] CSS framework determined from package.json: Bootstrap 5.3.x
- [x] Use Bootstrap exclusively (no Tailwind mixing)
- [x] Prefer utility classes before custom CSS

### Performance Requirements (Section VI)
- [x] No N+1 database queries — use single aggregated queries
- [x] Database indexes on queried columns (release_date, payment_month, payment_year, birthdate)
- [x] Bundle size <500KB gzipped — Chart.js adds ~70KB gzipped
- Reason: Chart.js is the only new dependency. At ~70KB gzipped, the budget stays under 500KB.

### Security & Data Integrity (Section VII)
- [x] Authentication via Sanctum (existing)
- [x] Dashboard is read-only — no data mutation

### AI Code Generation (Section VIII)
- [x] Inspect package.json — Bootstrap confirmed
- [x] Reuse existing components (Sidebar, TopNav, Pagination patterns)
- [x] No unnecessary new dependencies (only Chart.js + react-chartjs-2)

### Maintainability (Section IX)
- [x] Follow existing project architecture (Controller → Service → Repository or direct Eloquent queries)
- [x] Keep components focused on single responsibility
- [x] No unnecessary abstractions

**GATE Status**: PASS — No violations. Only Chart.js is a new dependency, justified by the chart requirements (cannot be reasonably achieved with Bootstrap alone).

## Project Structure

### Documentation (this feature)

```text
specs/009-analytics-dashboard/
├── plan.md              # This file
├── research.md          # Phase 0 — research findings
├── data-model.md        # Phase 1 — data model documentation
├── quickstart.md        # Phase 1 — validation guide
├── contracts/
│   └── api-dashboard.md # API contract for dashboard endpoint
├── checklists/
│   └── requirements.md  # Spec quality checklist
└── spec.md              # Feature specification
```

### Source Code (repository root)

```text
apps/backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── DashboardController.php    # NEW — single index() method
│   │   └── Requests/                      # No new form requests
│   ├── Models/
│   │   └── Member.php                     # MODIFY — add relationships + scopes
│   ├── Services/
│   │   └── DashboardService.php           # NEW — aggregation queries
│   └── Repositories/                      # No new repositories
├── database/
│   └── migrations/                        # No new migrations
├── routes/
│   └── api.php                            # MODIFY — add GET /api/dashboard
└── tests/
    └── Feature/
        └── Api/
            └── DashboardTest.php          # NEW — dashboard tests

apps/frontend/
├── src/
│   ├── components/
│   │   ├── dashboard/
│   │   │   ├── StatCard.jsx              # NEW — single metric card
│   │   │   ├── StatCardGroup.jsx         # NEW — card layout container
│   │   │   ├── RecentActivityList.jsx    # NEW — recent items list
│   │   │   ├── QuickInfoPanel.jsx        # NEW — birthdays/unpaid panel
│   │   │   ├── MonthlyChart.jsx          # NEW — chart component (fee/benefit)
│   │   │   └── QuickActions.jsx          # NEW — action button bar
│   │   ├── Sidebar.jsx                   # No changes needed
│   │   ├── TopNav.jsx                    # No changes needed
│   │   └── ProtectedRoute.jsx            # No changes needed
│   ├── pages/
│   │   └── DashboardPage.jsx             # REWRITE — full dashboard
│   ├── services/
│   │   ├── api.js                        # No changes
│   │   ├── dashboardService.js           # NEW — API call wrapper
│   │   └── ...                           # Existing services unchanged
│   └── hooks/
│       └── ...                           # Existing hooks unchanged
├── package.json                          # MODIFY — add chart.js, react-chartjs-2
└── tests/
    └── pages/
        └── DashboardPage.test.jsx        # REWRITE — test new dashboard
```

**Structure Decision**: Web application with separate `backend/` and `frontend/` directories, matching the existing monorepo layout.

## Complexity Tracking

No complexity violations identified. The dashboard follows existing architectural patterns.

## Constitution Compliance

- [x] Follows Laravel & React standards
- [x] Uses existing project architecture
- [x] No unnecessary dependencies introduced (Chart.js justified)
- [x] UI framework determined from package.json (Bootstrap)
- [x] Responsive design considered
- [x] Validation implemented (backend input sanitization)
- [x] Security considerations addressed (authentication required)
- [x] Performance considerations addressed (single endpoint, aggregated queries)
