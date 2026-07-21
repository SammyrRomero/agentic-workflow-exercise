import { render, screen, waitFor } from '@testing-library/react'
import { describe, it, expect, vi } from 'vitest'
import TopNav from './TopNav'

vi.mock('../services/settingsService', () => ({
  getSettings: vi.fn().mockResolvedValue({ data: { data: { settings: { general: { association_name: 'Test Association' }, payment: {}, system: {} } } } }),
}))

vi.mock('../context/useAuth', () => ({
  useAuth: () => ({
    user: { name: 'Admin User' },
    logout: vi.fn(),
  }),
}))

describe('TopNav', () => {
  it('renders the association name from settings', async () => {
    render(<TopNav onToggleSidebar={() => {}} />)
    await waitFor(() => {
      expect(screen.getByText('Test Association')).toBeInTheDocument()
    })
  })

  it('renders the user name', () => {
    render(<TopNav onToggleSidebar={() => {}} />)
    expect(screen.getByText('Admin User')).toBeInTheDocument()
  })

  it('renders the logout button', () => {
    render(<TopNav onToggleSidebar={() => {}} />)
    expect(screen.getByText('Logout')).toBeInTheDocument()
  })
})
