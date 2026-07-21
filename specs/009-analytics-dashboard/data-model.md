# Data Model: Analytics Dashboard

## Overview

The dashboard is a read-only aggregation layer. It introduces no new database tables but adds one model enhancement and one new service class to query existing data.

## Core Entities (Existing)

### Member

**Source**: `specs/006-member-management`

| Field | Type | Purpose |
|-------|------|---------|
| `id` | integer (PK) | Unique identifier |
| `member_number` | string (unique) | Display in recent members list |
| `first_name` | string | Display name |
| `last_name` | string | Display name |
| `birthdate` | date | Birthday detection (month filter) |
| `gender` | string | Display in member info |
| `status` | string (`active`, `inactive`, `suspended`, `deceased`) | Card counts |
| `date_registered` | datetime | Recent member ordering |
| `deleted_at` | datetime (nullable) | Soft-delete filter |

**New**: Add `scopeActive()`, `scopeInactive()`, `scopeDeceased()` to Member model.

### Payment (Membership Fee)

**Source**: `specs/007-membership-fee-payments`

| Field | Type | Purpose |
|-------|------|---------|
| `id` | integer (PK) | Unique identifier |
| `member_id` | integer (FK) | Join for member name |
| `payment_month` | tinyint (1-12) | Monthly aggregation |
| `payment_year` | smallint | Yearly aggregation, monthly chart |
| `amount` | decimal(10,2) | Sum for card totals |
| `recorded_at` | datetime | Recent payment ordering |

### Benefit

**Source**: `specs/008-benefits-management`

| Field | Type | Purpose |
|-------|------|---------|
| `id` | integer (PK) | Unique identifier |
| `member_id` | integer (FK) | Join for member name |
| `benefit_type_id` | integer (FK) | Join for type name |
| `benefit_value` | decimal(10,2) | Sum for yearly total |
| `release_date` | date | Monthly aggregation |
| `created_at` | datetime | Recent benefit ordering |

## Dashboard Aggregation Queries

### Summary Statistics

```sql
-- Total Members
SELECT COUNT(*) FROM members WHERE deleted_at IS NULL;

-- Active Members
SELECT COUNT(*) FROM members WHERE status = 'active' AND deleted_at IS NULL;

-- Inactive Members
SELECT COUNT(*) FROM members WHERE status = 'inactive' AND deleted_at IS NULL;

-- Deceased Members
SELECT COUNT(*) FROM members WHERE status = 'deceased' AND deleted_at IS NULL;

-- Monthly Fee Collections
SELECT COALESCE(SUM(amount), 0) FROM payments
WHERE payment_month = CURRENT_MONTH AND payment_year = CURRENT_YEAR;

-- Yearly Fee Collections
SELECT COALESCE(SUM(amount), 0) FROM payments
WHERE payment_year = CURRENT_YEAR;

-- Yearly Benefits Released
SELECT COALESCE(SUM(benefit_value), 0) FROM benefits
WHERE YEAR(release_date) = CURRENT_YEAR;
```

### Recent Activity

```sql
-- Recent 10 Payments (with member name)
SELECT p.*, m.first_name, m.last_name FROM payments p
JOIN members m ON m.id = p.member_id
WHERE m.deleted_at IS NULL
ORDER BY p.recorded_at DESC LIMIT 10;

-- Recent 10 Benefits (with member name and benefit type)
SELECT b.*, m.first_name, m.last_name, bt.name as benefit_type_name
FROM benefits b
JOIN members m ON m.id = b.member_id
JOIN benefit_types bt ON bt.id = b.benefit_type_id
WHERE m.deleted_at IS NULL
ORDER BY b.created_at DESC LIMIT 10;

-- Recent 10 Members
SELECT * FROM members WHERE deleted_at IS NULL
ORDER BY date_registered DESC LIMIT 10;
```

### Quick Information

```sql
-- Birthdays This Month
SELECT id, first_name, last_name, birthdate FROM members
WHERE MONTH(birthdate) = CURRENT_MONTH AND deleted_at IS NULL;

-- Unpaid Members (current month)
SELECT m.id, m.first_name, m.last_name FROM members m
WHERE m.deleted_at IS NULL
AND NOT EXISTS (
    SELECT 1 FROM payments p
    WHERE p.member_id = m.id
    AND p.payment_month = CURRENT_MONTH
    AND p.payment_year = CURRENT_YEAR
);
```

### Chart Data (Last 12 Months)

```sql
-- Monthly Fee Collections
SELECT p.payment_month, p.payment_year, COALESCE(SUM(p.amount), 0) as total
FROM payments p
WHERE (p.payment_year = CURRENT_YEAR AND p.payment_month <= CURRENT_MONTH)
   OR (p.payment_year = CURRENT_YEAR - 1 AND p.payment_month > CURRENT_MONTH)
GROUP BY p.payment_year, p.payment_month
ORDER BY p.payment_year, p.payment_month;

-- Monthly Benefits Released
SELECT MONTH(b.release_date) as m, YEAR(b.release_date) as y, COALESCE(SUM(b.benefit_value), 0) as total
FROM benefits b
WHERE (YEAR(b.release_date) = CURRENT_YEAR AND MONTH(b.release_date) <= CURRENT_MONTH)
   OR (YEAR(b.release_date) = CURRENT_YEAR - 1 AND MONTH(b.release_date) > CURRENT_MONTH)
GROUP BY YEAR(b.release_date), MONTH(b.release_date)
ORDER BY YEAR(b.release_date), MONTH(b.release_date);
```

## New Service Layer

### DashboardService

```
DashboardService
├── getMemberStats()     → { total, active, inactive, deceased }
├── getPaymentStats()    → { monthly_total, yearly_total, chart_data[] }
├── getBenefitStats()    → { yearly_total, chart_data[] }
├── getRecentPayments()  → Payment[] (latest 10)
├── getRecentBenefits()  → Benefit[] (latest 10)
├── getRecentMembers()   → Member[] (latest 10)
├── getBirthdaysThisMonth() → Member[] (with birthdate)
└── getUnpaidMembers()   → Member[] (no payment current month)
```

Returns a single `getDashboardData()` method aggregating all above.
