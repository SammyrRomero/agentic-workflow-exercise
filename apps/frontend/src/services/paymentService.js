import api from './api.js'

export function recordPayment(memberId, data) {
  return api.post(`/members/${memberId}/payments`, data)
}

export function getPaymentHistory(memberId, params = {}) {
  return api.get(`/members/${memberId}/payments`, { params })
}

export function getOutstandingMonths(memberId, params = {}) {
  return api.get(`/members/${memberId}/payments/outstanding`, { params })
}

export function searchPayments(params = {}) {
  return api.get('/payments', { params })
}
