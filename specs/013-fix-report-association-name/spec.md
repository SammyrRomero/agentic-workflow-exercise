# Feature Specification: Fix Report Association Name

**Created**: 2026-07-12

**Status**: Draft

## User Scenarios & Testing

### User Story 1 - Association Name Appears in On-Screen Report Preview (Priority: P1)

An authorized staff user can see the association name (as configured in General Settings) displayed at the top of every report preview on screen. The association name replaces the currently hardcoded value, so if the administrator changes the name in General Settings, all subsequent report views immediately reflect the change.

**Why this priority**: The association name is an organizational identifier that must be accurate on all official outputs. Hardcoding it produces incorrect reports when the name is updated in settings, undermining the purpose of the configurable General Settings feature.

**Independent Test**: Can be tested by updating the association name in General Settings, navigating to any report type, and verifying the updated name appears in the report header.

**Acceptance Scenarios**:

1. **Given** the association name is set to "Sample Association" in General Settings, **When** a staff user views any report on screen, **Then** the header displays "Sample Association" at the top of the report.
2. **Given** the administrator updates the association name to "Updated Association" in General Settings, **When** a staff user loads any report, **Then** the report header displays "Updated Association" (not a cached or hardcoded value).
3. **Given** the association name contains special characters (e.g., "St. John's Association"), **When** a staff user views any report, **Then** the name is displayed correctly without encoding errors.

---

### User Story 2 - Association Name Appears in PDF/Excel Exports (Priority: P1)

An authorized staff user can see the association name (as configured in General Settings) displayed at the top of every PDF-downloaded or Excel-exported report. All PDF report layouts use the dynamically fetched association name instead of the hardcoded value.

**Why this priority**: PDF and Excel exports are official documents distributed to members and stakeholders. An incorrect association name on exported reports causes confusion and undermines the organization's credibility.

**Independent Test**: Can be tested by updating the association name in General Settings, exporting any report to PDF, and verifying the updated name appears in the PDF header.

**Acceptance Scenarios**:

1. **Given** the association name is "Sample Association" in General Settings, **When** a staff user exports any report to PDF, **Then** the PDF header displays "Sample Association".
2. **Given** the association name is "Sample Association", **When** a staff user exports any report to Excel, **Then** the Excel header or metadata displays "Sample Association" where applicable.
3. **Given** the administrator updates the association name, **When** a staff user exports a report to PDF immediately after the update, **Then** the PDF reflects the updated name (not the old name).

---

### User Story 3 - Association Name Available with Every Report (Priority: P1)

Every report data response carries the association name alongside the report data, so the system always has the correct name available without an extra lookup.

**Why this priority**: Bundling the association name with report data ensures consistency and reliability — the report and its identifying name are always in sync.

**Independent Test**: Can be tested by loading any report and verifying the association name displayed matches the value in General Settings.

**Acceptance Scenarios**:

1. **Given** a staff user loads any report, **When** the report data is received, **Then** the response includes the current association name.
2. **Given** the association name is updated in settings, **When** a report is loaded, **Then** the provided association name matches the updated value.

---

### Edge Cases

- What happens when the association name setting has not been configured (no value set)? The system displays a sensible default like "Senior Citizens Association" instead of an empty or broken header.
- What happens when multiple values for association_name are stored? The system always uses the single authoritative value (duplicates are prevented by design).
- What happens when the database connection fails while fetching the association name? The report still loads with a fallback value "Senior Citizens Association" so that staff can continue working.

## Requirements

### Functional Requirements

#### Backend - Report Service

- **FR-001**: Every report data response (whether displayed on screen or exported) MUST include the association name as configured in General Settings.
- **FR-002**: When no association name has been configured in General Settings, the system MUST display "Senior Citizens Association" as the fallback/default name.
- **FR-003**: The association name MUST be resolved dynamically from the stored settings — no hardcoded values are acceptable anywhere in the report generation flow.

#### Backend - PDF/Exported Reports

- **FR-004**: Every PDF-exported report MUST display the association name (from General Settings) in the report header and footer.
- **FR-005**: The PDF report layout MUST fall back to "Senior Citizens Association" when no association name is available.

#### Frontend - On-Screen Report Display

- **FR-006**: Every on-screen report preview MUST display the association name (from General Settings) at the top of the report header.
- **FR-007**: When the association name changes in General Settings, the report header MUST reflect the change immediately upon the next report load (no stale or cached values).
- **FR-008**: The frontend MUST obtain the current association name from a settings data source (e.g., via the same settings API that feeds General Settings) and pass it to the report header display.

#### All Report Types

- **FR-009**: The association name MUST appear consistently across all 14 report types (Member Reports, Membership Fee Reports, and Benefits Reports) in both on-screen preview and exported formats.
- **FR-010**: No hardcoded association name values may remain in any report-related source files.

### Key Entities

- **Association Name Setting (existing)**: The configurable organization name stored in General Settings, persisted as a key-value pair.
- **Report (existing)**: A read-only presentation of data. The association name is displayed in the report header but is not part of the report data itself.

## Success Criteria

### Measurable Outcomes

- **SC-001**: All 14 report types display the association name from General Settings in the on-screen header when the user views any report. Verified by changing the name in settings and confirming every report type reflects the change.
- **SC-002**: All PDF-exported report types include the association name from General Settings in the PDF header and footer. Verified by exporting each report type to PDF and inspecting the header text.
- **SC-003**: The association name displayed on screen matches the current value in General Settings for every report type. Verified by cross-referencing the settings value with the displayed value.
- **SC-004**: No hardcoded association names exist anywhere in the report generation or display logic. Verified by searching the entire codebase for the old hardcoded value and confirming zero matches in report-related files.
- **SC-005**: When no association name has been configured (fresh install or empty setting), all reports display "Senior Citizens Association" as a fallback without errors, empty headers, or broken layouts.

## Assumptions

- The General Settings feature (feature spec 011-backup-and-settings) stores the association name as a configurable value with a default seed of "Senior Citizens Association".
- A public data source already exists for retrieving the association name for use across the application.
- The existing report generation and display patterns should be preserved — no architectural changes are needed.
- Only the association name display behavior is being corrected; all other report functionality remains unchanged.
- Existing tests for report functionality should continue to pass after the fix.
