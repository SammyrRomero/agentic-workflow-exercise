import api from './api.js'

export function getMembers(params = {}) {
  return api.get('/members', { params })
}

export function getMember(id) {
  return api.get(`/members/${id}`)
}

export function createMember(data) {
  return api.post('/members', data)
}

export function updateMember(id, data) {
  return api.put(`/members/${id}`, data)
}

export function deleteMember(id) {
  return api.delete(`/members/${id}`)
}

export function restoreMember(id) {
  return api.patch(`/members/${id}/restore`)
}
