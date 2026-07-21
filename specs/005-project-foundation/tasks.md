# Tasks: Project Foundation

**Input**: Design documents from `specs/005-project-foundation/`

**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/api.md, quickstart.md

**Tests**: No test-writing tasks included — the spec did not explicitly request them. Test execution is included in the Polish phase.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (US1-US4)
- Include exact file paths in descriptions

## Path Conventions

- **Backend**: `apps/backend/`
- **Frontend**: `apps/frontend/`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Install dependencies and configure tooling

- [X] T001 Install `laravel/sanctum` via Composer in `apps/backend/` (already installed from feature 003)
- [X] T002 [P] Install `pestphp/pest` and `pestphp/pest-plugin-laravel` dev dependencies in `apps/backend/` (already installed)
- [X] T003 [P] Publish Sanctum config and migration: already published from feature 003
- [X] T004 [P] Install frontend npm packages in `apps/frontend/`: all in `package.json` already
- [X] T005 [P] Configure Vite dev server proxy for `/api` → `http://localhost:8000` in `apps/frontend/vite.config.js` (already configured)
- [X] T006 Add admin seed env vars to `apps/backend/.env.example`: `ADMIN_USERNAME` added, others already present

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core infrastructure that MUST be complete before ANY user story can be implemented

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [X] T007 Create migration to add `username` (string, unique) column to users table in `apps/backend/database/migrations/2026_07_05_080000_add_username_to_users_table.php` (role migration already existed)
- [X] T008 [P] Update `User` model with `username` in `$fillable` in `apps/backend/app/Models/User.php`
- [X] T009 [P] Configure `sanctum` guard in `apps/backend/config/auth.php` (already configured from feature 003)
- [X] T010 [P] Update `UserRepository` with `findByUsername()` and `create()` methods in `apps/backend/app/Repositories/UserRepository.php`
- [X] T011 [P] Update `AuthService` with username-based `login()`, `register()`, `logout()`, `tokens()`, and `revokeToken()` methods in `apps/backend/app/Services/AuthService.php`
- [X] T012 Bind `UserRepository` (interface-less concrete binding) in `apps/backend/app/Providers/AppServiceProvider.php`
- [X] T013 [P] Configure CORS in `apps/backend/config/cors.php` (already configured from feature 003)
- [X] T014 [P] Update `apps/backend/routes/api.php` with register route, token routes, and `auth:sanctum` middleware group
- [X] T015 Update `apps/backend/database/seeders/DatabaseSeeder.php` to create admin user with username, name, email, password, role using env vars with defaults

**Checkpoint**: Foundation ready — user story implementation can now begin

---

## Phase 3: User Story 4 - User Registration (Priority: P1)

**Goal**: New users can register with a unique username, name, email, and password

**Independent Test**: `POST /api/register` with valid data → HTTP 201 with token and user data

### Implementation for User Story 4

- [X] T016 [P] [US4] Create `RegisterRequest` form request with validation in `apps/backend/app/Http/Requests/RegisterRequest.php`
- [X] T017 [US4] Add `register()` method to `AuthService` in `apps/backend/app/Services/AuthService.php`
- [X] T018 [US4] Add `register()` method to `AuthController` in `apps/backend/app/Http/Controllers/AuthController.php`
- [X] T019 [US4] Add `POST /api/register` route (public) in `apps/backend/routes/api.php`
- [X] T020 [P] [US4] Create `RegisterPage` component in `apps/frontend/src/pages/RegisterPage.jsx`
- [X] T021 [US4] Add `/register` route (public) to `App.jsx` in `apps/frontend/src/components/App.jsx`

**Checkpoint**: Users can register through the API and registration form

---

## Phase 4: User Story 1 - Administrator Login (Priority: P1)

**Goal**: Administrators can log in with username + password and receive an API token

**Independent Test**: `POST /api/login` with valid credentials → HTTP 200 with token and user data

### Implementation for User Story 1

- [X] T022 [P] [US1] Update `LoginRequest` to validate `username` instead of `email` in `apps/backend/app/Http/Requests/LoginRequest.php`
- [X] T023 [US1] Update `AuthService::login()` to use `findByUsername()` instead of `findByEmail()` in `apps/backend/app/Services/AuthService.php`
- [X] T024 [US1] Update `AuthController::login()` to pass `username` instead of `email`; add `tokens()`, `revokeToken()` methods in `apps/backend/app/Http/Controllers/AuthController.php`
- [X] T025 [US1] Routes updated in `apps/backend/routes/api.php` — login/logout already existed, added token routes
- [X] T026 [P] [US1] Update `LoginPage` to use username field instead of email in `apps/frontend/src/pages/LoginPage.jsx`
- [X] T027 [P] [US1] Update `AuthProvider` login to use username; add register function in `apps/frontend/src/context/AuthProvider.jsx`
- [X] T028 [P] [US1] API service module already exists at `apps/frontend/src/services/api.js`
- [X] T029 [US1] Login route already in `App.jsx`; `AuthProvider` wrap already in `main.jsx`; added `/register` route to `App.jsx`

**Checkpoint**: Users can log in and obtain an API token; frontend auth state is managed

---

## Phase 5: User Story 2 - Protected Route Access (Priority: P1)

**Goal**: Unauthenticated users are redirected to login when accessing protected pages

**Independent Test**: Navigate to `/dashboard` without token → redirected to `/login`

### Implementation for User Story 2

- [X] T030 [P] [US2] `ProtectedRoute` component already exists at `apps/frontend/src/components/ProtectedRoute.jsx`
- [X] T031 [US2] Authenticated routes already wrapped with `ProtectedRoute` in `App.jsx`
- [X] T032 [US2] Logout handler already exists in `TopNav` component calling `useAuth().logout`

**Checkpoint**: All protected routes redirect unauthenticated users to the login page

---

## Phase 6: User Story 3 - Dashboard Layout with Navigation (Priority: P1)

**Goal**: Authenticated users see a responsive dashboard with top nav, sidebar, and content area

**Independent Test**: Log in and verify top nav bar, sidebar, and content area render on dashboard

### Implementation for User Story 3

- [X] T033 [P] [US3] `TopNav` component already exists at `apps/frontend/src/components/TopNav.jsx`
- [X] T034 [P] [US3] `Sidebar` component already exists at `apps/frontend/src/components/Sidebar.jsx`
- [X] T035 [US3] `DashboardPage` already exists at `apps/frontend/src/pages/DashboardPage.jsx`
- [X] T036 [US3] `/dashboard` route already configured in `App.jsx`

**Checkpoint**: Full dashboard layout renders after login with responsive sidebar

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Improvements that affect multiple user stories

- [X] T037 [P] Run backend tests: `cd apps/backend && php artisan test` — 20 passed, 63 assertions
- [X] T038 [P] Run frontend tests: `cd apps/frontend && npm test` — 4 test files, 9 tests passed
- [X] T039 [P] Run PHPStan static analysis: `cd apps/backend && ./vendor/bin/phpstan analyse --level=6` — 0 errors in new/modified code (11 pre-existing errors in Member files)
- [X] T040 [P] TypeScript type check: no `tsconfig.json` exists (frontend uses `.jsx` files); skipped
- [X] T041 [P] Run Laravel Pint for code style: `cd apps/backend && ./vendor/bin/pint` — 2 style issues fixed
- [X] T042 [P] Run frontend lint: `cd apps/frontend && npm run lint` — 0 errors in new/modified code (1 pre-existing error in MembersPage.jsx)
- [X] T043 Run quickstart.md validation scenarios manually (end-to-end API testing) — verify register, login, protected access, dashboard via browser/devtools
- [X] T044 Final code review and cleanup — completed

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion — BLOCKS all user stories
- **US4 Registration (Phase 3)**: Depends on Foundational; no dependency on other stories
- **US1 Login (Phase 4)**: Depends on Foundational; no dependency on other stories
- **US2 Protected Routes (Phase 5)**: Depends on Foundational + US1 (login/logout must work)
- **US3 Dashboard (Phase 6)**: Depends on Foundational + US1 + US2 (needs auth + protected routing)
- **Polish (Phase 7)**: Depends on all user stories being complete

### User Story Dependencies

- **US4 (P1) Registration**: Independent — can be done in parallel with US1
- **US1 (P1) Login**: Independent — admin is seeded, doesn't need US4
- **US2 (P1) Protected Routes**: Depends on US1 (needs working auth flow)
- **US3 (P1) Dashboard**: Depends on US1 + US2 (needs protected auth wrapper)

### Within Each User Story

- Backend form requests before controllers
- Services before controllers
- Pages before route registration
- AuthContext/api service before components that use them

### Parallel Opportunities

| Tasks | Why Parallel |
|-------|-------------|
| T002, T003 | Different Composer operations |
| T004, T005 | Frontend independent tasks |
| T008, T009, T010, T011, T013, T014 | Different files, different concerns |
| T016 (US4) + T022 (US1) | Different form requests |
| T020 (US4) + T026, T027, T028 (US1) | Different frontend components |
| T033, T034 (US3) | Different React components |
| T037–T042 | All independent quality checks |

---

## Parallel Example: User Story 4

```bash
# Launch backend and frontend for US4 in parallel:
Task: "Create RegisterRequest in apps/backend/app/Http/Requests/RegisterRequest.php"
Task: "Create RegisterPage in apps/frontend/src/pages/RegisterPage.jsx"
```

## Parallel Example: User Story 1

```bash
# Launch parallel tasks for US1:
Task: "Create LoginRequest in apps/backend/app/Http/Requests/LoginRequest.php"
Task: "Create LoginPage in apps/frontend/src/pages/LoginPage.jsx"
Task: "Create AuthContext in apps/frontend/src/context/AuthContext.jsx"
Task: "Create API service in apps/frontend/src/services/api.js"
```

---

## Implementation Strategy

### MVP First (User Stories 4 + 1)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational (CRITICAL — blocks all stories)
3. Complete Phase 3: US4 Registration
4. Complete Phase 4: US1 Login
5. **STOP and VALIDATE**: Test register + login independently (Scenario 2, 3, 4, 5 from quickstart.md)
6. Continue with US2 (Protected Routes) and US3 (Dashboard)

### Incremental Delivery

1. Complete Setup + Foundational → Foundation ready
2. Add US4 Registration + US1 Login → Test independently → Deploy/Demo (MVP!)
3. Add US2 Protected Routes → Test independently → Deploy/Demo
4. Add US3 Dashboard Layout → Test independently → Deploy/Demo

### Parallel Team Strategy

With multiple developers:

1. Team completes Setup + Foundational together
2. Once Foundational is done:
   - Developer A: US4 Registration + US1 Login (backend focus — form requests, service, controller)
   - Developer B: US4 Registration + US1 Login (frontend focus — pages, context, API service)
   - Both integrate and test together
3. Developer A or B: US2 Protected Routes + US3 Dashboard

---

## Notes

- [P] tasks = different files, no dependencies on incomplete tasks
- [Story] label maps task to specific user story for traceability
- Each user story is independently completable and testable via its Independent Test
- Commit after each task or logical group
- Stop at any checkpoint to validate the story independently
