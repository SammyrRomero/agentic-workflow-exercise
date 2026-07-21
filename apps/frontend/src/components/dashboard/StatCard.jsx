const cardStyles = {
  total_members: 'stat-total',
  active_members: 'stat-active',
  inactive_members: 'stat-inactive',
  deceased_members: 'stat-deceased',
  monthly_collections: 'stat-collections',
}

export default function StatCard({ title, value, variant = '' }) {
  const styleClass = cardStyles[variant] || 'stat-total'

  return (
    <div className={`stat-card ${styleClass}`}>
      <div className="label">{title}</div>
      <div className="value">{value}</div>
    </div>
  )
}
