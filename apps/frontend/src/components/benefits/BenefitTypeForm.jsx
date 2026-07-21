import { useState } from 'react'

export default function BenefitTypeForm({ initialData, onSubmit, onCancel, submitLabel }) {
  const [name, setName] = useState(initialData?.name || '')
  const [description, setDescription] = useState(initialData?.description || '')
  const [errors, setErrors] = useState({})
  const [submitting, setSubmitting] = useState(false)

  const handleSubmit = async (e) => {
    e.preventDefault()
    setErrors({})
    setSubmitting(true)
    try {
      await onSubmit({ name, description })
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
        <label htmlFor="bt-name" className="form-label">
          Name <span className="text-danger">*</span>
        </label>
        <input
          id="bt-name"
          type="text"
          className={`form-control ${errors.name ? 'is-invalid' : ''}`}
          value={name}
          onChange={(e) => setName(e.target.value)}
          required
          maxLength={100}
        />
        {errors.name && (
          <div className="invalid-feedback">{errors.name[0]}</div>
        )}
      </div>

      <div className="mb-3">
        <label htmlFor="bt-description" className="form-label">
          Description
        </label>
        <textarea
          id="bt-description"
          className={`form-control ${errors.description ? 'is-invalid' : ''}`}
          value={description}
          onChange={(e) => setDescription(e.target.value)}
          rows={3}
        />
        {errors.description && (
          <div className="invalid-feedback">{errors.description[0]}</div>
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
            submitLabel || 'Save'
          )}
        </button>
        <button type="button" className="btn btn-outline-secondary" onClick={onCancel}>
          Cancel
        </button>
      </div>
    </form>
  )
}
