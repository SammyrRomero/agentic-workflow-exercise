# API Contract: Benefits Management

**Base URL**: `/api` (proxied from Vite dev server to Laravel backend)

**Authentication**: All benefit management endpoints require Bearer token via `auth:sanctum` middleware.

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
    "name": ["The name has already been taken."],
    "release_date": ["The release date field is required."]
  },
  "error": "Validation failed."
}
```

---

## Benefit Types

### GET /api/benefit-types — List Benefit Types (Paginated + Searchable)

**Query Parameters**:

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `page` | integer | No | 1 | Page number |
| `per_page` | integer | No | 20 | Records per page (max 100) |
| `search` | string | No | — | Search term; matches benefit type name (partial) |

**Response 200**:

```json
{
  "success": true,
  "data": {
    "benefit_types": [
      {
        "id": 1,
        "name": "Medical Assistance",
        "description": "Financial assistance for medical expenses",
        "is_active": true,
        "benefits_count": 5,
        "created_at": "2026-07-05T10:00:00.000000Z",
        "updated_at": "2026-07-05T10:00:00.000000Z"
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 1,
      "per_page": 20,
      "total": 3,
      "from": 1,
      "to": 3,
      "links": [
        { "url": null, "label": "&laquo; Previous", "active": false },
        { "url": "/api/benefit-types?page=1", "label": "1", "active": true },
        { "url": null, "label": "Next &raquo;", "active": false }
      ]
    }
  },
  "error": null
}
```

---

### POST /api/benefit-types — Create Benefit Type

**Request Body**:

```json
{
  "name": "Medical Assistance",
  "description": "Financial assistance for medical expenses"
}
```

**Response 201**:

```json
{
  "success": true,
  "data": {
    "benefit_type": {
      "id": 1,
      "name": "Medical Assistance",
      "description": "Financial assistance for medical expenses",
      "is_active": true,
      "created_at": "2026-07-05T10:00:00.000000Z",
      "updated_at": "2026-07-05T10:00:00.000000Z"
    }
  },
  "error": null
}
```

**Response 422** (validation errors):

```json
{
  "success": false,
  "data": {
    "name": ["The name has already been taken."]
  },
  "error": "Validation failed."
}
```

---

### GET /api/benefit-types/{benefit_type} — View Benefit Type

**Response 200**:

```json
{
  "success": true,
  "data": {
    "benefit_type": {
      "id": 1,
      "name": "Medical Assistance",
      "description": "Financial assistance for medical expenses",
      "is_active": true,
      "benefits_count": 5,
      "created_at": "2026-07-05T10:00:00.000000Z",
      "updated_at": "2026-07-05T10:00:00.000000Z"
    }
  },
  "error": null
}
```

**Response 404**:

```json
{
  "success": false,
  "data": null,
  "error": "Benefit type not found."
}
```

---

### PUT /api/benefit-types/{benefit_type} — Update Benefit Type

**Request Body**: Same structure as POST, all fields optional (partial update supported).

```json
{
  "name": "Medical Aid (Updated)",
  "description": null,
  "is_active": false
}
```

**Response 200**:

```json
{
  "success": true,
  "data": {
    "benefit_type": { ... }
  },
  "error": null
}
```

**Response 422**: Same validation error format as POST.

---

### DELETE /api/benefit-types/{benefit_type} — Delete or Deactivate Benefit Type

**Behavior**:
- If the benefit type has no associated benefit records: permanently deleted.
- If the benefit type has associated benefit records: sets `is_active = false` (deactivation) and returns 200 with a notice.

**Response 200** (deleted):

```json
{
  "success": true,
  "data": {
    "message": "Benefit type deleted successfully."
  },
  "error": null
}
```

**Response 200** (deactivated):

```json
{
  "success": true,
  "data": {
    "message": "Benefit type has been deactivated because it is referenced by existing benefit records.",
    "benefit_type": { "id": 1, "is_active": false }
  },
  "error": null
}
```

---

## Benefit Records

### GET /api/members/{member}/benefits — List Benefits for a Member

**Response 200**:

```json
{
  "success": true,
  "data": {
    "benefits": [
      {
        "id": 1,
        "member_id": 1,
        "benefit_type": {
          "id": 1,
          "name": "Medical Assistance"
        },
        "benefit_value": "5000.00",
        "release_date": "2026-06-15",
        "remarks": "Quarterly medical subsidy",
        "recorded_by": {
          "id": 1,
          "name": "Admin User"
        },
        "created_at": "2026-07-05T10:00:00.000000Z",
        "updated_at": "2026-07-05T10:00:00.000000Z"
      }
    ],
    "total_benefits": 3,
    "total_value": "7500.00"
  },
  "error": null
}
```

**Notes**:
- Benefits are ordered by `release_date DESC`, then `created_at DESC`.
- `total_value` is the sum of all `benefit_value` that are not null.
- If no benefits exist, `benefits` is an empty array, `total_benefits` is 0, and `total_value` is null.

---

### POST /api/members/{member}/benefits — Record Benefit for a Member

**Request Body**:

```json
{
  "benefit_type_id": 1,
  "benefit_value": 5000.00,
  "release_date": "2026-06-15",
  "remarks": "Quarterly medical subsidy"
}
```

**Response 201**:

```json
{
  "success": true,
  "data": {
    "benefit": {
      "id": 1,
      "member_id": 1,
      "benefit_type": {
        "id": 1,
        "name": "Medical Assistance"
      },
      "benefit_value": "5000.00",
      "release_date": "2026-06-15",
      "remarks": "Quarterly medical subsidy",
      "recorded_by": {
        "id": 1,
        "name": "Admin User"
      },
      "created_at": "2026-07-05T10:00:00.000000Z",
      "updated_at": "2026-07-05T10:00:00.000000Z"
    }
  },
  "error": null
}
```

**Response 422** (validation errors):

```json
{
  "success": false,
  "data": {
    "benefit_type_id": ["The selected benefit type is invalid."],
    "release_date": ["The release date field is required."],
    "benefit_value": ["The benefit value must be at least 0."]
  },
  "error": "Validation failed."
}
```

---

### GET /api/members/{member}/benefits/{benefit} — View a Single Benefit Record

**Response 200**: Same structure as a single benefit item in the list response.

**Response 404**:

```json
{
  "success": false,
  "data": null,
  "error": "Benefit record not found."
}
```

---

### PUT /api/members/{member}/benefits/{benefit} — Update a Benefit Record

**Request Body**: Same structure as POST, all fields optional.

**Response 200**:

```json
{
  "success": true,
  "data": {
    "benefit": { ... }
  },
  "error": null
}
```

---

### DELETE /api/members/{member}/benefits/{benefit} — Delete a Benefit Record

**Response 200**:

```json
{
  "success": true,
  "data": {
    "message": "Benefit record deleted successfully."
  },
  "error": null
}
```

---

## Route Summary

### Benefit Types

| Method | URI | Controller Action | Auth |
|--------|-----|-------------------|------|
| GET | `/api/benefit-types` | `BenefitTypeController@index` | `auth:sanctum` |
| POST | `/api/benefit-types` | `BenefitTypeController@store` | `auth:sanctum` |
| GET | `/api/benefit-types/{benefit_type}` | `BenefitTypeController@show` | `auth:sanctum` |
| PUT | `/api/benefit-types/{benefit_type}` | `BenefitTypeController@update` | `auth:sanctum` |
| DELETE | `/api/benefit-types/{benefit_type}` | `BenefitTypeController@destroy` | `auth:sanctum` |

### Benefit Records

| Method | URI | Controller Action | Auth |
|--------|-----|-------------------|------|
| GET | `/api/members/{member}/benefits` | `BenefitController@index` | `auth:sanctum` |
| POST | `/api/members/{member}/benefits` | `BenefitController@store` | `auth:sanctum` |
| GET | `/api/members/{member}/benefits/{benefit}` | `BenefitController@show` | `auth:sanctum` |
| PUT | `/api/members/{member}/benefits/{benefit}` | `BenefitController@update` | `auth:sanctum` |
| DELETE | `/api/members/{member}/benefits/{benefit}` | `BenefitController@destroy` | `auth:sanctum` |
