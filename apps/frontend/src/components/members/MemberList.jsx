import { Link } from 'react-router-dom'

export default function MemberList({ members, loading, onDelete }) {
  if (loading) {
    return (
      <div className="text-center py-5">
        <div className="spinner-border text-primary" role="status">
          <span className="visually-hidden">Loading...</span>
        </div>
      </div>
    )
  }

  if (!members || members.length === 0) {
    return (
      <div className="text-center py-5">
        <p className="text-muted mb-0">No members found.</p>
      </div>
    )
  }

  return (
    <div className="table-responsive">
      <table className="table table-hover align-middle">
        <thead className="table-light">
          <tr>
            <th>PSCA #</th>
            <th>OSCA #</th>
            <th>PhilSys #</th>
            <th>RRN</th>
            <th>Full Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          {members.map((member) => (
            <tr key={member.id}>
              <td>
                <Link to={`/members/${member.id}`} className="text-decoration-none">
                  {member.psca_number}
                </Link>
              </td>
              <td>{member.osca_number || '—'}</td>
              <td>{member.philsys_number || '—'}</td>
              <td>{member.rrn || '—'}</td>
              <td>
                {member.first_name}
                {member.middle_name ? ` ${member.middle_name}` : ''} {member.last_name}
              </td>
              <td>{member.age}</td>
              <td>{member.gender}</td>
              <td>
                <span
                  className={`badge ${
                    member.status === 'active'
                      ? 'bg-success'
                      : member.status === 'inactive'
                        ? 'bg-warning text-dark'
                        : 'bg-danger'
                  }`}
                >
                  {member.status}
                </span>
              </td>
              <td>
                <div className="d-flex gap-1">
                  <Link
                    to={`/members/${member.id}`}
                    className="btn btn-sm btn-outline-primary"
                  >
                    View
                  </Link>
                  <Link
                    to={`/members/${member.id}/edit`}
                    className="btn btn-sm btn-outline-secondary"
                  >
                    Edit
                  </Link>
                  <button
                    className="btn btn-sm btn-outline-danger"
                    onClick={() => onDelete(member)}
                  >
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  )
}
