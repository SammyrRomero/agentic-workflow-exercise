import { render } from '@testing-library/react'
import { describe, it, expect } from 'vitest'
import MonthlyChart from './MonthlyChart'

describe('MonthlyChart', () => {
  const chartData = [
    { month: 1, year: 2026, total: '1000' },
    { month: 2, year: 2026, total: '2000' },
    { month: 3, year: 2026, total: '1500' },
  ]

  it('renders canvas element with data', () => {
    const { container } = render(<MonthlyChart title="Fee Collections" data={chartData} />)

    const canvas = container.querySelector('canvas')
    expect(canvas).toBeInTheDocument()
  })

  it('renders canvas with empty data', () => {
    const { container } = render(<MonthlyChart title="Fee Collections" data={[]} />)

    const canvas = container.querySelector('canvas')
    expect(canvas).toBeInTheDocument()
  })
})
