# Implementation Plan: Project Foundation

**Branch**: `005-project-foundation` | **Date**: 2026-07-05 | **Spec**: [spec.md](./spec.md)

**Input**: Feature specification from `specs/005-project-foundation/spec.md`

**Note**: This template is filled in by the `/speckit.plan` command. See `.specify/templates/plan-template.md` for the execution workflow.

## Summary

Build the foundation of the Senior Citizens Association Management System: authentication (login/logout/register via Sanctum API tokens), database setup with SQLite, a pre-seeded Administrator account, user registration, and a responsive dashboard layout with top navigation bar, sidebar, and placeholder content. Protected routes ensure unauthenticated users are redirected to login.

## Technical Context

**Language/Version**: PHP 8.3+ (backend) / JavaScript (React 19.2.x, JSX, frontend)

**Primary Dependencies**: 
- Backend: Laravel 12, Sanctum (API token auth)
- Frontend: react-router-dom 7.x (routing), axios 1.18.x (HTTP client), bootstrap 5.x (CSS framework), react-bootstrap (React components)

**Storage**: SQLite (local-only, file-based database)

**Testing**: Pest 4.x (backend) with in-memory SQLite; Vitest 4.1.x (frontend) — to be configured in this phase

**Target Platform**: Modern browsers (Chrome, Firefox, Safari, Edge — last 2 major versions); local-only installation on Windows/Linux/macOS

**Project Type**: Web application (monolithic Laravel backend + React SPA frontend)

**Performance Goals**: Login page load <2s; dashboard render <3s; bundle size <500KB gzipped; API response <200ms p95

**Constraints**: 
- Backend: All code under `apps/backend/`; PSR-12 style; PHPStan level 6
- Frontend: Bootstrap 5 as CSS framework; WCAG 2.1 AA; responsive mobile-first
- SQLite as database (per .env.example default)
- Repository + Service pattern on backend
- Registration requires a unique username, name, email, and password; login uses username instead of email
- Sanctum token-based auth (not session)

**Scale/Scope**: Single-user/single-admin local deployment; single organization; Phase 1 establishes the shell for future features

## Constitution Check

*GATE: Post-design re-evaluation complete.*

**Constitution Gates** (from `.specify/memory/constitution.md`):

| Gate | Criteria | Status |
|------|----------|--------|
| **I - Code Quality** | PSR-12, PHPStan level 6, TypeScript strict, no dead code | ✅ (fresh scaffold; compliance built from start) |
| **II - Testing** | Pest backend, Vitest frontend; critical features tested | ✅ (documented in research.md: Pest for backend, Vitest for frontend) |
| **III - Laravel & React Standards** | Thin controllers, Service classes, Form Requests, Eloquent, reusable components | ✅ (AuthController delegates to AuthService; LoginRequest and RegisterRequest for validation; Repository pattern for data access) |
| **IV - UX Consistency** | Consistent design, error/loading/empty states, responsive, WCAG 2.1 AA | ✅ (Bootstrap responsive shell; error states in API contracts; ProtectedRoute handles auth state) |
| **V - Frontend Standards** | CSS framework from package.json; never mix frameworks | ✅ (Bootstrap 5 + react-bootstrap chosen; no Tailwind) |
| **VI - Performance** | API <200ms p95, bundle <500KB gzipped, no N+1, eager loading | ✅ (small dataset, standard practices) |
| **VII - Security** | Sanctum + bcrypt, input validation, .env.example only, XSS/CSRF protection | ✅ (Sanctum install planned; HasApiTokens on User model; CORS configured; LoginRequest validates input) |
| **VIII - AI Code Gen** | Inspect before modify, reuse existing patterns | ✅ (scaffold is minimal — new files follow existing conventions) |
| **IX - Maintainability** | Follow existing architecture, avoid unnecessary abstractions | ⚠️ Repository + Service pattern is an additional abstraction beyond what the constitution default suggests, but is explicitly required by the feature spec |

**Complexity Justification**: No complexity violations. The Repository + Service pattern is explicitly required by the spec. All other patterns (thin controllers, Form Requests, Eloquent, reusable React components) follow standard Laravel/React conventions as mandated by the constitution.

## Project Structure

### Documentation (this feature)

```text
specs/005-project-foundation/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
└── contracts/           # Phase 1 output
```

### Source Code (repository root)

```text
apps/backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── AuthController.php        # [NEW] Login/logout/register/tokens
│   │   └── Requests/
│   │       ├── LoginRequest.php           # [NEW] Login validation
│   │       └── RegisterRequest.php        # [NEW] Registration validation
│   ├── Models/
│   │   └── User.php                       # [UPDATED] Add HasApiTokens, role field
│   ├── Repositories/
│   │   └── UserRepository.php             # [NEW] User data access
│   ├── Services/
│   │   └── AuthService.php                # [NEW] Auth business logic
│   └── Providers/
│       └── AppServiceProvider.php         # [UPDATED] Bind interfaces
├── config/
│   ├── auth.php                           # [UPDATED] Add sanctum guard
│   ├── cors.php                           # [NEW] CORS configuration
│   └── sanctum.php                        # [NEW] Sanctum config
├── database/
│   ├── migrations/
│   │   └── [timestamp]_add_role_to_users_table.php  # [NEW] Add role column
│   └── seeders/
│       └── DatabaseSeeder.php             # [UPDATED] Seed admin account
├── routes/
│   └── api.php                            # [NEW] API routes
└── tests/
    └── Feature/
        └── AuthTest.php                   # [NEW] Auth endpoint tests

apps/frontend/
├── src/
│   ├── components/
│   │   ├── App.jsx                        # [UPDATED] Router setup
│   │   ├── ProtectedRoute.jsx             # [NEW] Route guard
│   │   ├── TopNav.jsx                     # [NEW] Top navigation bar
│   │   └── Sidebar.jsx                    # [NEW] Sidebar navigation
│   ├── pages/
│   │   ├── LoginPage.jsx                  # [NEW] Login form
│   │   ├── RegisterPage.jsx               # [NEW] Registration form
│   │   └── DashboardPage.jsx              # [NEW] Dashboard placeholder
│   ├── services/
│   │   └── api.js                         # [NEW] Axios HTTP client
│   ├── context/
│   │   └── AuthContext.jsx                # [NEW] Auth state management
│   └── main.jsx                           # [UPDATED] Wrap with providers
├── package.json                           # [UPDATED] Add deps + scripts
└── vite.config.js                         # [UPDATED] Proxy config for API
```

**Structure Decision**: Follows the existing `apps/backend/` and `apps/frontend/` scaffold conventions. Backend adds the Repository/Service layer under `app/Repositories/` and `app/Services/`. Frontend uses a `context/` directory for AuthContext (matching React convention).

## Complexity Tracking

No complexity violations identified. Standard Laravel backend + React frontend architecture. Repository + Service pattern is an explicit spec requirement.

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| — | — | — |

## Constitution Compliance

- [ ] Follows Laravel & React standards
- [ ] Uses existing project architecture
- [ ] No unnecessary dependencies introduced
- [ ] UI framework determined from package.json (Bootstrap chosen)
- [ ] Responsive design considered
- [ ] Validation implemented
- [ ] Security considerations addressed
- [ ] Performance considerations addressed
