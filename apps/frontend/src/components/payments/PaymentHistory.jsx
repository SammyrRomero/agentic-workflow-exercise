import { useState, useEffect, useCallback } from 'react'
import { getMembers } from '../../services/memberService'
import { getPaymentHistory } from '../../services/paymentService'

export default function PaymentHistory() {
  const [members, setMembers] = useState([])
  const [memberId, setMemberId] = useState('')
  const [history, setHistory] = useState(null)
  const [loading, setLoading] = useState(false)
  const [page, setPage] = useState(1)

  useEffect(() => {
    getMembers({ per_page: 200 }).then((res) => {
      setMembers(res.data.data.members)
    }).catch(() => {})
  }, [])

  const fetchHistory = useCallback(async (id, pg) => {
    setLoading(true)
    try {
      const res = await getPaymentHistory(id, { page: pg, per_page: 10 })
      setHistory(res.data.data)
    } catch {
      setHistory(null)
    } finally {
      setLoading(false)
    }
  }, [])

  const handleMemberChange = (e) => {
    const id = e.target.value
    setMemberId(id)
    setPage(1)
    if (id) {
      fetchHistory(id, 1)
    } else {
      setHistory(null)
    }
  }

  const handlePageChange = (newPage) => {
    setPage(newPage)
    if (memberId) fetchHistory(memberId, newPage)
  }

  return (
    <div>
      <div className="mb-3">
        <label htmlFor="historyMemberId" className="form-label">Select Member</label>
        <select
          id="historyMemberId"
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

      {!loading && history && history.payments.length === 0 && (
        <div className="alert alert-info">No payments recorded.</div>
      )}

      {!loading && history && history.payments.length > 0 && (
        <>
          <div className="card bg-light mb-3">
            <div className="card-body py-2">
              <strong>Running Total: </strong>
              &#x20B1;{parseFloat(history.running_total).toFixed(2)}
            </div>
          </div>

          {history.pagination && history.pagination.last_page > 1 && (
            <div className="d-flex align-items-center gap-2 mb-3">
              <button
                className="btn btn-outline-secondary btn-sm"
                disabled={page <= 1}
                onClick={() => handlePageChange(page - 1)}
              >
                &laquo; Previous
              </button>
              <span className="fw-bold">Page {page} of {history.pagination.last_page}</span>
              <button
                className="btn btn-outline-secondary btn-sm"
                disabled={page >= history.pagination.last_page}
                onClick={() => handlePageChange(page + 1)}
              >
                Next &raquo;
              </button>
            </div>
          )}

          <div className="table-responsive">
            <table className="table table-striped">
              <thead>
                <tr>
                  <th>Month</th>
                  <th>Year</th>
                  <th>Receipt #</th>
                  <th>Amount</th>
                  <th>Date Recorded</th>
                </tr>
              </thead>
              <tbody>
                {history.payments.map((p) => (
                  <tr key={p.id}>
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

        </>
      )}
    </div>
  )
}
