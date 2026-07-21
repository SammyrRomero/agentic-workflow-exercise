import { useState, useEffect, useCallback } from 'react'
import { getMembers } from '../../services/memberService'
import { getOutstandingMonths } from '../../services/paymentService'

export default function OutstandingMonths() {
  const [members, setMembers] = useState([])
  const [memberId, setMemberId] = useState('')
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(false)
  const [year, setYear] = useState('')
  const [yearPage, setYearPage] = useState(0)

  useEffect(() => {
    getMembers({ per_page: 200 }).then((res) => {
      setMembers(res.data.data.members)
    }).catch(() => {})
  }, [])

  const fetchOutstanding = useCallback(async (id, selectedYear) => {
    setLoading(true)
    try {
      const params = {}
      if (selectedYear) params.year = parseInt(selectedYear)
      const res = await getOutstandingMonths(id, params)
      setData(res.data.data)
      setYearPage(0)
    } catch {
      setData(null)
    } finally {
      setLoading(false)
    }
  }, [])

  const handleMemberChange = (e) => {
    const id = e.target.value
    setMemberId(id)
    setYear('')
    setData(null)
    setYearPage(0)
    if (id) fetchOutstanding(id, '')
  }

  const handleYearChange = (e) => {
    const y = e.target.value
    setYear(y)
    setYearPage(0)
    if (memberId) fetchOutstanding(memberId, y)
  }

  const filteredMonths = data && !year && data.years?.length > 1
    ? data.outstanding_months.filter((m) => m.year === data.years[yearPage])
    : data?.outstanding_months ?? []

  return (
    <div>
      <div className="mb-3">
        <label htmlFor="outstandingMemberId" className="form-label">Select Member</label>
        <select
          id="outstandingMemberId"
          className="form-select"
          value={memberId}
          onChange={handleMemberChange}
        >
          <option value="">-- Select Member --</option>
          {members.map((m) => (
            <option key={m.id} value={m.id}>
              {m.member_number} - {m.first_name} {m.last_name}
            </option>
          ))}
        </select>
      </div>

      {loading && (
        <div className="text-center py-4">
          <div className="spinner-border" role="status">
            <span className="visually-hidden">Loading...</span>
          </div>
        </div>
      )}

      {!loading && data && data.fully_paid && (
        <div className="alert alert-success">
          This member is fully paid. No outstanding months.
        </div>
      )}

      {!loading && data && !data.fully_paid && (
        <>
          <div className="alert alert-warning">
            This member has outstanding month(s).
          </div>

          {data.years && data.years.length > 0 && (
            <div className="row mb-3">
              <div className="col-md-4">
                <label htmlFor="yearFilter" className="form-label">Filter by Year</label>
                <select
                  id="yearFilter"
                  className="form-select"
                  value={year}
                  onChange={handleYearChange}
                >
                  <option value="">All Years</option>
                  {data.years.map((y) => (
                    <option key={y} value={y}>{y}</option>
                  ))}
                </select>
              </div>
            </div>
          )}

          {!year && data.years?.length > 1 && (
            <div className="d-flex align-items-center gap-2 mb-3">
              <button
                className="btn btn-outline-secondary btn-sm"
                disabled={yearPage === 0}
                onClick={() => setYearPage((p) => Math.max(0, p - 1))}
              >
                &laquo; Previous Year
              </button>
              <span className="fw-bold">Year {yearPage + 1} of {data.years.length}</span>
              <button
                className="btn btn-outline-secondary btn-sm"
                disabled={yearPage >= data.years.length - 1}
                onClick={() => setYearPage((p) => Math.min(data.years.length - 1, p + 1))}
              >
                Next Year &raquo;
              </button>
            </div>
          )}

          {filteredMonths.length === 0 ? (
            <div className="alert alert-info">No outstanding months for this year.</div>
          ) : (
            <div className="table-responsive">
              <table className="table table-striped">
                <thead>
                  <tr>
                    <th>Month</th>
                    <th>Year</th>
                  </tr>
                </thead>
                <tbody>
                  {filteredMonths.map((m, i) => (
                    <tr key={i}>
                      <td>{m.month_name}</td>
                      <td>{m.year}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}

        </>
      )}
    </div>
  )
}
