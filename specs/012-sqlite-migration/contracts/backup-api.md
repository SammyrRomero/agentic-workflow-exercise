# Backup/Restore API Contract

## Overview

The backup/restore API interface remains the same from the frontend's perspective. The contract documents how the backend backup service interacts with the SQLite database.

## Backup Create

**Endpoint**: `POST /api/backup`

**Response** (success):
```json
{
    "success": true,
    "data": {
        "id": 1,
        "filename": "backup_20260710_120000.sqlite",
        "file_size": 1048576,
        "created_at": "2026-07-10T12:00:00+00:00"
    }
}
```

**Response** (failure):
```json
{
    "success": false,
    "error": "Backup failed: Insufficient disk space."
}
```

**SQLite behavior**: Creates a file copy of `database/database.sqlite` and stores it in `storage/app/backups/`. Backup file extension changes from `.sql` to `.sqlite` to reflect the native format.

## Backup Download

**Endpoint**: `GET /api/backup/{id}/download`

**Response**: Binary file stream of the `.sqlite` backup file.

## Backup Delete

**Endpoint**: `DELETE /api/backup/{id}`

**Response**:
```json
{
    "success": true,
    "data": {
        "message": "Backup deleted successfully."
    }
}
```

## Backup Restore

**Endpoint**: `POST /api/backup/restore`

**Request Body**:
```json
{
    "file_path": "C:\\backups\\backup_20260710_120000.sqlite"
}
```

**Response** (success):
```json
{
    "success": true,
    "data": {
        "message": "Restore completed successfully. Please reload the application."
    }
}
```

**SQLite behavior**: Closes all database connections, replaces `database/database.sqlite` with the selected backup file, reconnects, and triggers schema refresh.

## Backup List

**Endpoint**: `GET /api/backups`

**Response**:
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "filename": "backup_20260710_120000.sqlite",
            "file_size": 1048576,
            "status": "success",
            "initiated_by": { "id": 1, "name": "Admin" },
            "created_at": "2026-07-10T12:00:00+00:00"
        }
    ]
}
```

## Error States

| Condition | HTTP Status | Error Message |
|-----------|-------------|---------------|
| Backup already in progress | 409 | "A backup or restore operation is already in progress." |
| Database file missing/corrupt | 500 | "Backup failed: ..." |
| Restore file not found | 404 | "Backup file not found." |
| Restore file invalid format | 400 | "Invalid backup file." |
| Disk full during backup | 500 | "Backup failed: Insufficient disk space." |
