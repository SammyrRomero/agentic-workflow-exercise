# Feature Specification: Benefits Management

**Created**: 2026-07-05

**Status**: Draft

## User Scenarios & Testing

### User Story 1 - Manage Benefit Types (Priority: P1)

An authorized staff user can create, view, edit, and deactivate benefit types. Each benefit type has a unique name, optional description, and an active/inactive status. Benefit types that are referenced by existing benefit records cannot be permanently deleted — they must be deactivated instead.

**Why this priority**: Benefit types are the foundational data for all benefit recording — without them, no benefits can be categorized or recorded.

**Independent Test**: Can be tested by creating a benefit type, editing its fields, deactivating it, and verifying it appears correctly in a searchable paginated list.

**Acceptance Scenarios**:

1. **Given** an authorized staff user, **When** they create a benefit type with a unique name and optional description, **Then** the benefit type is saved with Active status and appears in the benefit types list.
2. **Given** an authorized staff user, **When** they create a benefit type with a name that already exists, **Then** a duplicate name error is displayed and the record is not created.
3. **Given** an authorized staff user, **When** they edit an existing benefit type's name or description, **Then** the changes are saved and reflected in the list.
4. **Given** a benefit type that is referenced by existing benefit records, **When** a staff user attempts to permanently delete it, **Then** the system prevents deletion and advises the user to deactivate the record instead.
5. **Given** an authorized staff user, **When** they toggle a benefit type's status to Inactive, **Then** the benefit type is no longer available for selection when recording new benefits.
6. **Given** an authorized staff user on the benefit types list page, **When** they enter a search term, **Then** only benefit types matching the term are displayed.

---

### User Story 2 - Record Benefit for Member (Priority: P1)

An authorized staff user can record a benefit that a senior citizen member has received. Each benefit record belongs to one member and one benefit type, with an optional benefit value, a release date, and optional remarks.

**Why this priority**: Recording benefits is the core operational function of the module.

**Independent Test**: Can be tested by selecting a member and benefit type, entering a release date and optional value, and verifying the benefit record is persisted and visible in the member's benefit history.

**Acceptance Scenarios**:

1. **Given** an authorized staff user, **When** they record a benefit for a member with a valid benefit type and release date, **Then** the benefit record is saved successfully and a confirmation is displayed.
2. **Given** an authorized staff user recording a benefit, **When** they submit without selecting a member, **Then** a validation error is shown.
3. **Given** an authorized staff user recording a benefit, **When** they submit without selecting a benefit type, **Then** a validation error is shown.
4. **Given** an authorized staff user recording a benefit, **When** they submit without a release date, **Then** a validation error is shown.
5. **Given** an authorized staff user recording a benefit, **When** they enter a negative benefit value, **Then** a validation error is shown.
6. **Given** an authorized staff user recording a benefit, **When** they leave the benefit value and remarks blank, **Then** the benefit record is saved successfully with those fields empty.

---

### User Story 3 - View Benefits in Member Profile (Priority: P1)

An authorized staff user viewing a member's profile can see a Benefits tab that displays all benefit records for that member in reverse chronological order (newest first), along with the total number of benefits and total value.

**Why this priority**: Staff need to review a member's complete benefit history to provide services and answer inquiries.

**Independent Test**: Can be tested by recording multiple benefits for a member and verifying they appear in the correct order with accurate totals.

**Acceptance Scenarios**:

1. **Given** a member with multiple benefit records, **When** a staff user views the Benefits tab on the member profile, **Then** all benefits are displayed in reverse chronological order by release date (newest first).
2. **Given** a member's Benefits tab, **When** the page loads, **Then** the total number of benefits received is displayed.
3. **Given** a member's Benefits tab with at least one benefit record that has a benefit value, **When** the page loads, **Then** the total value of benefits with a recorded value is displayed.
4. **Given** a member with benefit records that all have no benefit value entered, **When** the Benefits tab loads, **Then** the total value is not displayed (or shown as zero).
5. **Given** a member with no benefit records, **When** a staff user views the Benefits tab, **Then** a message "No benefits have been recorded for this member." is displayed.

---

### User Story 4 - Edit and Delete Benefit Records (Priority: P2)

An authorized staff user can edit existing benefit records to correct errors or delete benefit records that were entered incorrectly.

**Why this priority**: Data correction is important but is a secondary operation to recording and viewing benefits.

**Independent Test**: Can be tested by editing a benefit record's fields and verifying the changes are persisted, or by deleting a record and verifying it no longer appears in the history.

**Acceptance Scenarios**:

1. **Given** an existing benefit record, **When** an authorized staff user edits the benefit type, value, release date, or remarks, **Then** the changes are saved and reflected in the member's benefit history.
2. **Given** an existing benefit record, **When** an authorized staff user deletes it and confirms the action, **Then** the record is permanently removed from the member's benefit history.
3. **Given** an authorized staff user, **When** they attempt to delete a benefit record without confirming, **Then** the record is not deleted.

---

### Edge Cases

- What happens when a benefit is recorded with a future release date? The system should accept it, as benefits may be scheduled or announced in advance.
- What happens when a benefit type is deactivated but has existing benefit records? Existing records remain visible in benefit history; only new benefit recording is prevented.
- What happens when a benefit value is zero? Zero is a valid value and should be accepted (zero or greater).
- What happens when a member is soft-deleted and a staff user attempts to record a benefit? The system should prevent recording benefits for inactive members.
- What happens when a benefit record's release date is very old (e.g., decades ago)? The system should accept it — historical benefits may need to be recorded.
- What happens when remarks exceed the maximum allowed length? The system should either truncate or display a validation error.

## Requirements

### Functional Requirements

- **FR-001**: System MUST allow authorized staff users to create, view, edit, and deactivate benefit types.
- **FR-002**: System MUST enforce uniqueness of the benefit type name across all benefit type records.
- **FR-003**: System MUST require a benefit type name when creating or editing a benefit type.
- **FR-004**: System MUST display benefit types in a searchable, paginated list.
- **FR-005**: System MUST prevent permanent deletion of benefit types that are referenced by existing benefit records.
- **FR-006**: System MUST allow authorized staff users to record a benefit for a member with a benefit type, release date, optional benefit value, and optional remarks.
- **FR-007**: System MUST require a member, a benefit type, and a release date when recording a benefit.
- **FR-008**: System MUST validate that benefit value, if entered, is zero or greater.
- **FR-009**: System MUST allow authorized staff users to edit or delete existing benefit records.
- **FR-010**: System MUST display a member's benefit records in reverse chronological order (newest first) by release date.
- **FR-011**: System MUST display the total count of benefit records for a member on their profile.
- **FR-012**: System MUST calculate and display the total benefit value for a member when at least one benefit record has a benefit value entered.
- **FR-013**: System MUST display a friendly message "No benefits have been recorded for this member." when a member has no benefit records.
- **FR-014**: System MUST prevent benefit recording for soft-deleted or inactive members.
- **FR-015**: System MUST only allow active benefit types to be selected when recording a new benefit.
- **FR-016**: System MUST record the date and time when a benefit record was created or last updated, and which staff user performed the operation.

### Key Entities

- **Benefit Type**: Represents a category of benefit (e.g., "Medical Assistance", "Financial Aid", "Food Package"). Contains a unique name, optional description, and status (Active/Inactive). A benefit type may be referenced by zero or many benefit records.
- **Benefit Record**: Represents a single instance of a benefit received by a member. Belongs to one member and one benefit type. Contains an optional benefit value, a release date, and optional remarks. Tracks creation and update timestamps and the staff user who performed the operation.

## Success Criteria

### Measurable Outcomes

- **SC-001**: Staff can complete a benefit type creation (navigate → fill form → submit → confirmation) in under 1 minute.
- **SC-002**: Staff can record a benefit for a member (select member → select benefit type → enter details → submit → confirmation) in under 2 minutes.
- **SC-003**: The member profile Benefits tab loads and displays the benefit history within 2 seconds, regardless of the number of benefit records.
- **SC-004**: Benefit type search results return in under 2 seconds for any valid query.
- **SC-005**: 100% of validation rules (required fields, unique name, non-negative value, existing references) pass or fail correctly on first submission.
- **SC-006**: The system correctly prevents deactivation of all benefit types (at least one benefit type must remain active for recording).

## Assumptions

- The member management system from Phase 2 (006-member-management) is in place, providing member CRUD operations, search, and soft-delete functionality.
- The authentication and authorization system from Phase 1 (Sanctum auth) is in place; all benefits management operations require an authenticated staff user.
- Benefit value is a numeric (monetary) amount with up to two decimal places.
- Benefit types use a simple Active/Inactive status flag rather than a soft-delete mechanism.
- Pagination for benefit types defaults to 20 records per page, consistent with existing project conventions.
- The "Benefits" tab on the member profile is a new section added to the existing member profile page.
- Benefit records are permanently deleted when removed (no soft-delete for benefit records).
- At least one benefit type must remain active in the system at all times to ensure benefit recording can continue.
