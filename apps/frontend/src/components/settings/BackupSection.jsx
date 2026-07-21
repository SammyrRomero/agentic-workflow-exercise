import { useState, useEffect, useCallback } from 'react'
import { createBackup, getBackups, downloadBackup, deleteBackup } from '../../services/settingsService'

export default function BackupSection() {
  const [backups, setBackups] = useState([])
  const [lastBackup, setLastBackup] = useState(null)
  const [loading, setLoading] = useState(true)
  const [creating, setCreating] = useState(false)
  const [message, setMessage] = useState(null)
  const [deleteConfirm, setDeleteConfirm] = useState(null)

  const fetchBackups = useCallback(async () => {
    setLoading(true)
    try {
      const response = await getBackups()
      setBackups(response.data.data.backups || [])
      setLastBackup(response.data.data.last_backup_at)
    } catch {
      setMessage({ type: 'danger', text: 'Failed to load backup history.' })
    } finally {
      setLoading(false)
    }
  }, [])

  useEffect(() => {
    fetchBackups()
  }, [fetchBackups])

  const handleCreateBackup = async () => {
    setCreating(true)
    setMessage(null)
    try {
      await createBackup()
      setMessage({ type: 'success', text: 'Backup created successfully.' })
      await fetchBackups()
    } catch (err) {
      const errorText = err.response?.data?.error || 'Backup failed. Please try again.'
      setMessage({ type: 'danger', text: errorText })
    } finally {
      setCreating(false)
    }
  }

  const handleDownload = async (id) => {
    try {
      await downloadBackup(id)
    } catch {
      setMessage({ type: 'danger', text: 'Failed to download backup file.' })
    }
  }

  const handleDelete = async (id) => {
    try {
      await deleteBackup(id)
      setMessage({ type: 'success', text: 'Backup record deleted.' })
      setDeleteConfirm(null)
      await fetchBackups()
    } catch {
      setMessage({ type: 'danger', text: 'Failed to delete backup record.' })
      setDeleteConfirm(null)
    }
  }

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
      {message && (
        <div className={`alert alert-${message.type} alert-dismissible py-2`} role="alert">
          {message.text}
          <button type="button" className="btn-close" onClick={() => setMessage(null)} aria-label="Close"></button>
        </div>
      )}

      <div className="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h5 className="mb-1">Database Backup</h5>
          {lastBackup ? (
            <small className="text-muted">Last backup: {new Date(lastBackup).toLocaleString()}</small>
          ) : (
            <small className="text-muted">No backups have been created</small>
          )}
        </div>
        <button
          className="btn btn-primary"
          onClick={handleCreateBackup}
          disabled={creating}
        >
          {creating ? (
            <>
              <span className="spinner-border spinner-border-sm me-2" role="status" />
              Creating...
            </>
          ) : (
            'Create Backup'
          )}
        </button>
      </div>

      {backups.length > 0 ? (
        <div className="table-responsive">
          <table className="table table-hover">
            <thead>
              <tr>
                <th>Filename</th>
                <th>Size</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              {backups.map((backup) => (
                <tr key={backup.id}>
                  <td>{backup.filename}</td>
                  <td>{backup.file_size ? (backup.file_size / 1024).toFixed(1) + ' KB' : '-'}</td>
                  <td>
                    <span className={`badge bg-${backup.status === 'success' ? 'success' : 'danger'}`}>
                      {backup.status}
                    </span>
                  </td>
                  <td>{new Date(backup.created_at).toLocaleString()}</td>
                  <td className="d-flex gap-1">
                    {backup.status === 'success' && (
                      <button
                        className="btn btn-sm btn-outline-primary"
                        onClick={() => handleDownload(backup.id)}
                      >
                        Download
                      </button>
                    )}
                    <button
                      className="btn btn-sm btn-outline-danger"
                      onClick={() => setDeleteConfirm(backup.id)}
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
        <p className="text-muted text-center py-3">No backups have been created yet.</p>
      )}

      {deleteConfirm && (
        <div
          className="modal d-block"
          tabIndex="-1"
          style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}
        >
          <div className="modal-dialog modal-dialog-centered">
            <div className="modal-content">
              <div className="modal-header">
                <h5 className="modal-title">Confirm Delete</h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setDeleteConfirm(null)}
                  aria-label="Close"
                ></button>
              </div>
              <div className="modal-body">
                <p className="mb-0">Delete this backup record? The backup file will also be removed.</p>
              </div>
              <div className="modal-footer">
                <button
                  type="button"
                  className="btn btn-secondary"
                  onClick={() => setDeleteConfirm(null)}
                >
                  Cancel
                </button>
                <button
                  type="button"
                  className="btn btn-danger"
                  onClick={() => handleDelete(deleteConfirm)}
                >
                  Delete
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
