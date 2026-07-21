import { Link } from 'react-router-dom'

export default function MemberProfile({ member, onDelete, onRestore }) {
  return (
    <div className="card">
      <div className="card-header d-flex justify-content-between align-items-center">
        <h4 className="mb-0">Member Profile</h4>
        {member.deleted_at && (
          <span className="badge bg-secondary">Soft Deleted</span>
        )}
      </div>
      <div className="card-body">
        <div className="row g-3">
          <div className="col-md-6">
            <dl className="row mb-0">
              <dt className="col-sm-4 text-muted">PSCA Number</dt>
              <dd className="col-sm-8">{member.psca_number}</dd>

              <dt className="col-sm-4 text-muted">OSCA Number</dt>
              <dd className="col-sm-8">{member.osca_number || '—'}</dd>

              <dt className="col-sm-4 text-muted">OSCA Date Issued</dt>
              <dd className="col-sm-8">{member.osca_date_issued || '—'}</dd>

              <dt className="col-sm-4 text-muted">PhilSys Number</dt>
              <dd className="col-sm-8">{member.philsys_number || '—'}</dd>

              <dt className="col-sm-4 text-muted">RRN</dt>
              <dd className="col-sm-8">{member.rrn || '—'}</dd>

              <dt className="col-sm-4 text-muted">First Name</dt>
              <dd className="col-sm-8">{member.first_name}</dd>

              <dt className="col-sm-4 text-muted">Middle Name</dt>
              <dd className="col-sm-8">{member.middle_name || '—'}</dd>

              <dt className="col-sm-4 text-muted">Last Name</dt>
              <dd className="col-sm-8">{member.last_name}</dd>

              <dt className="col-sm-4 text-muted">Birthdate</dt>
              <dd className="col-sm-8">{member.birthdate}</dd>

              <dt className="col-sm-4 text-muted">Age</dt>
              <dd className="col-sm-8"><strong>{member.age}</strong> years old</dd>
            </dl>
          </div>

          <div className="col-md-6">
            <dl className="row mb-0">
              <dt className="col-sm-4 text-muted">Gender</dt>
              <dd className="col-sm-8">{member.gender}</dd>

              <dt className="col-sm-4 text-muted">Civil Status</dt>
              <dd className="col-sm-8">{member.civil_status || '—'}</dd>

              <dt className="col-sm-4 text-muted">Contact Number</dt>
              <dd className="col-sm-8">{member.contact_number || '—'}</dd>

              <dt className="col-sm-4 text-muted">Address</dt>
              <dd className="col-sm-8">{member.address || '—'}</dd>

              <dt className="col-sm-4 text-muted">Date Registered</dt>
              <dd className="col-sm-8">{new Date(member.date_registered).toLocaleDateString()}</dd>

              <dt className="col-sm-4 text-muted">Status</dt>
              <dd className="col-sm-8">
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
              </dd>
            </dl>
          </div>
        </div>
      </div>
      <div className="card-footer d-flex gap-2">
        {!member.deleted_at ? (
          <>
            <Link to={`/members/${member.id}/edit`} className="btn btn-primary">
              Edit
            </Link>
            <button className="btn btn-danger" onClick={() => onDelete(member)}>
              Delete
            </button>
          </>
        ) : (
          <button className="btn btn-warning" onClick={() => onRestore(member.id)}>
            Restore
          </button>
        )}
        <Link to="/dashboard" className="btn btn-outline-secondary">
          Back to Dashboard
        </Link>
        <Link to="/members" className="btn btn-secondary">
          Back to List
        </Link>
      </div>
    </div>
  )
}
