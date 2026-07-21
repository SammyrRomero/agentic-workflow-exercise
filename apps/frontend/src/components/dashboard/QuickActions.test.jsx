import { render, screen } from '@testing-library/react'
import { MemoryRouter } from 'react-router-dom'
import { describe, it, expect } from 'vitest'
import QuickActions from './QuickActions'

describe('QuickActions', () => {
  it('renders all action buttons', () => {
    render(
      <MemoryRouter>
        <QuickActions />
      </MemoryRouter>,
    )

    expect(screen.getByText('Add New Member')).toBeInTheDocument()
    expect(screen.getByText('Record Membership Fee')).toBeInTheDocument()
    expect(screen.getByText('Record Benefit')).toBeInTheDocument()
    expect(screen.getByText('View Members')).toBeInTheDocument()
  })

  it('links to correct routes', () => {
    render(
      <MemoryRouter>
        <QuickActions />
      </MemoryRouter>,
    )

    expect(screen.getByText('Add New Member').closest('a')).toHaveAttribute('href', '/members/create')
    expect(screen.getByText('Record Membership Fee').closest('a')).toHaveAttribute('href', '/payments')
    expect(screen.getByText('Record Benefit').closest('a')).toHaveAttribute('href', '/benefits')
    expect(screen.getByText('View Members').closest('a')).toHaveAttribute('href', '/members')
  })
})
