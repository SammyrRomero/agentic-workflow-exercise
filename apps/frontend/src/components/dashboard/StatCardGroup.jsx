import StatCard from './StatCard'

const statConfig = [
  { key: 'total_members', title: 'Total Members', variant: 'total_members' },
  { key: 'active_members', title: 'Active Members', variant: 'active_members' },
  { key: 'inactive_members', title: 'Inactive Members', variant: 'inactive_members' },
  { key: 'deceased_members', title: 'Deceased Members', variant: 'deceased_members' },
  { key: 'monthly_collections', title: 'Monthly Collections', variant: 'monthly_collections' },
]

export default function StatCardGroup({ stats }) {
  const formatCurrency = (val) => {
    const num = parseFloat(val)
    return isNaN(num) ? '0' : num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })
  }

  return (
    <>
      <div className="stat-grid">
        {statConfig.map((card) => (
          <StatCard
            key={card.key}
            title={card.title}
            value={stats?.[card.key] ?? 0}
            variant={card.variant}
          />
        ))}
      </div>

      <div className="yearly-grid">
        <div className="yearly-card yearly-collections">
          <div className="label">Yearly Collections</div>
          <div className="value">&#8369;{formatCurrency(stats?.yearly_collections ?? 0)}</div>
        </div>
        <div className="yearly-card yearly-benefits">
          <div className="label">Yearly Benefits Released</div>
          <div className="value">&#8369;{formatCurrency(stats?.yearly_benefits ?? 0)}</div>
        </div>
      </div>
    </>
  )
}
