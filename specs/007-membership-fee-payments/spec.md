# Feature Specification: Membership Fee Payments

**Created**: 2026-07-05

**Status**: Draft

## User Scenarios & Testing

### User Story 1 - Record Monthly Payment (Priority: P1)

An authorized staff user records a monthly membership fee payment for a senior citizen member. The system accepts the payment details (member, month, year, receipt number, amount) and records it after verifying no duplicate payment exists for the same member, month, and year.

**Why this priority**: Recording payments is the primary operation — without it, no payment tracking can occur.

**Independent Test**: Can be tested by submitting a valid payment record for a member and verifying the record is persisted. A second attempt with the same member, month, and year must be rejected.

**Acceptance Scenarios**:

1. **Given** an authorized staff user, **When** they record a payment for a member with a valid amount, month, year, and receipt number, **Then** the payment is recorded successfully and a confirmation is displayed.
2. **Given** a payment already exists for a specific member, month, and year, **When** a staff user attempts to record another payment for the same combination, **Then** a duplicate payment error is displayed and the record is not created.
3. **Given** an authorized staff user recording a payment, **When** they submit the form with a missing receipt number, **Then** a validation error is shown.
4. **Given** an authorized staff user recording a payment, **When** they submit the form with a zero or negative amount, **Then** a validation error is shown.

---

### User Story 2 - View Payment History (Priority: P1)

An authorized staff user can view a member's complete payment history, including all recorded payments sorted chronologically with running totals.

**Why this priority**: Staff need to see payment history to verify compliance and answer member inquiries.

**Independent Test**: Can be tested by recording several payments for a member and then viewing their payment history page — all records must appear in order.

**Acceptance Scenarios**:

1. **Given** a member with multiple recorded payments, **When** a staff user views the payment history page for that member, **Then** all payments are displayed in reverse chronological order (most recent first).
2. **Given** a member's payment history page, **When** the page loads, **Then** each payment record shows the month, year, receipt number, amount, and date recorded.
3. **Given** a member's payment history page, **When** the page loads, **Then** a running total of all payments made is displayed.
4. **Given** a member with no recorded payments, **When** a staff user views the payment history page, **Then** a "no payments recorded" message is displayed.

---

### User Story 3 - View Outstanding Unpaid Months (Priority: P2)

An authorized staff user can view a list of months for which a member has not yet paid their membership fee, helping identify delinquencies.

**Why this priority**: Identifying unpaid months is important for compliance monitoring but is secondary to recording and viewing payments.

**Independent Test**: Can be tested by recording payments for some months but not others and verifying the outstanding list shows only the unpaid months.

**Acceptance Scenarios**:

1. **Given** a member with some paid and some unpaid months, **When** a staff user views the outstanding payments page, **Then** only the unpaid months are listed.
2. **Given** a member who has paid for all months in a given year, **When** a staff user views outstanding payments, **Then** a "fully paid" message is displayed.
3. **Given** a member's outstanding payment list, **When** the page loads, **Then** each unpaid month shows the month name, year, and the amount due.

---

### User Story 4 - Search and Filter Payment Records (Priority: P2)

An authorized staff user can search and filter payment records by member name, member number, month, year, or date range to quickly locate specific payment entries.

**Why this priority**: As the number of payment records grows, efficient search becomes necessary for daily operations.

**Independent Test**: Can be tested by applying various filters and verifying only matching records are returned.

**Acceptance Scenarios**:

1. **Given** the payment records page, **When** a staff user filters by a specific year, **Then** only payments from that year are displayed.
2. **Given** the payment records page, **When** a staff user searches by member name or number, **Then** matching payment records are displayed.
3. **Given** the payment records page, **When** a staff user applies filters that match no records, **Then** a "no results" message is displayed.

---

### Edge Cases

- What happens when a payment is recorded for a future month or year? The system should accept it if it's within the current calendar year, but flag it if it's more than one year ahead.
- What happens when a member is soft-deleted and a staff user attempts to record a payment? The system should prevent recording payments for inactive members.
- What happens when a receipt number is accidentally entered for the wrong member? There is no enforcement of receipt number uniqueness — the same receipt number can exist for different members.
- What happens when a month has 28, 29, 30, or 31 days? This does not affect payment recording since payments are tracked by month and year only, not by day.
- What happens when a staff user attempts to record a payment for a member that does not exist? The system should display an error indicating the member was not found.

## Requirements

### Functional Requirements

- **FR-001**: System MUST allow authorized staff users to record a monthly membership fee payment including member, month, year, receipt number, and amount.
- **FR-002**: System MUST enforce uniqueness of the combination of member, month, and year — no duplicate payments allowed for the same combination.
- **FR-003**: System MUST require a receipt number for every payment record.
- **FR-004**: System MUST require a positive, non-zero amount for every payment record.
- **FR-005**: System MUST display a member's payment history in reverse chronological order (most recent first).
- **FR-006**: System MUST calculate and display a running total of all payments made by a member.
- **FR-007**: System MUST display a list of outstanding (unpaid) months for a member, showing the month name, year, and amount due.
- **FR-008**: System MUST indicate when a member has no outstanding payments (fully paid status).
- **FR-009**: System MUST allow filtering payment records by year, month, member name, member number, and date range.
- **FR-010**: System MUST prevent recording payments for soft-deleted or inactive members.
- **FR-011**: System MUST validate that the member exists before allowing payment recording.
- **FR-012**: System MUST display a "no payments recorded" message when viewing payment history for a member with no payments.
- **FR-013**: System MUST record the date and time when a payment was created, and which staff user recorded it.

## Success Criteria

### Measurable Outcomes

- **SC-001**: Staff can record a monthly payment (select member → enter details → submit → confirmation) in under 2 minutes.
- **SC-002**: Payment history for any member loads and displays within 2 seconds, regardless of the number of payment records.
- **SC-003**: Duplicate payment attempts are rejected with a clear error message within 1 second of submission.
- **SC-004**: The outstanding unpaid months list updates correctly after each payment recording, reflecting the change within 2 seconds.
- **SC-005**: 100% of duplicate payment attempts are correctly identified and rejected.
- **SC-006**: Search and filter results for payment records return within 2 seconds for any valid query.

## Assumptions

- The member management system from Phase 2 (006-member-management) is in place, providing member CRUD operations and search functionality.
- The authentication and authorization system from Phase 1 (Sanctum auth) is in place; all payment operations require an authenticated staff user.
- Monthly membership fee amounts may be uniform across all members or vary per member — the amount field is entered manually per payment.
- The system tracks payments by month and year only (not by specific day or due date).
- Outstanding months are calculated as months within a defined range (e.g., current year to date of registration) that have no corresponding payment record.
- Receipt numbers are free-text entries provided by the staff user; no automatic receipt number generation is required.
- The running total is the sum of all payment amounts for a given member across all months and years.
- A standard monthly fee amount and the date range for outstanding calculation will be configurable via system settings.

## Key Entities

- **Payment**: Represents a single monthly membership fee payment. Contains member reference, payment month, payment year, receipt number, amount, recorded timestamp, and recording staff user. Composite unique constraint on (member_id, month, year).
