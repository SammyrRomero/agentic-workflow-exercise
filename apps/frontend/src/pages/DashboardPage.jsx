import { useState, useEffect } from 'react'
import PageLayout from '../components/PageLayout'
import { useAuth } from '../context/useAuth'
import { getDashboardData } from '../services/dashboardService'
import StatCardGroup from '../components/dashboard/StatCardGroup'
import RecentActivityList from '../components/dashboard/RecentActivityList'
import QuickInfoPanel from '../components/dashboard/QuickInfoPanel'
import MonthlyChart from '../components/dashboard/MonthlyChart'
import QuickActions from '../components/dashboard/QuickActions'
import './DashboardPage.css'

export default function DashboardPage() {
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const { user } = useAuth()

  useEffect(() => {
    let cancelled = false

    async function fetchData() {
      try {
        setLoading(true)
        setError(null)
        const response = await getDashboardData()
        if (!cancelled) {
          setData(response.data.data)
        }
      } catch (err) {
        if (!cancelled) {
          setError(err.response?.data?.error || 'Failed to load dashboard data.')
        }
      } finally {
        if (!cancelled) {
          setLoading(false)
        }
      }
    }

    fetchData()

    return () => {
      cancelled = true
    }
  }, [])

  const renderPaymentItem = (p) => (
    <>
      <div>
        <div className="li-name">{p.member_name}</div>
        <div className="li-sub">{p.payment_month}/{p.payment_year} &middot; {new Date(p.recorded_at).toLocaleDateString()}</div>
      </div>
      <span className="li-amount-pos">&#8369;{parseFloat(p.amount).toLocaleString()}</span>
    </>
  )

  const renderBenefitItem = (b) => (
    <>
      <div>
        <div className="li-name">{b.member_name}</div>
        <div className="li-sub">{b.benefit_type_name} &middot; {b.release_date}</div>
      </div>
      {b.benefit_value !== null && (
        <span className="li-amount-neg">&#8369;{parseFloat(b.benefit_value).toLocaleString()}</span>
      )}
    </>
  )

  const renderMemberItem = (m) => (
    <div>
      <div className="li-name">{m.first_name} {m.last_name}</div>
      <div className="li-sub">{m.psca_number}</div>
      <span className="li-status">{m.status}</span>
    </div>
  )

  const renderBirthdayItem = (m) => (
    <div>
      <div className="li-name">{m.first_name} {m.last_name}</div>
      <div className="li-sub">{m.birthdate}</div>
    </div>
  )

  const renderUnpaidItem = (m) => (
    <div className="li-name">{m.first_name} {m.last_name}</div>
  )

  return (
    <PageLayout>
      <div className="page-head-row">
        <h2>Welcome, {user?.name || 'Administrator'}</h2>
      </div>
      <p style={{ color: 'var(--muted)', margin: '-16px 0 24px', fontSize: 14, textAlign: 'center' }}>
        {data?.association_name || 'Senior Citizens Association Management System'}
      </p>

      {loading && (
        <div className="loading-state">
          <div className="spinner" role="status"></div>
        </div>
      )}

      {error && (
        <div className="error-state">{error}</div>
      )}

      {data && (
        <>
          <QuickActions />

          <StatCardGroup stats={data.stats} />

          <div className="cols-grid">
            <RecentActivityList
              title="Recent Fee Payments"
              items={data.recent_payments.items}
              total={data.recent_payments.total}
              renderItem={renderPaymentItem}
              emptyMessage="No payments recorded."
            />
            <RecentActivityList
              title="Recently Released Benefits"
              items={data.recent_benefits.items}
              total={data.recent_benefits.total}
              renderItem={renderBenefitItem}
              emptyMessage="No benefits released."
            />
            <RecentActivityList
              title="Newly Registered Members"
              items={data.recent_members.items}
              total={data.recent_members.total}
              renderItem={renderMemberItem}
              emptyMessage="No members registered."
            />
          </div>

          <div className="quick-info-grid">
            <div className="panel">
              <QuickInfoPanel
                title="Birthdays This Month"
                items={data.birthdays}
                renderItem={renderBirthdayItem}
                emptyMessage="No birthdays this month."
              />
            </div>
            <div className="panel">
              <QuickInfoPanel
                title="Unpaid Membership Fees"
                items={data.unpaid_members}
                renderItem={renderUnpaidItem}
                emptyMessage="All members have paid for this month."
              />
            </div>
          </div>

          <div className="chart-grid">
            <div className="panel">
              <MonthlyChart
                title="Monthly Fee Collections"
                data={data.fee_chart}
                backgroundColor="rgba(25, 135, 84, 0.7)"
              />
            </div>
            <div className="panel">
              <MonthlyChart
                title="Monthly Benefits Released"
                data={data.benefit_chart}
                backgroundColor="rgba(220, 53, 69, 0.7)"
              />
            </div>
          </div>
        </>
      )}
    </PageLayout>
  )
}
