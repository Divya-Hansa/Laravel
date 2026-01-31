import api from './api'

export default {
  getAll() {
    return api.get('/vehicles')
  },

  search(q) {
    return api.get('/vehicles/search', { params: { q } })
  },

  getById(id) {
    return api.get(`/vehicles/${id}`)
  },

  update(id, data) {
    return api.put(`/vehicles/${id}`, data)
  },

  delete(id) {
    return api.delete(`/vehicles/${id}`)
  },
}
