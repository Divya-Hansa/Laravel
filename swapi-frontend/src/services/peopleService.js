import api from './api'

export default {
  getAll() {
    return api.get('/people')
  },

  search(q) {
    return api.get('/people/search', { params: { q } })
  },

  getById(id) {
    return api.get(`/people/${id}`)
  },

  update(id, data) {
    return api.put(`/people/${id}`, data)
  },

  delete(id) {
    return api.delete(`/people/${id}`)
  },
}
