# Data Model: Project Foundation

**Date**: 2026-07-05

**Purpose**: Define the data entities, fields, relationships, and validation rules for the Senior Citizens Association Management System (Phase 1).

---

## Entity: User

Represents an authenticated user of the system.

### Fields

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | integer (auto-increment) | PRIMARY KEY, auto | — | Unique user identifier |
| username | string (255) | REQUIRED, UNIQUE | — | Login credential |
| name | string (255) | REQUIRED | — | Display name |
| email | string (255) | NULLABLE, UNIQUE | null | Email address |
| password | string (255) | REQUIRED (bcrypt hashed) | — | Login credential |
| role | string (50) | REQUIRED | `admin` | User role for authorization |
| email_verified_at | timestamp | NULLABLE | null | Email verification timestamp |
| remember_token | string (100) | NULLABLE | null | Session remember token |
| created_at | timestamp | AUTO | now() | Record creation timestamp |
| updated_at | timestamp | AUTO | now() | Record update timestamp |

### Indexes

- `id` — Primary key (auto)
- `username` — Unique index (for login lookups)
- `email` — Unique index (for future use)
- `role` — Plain index (for role-based filtering in future phases)

### Relationships

- **HasMany** Sanctum `PersonalAccessToken` — each user can have multiple API tokens (for future multi-device support)

---

## Entity: PersonalAccessToken (Sanctum)

Managed automatically by Laravel Sanctum. Represents an API token issued to a user.

### Key Fields (managed by Sanctum migration)

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | integer | PRIMARY KEY | Token identifier |
| tokenable_type | string | REQUIRED | Morph type (`App\Models\User`) |
| tokenable_id | integer | REQUIRED, FK → users.id | User the token belongs to |
| name | string | REQUIRED | Token name (e.g., "auth-token") |
| token | string (64) | REQUIRED, UNIQUE | Hashed token value |
| abilities | text (JSON) | NULLABLE | Token permissions/scopes |
| last_used_at | timestamp | NULLABLE | Last usage timestamp |
| expires_at | timestamp | NULLABLE | Token expiration |
| created_at | timestamp | AUTO | Token creation |
| updated_at | timestamp | AUTO | Token update |

### Relationships

- **BelongsTo** `User` — each token belongs to one user

---

## Validation Rules

### Login Request

| Field | Rule | Message |
|-------|------|---------|
| username | required, string, exists:users,username | "The provided credentials are incorrect." |
| password | required, string, min:8 | "The provided credentials are incorrect." |

**Login Error Handling**: Return a generic "The provided credentials are incorrect." message for both invalid username and invalid password to prevent user enumeration.

### Register Request

| Field | Rule | Message |
|-------|------|---------|
| username | required, string, min:3, max:255, unique:users,username | "The username has already been taken." |
| name | required, string, max:255 | "The name field is required." |
| email | nullable, email, max:255, unique:users,email | "The email has already been taken." |
| password | required, string, min:8, confirmed | "The password confirmation does not match." |

**Registration Error Handling**: Return field-specific validation errors for each invalid field.

---

## State Transitions

### User Authentication States

```
[Unauthenticated] --register(valid input)--> [Authenticated + Token issued]
[Unauthenticated] --login(valid credentials)--> [Authenticated + Token issued]
[Authenticated] --logout(token revocation)--> [Unauthenticated]
[Authenticated] --token expires--> [Unauthenticated]
```

### Login Flow

1. User submits `POST /api/login` with `username` + `password`
2. System validates input via `LoginRequest` form request
3. `AuthService::login()` verifies credentials against database via `UserRepository`
4. On success: Sanctum issues a new token; returns token + user data
5. On failure: Returns 401 with error message

### Logout Flow

1. User submits `POST /api/logout` with Bearer token in Authorization header
2. `AuthService::logout()` revokes the current token
3. Returns 200 success confirmation

### Registration Flow

1. User submits `POST /api/register` with `username`, `name`, `email`, `password`, `password_confirmation`
2. System validates input via `RegisterRequest` form request
3. `AuthService::register()` creates user via `UserRepository`, issues a new Sanctum token
4. Returns 201 with token + user data
