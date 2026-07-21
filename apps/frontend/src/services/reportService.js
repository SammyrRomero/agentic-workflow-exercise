import api from './api.js'

function buildParams(filters = {}) {
  const params = {}
  for (const [key, value] of Object.entries(filters)) {
    if (value !== null && value !== undefined && value !== '') {
      params[key] = value
    }
  }
  return params
}

export function fetchReport(endpoint, filters = {}) {
  return api.get(`/reports/${endpoint}`, { params: buildParams(filters) })
}

export function exportReport(endpoint, filters = {}, format = 'pdf') {
  const params = buildParams(filters)
  const query = new URLSearchParams(params).toString()
  const url = `/api/reports/${endpoint}/export/${format}${query ? `?${query}` : ''}`
  const token = localStorage.getItem('auth_token')
  return fetch(url, {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  })
    .then((res) => {
      if (!res.ok) throw new Error('Export failed')
      return res.blob()
    })
    .then((blob) => {
      const link = document.createElement('a')
      link.href = URL.createObjectURL(blob)
      const disposition = blob.type.includes('pdf') ? '.pdf' : '.xlsx'
      link.download = `report-${endpoint.replace(/\//g, '-')}-${new Date().toISOString().slice(0, 10)}${disposition}`
      document.body.appendChild(link)
      link.click()
      document.body.removeChild(link)
      URL.revokeObjectURL(link.href)
    })
}

export function getMemberList(filters = {}) {
  return fetchReport('members', filters)
}

export function getActiveMembers(filters = {}) {
  return fetchReport('members/active', filters)
}

export function getInactiveMembers(filters = {}) {
  return fetchReport('members/inactive', filters)
}

export function getDeceasedMembers(filters = {}) {
  return fetchReport('members/deceased', filters)
}

export function getBirthdaysByMonth(filters = {}) {
  return fetchReport('members/birthdays', filters)
}

export function getMonthlyCollection(filters = {}) {
  return fetchReport('payments/monthly', filters)
}

export function getPaymentHistory(memberId, filters = {}) {
  return fetchReport(`payments/history/${memberId}`, filters)
}

export function getUnpaidFees(filters = {}) {
  return fetchReport('payments/unpaid', filters)
}

export function getCollectionSummaryByMonth(filters = {}) {
  return fetchReport('payments/summary-month', filters)
}

export function getCollectionSummaryByYear() {
  return fetchReport('payments/summary-year')
}

export function getBenefitsReleased(filters = {}) {
  return fetchReport('benefits', filters)
}

export function getBenefitHistory(memberId, filters = {}) {
  return fetchReport(`benefits/history/${memberId}`, filters)
}

export function getBenefitsSummaryByType() {
  return fetchReport('benefits/summary-type')
}

export function getBenefitsByDateRange(filters = {}) {
  return fetchReport('benefits/date-range', filters)
}

export function exportMemberList(filters = {}, format = 'pdf') {
  return exportReport('members', filters, format)
}

export function exportMonthlyCollection(filters = {}, format = 'pdf') {
  return exportReport('payments/monthly', filters, format)
}

export function exportBirthdaysByMonth(filters = {}, format = 'pdf') {
  return exportReport('members/birthdays', filters, format)
}

export function exportBenefitsReleased(filters = {}, format = 'pdf') {
  return exportReport('benefits', filters, format)
}

export function exportBenefitHistory(memberId, filters = {}, format = 'pdf') {
  return exportReport(`benefits/history/${memberId}`, filters, format)
}

export function exportBenefitsSummaryByType(filters = {}, format = 'pdf') {
  return exportReport('benefits/summary-type', filters, format)
}

export function exportBenefitsByDateRange(filters = {}, format = 'pdf') {
  return exportReport('benefits/date-range', filters, format)
}

export function exportPaymentHistory(memberId, filters = {}, format = 'pdf') {
  return exportReport(`payments/history/${memberId}`, filters, format)
}

export function exportUnpaidFees(filters = {}, format = 'pdf') {
  return exportReport('payments/unpaid', filters, format)
}

export function exportSummaryMonth(filters = {}, format = 'pdf') {
  return exportReport('payments/summary-month', filters, format)
}

export function exportSummaryYear(filters = {}, format = 'pdf') {
  return exportReport('payments/summary-year', filters, format)
}
