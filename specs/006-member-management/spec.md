# Feature Specification: Member Management

**Created**: 2026-07-05

**Status**: Draft

## User Scenarios & Testing

### User Story 1 - Create New Member (Priority: P1)

An authorized staff user can register a new senior citizen member into the system by filling out a member registration form with all required personal information.

**Why this priority**: Creating members is the foundational operation — without member records, all other CRUD operations have no data to act upon.

**Independent Test**: Can be tested by submitting a valid member registration form and verifying the member record is persisted and retrievable.

**Acceptance Scenarios**:

1. **Given** an authorized staff user, **When** they navigate to the member creation page and submit a complete registration form with valid data, **Then** the member record is created successfully and a confirmation is displayed.
2. **Given** an authorized staff user, **When** they submit the form without required fields (first_name, last_name, birthdate, gender), **Then** validation errors are shown for each missing required field.
3. **Given** an authorized staff user, **When** they submit the form with a member_number that already exists, **Then** a duplicate error is displayed and the record is not created.
4. **Given** an authorized staff user, **When** they cancel or navigate away from the creation form, **Then** no member record is created.

---

### User Story 2 - Edit Existing Member (Priority: P1)

An authorized staff user can update a senior citizen member's personal information to correct errors or reflect changes.

**Why this priority**: Member information may change over time (address, contact number, civil status) and must be kept current.

**Independent Test**: Can be tested by retrieving an existing member record, modifying fields, and verifying the changes are persisted.

**Acceptance Scenarios**:

1. **Given** an authorized staff user viewing a member profile, **When** they choose to edit and submit updated valid information, **Then** the member record is updated and a success confirmation is shown.
2. **Given** an authorized staff user editing a member, **When** they clear a required field and submit, **Then** a validation error is displayed and the record is not updated.
3. **Given** an authorized staff user editing a member, **When** they change the member_number to one that already exists, **Then** a duplicate error is displayed and the record is not updated.
4. **Given** an authorized staff user, **When** they cancel the edit operation, **Then** the member record remains unchanged.

---

### User Story 3 - Soft Delete Member (Priority: P1)

An authorized staff user can soft-delete a senior citizen member record, removing it from active listings while preserving the data for future reference.

**Why this priority**: Soft deletion prevents accidental data loss and allows data recovery while keeping the active member list clean.

**Independent Test**: Can be tested by soft-deleting a member and verifying they no longer appear in active searches but their record still exists in the database.

**Acceptance Scenarios**:

1. **Given** an authorized staff user viewing a member profile, **When** they choose to delete the member and confirm the action, **Then** the member is soft-deleted and removed from active listings.
2. **Given** a soft-deleted member record, **When** a staff user searches for active members, **Then** the deleted member is not included in results.
3. **Given** a soft-deleted member record, **When** the deletion is reversed (restore), **Then** the member reappears in active listings.
4. **Given** an authorized staff user, **When** they attempt to delete a member without confirming, **Then** the member record is not deleted.

---

### User Story 4 - View Member Profile (Priority: P1)

An authorized staff user can view the complete profile of a senior citizen member, including all personal details and their computed age.

**Why this priority**: Staff need to review full member information for verification, reporting, and service delivery purposes.

**Independent Test**: Can be tested by navigating to a member's profile page and verifying all fields are displayed, including the automatically computed age.

**Acceptance Scenarios**:

1. **Given** an authorized staff user, **When** they search for a member and click to view their profile, **Then** all member fields are displayed, including the computed age.
2. **Given** a member profile page, **When** the page loads, **Then** the age is calculated automatically from the birthdate and displayed.
3. **Given** a soft-deleted member, **When** a staff user with appropriate permissions views their profile directly, **Then** the profile is displayed with an indication that the member is inactive.

---

### User Story 5 - Search Members (Priority: P1)

An authorized staff user can search for senior citizen members by member number or name to quickly locate a specific record.

**Why this priority**: Efficient search is essential for daily operations — staff must find members quickly without browsing through all records.

**Independent Test**: Can be tested by entering search terms and verifying that only matching members are returned.

**Acceptance Scenarios**:

1. **Given** an authorized staff user on the member list page, **When** they enter a partial or full member number, **Then** matching members are displayed.
2. **Given** an authorized staff user on the member list page, **When** they enter a partial or full first name, last name, or combination, **Then** matching members are displayed.
3. **Given** an authorized staff user on the member list page, **When** they enter a search term that matches no members, **Then** a "no results" message is displayed.
4. **Given** an authorized staff user searching members, **When** they clear the search field, **Then** the full paginated member list is restored.

---

### User Story 6 - Paginated Member List (Priority: P1)

An authorized staff user can browse the member list with pagination, allowing them to navigate through members in manageable page sizes.

**Why this priority**: Pagination ensures the system remains performant and usable as the member count grows.

**Independent Test**: Can be tested by browsing the member list across multiple pages and verifying the correct subset of members is displayed per page.

**Acceptance Scenarios**:

1. **Given** an authorized staff user on the member list page, **When** the member count exceeds the page size, **Then** pagination controls are displayed.
2. **Given** the paginated member list, **When** the user clicks "next page", **Then** the next set of members is displayed.
3. **Given** the paginated member list, **When** the user clicks a specific page number, **Then** that page's members are displayed.
4. **Given** the paginated member list with search active, **When** the user navigates between pages, **Then** the search filter is preserved across pages.

---

### Edge Cases

- What happens when a user submits a birthdate that would make the member over 150 years old? The system should reject such dates as invalid.
- What happens when the member_number exceeds the maximum allowed length? A validation error should be displayed.
- What happens when concurrent users attempt to edit the same member record? Last write wins with appropriate user notification.
- What happens when a search term contains special characters or SQL injection attempts? Input is sanitized and treated as a plain text search.
- What happens when a member record is soft-deleted but has associated dependent data (e.g., attendance records)? Deletion is allowed; dependent records remain intact with the member marked as inactive.
- What happens when a user tries to create a member with a birthdate in the future? The system should reject future dates.

## Requirements

### Functional Requirements

- **FR-001**: System MUST allow authorized staff users to create a new senior citizen member record with all specified fields.
- **FR-002**: System MUST validate that required fields (first_name, last_name, birthdate, gender) are present before creating a member record.
- **FR-003**: System MUST enforce uniqueness of the member_number field across all member records.
- **FR-004**: System MUST allow authorized staff users to update any editable field of an existing member record.
- **FR-005**: System MUST allow authorized staff users to soft-delete a member record, removing it from active listings while preserving the data.
- **FR-006**: System MUST provide a method to restore a soft-deleted member record.
- **FR-007**: System MUST compute and display the member's age automatically from their birthdate.
- **FR-008**: System MUST allow search by member_number (exact or partial match) and by name (partial match on first_name, last_name, or both).
- **FR-009**: System MUST display the member list with pagination when the record count exceeds the configured page size.
- **FR-010**: System MUST preserve active search filters when navigating between pages of paginated results.
- **FR-011**: System MUST reject birthdates that are in the future or indicate an age over 150 years.
- **FR-012**: System MUST sanitize search input to prevent injection attacks.
- **FR-013**: System MUST display appropriate success messages after create, update, and restore operations.
- **FR-014**: System MUST display appropriate confirmation prompts before destructive operations (delete).

### Key Entities

- **Member**: Represents a registered senior citizen. Contains personal information including member_number, name components, birthdate, gender, civil_status, address, contact_number, date_registered, status, and a soft-delete flag. The age attribute is computed from birthdate and is never stored directly.

## Success Criteria

### Measurable Outcomes

- **SC-001**: Authorized staff can complete a member registration (form fill → submit → confirmation) in under 2 minutes.
- **SC-002**: Search results for any valid query return in under 2 seconds regardless of total member count.
- **SC-003**: Paginated member list pages load and display in under 1 second for page sizes up to 50 records.
- **SC-004**: Soft-delete operations complete and update the visible list within 2 seconds.
- **SC-005**: 100% of validation rules (required fields, unique member_number, valid birthdate) pass or fail correctly on first submission.
- **SC-006**: Staff users can find any member record within 3 search attempts using member number or name.

## Assumptions

- The project uses the existing database (MySQL for development, SQLite for test isolation) as established in the foundation scaffold.
- The authentication and authorization system from Phase 1 (Sanctum auth) is in place; all member management operations require an authenticated staff user.
- Page size for pagination defaults to 20 records per page, configurable as needed.
- The member_number is a human-readable identifier (not an auto-increment ID), assigned by the registering staff member.
- Soft deletion uses a boolean flag or timestamp column to mark records as inactive without removing them from the database.
- The `status` field indicates the member's current standing (e.g., active, inactive, suspended) and is independent of the soft-delete mechanism.
- The `date_registered` field defaults to the current date and time when the record is created.
- All member management operations are accessed via a web interface (no API-only or CLI access for this feature).
