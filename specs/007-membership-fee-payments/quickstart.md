# Quickstart: Membership Fee Payments

**Date**: 2026-07-05 | **Feature**: [spec.md](./spec.md) | **Data Model**: [data-model.md](./data-model.md) | **API Contracts**: [contracts/api.md](./contracts/api.md)

## Prerequisites

- [ ] Laravel backend running at `apps/backend` with completed migrations (Phases 001-006)
- [ ] React frontend running at `apps/frontend` (Phases 002, 004)
- [ ] Authentication system in place with Sanctum (Phase 003)
- [ ] Member management feature complete (Phase 006) with at least one test member record
- [ ] At least one authenticated staff user with an API token

## Setup

### 1. Run Migration

```bash
cd apps/backend
php artisan migrate
```

Creates the `payments` table with composite unique constraint on (member_id, payment_month, payment_year).

### 2. Run Backend Tests

```bash
cd apps/backend
php artisan test --filter=Payment
```

All Payment tests must pass.

### 3. Run Frontend Tests

```bash
cd apps/frontend
npm test -- --run
```

Payment component tests must pass.

### 4. Start Development Servers

```bash
# Terminal 1: Backend
cd apps/backend && php artisan serve

# Terminal 2: Frontend
cd apps/frontend && npm run dev
```

## Validation Scenarios

### Scenario 1: Record a Successful Payment

1. Authenticate and obtain a Sanctum token
2. **POST** `/api/members/{memberId}/payments` with:
   ```json
   {
     "payment_month": 1,
     "payment_year": 2026,
     "receipt_number": "REC-001",
     "amount": 100.00
   }
   ```
3. **Expected**: HTTP 201 with payment record in response body
4. Verify the payment appears in payment history (User Story 2)

### Scenario 2: Prevent Duplicate Payment

1. Repeat Scenario 1 with the **same** member, month, and year
2. **Expected**: HTTP 409 with error message "A payment for this member for January 2026 already exists."

### Scenario 3: View Payment History with Running Total

1. Record 2-3 payments for the same member across different months
2. **GET** `/api/members/{memberId}/payments`
3. **Expected**: All payments listed in reverse chronological order with `running_total` summing all amounts

### Scenario 4: View Outstanding Months

1. **GET** `/api/members/{memberId}/payments/outstanding`
2. **Expected**: List of months (from registration date to current) that have no payment record
3. If all months have payments, `fully_paid` is `true`

### Scenario 5: Validation Errors

1. **POST** `/api/members/{memberId}/payments` with missing `receipt_number`
2. **Expected**: HTTP 422 with validation error
3. **POST** with `amount: 0`
4. **Expected**: HTTP 422 with validation error for amount

### Scenario 6: Soft-Deleted Member Cannot Record Payment

1. Soft-delete a member (**DELETE** `/api/members/{memberId}`)
2. Attempt to record a payment for that member
3. **Expected**: HTTP 404 (member not found)

## Verification Checklist

- [x] Payment recorded successfully (HTTP 201)
- [x] Duplicate same member/month/year rejected (HTTP 409)
- [x] Payment history displays all payments in reverse chronological order
- [x] Running total displayed correctly
- [x] Outstanding months listed correctly
- [x] Fully-paid status indicated when applicable
- [x] Invalid inputs return validation errors (HTTP 422)
- [x] Payments for non-existent members rejected (HTTP 404)
- [x] Payments for soft-deleted members rejected (HTTP 404)
- [x] Search/filter by year, month, member name, member number works
