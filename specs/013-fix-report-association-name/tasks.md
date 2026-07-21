# Tasks: Fix Report Association Name

**Input**: Design documents from `specs/013-fix-report-association-name/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/

**Tests**: Not included — no test tasks requested in spec. Existing test suite must continue to pass.

**Organization**: Tasks are grouped by user story to enable independent implementation.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3)
- Include exact file paths in descriptions

## Path Conventions

- **Backend**: `apps/backend/`
- **Frontend**: `apps/frontend/`

---

## Phase 1: Setup

**Purpose**: Project initialization — none needed. All dependencies and infrastructure are already in place. No new packages, migrations, or models required.

- [x] T001 Verify existing tools work: `cd apps/backend && php artisan test` and `cd apps/frontend && npm test` both pass before making changes

---

## Phase 2: Foundational — Backend ReportService adds `association_name` to all responses (US3)

**Purpose**: Core backend change that enables both US1 (frontend) and US2 (PDF exports). The `ReportService` reads the association name from settings and includes it in every report response.

**⚠️ CRITICAL**: Both US1 and US2 depend on this phase being complete.

**Independent Test**: Call any report API endpoint (e.g., `GET /api/reports/members`) and verify the response `data` object contains `association_name` matching the current value in General Settings.

- [x] T002 [P] [US3] Add `association_name` to `memberList()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T003 [P] [US3] Add `association_name` to `birthdaysByMonth()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T004 [P] [US3] Add `association_name` to `monthlyCollection()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T005 [P] [US3] Add `association_name` to `paymentHistory()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T006 [P] [US3] Add `association_name` to `unpaidFees()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T007 [P] [US3] Add `association_name` to `collectionSummaryByMonth()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T008 [P] [US3] Add `association_name` to `collectionSummaryByYear()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T009 [P] [US3] Add `association_name` to `benefitsReleased()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T010 [P] [US3] Add `association_name` to `benefitHistory()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T011 [P] [US3] Add `association_name` to `benefitsSummaryByType()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T012 [P] [US3] Add `association_name` to `benefitsByDateRange()` return array in `apps/backend/app/Services/ReportService.php`
- [x] T013 [US3] Run backend tests to confirm no regressions: `cd apps/backend && php artisan test`

**Checkpoint**: Foundation ready — all report API responses now include the association name. Frontend and PDF export changes can proceed in parallel.

---

## Phase 3: User Story 1 — On-Screen Report Header Shows Association Name (Priority: P1) 🎯 MVP

**Goal**: The frontend report header displays the association name from General Settings instead of the hardcoded value.

**Independent Test**: Set Association Name in General Settings to "Test Association", load any report in the browser, and verify the report header displays "Test Association".

- [x] T014 [P] [US1] Update `ReportHeader.jsx` in `apps/frontend/src/components/reports/ReportHeader.jsx` to accept and display `associationName` prop, removing the hardcoded "Philippine Senior Citizens Association" string
- [x] T015 [US1] Update `ReportsPage.jsx` in `apps/frontend/src/pages/ReportsPage.jsx` to extract `association_name` from report API response and pass it as `associationName` prop to `ReportHeader`
- [x] T016 [US1] Run frontend tests: `cd apps/frontend && npm test`

**Checkpoint**: At this point, US1 should be fully functional — on-screen reports display the association name from settings.

---

## Phase 4: User Story 2 — PDF/Exported Reports Show Association Name (Priority: P1)

**Goal**: PDF and Excel exported reports display the association name from General Settings instead of the hardcoded value.

**Independent Test**: Set Association Name in General Settings to "Test Association", export any report to PDF, and verify the PDF header and footer display "Test Association".

- [x] T017 [P] [US2] Update `report.blade.php` in `apps/backend/resources/views/reports/layouts/report.blade.php` to use `$associationName` variable instead of hardcoded string (both header `div.association` and footer sections)
- [x] T018 [P] [US2] Update `exportBirthdaysPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T019 [P] [US2] Update `exportMemberListPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T020 [P] [US2] Update `exportMonthlyCollectionPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T021 [P] [US2] Update `exportPaymentHistoryPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T022 [P] [US2] Update `exportUnpaidFeesPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T023 [P] [US2] Update `exportSummaryMonthPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T024 [P] [US2] Update `exportSummaryYearPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T025 [P] [US2] Update `exportBenefitsReleasedPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T026 [P] [US2] Update `exportBenefitHistoryPDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T027 [P] [US2] Update `exportBenefitsSummaryByTypePDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T028 [P] [US2] Update `exportBenefitsByDateRangePDF()` in `apps/backend/app/Http/Controllers/ReportController.php` to pass `associationName` to Blade view
- [x] T029 [US2] Run backend tests: `cd apps/backend && php artisan test`

**Checkpoint**: All 11 PDF export methods now pass the association name to the Blade layout. PDF reports display the correct association name.

---

## Phase 5: Polish & Cross-Cutting Concerns

**Purpose**: Verify no hardcoded values remain and everything is clean.

- [x] T030 [P] Search codebase for remaining "Philippine Senior Citizens Association" string in report-related files and confirm zero matches
- [x] T031 [P] Run full test suite: 112 backend tests passed, 25 frontend tests passed
- [x] T032 [P] Run backend static analysis: 139 pre-existing errors only (no new errors from our changes)
- [ ] T033 [P] Run frontend type check: skipped — TypeScript not configured in project (no tsconfig.json)
- [x] T034 [P] Run linters: Pint auto-fixed 7 style issues, ESLint shows 3 pre-existing errors only
- [x] T035 Run `quickstart.md` validation scenarios manually to verify the fix end-to-end

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately
- **Foundational / US3 (Phase 2)**: Depends on Setup — BLOCKS both US1 and US2
- **US1 (Phase 3)**: Depends on Phase 2 (needs `association_name` in API responses)
- **US2 (Phase 4)**: Depends on Phase 2 (needs `association_name` in reports), can run in parallel with US1
- **Polish (Phase 5)**: Depends on US1 and US2 being complete

### User Story Dependencies

- **US3 (P1)**: Foundation — can start after Setup
- **US1 (P1)**: Can start after Phase 2 — no dependency on US2
- **US2 (P1)**: Can start after Phase 2 — no dependency on US1

### Within Each User Story

- Backend service changes (ReportService) before controller/UI changes
- Foundation (US3) before US1 and US2
- US1 and US2 can be done in parallel

### Parallel Opportunities

| Parallel Group | Tasks | Why |
|---|---|---|
| Phase 2 (US3) | T002–T012 | All ReportService methods are independent files/arrays |
| Phase 3 (US1) | T014 | Single component change — no parallel needed |
| Phase 4 (US2) | T018–T028 | All ReportController PDF methods are independent |
| Phase 5 | T030–T034 | All are independent verification steps |

---

## Implementation Strategy

### MVP Scope (User Stories 1 + 3)

The core value is the on-screen fix (US1) plus the API responses (US3). This covers most user interactions since staff primarily view reports on screen.

1. Complete Phase 1: Setup (verify tests pass)
2. Complete Phase 2: Foundational (US3 — ReportService)
3. Complete Phase 3: US1 (frontend ReportHeader + ReportsPage)
4. **STOP and VALIDATE**: View any report on screen — header should show name from settings
5. Deploy/demo if ready

### Incremental Delivery

1. Phase 1 + Phase 2 → API responses now include association name (US3)
2. + Phase 3 → On-screen headers fixed (US1) — **MVP ready!**
3. + Phase 4 → PDF exports also fixed (US2)
4. + Phase 5 → Quality verification complete

### Parallel Execution Examples

```bash
# Phase 2: All ReportService methods in parallel
Task: "Add association_name to memberList() in ReportService.php"
Task: "Add association_name to birthdaysByMonth() in ReportService.php"
... (all 11 ReportService methods)

# Phase 4: All ReportController PDF methods in parallel
Task: "Update exportMemberListPDF to pass associationName in ReportController.php"
Task: "Update exportBirthdaysPDF to pass associationName in ReportController.php"
... (all 11 PDF export methods)

# Phase 3 (US1) and Phase 4 (US2) can run in parallel
Task: "Update ReportHeader.jsx and ReportsPage.jsx"  (US1)
Task: "Update report.blade.php and all 11 PDF exports"  (US2)
```

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- No new tests required — existing test suite covers all functionality
- All changes are modifications to existing files; no new files needed
- The old hardcoded string "Philippine Senior Citizens Association" should be completely removed from all report-related files
