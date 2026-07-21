# Data Model: Fix Report Association Name

**Date**: 2026-07-12

## Overview

No new entities are introduced. This fix uses the existing `Setting` entity (from feature 011-backup-and-settings) to retrieve the configurable association name.

## Existing Entities

### Setting

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint, PK, auto-increment | Unique identifier |
| `key` | string(100), unique | Setting key (e.g., `association_name`) |
| `value` | text, nullable | Setting value (e.g., "Senior Citizens Association") |
| `group` | string(50), default 'general' | Logical grouping category |
| `description` | text, nullable | Human-readable description |
| `created_at` | timestamp | Record creation time |
| `updated_at` | timestamp | Last update time |

### Key Setting: `association_name`

- **Key**: `association_name`
- **Group**: `general`
- **Default value**: `Senior Citizens Association` (seeded by `SettingsSeeder`)
- **Source**: General Settings UI (`GeneralSettings.jsx`), `SettingController::update()`
- **Query**: `Setting::key('association_name')->value('value')`

## Data Flow for Reports

```
Setting table (key=association_name)
        │
        ▼
ReportService::method()  ←  Setting::key('association_name')->value('value')
        │
        ├──► JSON response to frontend  (association_name field in data)
        │       └──► ReportsPage.jsx → ReportHeader.jsx (associationName prop)
        │
        └──► Blade view (via ReportController PDF methods)
                └──► report.blade.php ($associationName variable)
```

## Validation Rules

No validation changes. The `association_name` value is already validated by `UpdateSettingsRequest`:
- Required
- String, max 255 characters

On the report display side, if the value is null/empty, the fallback "Senior Citizens Association" is used.
