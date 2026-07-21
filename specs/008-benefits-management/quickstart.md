# Quickstart: Benefits Management

## Prerequisites

- Backend dev server running: `cd apps/backend && php artisan serve`
- Frontend dev server running: `cd apps/frontend && npm run dev`
- Database migrated: `cd apps/backend && php artisan migrate`
- Authenticated as admin (see seed credentials in `.env.example`)
- At least one member record exists in the system (create via Members section)

## Validation Scenarios

### Scenario 1: Create a Benefit Type

1. Log in to the application at `http://localhost:5173/login`
2. Navigate to **Benefits** in the sidebar
3. Click **Add Benefit Type**
4. Fill in the form:
   - Name: `Medical Assistance`
   - Description: `Financial assistance for medical expenses`
5. Click **Save**
6. **Expected**: Redirected to benefit types list with success message; "Medical Assistance" visible in the list with Active status

### Scenario 2: Validate Duplicate Benefit Type Name

1. Create a benefit type with name `Medical Assistance`
2. Try creating another benefit type with the same name
3. **Expected**: "The name has already been taken." error message

### Scenario 3: Deactivate a Benefit Type

1. Create a benefit type with name `Food Package`
2. Record at least one benefit using this benefit type (see Scenario 5)
3. Navigate to the benefit types list and click **Deactivate** on "Food Package"
4. **Expected**: Benefit type status changes to Inactive
5. Go to record a new benefit for a member
6. **Expected**: "Food Package" is no longer available in the benefit type dropdown

### Scenario 4: Prevent Deletion of Referenced Benefit Type

1. Ensure a benefit type has associated benefit records
2. Attempt to delete it from the benefit types list
3. **Expected**: The system shows a message that the benefit type has been deactivated instead of deleted

### Scenario 5: Record a Benefit for a Member

1. Navigate to **Members** and click on a member's profile
2. Click the **Benefits** tab (if not already active)
3. Click **Record Benefit**
4. Fill in the form:
   - Benefit Type: Select `Medical Assistance`
   - Benefit Value: `5000.00`
   - Release Date: Select today's date
   - Remarks: `Quarterly medical subsidy`
5. Click **Save**
6. **Expected**: The benefit record appears in the member's benefit history with the correct details

### Scenario 6: Record a Benefit Without Value

1. On the member's Benefits tab, click **Record Benefit**
2. Fill in:
   - Benefit Type: Select any active type
   - Release Date: Select today's date
   - Leave Benefit Value and Remarks blank
3. Click **Save**
4. **Expected**: Benefit record is saved successfully; value column shows empty

### Scenario 7: Validate Benefit Value (Negative Rejected)

1. Attempt to record a benefit with Benefit Value set to `-100`
2. **Expected**: "The benefit value must be at least 0." error message

### Scenario 8: View Benefits in Member Profile

1. Navigate to a member with multiple benefit records
2. Click the **Benefits** tab
3. **Expected**:
   - All benefits displayed in reverse chronological order (newest first)
   - Total number of benefits displayed
   - Total value of benefits displayed (if any have a value entered)

### Scenario 9: Empty Benefits State

1. Navigate to a member with no benefit records
2. Click the **Benefits** tab
3. **Expected**: Message "No benefits have been recorded for this member." is displayed

### Scenario 10: Edit a Benefit Record

1. Navigate to a member's Benefits tab
2. Click **Edit** on an existing benefit record
3. Change the Benefit Value and click **Save**
4. **Expected**: Updated value reflected in the benefit history

### Scenario 11: Delete a Benefit Record

1. Navigate to a member's Benefits tab
2. Click **Delete** on an existing benefit record and confirm
3. **Expected**: Benefit record removed from history; total count and value updated

### Scenario 12: Benefit Type Search

1. Create at least 3 benefit types with distinct names
2. On the benefit types list page, enter a search term matching one type
3. **Expected**: Only matching benefit types displayed
4. Clear the search
5. **Expected**: Full benefit types list restored

## Running Tests

### Backend Tests

```bash
cd apps/backend
php artisan test --filter=BenefitType
php artisan test --filter=Benefit
```

Expected: All Benefit Type CRUD tests and Benefit record tests pass.

### Frontend Tests

```bash
cd apps/frontend
npm test
```

Expected: All benefit management page/component tests pass.

## API Verification (curl)

### Create a Benefit Type:

```bash
curl -X POST http://localhost:8000/api/benefit-types \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Medical Assistance",
    "description": "Financial assistance for medical expenses"
  }'
```

### List Benefit Types (paginated):

```bash
curl "http://localhost:8000/api/benefit-types?page=1&per_page=20" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Search Benefit Types:

```bash
curl "http://localhost:8000/api/benefit-types?search=Medical" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Deactivate a Benefit Type:

```bash
curl -X DELETE http://localhost:8000/api/benefit-types/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Record a Benefit for Member:

```bash
curl -X POST http://localhost:8000/api/members/1/benefits \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "benefit_type_id": 1,
    "benefit_value": 5000.00,
    "release_date": "2026-07-05",
    "remarks": "Quarterly medical subsidy"
  }'
```

### List Benefits for a Member:

```bash
curl http://localhost:8000/api/members/1/benefits \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Update a Benefit Record:

```bash
curl -X PUT http://localhost:8000/api/members/1/benefits/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"benefit_value": 6000.00}'
```

### Delete a Benefit Record:

```bash
curl -X DELETE http://localhost:8000/api/members/1/benefits/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Data Model Reference

See [data-model.md](./data-model.md) for the complete Benefit Type and Benefit entity definitions, fields, validation rules, indexes, and relationships.

## API Contract Reference

See [contracts/api.md](./contracts/api.md) for the complete API endpoint specifications, request/response formats, and error codes.
