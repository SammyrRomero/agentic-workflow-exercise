# Feature Specification: Analytics Dashboard

**Created**: 2026-07-05

**Status**: Draft

## User Scenarios & Testing

### User Story 1 - View Dashboard Summary Statistics (Priority: P1)

An authorized staff user can view summary statistics on the dashboard after logging in. The dashboard displays key metrics as cards: total members, active members, inactive members, deceased members, monthly and yearly membership collections, and total benefits released for the current year. All values are calculated from the database in real time and display zero instead of blanks when no records exist.

**Why this priority**: Summary statistics are the primary reason for a dashboard — they give staff immediate insight into the organization's status at a glance.

**Independent Test**: Can be tested by navigating to the dashboard after login and verifying that each statistics card displays a number (zero or greater) that matches the actual record counts in the system.

**Acceptance Scenarios**:

1. **Given** an authenticated staff user, **When** they navigate to the dashboard, **Then** they see a card titled "Total Members" showing the total count of all members in the system.
2. **Given** an authenticated staff user, **When** they navigate to the dashboard, **Then** they see a card titled "Active Members" showing the count of members with Active status.
3. **Given** an authenticated staff user, **When** they navigate to the dashboard, **Then** they see a card titled "Inactive Members" showing the count of members with Inactive status.
4. **Given** an authenticated staff user, **When** they navigate to the dashboard, **Then** they see a card titled "Deceased Members" showing the count of members with Deceased status.
5. **Given** an authenticated staff user, **When** they navigate to the dashboard, **Then** they see a card showing the total membership fees collected for the current month.
6. **Given** an authenticated staff user, **When** they navigate to the dashboard, **Then** they see a card showing the total membership fees collected for the current year.
7. **Given** an authenticated staff user, **When** they navigate to the dashboard, **Then** they see a card showing the total benefits released in the current year.
8. **Given** an empty database with zero records for each metric, **When** the dashboard loads, **Then** each statistics card displays 0 (not blank, not an error).

---

### User Story 2 - View Recent Activity on Dashboard (Priority: P2)

An authorized staff user can see three lists of recent activity on the dashboard: the latest 10 membership fee payments, the latest 10 released benefits, and the latest 10 newly registered members. Each list shows the most recent records first. The lists update whenever the page is reloaded.

**Why this priority**: Recent activity provides staff with a quick overview of what has been happening in the system without needing to navigate to individual modules.

**Independent Test**: Can be tested by recording several fee payments, benefits, and members, then verifying the dashboard displays the most recent 10 records in each list.

**Acceptance Scenarios**:

1. **Given** one or more membership fee payments exist in the system, **When** the dashboard loads, **Then** the Recent Fee Payments list shows up to the 10 most recent payments in reverse chronological order.
2. **Given** fewer than 10 membership fee payments exist, **When** the dashboard loads, **Then** all payments are displayed without blank rows or errors.
3. **Given** zero membership fee payments exist, **When** the dashboard loads, **Then** the Recent Fee Payments section displays a message indicating no payments have been recorded.
4. **Given** one or more benefit records exist, **When** the dashboard loads, **Then** the Recent Benefits list shows up to the 10 most recently released benefits in reverse chronological order.
5. **Given** zero benefit records exist, **When** the dashboard loads, **Then** the Recent Benefits section displays a message indicating no benefits have been released.
6. **Given** one or more members exist, **When** the dashboard loads, **Then** the New Members list shows up to the 10 most recently registered members in reverse chronological order.
7. **Given** zero members exist, **When** the dashboard loads, **Then** the New Members section displays a message indicating no members have been registered.

---

### User Story 3 - View Quick Information on Dashboard (Priority: P2)

An authorized staff user can see quick information panels on the dashboard showing members with birthdays in the current month and members with unpaid membership fees for the current month. This helps staff proactively reach out to members.

**Why this priority**: Quick information adds operational value by surfacing actionable data that staff should act upon.

**Independent Test**: Can be tested by creating members with birthdays in the current month and members without paid fees for the current month, then verifying they appear in the correct panels.

**Acceptance Scenarios**:

1. **Given** one or more members with birthdays in the current month, **When** the dashboard loads, **Then** a panel displays those members with their names and birth dates.
2. **Given** zero members with birthdays in the current month, **When** the dashboard loads, **Then** the birthdays panel displays a message indicating no birthdays this month.
3. **Given** one or more members who have not paid their membership fee for the current month, **When** the dashboard loads, **Then** a panel displays those members with their names.
4. **Given** all members have paid their membership fees for the current month, **When** the dashboard loads, **Then** the unpaid fees panel displays a message indicating all fees are paid.

---

### User Story 4 - Analyze Trends with Charts (Priority: P2)

An authorized staff user can view two charts on the dashboard: a bar or line chart showing monthly membership fee collections for the last 12 months, and a second chart showing benefits released by month for the last 12 months. Charts provide a visual overview of trends over time.

**Why this priority**: Charts enable staff to identify trends and patterns at a glance without manually comparing numbers.

**Independent Test**: Can be tested by recording fee payments and benefits across multiple months and verifying the charts display the correct monthly totals for the last 12 months.

**Acceptance Scenarios**:

1. **Given** membership fee payments recorded over multiple months, **When** the dashboard loads, **Then** the monthly fee collection chart displays the total fees collected for each of the last 12 months.
2. **Given** no fee payments exist, **When** the dashboard loads, **Then** the fee collection chart displays zero values for each month without errors.
3. **Given** benefit records over multiple months, **When** the dashboard loads, **Then** the benefits released chart displays the total benefits released for each of the last 12 months.
4. **Given** no benefit records exist, **When** the dashboard loads, **Then** the benefits released chart displays zero values for each month without errors.

---

### User Story 5 - Navigate Using Quick Actions (Priority: P3)

An authorized staff user can use quick action buttons on the dashboard to navigate to key modules: Add New Member, Record Membership Fee, Record Benefit, and View Members. Each button takes the user directly to the relevant page or form.

**Why this priority**: Quick actions improve efficiency by reducing the number of clicks needed to perform common tasks.

**Independent Test**: Can be tested by clicking each quick action button and verifying that the user is navigated to the correct page or form.

**Acceptance Scenarios**:

1. **Given** an authenticated staff user viewing the dashboard, **When** they click "Add New Member", **Then** they are navigated to the member creation form.
2. **Given** an authenticated staff user viewing the dashboard, **When** they click "Record Membership Fee", **Then** they are navigated to the membership fee recording form.
3. **Given** an authenticated staff user viewing the dashboard, **When** they click "Record Benefit", **Then** they are navigated to the benefit recording form.
4. **Given** an authenticated staff user viewing the dashboard, **When** they click "View Members", **Then** they are navigated to the members list page.

---

### Edge Cases

- What happens when the database is empty? All statistics display zero, recent activity sections show empty-state messages, charts show zero values, and quick information sections show appropriate empty-state messages. No errors are displayed.
- What happens when all members are in one status category (e.g., all Active)? The remaining status cards correctly display zero counts.
- What happens when there are no birthdays in the current month? The birthdays panel displays a message indicating no birthdays this month.
- What happens when all members have paid their fees for the month? The unpaid fees panel displays a message indicating all fees are paid.
- What happens when fewer than 12 months of data exist? Charts display data only for months that have records, with zero values for months with no data.
- What happens when many members join on the same day? The New Members list correctly displays the most recent 10 based on registration timestamp.
- What happens when a membership fee payment is recorded for a future date? The system should still display it in charts and recent activity based on the payment date.
- What happens when a benefit or fee was recorded with a zero value? Zero-value records should still appear in recent activity lists and be counted in statistics.

## Requirements

### Functional Requirements

- **FR-001**: System MUST display a Total Members card showing the count of all members in the database.
- **FR-002**: System MUST display an Active Members card showing the count of members with Active status.
- **FR-003**: System MUST display an Inactive Members card showing the count of members with Inactive status.
- **FR-004**: System MUST display a Deceased Members card showing the count of members with Deceased status.
- **FR-005**: System MUST display a card showing the total membership fees collected for the current month.
- **FR-006**: System MUST display a card showing the total membership fees collected for the current year.
- **FR-007**: System MUST display a card showing the total benefits released for the current year.
- **FR-008**: System MUST display 0 (zero) on any statistics card when the corresponding count is zero or no records exist.
- **FR-009**: System MUST display a list of the 10 most recent membership fee payments in reverse chronological order.
- **FR-010**: System MUST display a list of the 10 most recently released benefits in reverse chronological order.
- **FR-011**: System MUST display a list of the 10 most recently registered members in reverse chronological order.
- **FR-012**: System MUST display an empty-state message in each recent activity list when no records exist.
- **FR-013**: System MUST display a panel showing members whose birth date falls in the current month.
- **FR-014**: System MUST display a panel showing members who have not paid their membership fee for the current month.
- **FR-015**: System MUST display an empty-state message in each quick information panel when no matching records exist.
- **FR-016**: System MUST display a chart showing total membership fees collected per month for the last 12 months.
- **FR-017**: System MUST display a chart showing total benefits released per month for the last 12 months.
- **FR-018**: System MUST display zero values on charts for months with no data, without errors.
- **FR-019**: System MUST provide a quick action button labeled "Add New Member" that navigates to the member creation page.
- **FR-020**: System MUST provide a quick action button labeled "Record Membership Fee" that navigates to the fee recording page.
- **FR-021**: System MUST provide a quick action button labeled "Record Benefit" that navigates to the benefit recording page.
- **FR-022**: System MUST provide a quick action button labeled "View Members" that navigates to the members list page.
- **FR-023**: System MUST calculate all statistics, lists, and charts from live database data each time the dashboard is loaded.
- **FR-024**: System MUST display all dashboard cards, lists, charts, and action buttons without errors when the database is empty.
- **FR-025**: System MUST present the dashboard layout using responsive cards and tables that display correctly on desktop screen sizes.

### Key Entities

- **Dashboard Aggregation**: The dashboard is a read-only aggregation point. It does not introduce new entities but queries data from the following existing entities:
  - **Member**: Source for total, active, inactive, deceased member counts, new member registrations, birthdays, unpaid fees, and registered date.
  - **Membership Fee**: Source for monthly/yearly fee collection totals, recent payments, and unpaid fee checks.
  - **Benefit Record**: Source for yearly benefit totals, recent releases, and monthly benefit release data.

## Success Criteria

### Measurable Outcomes

- **SC-001**: Dashboard loads and displays all statistics, lists, charts, and action buttons within 3 seconds on a desktop browser with a standard internet connection, regardless of the total number of records in the database.
- **SC-002**: Dashboard cards display correct values that match database record counts under all data conditions (empty, partial, full), verifiable by comparing dashboard values against direct database queries.
- **SC-003**: Recent activity lists correctly display the most recent 10 records in reverse chronological order for each data type, verifiable by checking the database directly.
- **SC-004**: Charts accurately represent monthly fee collection and benefit release totals for the last 12 months, verifiable by cross-referencing against database queries grouped by month.
- **SC-005**: Each quick action button navigates to the correct destination page or form without errors.
- **SC-006**: Dashboard displays zero values and appropriate empty-state messages instead of errors or blank spaces when the database is empty.
- **SC-007**: The birthdays panel correctly identifies members with birthdays in the current month, verifiable by checking member birth dates.

## Assumptions

- Member Management (006-member-management) provides member records with status (Active, Inactive, Deceased), birth date, and creation timestamp.
- Membership Fee Payment (007-membership-fee-payments) provides fee payment records with payment date and amount.
- Benefits Management (008-benefits-management) provides benefit records with release date and benefit value.
- All referenced modules expose read-only query capabilities (API endpoints) that can be consumed by the dashboard for aggregation.
- The dashboard replaces a placeholder page and is the authenticated landing page after login.
- Charts display data for the last 12 calendar months ending with the current month.
- Membership fees are tracked on a per-member, per-month basis.
- All monetary values use the same currency — no currency conversion is required.
- The dashboard is a read-only view — no data editing is available from the dashboard itself.
