import { render, screen } from '@testing-library/react'
import { describe, it, expect } from 'vitest'
import RecentActivityList from './RecentActivityList'

describe('RecentActivityList', () => {
  const items = [
    { id: 1, name: 'Item 1' },
    { id: 2, name: 'Item 2' },
  ]

  it('renders title', () => {
    render(
      <RecentActivityList
        title="Recent Payments"
        items={[]}
        renderItem={(item) => <span>{item.name}</span>}
        emptyMessage="No items."
      />,
    )

    expect(screen.getByText('Recent Payments')).toBeInTheDocument()
  })

  it('renders items', () => {
    render(
      <RecentActivityList
        title="Recent Payments"
        items={items}
        renderItem={(item) => <span>{item.name}</span>}
        emptyMessage="No items."
      />,
    )

    expect(screen.getByText('Item 1')).toBeInTheDocument()
    expect(screen.getByText('Item 2')).toBeInTheDocument()
  })

  it('shows empty message when no items', () => {
    render(
      <RecentActivityList
        title="Recent Payments"
        items={[]}
        renderItem={(item) => <span>{item.name}</span>}
        emptyMessage="No payments recorded."
      />,
    )

    expect(screen.getByText('No payments recorded.')).toBeInTheDocument()
  })
})
