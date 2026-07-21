# Data Model: Reports Module

The Reports Module is a read-only query layer over existing entities. No new tables, columns, or indexes are introduced.

## Source Entities

### Member

**Table**: `members`
**Key reports**: Complete Member List, Active Members, Inactive Members, Deceased Members, Birthdays by Month

| Field | Type | Used In Reports | Notes |
|-------|------|-----------------|-------|
| id | bigint PK | All member reports | Foreign key for payments, benefits |
| psca_number | varchar(255) UNIQUE | All member reports | Sortable |
| first_name | varchar(255) | All member reports | Concatenated with middle/last name for display |
| middle_name | varchar(255) | All member reports | |
| last_name | varchar(255) | All member reports | Sortable via computed full name |
| birthdate | date | Birthdays report | MONTH(birthdate) for birthday filtering |
| contact_number | varchar(255) | All member reports | Display column |
| address | text | All member reports | Display column |
| status | enum('Active','Inactive','Deceased') | Status-based reports | Active/Inactive/Deceased filters |
| date_registered | date | Date range filtering | For registration date filters |
| gender | varchar(50) | Display column | |
| civil_status | varchar(50) | Display column | |

**Relationships**:
- `payments()`: HasMany → Payment (member_id)
- `benefits()`: HasMany → Benefit (member_id)

**Scopes to use**: `search()`, `active()`, `inactive()`, `deceased()`

### Payment

**Table**: `payments`
**Key reports**: Monthly Collection, Payment History, Unpaid Fees, Collection Summary by Month/Year

| Field | Type | Used In Reports | Notes |
|-------|------|-----------------|-------|
| id | bigint PK | All fee reports | |
| member_id | bigint FK | All fee reports | JOIN to members table |
| payment_month | tinyint | Fee reports | 1-12, sortable |
| payment_year | smallint | Fee reports | Sortable |
| receipt_number | varchar(255) | Display column | |
| amount | decimal(10,2) | Fee reports | Aggregated for totals |
| recorded_at | timestamp | | |
| recorded_by | bigint FK | | |

**Relationships**:
- `member()`: BelongsTo → Member
- `recorder()`: BelongsTo → User

**Scopes to use**: `forYear($year)`, `forMember($memberId)`

### Benefit

**Table**: `benefits`
**Key reports**: Benefits Released, Benefits History, Benefits Summary by Type, Benefits by Date Range

| Field | Type | Used In Reports | Notes |
|-------|------|-----------------|-------|
| id | bigint PK | All benefit reports | |
| member_id | bigint FK | Benefit reports | JOIN to members table |
| benefit_type_id | bigint FK | Benefit reports | JOIN to benefit_types table |
| benefit_value | decimal(10,2) nullable | Benefit reports | Aggregated for totals |
| release_date | date | Benefit reports | Sortable, filterable by date range |
| remarks | text nullable | Display column | |
| recorded_by | bigint FK | | |

**Relationships**:
- `member()`: BelongsTo → Member
- `benefitType()`: BelongsTo → BenefitType
- `recorder()`: BelongsTo → User

**Scopes to use**: `forMember($memberId)`

### BenefitType

**Table**: `benefit_types`
**Key reports**: Benefits Summary by Type

| Field | Type | Used In Reports | Notes |
|-------|------|-----------------|-------|
| id | bigint PK | Benefit type reports | Grouping key |
| name | varchar(255) | Benefit reports | Display column |
| description | text nullable | | |
| is_active | boolean | | |

**Relationships**:
- `benefits()`: HasMany → Benefit

## Report Query Patterns

### Member List Queries

```sql
-- Base: SELECT members.* (with computed full_name)
-- Filters:
--   status: WHERE status = :status
--   name: WHERE first_name LIKE :name OR last_name LIKE :name
--   date_range: WHERE date_registered BETWEEN :from AND :to
-- Sorting: ORDER BY last_name ASC|DESC, psca_number ASC|DESC
-- Aggregation: COUNT(*) as total_members
```

### Membership Fee Queries

```sql
-- Monthly Collection:
--   SELECT payments.*, members.first_name, members.last_name, members.psca_number
--   WHERE payment_month = :month AND payment_year = :year
--   AGG: SUM(amount) as total_collected

-- Payment History by Member:
--   SELECT payments.* WHERE member_id = :member_id
--   AGG: SUM(amount) as total_paid

-- Collection Summary by Month:
--   SELECT payment_month, SUM(amount) as total
--   WHERE payment_year = :year
--   GROUP BY payment_month

-- Collection Summary by Year:
--   SELECT payment_year, SUM(amount) as total
--   GROUP BY payment_year
```

### Benefit Queries

```sql
-- Benefits Released:
--   SELECT benefits.*, members.first_name, members.last_name, benefit_types.name
--   Filters: member_id, benefit_type_id, status, date_range

-- Benefits Summary by Type:
--   SELECT benefit_types.name, COUNT(*) as count, SUM(benefits.benefit_value) as total
--   GROUP BY benefit_types.id, benefit_types.name

-- Benefits by Date Range:
--   SELECT benefits.*, members.first_name, members.last_name, benefit_types.name
--   WHERE release_date BETWEEN :date_from AND :date_to
```

## Validation Rules

- **Date range filters**: `date_from` must be before or equal to `date_to`
- **Month filter**: 1-12 (validated integer)
- **Year filter**: 1900-2099 (validated integer)
- **Pagination**: `per_page` capped at 100; defaults to 25
- **Sort columns**: Validated against per-report allowlist to prevent SQL injection
- **Member selection**: Must reference an existing member_id
- **Benefit type selection**: Must reference an existing benefit_type_id
- **Status filter**: Only 'Active', 'Inactive', 'Deceased' values

## State Transitions

Not applicable — reports are read-only. No data state changes occur through the reports module.
