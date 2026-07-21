import { useState } from 'react'
import TopNav from './TopNav'
import Sidebar from './Sidebar'

export default function PageLayout({ children }) {
  const [sidebarOpen, setSidebarOpen] = useState(false)

  return (
    <div className="dashboard-page">
      <TopNav onToggleSidebar={() => setSidebarOpen(!sidebarOpen)} />
      <div className="layout">
        <Sidebar show={sidebarOpen} onHide={() => setSidebarOpen(false)} />
        <div className="dashboard-main">
          {children}
        </div>
      </div>
    </div>
  )
}
