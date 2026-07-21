# API Contract: Membership Fee Payments

**Base URL**: `/api` (proxied from Vite dev server to Laravel backend)

**Authentication**: All payment endpoints require Bearer token via `auth:sanctum` middleware.

**Response Envelope** (consistent with existing API):

```json
{
  "success": true,
  "data": { ... },
  "error": null
}
```

Error responses:

```json
{
  "success": false,
  "data": null,
  "error": "Error message string"
}
```

Validation error responses (422):

```json
{
  "success": false,
  "data": {
    "payment_month": ["The payment month field is required."]
  },
  "error": "Validation failed."
}
```

Duplicate payment response (409):

```json
{
  "success": false,
  "data": null,
  "error": "A payment for this member for January 2026 already exists."
}
```

---

### GET /api/members/{member}/payments — List Payments for Member

**Path Parameters**:

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `member` | integer | Yes | Member ID |

**Query Parameters**:

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `page` | integer | No | 1 | Page number |
| `per_page` | integer | No | 20 | Records per page (max 100) |
| `year` | integer | No | — | Filter by payment year |
| `month` | integer | No | — | Filter by payment month (1-12) |

**Response 200**:

```json
{
  "success": true,
  "data": {
    "payments": [
      {
        "id": 1,
        "member_id": 1,
        "payment_month": 1,
        "payment_year": 2026,
        "receipt_number": "REC-001",
        "amount": "100.00",
        "recorded_by": 1,
        "recorded_at": "2026-01-15T08:30:00.000000Z",
        "recorder": {
          "id": 1,
          "name": "Admin User"
        }
      }
    ],
    "running_total": "100.00",
    "pagination": {
      "current_page": 1,
      "last_page": 1,
      "per_page": 20,
      "total": 1,
      "from": 1,
      "to": 1
    }
  },
  "error": null
}
```

---

### POST /api/members/{member}/payments — Record Payment

**Path Parameters**:

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `member` | integer | Yes | Member ID |

**Request Body**:

```json
{
  "payment_month": 1,
  "payment_year": 2026,
  "receipt_number": "REC-001",
  "amount": 100.00
}
```

**Response 201**:

```json
{
  "success": true,
  "data": {
    "payment": {
      "id": 1,
      "member_id": 1,
      "payment_month": 1,
      "payment_year": 2026,
      "receipt_number": "REC-001",
      "amount": "100.00",
      "recorded_by": 1,
      "recorded_at": "2026-01-15T08:30:00.000000Z"
    }
  },
  "error": null
}
```

**Response 409** (duplicate):

```json
{
  "success": false,
  "data": null,
  "error": "A payment for this member for January 2026 already exists."
}
```

**Response 422** (validation errors):

```json
{
  "success": false,
  "data": {
    "payment_month": ["The payment month must be between 1 and 12."],
    "amount": ["The amount must be at least 0.01."]
  },
  "error": "Validation failed."
}
```

---

### GET /api/members/{member}/payments/outstanding — View Outstanding Months

**Path Parameters**:

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `member` | integer | Yes | Member ID |

**Response 200**:

```json
{
  "success": true,
  "data": {
    "outstanding_months": [
      {
        "month": 2,
        "year": 2026,
        "month_name": "February",
        "amount_due": 100.00
      },
      {
        "month": 3,
        "year": 2026,
        "month_name": "March",
        "amount_due": 100.00
      }
    ],
    "fully_paid": false,
    "total_due": 200.00
  },
  "error": null
}
```

When fully paid:

```json
{
  "success": true,
  "data": {
    "outstanding_months": [],
    "fully_paid": true,
    "total_due": 0.00
  },
  "error": null
}
```

---

### GET /api/payments — Search/Filter All Payments

**Query Parameters**:

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `page` | integer | No | 1 | Page number |
| `per_page` | integer | No | 20 | Records per page (max 100) |
| `year` | integer | No | — | Filter by payment year |
| `month` | integer | No | — | Filter by payment month (1-12) |
| `member_name` | string | No | — | Search by member name (partial match) |
| `member_number` | string | No | — | Search by member number (partial match) |
| `date_from` | date | No | — | Filter by recorded_at start date |
| `date_to` | date | No | — | Filter by recorded_at end date |

**Response 200**:

```json
{
  "success": true,
  "data": {
    "payments": [
      {
        "id": 1,
        "member_id": 1,
        "member": {
          "id": 1,
          "member_number": "MEM-2024-0001",
          "first_name": "Juan",
          "last_name": "Cruz"
        },
        "payment_month": 1,
        "payment_year": 2026,
        "receipt_number": "REC-001",
        "amount": "100.00",
        "recorded_by": 1,
        "recorded_at": "2026-01-15T08:30:00.000000Z"
      }
    ],
    "pagination": { ... }
  },
  "error": null
}
```

---

## Route Summary

| Method | URI | Controller Action | Auth |
|--------|-----|-------------------|------|
| GET | `/api/members/{member}/payments` | `PaymentController@index` | `auth:sanctum` |
| POST | `/api/members/{member}/payments` | `PaymentController@store` | `auth:sanctum` |
| GET | `/api/members/{member}/payments/outstanding` | `PaymentController@outstanding` | `auth:sanctum` |
| GET | `/api/payments` | `PaymentController@search` | `auth:sanctum` |
