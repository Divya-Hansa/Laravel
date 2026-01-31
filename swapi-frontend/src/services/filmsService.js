import api from './api'

export default {
  getAll() {
    return api.get('/films')
  },

  search(q) {
    return api.get('/films/search', { params: { q } })
  },

  getById(id) {
    return api.get(`/films/${id}`)
  },

  update(id, data) {
    return api.put(`/films/${id}`, data)
  },

  delete(id) {
    return api.delete(`/films/${id}`)
  },
}
