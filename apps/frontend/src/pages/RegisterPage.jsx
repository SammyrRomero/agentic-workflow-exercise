import { useState } from 'react'
import { useNavigate, Link } from 'react-router-dom'
import { useAuth } from '../context/useAuth'

export default function RegisterPage() {
  const [formData, setFormData] = useState({
    username: '',
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
  })
  const [fieldErrors, setFieldErrors] = useState({})
  const [error, setError] = useState('')
  const [submitting, setSubmitting] = useState(false)
  const { register } = useAuth()
  const navigate = useNavigate()

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value })
    setFieldErrors((prev) => ({ ...prev, [e.target.name]: '' }))
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    setFieldErrors({})
    setSubmitting(true)
    try {
      await register(formData)
      navigate('/dashboard')
    } catch (err) {
      const data = err.response?.data
      if (data?.error && typeof data.error === 'object') {
        const flat = {}
        for (const [field, messages] of Object.entries(data.error)) {
          flat[field] = Array.isArray(messages) ? messages[0] : messages
        }
        setFieldErrors(flat)
      } else {
        setError(data?.error || 'Registration failed. Please try again.')
      }
    } finally {
      setSubmitting(false)
    }
  }

  function renderField(name, label, type, options) {
    const { required, minLength } = options || {}
    const err = fieldErrors[name]
    return (
      <div className="mb-3" key={name}>
        <label htmlFor={name} className="form-label">{label}</label>
        <input
          id={name}
          name={name}
          type={type || 'text'}
          className={`form-control${err ? ' is-invalid' : ''}`}
          value={formData[name]}
          onChange={handleChange}
          required={required}
          minLength={minLength}
          autoFocus={name === 'username'}
        />
        {err && <div className="invalid-feedback d-block">{err}</div>}
      </div>
    )
  }

  return (
    <div className="d-flex align-items-center justify-content-center vh-100 bg-light">
      <div className="card shadow" style={{ width: '100%', maxWidth: 400 }}>
        <div className="card-body p-4">
          <h2 className="card-title text-center mb-4">Senior Citizens Association</h2>
          <p className="text-center text-muted mb-4">Create your account</p>

          {error && (
            <div className="alert alert-danger" role="alert">
              {error}
            </div>
          )}

          <form onSubmit={handleSubmit}>
            {renderField('username', 'Username', 'text', { required: true, minLength: 3 })}
            {renderField('name', 'Name', 'text', { required: true })}
            {renderField('email', 'Email (optional)', 'email')}
            {renderField('password', 'Password', 'password', { required: true, minLength: 8 })}
            {renderField('password_confirmation', 'Confirm Password', 'password', { required: true })}

            <button
              type="submit"
              className="btn btn-primary w-100"
              disabled={submitting}
            >
              {submitting ? 'Creating account...' : 'Create account'}
            </button>
          </form>

          <p className="text-center mt-3 mb-0">
            <Link to="/login">Already have an account? Sign in</Link>
          </p>
        </div>
      </div>
    </div>
  )
}
