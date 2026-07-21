# API Contracts: Project Foundation

**Date**: 2026-07-05

**Base URL**: `http://localhost:8000/api`

**Authentication**: Bearer token (Sanctum). Include `Authorization: Bearer {token}` header for protected endpoints.

**Response Envelope**: All responses follow the format:
```json
{
  "success": true|false,
  "data": { ... },
  "error": "message or null"
}
```

---

## POST /api/login

Authenticate a user and return an API token.

**Request**:
```json
{
  "username": "admin",
  "password": "admin123"
}
```

**Success Response** (200):
```json
{
  "success": true,
  "data": {
    "token": "1|abc123...sanctum-token...",
    "user": {
      "id": 1,
      "username": "admin",
      "name": "Administrator",
      "email": "admin@seniors-association.org",
      "role": "admin"
    }
  },
  "error": null
}
```

**Error Response** (401):
```json
{
  "success": false,
  "data": null,
  "error": "The provided credentials are incorrect."
}
```

**Error Response** (422 — validation):
```json
{
  "success": false,
  "data": null,
  "error": {
    "username": ["The username field is required."],
    "password": ["The password field is required."]
  }
}
```

---

## POST /api/logout

Revoke the current API token. Requires authentication.

**Headers**: `Authorization: Bearer {token}`

**Success Response** (200):
```json
{
  "success": true,
  "data": {
    "message": "Logged out successfully."
  },
  "error": null
}
```

**Error Response** (401 — unauthenticated):
```json
{
  "success": false,
  "data": null,
  "error": "Unauthenticated."
}
```

---

## GET /api/user

Get the authenticated user's profile. Requires authentication.

**Headers**: `Authorization: Bearer {token}`

**Success Response** (200):
```json
{
  "success": true,
  "data": {
    "id": 1,
    "username": "admin",
    "name": "Administrator",
    "email": "admin@seniors-association.org",
    "role": "admin"
  },
  "error": null
}
```

**Error Response** (401):
```json
{
  "success": false,
  "data": null,
  "error": "Unauthenticated."
}
```

---

## POST /api/register

Register a new user and return an API token.

**Request**:
```json
{
  "username": "newuser",
  "name": "New User",
  "email": "newuser@example.org",
  "password": "securepass123",
  "password_confirmation": "securepass123"
}
```

**Success Response** (201):
```json
{
  "success": true,
  "data": {
    "token": "2|xyz789...sanctum-token...",
    "user": {
      "id": 2,
      "username": "newuser",
      "name": "New User",
      "email": "newuser@example.org",
      "role": "admin"
    }
  },
  "error": null
}
```

**Error Response** (422 — validation):
```json
{
  "success": false,
  "data": null,
  "error": {
    "username": ["The username has already been taken."],
    "password": ["The password confirmation does not match."]
  }
}
```

---

## GET /api/health

Health-check endpoint (public, no auth required).

**Success Response** (200):
```json
{
  "success": true,
  "data": {
    "status": "healthy",
    "timestamp": "2026-07-05T12:00:00Z"
  },
  "error": null
}
```
