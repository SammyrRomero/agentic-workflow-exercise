# API Contracts: Backup and Settings

**Base URL**: `/api`

**Authentication**: All endpoints require `auth:sanctum` middleware and `admin` role gate. Responses use the standard JSON envelope: `{ success: bool, data: ..., error: string|null }`.

## Backup Endpoints

### Create Backup

```
POST /api/backup
```

Creates a database backup and stores it on the server.

**Request**: No body required.

**Response (201)**:
```json
{
  "success": true,
  "data": {
    "message": "Backup created successfully.",
    "backup": {
      "id": 1,
      "filename": "backup_20260708_143022.sql",
      "file_size": 1048576,
      "created_at": "2026-07-08T14:30:22.000000Z"
    }
  },
  "error": null
}
```

**Response (409 - conflict)**:
```json
{
  "success": false,
  "data": null,
  "error": "A backup or restore operation is already in progress."
}
```

**Response (500 - failure)**:
```json
{
  "success": false,
  "data": null,
  "error": "Backup failed: Insufficient disk space."
}
```

### List Backups

```
GET /api/backup
```

Returns a list of all backup operations.

**Response (200)**:
```json
{
  "success": true,
  "data": {
    "backups": [
      {
        "id": 1,
        "filename": "backup_20260708_143022.sql",
        "file_size": 1048576,
        "status": "success",
        "initiated_by": { "id": 1, "name": "Admin User" },
        "created_at": "2026-07-08T14:30:22.000000Z"
      }
    ],
    "last_backup_at": "2026-07-08T14:30:22.000000Z"
  },
  "error": null
}
```

### Download Backup

```
GET /api/backup/{id}/download
```

Downloads a specific backup file.

**Response (200)**: Binary file stream with `Content-Type: application/octet-stream` and `Content-Disposition: attachment; filename="backup_20260708_143022.sql"`.

**Response (404)**:
```json
{
  "success": false,
  "data": null,
  "error": "Backup file not found."
}
```

### Restore from Backup

```
POST /api/backup/restore
```

Restores the database from an uploaded backup file.

**Request**: `multipart/form-data`
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| backup_file | file | Yes | The backup SQL file to restore from |

**Response (200)**:
```json
{
  "success": true,
  "data": {
    "message": "Restore completed successfully. Please reload the application."
  },
  "error": null
}
```

**Response (422 - invalid file)**:
```json
{
  "success": false,
  "data": null,
  "error": "Invalid backup file. Please select a valid MySQL backup SQL file."
}
```

**Response (409 - conflict)**:
```json
{
  "success": false,
  "data": null,
  "error": "A backup or restore operation is already in progress."
}
```

## Password Change Endpoint

### Change Password

```
POST /api/password/change
```

Changes the authenticated user's password.

**Request**:
```json
{
  "current_password": "oldPassword123",
  "new_password": "NewPassword456",
  "new_password_confirmation": "NewPassword456"
}
```

**Response (200)**:
```json
{
  "success": true,
  "data": {
    "message": "Password updated successfully."
  },
  "error": null
}
```

**Response (422)**:
```json
{
  "success": false,
  "data": null,
  "error": "Current password is incorrect."
}
```

**Validation Errors (422)**:
```json
{
  "success": false,
  "data": null,
  "error": {
    "current_password": ["The current password field is required."],
    "new_password": ["The new password must be at least 8 characters.", "The new password confirmation does not match."]
  }
}
```

## Settings Endpoints

### Get Settings

```
GET /api/settings
```

Returns all settings grouped by category.

**Response (200)**:
```json
{
  "success": true,
  "data": {
    "settings": {
      "general": {
        "association_name": "Senior Citizens Association",
        "association_address": "123 Main Street",
        "contact_number": "+63 912 345 6789",
        "email_address": "admin@example.com",
        "association_logo": "/storage/logos/logo.png"
      },
      "payment": {
        "default_membership_fee": "100",
        "currency_symbol": "₱"
      },
      "system": {
        "system_name": "Senior Citizens Association Management System",
        "system_version": "1.0.0"
      }
    }
  },
  "error": null
}
```

### Update Settings

```
PUT /api/settings
```

Updates one or more settings.

**Request**:
```json
{
  "association_name": "Updated Association Name",
  "association_address": "456 New Address",
  "default_membership_fee": "150"
}
```

**Response (200)**:
```json
{
  "success": true,
  "data": {
    "message": "Settings updated successfully."
  },
  "error": null
}
```

**Response (422)**:
```json
{
  "success": false,
  "data": null,
  "error": {
    "association_name": ["The association name field is required."]
  }
}
```

### Upload Logo

```
POST /api/settings/logo
```

Uploads the association logo image.

**Request**: `multipart/form-data`
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| logo | file | Yes | Image file (JPG, PNG, GIF), max 2MB |

**Response (200)**:
```json
{
  "success": true,
  "data": {
    "message": "Logo updated successfully.",
    "logo_url": "/storage/logos/logo_20260708_143022.png"
  },
  "error": null
}
```

## System Information Endpoint

### Get System Info

```
GET /api/system/info
```

Returns system information.

**Response (200)**:
```json
{
  "success": true,
  "data": {
    "system_name": "Senior Citizens Association Management System",
    "system_version": "1.0.0",
    "database_type": "MySQL",
    "database_file_location": config('database.connections.mysql.database'),
    "laravel_version": app()->version(),
    "php_version": PHP_VERSION,
    "application_environment": config('app.env'),
    "last_backup_at": "2026-07-08T14:30:22.000000Z"
  },
  "error": null
}
```

## Error Codes

| HTTP Status | Meaning |
|-------------|---------|
| 200 | Success |
| 201 | Created (backup initiated) |
| 401 | Unauthenticated |
| 403 | Forbidden (non-admin user) |
| 404 | Backup file not found |
| 409 | Conflict (operation in progress) |
| 422 | Validation error |
| 500 | Server error |
