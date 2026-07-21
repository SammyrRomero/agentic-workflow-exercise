import { useState } from 'react'
import { changePassword } from '../../services/settingsService'

export default function AccountSettings() {
  const [formData, setFormData] = useState({
    current_password: '',
    new_password: '',
    new_password_confirmation: '',
  })
  const [errors, setErrors] = useState({})
  const [updating, setUpdating] = useState(false)
  const [message, setMessage] = useState(null)

  const handleChange = (e) => {
    setFormData((prev) => ({ ...prev, [e.target.name]: e.target.value }))
    setErrors((prev) => ({ ...prev, [e.target.name]: '' }))
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setUpdating(true)
    setMessage(null)
    setErrors({})

    if (formData.new_password !== formData.new_password_confirmation) {
      setErrors({ new_password_confirmation: 'The new password confirmation does not match.' })
      setUpdating(false)
      return
    }

    try {
      await changePassword(formData)
      setMessage({ type: 'success', text: 'Password updated successfully.' })
      setFormData({ current_password: '', new_password: '', new_password_confirmation: '' })
    } catch (err) {
      const responseErrors = err.response?.data?.error
      if (typeof responseErrors === 'object') {
        setErrors(responseErrors)
      } else if (typeof responseErrors === 'string') {
        setMessage({ type: 'danger', text: responseErrors })
      } else {
        setMessage({ type: 'danger', text: 'Failed to update password. Please try again.' })
      }
    } finally {
      setUpdating(false)
    }
  }

  const fieldClass = (name) =>
    `form-control${errors[name] ? ' is-invalid' : ''}`

  return (
    <div>
      <h5 className="mb-3">Change Password</h5>

      {message && (
        <div className={`alert alert-${message.type} alert-dismissible py-2`} role="alert">
          {message.text}
          <button type="button" className="btn-close" onClick={() => setMessage(null)} aria-label="Close"></button>
        </div>
      )}

      <form onSubmit={handleSubmit} style={{ maxWidth: 450 }}>
        <div className="mb-3">
          <label htmlFor="current_password" className="form-label">Current Password</label>
          <input
            id="current_password"
            name="current_password"
            type="password"
            className={fieldClass('current_password')}
            value={formData.current_password}
            onChange={handleChange}
            required
          />
          {errors.current_password && (
            <div className="invalid-feedback">{errors.current_password}</div>
          )}
        </div>

        <div className="mb-3">
          <label htmlFor="new_password" className="form-label">New Password</label>
          <input
            id="new_password"
            name="new_password"
            type="password"
            className={fieldClass('new_password')}
            value={formData.new_password}
            onChange={handleChange}
            required
            minLength={8}
          />
          {errors.new_password && (
            <div className="invalid-feedback">{errors.new_password}</div>
          )}
        </div>

        <div className="mb-3">
          <label htmlFor="new_password_confirmation" className="form-label">Confirm New Password</label>
          <input
            id="new_password_confirmation"
            name="new_password_confirmation"
            type="password"
            className={fieldClass('new_password_confirmation')}
            value={formData.new_password_confirmation}
            onChange={handleChange}
            required
          />
          {errors.new_password_confirmation && (
            <div className="invalid-feedback">{errors.new_password_confirmation}</div>
          )}
        </div>

        <button type="submit" className="btn btn-primary" disabled={updating}>
          {updating ? (
            <>
              <span className="spinner-border spinner-border-sm me-2" role="status" />
              Updating...
            </>
          ) : (
            'Update Password'
          )}
        </button>
      </form>
    </div>
  )
}
