import { useState, useCallback } from 'react'
import { searchPayments } from '../../services/paymentService'
import Pagination from '../Pagination'

export default function PaymentFilters() {
  const [year, setYear] = useState('')
  const [month, setMonth] = useState('')
  const [memberName, setMemberName] = useState('')
  const [memberNumber, setMemberNumber] = useState('')
  const [dateFrom, setDateFrom] = useState('')
  const [dateTo, setDateTo] = useState('')
  const [results, setResults] = useState(null)
  const [loading, setLoading] = useState(false)

  const months = Array.from({ length: 12 }, (_, i) => ({ value: i + 1, label: new Date(0, i).toLocaleString('en-US', { month: 'long' }) }))

  const fetchResults = useCallback(async (page, filters) => {
    const params = { page, per_page: 10 }
    if (filters?.year) params.year = parseInt(filters.year)
    if (filters?.month) params.month = parseInt(filters.month)
    if (filters?.memberName?.trim()) params.member_name = filters.memberName.trim()
    if (filters?.memberNumber?.trim()) params.member_number = filters.memberNumber.trim()
    if (filters?.dateFrom) params.date_from = filters.dateFrom
    if (filters?.dateTo) params.date_to = filters.dateTo

    setLoading(true)
    try {
      const res = await searchPayments(params)
      setResults(res.data.data)
    } catch {
      setResults(null)
    } finally {
      setLoading(false)
    }
  }, [])

  const getFilters = () => ({ year, month, memberName, memberNumber, dateFrom, dateTo })

  const [initialized, setInitialized] = useState(false)
  if (!initialized) {
    setInitialized(true)
    fetchResults(1, getFilters())
  }

  const handleSearch = (e) => {
    e.preventDefault()
    fetchResults(1, getFilters())
  }

  const handleClear = () => {
    setYear('')
    setMonth('')
    setMemberName('')
    setMemberNumber('')
    setDateFrom('')
    setDateTo('')
    fetchResults(1, {})
  }

  const handlePageChange = (newPage) => {
    fetchResults(newPage, getFilters())
  }

  return (
    <div>
      <form onSubmit={handleSearch}>
        <div className="row mb-3">
          <div className="col-md-4 mb-2">
            <label className="form-label">Year</label>
            <input
              type="number"
              className="form-control"
              value={year}
              onChange={(e) => setYear(e.target.value)}
              placeholder="e.g. 2026"
              min={2000}
              max={2100}
            />
          </div>
          <div className="col-md-4 mb-2">
            <label className="form-label">Month</label>
            <select className="form-select" value={month} onChange={(e) => setMonth(e.target.value)}>
              <option value="">All Months</option>
              {months.map((m) => (
                <option key={m.value} value={m.value}>{m.label}</option>
              ))}
            </select>
          </div>
          <div className="col-md-4 mb-2">
            <label className="form-label">Member Name</label>
            <input
              type="text"
              className="form-control"
              value={memberName}
              onChange={(e) => setMemberName(e.target.value)}
              placeholder="Search by name"
            />
          </div>
        </div>

        <div className="row mb-3">
          <div className="col-md-4 mb-2">
            <label className="form-label">PSCA Number</label>
            <input
              type="text"
              className="form-control"
              value={memberNumber}
              onChange={(e) => setMemberNumber(e.target.value)}
              placeholder="e.g. PSCA-2024-0001"
            />
          </div>
          <div className="col-md-4 mb-2">
            <label className="form-label">Date From</label>
            <input
              type="date"
              className="form-control"
              value={dateFrom}
              onChange={(e) => setDateFrom(e.target.value)}
            />
          </div>
          <div className="col-md-4 mb-2">
            <label className="form-label">Date To</label>
            <input
              type="date"
              className="form-control"
              value={dateTo}
              onChange={(e) => setDateTo(e.target.value)}
            />
          </div>
        </div>

        <div className="d-flex gap-2">
          <button type="submit" className="btn btn-primary" disabled={loading}>
            {loading ? (
              <>
                <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                Searching...
              </>
            ) : (
              'Search'
            )}
          </button>
          <button type="button" className="btn btn-outline-secondary" onClick={handleClear}>
            Clear
          </button>
        </div>
      </form>

      {results && (
        <div className="mt-4">
          <h5>Search Results ({results.pagination.total} found)</h5>

          {results.payments.length === 0 ? (
            <div className="alert alert-info">No matching payments found.</div>
          ) : (
            <div className="table-responsive">
              <table className="table table-striped">
                <thead>
                  <tr>
                    <th>Member</th>
                    <th>Month</th>
                    <th>Year</th>
                    <th>Receipt #</th>
                    <th>Amount</th>
                    <th>Date Recorded</th>
                  </tr>
                </thead>
                <tbody>
                  {results.payments.map((p) => (
                    <tr key={p.id}>
                      <td>
                        {p.member
                          ? `${p.member.psca_number} - ${p.member.first_name} ${p.member.last_name}`
                          : `Member #${p.member_id}`}
                      </td>
                      <td>{new Date(0, p.payment_month - 1).toLocaleString('en-US', { month: 'long' })}</td>
                      <td>{p.payment_year}</td>
                      <td>{p.receipt_number}</td>
                      <td>&#x20B1;{parseFloat(p.amount).toFixed(2)}</td>
                      <td>{new Date(p.recorded_at).toLocaleDateString()}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}

          {results.pagination.last_page > 1 && (
            <div className="mt-3">
              <Pagination
                currentPage={results.pagination.current_page}
                lastPage={results.pagination.last_page}
                total={results.pagination.total}
                onPageChange={handlePageChange}
              />
            </div>
          )}
        </div>
      )}
    </div>
  )
}
