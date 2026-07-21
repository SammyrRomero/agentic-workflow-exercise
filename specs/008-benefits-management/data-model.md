# Data Model: Benefits Management

## Entity: BenefitType

Represents a category or type of benefit (e.g., "Medical Assistance", "Financial Aid", "Food Package"). Each benefit type has a unique name and an active/inactive status.

### Database Table: `benefit_types`

| Column | Type | Constraints | Notes |
|--------|------|-------------|-------|
| `id` | bigint unsigned | PRIMARY KEY, AUTO_INCREMENT | Internal identifier |
| `name` | varchar(100) | NOT NULL, UNIQUE | Display name, user-provided |
| `description` | text | NULLABLE | Optional description of the benefit type |
| `is_active` | tinyint(1) | NOT NULL, DEFAULT 1 | 1 = Active (available for selection), 0 = Inactive |
| `created_at` | timestamp | NULLABLE | Laravel default |
| `updated_at` | timestamp | NULLABLE | Laravel default |

### Indexes

| Index Name | Columns | Type |
|------------|---------|------|
| `benefit_types_name_unique` | `name` | UNIQUE |
| `benefit_types_is_active_index` | `is_active` | INDEX (for filtering active types) |

### Validation Rules

| Field | Rules |
|-------|-------|
| `name` | required, string, max:100, unique:benefit_types (ignore current on update) |
| `description` | string, nullable |
| `is_active` | boolean, nullable (defaults to true) |

### State Transitions

```
                  ┌──────────────┐
                  │    Active    │
                  └──────┬───────┘
                         │
                    (Deactivate)
                         │
                         ▼
                  ┌──────────────┐
                  │   Inactive   │
                  └──────────────┘
                         │
                    (Reactivate)
                         │
                         ▼
                  ┌──────────────┐
                  │    Active    │
                  └──────────────┘
```

- **Deactivate**: Sets `is_active = 0`. Benefit type is no longer available for new benefit records. Existing records remain visible.
- **Reactivate**: Sets `is_active = 1`. Benefit type becomes available again for new benefit records.
- **Permanent deletion**: Only allowed if no benefit records reference this benefit type. Otherwise, deactivation must be used instead.

### Laravel Model Structure

```php
class BenefitType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function benefits(): HasMany
    {
        return $this->hasMany(Benefit::class);
    }

    // Scope: only active types
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Scope: search by name
    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where('name', 'like', "%{$term}%");
    }
}
```

---

## Entity: Benefit

Represents a single benefit record — one instance of a benefit received by a member. Each benefit belongs to one member and one benefit type.

### Database Table: `benefits`

| Column | Type | Constraints | Notes |
|--------|------|-------------|-------|
| `id` | bigint unsigned | PRIMARY KEY, AUTO_INCREMENT | Internal identifier |
| `member_id` | bigint unsigned | NOT NULL, FOREIGN KEY → members(id) | References the receiving member |
| `benefit_type_id` | bigint unsigned | NOT NULL, FOREIGN KEY → benefit_types(id) | References the benefit type |
| `benefit_value` | decimal(10,2) | NULLABLE | Optional monetary/value amount, must be ≥ 0 if entered |
| `release_date` | date | NOT NULL | Date the benefit was released/received |
| `remarks` | text | NULLABLE | Optional free-text notes |
| `recorded_by` | bigint unsigned | NOT NULL, FOREIGN KEY → users(id) | Staff user who recorded the benefit |
| `created_at` | timestamp | NULLABLE | Laravel default |
| `updated_at` | timestamp | NULLABLE | Laravel default |

### Indexes

| Index Name | Columns | Type |
|------------|---------|------|
| `benefits_member_id_index` | `member_id` | INDEX (for member history queries) |
| `benefits_benefit_type_id_index` | `benefit_type_id` | INDEX (for type-based queries) |
| `benefits_release_date_index` | `release_date` | INDEX (for chronological ordering) |

### Foreign Keys

| Column | References | On Delete |
|--------|------------|-----------|
| `member_id` | `members(id)` | CASCADE |
| `benefit_type_id` | `benefit_types(id)` | RESTRICT |
| `recorded_by` | `users(id)` | RESTRICT |

### Validation Rules

| Field | Rules |
|-------|-------|
| `member_id` | required, exists:members,id; member must not be soft-deleted |
| `benefit_type_id` | required, exists:benefit_types,id; benefit type must be active |
| `benefit_value` | numeric, min:0, nullable |
| `release_date` | required, date |
| `remarks` | string, nullable, max:1000 |

### Relationships

- **Benefit → Member**: BelongsTo (many benefits belong to one member)
- **Benefit → BenefitType**: BelongsTo (many benefits belong to one benefit type)
- **Benefit → Recorder (User)**: BelongsTo (the staff user who recorded the benefit)

### Computed Fields (not stored)

| Field | Computation |
|-------|-------------|
| `total_benefits` | Count of benefit records for a member |
| `total_value` | Sum of `benefit_value` where not null, for a member |

### Laravel Model Structure

```php
class Benefit extends Model
{
    protected $fillable = [
        'member_id',
        'benefit_type_id',
        'benefit_value',
        'release_date',
        'remarks',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'benefit_value' => 'decimal:2',
            'release_date' => 'date:Y-m-d',
        ];
    }

    // Relationships
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function benefitType(): BelongsTo
    {
        return $this->belongsTo(BenefitType::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Scope: for a specific member, ordered newest first
    public function scopeForMember(Builder $query, int $memberId): Builder
    {
        return $query->where('member_id', $memberId)
            ->orderBy('release_date', 'desc')
            ->orderBy('created_at', 'desc');
    }
}
```

---

## Entity Relationship Diagram

```
┌──────────────┐       ┌──────────────────┐       ┌──────────────┐
│    Member    │       │     Benefit      │       │ BenefitType  │
├──────────────┤       ├──────────────────┤       ├──────────────┤
│ id (PK)      │──┐    │ id (PK)          │    ┌──│ id (PK)      │
│ member_number│  │    │ member_id (FK)   │────┘  │ name (UNIQUE)│
│ first_name   │  └────│ benefit_type_id  │───────│ description  │
│ ...          │       │ benefit_value    │       │ is_active    │
└──────────────┘       │ release_date     │       └──────────────┘
                       │ remarks          │
                       │ recorded_by (FK) │
                       │ recorded_at      │
                       │ created_at       │
                       │ updated_at       │
                       └──────────────────┘
```
