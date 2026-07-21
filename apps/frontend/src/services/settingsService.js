import api from './api.js'

export function getBackups() {
  return api.get('/backup')
}

export function createBackup() {
  return api.post('/backup')
}

export function downloadBackup(id) {
  const token = localStorage.getItem('auth_token')
  return fetch(`/api/backup/${id}/download`, {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  })
    .then((res) => {
      if (!res.ok) throw new Error('Download failed')
      return res.blob()
    })
    .then((blob) => {
      const link = document.createElement('a')
      link.href = URL.createObjectURL(blob)
      link.download = `backup-${id}.sql`
      document.body.appendChild(link)
      link.click()
      document.body.removeChild(link)
      URL.revokeObjectURL(link.href)
    })
}

export function deleteBackup(id) {
  return api.delete(`/backup/${id}`)
}

export function restoreBackup(file) {
  const formData = new FormData()
  formData.append('backup_file', file)
  return api.post('/backup/restore', formData, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
}

export function getSettings() {
  return api.get('/settings')
}

export function updateSettings(data) {
  return api.put('/settings', data)
}

export function uploadLogo(file) {
  const formData = new FormData()
  formData.append('logo', file)
  return api.post('/settings/logo', formData, {
    headers: { 'Content-Type': 'multipart/form-data' },
  })
}

export function changePassword(data) {
  return api.post('/password/change', data)
}

export function getSystemInfo() {
  return api.get('/system/info')
}

export function getAssociationInfo() {
  return api.get('/association-info')
}
