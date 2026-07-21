# API Contract: Report Association Name

**Date**: 2026-07-12

## Change Summary

All report API endpoints will now include an `association_name` field in their response `data` object. This field was previously absent.

No new endpoints, no changed request parameters, no changed response status codes.

## Endpoints Affected

All existing report endpoints under `GET /api/reports/*` (14 data endpoints and 22 export endpoints).

## Response Contract Change

### Before (current)

```json
{
  "success": true,
  "data": {
    "report_title": "Complete Member List",
    "generated_at": "2026-07-12 10:00:00",
    "total_members": 150,
    "members": [...],
    "pagination": {...}
  },
  "error": null
}
```

### After

```json
{
  "success": true,
  "data": {
    "association_name": "Senior Citizens Association",
    "report_title": "Complete Member List",
    "generated_at": "2026-07-12 10:00:00",
    "total_members": 150,
    "members": [...],
    "pagination": {...}
  },
  "error": null
}
```

## Field Specification

| Field | Type | Always Present | Description |
|-------|------|----------------|-------------|
| `association_name` | string | Yes | The configurable association name from General Settings, or "Senior Citizens Association" as default fallback |

## Frontend Consumption

The `ReportsPage.jsx` component will extract `association_name` from `res.data.data` alongside existing fields and pass it as the `associationName` prop to `ReportHeader`.

## PDF Export Change

All PDF export endpoints (e.g., `GET /api/reports/members/export/pdf`) will now pass `$associationName` to the Blade layout `views/reports/layouts/report.blade.php`. The layout uses `{{ $associationName }}` instead of the hardcoded string.

## Backward Compatibility

The new `association_name` field is additive — no existing fields are removed or renamed. All current API consumers will continue to work unchanged.
