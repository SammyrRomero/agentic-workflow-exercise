import api from './api.js'

export function recordBenefit(memberId, data) {
  return api.post(`/members/${memberId}/benefits`, data)
}

export function getMemberBenefits(memberId) {
  return api.get(`/members/${memberId}/benefits`)
}

export function getBenefit(memberId, benefitId) {
  return api.get(`/members/${memberId}/benefits/${benefitId}`)
}

export function updateBenefit(memberId, benefitId, data) {
  return api.put(`/members/${memberId}/benefits/${benefitId}`, data)
}

export function deleteBenefit(memberId, benefitId) {
  return api.delete(`/members/${memberId}/benefits/${benefitId}`)
}
