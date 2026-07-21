# Feature Specification: Reports Module

**Created**: 2026-07-06

**Status**: Draft

## User Scenarios & Testing

### User Story 1 - View and Filter Complete Member List Report (Priority: P1)

An authorized staff user can view a complete member list report by navigating to the Reports section and selecting "Complete Member List". The report displays all members in a paginated table with columns for member name, PSCA number, status, contact information, and birth date. The user can filter the report by member name, status, or date range using filter controls at the top of the page. The report header displays the association name, report title, and date generated. If no members match the selected filters, a clear message indicating no records match is displayed.

**Why this priority**: The complete member list is the foundational report from which all other member reports derive — it provides staff with the most comprehensive view of membership data.

**Independent Test**: Can be tested by navigating to Reports > Complete Member List, applying one or more filters, and verifying that the displayed records match the filter criteria against the database.

**Acceptance Scenarios**:

1. **Given** members exist in the system, **When** the user opens Reports > Complete Member List, **Then** a paginated table displays all members with columns: Name, PSCA Number, Status, Contact, Birth Date.
2. **Given** the Complete Member List report is loaded, **When** no filters are applied, **Then** all members are displayed in the table.
3. **Given** the Complete Member List report is loaded, **When** the user selects a "Status" filter and applies it, **Then** only members matching that status are displayed.
4. **Given** the Complete Member List report is loaded, **When** the user enters a name in the member search filter, **Then** only members whose name matches the search term are displayed.
5. **Given** no members match the selected filters, **When** the report is generated, **Then** a message "No records match the selected filters" is displayed instead of an empty table.
6. **Given** the report has more than one page of records, **When** the user navigates to page 2, **Then** the next set of records is displayed correctly.
7. **Given** the Complete Member List report is displayed, **When** the user clicks "Print", **Then** the browser print dialog opens with the report formatted for printing.
8. **Given** the Complete Member List report is displayed, **When** the user clicks "Export PDF", **Then** a PDF file is downloaded containing all filtered records (not just the current page).
9. **Given** the Complete Member List report is displayed, **When** the user clicks "Export Excel", **Then** an Excel file is downloaded containing all filtered records with appropriate column headers.

---

### User Story 2 - View Active, Inactive, and Deceased Member Reports (Priority: P1)

An authorized staff user can view separate reports for Active Members, Inactive Members, and Deceased Members. Each report displays only members in the corresponding status, following the same layout as the Complete Member List. Filters for member name and date range are available. Each report shows a total member count in the header.

**Why this priority**: These status-based reports are the most commonly used filters — staff frequently needs to view or act on members by status category.

**Independent Test**: Can be tested by creating members with each status and verifying each report shows only the correct subset.

**Acceptance Scenarios**:

1. **Given** members with Active status exist, **When** the user opens Reports > Active Members, **Then** only members with Active status are displayed.
2. **Given** members with Inactive status exist, **When** the user opens Reports > Inactive Members, **Then** only members with Inactive status are displayed.
3. **Given** members with Deceased status exist, **When** the user opens Reports > Deceased Members, **Then** only members with Deceased status are displayed.
4. **Given** no members exist with a given status (e.g., zero Deceased members), **When** the corresponding report is opened, **Then** a message "No records match the selected filters" is displayed.
5. **Given** an Active Members report is displayed, **When** the user applies a date range filter, **Then** only active members whose registration date falls within the range are displayed.
6. **Given** each status-based report, **When** exported to PDF or Excel, **Then** all filtered records are included.

---

### User Story 3 - View Members with Birthdays by Month (Priority: P2)

An authorized staff user can select a month and view a report listing members whose birth date falls in that month. The report displays member name, PSCA number, birth date, and contact information. If no members have birthdays in the selected month, a clear message is shown.

**Why this priority**: The birthday report supports proactive member engagement and community building, which is a core operational need.

**Independent Test**: Can be tested by creating members with birthdays in different months and verifying that selecting each month shows the correct members.

**Acceptance Scenarios**:

1. **Given** members with birthdays in various months, **When** the user selects January from the month dropdown, **Then** only members with birthdays in January are displayed.
2. **Given** no members have birthdays in the selected month, **When** the report is generated, **Then** a message "No records match the selected filters" is displayed.
3. **Given** the birthday report is displayed, **When** the user changes the month selection, **Then** the report updates to show members for the newly selected month.
4. **Given** the birthday report is open, **When** the user exports to PDF or Excel, **Then** all members with birthdays in the selected month are included in the export.

---

### User Story 4 - View Monthly Membership Fee Collection Report (Priority: P1)

An authorized staff user can view a monthly membership fee collection report by selecting a month and year. The report displays all fee payments received in that period, showing member name, PSCA number, payment date, amount paid, and payment method. The report header shows total amount collected for the selected month. If no payments exist for the selected period, a clear message is shown.

**Why this priority**: Monthly collection reports are essential for financial tracking and reconciliation — they are the most frequently requested financial report.

**Independent Test**: Can be tested by recording fee payments in different months and verifying the report shows correct totals and records for each month selection.

**Acceptance Scenarios**:

1. **Given** membership fee payments exist for June 2026, **When** the user opens Reports > Monthly Membership Fee Collection and selects June 2026, **Then** all payments from June 2026 are displayed with member name, PSCA number, payment date, amount, and method.
2. **Given** the monthly collection report is displayed, **When** no payment filters are applied beyond month/year, **Then** all payments for that month are shown.
3. **Given** the monthly collection report is displayed, **When** the user chooses a different month, **Then** the report updates to show payments for the new month.
4. **Given** no payments were recorded in the selected month, **When** the report is generated, **Then** a message "No records match the selected filters" is displayed.
5. **Given** the monthly collection report is displayed, **When** the user examines the header, **Then** the total amount collected for the selected month is shown.
6. **Given** the monthly collection report is open, **When** the user exports to PDF or Excel, **Then** all records for the selected month are included with the total.

---

### User Story 5 - View Payment History by Member (Priority: P2)

An authorized staff user can select a member and view their complete payment history. The report shows all membership fee payments made by that member, sorted by payment date. The header displays the member's name, PSCA number, and total amount paid across all payments. If the member has no payment records, a clear message is displayed.

**Why this priority**: Payment history by member is needed for member inquiries and dispute resolution, giving staff a complete financial view per member.

**Independent Test**: Can be tested by selecting a member with known payments and verifying all payments appear in reverse chronological order.

**Acceptance Scenarios**:

1. **Given** a member has made multiple fee payments, **When** the user selects that member in the Payment History report, **Then** all payments for that member are displayed, sorted by payment date (newest first or oldest first as selected).
2. **Given** a member has zero payment records, **When** the user selects that member, **Then** a message "No records match the selected filters" is displayed.
3. **Given** the payment history report is displayed, **When** the user examines the header, **Then** the member's name, PSCA number, and total amount paid are shown.
4. **Given** the payment history report is open, **When** the user exports to PDF or Excel, **Then** all of that member's payment records are included.

---

### User Story 6 - View Unpaid Membership Fees Report (Priority: P2)

An authorized staff user can view a report listing members who have not paid their membership fees for a selected month and year. The report displays member name, PSCA number, contact information, and the amount due. If all members have paid for the selected period, a message indicating no unpaid members is displayed.

**Why this priority**: The unpaid fees report drives collection follow-up, which is critical for revenue management.

**Independent Test**: Can be tested by having some members with paid fees and others without for a given month, then verifying the report shows only the non-paying members.

**Acceptance Scenarios**:

1. **Given** members with and without paid fees for June 2026, **When** the user selects June 2026 in the Unpaid Fees report, **Then** only members who have not paid for that month are displayed.
2. **Given** all members have paid for the selected period, **When** the report is generated, **Then** a message "No records match the selected filters" is displayed.
3. **Given** members have no fee requirement (exempt from fees), **When** the report is generated, **Then** exempt members are not listed as unpaid.
4. **Given** the unpaid fees report is open, **When** the user exports to PDF or Excel, **Then** all unpaid member records are included.

---

### User Story 7 - View Collection Summary by Month (Priority: P2)

An authorized staff user can view a collection summary report grouped by month for a selected year. The report displays a row for each month with total payments received that month. The header shows the year and grand total for all months. Months with no collections show zero rather than being omitted.

**Why this priority**: The monthly collection summary provides a high-level financial overview that supports trend analysis and reporting to leadership.

**Independent Test**: Can be tested by recording payments across multiple months and verifying the summary correctly aggregates per-month totals.

**Acceptance Scenarios**:

1. **Given** membership fee payments exist across multiple months of 2026, **When** the user opens Reports > Collection Summary by Month and selects 2026, **Then** a table shows each month with the total fees collected that month.
2. **Given** a month has no payments, **When** the summary is generated for that year, **Then** that month displays 0 (zero) for the total amount.
3. **Given** the monthly summary is displayed, **When** the user examines the header, **Then** the grand total for the entire year is shown.
4. **Given** the monthly summary is open, **When** the user exports to PDF or Excel, **Then** all 12 months are included with their totals.

---

### User Story 8 - View Collection Summary by Year (Priority: P2)

An authorized staff user can view a collection summary report grouped by year. The report displays each year with the total fees collected that year. The header shows the grand total across all years.

**Why this priority**: Yearly summaries support long-term financial analysis and annual reporting.

**Independent Test**: Can be tested by having payments spanning multiple years and verifying the correct yearly totals.

**Acceptance Scenarios**:

1. **Given** membership fee payments exist across multiple years, **When** the user opens Reports > Collection Summary by Year, **Then** a table shows each year with the total fees collected.
2. **Given** the yearly summary is displayed, **When** the user examines the header, **Then** the grand total across all years is shown.
3. **Given** the yearly summary is open, **When** the user exports to PDF or Excel, **Then** all years with data are included with their totals.

---

### User Story 9 - View Benefits Released Report (Priority: P1)

An authorized staff user can view a benefits released report showing all benefit distributions. The report displays member name, PSCA number, benefit type, amount released, release date, and status. Filters include date range, member, benefit type, and status. The header shows the total amount of benefits released. If no benefits match the filters, a clear message is displayed.

**Why this priority**: The benefits released report is the primary record of benefit distribution activity and is critical for financial and operational tracking.

**Independent Test**: Can be tested by recording benefits with different types, dates, and statuses and verifying the report correctly filters and displays them.

**Acceptance Scenarios**:

1. **Given** benefit records exist in the system, **When** the user opens Reports > Benefits Released, **Then** a paginated table displays all benefit records with member name, PSCA number, benefit type, amount, release date, and status.
2. **Given** the Benefits Released report is displayed, **When** the user applies a date range filter, **Then** only benefits released within that range are displayed.
3. **Given** the Benefits Released report is displayed, **When** the user filters by benefit type, **Then** only benefits of that type are displayed.
4. **Given** the Benefits Released report is displayed, **When** the user filters by member, **Then** only benefits for that member are displayed.
5. **Given** the Benefits Released report is displayed, **When** the user filters by status, **Then** only benefits with that status are displayed.
6. **Given** no benefits match the selected filters, **When** the report is generated, **Then** a message "No records match the selected filters" is displayed.
7. **Given** the Benefits Released report is displayed, **When** the user examines the header, **Then** the total amount of benefits released is shown.
8. **Given** the Benefits Released report is open, **When** the user exports to PDF or Excel, **Then** all filtered benefit records are included.

---

### User Story 10 - View Benefits History by Member (Priority: P2)

An authorized staff user can select a member and view all benefits received by that member. The report displays benefit type, amount, release date, and status for each benefit. The header shows the member's name, PSCA number, and total benefits received. If the member has no benefits, a clear message is displayed.

**Why this priority**: Benefit history by member supports member inquiries and benefit management follow-up.

**Independent Test**: Can be tested by selecting a member with known benefits and verifying all benefits appear sorted by release date.

**Acceptance Scenarios**:

1. **Given** a member has received multiple benefits, **When** the user selects that member in the Benefits History report, **Then** all benefits for that member are displayed, sorted by release date.
2. **Given** a member has received no benefits, **When** the user selects that member, **Then** a message "No records match the selected filters" is displayed.
3. **Given** the benefits history report is displayed, **When** the user examines the header, **Then** the member's name, PSCA number, and total benefits received are shown.
4. **Given** the benefits history report is open, **When** the user exports to PDF or Excel, **Then** all of that member's benefit records are included.

---

### User Story 11 - View Benefits Summary by Benefit Type (Priority: P2)

An authorized staff user can view a summary report grouping benefits by type. The report displays each benefit type with the total amount released and the count of benefit distributions for that type. The header shows the grand total across all types. Benefit types with no distributions show zero rather than being omitted.

**Why this priority**: The benefit type summary provides insight into which benefit programs are most utilized and supports program planning.

**Independent Test**: Can be tested by recording benefits of different types and verifying the summary correctly aggregates per-type totals.

**Acceptance Scenarios**:

1. **Given** benefits of multiple types exist, **When** the user opens Reports > Benefits Summary by Type, **Then** a table shows each benefit type with the total amount and count of distributions.
2. **Given** a benefit type has no distributions, **When** the summary is generated, **Then** that type displays 0 for amount and count.
3. **Given** the benefit type summary is displayed, **When** the user examines the header, **Then** the grand total across all types is shown.
4. **Given** the benefit type summary is open, **When** the user exports to PDF or Excel, **Then** all benefit types are included with their totals.

---

### User Story 12 - View Benefits Released by Date Range (Priority: P2)

An authorized staff user can view benefits released within a specific date range. The report displays member name, PSCA number, benefit type, amount, and release date for all benefits released within the selected range. The header shows the total amount of benefits released in the range. If no benefits exist in the date range, a clear message is displayed.

**Why this priority**: Date-range filtering of benefits supports periodic reporting and financial reconciliation cycles.

**Independent Test**: Can be tested by recording benefits on different dates and verifying the report shows only benefits within the selected range.

**Acceptance Scenarios**:

1. **Given** benefits released on various dates, **When** the user selects a date range (start and end dates), **Then** only benefits released within that range are displayed.
2. **Given** no benefits were released in the selected date range, **When** the report is generated, **Then** a message "No records match the selected filters" is displayed.
3. **Given** the date range report is displayed, **When** the user examines the header, **Then** the total amount of benefits released in the selected range is shown.
4. **Given** the date range report is open, **When** the user exports to PDF or Excel, **Then** all benefits within the date range are included.

---

### Edge Cases

- What happens when the database is empty? All reports display "No records match the selected filters" messages, with zero totals in headers. No errors are shown.
- What happens when no members match the selected status filter? The report displays the empty-state message.
- What happens when a month with no payments or benefits is selected? The report shows the empty-state message for record-level reports, and zero for summary reports.
- What happens when a date range with no matching records is selected? The report displays the empty-state message.
- What happens when all 12 months have payment data? The monthly collection summary shows all 12 months.
- What happens when fewer than 12 months have data? The summary shows only months with data (zero for months without).
- What happens when PDF or Excel export is requested with thousands of records? The export includes all filtered records regardless of count.
- What happens when the user tries to sort by a column that does not exist in the report? The sort should default to the primary sort column (e.g., member name or date).
- What happens when a member has both paid and unpaid fees in different months? The unpaid report correctly identifies the member as unpaid only for months where no payment was recorded.
- What happens when a member has received zero benefits but exists in the system? The member does not appear in the Benefits Released report but can be selected in Benefits History report, which shows the empty-state message.

## Requirements

### Functional Requirements

#### General Reports

- **FR-001**: System MUST provide a reports navigation section accessible to authorized staff users from the main navigation.
- **FR-002**: System MUST display the association name at the top of every report.
- **FR-003**: System MUST display the report title below the association name on every report.
- **FR-004**: System MUST display the date and time the report was generated on every report.
- **FR-005**: System MUST display page numbers on multi-page reports for on-screen preview and print.
- **FR-006**: System MUST display a clear message "No records match the selected filters" when a report query returns zero records.
- **FR-007**: System MUST provide a "Print" action on every report that opens the browser print dialog.
- **FR-008**: System MUST provide an "Export PDF" action on every report that downloads a PDF file containing all filtered records.
- **FR-009**: System MUST provide an "Export Excel" action on every report that downloads an Excel file containing all filtered records with proper column headers.
- **FR-010**: On-screen report preview MUST use pagination for multi-page results.
- **FR-011**: PDF and Excel exports MUST include all filtered records (not limited to the current page).
- **FR-012**: Printed reports MUST be formatted clearly with proper margins, headers, and footers suitable for official records.
- **FR-013**: System MUST allow reports to be sorted by at least one applicable column (member name, PSCA number, release date, payment date, or amount).
- **FR-014**: System MUST display the current sort column and direction to the user.
- **FR-015**: Reports MUST load successfully and display correct data even under heavy filtering (multiple filters applied simultaneously).

#### Member Reports

- **FR-016**: Complete Member List report MUST display all members with columns: Name, PSCA Number, Status, Contact Information, Birth Date.
- **FR-017**: Complete Member List MUST be filterable by member name (search), status, and date range.
- **FR-018**: Active Members report MUST display only members with Active status, with same columns as Complete Member List.
- **FR-019**: Active Members report MUST be filterable by member name and date range.
- **FR-020**: Active Members report header MUST show "Total Active Members" count.
- **FR-021**: Inactive Members report MUST display only members with Inactive status, with same columns as Complete Member List.
- **FR-022**: Inactive Members report MUST be filterable by member name and date range.
- **FR-023**: Inactive Members report header MUST show "Total Inactive Members" count.
- **FR-024**: Deceased Members report MUST display only members with Deceased status, with same columns as Complete Member List.
- **FR-025**: Deceased Members report MUST be filterable by member name and date range.
- **FR-026**: Deceased Members report header MUST show "Total Deceased Members" count.
- **FR-027**: Members with Birthdays This Month report MUST allow the user to select any month.
- **FR-028**: Members with Birthdays This Month report MUST display member name, PSCA number, birth date, and contact information.
- **FR-029**: Members with Birthdays This Month report header MUST show the selected month and year.

#### Membership Fee Reports

- **FR-030**: Monthly Membership Fee Collection report MUST allow selection of month and year.
- **FR-031**: Monthly Membership Fee Collection report MUST display member name, PSCA number, payment date, amount, and payment method.
- **FR-032**: Monthly Membership Fee Collection report header MUST show the total amount collected for the selected month.
- **FR-033**: Payment History by Member report MUST allow selection of a specific member.
- **FR-034**: Payment History by Member report MUST display all payments for the selected member, sorted by payment date.
- **FR-035**: Payment History by Member report header MUST show member name, PSCA number, and total amount paid.
- **FR-036**: Members with Unpaid Membership Fees report MUST allow selection of month and year.
- **FR-037**: Members with Unpaid Membership Fees report MUST display member name, PSCA number, contact information, and amount due.
- **FR-038**: Members with Unpaid Membership Fees report header MUST show the selected month, year, and count of unpaid members.
- **FR-039**: Collection Summary by Month report MUST allow selection of a year.
- **FR-040**: Collection Summary by Month report MUST display a row per month (January through December) with the total fees collected.
- **FR-041**: Collection Summary by Month report header MUST show the selected year and grand total for all months.
- **FR-042**: Collection Summary by Month MUST display 0 for months with no collections.
- **FR-043**: Collection Summary by Year report MUST display each year with total fees collected.
- **FR-044**: Collection Summary by Year report header MUST show the grand total across all years.

#### Benefits Reports

- **FR-045**: Benefits Released Report MUST display member name, PSCA number, benefit type, amount, release date, and status.
- **FR-046**: Benefits Released Report MUST be filterable by date range, member, benefit type, and status.
- **FR-047**: Benefits Released Report header MUST show the total amount of benefits released.
- **FR-048**: Benefits History by Member report MUST allow selection of a specific member.
- **FR-049**: Benefits History by Member report MUST display benefit type, amount, release date, and status for all benefits received by the selected member.
- **FR-050**: Benefits History by Member report header MUST show member name, PSCA number, and total benefits received.
- **FR-051**: Benefits Summary by Benefit Type report MUST display each benefit type with total amount released and count of distributions.
- **FR-052**: Benefits Summary by Benefit Type report header MUST show the grand total amount and total count across all benefit types.
- **FR-053**: Benefits Summary by Benefit Type MUST display 0 for benefit types with no distributions.
- **FR-054**: Benefits Released by Date Range report MUST allow selection of start and end dates.
- **FR-055**: Benefits Released by Date Range report MUST display member name, PSCA number, benefit type, amount, and release date.
- **FR-056**: Benefits Released by Date Range report header MUST show the total amount of benefits released within the selected range.

#### Sorting

- **FR-057**: Reports MUST support sorting by member name (ascending and descending).
- **FR-058**: Reports MUST support sorting by PSCA number (ascending and descending) where applicable.
- **FR-059**: Reports MUST support sorting by release date (ascending and descending) for benefit reports.
- **FR-060**: Reports MUST support sorting by payment date (ascending and descending) for fee reports.
- **FR-061**: Reports MUST support sorting by amount (ascending and descending) wherever monetary amounts are displayed.

### Key Entities

- **Report**: A read-only presentation of data extracted from the system. Reports do not create, modify, or delete any data. Each report type maps to one or more existing entities with specific filters and presentation.
- **Member (existing)**: Source entity for Complete Member List, Active Members, Inactive Members, Deceased Members, and Members with Birthdays reports. Key attributes used: name, PSCA number, status, birth date, contact information, registration date.
- **Membership Fee Payment (existing)**: Source entity for Monthly Collection, Payment History, Unpaid Fees, Collection Summary by Month, and Collection Summary by Year reports. Key attributes: member, payment date, amount, payment method.
- **Benefit Record (existing)**: Source entity for Benefits Released, Benefits History, Benefits Summary by Type, and Benefits Released by Date Range reports. Key attributes: member, benefit type, amount, release date, status.

## Success Criteria

### Measurable Outcomes

- **SC-001**: All 12 report types load and display data within 5 seconds when queried against a database with 10,000 member records, 50,000 fee payments, and 20,000 benefit records.
- **SC-002**: On-screen report preview paginates correctly — each page displays the configured number of records and navigation controls work without errors.
- **SC-003**: PDF exports for reports with all filtered records match the on-screen filtered view in content and accuracy when verified against database queries.
- **SC-004**: Excel exports contain all columns present in the on-screen report view, and all filtered records are included (verifiable by counting rows).
- **SC-005**: Empty-state messages display correctly for every report type when filters result in zero matching records — no errors, blank pages, or loading spinners stuck.
- **SC-006**: Filters produce correct results when applied in combination — verifiable by cross-referencing filtered report output against direct database queries with equivalent filter criteria.
- **SC-007**: Sort controls correctly order records in ascending and descending direction for each applicable column, verifiable by inspecting the first and last record against database sort order.
- **SC-008**: Report headers display the association name, report title, and generation date/time on every report without exception.
- **SC-009**: The total displayed in report headers for monetary amounts matches the sum of all displayed records, verifiable by manual calculation.

## Assumptions

- Member Management (006-member-management) provides member records with status (Active, Inactive, Deceased), PSCA number, birth date, contact information, and registration date.
- Membership Fee Payment (007-membership-fee-payments) provides fee payment records with member association, payment date, amount, and payment method.
- Benefits Management (008-benefits-management) provides benefit records with member association, benefit type, amount, release date, and status.
- All source modules expose read-only query capabilities (API endpoints) that can be consumed by the reports module.
- The association name is stored in system configuration and is accessible for display in report headers.
- Reports are read-only — no data editing is available from the reports interface.
- All monetary values use the same currency — no currency conversion is required.
- PDF export generates properly formatted documents suitable for official records.
- Excel export generates files with column headers and data rows that can be opened in spreadsheet software.
- Pagination defaults to 25 records per page for on-screen viewing, configurable as needed.
- The reports module follows the same authentication and authorization model as the existing system — only authorized staff users can access reports.
