# Quickstart: SQLite Migration Validation Guide

## Prerequisites

- PHP 8.3+ with extensions: `pdo_sqlite`, `sqlite3`, `gd`, `mbstring`, `xml`, `dom`
- Composer 2.x
- Node.js 22.x + npm 11.x (for frontend build only — not required on target machine)

## Setup Validation

### 1. Configure SQLite

```bash
cd apps/backend
cp .env.example .env
# .env already sets DB_CONNECTION=sqlite — no changes needed
php artisan key:generate
```

### 2. Run Migrations

```bash
php artisan migrate
```

**Expected**: All tables created. Check: `ls -la database/database.sqlite` exists. Run `php artisan tinker --execute="DB::select('SELECT name FROM sqlite_master WHERE type=\\'table\\'')"` and verify all expected tables appear.

### 3. Run Seeders (if any)

```bash
php artisan db:seed
```

### 4. Run Backend Tests

```bash
php artisan test
```

**Expected**: All tests pass (Pest uses in-memory SQLite, which is already configured).

### 5. Build Frontend

```bash
cd ../frontend
npm ci
npm run build
```

**Expected**: `dist/` directory is created with the bundled React app.

### 6. Serve the App

```bash
cp -r dist/* ../backend/public/
cd ../backend
php artisan serve
```

**Expected**: App accessible at `http://localhost:8000`. Login page loads.

## Feature Validation Scenarios

### Authentication
1. Register a new user → success
2. Login with registered user → receives token
3. Access protected route → successful
4. Logout → token revoked

### CRUD Operations
1. Create a new member → member saved and displayed
2. Edit member → changes persisted after page reload
3. Delete member → member removed
4. Repeat for: payments, benefits, benefit types, settings

### Reports
1. Generate Complete Member List report → data displays correctly
2. Generate Monthly Fee Collection report → correct totals shown
3. Export to PDF → file downloads without errors
4. Export to Excel → file downloads with correct data

### Backup/Restore (SQLite-specific)
1. Create a backup → `.sqlite` file created in backup directory
2. View backup list → backup appears with correct metadata
3. Restore from backup → data replaced, reload prompt shown
4. Verify restored data → matches pre-backup state

### Windows Deployment
1. Run `start.bat` → app launches at `http://localhost:8000`
2. Stop and restart → works without data loss

## Run Commissions Reference

```bash
# Full test suite
cd apps/backend && php artisan test

# Specific feature tests
cd apps/backend && php artisan test --filter="BackupTest"
cd apps/backend && php artisan test --filter="MemberTest"
cd apps/backend && php artisan test --filter="PaymentTest"

# Frontend tests
cd apps/frontend && npm test
cd apps/frontend && npx tsc --noEmit
cd apps/frontend && npm run lint
```
