import { useState, useCallback } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout'
import BenefitTypeList from '../components/benefits/BenefitTypeList'
import BenefitTypeForm from '../components/benefits/BenefitTypeForm'
import Pagination from '../components/Pagination'
import { getBenefitTypes, createBenefitType, updateBenefitType, deleteBenefitType } from '../services/benefitTypeService'

export default function BenefitsPage() {
  const [benefitTypes, setBenefitTypes] = useState([])
  const [pagination, setPagination] = useState(null)
  const [loading, setLoading] = useState(true)
  const [page, setPage] = useState(1)
  const [search, setSearch] = useState('')
  const [showForm, setShowForm] = useState(false)
  const [editing, setEditing] = useState(null)
  const [message, setMessage] = useState(null)

  const fetchBenefitTypes = useCallback(async (p, q) => {
    setLoading(true)
    try {
      const params = { page: p ?? page, per_page: 20 }
      if (q ?? search) params.search = q ?? search
      const response = await getBenefitTypes(params)
      setBenefitTypes(response.data.data.benefit_types)
      setPagination(response.data.data.pagination)
    } catch {
      setBenefitTypes([])
      setPagination(null)
    } finally {
      setLoading(false)
    }
  }, [page, search])

  const [initialized, setInitialized] = useState(false)
  if (!initialized) {
    setInitialized(true)
    fetchBenefitTypes(1, '')
  }

  const handleSearch = (term) => {
    setSearch(term)
    setPage(1)
    fetchBenefitTypes(1, term)
  }

  const handlePageChange = (newPage) => {
    setPage(newPage)
    fetchBenefitTypes(newPage, search)
  }

  const handleCreate = async (data) => {
    await createBenefitType(data)
    setShowForm(false)
    setMessage({ type: 'success', text: 'Benefit type created successfully.' })
    fetchBenefitTypes(1, search)
  }

  const handleEdit = (bt) => {
    setEditing(bt)
    setShowForm(true)
  }

  const handleUpdate = async (data) => {
    await updateBenefitType(editing.id, data)
    setEditing(null)
    setShowForm(false)
    setMessage({ type: 'success', text: 'Benefit type updated successfully.' })
    fetchBenefitTypes(page, search)
  }

  const handleDeactivate = async (bt) => {
    if (!window.confirm(`Deactivate benefit type "${bt.name}"? It will no longer be available for new benefits.`)) return
    try {
      await deleteBenefitType(bt.id)
      setMessage({ type: 'info', text: `Benefit type "${bt.name}" has been deactivated.` })
      fetchBenefitTypes(page, search)
    } catch {
      setMessage({ type: 'danger', text: 'Failed to deactivate benefit type.' })
    }
  }

  const handleCancelForm = () => {
    setShowForm(false)
    setEditing(null)
  }

  return (
    <PageLayout>
      <div className="page-head-row">
        <h2>Benefit Types</h2>
        <div className="d-flex gap-2">
          <Link to="/dashboard" className="back-link">
            Back to Dashboard
          </Link>
          {!showForm && (
            <button className="btn-primary" style={{ padding: '8px 20px', fontSize: 13, border: 'none' }} onClick={() => setShowForm(true)}>
              Add Benefit Type
            </button>
          )}
        </div>
      </div>

      {message && (
        <div className={`alert alert-${message.type === 'danger' ? 'danger' : message.type === 'success' ? 'success' : 'info'}`} style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
          <span>{message.text}</span>
          <button style={{ background: 'none', border: 'none', cursor: 'pointer', fontSize: 18 }} onClick={() => setMessage(null)} aria-label="Close">&times;</button>
        </div>
      )}

      <div className="panel">
        {showForm ? (
          <>
            <h3 style={{ margin: '0 0 16px', fontSize: 16 }}>{editing ? 'Edit Benefit Type' : 'New Benefit Type'}</h3>
            <BenefitTypeForm
              initialData={editing}
              onSubmit={editing ? handleUpdate : handleCreate}
              onCancel={handleCancelForm}
              submitLabel={editing ? 'Update' : 'Save'}
            />
          </>
        ) : (
          <>
            <div className="mb-3">
              <input
                type="text"
                className="form-control"
                placeholder="Search benefit types..."
                value={search}
                onChange={(e) => handleSearch(e.target.value)}
                aria-label="Search benefit types"
              />
            </div>
            <BenefitTypeList
              benefitTypes={benefitTypes}
              loading={loading}
              onEdit={handleEdit}
              onDeactivate={handleDeactivate}
            />
            {pagination && (
              <div className="mt-3">
                <Pagination
                  currentPage={pagination.current_page}
                  lastPage={pagination.last_page}
                  total={pagination.total}
                  onPageChange={handlePageChange}
                />
              </div>
            )}
          </>
        )}
      </div>
    </PageLayout>
  )
}
