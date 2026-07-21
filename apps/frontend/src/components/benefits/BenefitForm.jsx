import { useState } from 'react'
import { getBenefitTypes } from '../../services/benefitTypeService'

export default function BenefitForm({ onSuccess, onCancel, initialData }) {
  const [benefitTypeId, setBenefitTypeId] = useState(initialData?.benefit_type_id || '')
  const [benefitValue, setBenefitValue] = useState(initialData?.benefit_value || '')
  const [releaseDate, setReleaseDate] = useState(initialData?.release_date || '')
  const [remarks, setRemarks] = useState(initialData?.remarks || '')
  const [benefitTypes, setBenefitTypes] = useState([])
  const [typesLoading, setTypesLoading] = useState(true)
  const [errors, setErrors] = useState({})
  const [submitting, setSubmitting] = useState(false)

  useState(() => {
    const fetchTypes = async () => {
      try {
        const response = await getBenefitTypes({ per_page: 100 })
        const allTypes = response.data.data.benefit_types || []
        setBenefitTypes(allTypes.filter((bt) => bt.is_active))
      } catch {
        setBenefitTypes([])
      } finally {
        setTypesLoading(false)
      }
    }
    fetchTypes()
  })

  const handleSubmit = async (e) => {
    e.preventDefault()
    setErrors({})
    setSubmitting(true)
    try {
      await onSuccess({
        benefit_type_id: parseInt(benefitTypeId, 10),
        benefit_value: benefitValue === '' ? null : parseFloat(benefitValue),
        release_date: releaseDate,
        remarks: remarks || null,
      })
    } catch (err) {
      if (err.response?.status === 422) {
        setErrors(err.response.data.data || {})
      } else {
        setErrors({ _general: err.response?.data?.error || 'An unexpected error occurred.' })
      }
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <form onSubmit={handleSubmit}>
      {errors._general && (
        <div className="alert alert-danger py-2" role="alert">
          {errors._general}
        </div>
      )}

      <div className="mb-3">
        <label htmlFor="benefit-type" className="form-label">
          Benefit Type <span className="text-danger">*</span>
        </label>
        <select
          id="benefit-type"
          className={`form-select ${errors.benefit_type_id ? 'is-invalid' : ''}`}
          value={benefitTypeId}
          onChange={(e) => setBenefitTypeId(e.target.value)}
          required
          disabled={typesLoading}
        >
          <option value="">
            {typesLoading ? 'Loading...' : 'Select a benefit type'}
          </option>
          {benefitTypes.map((bt) => (
            <option key={bt.id} value={bt.id}>
              {bt.name}
            </option>
          ))}
        </select>
        {errors.benefit_type_id && (
          <div className="invalid-feedback">{errors.benefit_type_id[0]}</div>
        )}
      </div>

      <div className="mb-3">
        <label htmlFor="benefit-value" className="form-label">
          Benefit Value
        </label>
        <input
          id="benefit-value"
          type="number"
          step="0.01"
          min="0"
          className={`form-control ${errors.benefit_value ? 'is-invalid' : ''}`}
          value={benefitValue}
          onChange={(e) => setBenefitValue(e.target.value)}
          placeholder="0.00"
        />
        {errors.benefit_value && (
          <div className="invalid-feedback">{errors.benefit_value[0]}</div>
        )}
        <div className="form-text">Leave blank if not applicable. Must be zero or greater.</div>
      </div>

      <div className="mb-3">
        <label htmlFor="release-date" className="form-label">
          Release Date <span className="text-danger">*</span>
        </label>
        <input
          id="release-date"
          type="date"
          className={`form-control ${errors.release_date ? 'is-invalid' : ''}`}
          value={releaseDate}
          onChange={(e) => setReleaseDate(e.target.value)}
          required
        />
        {errors.release_date && (
          <div className="invalid-feedback">{errors.release_date[0]}</div>
        )}
      </div>

      <div className="mb-3">
        <label htmlFor="benefit-remarks" className="form-label">
          Remarks
        </label>
        <textarea
          id="benefit-remarks"
          className={`form-control ${errors.remarks ? 'is-invalid' : ''}`}
          value={remarks}
          onChange={(e) => setRemarks(e.target.value)}
          rows={3}
          maxLength={1000}
        />
        {errors.remarks && (
          <div className="invalid-feedback">{errors.remarks[0]}</div>
        )}
      </div>

      <div className="d-flex gap-2">
        <button type="submit" className="btn btn-primary" disabled={submitting}>
          {submitting ? (
            <>
              <span className="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
              Saving...
            </>
          ) : (
            initialData ? 'Update' : 'Record Benefit'
          )}
        </button>
        <button type="button" className="btn btn-outline-secondary" onClick={onCancel}>
          Cancel
        </button>
      </div>
    </form>
  )
}
