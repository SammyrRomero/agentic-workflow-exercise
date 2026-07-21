# Quickstart: Member Management

## Prerequisites

- Backend dev server running: `cd apps/backend && php artisan serve`
- Frontend dev server running: `cd apps/frontend && npm run dev`
- Database migrated: `cd apps/backend && php artisan migrate`
- Authenticated as admin (see seed credentials in `.env.example`)

## Validation Scenarios

### Scenario 1: Create a Member

1. Log in to the application at `http://localhost:5173/login`
2. Navigate to Members section in the sidebar
3. Click "Add Member" button
4. Fill in the form:
   - PSCA Number: `PSCA-2024-0001`
   - OSCA Number: `OSCA-001`
   - OSCA Date Issued: `2024-01-15`
   - First Name: `Juan`
   - Middle Name: `Dela`
   - Last Name: `Cruz`
   - Birthdate: `1950-03-15`
   - Gender: `Male`
   - Civil Status: `Married`
   - Address: `123 Rizal St, Manila`
   - Contact Number: `09171234567`
5. Click "Save"
6. **Expected**: Redirected to member list with success message; new member visible in the list

### Scenario 2: Validate Required Fields

1. Navigate to "Add Member"
2. Leave all fields blank and click "Save"
3. **Expected**: Validation errors shown for: psca_number, first_name, last_name, birthdate, gender

### Scenario 3: Validate Duplicate Member Number

1. Create a member with PSCA number `PSCA-2024-0001`
2. Try creating another member with the same PSCA number
3. **Expected**: "The psca number has already been taken." error message

### Scenario 4: Search Members

1. Ensure at least 3 members exist with different names
2. Type a partial name (e.g., "Juan") into the search bar
3. **Expected**: Only members matching "Juan" appear in the list
4. Clear the search
5. **Expected**: Full member list restored

### Scenario 5: View Member Profile

1. Click on a member's name or "View" button in the list
2. **Expected**: Profile page shows all member fields including computed age
3. Verify age is correct for the given birthdate

### Scenario 6: Edit Member

1. Navigate to a member's profile
2. Click "Edit"
3. Change the last name and click "Save"
4. **Expected**: Member list shows updated last name

### Scenario 7: Soft Delete Member

1. View a member's profile
2. Click "Delete" and confirm
3. **Expected**: Member removed from active list
4. Search for the deleted member by name
5. **Expected**: Member not found in search results

### Scenario 8: Restore Soft-Deleted Member

1. (Via backend only for now) Run: `cd apps/backend && php artisan tinker`
2. `$member = App\Models\Member::withTrashed()->where('psca_number', 'PSCA-2024-0001')->first();`
3. `$member->restore();`
4. **Expected**: Member reappears in active list on the frontend

### Scenario 9: Pagination

1. Ensure more than 15 members exist in the database
2. Navigate to the member list page
3. **Expected**: Only 15 members shown; pagination controls visible at bottom
4. Click page 2
5. **Expected**: Next 15 members displayed; URL updates to `?page=2`

## Running Tests

### Backend Tests

```bash
cd apps/backend
php artisan test --filter=Member
```

Expected: All member CRUD tests pass (create, read, update, soft delete, search, pagination, validation).

### Frontend Tests

```bash
cd apps/frontend
npm test
```

Expected: All member page/component tests pass.

## API Verification (curl)

### Create a member:

```bash
curl -X POST http://localhost:8000/api/members \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "psca_number": "PSCA-2024-0001",
    "first_name": "Juan",
    "last_name": "Cruz",
    "birthdate": "1950-03-15",
    "gender": "Male"
  }'
```

### List members (paginated):

```bash
curl http://localhost:8000/api/members?page=1&per_page=10 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Search members:

```bash
curl "http://localhost:8000/api/members?search=Juan" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### View member:

```bash
curl http://localhost:8000/api/members/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Update member:

```bash
curl -X PUT http://localhost:8000/api/members/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"last_name": "Santos", "contact_number": "09189876543"}'
```

### Soft delete member:

```bash
curl -X DELETE http://localhost:8000/api/members/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Restore member:

```bash
curl -X PATCH http://localhost:8000/api/members/1/restore \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Data Model Reference

See [data-model.md](./data-model.md) for the complete Member entity definition, fields, validation rules, and indexes.

## API Contract Reference

See [contracts/api.md](./contracts/api.md) for the complete API endpoint specifications, request/response formats, and error codes.
