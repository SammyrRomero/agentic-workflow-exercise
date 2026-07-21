# Tasks: Member Management - Add PhilSys Nr & RRN Fields

**Input**: Design documents from `specs/006-member-management/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/api.md

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2)
- Include exact file paths in descriptions

---

## Phase 1: Foundational (Blocking Prerequisites)

**Purpose**: Database migration and backend model changes that MUST be complete before any user story can be implemented

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [x] T001 Create database migration to add `philsys_number` (string, nullable) and `rrn` (string, nullable) columns to `members` table in `apps/backend/database/migrations/2026_07_12_100000_add_philsys_and_rrn_to_members_table.php`
- [x] T002 [P] Update `Member` model `$fillable` array to include `philsys_number` and `rrn` in `apps/backend/app/Models/Member.php`
- [x] T003 [P] Add `philsys_number` and `rrn` validation rules to `StoreMemberRequest` in `apps/backend/app/Http/Requests/StoreMemberRequest.php`
- [x] T004 [P] Add `philsys_number` and `rrn` validation rules to `UpdateMemberRequest` in `apps/backend/app/Http/Requests/UpdateMemberRequest.php`

**Checkpoint**: Foundation ready - database has new columns, model accepts them, validation allows them

---

## Phase 2: User Story 1 - Add Fields to Member Forms (Priority: P1) 🎯 MVP

**Goal**: Authorized staff users can enter and view PhilSys Nr and RRN on member creation, editing, listing, and profile pages.

**Independent Test**: Can be tested by creating a member with PhilSys Nr and RRN values, verifying they appear in the member list and profile, and can be edited.

### Implementation for User Story 1

- [x] T005 [P] [US1] Add `philsys_number` and `rrn` fields to `MemberForm` component form state, input fields, and validation error display in `apps/frontend/src/components/members/MemberForm.jsx`
- [x] T006 [P] [US1] Add `PhilSys #` and `RRN` columns to `MemberList` table in `apps/frontend/src/components/members/MemberList.jsx`
- [x] T007 [P] [US1] Add `PhilSys Number` and `RRN` display rows to `MemberProfile` component in `apps/frontend/src/components/members/MemberProfile.jsx`
- [x] T008 [US1] Update `MemberService` backend to include `philsys_number` and `rrn` in member queries (no change needed - already uses `$fillable`; verified in `apps/backend/app/Services/MemberService.php`)

**Checkpoint**: At this point, User Story 1 should be fully functional - PhilSys Nr and RRN appear on forms, lists, and profiles

---

## Phase 3: User Story 2 - Include Fields in Reports (Priority: P1)

**Goal**: PhilSys Nr and RRN fields appear in all member-related reports (screen, PDF, Excel).

**Independent Test**: Can be tested by running any member report and verifying PhilSys Nr and RRN columns appear with correct data.

### Implementation for User Story 2

- [x] T009 [P] [US2] Add `philsys_number` and `rrn` to `ReportService::memberList()` data mapping in `apps/backend/app/Services/ReportService.php`
- [x] T010 [P] [US2] Add `philsys_number` and `rrn` to `ReportService::getMemberListData()` mapping in `apps/backend/app/Services/ReportService.php`
- [x] T011 [P] [US2] Add `philsys_number` and `rrn` columns to `member-list.blade.php` PDF view in `apps/backend/resources/views/reports/members/member-list.blade.php`
- [x] T012 [P] [US2] Add `PhilSys #` and `RRN` columns to `MembersExport` Excel headings and mapping in `apps/backend/app/Exports/MembersExport.php`
- [x] T013 [P] [US2] Add `philsys_number` and `rrn` to the frontend `MEMBER_COLUMNS` and member-list report config column arrays in `apps/frontend/src/pages/ReportsPage.jsx`

**Checkpoint**: At this point, User Story 2 should be fully functional - all member reports show PhilSys Nr and RRN

---

## Phase 4: Polish & Cross-Cutting Concerns

**Purpose**: Test updates and final verification

- [x] T014 [P] Add PhilSys Nr and RRN assertions to existing member creation/update tests in `apps/backend/tests/Feature/Api/MemberTest.php`
- [x] T015 [P] Add PhilSys Nr and RRN field verification to report tests in `apps/backend/tests/Feature/Api/ReportTest.php`
- [x] T016 Run `php artisan test` to verify all backend tests pass (59 passed, 168 assertions)
- [x] T017 Run `cd apps/frontend && npm test` to verify all frontend tests pass (25 passed)
- [x] T018 Run `cd apps/backend && vendor/bin/phpstan analyse --level=6` (pre-existing errors only, no new errors from changes)

---

## Dependencies & Execution Order

### Phase Dependencies

- **Foundational (Phase 1)**: No dependencies - can start immediately - BLOCKS all user stories
- **User Story 1 (Phase 2)**: Depends on Phase 1 completion
- **User Story 2 (Phase 3)**: Depends on Phase 1 completion (data must exist in DB/API responses)
- **Polish (Phase 4)**: Depends on Phase 2 and 3 completion

### User Story Dependencies

- **User Story 1 (P1)**: Can start after Foundational - No dependencies on US2
- **User Story 2 (P2)**: Can start after Foundational - No dependencies on US1 (can be done in parallel with US1)

### Parallel Opportunities

- All T002, T003, T004 in Phase 1 can run in parallel (model, store request, update request)
- T005, T006, T007 (frontend form, list, profile) can run in parallel
- T009, T010, T011, T012, T013 (report service, PDF, Excel, frontend columns) can run in parallel
- T014, T015 (test updates) can run in parallel
- User Story 1 and User Story 2 can be worked on in parallel by different developers after Phase 1

---

## Parallel Example: User Story 1

```bash
# Launch all frontend form/list/profile updates together:
Task: "Update MemberForm.jsx with philsys_number and rrn fields in apps/frontend/src/components/members/MemberForm.jsx"
Task: "Add PhilSys # and RRN columns to MemberList.jsx in apps/frontend/src/components/members/MemberList.jsx"
Task: "Add PhilSys Number and RRN to MemberProfile.jsx in apps/frontend/src/components/members/MemberProfile.jsx"
```

## Parallel Example: User Story 2

```bash
# Launch all report updates together:
Task: "Update ReportService memberList() and getMemberListData() in apps/backend/app/Services/ReportService.php"
Task: "Update member-list PDF blade view in apps/backend/resources/views/reports/members/member-list.blade.php"
Task: "Update MembersExport Excel in apps/backend/app/Exports/MembersExport.php"
Task: "Update ReportsPage.jsx MEMBER_COLUMNS in apps/frontend/src/pages/ReportsPage.jsx"
```

---

## Implementation Strategy

### MVP First (User Story 1 Only)

1. Complete Phase 1: Foundational (migration + model + validation)
2. Complete Phase 2: User Story 1 (form, list, profile)
3. **STOP and VALIDATE**: Create a member with PhilSys Nr and RRN, verify they appear
4. Then proceed to Phase 3: User Story 2 (reports)

### Incremental Delivery

1. Complete Phase 1 → Database ready, backend accepts new fields
2. Add User Story 1 → Forms show fields, can create/edit/view (MVP!)
3. Add User Story 2 → Reports show fields
4. Polish → Tests pass, static analysis clean

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable
- PhilSys Nr and RRN are optional text fields — no unique constraints, no required validation
- The system uses SQLite (per 012-sqlite-migration plan) — all migration syntax must be SQLite-compatible (use `string()` not `text()` for unlimited-length, avoid `->after()` which SQLite ignores)
