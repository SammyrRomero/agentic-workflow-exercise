# Tasks: Reports Module - Gap Fixes

**Input**: Bug report — Benefits History by Member (`benefit-history`), Benefits Summary by Benefit Type (`summary-type`), and Benefits Released by Date Range (`benefits-date-range`) do not generate results. Audit revealed additional gaps in Payment History by Member (`payment-history`) and missing export support across multiple reports.

**Root Cause Analysis**:
- `benefit-history` in `apps/frontend/src/pages/ReportsPage.jsx:178` has `fetchFn: null` — no data is ever fetched, the component short-circuits on `if (!config?.fetchFn) return`
- `benefit-history` and `payment-history` have no member selector filter in `apps/frontend/src/components/reports/ReportFilters.jsx`
- Export endpoints (backend routes, controller methods, Blade views, Excel export classes) are missing for: Benefit History, Summary by Type, Date Range, Payment History, Unpaid Fees, Summary Month, Summary Year
- Frontend export config is missing for all the above report types

**Format**: `[ID] [P] [Story] Description with exact file path`

---

## Phase 1: Fix Benefits History by Member (US10) — Broken fetchFn & Missing Exports

**Goal**: Benefits History by Member report renders data when a member is selected, with filters, sorting, totals, and full PDF/Excel export support.

**Independent Test**: Select "Benefits History by Member" from the report selector — a member dropdown appears. Choose a member with benefits — paginated benefit history table loads with member name, PSCA number, and total benefits in the header. Export PDF downloads a PDF with all records.

- [x] T001 [US10] Add member selection filter to `apps/frontend/src/components/reports/ReportFilters.jsx` — add a `<select>` or typeahead input that populates `filters.member_id` when `reportType === 'benefit-history'`. Use existing members API (`/api/members`) to fetch member options.
- [x] T002 [US10] Wire `fetchFn` in `apps/frontend/src/pages/ReportsPage.jsx` for `benefit-history` config entry (line 178): set `fetchFn: (filters) => reportService.getBenefitHistory(filters.member_id, filters)`. Requires member_id from the filter.
- [x] T003 [US10] Create backend export routes in `apps/backend/routes/api.php` for benefit history: `GET /api/reports/benefits/history/{member}/export/pdf` and `GET /api/reports/benefits/history/{member}/export/excel` mapped to new controller methods.
- [x] T004 [US10] Add `exportBenefitHistoryPDF(Request, int $member)` and `exportBenefitHistoryExcel(Request, int $member)` methods to `apps/backend/app/Http/Controllers/ReportController.php` — use `ReportService::benefitHistory()` to fetch all records (large per_page), render PDF via DomPDF + Blade view, or Excel via BenefitsExport.
- [x] T005 [US10] Add `exportBenefitHistory()` function in `apps/frontend/src/services/reportService.js` — calls `exportReport('benefits/history/${memberId}', filters, format)`.
- [x] T006 [US10] Wire `exportPDF` and `exportExcel` in `apps/frontend/src/pages/ReportsPage.jsx` `benefit-history` config entry (lines 179-180): set `exportPDF: (filters) => reportService.exportBenefitHistory(filters.member_id, filters, 'pdf')` and `exportExcel: (filters) => reportService.exportBenefitHistory(filters.member_id, filters, 'excel')`.

---

## Phase 2: Add Exports for Benefits Summary by Type (US11) & Benefits Released by Date Range (US12)

**Goal**: Benefits Summary by Type and Benefits Released by Date Range reports have full PDF/Excel export support. Both already have working fetch functions.

**Independent Test**: Select "Benefits Summary by Type" — click Export PDF — verify a PDF downloads with all benefit types, counts, and totals. Select "Benefits Released by Date Range" — pick a date range — click Export Excel — verify an XLSX downloads with all records in the range.

- [x] T007 [P] [US11] Create backend export routes in `apps/backend/routes/api.php` for summary by type: `GET /api/reports/benefits/summary-type/export/pdf` and `GET /api/reports/benefits/summary-type/export/excel`.
- [x] T008 [P] [US11] Add `exportBenefitsSummaryByTypePDF()` and `exportBenefitsSummaryByTypeExcel()` methods to `apps/backend/app/Http/Controllers/ReportController.php` — use `ReportService::benefitsSummaryByType()` data, render PDF via `reports/benefits/summary-type.blade.php`, create `BenefitsSummaryExport.php` Excel class.
- [x] T009 [P] [US11] Create `apps/backend/app/Exports/BenefitsSummaryExport.php` implementing `FromCollection`, `WithHeadings`, `WithMapping` — columns: Benefit Type, Count, Total Amount.
- [x] T010 [P] [US11] Add `exportBenefitsSummaryByType()` function in `apps/frontend/src/services/reportService.js`.
- [x] T011 [P] [US11] Wire `exportPDF` and `exportExcel` in `apps/frontend/src/pages/ReportsPage.jsx` `summary-type` config entry (lines 192-193).
- [x] T012 [P] [US12] Create backend export routes in `apps/backend/routes/api.php` for date range: `GET /api/reports/benefits/date-range/export/pdf` and `GET /api/reports/benefits/date-range/export/excel`.
- [x] T013 [P] [US12] Add `exportBenefitsByDateRangePDF(Request)` and `exportBenefitsByDateRangeExcel(Request)` methods to `apps/backend/app/Http/Controllers/ReportController.php` — use `ReportService::benefitsByDateRange()` data (large per_page for all records), render PDF via `reports/benefits/date-range.blade.php`, use existing `BenefitsExport` for Excel.
- [x] T014 [P] [US12] Add `exportBenefitsByDateRange()` function in `apps/frontend/src/services/reportService.js`.
- [x] T015 [P] [US12] Wire `exportPDF` and `exportExcel` in `apps/frontend/src/pages/ReportsPage.jsx` `benefits-date-range` config entry (lines 201-202).

---

## Phase 3: Fix Payment History by Member (US5) — Broken fetchFn & Missing Exports

**Goal**: Payment History by Member report renders data when a member is selected, with sorting, totals, and full PDF/Excel export support.

**Independent Test**: Select "Payment History by Member" — a member dropdown appears. Choose a member with payments — paginated payment history table loads with member name, PSCA number, and total paid in the header. Export PDF downloads all records.

- [x] T016 [US5] Add member selection filter to `apps/frontend/src/components/reports/ReportFilters.jsx` — when `reportType === 'payment-history'`, render the same member dropdown/typeahead (can share the member fetch logic with benefit-history).
- [x] T017 [US5] Wire `fetchFn` in `apps/frontend/src/pages/ReportsPage.jsx` for `payment-history` config entry (line 112): set `fetchFn: (filters) => reportService.getPaymentHistory(filters.member_id, filters)`.
- [x] T018 [US5] Create backend export routes in `apps/backend/routes/api.php` for payment history: `GET /api/reports/payments/history/{member}/export/pdf` and `GET /api/reports/payments/history/{member}/export/excel`.
- [x] T019 [US5] Add `exportPaymentHistoryPDF(Request, int $member)` and `exportPaymentHistoryExcel(Request, int $member)` methods to `apps/backend/app/Http/Controllers/ReportController.php` — use `ReportService::paymentHistory()` with large per_page, render PDF via `reports/payments/payment-history.blade.php`, use `PaymentsExport` for Excel.
- [x] T020 [US5] Add `exportPaymentHistory()` function in `apps/frontend/src/services/reportService.js`.
- [x] T021 [US5] Wire `exportPDF` and `exportExcel` in `apps/frontend/src/pages/ReportsPage.jsx` `payment-history` config entry (lines 113-114).

---

## Phase 4: Add Exports for Remaining Fee Reports (US6, US7, US8)

**Goal**: Unpaid Fees, Collection Summary by Month, and Collection Summary by Year reports have PDF/Excel export support.

**Independent Test**: Select "Unpaid Fees" — pick month/year — click Export PDF — verify PDF downloads with all unpaid members. Select "Collection Summary by Month" — pick a year — click Export Excel — verify all 12 months with totals are exported.

- [x] T022 [P] [US6] Create backend export routes and controller methods for unpaid fees PDF/Excel in `apps/backend/routes/api.php` and `apps/backend/app/Http/Controllers/ReportController.php` — `GET /api/reports/payments/unpaid/export/pdf` and `/export/excel`. Use `ReportService::unpaidFees()` with large per_page.
- [x] T023 [P] [US6] Add `exportUnpaidFees()` function in `apps/frontend/src/services/reportService.js`. Wire `exportPDF` and `exportExcel` in `apps/frontend/src/pages/ReportsPage.jsx` `unpaid-fees` config entry.
- [x] T024 [P] [US7] Create backend export routes and controller methods for collection summary by month PDF/Excel — `GET /api/reports/payments/summary-month/export/pdf` and `/export/excel`. Use `ReportService::collectionSummaryByMonth()` data.
- [x] T025 [P] [US7] Create `apps/backend/app/Exports/SummaryMonthExport.php` implementing `FromCollection`, `WithHeadings`, `WithMapping` — columns: Month, Total Collected.
- [x] T026 [P] [US7] Add `exportSummaryMonth()` function in `apps/frontend/src/services/reportService.js`. Wire `exportPDF` and `exportExcel` in `apps/frontend/src/pages/ReportsPage.jsx` `summary-month` config entry.
- [x] T027 [P] [US8] Create backend export routes and controller methods for collection summary by year PDF/Excel — `GET /api/reports/payments/summary-year/export/pdf` and `/export/excel`. Use `ReportService::collectionSummaryByYear()` data.
- [x] T028 [P] [US8] Create `apps/backend/app/Exports/SummaryYearExport.php` implementing `FromCollection`, `WithHeadings`, `WithMapping` — columns: Year, Total Collected.
- [x] T029 [P] [US8] Add `exportSummaryYear()` function in `apps/frontend/src/services/reportService.js`. Wire `exportPDF` and `exportExcel` in `apps/frontend/src/pages/ReportsPage.jsx` `summary-year` config entry.

---

## Phase 5: Tests

**Goal**: All benefit and payment reports have test coverage including empty state, filtering, and export endpoints.

- [x] T030 [P] [US10] Add test in `apps/backend/tests/Feature/Api/ReportTest.php` for `benefitHistory` endpoint — create member + benefit, verify history returns correct data with total_benefits_received.
- [x] T031 [P] [US10] Add test for benefit history empty state — query history for member with no benefits, verify empty benefits array and zero total.
- [x] T032 [P] [US11] Add test for `benefitsSummaryByType` — create benefit types with and without benefits, verify correct per-type totals with zero-fill.
- [x] T033 [P] [US12] Add test for `benefitsByDateRange` — create benefits with different dates, verify filter returns only records within range.
- [x] T034 [P] [US12] Add test for benefits by date range validation — omit date_from, verify 422 error.
- [x] T035 [P] [US5] Add test for `paymentHistory` — create member with payments, verify history returns all payments with correct total.
- [x] T036 [P] [US5] Add test for payment history empty state — member with no payments, verify empty state.
- [x] T037 [P] [US6+7+8] Add tests for unpaid fees, summary month, and summary year — verify correct filtering, zero-fill for months with no data, grand total accuracy.
- [x] T038 [P] [US10+11+12] Add export endpoint tests for benefit history PDF/Excel, summary type PDF/Excel, date range PDF/Excel — verify content type and download.
- [x] T039 [P] [US5+6+7+8] Add export endpoint tests for payment history PDF/Excel, unpaid PDF/Excel, summary month PDF/Excel, summary year PDF/Excel.

---

## Phase 6: Polish & Cross-Cutting

- [x] T040 [P] Run full backend test suite: `cd apps/backend && php artisan test` — fix any failures.
- [x] T041 [P] Run PHPStan level 6: `cd apps/backend && ./vendor/bin/phpstan analyse --level=6` — fix any violations.
- [x] T042 [P] Run frontend lint: `cd apps/frontend && npm run lint` — fix any violations.
- [x] T043 [P] Run TypeScript type check: `cd apps/frontend && npx tsc --noEmit` — fix any violations.
- [x] T044 [P] Verify all 14 report types in `apps/frontend/src/pages/ReportsPage.jsx` REPORT_CONFIG have non-null fetchFn, exportPDF, and exportExcel (except summary reports which are non-paginated).
- [x] T045 [P] Verify all 14 report types have filter content rendered in `apps/frontend/src/components/reports/ReportFilters.jsx` — no report type should fall through to `filterContent = null` without intent.

---

## Dependency Graph

```
Phase 1 (US10 - Benefit History) ──────────────┐
Phase 2 (US11+US12 - Summary Type + Date Range) ├── all independent, can be parallel
Phase 3 (US5 - Payment History) ────────────────┘
Phase 4 (US6+7+8 - Fee Reports) ─── Phase 5 (Tests) ─── Phase 6 (Polish)
```

**Parallel opportunities**:
- Phases 1, 2, 3, and 4 can run in parallel (they affect different config entries, controller methods, routes, and service functions)
- Phase 5 depends on Phase 1-4 completion (tests validate the endpoints created in those phases)
- Phase 6 is the final validation pass

**MVP scope**: Phase 1 only (fix Benefits History by Member) — this is the most impactful fix as the report currently generates no data at all.

---

## Implementation Strategy

### Backend Pattern for New Export Endpoints

Each new export endpoint follows this pattern:

```php
// routes/api.php
Route::get('/benefits/history/{member}/export/pdf', [ReportController::class, 'exportBenefitHistoryPDF']);
Route::get('/benefits/history/{member}/export/excel', [ReportController::class, 'exportBenefitHistoryExcel']);

// ReportController.php
public function exportBenefitHistoryPDF(Request $request, int $member)
{
    $data = $this->reportService->benefitHistory(
        memberId: $member,
        perPage: 1000000,  // Get all records for export
        page: 1,
    );

    $pdf = Pdf::loadView('reports.benefits.benefit-history', [
        'title' => 'Benefits History',
        'generatedAt' => now()->toDateTimeString(),
        'benefits' => collect($data['benefits']),
        'memberName' => $data['member_name'],
        'pscaNumber' => $data['psca_number'],
        'totalBenefits' => $data['total_benefits_received'],
    ]);

    return $pdf->download("Benefits_History-{$data['member_name']}-" . now()->format('Y-m-d') . '.pdf');
}
```

### Frontend Pattern for New Export Functions

```js
// reportService.js
export function exportBenefitHistory(memberId, filters = {}, format = 'pdf') {
  return exportReport(`benefits/history/${memberId}`, filters, format)
}

// ReportsPage.jsx config entry
'benefit-history': {
  // ...
  fetchFn: (filters) => reportService.getBenefitHistory(filters.member_id, filters),
  exportPDF: (filters) => reportService.exportBenefitHistory(filters.member_id, filters, 'pdf'),
  exportExcel: (filters) => reportService.exportBenefitHistory(filters.member_id, filters, 'excel'),
}
```

### Member Selector Filter Pattern

For `benefit-history` and `payment-history` in `ReportFilters.jsx`, add a member dropdown that fetches members from the API:

```jsx
const renderMemberSelect = () => (
  <div className="col-md-3">
    <label className="form-label">Member</label>
    <select className="form-select" value={filters.member_id || ''} onChange={(e) => handleChange('member_id', e.target.value)}>
      <option value="">Select member</option>
      {members.map((m) => (
        <option key={m.id} value={m.id}>{m.full_name} ({m.psca_number})</option>
      ))}
    </select>
  </div>
)
```

Add a `useEffect` to fetch members list when report type switches to `benefit-history` or `payment-history`.

---

## Notes

- [P] tasks = different files, no dependencies — can run in parallel
- [Story] label maps task to specific user story
- No new database migrations needed — all source entities already exist
- For route ordering in `api.php`, place member-specific routes (`history/{member}`) before general routes to avoid route collision
- All export endpoints must include ALL filtered records (not limited to pagination)
- Run `php artisan route:list` after adding routes to verify URL structure
- Run `php artisan test --filter="ReportTest"` after Phase 5 to verify all tests pass
- The `getBenefitData()` method in `ReportService` already exists for generic benefit exports — can be reused for benefit history and date range exports
