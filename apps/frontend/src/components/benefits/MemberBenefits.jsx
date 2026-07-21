import { useState, useCallback } from 'react'
import BenefitForm from './BenefitForm'
import { getMemberBenefits, recordBenefit, updateBenefit, deleteBenefit } from '../../services/benefitService'

export default function MemberBenefits({ memberId }) {
  const [benefits, setBenefits] = useState([])
  const [totalBenefits, setTotalBenefits] = useState(0)
  const [totalValue, setTotalValue] = useState(null)
  const [loading, setLoading] = useState(true)
  const [showForm, setShowForm] = useState(false)
  const [editing, setEditing] = useState(null)

  const fetchBenefits = useCallback(async () => {
    setLoading(true)
    try {
      const response = await getMemberBenefits(memberId)
      setBenefits(response.data.data.benefits || [])
      setTotalBenefits(response.data.data.total_benefits || 0)
      setTotalValue(response.data.data.total_value)
    } catch {
      setBenefits([])
      setTotalBenefits(0)
      setTotalValue(null)
    } finally {
      setLoading(false)
    }
  }, [memberId])

  const [initialized, setInitialized] = useState(false)
  if (!initialized) {
    setInitialized(true)
    fetchBenefits()
  }

  const handleRecord = async (data) => {
    await recordBenefit(memberId, data)
    setShowForm(false)
    fetchBenefits()
  }

  const handleEdit = (benefit) => {
    setEditing(benefit)
    setShowForm(true)
  }

  const handleUpdate = async (data) => {
    await updateBenefit(memberId, editing.id, data)
    setEditing(null)
    setShowForm(false)
    fetchBenefits()
  }

  const handleDelete = async (benefit) => {
    if (!window.confirm('Delete this benefit record? This action cannot be undone.')) return
    try {
      await deleteBenefit(memberId, benefit.id)
      fetchBenefits()
    } catch {
      alert('Failed to delete benefit record.')
    }
  }

  const handleCancelForm = () => {
    setShowForm(false)
    setEditing(null)
  }

  if (loading) {
    return (
      <div className="text-center py-4">
        <div className="spinner-border text-primary" role="status">
          <span className="visually-hidden">Loading...</span>
        </div>
      </div>
    )
  }

  if (!showForm && benefits.length === 0) {
    return (
      <div>
        <div className="alert alert-info" role="alert">
          No benefits have been recorded for this member.
        </div>
        <button className="btn btn-primary" onClick={() => setShowForm(true)}>
          Record Benefit
        </button>
      </div>
    )
  }

  return (
    <div>
      {showForm ? (
        <div className="mb-4">
          <h6 className="mb-3">{editing ? 'Edit Benefit' : 'Record New Benefit'}</h6>
          <BenefitForm
            key={editing?.id || 'new'}
            memberId={memberId}
            initialData={editing}
            onSuccess={editing ? handleUpdate : handleRecord}
            onCancel={handleCancelForm}
          />
        </div>
      ) : (
        <>
          <div className="d-flex justify-content-between align-items-center mb-3">
            <div>
              <span className="badge bg-info me-2">{totalBenefits} benefit{totalBenefits !== 1 ? 's' : ''} received</span>
              {totalValue !== null && totalValue !== undefined && (
                <span className="badge bg-success">Total value: {parseFloat(totalValue).toFixed(2)}</span>
              )}
            </div>
            <button className="btn btn-primary btn-sm" onClick={() => setShowForm(true)}>
              Record Benefit
            </button>
          </div>

          {benefits.length > 0 ? (
            <div className="table-responsive">
              <table className="table table-hover mb-0">
                <thead>
                  <tr>
                    <th>Release Date</th>
                    <th>Benefit Type</th>
                    <th>Value</th>
                    <th>Remarks</th>
                    <th>Recorded By</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  {benefits.map((b) => (
                    <tr key={b.id}>
                      <td>{b.release_date}</td>
                      <td>{b.benefit_type?.name || 'Unknown'}</td>
                      <td>{b.benefit_value !== null ? parseFloat(b.benefit_value).toFixed(2) : <span className="text-muted fst-italic">N/A</span>}</td>
                      <td>{b.remarks || <span className="text-muted fst-italic">—</span>}</td>
                      <td>{b.recorder?.name || 'Unknown'}</td>
                      <td>
                        <button
                          className="btn btn-sm btn-outline-primary me-1"
                          onClick={() => handleEdit(b)}
                          aria-label="Edit benefit"
                        >
                          Edit
                        </button>
                        <button
                          className="btn btn-sm btn-outline-danger"
                          onClick={() => handleDelete(b)}
                          aria-label="Delete benefit"
                        >
                          Delete
                        </button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          ) : (
            <div className="alert alert-info" role="alert">
              No benefits have been recorded for this member.
            </div>
          )}
        </>
      )}
    </div>
  )
}
