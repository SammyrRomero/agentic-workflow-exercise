# Research: Reports Module

## Resolved Decisions

### Decision 1: PDF Generation Library

**Decision**: barryvdh/laravel-dompdf

**Rationale**:
- Most widely adopted Laravel PDF package (30M+ downloads, actively maintained)
- Renders HTML/CSS to PDF via DomPDF — natural fit with Laravel Blade templates
- Supports headers, footers, page numbers, and complex table layouts needed for official reports
- Simple API: `PDF::loadView('reports.members.member-list', $data)->download('report.pdf')`
- Lightweight — no dependency on headless browsers or external services
- Well-documented with extensive community support

**Alternatives considered**:
- spatie/laravel-pdf: Uses Chromium-based PDF generation (Browsershot under the hood); better rendering fidelity but requires Puppeteer/headless Chromium (~300MB), which adds deployment complexity. Overkill for table-based reports.
- niklasravnsborg/laravel-pdf: MPDF wrapper — good for complex layouts but heavier than DomPDF for simple table reports.
- Browser-native PDF (window.print() → Save as PDF): Works for on-screen but not for server-side batch exports. Not suitable as primary PDF solution.

### Decision 2: Excel Generation Library

**Decision**: maatwebsite/laravel-excel (Laravel Excel)

**Rationale**:
- The de facto standard for Laravel Excel exports, 20M+ downloads
- Supports exporting Eloquent collections directly with `->download($filename, \Maatwebsite\Excel\Excel::XLSX)`
- Export classes can be defined per report type for reusable, configurable exports
- Handles large datasets efficiently via chunking
- Built-in styling support for column headers and formatting
- Well-integrated with Laravel's response system

**Alternatives considered**:
- PhpSpreadsheet (direct): Lower-level, more verbose — Laravel Excel wraps this already.
- CSV export: Simpler but not Excel (.xlsx) format as required; could be a fallback but not a replacement.

### Decision 3: Report Endpoint Architecture

**Decision**: Single `ReportController` with one method per report type, delegating to `ReportService`

**Rationale**:
- 12 report types with shared concerns (pagination, filtering, sorting, totals) — a single controller with named methods avoids duplication
- `ReportService` handles all query/filter/aggregation logic, keeping controllers thin
- Each report type is a named method (e.g., `memberList()`, `monthlyCollection()`, `benefitsReleased()`) — clear URL structure
- Export endpoints are separate methods on the same controller returning file downloads instead of JSON
- Consistent with existing pattern: one controller per feature (MemberController, PaymentController, BenefitController)

**API Structure**:
```
GET  /api/reports/members                  → memberList (filters: status, name, date_from, date_to, sort_by, sort_order, per_page, page)
GET  /api/reports/members/birthdays        → birthdaysByMonth (filters: month, year, sort_by, sort_order, per_page, page)
GET  /api/reports/payments/monthly         → monthlyCollection (filters: month, year, member_id, sort_by, sort_order, per_page, page)
GET  /api/reports/payments/history/{member}→ paymentHistory (filters: sort_by, sort_order, per_page, page)
GET  /api/reports/payments/unpaid          → unpaidFees (filters: month, year, sort_by, sort_order, per_page, page)
GET  /api/reports/payments/summary-month   → collectionSummaryByMonth (filters: year)
GET  /api/reports/payments/summary-year    → collectionSummaryByYear
GET  /api/reports/benefits                 → benefitsReleased (filters: member_id, benefit_type_id, status, date_from, date_to, sort_by, sort_order, per_page, page)
GET  /api/reports/benefits/history/{member}→ benefitHistory (filters: sort_by, sort_order, per_page, page)
GET  /api/reports/benefits/summary-type    → benefitsSummaryByType
GET  /api/reports/benefits/date-range      → benefitsByDateRange (filters: date_from, date_to, sort_by, sort_order, per_page, page)

# Export endpoints (same filters, return file download):
GET  /api/reports/members/export/pdf       → exportMemberListPDF
GET  /api/reports/members/export/excel     → exportMemberListExcel
... (similar for each report type)
```

### Decision 4: Frontend Report Page Architecture

**Decision**: Single `ReportsPage` with a report type selector (dropdown with category groupings) and a dynamic report viewer area.

**Rationale**:
- 12 report types share the same UI pattern (filters + table + actions) — a unified page eliminates repetitive code
- Report selector dropdown switches which data is fetched and which columns/filters are displayed
- Filter controls are dynamically rendered based on the selected report type's requirements
- Export buttons always available and call the appropriate export endpoint
- Consistent with existing single-page-per-feature pattern (MembersPage, PaymentsPage, BenefitsPage)

**UI Structure**:
```
ReportsPage
├── ReportSelector (dropdown: Member Reports / Fee Reports / Benefits Reports groupings)
├── ReportHeader (association name, report title, generated date, totals)
├── ReportFilters (dynamic inputs based on selected report type)
├── ReportActions (Print, Export PDF, Export Excel buttons)
├── ReportTable (paginated data with sortable columns)
├── Pagination (existing component)
└── ReportEmptyState (shown when no data matches filters)
```

### Decision 5: ReportService Query Approach

**Decision**: Direct Eloquent queries with eager loading, scopes, and aggregation — not Repository classes.

**Rationale**:
- Reports are read-only queries with complex filtering, not CRUD operations — Repository pattern adds unnecessary abstraction for query-only operations
- DashboardService (existing) already uses direct Eloquent queries for aggregation — precedent exists
- Reports need GROUP BY, SUM, COUNT aggregation that don't map well to Repository methods
- Filter composition (multiple optional filters applied dynamically) is cleaner with direct query builder usage
- Models already have relevant scopes (Member::active(), Member::inactive(), Payment::forYear(), etc.)

### Decision 6: No New Database Migrations

**Rationale**: The Reports Module is a read-only presentation layer over existing entities. All required data (members, payments, benefits, benefit types) is already stored with the necessary attributes. No new tables, columns, or indexes are needed — existing indexes on `payment_month`, `payment_year`, `release_date`, `birthdate` (added by prior features) are sufficient.
