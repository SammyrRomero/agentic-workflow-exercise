import { useState } from 'react'
import { useNavigate } from 'react-router-dom'

function computeAge(birthdate) {
  if (!birthdate) return null
  const today = new Date()
  const birth = new Date(birthdate)
  let age = today.getFullYear() - birth.getFullYear()
  const monthDiff = today.getMonth() - birth.getMonth()
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
    age--
  }
  return age
}

export default function MemberForm({ initialData, onSubmit, submitLabel = 'Save' }) {
  const navigate = useNavigate()
  const [formData, setFormData] = useState({
    psca_number: initialData?.psca_number || '',
    osca_number: initialData?.osca_number || '',
    osca_date_issued: initialData?.osca_date_issued || '',
    philsys_number: initialData?.philsys_number || '',
    rrn: initialData?.rrn || '',
    first_name: initialData?.first_name || '',
    middle_name: initialData?.middle_name || '',
    last_name: initialData?.last_name || '',
    birthdate: initialData?.birthdate || '',
    gender: initialData?.gender || '',
    civil_status: initialData?.civil_status || '',
    address: initialData?.address || '',
    contact_number: initialData?.contact_number || '',
    date_registered: initialData?.date_registered?.split('T')[0] || '',
    status: initialData?.status || 'active',
  })
  const [errors, setErrors] = useState({})
  const [submitting, setSubmitting] = useState(false)

  const age = computeAge(formData.birthdate)

  const handleChange = (e) => {
    const { name, value } = e.target
    setFormData((prev) => ({ ...prev, [name]: value }))
    if (errors[name]) {
      setErrors((prev) => {
        const next = { ...prev }
        delete next[name]
        return next
      })
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setErrors({})
    setSubmitting(true)
    try {
      await onSubmit(formData)
    } catch (err) {
      const serverErrors = err.response?.data?.data
      if (serverErrors) {
        setErrors(serverErrors)
      }
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <form onSubmit={handleSubmit}>
      <div className="row g-3">
        <div className="col-md-4">
          <label htmlFor="psca_number" className="form-label">PSCA Number <span className="text-danger">*</span></label>
          <input
            id="psca_number"
            name="psca_number"
            type="text"
            className={`form-control ${errors.psca_number ? 'is-invalid' : ''}`}
            value={formData.psca_number}
            onChange={handleChange}
            required
          />
          {errors.psca_number && <div className="invalid-feedback">{errors.psca_number[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="osca_number" className="form-label">OSCA Number</label>
          <input
            id="osca_number"
            name="osca_number"
            type="text"
            className={`form-control ${errors.osca_number ? 'is-invalid' : ''}`}
            value={formData.osca_number}
            onChange={handleChange}
          />
          {errors.osca_number && <div className="invalid-feedback">{errors.osca_number[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="osca_date_issued" className="form-label">OSCA Date Issued</label>
          <input
            id="osca_date_issued"
            name="osca_date_issued"
            type="date"
            className={`form-control ${errors.osca_date_issued ? 'is-invalid' : ''}`}
            value={formData.osca_date_issued}
            onChange={handleChange}
            disabled={!formData.osca_number}
          />
          {errors.osca_date_issued && <div className="invalid-feedback">{errors.osca_date_issued[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="philsys_number" className="form-label">PhilSys Number</label>
          <input
            id="philsys_number"
            name="philsys_number"
            type="text"
            className={`form-control ${errors.philsys_number ? 'is-invalid' : ''}`}
            value={formData.philsys_number}
            onChange={handleChange}
          />
          {errors.philsys_number && <div className="invalid-feedback">{errors.philsys_number[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="rrn" className="form-label">RRN</label>
          <input
            id="rrn"
            name="rrn"
            type="text"
            className={`form-control ${errors.rrn ? 'is-invalid' : ''}`}
            value={formData.rrn}
            onChange={handleChange}
          />
          {errors.rrn && <div className="invalid-feedback">{errors.rrn[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="first_name" className="form-label">First Name <span className="text-danger">*</span></label>
          <input
            id="first_name"
            name="first_name"
            type="text"
            className={`form-control ${errors.first_name ? 'is-invalid' : ''}`}
            value={formData.first_name}
            onChange={handleChange}
            required
          />
          {errors.first_name && <div className="invalid-feedback">{errors.first_name[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="middle_name" className="form-label">Middle Name</label>
          <input
            id="middle_name"
            name="middle_name"
            type="text"
            className="form-control"
            value={formData.middle_name}
            onChange={handleChange}
          />
        </div>

        <div className="col-md-4">
          <label htmlFor="last_name" className="form-label">Last Name <span className="text-danger">*</span></label>
          <input
            id="last_name"
            name="last_name"
            type="text"
            className={`form-control ${errors.last_name ? 'is-invalid' : ''}`}
            value={formData.last_name}
            onChange={handleChange}
            required
          />
          {errors.last_name && <div className="invalid-feedback">{errors.last_name[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="birthdate" className="form-label">Birthdate <span className="text-danger">*</span></label>
          <input
            id="birthdate"
            name="birthdate"
            type="date"
            className={`form-control ${errors.birthdate ? 'is-invalid' : ''}`}
            value={formData.birthdate}
            onChange={handleChange}
            required
          />
          {errors.birthdate && <div className="invalid-feedback">{errors.birthdate[0]}</div>}
          {age !== null && (
            <small className="text-muted">Age: {age} years old</small>
          )}
        </div>

        <div className="col-md-4">
          <label htmlFor="gender" className="form-label">Gender <span className="text-danger">*</span></label>
          <select
            id="gender"
            name="gender"
            className={`form-select ${errors.gender ? 'is-invalid' : ''}`}
            value={formData.gender}
            onChange={handleChange}
            required
          >
            <option value="">Select gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>
          {errors.gender && <div className="invalid-feedback">{errors.gender[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="civil_status" className="form-label">Civil Status</label>
          <select
            id="civil_status"
            name="civil_status"
            className="form-select"
            value={formData.civil_status}
            onChange={handleChange}
          >
            <option value="">Select status</option>
            <option value="Single">Single</option>
            <option value="Married">Married</option>
            <option value="Widowed">Widowed</option>
            <option value="Divorced">Divorced</option>
            <option value="Separated">Separated</option>
          </select>
        </div>

        <div className="col-md-4">
          <label htmlFor="contact_number" className="form-label">Contact Number</label>
          <input
            id="contact_number"
            name="contact_number"
            type="text"
            className={`form-control ${errors.contact_number ? 'is-invalid' : ''}`}
            value={formData.contact_number}
            onChange={handleChange}
          />
          {errors.contact_number && <div className="invalid-feedback">{errors.contact_number[0]}</div>}
        </div>

        <div className="col-md-4">
          <label htmlFor="date_registered" className="form-label">Date Registered</label>
          <input
            id="date_registered"
            name="date_registered"
            type="date"
            className="form-control"
            value={formData.date_registered}
            onChange={handleChange}
          />
        </div>

        <div className="col-md-4">
          <label htmlFor="status" className="form-label">Status</label>
          <select
            id="status"
            name="status"
            className="form-select"
            value={formData.status}
            onChange={handleChange}
          >
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="suspended">Suspended</option>
          </select>
        </div>

        <div className="col-12">
          <label htmlFor="address" className="form-label">Address</label>
          <textarea
            id="address"
            name="address"
            className={`form-control ${errors.address ? 'is-invalid' : ''}`}
            rows="2"
            value={formData.address}
            onChange={handleChange}
          />
          {errors.address && <div className="invalid-feedback">{errors.address[0]}</div>}
        </div>
      </div>

      {errors._general && (
        <div className="alert alert-danger mt-3" role="alert">{errors._general}</div>
      )}

      <div className="mt-4 d-flex gap-2">
        <button type="submit" className="btn btn-primary" disabled={submitting}>
          {submitting ? 'Saving...' : submitLabel}
        </button>
        <button type="button" className="btn btn-secondary" onClick={() => navigate(-1)}>
          Cancel
        </button>
      </div>
    </form>
  )
}
