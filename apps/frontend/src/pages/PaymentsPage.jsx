import { useState } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout'
import PaymentForm from '../components/payments/PaymentForm'
import PaymentHistory from '../components/payments/PaymentHistory'
import OutstandingMonths from '../components/payments/OutstandingMonths'
import PaymentFilters from '../components/payments/PaymentFilters'

export default function PaymentsPage() {
  const [activeTab, setActiveTab] = useState('record')
  const [refreshKey, setRefreshKey] = useState(0)

  const handlePaymentSuccess = () => {
    setRefreshKey((k) => k + 1)
  }

  const tabs = [
    { key: 'record', label: 'Record Payment' },
    { key: 'history', label: 'Payment History' },
    { key: 'outstanding', label: 'Outstanding Months' },
    { key: 'search', label: 'Search Payments' },
  ]

  return (
    <PageLayout>
      <div className="page-head-row">
        <h2>Membership Fee Payments</h2>
        <Link to="/dashboard" className="back-link">
          Back to Dashboard
        </Link>
      </div>

      <ul className="nav nav-tabs" role="tablist">
        {tabs.map((tab) => (
          <li className="nav-item" key={tab.key} role="presentation">
            <button
              className={`nav-link${activeTab === tab.key ? ' active' : ''}`}
              onClick={() => setActiveTab(tab.key)}
              role="tab"
              aria-selected={activeTab === tab.key}
            >
              {tab.label}
            </button>
          </li>
        ))}
      </ul>

      <div className="panel">
        {activeTab === 'record' && <PaymentForm onSuccess={handlePaymentSuccess} />}
        {activeTab === 'history' && <PaymentHistory key={refreshKey} />}
        {activeTab === 'outstanding' && <OutstandingMonths key={refreshKey} />}
        {activeTab === 'search' && <PaymentFilters />}
      </div>
    </PageLayout>
  )
}
