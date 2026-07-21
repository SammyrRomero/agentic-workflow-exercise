# Data Model: Member Management

## Entity: Member

Represents a registered senior citizen member. Each member has a unique member number and personal information.

### Database Table: `members`

| Column | Type | Constraints | Notes |
|--------|------|-------------|-------|
| `id` | bigint unsigned | PRIMARY KEY, AUTO_INCREMENT | Internal identifier |
| `psca_number` | varchar(50) | NOT NULL, UNIQUE | Human-readable PSCA identifier, user-provided |
| `osca_number` | varchar(50) | UNIQUE, NULLABLE | Optional OSCA identifier |
| `osca_date_issued` | date | NULLABLE | Date OSCA number was issued; only valid if `osca_number` is present |
| `first_name` | varchar(100) | NOT NULL | |
| `middle_name` | varchar(100) | NULLABLE | |
| `last_name` | varchar(100) | NOT NULL | |
| `birthdate` | date | NOT NULL | Used to compute age; rejected if future or >150 years ago |
| `gender` | varchar(20) | NOT NULL | e.g., Male, Female |
| `civil_status` | varchar(30) | NULLABLE | e.g., Single, Married, Widowed, Divorced, Separated |
| `address` | text | NULLABLE | Full address string |
| `contact_number` | varchar(30) | NULLABLE | Phone/mobile number |
| `date_registered` | datetime | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Automatically set on creation |
| `status` | varchar(20) | NOT NULL, DEFAULT 'active' | Possible values: active, inactive, suspended |
| `deleted_at` | timestamp | NULLABLE | Soft delete flag (Laravel SoftDeletes) |
| `created_at` | timestamp | NULLABLE | Laravel default |
| `updated_at` | timestamp | NULLABLE | Laravel default |

### Indexes

| Index Name | Columns | Type |
|------------|---------|------|
| `members_psca_number_unique` | `psca_number` | UNIQUE |
| `members_osca_number_unique` | `osca_number` | UNIQUE |
| `members_psca_number_index` | `psca_number` | INDEX (for search) |
| `members_osca_number_index` | `osca_number` | INDEX (for search) |
| `members_first_name_index` | `first_name` | INDEX (for search) |
| `members_last_name_index` | `last_name` | INDEX (for search) |
| `members_deleted_at_index` | `deleted_at` | INDEX (for soft delete filtering) |

### Computed Attribute: Age

- **Type**: Integer (years)
- **Computed from**: `birthdate` using `Carbon::parse($birthdate)->age`
- **Storage**: Not stored — computed on read via Laravel accessor
- **Format**: Integer representing full years

### Validation Rules

| Field | Rules |
|-------|-------|
| `psca_number` | required, string, max:50, unique:members (ignore current on update) |
| `osca_number` | string, max:50, unique:members, nullable |
| `osca_date_issued` | date, nullable, prohibited_unless:osca_number,!null, after_or_equal:1900-01-01, before_or_equal:today |
| `first_name` | required, string, max:100 |
| `middle_name` | string, max:100, nullable |
| `last_name` | required, string, max:100 |
| `birthdate` | required, date, before:today, after:150 years ago |
| `gender` | required, string, max:20, in:Male,Female |
| `civil_status` | string, max:30, nullable |
| `address` | string, nullable |
| `contact_number` | string, max:30, nullable |
| `date_registered` | date, nullable (defaults to current time) |
| `status` | string, max:20, in:active,inactive,suspended, nullable (defaults to 'active') |

### State Transitions

```
                    ┌─────────────┐
                    │   Active    │
                    └──────┬──────┘
                           │
              ┌────────────┼────────────┐
              ▼            ▼            ▼
        ┌──────────┐ ┌──────────┐ ┌──────────┐
        │ Inactive │ │ Suspended│ │ (Soft    │
        └──────────┘ └──────────┘ │ Deleted) │
                                  └──────────┘
                                       │
                                  (Restore)
                                       │
                                       ▼
                                  ┌──────────┐
                                  │  Active   │
                                  └──────────┘
```

- **Soft delete**: Moves record from active listings; can be restored to active
- **Status field**: Independent of soft delete — a restored member retains its previous status

### Laravel Model Structure

```php
class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'psca_number',
        'osca_number',
        'osca_date_issued',
        'first_name',
        'middle_name',
        'last_name',
        'birthdate',
        'gender',
        'civil_status',
        'address',
        'contact_number',
        'date_registered',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date:Y-m-d',
            'date_registered' => 'datetime',
            'osca_date_issued' => 'date:Y-m-d',
        ];
    }

    // Accessor: computed age
    public function getAgeAttribute(): int
    {
        return $this->birthdate->age;
    }

    // Scope: search by psca_number, osca_number, or name
    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where('psca_number', 'like', "%{$term}%")
            ->orWhere('osca_number', 'like', "%{$term}%")
            ->orWhere('first_name', 'like', "%{$term}%")
            ->orWhere('last_name', 'like', "%{$term}%");
    }
}
```
