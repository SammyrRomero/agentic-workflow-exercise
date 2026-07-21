# Research: Membership Fee Payments

**Date**: 2026-07-05 | **Feature**: [spec.md](./spec.md)

## Technology Stack Decisions

### Backend Framework & Auth

- **Decision**: Laravel 12 + Sanctum (existing stack)
- **Rationale**: The project is already built on Laravel 12 with Sanctum token-based authentication. All payment endpoints will be protected with the `auth:sanctum` middleware, consistent with existing API routes.
- **Alternatives considered**: N/A — stack is already established.

### CSS Framework

- **Decision**: Bootstrap 5 + react-bootstrap (existing stack)
- **Rationale**: `package.json` confirms bootstrap 5.3.8 and react-bootstrap 2.10.10 as dependencies. No Tailwind CSS is installed. Per constitution Gate V, Bootstrap will be used exclusively.
- **Alternatives considered**: N/A — stack is already established.

### Database

- **Decision**: MySQL 8.4 LTS (development), in-memory SQLite (test isolation)
- **Rationale**: Established pattern from Phase 001. The payments table will use a composite unique index on (member_id, month, year) to enforce the no-duplicate constraint.
- **Alternatives considered**: N/A — stack is already established.

### Testing

- **Decision**: Pest 3.x for backend (in-memory SQLite), Vitest 4.1.x for frontend
- **Rationale**: Established pattern from Phases 001-006. Payment recording, duplicate prevention, and history display are critical features requiring tests.
- **Alternatives considered**: N/A — stack is already established.

## Existing Patterns & Architecture

### Backend Pattern (from Member Management 006)

The Member Management feature established:
- Controller → Service → Repository → Eloquent Model layering
- Form Requests for validation
- API routes in `routes/api.php`
- JSON envelope responses (`{ success, data, error }`)
- Tests in `tests/Feature/Api/`

The Payment feature will mirror this pattern.

### Frontend Pattern (from Post-Login Dashboard 004)

The Dashboard feature established:
- Feature-based component directories under `src/components/`
- Service modules under `src/services/`
- TypeScript interfaces for data models
- Route additions in `App.tsx`

The Payment feature will follow the same pattern with a `payments/` directory.

## Composite Uniqueness Strategy

**Decision**: Enforce unique (member_id, month, year) at both the database level (composite unique index) and the application level (validation in Form Request).

**Rationale**: Database-level enforcement ensures data integrity regardless of application logic. Application-level validation provides immediate user feedback without waiting for a database constraint violation error.

**Alternatives considered**:
- Database-only: Would result in less user-friendly error messages (raw DB constraint errors).
- Application-only: Risk of race conditions causing duplicate entries under concurrent requests.

## Outstanding Months Calculation

**Decision**: Calculate outstanding months by comparing the set of paid (month, year) combinations against a date range derived from the member's registration date to the current date (or a configurable end date).

**Rationale**: The spec assumes a date range (e.g., registration date to present). This approach is straightforward to implement and query.

**Alternatives considered**:
- Fixed calendar year approach: Simpler but doesn't account for members registered mid-year.
- Lookup table of expected payments: Over-engineered for the current scope.
