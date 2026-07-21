import { render, screen, waitFor } from '@testing-library/react'
import { MemoryRouter } from 'react-router-dom'
import { describe, it, expect, vi } from 'vitest'
import SettingsPage from './SettingsPage'

vi.mock('../services/settingsService', () => ({
  getBackups: vi.fn().mockResolvedValue({ data: { data: { backups: [], last_backup_at: null } } }),
  getSettings: vi.fn().mockResolvedValue({ data: { data: { settings: { general: {}, payment: {}, system: {} } } } }),
  getSystemInfo: vi.fn().mockResolvedValue({ data: { data: { system_name: 'Test' } } }),
}))

vi.mock('../context/useAuth', () => ({
  useAuth: () => ({
    user: { name: 'Admin User', role: 'admin' },
    isAuthenticated: true,
    loading: false,
  }),
}))

describe('SettingsPage', () => {
  it('renders the page title', () => {
    render(
      <MemoryRouter>
        <SettingsPage />
      </MemoryRouter>,
    )
    expect(screen.getByText('Backup & Settings')).toBeInTheDocument()
  })

  it('renders all tab buttons', () => {
    render(
      <MemoryRouter>
        <SettingsPage />
      </MemoryRouter>,
    )
    expect(screen.getByText('Backup')).toBeInTheDocument()
    expect(screen.getByText('Restore')).toBeInTheDocument()
    expect(screen.getByText('Account Settings')).toBeInTheDocument()
    expect(screen.getByText('System Information')).toBeInTheDocument()
    expect(screen.getByText('General Settings')).toBeInTheDocument()
  })

  it('shows backup section by default', async () => {
    render(
      <MemoryRouter>
        <SettingsPage />
      </MemoryRouter>,
    )
    await waitFor(() => {
      expect(screen.getByText('Database Backup')).toBeInTheDocument()
    })
  })
})
