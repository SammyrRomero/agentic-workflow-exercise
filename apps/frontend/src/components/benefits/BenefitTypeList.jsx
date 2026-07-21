export default function BenefitTypeList({ benefitTypes, loading, onEdit, onDeactivate }) {
  if (loading) {
    return (
      <div className="text-center py-4">
        <div className="spinner-border text-primary" role="status">
          <span className="visually-hidden">Loading...</span>
        </div>
      </div>
    )
  }

  if (!benefitTypes || benefitTypes.length === 0) {
    return (
      <div className="alert alert-info mb-0" role="alert">
        No benefit types found.
      </div>
    )
  }

  return (
    <div className="table-responsive">
      <table className="table table-hover mb-0">
        <thead>
          <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          {benefitTypes.map((bt) => (
            <tr key={bt.id}>
              <td>{bt.name}</td>
              <td>{bt.description || <span className="text-muted fst-italic">No description</span>}</td>
              <td>
                {bt.is_active ? (
                  <span className="badge bg-success">Active</span>
                ) : (
                  <span className="badge bg-secondary">Inactive</span>
                )}
              </td>
              <td>
                <button
                  className="btn btn-sm btn-outline-primary me-1"
                  onClick={() => onEdit(bt)}
                  aria-label={`Edit ${bt.name}`}
                >
                  Edit
                </button>
                {bt.is_active ? (
                  <button
                    className="btn btn-sm btn-outline-warning"
                    onClick={() => onDeactivate(bt)}
                    aria-label={`Deactivate ${bt.name}`}
                  >
                    Deactivate
                  </button>
                ) : (
                  <span className="text-muted small">Deactivated</span>
                )}
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  )
}
