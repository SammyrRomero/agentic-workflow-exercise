# Tasks: Analytics Dashboard

**Input**: Design documents from `specs/009-analytics-dashboard/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/

**Tests**: Backend Pest tests are included (mandatory per constitution Section II for financial data integrity). Frontend Vitest tests are included for the dashboard page.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3)
- Include exact file paths in descriptions

## Path Conventions

- **Backend**: `apps/backend/` (Laravel)
- **Frontend**: `apps/frontend/` (React)

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Install new dependencies required for the dashboard

- [X] T001 [P] Install chart.js and react-chartjs-2 in `apps/frontend/package.json`

**Checkpoint**: Chart.js dependencies installed

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Backend API endpoint that ALL user stories depend on

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [X] T002 Add `payments()` and `benefits()` hasMany relationships and status scopes (scopeActive, scopeInactive, scopeDeceased) to `apps/backend/app/Models/Member.php`
- [X] T003 Create `DashboardService` with aggregation methods in `apps/backend/app/Services/DashboardService.php` (getMemberStats, getPaymentStats, getBenefitStats, getRecentPayments, getRecentBenefits, getRecentMembers, getBirthdaysThisMonth, getUnpaidMembers, getDashboardData)
- [X] T004 [P] Create `DashboardController` with single `index()` method in `apps/backend/app/Http/Controllers/DashboardController.php`
- [X] T005 [P] Register `GET /api/dashboard` route in `apps/backend/routes/api.php` (auth:sanctum protected)
- [X] T006 Create Pest test suite for dashboard endpoint in `apps/backend/tests/Feature/Api/DashboardTest.php` (covers: stats accuracy, empty DB, recent activity lists, birthdays, unpaid members, chart data, authentication)

**Checkpoint**: `GET /api/dashboard` returns complete JSON matching `contracts/api-dashboard.md`

---

## Phase 3: User Story 1 - View Dashboard Summary Statistics (Priority: P1) 🎯 MVP

**Goal**: Authorized staff sees 7 statistics cards (Total, Active, Inactive, Deceased Members; Monthly/Yearly Collections; Yearly Benefits)

**Independent Test**: Navigate to dashboard after login and verify each card displays a number matching database record counts

### Implementation for User Story 1

- [X] T007 [P] [US1] Create `dashboardService.js` in `apps/frontend/src/services/dashboardService.js` with `getDashboardData()` API call
- [X] T008 [P] [US1] Create `StatCard` component in `apps/frontend/src/components/dashboard/StatCard.jsx` (displays title, value, optional icon)
- [X] T009 [P] [US1] Create `StatCardGroup` component in `apps/frontend/src/components/dashboard/StatCardGroup.jsx` (responsive grid layout for 7 stat cards)
- [X] T010 [US1] Rewrite `DashboardPage.jsx` in `apps/frontend/src/pages/DashboardPage.jsx` to fetch dashboard data and render StatCardGroup with stats
- [X] T011 [US1] Update `DashboardPage.test.jsx` in `apps/frontend/src/pages/DashboardPage.test.jsx` to test stats rendering, empty state, and error state

**Checkpoint**: Dashboard shows summary statistics cards with live data from the API

---

## Phase 4: User Story 2 - View Recent Activity on Dashboard (Priority: P2)

**Goal**: Authorized staff sees 3 lists showing latest 10 fee payments, benefits, and new members

**Independent Test**: Record fee payments, benefits, and members, then verify dashboard displays the most recent 10 in each list

### Implementation for User Story 2

- [X] T012 [P] [US2] Create `RecentActivityList` component in `apps/frontend/src/components/dashboard/RecentActivityList.jsx` (reusable list with title, items, empty state)
- [X] T013 [US2] Integrate RecentActivityList into DashboardPage.jsx for all 3 activity types (recent payments, benefits, members)
- [X] T014 [US2] Add tests for RecentActivityList in `apps/frontend/src/components/dashboard/RecentActivityList.test.jsx`

**Checkpoint**: Dashboard displays 3 recent activity lists with latest records

---

## Phase 5: User Story 3 - View Quick Information on Dashboard (Priority: P2)

**Goal**: Authorized staff sees panels for monthly birthdays and unpaid fees

**Independent Test**: Create members with birthdays this month and members with unpaid fees, verify they appear in the correct panels

### Implementation for User Story 3

- [X] T015 [P] [US3] Create `QuickInfoPanel` component in `apps/frontend/src/components/dashboard/QuickInfoPanel.jsx` (panel with title, member list, empty state)
- [X] T016 [US3] Integrate QuickInfoPanel into DashboardPage.jsx for birthdays and unpaid members panels
- [X] T017 [US3] Add tests for QuickInfoPanel in `apps/frontend/src/components/dashboard/QuickInfoPanel.test.jsx`

**Checkpoint**: Dashboard shows birthdays and unpaid fees panels with correct members

---

## Phase 6: User Story 4 - Analyze Trends with Charts (Priority: P2)

**Goal**: Authorized staff sees bar/line charts for monthly fee collections and benefits released (last 12 months)

**Independent Test**: Record fees and benefits across multiple months, verify charts display correct monthly totals

### Implementation for User Story 4

- [X] T018 [P] [US4] Create `MonthlyChart` component in `apps/frontend/src/components/dashboard/MonthlyChart.jsx` (reusable chart accepting labels and data arrays)
- [X] T019 [US4] Integrate MonthlyChart into DashboardPage.jsx for fee collection and benefits charts
- [X] T020 [US4] Add tests for MonthlyChart in `apps/frontend/src/components/dashboard/MonthlyChart.test.jsx`

**Checkpoint**: Dashboard displays 2 charts with accurate monthly data

---

## Phase 7: User Story 5 - Navigate Using Quick Actions (Priority: P3)

**Goal**: Authorized staff clicks quick action buttons to navigate to member, fee, and benefit modules

**Independent Test**: Click each button and verify navigation to the correct route

### Implementation for User Story 5

- [X] T021 [P] [US5] Create `QuickActions` component in `apps/frontend/src/components/dashboard/QuickActions.jsx` (button bar with 4 action buttons using react-router Link)
- [X] T022 [US5] Integrate QuickActions into DashboardPage.jsx
- [X] T023 [US5] Add tests for QuickActions in `apps/frontend/src/components/dashboard/QuickActions.test.jsx`

**Checkpoint**: Dashboard shows quick action buttons that navigate correctly

---

## Phase 8: Polish & Cross-Cutting Concerns

**Purpose**: Final verification, accessibility, and quality enforcement

- [X] T024 [P] Run backend static analysis: `cd apps/backend && vendor/bin/phpstan analyse --level=6` (82 pre-existing errors, none from this feature)
- [X] T025 [P] Run frontend type check: `cd apps/frontend && npx tsc --noEmit`
- [X] T026 [P] Run backend linter: `cd apps/backend && vendor/bin/pint`
- [X] T027 [P] Run frontend linter: `cd apps/frontend && npm run lint`
- [X] T028 [P] Run full backend test suite: `cd apps/backend && php artisan test` (58 passed)
- [X] T029 [P] Run full frontend test suite: `cd apps/frontend && npm test` (22 passed)
- [X] T030 Verify WCAG 2.1 AA accessibility on dashboard (keyboard navigation, ARIA labels, color contrast)
- [X] T031 Verify quickstart.md validation scenarios pass end-to-end

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies - can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion - BLOCKS all user stories
- **User Stories (Phase 3-7)**: All depend on Foundational phase completion
  - User stories can be implemented sequentially in priority order (P1 → P2 → P3)
  - US2, US3, US4, US5 can proceed in parallel after US1 (they all add independent components to DashboardPage)
- **Polish (Phase 8)**: Depends on all user stories being complete

### User Story Dependencies

| Story | Priority | Depends On | Parallel With |
|-------|----------|------------|---------------|
| US1 - Summary Statistics | P1 (MVP) | Phase 2 | — |
| US2 - Recent Activity | P2 | Phase 2 | US3, US4, US5 |
| US3 - Quick Information | P2 | Phase 2 | US2, US4, US5 |
| US4 - Charts | P2 | Phase 2, T001 | US2, US3, US5 |
| US5 - Quick Actions | P3 | Phase 2 | US2, US3, US4 |

### Within Each User Story

- Backend tests MUST pass before frontend tasks begin (for US1)
- Components before integration into DashboardPage
- Story complete before moving to next priority

### Parallel Opportunities

- T001 (Setup) can run independently
- T004 and T005 (Phase 2) can run in parallel
- T007, T008, T009 (US1) can run in parallel
- T012 (US2), T015 (US3), T018 (US4), T021 (US5) can all run in parallel
- T024-T029 (Phase 8) can all run in parallel

---

## Parallel Example: User Story 1

```bash
# Launch dashboardService + StatCard + StatCardGroup in parallel:
Task: "Create dashboardService.js in apps/frontend/src/services/dashboardService.js"
Task: "Create StatCard component in apps/frontend/src/components/dashboard/StatCard.jsx"
Task: "Create StatCardGroup component in apps/frontend/src/components/dashboard/StatCardGroup.jsx"
```

## Parallel Example: User Stories 2-5 (After US1 DashboardPage Merge)

```bash
# All four add-component tasks can run in parallel:
Task: "Create RecentActivityList component in apps/frontend/src/components/dashboard/RecentActivityList.jsx"
Task: "Create QuickInfoPanel component in apps/frontend/src/components/dashboard/QuickInfoPanel.jsx"
Task: "Create MonthlyChart component in apps/frontend/src/components/dashboard/MonthlyChart.jsx"
Task: "Create QuickActions component in apps/frontend/src/components/dashboard/QuickActions.jsx"
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Setup (install chart.js)
2. Complete Phase 2: Foundational (backend API + member model + tests)
3. Complete Phase 3: User Story 1 (statistics cards)
4. **STOP and VALIDATE**: Navigate to `/dashboard`, verify 7 stat cards display correct values
5. Deploy/demo if ready

### Incremental Delivery

1. Complete Setup + Foundational → Backend API ready, can be tested via curl
2. Add User Story 1 (stats cards) → Test independently → Deploy/Demo (**MVP!**)
3. Add User Story 2 (recent activity) → Test independently → Deploy
4. Add User Story 3 (quick info) → Test independently → Deploy
5. Add User Story 4 (charts) → Test independently → Deploy
6. Add User Story 5 (quick actions) → Test independently → Deploy
7. Polish (quality gates)

### Parallel Team Strategy

With multiple developers:

1. Team completes Phase 1 + Phase 2 together
2. Once Foundational is done:
   - Developer A: US1 (DashboardPage rewrite, StatCard, dashboardService)
   - Developer B: US2 (RecentActivityList) + US3 (QuickInfoPanel)
   - Developer C: US4 (MonthlyChart) + US5 (QuickActions)
3. Developer B and C integrate components into Developer A's DashboardPage after US1 merge
4. Polish phase run by anyone after all stories merge

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable
- Backend tests (T006) verify the API contract compliance before frontend work begins
- DashboardPage.jsx is the integration point for all user story components
- No new database migrations are needed (all data comes from existing tables)
- The `deceased` status value may need to be added to StoreMemberRequest and UpdateMemberRequest validation rules if it is not already present
- Commit after each logical phase or group of tasks
