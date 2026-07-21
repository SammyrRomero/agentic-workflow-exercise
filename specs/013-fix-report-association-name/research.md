# Research: Fix Report Association Name

**Date**: 2026-07-12

## Context Investigation

### Problem
The Reports module displays a hardcoded "Philippine Senior Citizens Association" instead of using the configurable `association_name` from General Settings. Two locations were identified:
1. Backend: `apps/backend/resources/views/reports/layouts/report.blade.php` (lines 24, 32)
2. Frontend: `apps/frontend/src/components/reports/ReportHeader.jsx` (line 4)

### How Other Parts of the App Handle This
The login page (`LoginPage.jsx`), dashboard (`DashboardPage.jsx`), and top navigation (`TopNav.jsx`) all fetch the association name dynamically and display it correctly. These use the existing `/api/association-info` public endpoint or the `/api/settings` admin endpoint.

### Setting Model & Storage
The `Setting` model stores key-value pairs in the `settings` table (migration `2026_07_08_100000_create_settings_table.php`):
- `key` (string, unique, 100 chars)
- `value` (text, nullable)
- `group` (string, 50 chars, default 'general')
- `description` (text, nullable)

The `association_name` key is seeded with default "Senior Citizens Association" in `SettingsSeeder`.

### Existing Setting Access Pattern
- `Setting::key('association_name')->value('value')` returns the raw value
- `SettingService::getAll()` returns settings grouped by `general`, `payment`, `system` groups
- Public endpoint `GET /api/association-info` returns `{ association_name: '...' }`

### Report Data Flow
1. Frontend `ReportsPage.jsx` calls `reportService.fetchReport()` → API
2. Backend `ReportController` delegates to `ReportService`
3. `ReportService` queries database and returns structured array
4. Controller wraps in JSON envelope and returns
5. Frontend receives data, sets state, renders `ReportHeader` + `ReportTable`
6. For PDF: Controller calls `Pdf::loadView()` with data, returns download
7. PDF layout (`report.blade.php`) extends `layouts/report.blade.php`

### Key Decisions

- **Decision**: Include `association_name` directly in every report API response rather than making a separate settings API call from the frontend.
  - **Rationale**: Simpler frontend implementation, guaranteed synchronization between report data and association name, no extra network request per report load.
  - **Alternatives considered**: Frontend fetches `/api/settings` separately — adds network latency and complexity.

- **Decision**: Pass `$associationName` as a variable from each PDF export method in `ReportController` to the Blade view.
  - **Rationale**: Follows the existing pattern where `$title`, `$generatedAt`, `$members` etc. are already passed to views. No architectural change needed.
  - **Alternatives considered**: View composer to auto-inject — over-engineered for a single variable.

- **Decision**: Resolve association name via `Setting::key('association_name')->value('value')` with a fallback of "Senior Citizens Association".
  - **Rationale**: Simple, direct, matches the pattern used in `routes/api.php` for the public endpoint. No need to inject `SettingService` into `ReportService` for a single key lookup.
  - **Alternatives considered**: Inject `SettingService` into `ReportService` — unnecessary indirection for a single setting.

- **Decision**: Add `associationName` prop to `ReportHeader` component, fetched in `ReportsPage` from the report API response.
  - **Rationale**: Minimal API surface change, no breaking changes to existing component contract.
  - **Alternatives considered**: `ReportHeader` fetches settings internally — unnecessary coupling and duplicate API calls.
