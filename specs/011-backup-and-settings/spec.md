# Feature Specification: Backup and Settings

**Created**: 2026-07-08

**Status**: Draft

## User Scenarios & Testing

### User Story 1 - Create Database Backup (Priority: P1)

An authorized administrator can create a manual backup of the database by navigating to the Backup & Settings section and clicking "Create Backup". The system prompts the administrator to choose a destination folder for the backup file. After selecting the destination, the system generates a backup file with a timestamped filename (format: `backup_YYYYMMDD_HHMMSS.csv`). The system displays a notification indicating whether the backup completed successfully or failed. If successful, the last backup date and time are updated and displayed.

**Why this priority**: Database backup is the primary disaster recovery mechanism — without it, all data could be irretrievably lost.

**Independent Test**: Can be tested by initiating a backup, selecting a destination folder, and verifying that a CSV file with a timestamped name is created in the chosen location with valid MySQL data.

**Acceptance Scenarios**:

1. **Given** the administrator is on the Backup & Settings page, **When** they click "Create Backup", **Then** a folder selection dialog prompts them to choose a destination.
2. **Given** the administrator has selected a destination folder, **When** the backup process completes, **Then** a CSV file named `backup_YYYYMMDD_HHMMSS.csv` exists in the chosen folder.
3. **Given** the backup process completes successfully, **When** the notification is displayed, **Then** a success message is shown indicating the backup was created successfully.
4. **Given** the backup process fails (e.g., disk full, permissions error), **When** the notification is displayed, **Then** an error message is shown describing the failure reason.
5. **Given** a successful backup has been created, **When** the administrator views the Backup & Settings page, **Then** the date and time of the last successful backup are displayed.
6. **Given** no backups have been created yet, **When** the administrator views the Backup & Settings page, **Then** "No backups have been created" is displayed as the last backup date and time.

---

### User Story 2 - Restore Database from Backup (Priority: P1)

An authorized administrator can restore the database from a previously created backup CSV file by selecting the "Restore" option, choosing a backup file, and confirming the restore action. The system validates that the selected file is a valid MySQL backup CSV before proceeding. After successful restoration, the system prompts the administrator to reload the application for changes to take effect.

**Why this priority**: Database restore is the critical recovery mechanism — it must work reliably to recover from data loss or corruption.

**Independent Test**: Can be tested by creating a backup, making a change to the database, then restoring from the backup and verifying the database returns to its backed-up state.

**Acceptance Scenarios**:

1. **Given** the administrator is on the Backup & Settings page, **When** they click "Restore Backup", **Then** a file selection dialog opens allowing them to choose a CSV backup file.
2. **Given** the administrator has selected a valid backup CSV file, **When** they initiate the restore, **Then** a confirmation dialog appears asking "Are you sure you want to restore the database from this backup? This will replace all existing data."
3. **Given** the administrator confirms the restore, **When** the process completes, **Then** the database contains the data from the backup file.
4. **Given** the administrator selects an invalid file (wrong format, corrupted, not a MySQL backup), **When** validation is performed, **Then** an error message "Invalid backup file. Please select a valid MySQL backup CSV file." is displayed and the restore does not proceed.
5. **Given** the restore completes successfully, **When** the process finishes, **Then** a success message is displayed and the administrator is prompted: "Restore completed successfully. Please reload the application for changes to take effect."
6. **Given** the restore fails, **When** the process finishes, **Then** an error message describing the failure is displayed.
7. **Given** the administrator sees the reload prompt after a successful restore, **When** they click "Reload", **Then** the application reloads with the restored data.

---

### User Story 3 - Change Administrator Password (Priority: P2)

An authorized administrator can change their password by navigating to the Account Settings section, entering their current password, entering a new password, and confirming the new password. The system validates the current password and ensures the new password and confirmation match before updating.

**Why this priority**: Password management is a standard security feature that supports account security best practices.

**Independent Test**: Can be tested by entering the correct current password and a new matching password, then verifying the password is updated by logging out and logging in with the new password.

**Acceptance Scenarios**:

1. **Given** the administrator is on the Account Settings section, **When** they enter the correct current password, a new password, and matching confirmation, **Then** the password is updated and a success message "Password updated successfully" is displayed.
2. **Given** the administrator enters an incorrect current password, **When** they submit the form, **Then** an error message "Current password is incorrect" is displayed and the password is not changed.
3. **Given** the administrator enters a new password and confirmation that do not match, **When** they submit the form, **Then** an error message "Password confirmation does not match" is displayed and the password is not changed.
4. **Given** the administrator submits the password change form, **When** the current password or new password fields are empty, **Then** a validation error is displayed indicating the required fields.

---

### User Story 4 - View System Information (Priority: P2)

An authorized administrator can view system information on the Backup & Settings page. The system information displays: System Name, System Version, Database Type (MySQL), Database File Location, Laravel Version, PHP Version, Application Environment, and Last Backup Date and Time.

**Why this priority**: System information supports troubleshooting and provides administrators with essential environment details.

**Independent Test**: Can be tested by navigating to the System Information section and verifying each displayed value matches the actual environment configuration.

**Acceptance Scenarios**:

1. **Given** the administrator navigates to the System Information section, **When** the page loads, **Then** the following fields are displayed with correct values: System Name, System Version, Database Type, Database File Location, Laravel Version, PHP Version, Application Environment, Last Backup Date and Time.
2. **Given** the administrator views the System Information, **When** they check the Database Type field, **Then** "MySQL" is displayed.
3. **Given** the administrator views the System Information, **When** they check the Last Backup field and no backup has been made, **Then** "No backups have been created" is displayed.

---

### User Story 5 - Update General Settings (Priority: P2)

An authorized administrator can update general system settings including Association Name, Association Address, Contact Number, Email Address (optional), Association Logo, Default Membership Fee, and Currency Symbol. Changes are saved and displayed immediately after update.

**Why this priority**: General settings define the organization's identity within the system and control default financial values.

**Independent Test**: Can be tested by updating each setting field, saving, and verifying the new values persist and display correctly on a page reload.

**Acceptance Scenarios**:

1. **Given** the administrator is on the General Settings section, **When** they update the Association Name field and save, **Then** the new name is persisted and displayed on subsequent page loads.
2. **Given** the administrator updates the Association Address, Contact Number, and Email Address, **When** they save, **Then** all three values are persisted and displayed.
3. **Given** the administrator uploads a new Association Logo image, **When** they save, **Then** the new logo is displayed in place of the old one.
4. **Given** the administrator updates the Default Membership Fee to a new amount, **When** they save, **Then** the new fee amount is persisted and used as the default for new memberships.
5. **Given** the administrator changes the Currency Symbol, **When** they save, **Then** the new symbol is displayed in all monetary values throughout the system.
6. **Given** the Email Address field is left empty, **When** the administrator saves, **Then** the settings are saved successfully without requiring an email address.
7. **Given** the administrator leaves required fields (Association Name, Association Address, Contact Number, Default Membership Fee) empty, **When** they attempt to save, **Then** validation errors are displayed for the empty required fields.

---

### Edge Cases

- What happens when a backup is initiated and another backup or restore is already running? The system displays a message "A backup or restore operation is already in progress. Please wait for it to complete." and does not start a new operation.
- What happens when the destination folder has insufficient disk space for the backup? The backup fails with an error message "Backup failed: Insufficient disk space in the selected destination folder."
- What happens when the selected backup file is corrupted or truncated? The validation step detects this and rejects the file with an appropriate error message.
- What happens when the database is empty during backup? An empty backup CSV is created with only headers, indicating no records exist.
- What happens when a user who is not an administrator tries to access Backup & Settings? The system redirects them or displays an "Access denied" message.
- What happens when an administrator tries to upload a non-image file as the Association Logo? The system rejects the file with a message "Please select a valid image file (JPG, PNG, or GIF)."
- What happens when the logo file exceeds the maximum allowed size? The system rejects the file with an appropriate size limit error message.

## Requirements

### Functional Requirements

#### Backup

- **FR-001**: System MUST provide a "Create Backup" action accessible only to administrators on the Backup & Settings page.
- **FR-002**: System MUST allow the administrator to choose a destination folder for the backup file via a folder selection dialog.
- **FR-003**: System MUST generate backup files with the filename format `backup_YYYYMMDD_HHMMSS.csv`.
- **FR-004**: System MUST enforce that only one backup or restore operation may run at a time.
- **FR-005**: System MUST notify the administrator whether the backup completed successfully or failed, with a descriptive message.
- **FR-006**: System MUST display the date and time of the last successful backup on the Backup & Settings page.
- **FR-007**: System MUST display "No backups have been created" when no backup has ever been performed.
- **FR-008**: System MUST NOT modify any existing database records during the backup process (read-only operation).

#### Restore

- **FR-009**: System MUST provide a "Restore Backup" action accessible only to administrators.
- **FR-010**: System MUST allow the administrator to select a previously created backup CSV file via a file selection dialog.
- **FR-011**: System MUST require explicit confirmation from the administrator before proceeding with a restore, including a warning that existing data will be replaced.
- **FR-012**: System MUST validate that the selected file is a valid MySQL backup CSV (correct format, expected headers, readable content).
- **FR-013**: System MUST reject invalid backup files with an error message and not proceed with the restore.
- **FR-014**: System MUST display a success message upon successful restore: "Restore completed successfully."
- **FR-015**: System MUST display an error message with details if the restore process fails.
- **FR-016**: System MUST prompt the administrator to reload or restart the application after a successful restore.

#### Account Settings

- **FR-017**: System MUST provide a password change form in the Account Settings section.
- **FR-018**: System MUST require the administrator to enter their current password before changing it.
- **FR-019**: System MUST validate that the current password is correct before allowing the change.
- **FR-020**: System MUST require the administrator to enter a new password and confirm it.
- **FR-021**: System MUST validate that the new password and confirmation match.
- **FR-022**: System MUST display a success message "Password updated successfully" after a successful password change.
- **FR-023**: System MUST display appropriate error messages for incorrect current password or mismatched confirmation.

#### System Information

- **FR-024**: System MUST display the following system information on the Backup & Settings page:
  - System Name
  - System Version
  - Database Type (MySQL)
  - Database File Location
  - Laravel Version
  - PHP Version
  - Application Environment
  - Last Backup Date and Time

#### General Settings

- **FR-025**: System MUST allow the administrator to update the Association Name.
- **FR-026**: System MUST allow the administrator to update the Association Address.
- **FR-027**: System MUST allow the administrator to update the Contact Number.
- **FR-028**: System MUST allow the administrator to update the Email Address (optional field).
- **FR-029**: System MUST allow the administrator to upload and update the Association Logo (image file, JPG/PNG/GIF formats).
- **FR-030**: System MUST allow the administrator to update the Default Membership Fee (numeric value).
- **FR-031**: System MUST allow the administrator to update the Currency Symbol (default: ₱).
- **FR-032**: System MUST validate that required fields (Association Name, Association Address, Contact Number, Default Membership Fee) are not empty before saving.

#### Authorization

- **FR-033**: System MUST restrict all Backup & Settings functionality to users with Administrator role only.
- **FR-034**: System MUST deny access to non-administrator users and display an appropriate message or redirect.

### Key Entities

- **Backup File**: A CSV file containing a snapshot of the database contents. Key attributes: filename (timestamped), file path, creation date/time, file size, status (success/failure).
- **Backup Record**: A system record tracking backup operations. Key attributes: backup ID, file path, filename, creation timestamp, file size, status, administrator who initiated the backup.
- **Restore Operation**: A system process that replaces the current database with data from a backup file. Key attributes: restore ID, source file, restore timestamp, status, administrator who initiated the restore.
- **System Setting**: A configuration key-value pair storing general settings. Key attributes: setting key, setting value, updated timestamp. Predefined keys: association_name, association_address, contact_number, email_address, association_logo, default_membership_fee, currency_symbol, system_name, system_version.
- **Administrator (existing)**: The user role authorized to perform all backup, restore, and settings operations.

## Success Criteria

### Measurable Outcomes

- **SC-001**: An administrator can create a database backup within 30 seconds for a database containing up to 10,000 member records and associated data.
- **SC-002**: A backup CSV file with a correct timestamped filename is created in the administrator-chosen destination folder every time a backup operation completes successfully.
- **SC-003**: An administrator can successfully restore a valid backup file, and the restored database exactly matches the backed-up data (verifiable by record count and spot-checking values).
- **SC-004**: Invalid backup files are rejected with a clear error message 100% of the time they are selected for restore.
- **SC-005**: An administrator can change their password and verify the new password works by logging in with it immediately after the change.
- **SC-006**: General settings changes (all fields) persist after page reload and are displayed correctly 100% of the time.
- **SC-007**: System Information displays all 8 required fields with accurate values matching the actual environment (verifiable by comparing displayed values to known configuration).
- **SC-008**: Non-administrator users cannot access the Backup & Settings page or any of its functions.
- **SC-009**: Concurrent backup/restore operations are prevented — attempting to start a second operation while one is running shows a blocking message.

## Assumptions

- The database type is MySQL (as specified).
- Backup generates a CSV file that can be used to fully restore the database — the CSV format is human-readable and portable.
- The Association Logo is stored as a file on the server (or in storage), referenced by the system settings.
- General settings are stored as key-value pairs in the database (or configuration store), accessible across the application.
- System version is a fixed value defined in the application configuration.
- The "administrator" role is distinct from regular user roles, and the system already supports role-based access control.
- File selection dialogs use the browser's native file/folder picker capabilities.
- The application runs in a server environment where PHP and Laravel version information is programmatically accessible.
- The backup CSV includes all tables necessary for a complete database restore.
- Reloading/restarting the application after a restore means refreshing the browser page.
