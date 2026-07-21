# Research: Project Foundation

**Date**: 2026-07-05

**Purpose**: Document technical decisions, alternatives considered, and rationale for Phase 1 of the Senior Citizens Association Management System.

---

## 1. Backend Authentication Strategy

**Decision**: Use Laravel Sanctum with API token authentication.

**Rationale**: Sanctum is the constitution-mandated auth package (Section VII). Token-based auth provides a clean decoupling between the Laravel backend and React SPA frontend, matching the existing architectural pattern. Sanctum's `HasApiTokens` trait enables per-device token management, and the `auth:sanctum` middleware protects API routes.

**Implementation Steps**:
1. Install `laravel/sanctum` via Composer
2. Publish Sanctum config and migration
3. Add `HasApiTokens` trait to `User` model
4. Configure `sanctum` guard in `config/auth.php`
5. Configure CORS for frontend origin
6. Create `routes/api.php` with auth endpoints

**Alternatives Considered**:
- **Laravel Breeze/Jetstream**: Overkill — these are starter kits with additional features not needed (team management, email verification).
- **Laravel UI (Blade)**: Not compatible with React SPA architecture.
- **Custom JWT**: Sanctum provides the same capabilities with less code and better Laravel integration.

---

## 2. Frontend Routing & Auth State

**Decision**: Use react-router-dom v7 for client-side routing with a React Context-based AuthContext for state management.

**Rationale**: react-router-dom is the standard React routing library. A React Context provides global auth state without introducing Redux or other state management libraries, keeping dependencies minimal. The `ProtectedRoute` component wraps authenticated routes and redirects to login when unauthenticated.

**Token Storage**: LocalStorage (matching the existing API-driven pattern). The token is sent as a Bearer token in the Authorization header via an Axios interceptor.

**Alternatives Considered**:
- **Zustand/Redux**: Unnecessary complexity for Phase 1 — Context + hooks suffices for a single-user application.
- **URL-based token**: Less secure; LocalStorage with proper HttpOnly cookies would be better for production but requires session-based auth.

---

## 3. CSS Framework

**Decision**: Use Bootstrap 5 + react-bootstrap for the UI.

**Rationale**: Per user clarification, Bootstrap is the chosen CSS framework. react-bootstrap provides React-idiomatic components (Navbar, Sidebar, Card, Button, Form) that map to Bootstrap classes, avoiding raw Bootstrap markup in JSX.

**Alternatives Considered**:
- **Tailwind CSS**: Rejected per user choice.
- **Plain CSS/BEM**: Would require writing a design system from scratch — Bootstrap provides a complete, accessible, responsive design system out of the box.

---

## 4. Database

**Decision**: Use SQLite (file-based) as the database.

**Rationale**: The `.env.example` defaults to SQLite (`DB_CONNECTION=sqlite`). For a local-only single-organization system, SQLite provides zero-configuration setup, no server process, and simple backup (single file). The existing migration system works identically with SQLite.

**Impact**: The existing `database/database.sqlite` file is already referenced in `config/database.php`. No changes needed to the database configuration.

**Alternatives Considered**:
- **MySQL**: Constitution-listed primary database, but requires a running MySQL server. Overkill for a local-only single-user system.
- **PostgreSQL**: Same deployment overhead as MySQL.

---

## 5. Repository & Service Pattern

**Decision**: Implement Repository pattern for data access (UserRepository) and Service pattern for business logic (AuthService).

**Rationale**: The spec explicitly requires this pattern. The pattern provides:
- Separation of concerns (data access ↔ business logic ↔ HTTP handling)
- Testability (repositories and services can be mocked)
- Consistency with Laravel's dependency injection

**Structure**:
- `app/Repositories/UserRepository.php` — Eloquent queries for User model
- `app/Services/AuthService.php` — Login/logout/register/token business logic
- `app/Http/Controllers/AuthController.php` — Thin controller that delegates to AuthService

**Repository Interface**: For Phase 1, a concrete repository class is sufficient. Interface extraction can be added later if multiple storage backends are needed (YAGNI principle, per Constitution Section IX).

---

## 6. Frontend Dependencies

**Decision**: Install the following npm packages:

| Package | Version | Purpose |
|---------|---------|---------|
| `react-router-dom` | ^7.x | Client-side routing |
| `axios` | ^1.18.x | HTTP client for API calls |
| `bootstrap` | ^5.x | CSS framework |
| `react-bootstrap` | ^2.x | React Bootstrap components |

**Not Installed** (rejected per constitution):
- `@tanstack/react-query`: Not needed in Phase 1 — manual fetch with useEffect/state is sufficient for login/token management.
- `zustand` / `redux`: AuthContext + hooks is sufficient for Phase 1.
- `formik` / `react-hook-form`: Native form handling with state is sufficient for a login form.

---

## 7. Backend Dependencies

**Decision**: Install the following Composer packages:

| Package | Type | Purpose |
|---------|------|---------|
| `laravel/sanctum` | require | API token authentication |
| `pestphp/pest` | require-dev | Testing framework |
| `pestphp/pest-plugin-laravel` | require-dev | Pest Laravel integration |
| `larastan/larastan` | require-dev | PHPStan for Laravel |

**Already Present** (from scaffold): `laravel/framework`, `laravel/pint`, `phpunit/phpunit`

---

## 8. Vite Configuration

**Decision**: Configure Vite dev server to proxy `/api` requests to the Laravel backend (default `http://localhost:8000`).

**Rationale**: During development, the Vite dev server runs on port 5173 and the Laravel server on port 8000. Without a proxy, API requests would face CORS errors. The proxy avoids configuring CORS for development.

**Production**: In production, both frontend and backend can be served from the same domain, or a reverse proxy (Nginx) handles the routing.

---

## 9. Admin Seeding

**Decision**: Update `DatabaseSeeder.php` to create a single admin user with a known email and password (configurable via `.env`).

**Credentials** (defaults):
- Username: `admin`
- Password: `admin123`
- Name: `Administrator`
- Email: `admin@seniors-association.org`
- Role: `admin`

**Seed Implementation**:
```php
User::create([
    'username' => env('ADMIN_USERNAME', 'admin'),
    'name' => env('ADMIN_NAME', 'Administrator'),
    'email' => env('ADMIN_EMAIL', 'admin@seniors-association.org'),
    'password' => Hash::make(env('ADMIN_PASSWORD', 'admin123')),
    'role' => 'admin',
]);
```

**Migration**: Add a `role` column to the users table (string, default 'admin').

---

## 10. Dashboard Layout Components

**Decision**: Build the authenticated layout with:

1. **TopNav** (`src/components/TopNav.jsx`): Bootstrap Navbar with app name, user avatar/name, and logout button
2. **Sidebar** (`src/components/Sidebar.jsx`): Bootstrap-based vertical nav with Dashboard link (collapses on mobile via offcanvas)
3. **DashboardPage** (`src/pages/DashboardPage.jsx`): Welcome message with placeholder cards for future features
4. **ProtectedRoute** (`src/components/ProtectedRoute.jsx`): Checks auth context, redirects to `/login` if unauthenticated

**Responsive Behavior**: On screens <768px, the sidebar collapses into a hamburger-toggled offcanvas panel (Bootstrap's offcanvas component). The top nav remains visible with a hamburger toggle button.

---

## Summary of Technology Choices

| Concern | Decision |
|---------|----------|
| Auth Package | Laravel Sanctum (API tokens) |
| CSS Framework | Bootstrap 5 + react-bootstrap |
| Frontend Router | react-router-dom v7 |
| HTTP Client | axios 1.x |
| Database | SQLite (default) |
| Backend Testing | Pest 4.x |
| Frontend Testing | Vitest 4.x |
| Static Analysis | PHPStan level 6 + Pint |
| State Management | React Context (AuthContext) |
| Architecture | Repository ↔ Service ↔ Controller |
| Vite Proxy | `/api` → `http://localhost:8000` |
