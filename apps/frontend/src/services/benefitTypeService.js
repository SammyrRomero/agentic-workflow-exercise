import api from './api.js'

export function getBenefitTypes(params = {}) {
  return api.get('/benefit-types', { params })
}

export function getBenefitType(id) {
  return api.get(`/benefit-types/${id}`)
}

export function createBenefitType(data) {
  return api.post('/benefit-types', data)
}

export function updateBenefitType(id, data) {
  return api.put(`/benefit-types/${id}`, data)
}

export function deleteBenefitType(id) {
  return api.delete(`/benefit-types/${id}`)
}
