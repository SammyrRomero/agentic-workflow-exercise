# Research: Member Management

## Technical Decisions

### Age Computation Strategy
- **Decision**: Compute age at query time from birthdate using a Laravel accessor (attribute casting) + database-level computed column
- **Rationale**: Age is inherently time-dependent — storing it would require nightly cron jobs to keep it current. Computing on read ensures accuracy, zero maintenance overhead, and no stale data. A Laravel `age` accessor on the Member model returns `Carbon::parse($this->birthdate)->age`.
- **Alternatives considered**: 
  - Stored computed column: Unnecessary complexity for a simple calculation; breaks if someone modifies the DB directly
  - Cron-based daily refresh: Over-engineered for a simple derived value; introduces sync lag

### Soft Delete Implementation
- **Decision**: Use Laravel's built-in `SoftDeletes` trait on the Member model with a `deleted_at` nullable timestamp column
- **Rationale**: Laravel's SoftDeletes is the standard, documented approach in the framework. It automatically scopes queries to exclude soft-deleted records, provides `withTrashed()` and `onlyTrashed()` scope methods, and integrates with route model binding via `->withTrashed()`.
- **Alternatives considered**: 
  - Custom `is_deleted` boolean flag: Would require manually scoping all queries, no built-in restore support
  - Hard delete: Violates the feature requirement for soft delete

### Search Implementation
- **Decision**: Use Laravel Eloquent `where` + `orWhere` with `LIKE` clauses on `psca_number`, `osca_number`, `first_name`, and `last_name` columns. Apply via a scope on the Member model. Input sanitized via FormRequest validation.
- **Rationale**: SQL `LIKE` is the simplest effective approach for partial text search at this scale (thousands of records). No external search engine (Elasticsearch, Meilisearch) needed. Database indexes on searchable columns ensure performance.
- **Alternatives considered**: 
  - Full-text search indexes: Overkill for simple prefix/substring matching; adds MySQL-specific syntax
  - Meilisearch/Elasticsearch: Unnecessary external dependency for this data volume
  - Scout/Laravel Scout: Would need configuration and model setup, not justified for simple LIKE search

### Pagination Strategy
- **Decision**: Use Laravel's built-in `paginate()` method for server-side pagination. Default page size: 15 records. Frontend sends `page` and `per_page` query params.
- **Rationale**: Laravel's paginator is the standard framework approach, returns pagination metadata (current_page, last_page, per_page, total, links) out of the box. Server-side pagination avoids loading all records into memory and is required by the constitution for database-backed datasets.
- **Alternatives considered**: 
  - Cursor pagination: Better for infinite scroll, more complex API contract, not needed for numbered page navigation
  - Client-side pagination: Constitution mandates server-side for database-backed lists

### Member Number Strategy
- **Decision**: `psca_number` is a human-readable string field (varchar), user-provided at creation time. Uniqueness validated via database unique constraint + FormRequest validation rule. `osca_number` is an optional secondary identifier with the same uniqueness constraint.
- **Rationale**: Member numbers are typically assigned by administrative staff following organizational conventions (e.g., "MEM-2024-0001"). Allowing manual entry gives flexibility while the unique constraint prevents duplicates.

### Frontend Pattern for Member Forms
- **Decision**: Build `MemberForm` as a controlled React component shared between Create and Edit pages. Form state managed locally with `useState`. Validation errors from the API displayed inline next to fields.
- **Rationale**: DRY pattern — create and edit forms share the same structure except for initial values and the submit endpoint. Follows existing React patterns in the project (LoginPage uses `useState` for form state).

### OSCA Date Issued Conditional Validation
- **Decision**: Use Laravel's `prohibited_unless:osca_number,!null` rule to ensure `osca_date_issued` can only be provided when `osca_number` is present. Combined with `after_or_equal:1900-01-01` and `before_or_equal:today`.
- **Rationale**: The business rule requires that an OSCA date can only be entered if an OSCA number exists. Laravel's built-in `prohibited_unless` rule handles this cleanly without custom validation logic.
- **Alternatives considered**:
  - Custom validator: Unnecessary — Laravel's built-in rule handles the case perfectly
  - Conditional validation in controller: Would mix validation logic outside FormRequest

### Sort Strategy
- **Decision**: Accept `sort_by` and `sort_order` query parameters in the GET /api/members endpoint. Supported `sort_by` values: `name` (maps to `last_name`), `psca_number`, `date_registered`. Default: `date_registered desc`.
- **Rationale**: Server-side sorting is required for consistent pagination results and follows the existing pagination architecture. The `name` -> `last_name` mapping provides a sensible default for name-based sorting.
- **Alternatives considered**:
  - Client-side sorting: Not viable with server-side pagination — only visible records would be sorted
  - Multiple sort columns: Overengineered for the current requirements

### API Contract Pattern
- **Decision**: Follow existing JSON envelope pattern: `{ success: bool, data: mixed, error: ?string }`. Member CRUD endpoints use RESTful resource naming: `GET/POST /api/members`, `GET/PUT/DELETE /api/members/{id}`.
- **Rationale**: Consistent with the existing AuthController API pattern. Sanctum auth middleware protects all endpoints.

### Route Model Binding
- **Decision**: Use explicit route model binding with `Member` model. For soft-delete restore, use `->withTrashed()` in the route definition.
- **Rationale**: Laravel best practice. Follows constitution requirement for Route Model Binding. Cleaner controller code than manual `Member::findOrFail()` calls.
