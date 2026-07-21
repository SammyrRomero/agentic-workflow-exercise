import { useState, useRef } from 'react'
import { restoreBackup } from '../../services/settingsService'

export default function RestoreSection() {
  const [file, setFile] = useState(null)
  const [restoring, setRestoring] = useState(false)
  const [message, setMessage] = useState(null)
  const [showConfirm, setShowConfirm] = useState(false)
  const fileInputRef = useRef(null)

  const handleFileChange = (e) => {
    setFile(e.target.files[0])
    setMessage(null)
  }

  const handleRestoreClick = (e) => {
    e.preventDefault()
    if (!file) return
    setShowConfirm(true)
  }

  const confirmRestore = async () => {
    setShowConfirm(false)
    setRestoring(true)
    setMessage(null)
    try {
      const response = await restoreBackup(file)
      const msg = response.data.data.message || 'Restore completed successfully.'
      setMessage({ type: 'success', text: msg + ' Please reload the application.' })
      setFile(null)
      if (fileInputRef.current) fileInputRef.current.value = ''
    } catch (err) {
      const errorText = err.response?.data?.error || 'Restore failed. Please try again.'
      setMessage({ type: 'danger', text: errorText })
    } finally {
      setRestoring(false)
    }
  }

  const handleReload = () => {
    window.location.reload()
  }

  return (
    <div>
      {message && (
        <div className={`alert alert-${message.type} alert-dismissible py-2`} role="alert">
          {message.text}
          {message.type === 'success' && (
            <button className="btn btn-sm btn-outline-primary ms-3" onClick={handleReload}>
              Reload Now
            </button>
          )}
          <button type="button" className="btn-close" onClick={() => setMessage(null)} aria-label="Close"></button>
        </div>
      )}

      <h5 className="mb-3">Restore Database from Backup</h5>
      <p className="text-muted mb-3">
        Select a previously created backup file to restore the database. This will replace all existing data.
      </p>

      <form onSubmit={handleRestoreClick}>
        <div className="mb-3">
          <label htmlFor="backupFile" className="form-label">Backup File</label>
          <input
            ref={fileInputRef}
            id="backupFile"
            type="file"
            className="form-control"
            accept=".sql,.txt,.csv"
            onChange={handleFileChange}
            required
          />
        </div>

        <button
          type="submit"
          className="btn btn-warning"
          disabled={!file || restoring}
        >
          {restoring ? (
            <>
              <span className="spinner-border spinner-border-sm me-2" role="status" />
              Restoring...
            </>
          ) : (
            'Restore Backup'
          )}
        </button>
      </form>

      {showConfirm && (
        <div
          className="modal d-block"
          tabIndex="-1"
          style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}
        >
          <div className="modal-dialog modal-dialog-centered">
            <div className="modal-content">
              <div className="modal-header">
                <h5 className="modal-title">Confirm Restore</h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setShowConfirm(false)}
                  aria-label="Close"
                ></button>
              </div>
              <div className="modal-body">
                <p className="mb-0">
                  Are you sure you want to restore the database from this backup?
                  This will replace all existing data.
                </p>
              </div>
              <div className="modal-footer">
                <button
                  type="button"
                  className="btn btn-secondary"
                  onClick={() => setShowConfirm(false)}
                >
                  Cancel
                </button>
                <button
                  type="button"
                  className="btn btn-danger"
                  onClick={confirmRestore}
                >
                  Yes, Restore
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
