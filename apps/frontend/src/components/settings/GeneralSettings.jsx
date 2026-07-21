import { useState, useEffect, useCallback } from 'react'
import { getSettings, updateSettings, uploadLogo } from '../../services/settingsService'

export default function GeneralSettings() {
  const [formData, setFormData] = useState({
    association_name: '',
    association_address: '',
    contact_number: '',
    email_address: '',
    default_membership_fee: '',
    currency_symbol: '₱',
  })
  const [logoFile, setLogoFile] = useState(null)
  const [logoPreview, setLogoPreview] = useState(null)
  const [loading, setLoading] = useState(true)
  const [saving, setSaving] = useState(false)
  const [errors, setErrors] = useState({})
  const [message, setMessage] = useState(null)

  const fetchSettings = useCallback(async () => {
    setLoading(true)
    try {
      const response = await getSettings()
      const settings = response.data.data.settings || {}
      const general = settings.general || {}
      const payment = settings.payment || {}

      setFormData({
        association_name: general.association_name || '',
        association_address: general.association_address || '',
        contact_number: general.contact_number || '',
        email_address: general.email_address || '',
        default_membership_fee: payment.default_membership_fee || '',
        currency_symbol: payment.currency_symbol || '₱',
      })

      if (general.association_logo) {
        setLogoPreview(general.association_logo)
      }
    } catch {
      setMessage({ type: 'danger', text: 'Failed to load settings.' })
    } finally {
      setLoading(false)
    }
  }, [])

  useEffect(() => {
    fetchSettings()
  }, [fetchSettings])

  const handleChange = (e) => {
    setFormData((prev) => ({ ...prev, [e.target.name]: e.target.value }))
    setErrors((prev) => ({ ...prev, [e.target.name]: '' }))
  }

  const handleLogoChange = (e) => {
    const file = e.target.files[0]
    if (file) {
      setLogoFile(file)
      setLogoPreview(URL.createObjectURL(file))
    }
  }

  const handleSave = async (e) => {
    e.preventDefault()
    setSaving(true)
    setMessage(null)
    setErrors({})

    try {
      await updateSettings(formData)
      setMessage({ type: 'success', text: 'Settings updated successfully.' })
    } catch (err) {
      const responseErrors = err.response?.data?.error
      if (typeof responseErrors === 'object') {
        setErrors(responseErrors)
      } else if (typeof responseErrors === 'string') {
        setMessage({ type: 'danger', text: responseErrors })
      } else {
        setMessage({ type: 'danger', text: 'Failed to update settings.' })
      }
    } finally {
      setSaving(false)
    }
  }

  const handleUploadLogo = async () => {
    if (!logoFile) return
    setSaving(true)
    setMessage(null)
    try {
      const response = await uploadLogo(logoFile)
      setLogoPreview(response.data.data.logo_url)
      setLogoFile(null)
      setMessage({ type: 'success', text: 'Logo updated successfully.' })
    } catch (err) {
      setMessage({ type: 'danger', text: err.response?.data?.error || 'Failed to upload logo.' })
    } finally {
      setSaving(false)
    }
  }

  const fieldClass = (name) =>
    `form-control${errors[name] ? ' is-invalid' : ''}`

  if (loading) {
    return (
      <div className="text-center py-5">
        <div className="spinner-border text-primary" role="status">
          <span className="visually-hidden">Loading...</span>
        </div>
      </div>
    )
  }

  return (
    <div>
      <h5 className="mb-3">General Settings</h5>

      {message && (
        <div className={`alert alert-${message.type} alert-dismissible py-2`} role="alert">
          {message.text}
          <button type="button" className="btn-close" onClick={() => setMessage(null)} aria-label="Close"></button>
        </div>
      )}

      <form onSubmit={handleSave} style={{ maxWidth: 600 }}>
        <div className="mb-3">
          <label htmlFor="association_name" className="form-label">Association Name</label>
          <input
            id="association_name"
            name="association_name"
            type="text"
            className={fieldClass('association_name')}
            value={formData.association_name}
            onChange={handleChange}
            required
          />
          {errors.association_name && (
            <div className="invalid-feedback">{errors.association_name}</div>
          )}
        </div>

        <div className="mb-3">
          <label htmlFor="association_address" className="form-label">Association Address</label>
          <textarea
            id="association_address"
            name="association_address"
            className={fieldClass('association_address')}
            value={formData.association_address}
            onChange={handleChange}
            rows={3}
            required
          />
          {errors.association_address && (
            <div className="invalid-feedback">{errors.association_address}</div>
          )}
        </div>

        <div className="mb-3">
          <label htmlFor="contact_number" className="form-label">Contact Number</label>
          <input
            id="contact_number"
            name="contact_number"
            type="text"
            className={fieldClass('contact_number')}
            value={formData.contact_number}
            onChange={handleChange}
            required
          />
          {errors.contact_number && (
            <div className="invalid-feedback">{errors.contact_number}</div>
          )}
        </div>

        <div className="mb-3">
          <label htmlFor="email_address" className="form-label">Email Address (optional)</label>
          <input
            id="email_address"
            name="email_address"
            type="email"
            className={fieldClass('email_address')}
            value={formData.email_address}
            onChange={handleChange}
          />
          {errors.email_address && (
            <div className="invalid-feedback">{errors.email_address}</div>
          )}
        </div>

        <div className="row mb-3">
          <div className="col">
            <label htmlFor="default_membership_fee" className="form-label">Default Membership Fee</label>
            <input
              id="default_membership_fee"
              name="default_membership_fee"
              type="number"
              step="0.01"
              min="0"
              className={fieldClass('default_membership_fee')}
              value={formData.default_membership_fee}
              onChange={handleChange}
              required
            />
            {errors.default_membership_fee && (
              <div className="invalid-feedback">{errors.default_membership_fee}</div>
            )}
          </div>
          <div className="col">
            <label htmlFor="currency_symbol" className="form-label">Currency Symbol</label>
            <input
              id="currency_symbol"
              name="currency_symbol"
              type="text"
              className={fieldClass('currency_symbol')}
              value={formData.currency_symbol}
              onChange={handleChange}
              maxLength={10}
              required
            />
            {errors.currency_symbol && (
              <div className="invalid-feedback">{errors.currency_symbol}</div>
            )}
          </div>
        </div>

        <button type="submit" className="btn btn-primary" disabled={saving}>
          {saving ? (
            <>
              <span className="spinner-border spinner-border-sm me-2" role="status" />
              Saving...
            </>
          ) : (
            'Save Settings'
          )}
        </button>
      </form>

      <hr className="my-4" />

      <h5 className="mb-3">Association Logo</h5>
      <div className="mb-3">
        {logoPreview && (
          <div className="mb-2">
            <img
              src={logoPreview}
              alt="Association Logo"
              style={{ maxHeight: 100, maxWidth: 200, objectFit: 'contain' }}
              className="border rounded"
            />
          </div>
        )}
        <div className="d-flex align-items-center gap-2">
          <input
            id="logo"
            type="file"
            className="form-control"
            accept="image/jpeg,image/png,image/gif"
            onChange={handleLogoChange}
            style={{ maxWidth: 300 }}
          />
          <button
            type="button"
            className="btn btn-outline-primary"
            onClick={handleUploadLogo}
            disabled={!logoFile || saving}
          >
            Upload Logo
          </button>
        </div>
        <small className="text-muted">Accepted formats: JPG, PNG, GIF. Max size: 2MB.</small>
      </div>
    </div>
  )
}
