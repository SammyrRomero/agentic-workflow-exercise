# API Contract: Reports Module

**Base URL**: `/api/reports`
**Auth**: All endpoints require `Authorization: Bearer {token}` (Sanctum)
**Response Envelope**: `{ success: bool, data: ..., error: string|null }`

---

## Member Reports

### Complete Member List

```
GET /api/reports/members
```

**Query Parameters**:

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| status | string | No | null | Filter by status: `active`, `inactive`, `deceased` |
| name | string | No | null | Search by member name (partial match) |
| date_from | date | No | null | Registration date start (Y-m-d) |
| date_to | date | No | null | Registration date end (Y-m-d) |
| sort_by | string | No | last_name | `name`, `psca_number`, `date_registered` |
| sort_order | string | No | asc | `asc` or `desc` |
| per_page | int | No | 25 | Records per page (max 100) |
| page | int | No | 1 | Page number |

**Response** (paginated):

```json
{
  "success": true,
  "data": {
    "report_title": "Complete Member List",
    "generated_at": "2026-07-06 14:30:00",
    "total_members": 150,
    "members": [
      {
        "id": 1,
        "full_name": "Juan Dela Cruz",
        "psca_number": "PSCA-2024-001",
        "status": "Active",
        "birthdate": "1960-03-15",
        "contact_number": "09171234567",
        "address": "123 Main St, City",
        "gender": "Male",
        "age": 66
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 6,
      "per_page": 25,
      "total": 150,
      "from": 1,
      "to": 25
    }
  },
  "error": null
}
```

### Active Members

```
GET /api/reports/members/active
```

Same parameters as Complete Member List, minus `status` filter. Automatically filters to Active status.

**Header Total**: `total_active_members`

### Inactive Members

```
GET /api/reports/members/inactive
```

Same as above, filters to Inactive status. Header: `total_inactive_members`.

### Deceased Members

```
GET /api/reports/members/deceased
```

Same as above, filters to Deceased status. Header: `total_deceased_members`.

### Members with Birthdays by Month

```
GET /api/reports/members/birthdays
```

**Query Parameters**:

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| month | int | Yes | — | Month number (1-12) |
| year | int | No | current | Year (for context) |
| sort_by | string | No | name | `name`, `psca_number`, `birthdate` |
| sort_order | string | No | asc | `asc` or `desc` |
| per_page | int | No | 25 | Max 100 |
| page | int | No | 1 | |

**Header**: `selected_month`, `selected_year`

---

## Membership Fee Reports

### Monthly Collection

```
GET /api/reports/payments/monthly
```

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| month | int | Yes | — | Month (1-12) |
| year | int | Yes | — | Year (YYYY) |
| member_id | int | No | null | Filter by specific member |
| sort_by | string | No | payment_date | `payment_date`, `member_name`, `psca_number`, `amount` |
| sort_order | string | No | asc | |
| per_page | int | No | 25 | |
| page | int | No | 1 | |

**Header**: `selected_month`, `selected_year`, `total_collected`

### Payment History by Member

```
GET /api/reports/payments/history/{member}
```

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| sort_by | string | No | payment_date | `payment_date`, `payment_month`, `payment_year`, `amount` |
| sort_order | string | No | desc | |
| per_page | int | No | 25 | |
| page | int | No | 1 | |

**Header**: `member_name`, `psca_number`, `total_paid`

### Unpaid Membership Fees

```
GET /api/reports/payments/unpaid
```

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| month | int | Yes | — | Month (1-12) |
| year | int | Yes | — | Year (YYYY) |
| sort_by | string | No | name | `name`, `psca_number` |
| sort_order | string | No | asc | |
| per_page | int | No | 25 | |
| page | int | No | 1 | |

**Header**: `selected_month`, `selected_year`, `total_unpaid`

### Collection Summary by Month

```
GET /api/reports/payments/summary-month
```

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| year | int | Yes | — | Year (YYYY) |

**Response** (not paginated — single year = 12 rows max):

```json
{
  "success": true,
  "data": {
    "report_title": "Collection Summary by Month",
    "generated_at": "2026-07-06 14:30:00",
    "selected_year": 2026,
    "grand_total": 125000.00,
    "months": [
      { "month": 1, "month_name": "January", "total": 10500.00 },
      { "month": 2, "month_name": "February", "total": 9800.00 },
      ...
    ]
  },
  "error": null
}
```

### Collection Summary by Year

```
GET /api/reports/payments/summary-year
```

No pagination. Returns all years with data.

**Response**:

```json
{
  "success": true,
  "data": {
    "report_title": "Collection Summary by Year",
    "generated_at": "2026-07-06 14:30:00",
    "grand_total": 450000.00,
    "years": [
      { "year": 2024, "total": 150000.00 },
      { "year": 2025, "total": 175000.00 },
      { "year": 2026, "total": 125000.00 }
    ]
  },
  "error": null
}
```

---

## Benefits Reports

### Benefits Released

```
GET /api/reports/benefits
```

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| member_id | int | No | null | Filter by member |
| benefit_type_id | int | No | null | Filter by benefit type |
| status | string | No | null | Filter by status |
| date_from | date | No | null | Release date start |
| date_to | date | No | null | Release date end |
| sort_by | string | No | release_date | `release_date`, `member_name`, `psca_number`, `benefit_type`, `amount` |
| sort_order | string | No | desc | |
| per_page | int | No | 25 | |
| page | int | No | 1 | |

**Header**: `total_benefits_released`

### Benefits History by Member

```
GET /api/reports/benefits/history/{member}
```

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| sort_by | string | No | release_date | `release_date`, `benefit_type`, `amount` |
| sort_order | string | No | desc | |
| per_page | int | No | 25 | |
| page | int | No | 1 | |

**Header**: `member_name`, `psca_number`, `total_benefits_received`

### Benefits Summary by Type

```
GET /api/reports/benefits/summary-type
```

No pagination. Returns all benefit types with aggregate data.

**Response**:

```json
{
  "success": true,
  "data": {
    "report_title": "Benefits Summary by Benefit Type",
    "generated_at": "2026-07-06 14:30:00",
    "grand_total_amount": 500000.00,
    "grand_total_count": 250,
    "types": [
      { "benefit_type_id": 1, "benefit_type": "Medical Assistance", "count": 100, "total": 200000.00 },
      { "benefit_type_id": 2, "benefit_type": "Burial Assistance", "count": 50, "total": 150000.00 }
    ]
  },
  "error": null
}
```

### Benefits Released by Date Range

```
GET /api/reports/benefits/date-range
```

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| date_from | date | Yes | — | Start date (Y-m-d) |
| date_to | date | Yes | — | End date (Y-m-d) |
| sort_by | string | No | release_date | `release_date`, `member_name`, `psca_number`, `benefit_type`, `amount` |
| sort_order | string | No | desc | |
| per_page | int | No | 25 | |
| page | int | No | 1 | |

**Header**: `date_from`, `date_to`, `total_benefits_released`

---

## Export Endpoints

Every report above has two parallel export endpoints returning file downloads:

```
GET /api/reports/{report-path}/export/pdf
GET /api/reports/{report-path}/export/excel
```

All query parameters from the JSON endpoint apply to exports. Exports include ALL filtered records (not paginated).

**PDF Response**:
- Content-Type: `application/pdf`
- Content-Disposition: `attachment; filename="{report-name}-{date}.pdf"`

**Excel Response**:
- Content-Type: `application/vnd.openxmlformats-officedocument.spreadsheetml.sheet`
- Content-Disposition: `attachment; filename="{report-name}-{date}.xlsx"`

---

## Error Responses

### Empty Result

```json
{
  "success": true,
  "data": {
    "report_title": "Complete Member List",
    "generated_at": "2026-07-06 14:30:00",
    "total_members": 0,
    "members": [],
    "pagination": {
      "current_page": 1,
      "last_page": 1,
      "per_page": 25,
      "total": 0,
      "from": null,
      "to": null
    }
  },
  "error": null
}
```

### Validation Error

```json
{
  "success": false,
  "data": null,
  "error": "Validation failed",
  "errors": {
    "month": ["The month must be between 1 and 12."],
    "year": ["The year must be between 1900 and 2099."]
  }
}
```

### Authentication Error

```json
{
  "success": false,
  "data": null,
  "error": "Unauthenticated."
}
```
