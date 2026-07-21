# Quickstart: Analytics Dashboard

## Prerequisites

- Backend server running (`php artisan serve`)
- Frontend dev server running (`npm run dev`)
- Database migrated and seeded with sample data

## Validation Scenarios

### Scenario 1: Dashboard loads with data

1. Ensure at least one Member, Payment, and Benefit record exist in the database
2. Log in as an authenticated staff user (POST `/api/login`)
3. Navigate to `/dashboard`
4. **Expected**: All 7 statistics cards display values > 0, recent activity lists show records, charts render with data, birthdays/unpaid panels show relevant members, quick action buttons are visible

### Scenario 2: Empty database behavior

1. Use a fresh database with no records
2. Log in and navigate to `/dashboard`
3. **Expected**: All cards show 0, activity lists show empty-state messages, charts show zero values, birthdays/unpaid panels show appropriate empty messages, no errors in console

### Scenario 3: API contract compliance

```bash
# Authenticate
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"password"}'
# Save token, then:
curl http://localhost:8000/api/dashboard \
  -H "Authorization: Bearer <token>"
```

**Expected**: Response matches the contract defined in `contracts/api-dashboard.md`. All numeric values are strings formatted to 2 decimal places or integers.

### Scenario 4: Quick action navigation

1. Log in and navigate to `/dashboard`
2. Click each quick action button:
   - **Add New Member** → navigates to `/members/create`
   - **Record Membership Fee** → navigates to `/payments`
   - **Record Benefit** → navigates to `/benefits`
   - **View Members** → navigates to `/members`
3. **Expected**: Each click navigates to the correct route without errors

### Scenario 5: Chart data accuracy

1. Record sample data across multiple months:
   - Payment #1: member 1, month 1, 2026, amount 500
   - Payment #2: member 2, month 1, 2026, amount 300
   - Payment #3: member 1, month 2, 2026, amount 500
   - Benefit #1: member 1, type 1, value 1000, release 2026-01-15
   - Benefit #2: member 2, type 2, value 1500, release 2026-02-20
2. Load dashboard
3. **Expected**: Fee chart shows month 1 = 800, month 2 = 500. Benefit chart shows month 1 = 1000, month 2 = 1500.

### Scenario 6: Birthday and unpaid members detection

1. Create a member with birthdate in the current month
2. Create a member who has NOT paid for the current month/year
3. Load dashboard
4. **Expected**: Birthday panel shows the member. Unpaid panel shows the member who hasn't paid.

## Test Commands

```bash
# Backend tests
cd apps/backend && php artisan test --filter=Dashboard

# Frontend tests
cd apps/frontend && npm test -- --run
```

## Expected Test Outcomes

- All dashboard API tests pass (assert correct JSON structure, empty DB handling, data accuracy)
- All dashboard component tests pass (assert correct rendering with mock data, empty states, navigation clicks)
- No regression in existing member, payment, or benefit tests
