import { useState, useEffect } from 'react'
import { getSystemInfo } from '../../services/settingsService'

const LABEL_MAP = {
  system_name: 'System Name',
  system_version: 'System Version',
  database_type: 'Database Type',
  database_file_location: 'Database File Location',
  laravel_version: 'Laravel Version',
  php_version: 'PHP Version',
  application_environment: 'Application Environment',
  last_backup_at: 'Last Backup Date and Time',
}

export default function SystemInfo() {
  const [info, setInfo] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)

  useEffect(() => {
    let cancelled = false

    async function fetchInfo() {
      try {
        setLoading(true)
        const response = await getSystemInfo()
        if (!cancelled) setInfo(response.data.data)
      } catch (err) {
        if (!cancelled) setError(err.response?.data?.error || 'Failed to load system information.')
      } finally {
        if (!cancelled) setLoading(false)
      }
    }

    fetchInfo()
    return () => { cancelled = true }
  }, [])

  if (loading) {
    return (
      <div className="text-center py-5">
        <div className="spinner-border text-primary" role="status">
          <span className="visually-hidden">Loading...</span>
        </div>
      </div>
    )
  }

  if (error) {
    return <div className="alert alert-danger" role="alert">{error}</div>
  }

  return (
    <div>
      <h5 className="mb-3">System Information</h5>

      <div className="table-responsive">
        <table className="table table-bordered">
          <tbody>
            {info &&
              Object.entries(LABEL_MAP).map(([key, label]) => (
                <tr key={key}>
                  <th style={{ width: 250, backgroundColor: '#f8f9fa' }}>{label}</th>
                  <td>{info[key] ?? '-'}</td>
                </tr>
              ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
