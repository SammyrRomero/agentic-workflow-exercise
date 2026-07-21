# API Contract: Member Management

**Base URL**: `/api` (proxied from Vite dev server to Laravel backend)

**Authentication**: All member endpoints require Bearer token via `auth:sanctum` middleware.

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
    "psca_number": ["The psca number has already been taken."],
    "first_name": ["The first name field is required."]
  },
  "error": "Validation failed."
}
```

---

## Endpoints

### GET /api/members — List Members (Paginated + Searchable)

**Query Parameters**:

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `page` | integer | No | 1 | Page number |
| `per_page` | integer | No | 15 | Records per page (max 100) |
| `search` | string | No | — | Search term; matches psca_number, osca_number, first_name, or last_name (partial) |
| `sort_by` | string | No | `date_registered` | Sort column: `name`, `psca_number`, `date_registered` |
| `sort_order` | string | No | `desc` | Sort direction: `asc` or `desc` |

**Response 200**:

```json
{
  "success": true,
  "data": {
    "members": [
      {
        "id": 1,
        "psca_number": "PSCA-2024-0001",
        "osca_number": "OSCA-001",
        "osca_date_issued": "2024-01-15",
        "first_name": "Juan",
        "middle_name": "Dela",
        "last_name": "Cruz",
        "birthdate": "1950-03-15",
        "age": 76,
        "gender": "Male",
        "civil_status": "Married",
        "address": "123 Rizal St, Manila",
        "contact_number": "09171234567",
        "date_registered": "2024-01-15T08:30:00.000000Z",
        "status": "active"
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 6,
      "per_page": 15,
      "total": 85,
      "from": 1,
      "to": 15,
      "links": [
        { "url": null, "label": "&laquo; Previous", "active": false },
        { "url": "/api/members?page=1", "label": "1", "active": true },
        { "url": "/api/members?page=2", "label": "2", "active": false },
        { "url": "/api/members?page=2", "label": "Next &raquo;", "active": false }
      ]
    }
  },
  "error": null
}
```

**Response with search**:

```json
{
  "success": true,
  "data": {
    "members": [ ... ],
    "pagination": { ... }
  },
  "error": null
}
```

---

### POST /api/members — Create Member

**Request Body**:

```json
{
  "psca_number": "PSCA-2024-0001",
  "osca_number": "OSCA-001",
  "osca_date_issued": "2024-01-15",
  "first_name": "Juan",
  "middle_name": "Dela",
  "last_name": "Cruz",
  "birthdate": "1950-03-15",
  "gender": "Male",
  "civil_status": "Married",
  "address": "123 Rizal St, Manila",
  "contact_number": "09171234567",
  "date_registered": "2024-01-15T08:30:00",
  "status": "active"
}
```

**Response 201**:

```json
{
  "success": true,
  "data": {
    "member": {
      "id": 1,
      "psca_number": "PSCA-2024-0001",
      "osca_number": "OSCA-001",
      "osca_date_issued": "2024-01-15",
      "first_name": "Juan",
      "middle_name": "Dela",
      "last_name": "Cruz",
      "birthdate": "1950-03-15",
      "age": 76,
      "gender": "Male",
      "civil_status": "Married",
      "address": "123 Rizal St, Manila",
      "contact_number": "09171234567",
      "date_registered": "2024-01-15T08:30:00.000000Z",
      "status": "active"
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
    "psca_number": ["The psca number has already been taken."],
    "osca_number": ["The osca number has already been taken."],
    "first_name": ["The first name field is required."],
    "birthdate": ["The birthdate field is required."]
  },
  "error": "Validation failed."
}
```

---

### GET /api/members/{member} — View Member Profile

**Response 200**:

```json
{
  "success": true,
  "data": {
    "member": {
      "id": 1,
      "psca_number": "PSCA-2024-0001",
      "osca_number": "OSCA-001",
      "osca_date_issued": "2024-01-15",
      "first_name": "Juan",
      "middle_name": "Dela",
      "last_name": "Cruz",
      "birthdate": "1950-03-15",
      "age": 76,
      "gender": "Male",
      "civil_status": "Married",
      "address": "123 Rizal St, Manila",
      "contact_number": "09171234567",
      "date_registered": "2024-01-15T08:30:00.000000Z",
      "status": "active"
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
  "error": "Member not found."
}
```

---

### PUT /api/members/{member} — Update Member

**Request Body**: Same structure as POST, all fields optional (partial update supported).

**Response 200**:

```json
{
  "success": true,
  "data": {
    "member": { ... }
  },
  "error": null
}
```

**Response 422**: Same validation error format as POST.

---

### DELETE /api/members/{member} — Soft Delete Member

**Response 200**:

```json
{
  "success": true,
  "data": {
    "message": "Member deleted successfully."
  },
  "error": null
}
```

**Response 404**:

```json
{
  "success": false,
  "data": null,
  "error": "Member not found."
}
```

---

### PATCH /api/members/{member}/restore — Restore Soft-Deleted Member

**Response 200**:

```json
{
  "success": true,
  "data": {
    "member": { ... }
  },
  "error": null
}
```

---

## Route Summary

| Method | URI | Controller Action | Auth |
|--------|-----|-------------------|------|
| GET | `/api/members` | `MemberController@index` | `auth:sanctum` |
| POST | `/api/members` | `MemberController@store` | `auth:sanctum` |
| GET | `/api/members/{member}` | `MemberController@show` | `auth:sanctum` |
| PUT | `/api/members/{member}` | `MemberController@update` | `auth:sanctum` |
| DELETE | `/api/members/{member}` | `MemberController@destroy` | `auth:sanctum` |
| PATCH | `/api/members/{member}/restore` | `MemberController@restore` | `auth:sanctum` |
