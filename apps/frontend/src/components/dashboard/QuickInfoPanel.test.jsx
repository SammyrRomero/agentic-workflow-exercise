import { render, screen } from '@testing-library/react'
import { describe, it, expect } from 'vitest'
import QuickInfoPanel from './QuickInfoPanel'

describe('QuickInfoPanel', () => {
  const items = [
    { id: 1, name: 'Member 1', birthdate: '1950-07-15' },
    { id: 2, name: 'Member 2', birthdate: '1950-07-20' },
  ]

  it('renders title', () => {
    render(
      <QuickInfoPanel
        title="Birthdays This Month"
        items={[]}
        renderItem={(item) => <span>{item.name}</span>}
        emptyMessage="No birthdays."
      />,
    )

    expect(screen.getByText('Birthdays This Month')).toBeInTheDocument()
  })

  it('renders items', () => {
    render(
      <QuickInfoPanel
        title="Birthdays This Month"
        items={items}
        renderItem={(item) => <span>{item.name} - {item.birthdate}</span>}
        emptyMessage="No birthdays."
      />,
    )

    expect(screen.getByText('Member 1 - 1950-07-15')).toBeInTheDocument()
    expect(screen.getByText('Member 2 - 1950-07-20')).toBeInTheDocument()
  })

  it('shows empty message when no items', () => {
    render(
      <QuickInfoPanel
        title="Birthdays This Month"
        items={[]}
        renderItem={(item) => <span>{item.name}</span>}
        emptyMessage="No birthdays this month."
      />,
    )

    expect(screen.getByText('No birthdays this month.')).toBeInTheDocument()
  })
})
