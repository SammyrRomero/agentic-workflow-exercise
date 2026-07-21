# Quickstart: Backup and Settings

## Prerequisites

- The application is running (backend: `php artisan serve`, frontend: `npm run dev`)
- An admin user exists in the database (role = 'admin')
- MySQL server is running and accessible

## Setup

### Run Migrations

```bash
cd apps/backend
php artisan migrate
```

### Seed Default Settings

```bash
php artisan db:seed --class=SettingsSeeder
```

## Validation Scenarios

### Scenario 1: Create a Backup

1. Log in as an admin user
2. Navigate to `/settings` (Backup tab)
3. Click "Create Backup"
4. **Expected**: A success message appears, and a backup file is created on the server

**Verify with API**:
```bash
curl -X POST /api/backup \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
# Expected: 201 with success message and backup details
```

### Scenario 2: Download a Backup

1. After creating a backup, click the download button next to the backup entry
2. **Expected**: A `.sql` file is downloaded

**Verify with API**:
```bash
curl -X GET /api/backup/{id}/download \
  -H "Authorization: Bearer {token}"
# Expected: 200 with binary file stream
```

### Scenario 3: Restore from Backup

1. Navigate to `/settings` (Restore tab)
2. Select a valid backup SQL file
3. Confirm the restore action
4. **Expected**: A success message appears, and the user is prompted to reload

**Verify with API**:
```bash
curl -X POST /api/backup/restore \
  -H "Authorization: Bearer {token}" \
  -F "backup_file=@/path/to/backup.sql"
# Expected: 200 with success message
```

### Scenario 4: Invalid Backup File Rejected

1. Try uploading a non-SQL file (e.g., a `.txt` or `.jpg`) to the restore endpoint
2. **Expected**: An error message "Invalid backup file" is displayed

### Scenario 5: Change Password

1. Navigate to `/settings` (Account Settings tab)
2. Enter current password, new password, and confirmation
3. Click "Update Password"
4. **Expected**: Success message "Password updated successfully"

**Verify with API**:
```bash
curl -X POST /api/password/change \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"current_password":"old","new_password":"new12345","new_password_confirmation":"new12345"}'
# Expected: 200 with success message
```

### Scenario 6: Update General Settings

1. Navigate to `/settings` (General Settings tab)
2. Update the Association Name field
3. Click "Save"
4. **Expected**: Changes persist after page reload

**Verify with API**:
```bash
curl -X PUT /api/settings \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"association_name":"New Name"}'
# Expected: 200 with success message

curl -X GET /api/settings \
  -H "Authorization: Bearer {token}"
# Expected: 200 with updated association_name
```

### Scenario 7: View System Information

1. Navigate to `/settings` (System Information tab)
2. **Expected**: All 8 system fields are displayed with correct values

**Verify with API**:
```bash
curl -X GET /api/system/info \
  -H "Authorization: Bearer {token}"
# Expected: 200 with system information
```

### Scenario 8: Non-Admin Access Denied

1. Log in as a non-admin user
2. Navigate to `/settings`
3. **Expected**: Redirected to dashboard or "Access denied" message

## Running Tests

### Backend Tests

```bash
cd apps/backend
php artisan test --filter="Backup|Setting|PasswordChange|SystemInfo"
```

### Frontend Tests

```bash
cd apps/frontend
npm test -- --reporter=verbose
npm test -- SettingsPage
```

## Expected Outcomes

- **Backup**: `.sql` file created, downloadable, restorable
- **Restore**: Database replaced with backup data, reload prompt shown
- **Password**: Updated with validation (current password + confirmation)
- **Settings**: Persisted key-value pairs, cached for performance
- **System Info**: Accurate environment data displayed
- **Authorization**: Admin-only access enforced on all endpoints
