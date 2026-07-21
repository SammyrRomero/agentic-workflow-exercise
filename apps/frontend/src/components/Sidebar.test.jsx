import { render, screen } from '@testing-library/react'
import { MemoryRouter } from 'react-router-dom'
import { describe, it, expect } from 'vitest'
import Sidebar from './Sidebar'

describe('Sidebar', () => {
  it('renders Dashboard link', () => {
    render(
      <MemoryRouter>
        <Sidebar show={false} onHide={() => {}} />
      </MemoryRouter>,
    )
    const links = screen.getAllByText('Dashboard')
    expect(links.length).toBeGreaterThanOrEqual(1)
    expect(links[0]).toBeInTheDocument()
  })
})
