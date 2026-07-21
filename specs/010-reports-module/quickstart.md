# Quickstart: Reports Module Validation Guide

## Prerequisites

- Backend server running: `cd apps/backend && php artisan serve`
- Frontend dev server running: `cd apps/frontend && npm run dev`
- Database seeded with test data (members, payments, benefits)
- Authenticated user token (login via POST /api/login or frontend login page)

## Quick Validation Scenarios

### Scenario 1: Load Complete Member List Report

1. Navigate to `/reports` in the browser
2. Select "Complete Member List" from the report type dropdown
3. Verify:
   - Report header shows association name, "Complete Member List" title, and current date/time
   - Paginated member table loads within 2 seconds
   - Columns: Name, PSCA Number, Status, Contact, Birth Date
   - Total member count displayed in header

**Expected**: Members table renders with data (or empty state if no members exist)

### Scenario 2: Apply Status Filter

1. On the Complete Member List, select "Active" from the Status filter
2. Click "Generate" or wait for auto-refresh
3. Verify: Only members with Active status appear in the table

**Expected**: Filtered results match status selection

### Scenario 3: Verify Empty State

1. Select a filter combination that matches no records (e.g., a date range far in the past)
2. Verify: Message "No records match the selected filters" is displayed
3. Verify: Table body is empty with no errors

**Expected**: Empty state message, no error alerts

### Scenario 4: Test PDF Export

1. Load any report with data
2. Click "Export PDF"
3. Verify: A PDF file downloads
4. Open the PDF and verify:
   - Association name and report title are displayed at top
   - Date generated is shown
   - All filtered records are included (not just current page)
   - Page numbers on multi-page PDFs
   - Table formatting is clear and readable

**Expected**: Properly formatted PDF with all data

### Scenario 5: Test Excel Export

1. Load any report with data
2. Click "Export Excel"
3. Verify: An .xlsx file downloads
4. Open the file and verify:
   - Column headers match the report columns
   - All filtered records are included
   - Data values are correct

**Expected**: Properly formatted Excel file with all data

### Scenario 6: Test Birthday Report

1. Select "Members with Birthdays This Month" from report selector
2. Select a month (e.g., January) from the month dropdown
3. Verify: Only members with birthdays in January appear
4. Change month selection and verify data updates

**Expected**: Monthly birthday filtering works correctly

### Scenario 7: Test Sorting

1. Load any report with data
2. Click on a sortable column header (e.g., "Member Name")
3. Verify: Records re-sort alphabetically A→Z
4. Click again: Records re-sort Z→A
5. Verify: Sort indicator (arrow) shows current direction

**Expected**: Sorting works in both directions

### Scenario 8: Test Collection Summary by Month

1. Select "Collection Summary by Month" from report selector
2. Select a year that has payment data
3. Verify:
   - Table shows all 12 months with total collections per month
   - Months with no data display 0 (zero)
   - Grand total shown in header
   - All 12 months included in PDF/Excel exports

**Expected**: Monthly summary with correct totals

### Scenario 9: Test Benefits Summary by Type

1. Select "Benefits Summary by Benefit Type"
2. Verify:
   - Each benefit type has total amount and count
   - Grand total shown in header
   - Benefit types with no distributions display zero

**Expected**: Benefit type summary with correct aggregation

### Scenario 10: Verify Print Functionality

1. Load any report
2. Click "Print"
3. Verify: Browser print dialog opens
4. Verify print preview: Report is formatted with headers, margins suitable for official records

**Expected**: Print dialog opens with properly formatted report

## Backend Validation (API)

### Smoke Test (cURL)

```bash
# Get Sanctum token first
TOKEN=$(curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}' | jq -r '.data.token')

# Test member list report
curl -s http://localhost:8000/api/reports/members \
  -H "Authorization: Bearer $TOKEN" | jq .

# Test with filters
curl -s "http://localhost:8000/api/reports/members?status=Active&sort_by=name&sort_order=asc" \
  -H "Authorization: Bearer $TOKEN" | jq .

# Test PDF export
curl -s -o report.pdf http://localhost:8000/api/reports/members/export/pdf \
  -H "Authorization: Bearer $TOKEN"

# Test Excel export
curl -s -o report.xlsx http://localhost:8000/api/reports/members/export/excel \
  -H "Authorization: Bearer $TOKEN"
```

### Run Tests

```bash
# Backend tests
cd apps/backend && php artisan test --filter="Report"

# Frontend tests
cd apps/frontend && npm test -- --reports
```

## Expected Outcomes

| Scenario | Expected Result | Pass/Fail |
|----------|----------------|-----------|
| S1: Member list loads | Paginated table with correct columns | |
| S2: Status filter works | Only matching status members shown | |
| S3: Empty state | "No records match" message | |
| S4: PDF export | All records in formatted PDF | |
| S5: Excel export | All records in .xlsx file | |
| S6: Birthday filter | Correct monthly birthdays | |
| S7: Sorting | Records sort A→Z, Z→A | |
| S8: Monthly summary | 12 months with totals | |
| S9: Benefit type summary | Per-type totals with grand total | |
| S10: Print | Print dialog with formatted report | |
