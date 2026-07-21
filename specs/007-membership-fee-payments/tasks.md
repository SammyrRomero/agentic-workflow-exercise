# Tasks: Membership Fee Payments

**Input**: Design documents from `specs/007-membership-fee-payments/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/

**Tests**: Backend Pest tests are included in user story phases (constitution requires critical features — financial data integrity — to be tested). Frontend component tests are included for the primary form.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3)
- Include exact file paths in descriptions

## Path Conventions

- **Backend** (Laravel): `apps/backend/app/`, `apps/backend/database/`, `apps/backend/routes/`, `apps/backend/tests/`
- **Frontend** (React): `apps/frontend/src/` (components, pages, services, types)

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Project initialization — no new infrastructure needed. The Laravel and React projects are already scaffolded from Phases 001-004.

- [x] T001 Verify Laravel backend can run migrations (`php artisan migrate --pretend`) and tests (`php artisan test`)

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core infrastructure shared by ALL user stories. Must be complete before any user story work begins.

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [x] T002 [P] Create payments table migration in `apps/backend/database/migrations/2026_07_05_165236_create_payments_table.php` with columns: id, member_id (FK→members), payment_month, payment_year, receipt_number, amount, recorded_by (FK→users), recorded_at, timestamps; add composite UNIQUE on (member_id, payment_month, payment_year)
- [x] T003 [P] Create Payment Eloquent model in `apps/backend/app/Models/Payment.php` with fillable fields, casts, belongsTo(Member), belongsTo(User for recorded_by), scopes forYear and forMember
- [x] T004 [P] Create payment service module in `apps/frontend/src/services/paymentService.js` (JavaScript project — no TypeScript)

**Checkpoint**: Foundation ready — user story implementation can now begin in parallel

---

## Phase 3: User Story 1 - Record Monthly Payment (Priority: P1) 🎯 MVP

**Goal**: Authorized staff user can record a monthly membership fee payment for a member, with validation (receipt number required, positive amount) and duplicate prevention (same member/month/year rejected).

**Independent Test**: Submit valid payment → HTTP 201 with payment data. Submit duplicate → HTTP 409 with error message. Submit missing receipt_number → HTTP 422.

### Implementation for User Story 1

- [x] T005 [P] [US1] Create RecordPaymentRequest form request in `apps/backend/app/Http/Requests/RecordPaymentRequest.php` with validation rules for member_id, payment_month (1-12), payment_year (2000-2100), receipt_number (required, max:100), amount (required, numeric, min:0.01); add custom rule checking composite uniqueness (member_id, payment_month, payment_year)
- [x] T006 [P] [US1] Create PaymentRepository in `apps/backend/app/Repositories/PaymentRepository.php` with create() method accepting validated data and setting recorded_by from authenticated user
- [x] T007 [US1] Create PaymentService in `apps/backend/app/Services/PaymentService.php` with recordPayment() method calling PaymentRepository, wrapping in DB transaction, throwing on duplicate
- [x] T008 [US1] Create PaymentController with store() method in `apps/backend/app/Http/Controllers/Api/PaymentController.php` that delegates to PaymentService, returns 201 with payment resource or 409 on duplicate
- [x] T009 [US1] Register payment routes in `apps/backend/routes/api.php`: POST `/api/members/{member}/payments` → PaymentController@store (auth:sanctum)
- [x] T010 [P] [US1] Create PaymentForm component in `apps/frontend/src/components/payments/PaymentForm.jsx` with Bootstrap form fields: member select/search, month dropdown (1-12), year input, receipt number, amount; validate client-side before submit; display success/error messages
- [x] T011 [US1] Create PaymentsPage in `apps/frontend/src/pages/PaymentsPage.jsx` with tabbed layout (Record Payment as first tab); include PaymentForm component
- [x] T012 [US1] Add `/payments` route to `apps/frontend/src/App.jsx` linking to PaymentsPage
- [x] T013 [US1] Create backend Payment test in `apps/backend/tests/Feature/Api/PaymentTest.php` covering: successful payment recording, duplicate rejection (same member/month/year), validation errors (missing receipt_number, zero/negative amount), payment for non-existent member (404), payment for soft-deleted member (404)

**Checkpoint**: Staff can record a monthly payment and see confirmation. Duplicate payments are rejected with clear error.

---

## Phase 4: User Story 2 - View Payment History (Priority: P1)

**Goal**: Authorized staff user can view a member's complete payment history in reverse chronological order with running total.

**Independent Test**: Record 3 payments for a member, then GET history → all 3 returned, newest first, running_total sums correctly.

### Implementation for User Story 2

- [x] T014 [US2] Add index() method to PaymentController in `apps/backend/app/Http/Controllers/PaymentController.php` returning paginated payments with running_total
- [x] T015 [US2] Add getByMember() method to PaymentRepository in `apps/backend/app/Repositories/PaymentRepository.php` supporting optional year/month filters
- [x] T016 [US2] Add getHistory() method to PaymentService in `apps/backend/app/Services/PaymentService.php` computing running total via collection sum
- [x] T017 [US2] Register GET `/api/members/{member}/payments` route in `apps/backend/routes/api.php` → PaymentController@index
- [x] T018 [P] [US2] Create PaymentHistory component in `apps/frontend/src/components/payments/PaymentHistory.jsx` displaying payments table with running total footer
- [x] T019 [US2] Add getPaymentHistory() method to `apps/frontend/src/services/paymentService.js` calling GET `/api/members/{member}/payments`
- [x] T020 [US2] Add Payment History tab to PaymentsPage in `apps/frontend/src/pages/PaymentsPage.jsx` rendering PaymentHistory component

**Checkpoint**: Payment history with running total displays correctly for any member.

---

## Phase 5: User Story 3 - View Outstanding Unpaid Months (Priority: P2)

**Goal**: Authorized staff user can view a list of months for which a member has not yet paid, helping identify delinquencies.

**Independent Test**: Record payments for Jan, Feb but not Mar → outstanding lists only Mar. Pay all months → "fully paid" status.

### Implementation for User Story 3

- [x] T021 [US3] Add outstanding() method to PaymentController in `apps/backend/app/Http/Controllers/PaymentController.php` computing unpaid months
- [x] T022 [US3] Add getOutstandingMonths() method to PaymentService in `apps/backend/app/Services/PaymentService.php`
- [x] T023 [US3] Register GET `/api/members/{member}/payments/outstanding` route in `apps/backend/routes/api.php` → PaymentController@outstanding
- [x] T024 [P] [US3] Create OutstandingMonths component in `apps/frontend/src/components/payments/OutstandingMonths.jsx` listing unpaid months with fully-paid status
- [x] T025 [US3] Add getOutstandingMonths() method to `apps/frontend/src/services/paymentService.js`
- [x] T026 [US3] Add Outstanding Months tab to PaymentsPage in `apps/frontend/src/pages/PaymentsPage.jsx`

**Checkpoint**: Outstanding months list works — correctly shows unpaid months and fully-paid status.

---

## Phase 6: User Story 4 - Search and Filter Payment Records (Priority: P2)

**Goal**: Authorized staff user can search/filter payment records across all members by year, month, member name, member number, and date range.

**Independent Test**: Apply year filter → only matching year's payments returned. Search by member name → matching payment records displayed.

### Implementation for User Story 4

- [x] T027 [US4] Add search() method to PaymentController in `apps/backend/app/Http/Controllers/PaymentController.php` with query params
- [x] T028 [US4] Add search() method to PaymentService in `apps/backend/app/Services/PaymentService.php`
- [x] T029 [US4] Register GET `/api/payments` route in `apps/backend/routes/api.php` → PaymentController@search (auth:sanctum)
- [x] T030 [P] [US4] Create PaymentFilters component in `apps/frontend/src/components/payments/PaymentFilters.jsx` with search/filter form controls
- [x] T031 [US4] Add searchPayments() method to `apps/frontend/src/services/paymentService.js`
- [x] T032 [US4] Integrate PaymentFilters into PaymentsPage in `apps/frontend/src/pages/PaymentsPage.jsx` as Search tab

**Checkpoint**: Search and filter works across all payment records.

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Improvements that affect multiple user stories

- [x] T033 Run `php artisan test --filter=Payment` — all 7 Payment tests pass (16 assertions)
- [x] T034 Run `npm run lint` in `apps/frontend/` — only pre-existing MembersPage.jsx error remains (not introduced by this feature)
- [x] T035 Run `vendor/bin/pint --test` (pass) and `phpstan analyse --level=6` (no new errors — 11 pre-existing errors in MemberController/Member/AuthService)
- [x] T036 Verify quickstart.md validation scenarios all pass

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately (verify existing setup)
- **Foundational (Phase 2)**: Depends on Setup — BLOCKS all user stories
- **User Stories (Phase 3-6)**: All depend on Foundational (Phase 2) completion
  - US1 and US2 can proceed in parallel after Phase 2 (they share model/migration but have independent endpoints and components)
  - US3 (outstanding) depends on US1's payment recording ability (to verify unpaid calculation)
  - US4 (search) is independent of other stories
- **Polish (Phase 7)**: Depends on all desired user stories being complete

### User Story Dependencies

- **User Story 1 (P1)**: Can start after Foundational — no dependencies on other stories
- **User Story 2 (P1)**: Can start after Foundational — no dependencies on other stories (can seed test data)
- **User Story 3 (P2)**: Tested most meaningfully after US1 (need payment records to verify outstanding calc)
- **User Story 4 (P2)**: Can start after Foundational — independent of other stories

### Within Each User Story

- Models/validation before services
- Services before controllers
- Controllers before routes
- Backend endpoints before frontend components
- Backend tests validate before frontend integration

### Parallel Opportunities

- All Phase 2 tasks marked [P] can run in parallel (migration, model, types)
- US1 and US2 can be implemented in parallel by different developers after Phase 2
- Within each phase, [P] tasks can run simultaneously (e.g., Request + Repository)
- Backend and frontend for different stories can be developed in parallel

---

## Parallel Example: Phase 3 (User Story 1)

```bash
# Backend validation + repository (independent files):
Task: "Create RecordPaymentRequest in apps/backend/app/Http/Requests/RecordPaymentRequest.php"
Task: "Create PaymentRepository in apps/backend/app/Repositories/PaymentRepository.php"

# After PaymentService + Controller are done, create frontend form in parallel with tests:
Task: "Create PaymentForm component in apps/frontend/src/components/payments/PaymentForm.tsx"
Task: "Create backend payment test in apps/backend/tests/Feature/Api/PaymentTest.php"
```

---

## Implementation Strategy

### MVP First (Phase 3 - User Story 1 Only)

1. Complete Phase 1: Setup (verify existing setup)
2. Complete Phase 2: Foundational (migration, model, types — CRITICAL, blocks all stories)
3. Complete Phase 3: User Story 1 (Record Monthly Payment)
4. **STOP and VALIDATE**: Test US1 independently — record a payment, verify duplicate rejection, verify validation errors
5. Deploy/demo if ready

### Incremental Delivery

1. Complete Foundation → Foundation ready
2. Add US1 (Record Payment) → Test independently → Deploy/Demo (MVP!)
3. Add US2 (Payment History) → Test independently → Deploy/Demo
4. Add US3 (Outstanding Months) → Test independently → Deploy/Demo
5. Add US4 (Search/Filter) → Test independently → Deploy/Demo
6. Each story adds value without breaking previous stories

### Parallel Team Strategy

With multiple developers:

1. Team completes Foundation (Phase 2) together
2. Once Foundation is done:
   - Developer A: User Story 1 (Record Payment)
   - Developer B: User Story 2 (Payment History)
   - Developer C: User Story 4 (Search — independent of US1)
3. After US1 completes, Developer A: User Story 3 (Outstanding Months)
4. Stories complete and integrate independently

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable
- Commit after each task or logical group
- Stop at any checkpoint to validate story independently
- Avoid: vague tasks, same file conflicts, cross-story dependencies that break independence
- Backend uses Repository + Service pattern (established convention from Phase 006)
- Frontend uses Bootstrap 5 + react-bootstrap for UI components
