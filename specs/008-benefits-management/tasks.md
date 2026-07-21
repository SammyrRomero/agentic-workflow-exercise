# Tasks: Benefits Management

**Input**: Design documents from `specs/008-benefits-management/`

**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/api.md

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (US1, US2, US3, US4)
- Include exact file paths in descriptions

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: The project is already fully scaffolded (Laravel 12 backend, React 19 frontend). No setup tasks needed.

---

## Phase 2: User Story 1 - Manage Benefit Types (Priority: P1) 🎯 MVP

**Goal**: Authorized staff can create, view, edit, search, and deactivate benefit types with unique names and optional descriptions.

**Independent Test**: Create a benefit type via the form, verify it appears in the paginated list. Search by name. Edit it. Deactivate it. Verify it no longer appears in active selection dropdowns.

### Backend: Benefit Type Infrastructure

- [x] T001 [P] [US1] Create `create_benefit_types_table` migration in `apps/backend/database/migrations/`
- [x] T002 [P] [US1] Create `BenefitType` model in `apps/backend/app/Models/BenefitType.php` (with `$fillable`, `casts()`, `benefits()` HasMany relationship, `scopeActive()`, `scopeSearch()`)
- [x] T003 [US1] Create `BenefitTypeRepository` in `apps/backend/app/Repositories/BenefitTypeRepository.php` (with `findAll()` paginated+searchable, `findById()`, `create()`, `update()`, `delete()`)
- [x] T004 [US1] Create `BenefitTypeService` in `apps/backend/app/Services/BenefitTypeService.php` (inject repository, pass-through CRUD, enforce deactivation-when-referenced in delete logic)
- [x] T005 [P] [US1] Create `StoreBenefitTypeRequest` in `apps/backend/app/Http/Requests/StoreBenefitTypeRequest.php` (validate name required|string|max:100|unique:benefit_types, description nullable)
- [x] T006 [P] [US1] Create `UpdateBenefitTypeRequest` in `apps/backend/app/Http/Requests/UpdateBenefitTypeRequest.php` (validate name sometimes|string|max:100|unique:benefit_types, description nullable, is_active boolean)
- [x] T007 [US1] Create `BenefitTypeController` in `apps/backend/app/Http/Controllers/BenefitTypeController.php` (index, store, show, update, destroy — inject BenefitTypeService)
- [x] T008 [US1] Add benefit type routes to `apps/backend/routes/api.php` inside `auth:sanctum` group (GET/POST/GET/PUT/DELETE `/api/benefit-types`)
- [x] T009 [US1] Create `BenefitTypeTest` in `apps/backend/tests/Feature/Api/BenefitTypeTest.php` (Pest: create, validation, uniqueness, edit, deactivate-with-references, search, pagination, unauthenticated)

### Frontend: Benefit Types Page

- [x] T010 [P] [US1] Create `benefitTypeService` in `apps/frontend/src/services/benefitTypeService.js` (export `getBenefitTypes()`, `getBenefitType()`, `createBenefitType()`, `updateBenefitType()`, `deleteBenefitType()` using existing `api` instance)
- [x] T011 [P] [US1] Create `BenefitTypeList` component in `apps/frontend/src/components/benefits/BenefitTypeList.jsx` (table with name/description/status columns, search bar, pagination, empty state, action buttons)
- [x] T012 [P] [US1] Create `BenefitTypeForm` component in `apps/frontend/src/components/benefits/BenefitTypeForm.jsx` (reusable form for create+edit with name, description fields, inline validation errors)
- [x] T013 [US1] Create `BenefitsPage` in `apps/frontend/src/pages/BenefitsPage.jsx` (layout with header, Add button, card wrapper with tabs or inline list view)
- [x] T014 [US1] Add `/benefits` route in `apps/frontend/src/App.jsx` with `<ProtectedRoute>`
- [x] T015 [US1] Add "Benefits" nav link in `apps/frontend/src/components/Sidebar.jsx`

**Checkpoint**: User Story 1 complete. Benefit types can be created, viewed, edited, searched, and deactivated. All backend tests pass.

---

## Phase 3: User Story 2 - Record Benefit for Member (Priority: P1)

**Goal**: Authorized staff can record a benefit for a member, selecting a benefit type, entering release date, optional value, and optional remarks, with full validation.

**Independent Test**: Select a member, select a benefit type, enter release date and optional value. Verify the record is persisted and appears when listing the member's benefits. Verify validation errors for missing required fields and negative values.

### Backend: Benefit Record Infrastructure

- [x] T016 [P] [US2] Create `create_benefits_table` migration in `apps/backend/database/migrations/` (member_id FK→members, benefit_type_id FK→benefit_types, benefit_value decimal nullable, release_date date, remarks text nullable, recorded_by FK→users, timestamps; indexes on member_id, benefit_type_id, release_date)
- [x] T017 [P] [US2] Create `Benefit` model in `apps/backend/app/Models/Benefit.php` (with `$fillable`, `casts()`, `member()` BelongsTo, `benefitType()` BelongsTo, `recorder()` BelongsTo, `scopeForMember()`)
- [x] T018 [US2] Create `BenefitRepository` in `apps/backend/app/Repositories/BenefitRepository.php` (with `findByMember()` ordered newest-first with eager loading, `findById()`, `create()`, `getTotalBenefits()`, `getTotalValue()`)
- [x] T019 [US2] Create `BenefitService` in `apps/backend/app/Services/BenefitService.php` (inject repository, `record()` with DB transaction setting `recorded_by` from auth user, `getMemberBenefits()` returning list + totals)
- [x] T020 [P] [US2] Create `StoreBenefitRequest` in `apps/backend/app/Http/Requests/StoreBenefitRequest.php` (validate member_id required|exists, benefit_type_id required|exists|active, benefit_value numeric|min:0|nullable, release_date required|date, remarks string|max:1000|nullable)
- [x] T021 [US2] Create `BenefitController` in `apps/backend/app/Http/Controllers/BenefitController.php` (store and index methods — inject BenefitService)
- [x] T022 [US2] Add benefit record routes to `apps/backend/routes/api.php` inside `auth:sanctum` group (GET/POST `/api/members/{member}/benefits`)
- [x] T023 [US2] Create `BenefitTest` recording tests in `apps/backend/tests/Feature/Api/BenefitTest.php` (Pest: record benefit, validate required fields, validate negative value, validate inactive member rejection, unauthenticated)

### Frontend: Benefit Recording

- [x] T024 [P] [US2] Create `benefitService` in `apps/frontend/src/services/benefitService.js` (export `recordBenefit()`, `getMemberBenefits()`, `updateBenefit()`, `deleteBenefit()` using existing `api` instance)
- [x] T025 [US2] Create `BenefitForm` component in `apps/frontend/src/components/benefits/BenefitForm.jsx` (member selector, benefit type dropdown showing only active types, benefit value input, release date picker, remarks textarea, inline validation errors, loading spinner on submit)

**Checkpoint**: User Story 2 complete. Benefits can be recorded for members with full validation. Backend list endpoint returns member benefits chronological with totals.

---

## Phase 4: User Story 3 - View Benefits in Member Profile (Priority: P1)

**Goal**: Member profile displays a Benefits tab showing all benefit records in reverse chronological order with total count and total value, or a friendly "No benefits recorded" message.

**Independent Test**: Navigate to a member with benefits → verify chronological order, count, and total. Navigate to a member without benefits → verify empty state message.

### Frontend: Member Profile Benefits Tab

- [x] T026 [P] [US3] Create `MemberBenefits` component in `apps/frontend/src/components/benefits/MemberBenefits.jsx` (fetches benefits for member, displays table with type/value/release date/remarks columns, empty state message "No benefits have been recorded for this member.", total count badge, total value display)
- [x] T027 [US3] Update `MemberProfilePage` in `apps/frontend/src/pages/MemberProfilePage.jsx` to add a "Benefits" tab using Bootstrap nav-tabs pattern, rendering `<MemberBenefits>`

**Checkpoint**: User Story 3 complete. Member profile shows Benefits tab with full history. Empty state handled.

---

## Phase 5: User Story 4 - Edit and Delete Benefit Records (Priority: P2)

**Goal**: Authorized staff can edit existing benefit records to correct errors and delete records that were entered incorrectly.

**Independent Test**: Edit a benefit record's value/type/date/remarks, verify changes persisted. Delete a benefit record, verify it no longer appears in history. Cancel delete, verify record unchanged.

### Backend: Update and Delete Endpoints

- [x] T028 [US4] Add `update()` and `destroy()` methods to `BenefitController` in `apps/backend/app/Http/Controllers/BenefitController.php` (update validates fields, destroy hard-deletes with confirmation)
- [x] T029 [US4] Add PUT and DELETE routes for `/api/members/{member}/benefits/{benefit}` in `apps/backend/routes/api.php`
- [x] T030 [US4] Add update and delete tests to `BenefitTest` in `apps/backend/tests/Feature/Api/BenefitTest.php` (Pest: edit benefit fields, delete benefit, verify removal from history, verify 404 after delete)

### Frontend: Edit and Delete Integration

- [x] T031 [US4] Add edit functionality to `MemberBenefits` component in `apps/frontend/src/components/benefits/MemberBenefits.jsx` (edit button opens inline form or modal with pre-filled data, update API call on save, refresh list)
- [x] T032 [US4] Add delete functionality to `MemberBenefits` component in `apps/frontend/src/components/benefits/MemberBenefits.jsx` (delete button with confirmation dialog, API call on confirm, remove from list)

**Checkpoint**: User Story 4 complete. Benefits can be edited and deleted with confirmation. All tests pass.

---

## Phase 6: Polish & Cross-Cutting Concerns

**Purpose**: Final integration verification and quality assurance across all user stories.

- [x] T033 [P] Run PHPStan level 6 on `apps/backend` and fix any errors
- [x] T034 [P] Run Laravel Pint on `apps/backend` and fix any style violations
- [x] T035 [P] Run ESLint on `apps/frontend` and fix any lint errors
- [x] T036 Run full backend test suite: `cd apps/backend && php artisan test`
- [x] T037 Run full frontend test suite: `cd apps/frontend && npm test`
- [x] T038 Perform manual validation via `quickstart.md` scenarios

---

## Dependencies & Execution Order

### Phase Dependencies

- **US1 (Phase 2)**: No dependencies — can start immediately
- **US2 (Phase 3)**: Depends on US1 (benefit types must exist for benefit records)
- **US3 (Phase 4)**: Depends on US2 (benefit records must exist to display)
- **US4 (Phase 5)**: Depends on US2 (benefit records must exist to edit/delete)
- **Polish (Phase 6)**: Depends on US1–US4 completion

### User Story Dependencies

- **US1 (P1)**: No dependencies — fully independent
- **US2 (P1)**: Runtime dependency on US1 data (active benefit types), but code can be implemented independently
- **US3 (P1)**: Code dependency on US2 backend endpoints (list endpoint)
- **US4 (P2)**: Depends on US2 model + controller (adds update/destroy methods to existing controller)

### Within Each User Story

- Backend infrastructure first (migrations, models)
- Repositories before services
- Services before controllers
- Controllers and routes before frontend
- Tests verify the complete story

### Parallel Opportunities

- T001 + T002: Migration and model can be created in parallel
- T005 + T006: Both Form Requests can be created in parallel
- T010 + T011 + T012: Frontend service, list, and form components in parallel
- T016 + T017: Migration and model in parallel
- All [P]-marked tasks within a phase can run in parallel

---

## Parallel Example: User Story 1

```bash
# Launch migration and model together:
Task: "Create create_benefit_types_table migration"
Task: "Create BenefitType model"

# Launch frontend pieces together:
Task: "Create benefitTypeService.js"
Task: "Create BenefitTypeList.jsx"
Task: "Create BenefitTypeForm.jsx"
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 2: User Story 1 (Benefit Types CRUD)
2. **STOP and VALIDATE**: Test benefit types independently
3. Deploy/demo if ready

### Incremental Delivery

1. Add US1 (Benefit Types) → Test independently → Deploy/Demo (MVP!)
2. Add US2 (Record Benefit) → Test independently → Deploy/Demo
3. Add US3 (View in Profile) → Test independently → Deploy/Demo
4. Add US4 (Edit/Delete) → Test independently → Deploy/Demo

### Parallel Team Strategy

With multiple developers:
1. Developer A: US1 (Benefit Types — backend + frontend)
2. Developer B: US2 (Benefit Recording — backend + frontend), waits for US1
3. Developer C: US3 (Profile tab — frontend only), waits for US2

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story is independently completable and testable
- Commit after each task or logical group
- Stop at any checkpoint to validate story independently
