import { render, screen, waitFor } from '@testing-library/react'
import { MemoryRouter } from 'react-router-dom'
import { describe, it, expect, vi, beforeEach } from 'vitest'
import DashboardPage from './DashboardPage'

vi.mock('../services/dashboardService', () => ({
  getDashboardData: vi.fn(),
}))

vi.mock('../context/useAuth', () => ({
  useAuth: () => ({
    user: { name: 'Admin User' },
    logout: vi.fn(),
    isAuthenticated: true,
    loading: false,
  }),
}))

import { getDashboardData } from '../services/dashboardService'

const mockDashboardData = {
  data: {
    data: {
      stats: {
        total_members: 150,
        active_members: 120,
        inactive_members: 25,
        deceased_members: 5,
        monthly_collections: '12500.00',
        yearly_collections: '145000.00',
        yearly_benefits: '85000.00',
      },
      recent_payments: { items: [], total: 0 },
      recent_benefits: { items: [], total: 0 },
      recent_members: { items: [], total: 0 },
      birthdays: [],
      unpaid_members: [],
      fee_chart: [],
      benefit_chart: [],
    },
  },
}

describe('DashboardPage', () => {
  beforeEach(() => {
    vi.clearAllMocks()
  })

  it('renders welcome message with user name', async () => {
    getDashboardData.mockResolvedValue(mockDashboardData)

    render(
      <MemoryRouter>
        <DashboardPage />
      </MemoryRouter>,
    )

    await waitFor(() => {
      expect(screen.getByText(/Welcome.*Admin User/)).toBeInTheDocument()
    })
  })

  it('shows loading spinner while fetching data', () => {
    getDashboardData.mockImplementation(() => new Promise(() => {}))

    render(
      <MemoryRouter>
        <DashboardPage />
      </MemoryRouter>,
    )

    expect(screen.getByRole('status')).toBeInTheDocument()
  })

  it('renders statistics cards after loading', async () => {
    getDashboardData.mockResolvedValue(mockDashboardData)

    render(
      <MemoryRouter>
        <DashboardPage />
      </MemoryRouter>,
    )

    await waitFor(() => {
      expect(screen.getByText('150')).toBeInTheDocument()
    })
    expect(screen.getByText('Total Members')).toBeInTheDocument()
    expect(screen.getByText('120')).toBeInTheDocument()
    expect(screen.getByText('Active Members')).toBeInTheDocument()
    expect(screen.getByText('25')).toBeInTheDocument()
    expect(screen.getByText('Inactive Members')).toBeInTheDocument()
    expect(screen.getByText('5')).toBeInTheDocument()
    expect(screen.getByText('Deceased Members')).toBeInTheDocument()
  })

  it('renders error state on API failure', async () => {
    getDashboardData.mockRejectedValue({
      response: { data: { error: 'Failed to load.' } },
    })

    render(
      <MemoryRouter>
        <DashboardPage />
      </MemoryRouter>,
    )

    await waitFor(() => {
      expect(screen.getByText('Failed to load.')).toBeInTheDocument()
    })
  })

  it('shows zero values when no stats data', async () => {
    const emptyData = {
      data: {
        data: {
          stats: {
            total_members: 0,
            active_members: 0,
            inactive_members: 0,
            deceased_members: 0,
            monthly_collections: '0.00',
            yearly_collections: '0.00',
            yearly_benefits: '0.00',
          },
          recent_payments: { items: [], total: 0 },
          recent_benefits: { items: [], total: 0 },
          recent_members: { items: [], total: 0 },
          birthdays: [],
          unpaid_members: [],
          fee_chart: [],
          benefit_chart: [],
        },
      },
    }
    getDashboardData.mockResolvedValue(emptyData)

    render(
      <MemoryRouter>
        <DashboardPage />
      </MemoryRouter>,
    )

    await waitFor(() => {
      expect(screen.getByText('Total Members')).toBeInTheDocument()
    })
    expect(screen.getAllByText('0').length).toBeGreaterThanOrEqual(4)
  })
})
