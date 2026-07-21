# API Contract: Dashboard Endpoint

## `GET /api/dashboard`

Authentication required: Yes (Sanctum token)

### Response (200 OK)

```json
{
  "success": true,
  "data": {
    "stats": {
      "total_members": 150,
      "active_members": 120,
      "inactive_members": 25,
      "deceased_members": 5,
      "monthly_collections": "12500.00",
      "yearly_collections": "145000.00",
      "yearly_benefits": "85000.00"
    },
    "recent_payments": [
      {
        "id": 1,
        "member_id": 10,
        "member_name": "Juan Dela Cruz",
        "amount": "500.00",
        "payment_month": 7,
        "payment_year": 2026,
        "recorded_at": "2026-07-05T14:30:00Z"
      }
    ],
    "recent_benefits": [
      {
        "id": 1,
        "member_id": 10,
        "member_name": "Juan Dela Cruz",
        "benefit_type_name": "Medical Assistance",
        "benefit_value": "2000.00",
        "release_date": "2026-07-01",
        "created_at": "2026-07-05T10:00:00Z"
      }
    ],
    "recent_members": [
      {
        "id": 11,
        "member_number": "M-2026-011",
        "first_name": "Maria",
        "last_name": "Santos",
        "status": "active",
        "date_registered": "2026-07-05T08:00:00Z"
      }
    ],
    "birthdays": [
      {
        "id": 5,
        "first_name": "Pedro",
        "last_name": "Garcia",
        "birthdate": "1950-07-15"
      }
    ],
    "unpaid_members": [
      {
        "id": 3,
        "first_name": "Ana",
        "last_name": "Lopez"
      }
    ],
    "fee_chart": [
      {
        "month": 1,
        "year": 2026,
        "total": "10500.00"
      },
      {
        "month": 2,
        "year": 2026,
        "total": "11200.00"
      }
    ],
    "benefit_chart": [
      {
        "month": 1,
        "year": 2026,
        "total": "5000.00"
      },
      {
        "month": 2,
        "year": 2026,
        "total": "7200.00"
      }
    ]
  }
}
```

### Response - Empty Database (200 OK)

```json
{
  "success": true,
  "data": {
    "stats": {
      "total_members": 0,
      "active_members": 0,
      "inactive_members": 0,
      "deceased_members": 0,
      "monthly_collections": "0.00",
      "yearly_collections": "0.00",
      "yearly_benefits": "0.00"
    },
    "recent_payments": [],
    "recent_benefits": [],
    "recent_members": [],
    "birthdays": [],
    "unpaid_members": [],
    "fee_chart": [],
    "benefit_chart": []
  }
}
```

### Response - Unauthenticated (401)

```json
{
  "success": false,
  "error": "Unauthenticated."
}
```
