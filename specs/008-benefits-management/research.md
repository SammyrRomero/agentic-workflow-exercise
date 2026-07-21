# Research: Benefits Management

## Technical Decisions

### Benefit Type Deactivation vs Deletion
- **Decision**: Use a simple `is_active` boolean flag on the Benefit Type model. When a benefit type is referenced by any benefit record, the system prevents hard deletion and instead toggles the flag to `false`. The flag is checked when selecting benefit types for new benefit records (only active types shown).
- **Rationale**: Boolean flag is the simplest approach that satisfies the requirement "cannot be permanently deleted if referenced by benefit records." No soft-delete complexity needed — benefit types are not user data and don't need restore functionality.
- **Alternatives considered**:
  - Laravel `SoftDeletes` trait: Over-engineered — benefit types don't need restore/trash functionality
  - Hard delete with foreign key constraint: Would fail with SQL error when referenced; less user-friendly

### Benefit Record Deletion
- **Decision**: Benefit records support hard (permanent) deletion. No soft-delete needed — benefit records are operational data that can be corrected by authorized staff.
- **Rationale**: Spec states "delete benefit records" without soft-delete requirements. Hard delete is simpler and consistent with the Payment model (007) which also hard-deletes.
- **Alternatives considered**: SoftDeletes: Unnecessary for this use case; adds query complexity

### Benefit Value Storage
- **Decision**: Store `benefit_value` as `decimal(10,2)`, nullable. This supports monetary amounts up to $99,999,999.99 with two decimal places.
- **Rationale**: Benefit value is optional per the spec. Decimal type is appropriate for monetary/quantity values. Nullable allows distinguishing between "no value entered" and "zero value."
- **Alternatives considered**:
  - Integer (cents): Would require frontend conversion, less intuitive
  - Float: Imprecise for monetary values
  - String: Would require parsing, validation complexity

### Chronological Display Order
- **Decision**: Order benefit records by `release_date DESC` (newest first) using Eloquent `orderBy()`. Secondary sort by `created_at DESC` for same-date records.
- **Rationale**: SQL-level ordering is efficient and matches the spec requirement. Secondary sort ensures deterministic ordering when multiple benefits have the same release date.

### Total Value Calculation
- **Decision**: Compute total benefit value in the repository layer using Eloquent aggregation: `Benefit::where('member_id', $id)->whereNotNull('benefit_value')->sum('benefit_value')`. Only records with a non-null benefit_value contribute to the total.
- **Rationale**: Database-level aggregation is efficient — no need to load all records into PHP. The `whereNotNull` clause ensures only records with an entered value contribute, matching the spec: "Display the total value of benefits received only when Benefit Value is provided."

### Frontend Benefits Tab on Member Profile
- **Decision**: Add a Benefits tab to `MemberProfilePage.jsx` using Bootstrap nav-tabs pattern (same as `PaymentsPage.jsx`). The tab renders a `<MemberBenefits>` component that fetches `GET /api/members/{id}/benefits` and displays the history or the "no benefits" message.
- **Rationale**: Consistent with the existing tab pattern used in the codebase. Keeps the member profile as the single source of truth for member-related data, with each concern in its own tab.

### Benefit Type Search
- **Decision**: Server-side search using `LIKE` on `name` column via an Eloquent scope. Paginated results.
- **Rationale**: Simple and effective for the expected small number of benefit types (dozens, not thousands). Same pattern as Member Management search.

### Route Structure for Benefits
- **Decision**:
  - Benefit Types: `/api/benefit-types` (top-level resource, independent of members)
  - Benefit Records: `/api/members/{member}/benefits` (nested under members, as benefits belong to a member)
- **Rationale**: RESTful nesting reflects the ownership relationship (benefits belong to members), consistent with the existing `members/{member}/payments` pattern from Payment Management (007).

### Frontend Page Structure
- **Decision**: Single `BenefitsPage.jsx` with tabs for Benefit Type management, similar to `PaymentsPage.jsx`. Benefit recording happens from the Member Profile tab. A separate Benefits nav item in the sidebar links to the Benefit Types management page.
- **Rationale**: Benefit type management is an admin function best served by a dedicated page. Benefit recording and viewing are member-specific, best accessed from the member profile.
