const REPORT_OPTIONS = [
  {
    category: 'Member Reports',
    reports: [
      { value: 'member-list', label: 'Complete Member List' },
      { value: 'active-members', label: 'Active Members' },
      { value: 'inactive-members', label: 'Inactive Members' },
      { value: 'deceased-members', label: 'Deceased Members' },
      { value: 'birthdays', label: 'Members with Birthdays this Month' },
    ],
  },
  {
    category: 'Membership Fee Reports',
    reports: [
      { value: 'monthly-collection', label: 'Monthly Membership Fee Collection' },
      { value: 'payment-history', label: 'Payment History by Member' },
      { value: 'unpaid-fees', label: 'Members with Unpaid Membership Fees' },
      { value: 'summary-month', label: 'Collection Summary by Month' },
      { value: 'summary-year', label: 'Collection Summary by Year' },
    ],
  },
  {
    category: 'Benefits Reports',
    reports: [
      { value: 'benefits-released', label: 'Benefits Released' },
      { value: 'benefit-history', label: 'Benefits History by Member' },
      { value: 'summary-type', label: 'Benefits Summary by Benefit Type' },
      { value: 'benefits-date-range', label: 'Benefits Released by Date Range' },
    ],
  },
]

export default function ReportSelector({ value, onChange }) {
  return (
    <div className="mb-3">
      <label htmlFor="report-select" className="form-label fw-semibold">
        Select Report
      </label>
      <select
        id="report-select"
        className="form-select"
        value={value}
        onChange={(e) => onChange(e.target.value)}
        aria-label="Select a report type"
      >
        <option value="">-- Choose a report --</option>
        {REPORT_OPTIONS.map((group) => (
          <optgroup label={group.category} key={group.category}>
            {group.reports.map((r) => (
              <option key={r.value} value={r.value}>
                {r.label}
              </option>
            ))}
          </optgroup>
        ))}
      </select>
    </div>
  )
}

export { REPORT_OPTIONS }
