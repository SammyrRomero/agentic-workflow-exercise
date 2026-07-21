import { useState, useEffect } from 'react'
import { useAuth } from '../context/useAuth'
import { getSettings } from '../services/settingsService'

export default function TopNav({ onToggleSidebar }) {
  const { user, logout } = useAuth()
  const [assocName, setAssocName] = useState('Senior Citizens Association')

  useEffect(() => {
    getSettings().then((res) => {
      const name = res.data.data.settings?.general?.association_name
      if (name) setAssocName(name)
    }).catch(() => {})
  }, [])

  return (
    <div className="topbar">
      <div className="brand">
        <span className="dot"></span>
        {assocName}
      </div>
      <div className="right">
        <span className="admin">{user?.name || 'Administrator'}</span>
        <button className="logout-btn" onClick={logout}>Logout</button>
      </div>
    </div>
  )
}
