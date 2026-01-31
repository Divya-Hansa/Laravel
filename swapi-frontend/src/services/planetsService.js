import api from './api'

export default {
  getAll() {
    return api.get('/planets')
  },

  search(q) {
    return api.get('/planets/search', { params: { q } })
  },

  getById(id) {
    return api.get(`/planets/${id}`)
  },

  update(id, data) {
    return api.put(`/planets/${id}`, data)
  },

  delete(id) {
    return api.delete(`/planets/${id}`)
  },
}
