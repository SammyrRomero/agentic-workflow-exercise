<!--
  ============================================================================
  SYNC IMPACT REPORT
  ============================================================================
  Version change: 1.0.1 -> 1.1.0
  Modified sections:
    - Technology Stack & Standards (added PHP 8.3, Composer 2.8.x, npm 11.x rows)
  Added sections: None
  Removed sections: None
  Templates requiring updates:
    - .specify/templates/plan-template.md (already generic - no changes needed)
    - .specify/templates/spec-template.md (already generic - no changes needed)
    - .specify/templates/tasks-template.md (already generic - no changes needed)
    - .specify/templates/checklist-template.md (already generic - no changes needed)
    - .specify/templates/constitution-template.md (already generic - no changes needed)
  Dependent artifacts updated:
    - docs/notes.md (added Development Tools section with pinned versions)
  Deferred TODOs: None
  ============================================================================
-->

# IDS Constitution

## Core Principles

### I. Code Quality

All PHP code MUST adhere to PSR-12 coding standards; all JavaScript/React code MUST
follow ESLint + Prettier conventions as configured in the project. Static analysis
(PHPStan level 6 for backend, TypeScript strict mode for frontend) MUST pass before
any merge. No dead code, commented-out code, or debug artifacts (dd(), dump(),
console.log, debugger) shall be committed. Every PR MUST receive at least one
approving code review before merging.

_Rationale_: Consistent, clean code reduces maintenance burden, accelerates
onboarding, and prevents regressions.

### II. Testing Standards

All new business logic SHOULD include automated tests where practical. 
Backend tests SHOULD use Pest.
Frontend tests SHOULD use Vitest.
Critical features such as authentication, authorization, financial calculations, and data integrity MUST be tested.
The test suite MUST pass before merging changes.

_Rationale_: Testing prevents regressions while allowing flexibility during development.

### III. Laravel & React Standards

Every feature MUST follow Laravel and React best practices.

Backend:
- Keep controllers thin.
- Place business logic in Service classes.
- Use Form Requests for validation.
- Use Eloquent relationships.
- Use Route Model Binding.
- Use Migrations instead of raw SQL.
- Keep Laravel Blade views (if any) free of business logic.


Frontend:
- Build reusable React components.
- Keep components focused on a single responsibility.
- Use React hooks appropriately.
- Avoid duplicated UI logic.
- Follow the project's ESLint and Prettier configuration.
- Keep React components focused on presentation and UI behavior.

_Rationale_: Following framework conventions improves maintainability and consistency.

### IV. User Experience Consistency

Every interface MUST be simple, consistent, and responsive.

All UI components MUST follow a consistent design system (shared component library,
uniform spacing, typography, and color palette). Every component MUST handle error,
loading, and empty states. All API responses MUST use a consistent JSON envelope
(`{ success: bool, data: ..., error: ... }`). Use pagination for database-backed datasets when the record count would negatively impact usability or performance. Default to server-side pagination for database-backed lists. Use client-side pagination only for small, in-memory datasets. Combine pagination with search, sorting, and filtering where appropriate.
No horizontal scrolling. The frontend MUST be responsive
(mobile-first) and meet WCAG 2.1 AA accessibility standards.

_Rationale_: Inconsistent UX erodes user trust, increases support burden, and
dilutes brand identity.

### V. Frontend Standards

The CSS framework MUST be determined from package.json.

- If Tailwind is installed, use Tailwind exclusively.
- If Bootstrap is installed, use Bootstrap exclusively.
- Never mix Tailwind and Bootstrap.
- Prefer framework utility classes before writing custom CSS.
- Avoid inline styles whenever possible.

_Rationale_: A single styling framework keeps the UI consistent and maintainable.

### VI. Performance Requirements

API response time MUST be <200ms at p95 for standard endpoints (excluding file
uploads). N+1 database queries are strictly prohibited; eager loading MUST be used.
Frontend initial bundle size MUST be <500KB gzipped. Hot endpoints MUST employ
caching (Laravel cache facade, Redis, or Octane). Database indexes MUST be present on columns commonly used in WHERE, JOIN, and ORDER BY clauses. Use Laravel's built-in pagination for large database-backed datasets. Avoid retrieving entire datasets when pagination or lazy loading is more appropriate.

_Rationale_: Performance is a feature — slow applications directly cause user churn
and lost revenue.

### VII. Security & Data Integrity

Authentication MUST use Laravel Sanctum with bcrypt-hashed passwords. All API
endpoints MUST validate and sanitize input. Never commit .env files or secrets; use
.env.example as the reference. JWT tokens (if used) MUST have expiration; Sanctum
tokens MUST be scoped to the minimum necessary. SQL injection, XSS, and CSRF
protections MUST remain active in all environments. Authorization MUST be enforced for all protected resources using Laravel Policies or Gates where appropriate.

_Rationale_: Security breaches are existential threats; proactive defense is
non-negotiable.

### VIII. AI Code Generation

Before generating code:

- Inspect package.json to determine the frontend stack.
- Reuse existing components before creating new ones.

Before modifying existing code:

- Understand the surrounding implementation.
- Preserve existing behavior unless the requested task requires changes.

Before implementing a feature:

- Inspect existing code before creating new files or components.
- Reuse existing services, hooks, components, utilities, and models whenever appropriate.

All generated code MUST:

- Compile without errors.
- Follow the existing project architecture.
- Modify only files related to the requested task.
- Avoid unnecessary refactoring.
- Avoid placeholder code and TODOs.
- Be production-ready.
- Match the existing coding style.

New dependencies MUST NOT be introduced unless they provide a clear benefit that cannot be reasonably achieved using existing project dependencies or framework features.

Before introducing a new dependency:

- Inspect package.json.
- Reuse existing libraries when possible.
- Prefer Laravel, React, and browser-native capabilities.
- Choose actively maintained packages.
- Introduce new dependencies only when they provide significant value.

Before proposing a solution:

- Prefer existing project conventions over introducing new architectural patterns.

Before creating or modifying files:

- Determine whether the requested change belongs in `apps/backend` or `apps/frontend`.
- Do not place backend code in the frontend project or frontend code in the backend project.

_Rationale_: Consistent AI-generated code reduces review time and prevents regressions.

### IX. Maintainability

Every feature SHOULD:

- Follow the existing project architecture.
- Avoid unnecessary abstractions.
- Keep functions and components focused on a single responsibility.
- Prefer readability over premature optimization.
- Refactor duplicated logic when it improves maintainability without increasing complexity.
- Avoid creating new abstractions unless they provide clear long-term value.

_Rationale_: Maintainable code reduces future development cost and improves long-term stability.

## Technology Stack & Standards

| Technology                               | Version                            |
| ---------------------------------------- | ---------------------------------- |
| Laravel (backend)                        | 12.x                               |
| React (frontend)                         | 19.2.x                             |
| Vite                                     | latest compatible                  |
| MySQL (database)                         | 8.4 LTS                            |
| Pest (backend testing, in-memory SQLite) | 4.x                                |
| Vitest (frontend testing)                | 4.1.x                              |
| Laravel Sanctum + bcrypt (auth)          | Latest compatible with Laravel 12  |
| axios (HTTP client)                      | 1.18.x                             |
| jsonwebtoken (JWT)                       | 9.0.x                              |
| react-router-dom (routing)               | 7.18.x                             |
| Node.js (runtime)                        | 22.x LTS                           |
| PHP (runtime)                            | 8.3+                               |
| Composer (dependency manager)            | 2.8.x                              |
| npm (package manager)                    | 11.x                               |
| CSS Framework                            | Bootstrap or Tailwind (detect from package.json) |
| Project structure                        | Monorepo: apps/backend (Laravel), apps/frontend (React), docs/, specs/|

## Repository Layout

- `apps/backend` contains the Laravel application.
- `apps/frontend` contains the React application.
- `docs` contains project documentation.
- `specs` contains feature specifications.
- Do not create new top-level directories unless explicitly requested.

All generated code MUST follow the existing repository structure.

Environment configuration follows `.env.example` — never commit `.env` or `.env.*` files.

The working environment MUST have:

- PHP 8.3+
- Composer 2.8.x
- Node.js 22.x LTS
- npm 11.x

## Development Workflow & Quality Gates

Development follows a phased workflow:

1. **Specification**: Feature is specified in `specs/[###-feature-name]/spec.md`
   with prioritized user stories (P1, P2, P3).
2. **Planning**: Implementation plan is created with a constitution compliance check.
3. **Setup**: Project scaffolding, dependency installation, tooling configuration.
4. **Foundational**: Shared infrastructure (database, auth, routing) — blocks all
   stories.
5. **Implementation**: User stories implemented in priority order (P1 -> P2 -> P3).
6. **Quality Gates** (MUST pass before merge):
   - Static analysis passes (PHPStan Level 6, TypeScript strict)
   - Full test suite passes (Pest + Vitest)
   - Code review approved (minimum one reviewer)
   - Constitution compliance verified
7. **Polish**: Cross-cutting concerns — documentation updates, cleanup, performance
   tuning.

Complexity violations MUST be documented and justified in the plan.

## Governance

This constitution supersedes all other development guidelines and practices.
Amendments require:

- A documented rationale for the change.
- Team approval before adoption.
- A migration plan if the amendment is backward-incompatible.
- A semantic version bump per the project versioning policy.
- This constitution takes precedence over generated code when conflicts arise.

**Compliance**: Every PR MUST include a constitution compliance check. Violations
MUST be explicitly justified. Complexity exceeding project needs MUST be flagged
and approved during code review.

---

**Version**: 1.1.0 | **Ratified**: 2026-06-27 | **Last Amended**: 2026-06-27
