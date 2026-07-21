import { useState } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout'
import BackupSection from '../components/settings/BackupSection'
import RestoreSection from '../components/settings/RestoreSection'
import AccountSettings from '../components/settings/AccountSettings'
import SystemInfo from '../components/settings/SystemInfo'
import GeneralSettings from '../components/settings/GeneralSettings'

const TABS = [
  { key: 'backup', label: 'Backup' },
  { key: 'restore', label: 'Restore' },
  { key: 'account', label: 'Account Settings' },
  { key: 'system', label: 'System Information' },
  { key: 'general', label: 'General Settings' },
]

export default function SettingsPage() {
  const [activeTab, setActiveTab] = useState('backup')

  return (
    <PageLayout>
      <div className="page-head-row">
        <h2>Backup & Settings</h2>
        <Link to="/dashboard" className="back-link">
          Back to Dashboard
        </Link>
      </div>

      <ul className="nav nav-tabs" role="tablist">
        {TABS.map((tab) => (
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
        {activeTab === 'backup' && <BackupSection />}
        {activeTab === 'restore' && <RestoreSection />}
        {activeTab === 'account' && <AccountSettings />}
        {activeTab === 'system' && <SystemInfo />}
        {activeTab === 'general' && <GeneralSettings />}
      </div>
    </PageLayout>
  )
}
