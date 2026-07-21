import api from './api.js'

export function getDashboardData() {
  return api.get('/dashboard')
}
