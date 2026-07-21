# Quickstart: Fix Report Association Name

**Date**: 2026-07-12

**Feature**: [spec.md](spec.md) | **Data Model**: [data-model.md](data-model.md) | **Contracts**: [contracts/api.md](contracts/api.md)

## Prerequisites

- Backend server running (`cd apps/backend && php artisan serve`)
- Frontend dev server running (`cd apps/frontend && npm run dev`)
- Database migrated and seeded (`cd apps/backend && php artisan migrate --seed`)
- Authenticated admin user

## Validation Scenarios

### Scenario 1: Association name appears in on-screen report

1. Log in as an admin user
2. Navigate to General Settings and set Association Name to "Test Association"
3. Navigate to Reports and select "Complete Member List"
4. Click "Generate"
5. **Expected**: Report header displays "Test Association" not "Philippine Senior Citizens Association"

### Scenario 2: Association name appears in PDF export

1. After setting the name in Scenario 1, click "Export PDF"
2. Open the downloaded PDF
3. **Expected**: PDF header and footer display "Test Association"

### Scenario 3: Association name updates dynamically

1. Change Association Name in General Settings to "Updated Association"
2. Reload any report or click "Generate"
3. **Expected**: Report header immediately shows "Updated Association" (no hard refresh needed)

### Scenario 4: Fallback when no name is set

1. Clear the Association Name in General Settings (set to empty)
2. Reload any report
3. **Expected**: Report displays "Senior Citizens Association" as fallback

## Test Commands

```bash
# Run all backend tests
cd apps/backend && php artisan test

# Run specific report tests
cd apps/backend && php artisan test --filter="Report"

# Run all frontend tests
cd apps/frontend && npm test

# Type check frontend
cd apps/frontend && npx tsc --noEmit

# Lint backend
cd apps/backend && ./vendor/bin/pint

# Lint frontend
cd apps/frontend && npm run lint
```

## Expected Test Results

- All existing report tests pass (no regressions)
- New assertions for `association_name` field pass in backend response tests
- Frontend tests verify `ReportHeader` displays the `associationName` prop
- PHPStan level 6 passes (zero errors)
- PSR-12 lint passes (zero violations)
