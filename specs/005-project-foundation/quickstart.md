# Quickstart Validation Guide: Project Foundation

**Date**: 2026-07-05

**Purpose**: Runnable validation scenarios to verify Phase 1 end-to-end.

---

## Prerequisites

- PHP 8.3+
- Composer 2.8.x
- Node.js 22.x LTS
- npm 11.x

## Setup Commands

### Backend Setup

```bash
cd apps/backend

# Install PHP dependencies
composer install

# Install Sanctum (first-time only)
composer require laravel/sanctum

# Install Pest for testing (first-time only)
composer require pestphp/pest pestphp/pest-plugin-laravel --dev

# Install Larastan for static analysis (first-time only)
composer require larastan/larastan --dev

# Copy environment file (if not already done)
copy .env.example .env

# Generate application key
php artisan key:generate

# Publish Sanctum config and migration
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Run migrations
php artisan migrate

# Seed the admin user
php artisan db:seed

# Start the development server
php artisan serve
```

### Frontend Setup

```bash
cd apps/frontend

# Install npm dependencies
npm install react-router-dom axios bootstrap react-bootstrap

# Install testing dependencies (first-time only)
npm install --save-dev vitest @testing-library/react @testing-library/jest-dom

# Start the dev server
npm run dev
```

---

## Validation Scenarios

### Scenario 1: Health Check

```bash
curl http://localhost:8000/api/health
```

**Expected**:
```json
{
  "success": true,
  "data": { "status": "healthy" },
  "error": null
}
```

---

### Scenario 2: Register (Success)

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"username": "newuser", "name": "New User", "email": "newuser@example.org", "password": "securepass123", "password_confirmation": "securepass123"}'
```

**Expected**: HTTP 201 with a `token` field and `user` object containing the new user in `data`.

---

### Scenario 3: Login (Success)

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"username": "admin", "password": "admin123"}'
```

**Expected**: HTTP 200 with a `token` field and `user` object in `data`.

**Save the token**: Copy the `token` value (e.g., `1|abc123...`) for use in subsequent requests.

---

### Scenario 4: Login (Invalid Credentials)

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"username": "admin", "password": "wrongpassword"}'
```

**Expected**: HTTP 401 with `"error": "The provided credentials are incorrect."`

---

### Scenario 5: Get Authenticated User

```bash
curl http://localhost:8000/api/user \
  -H "Authorization: Bearer {your-token}"
```

**Expected**: HTTP 200 with user data in the response.

---

### Scenario 6: Access Protected Route Without Token

```bash
curl http://localhost:8000/api/user
```

**Expected**: HTTP 401 with `"error": "Unauthenticated."`

---

### Scenario 7: Logout

```bash
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer {your-token}"
```

**Expected**: HTTP 200 with `"message": "Logged out successfully."`

After logout, verify the token is revoked by re-running Scenario 4 with the same token — it should return 401.

---

### Scenario 8: Dashboard Loads in Browser

1. Run `php artisan serve` (backend) and `npm run dev` (frontend)
2. Open `http://localhost:5173` in a browser
3. You should be redirected to `/login`
4. Enter admin credentials and submit
5. You should be redirected to `/dashboard` with:
   - Top navigation bar with app name and user name
   - Sidebar with Dashboard link
   - Main content area with welcome message
6. On screens <768px, the sidebar should collapse (hamburger toggle)
7. Click logout — you should be redirected back to the login page

---

## Running Tests

### Backend Tests

```bash
cd apps/backend
php artisan test
```

Expected: All tests passing with Pest.

### Frontend Tests

```bash
cd apps/frontend
npm test
```

Expected: All tests passing with Vitest.

### Static Analysis

```bash
cd apps/backend
./vendor/bin/phpstan analyse --level=6

cd apps/frontend
npx tsc --noEmit
```
