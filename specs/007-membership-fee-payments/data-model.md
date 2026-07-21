# Data Model: Membership Fee Payments

## Entity: Payment

Represents a single monthly membership fee payment recorded for a member. Each payment is uniquely identified by the combination of member, month, and year — no duplicate payments are allowed for the same member/month/year.

### Database Table: `payments`

| Column | Type | Constraints | Notes |
|--------|------|-------------|-------|
| `id` | bigint unsigned | PRIMARY KEY, AUTO_INCREMENT | Internal identifier |
| `member_id` | bigint unsigned | NOT NULL, FOREIGN KEY → members(id) | References the paying member |
| `payment_month` | tinyint unsigned | NOT NULL | Month number (1-12) |
| `payment_year` | smallint unsigned | NOT NULL | Year (e.g., 2026) |
| `receipt_number` | varchar(100) | NOT NULL | Official receipt number, user-provided |
| `amount` | decimal(10,2) | NOT NULL | Payment amount, must be > 0 |
| `recorded_by` | bigint unsigned | NOT NULL, FOREIGN KEY → users(id) | Staff user who recorded the payment |
| `recorded_at` | datetime | NOT NULL, DEFAULT CURRENT_TIMESTAMP | When the payment was recorded |
| `created_at` | timestamp | NULLABLE | Laravel default |
| `updated_at` | timestamp | NULLABLE | Laravel default |

### Unique Constraints

| Index Name | Columns | Type |
|------------|---------|------|
| `payments_member_month_year_unique` | `member_id`, `payment_month`, `payment_year` | UNIQUE |
| `payments_member_id_index` | `member_id` | INDEX (for member lookups) |
| `payments_recorded_by_index` | `recorded_by` | INDEX (for staff lookups) |
| `payments_payment_year_index` | `payment_year` | INDEX (for year-based filtering) |

### Validation Rules

| Field | Rules |
|-------|-------|
| `member_id` | required, integer, exists:members,id (member must exist and not be soft-deleted) |
| `payment_month` | required, integer, between:1,12 |
| `payment_year` | required, integer, min:2000, max:2100 |
| `receipt_number` | required, string, max:100 |
| `amount` | required, numeric, min:0.01, regex:/^\d+(\.\d{1,2})?$/ |
| `recorded_by` | required, integer, exists:users,id |

### Composite Uniqueness Validation

- **Rule**: The combination of `(member_id, payment_month, payment_year)` must be unique across all payment records.
- **Enforcement level 1** — Database: Composite UNIQUE index on `(member_id, payment_month, payment_year)`.
- **Enforcement level 2** — Application: Custom validation rule in `RecordPaymentRequest` that checks for existing records before insert.
- **Error response**: `409 Conflict` with message "A payment for this member for [month] [year] already exists."

### State Transitions

The Payment entity has no state transitions. Once recorded, a payment record is immutable — there is no update or delete operation for individual payment records. If a correction is needed, the workflow is record a reversal/credit and then record a new payment. (Deletion/correction of payments is out of scope for this feature.)

### Relationships

- **Payment belongsTo Member**: Each payment is associated with exactly one member. The `member_id` foreign key references `members.id`.
- **Payment belongsTo User (recorded_by)**: Each payment is recorded by exactly one staff user. The `recorded_by` foreign key references `users.id`.

### Laravel Model Structure

```php
class Payment extends Model
{
    protected $fillable = [
        'member_id',
        'payment_month',
        'payment_year',
        'receipt_number',
        'amount',
        'recorded_by',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'payment_month' => 'integer',
            'payment_year' => 'integer',
            'amount' => 'decimal:2',
            'recorded_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Scope: filter by year
    public function scopeForYear(Builder $query, int $year): Builder
    {
        return $query->where('payment_year', $year);
    }

    // Scope: filter by member
    public function scopeForMember(Builder $query, int $memberId): Builder
    {
        return $query->where('member_id', $memberId);
    }
}
```
