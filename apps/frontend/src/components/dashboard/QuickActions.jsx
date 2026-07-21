import { Link } from 'react-router-dom'

const actions = [
  { label: 'Add New Member', path: '/members/create', qaClass: 'qa-1' },
  { label: 'Record Membership Fee', path: '/payments', qaClass: 'qa-2' },
  { label: 'Record Benefit', path: '/benefits', qaClass: 'qa-3' },
  { label: 'View Members', path: '/members', qaClass: 'qa-4' },
]

export default function QuickActions() {
  return (
    <div className="panel quick-actions">
      <h2>Quick Actions</h2>
      <div className="qa-grid">
        {actions.map((action) => (
          <Link
            key={action.path}
            to={action.path}
            className={`qa-btn ${action.qaClass}`}
          >
            {action.label}
          </Link>
        ))}
      </div>
    </div>
  )
}
