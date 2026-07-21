# Data Model: Backup and Settings

## Entities

### Setting

Stores application configuration as key-value pairs.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | bigint unsigned | PK, auto-increment | Primary key |
| key | varchar(100) | UNIQUE, NOT NULL | Setting identifier (snake_case) |
| value | text | NULLABLE | Setting value (JSON-encoded for complex values) |
| group | varchar(50) | NOT NULL, DEFAULT 'general' | Logical grouping (general, payment, system) |
| description | text | NULLABLE | Human-readable description of the setting |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Record update timestamp |

**Indexes**: UNIQUE on `key`

**Predefined Keys**:

| Key | Group | Default Value | Description |
|-----|-------|--------------|-------------|
| association_name | general | 'Senior Citizens Association' | Display name of the association |
| association_address | general | '' | Physical address of the association |
| contact_number | general | '' | Primary contact phone number |
| email_address | general | NULL | Contact email (optional) |
| association_logo | general | NULL | Path to logo image file |
| default_membership_fee | payment | '0' | Default membership fee amount |
| currency_symbol | payment | '₱' | Currency symbol for monetary display |
| system_name | system | 'Senior Citizens Association Management System' | System display name |
| system_version | system | '1.0.0' | Application version |
| last_backup_at | system | NULL | Timestamp of last successful backup |

### BackupLog

Records backup and restore operations for audit purposes.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | bigint unsigned | PK, auto-increment | Primary key |
| filename | varchar(255) | NOT NULL | Name of the backup file |
| file_path | text | NOT NULL | Full filesystem path to the backup file |
| file_size | bigint | NULLABLE | Size of the backup file in bytes |
| type | varchar(20) | NOT NULL, DEFAULT 'backup' | Operation type: 'backup' or 'restore' |
| status | varchar(20) | NOT NULL | Status: 'success', 'failed', 'in_progress' |
| initiated_by | bigint unsigned | FK -> users.id | Administrator who performed the operation |
| error_message | text | NULLABLE | Error details if status is 'failed' |
| created_at | timestamp | NULLABLE | Record creation timestamp |

**Indexes**: INDEX on `status`, INDEX on `initiated_by`
**Foreign Keys**: `initiated_by` REFERENCES `users(id)` ON DELETE CASCADE

### User (existing - extended)

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| ... | ... | ... | Existing fields unchanged |
| last_password_change | timestamp | NULLABLE | NEW: Timestamp of last password change |

## Relationships

```
User 1──N BackupLog    (an administrator initiates many backup/restore operations)
User 1──1 Setting      (settings are global, not per-user)
```

## State Transitions

### Backup Operation

```
[Idle] → User clicks "Create Backup" → [In Progress]
  → Success: [Completed] → BackupLog.status = 'success', file saved
  → Failure: [Failed] → BackupLog.status = 'failed', error_message set
```

### Restore Operation

```
[Idle] → User selects file → File validated
  → Invalid: [Rejected] → Error message, no state change
  → Valid: User confirms → [In Progress]
    → Success: [Completed] → Database restored, reload prompt
    → Failure: [Failed] → Error message, database may be inconsistent
```

## Validation Rules

### Setting

- `key`: Required, string, max 100 chars, unique, regex: `/^[a-z][a-z0-9_]*$/`
- `value`: Optional, string
- `group`: Required, string, max 50 chars

### BackupLog

- `filename`: Required, string, max 255 chars
- `file_path`: Required, string
- `status`: Required, enum: 'success', 'failed', 'in_progress'
- `initiated_by`: Required, exists in users table

### Password Change

- `current_password`: Required, string, must match user's current bcrypt hash
- `new_password`: Required, string, min 8 chars, confirmed (must match `new_password_confirmation`)
