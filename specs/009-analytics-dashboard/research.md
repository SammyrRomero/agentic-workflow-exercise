# Research: Analytics Dashboard

## Overview

Research findings for implementing an analytics dashboard that aggregates data from existing modules: Member Management (006), Membership Fee Payments (007), and Benefits Management (008).

## Decisions

### Dashboard API Design

- **Decision**: Single `GET /api/dashboard` endpoint returning all dashboard data in one response
- **Rationale**: Dashboard loads all data at once on page load; a single endpoint minimizes network roundtrips and allows the frontend to render in one pass. The spec requires "refresh whenever page is reloaded" which means one request per page load.
- **Alternatives considered**: Multiple endpoint calls (one per card/list/chart) — rejected due to N+1 network requests and slower perceived load time.

### Charts Library

- **Decision**: Use Chart.js via react-chartjs-2
- **Rationale**: Lightweight, well-maintained, integrates well with React via official wrapper. Bootstrap dashboard patterns commonly use Chart.js. No existing chart library in the project.
- **Alternatives considered**: Recharts (larger bundle, not needed for simple bar charts), D3.js (overkill), custom SVG (unnecessary effort). Chart.js provides bar/line charts with minimal code and has good React support.

### Dashboard Controller Pattern

- **Decision**: Create `DashboardController` with `index()` method calling a dedicated `DashboardService`
- **Rationale**: Follows the project's established pattern of thin controllers delegating to service classes. All existing modules use Controller + Service pattern.
- **Alternatives considered**: Adding methods to existing controllers — rejected as mixing concerns and violating single responsibility.

### Member Status Enumeration

- **Decision**: The `members.status` column currently supports `active`, `inactive`, `suspended`. The spec requests "Deceased Members" — this will be queried as a filter on the status column without necessarily adding a new status value. However, to match the spec's expectation, add `deceased` to the validation rules and treat it as a valid status value.
- **Rationale**: Status-based filtering is already supported by the existing schema. Adding `deceased` to valid status values is a minor validation change.
- **Alternatives considered**: Using a separate `deceased_at` column — overkill for current requirements; a status value suffices.

### Member Model Relationships

- **Decision**: Add `payments()` and `benefits()` hasMany relationships to the Member model
- **Rationale**: Dashboard needs to query payments and benefits across members for aggregation (birthdays, unpaid fees, totals). The Member model currently has no relationships to its child models.
- **Alternatives considered**: Querying entirely through repositories — while possible, relationships simplify eager loading and are the Laravel convention.

### Unpaid Members Detection

- **Decision**: Use the existing `PaymentService::getOutstandingMonths()` logic at a broader scope
- **Rationale**: The existing service checks unpaid months per member. For the dashboard, we need to find ALL members who have no payment record for the current month/year. This can be done with a scoped query or a new method in DashboardService.
- **Alternatives considered**: Reusing `PaymentService::outstanding()` per member — too slow (N+1 queries).

### Dashboard Data Endpoint Structure

- **Decision**: Return all dashboard data in a single JSON envelope with these keys:
  - `stats` - summary statistics cards
  - `recent_payments` - latest 10 payments
  - `recent_benefits` - latest 10 benefits
  - `recent_members` - latest 10 members
  - `birthdays` - members with birthdays this month
  - `unpaid_members` - members with unpaid fees this month
  - `fee_chart` - monthly fee collections (last 12 months)
  - `benefit_chart` - monthly benefits released (last 12 months)
- **Rationale**: All data needed for one dashboard render, no extra requests.

## Dependencies

- **Existing modules**: Member Management (006), Membership Fee Payments (007), Benefits Management (008) — all confirmed operational
- **New frontend dependency**: `chart.js` + `react-chartjs-2` for charts
- **No new backend dependencies**: All backend work uses existing Laravel tooling

## Risks

- Performance risk: Dashboard query must aggregate across 3 tables. With large datasets, unoptimized queries could exceed the 3-second load target. Mitigation: Use single aggregated queries with GROUP BY, avoid N+1 patterns, add database indexes on queried columns (release_date, payment_month, payment_year, birthdate, deleted_at).
- The `deceased` status addition is a minor change to existing validation but could affect existing member records if they were previously using a different convention.
