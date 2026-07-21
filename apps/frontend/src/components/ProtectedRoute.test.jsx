import { render, screen } from '@testing-library/react'
import { MemoryRouter } from 'react-router-dom'
import { describe, it, expect, vi } from 'vitest'

const mockUseAuth = vi.fn()
vi.mock('../context/useAuth', () => ({
  useAuth: () => mockUseAuth(),
}))

import ProtectedRoute from './ProtectedRoute'

function createMockAuthContext(overrides = {}) {
  return {
    isAuthenticated: false,
    loading: false,
    user: null,
    login: async () => {},
    logout: async () => {},
    ...overrides,
  }
}

describe('ProtectedRoute', () => {
  it('redirects to login when not authenticated', () => {
    mockUseAuth.mockReturnValue(createMockAuthContext({ isAuthenticated: false }))

    render(
      <MemoryRouter initialEntries={['/dashboard']}>
        <ProtectedRoute>
          <div>Protected content</div>
        </ProtectedRoute>
      </MemoryRouter>,
    )

    expect(screen.queryByText('Protected content')).not.toBeInTheDocument()
  })

  it('renders children when authenticated', () => {
    mockUseAuth.mockReturnValue(createMockAuthContext({ isAuthenticated: true }))

    render(
      <MemoryRouter>
        <ProtectedRoute>
          <div>Protected content</div>
        </ProtectedRoute>
      </MemoryRouter>,
    )

    expect(screen.getByText('Protected content')).toBeInTheDocument()
  })

  it('shows loading spinner while auth is loading', () => {
    mockUseAuth.mockReturnValue(createMockAuthContext({ loading: true }))

    render(
      <MemoryRouter>
        <ProtectedRoute>
          <div>Protected content</div>
        </ProtectedRoute>
      </MemoryRouter>,
    )

    expect(screen.getByRole('status')).toBeInTheDocument()
  })
})
