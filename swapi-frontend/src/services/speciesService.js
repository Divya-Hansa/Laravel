import api from './api'

export default {
  getAll() {
    return api.get('/species')
  },

  search(q) {
    return api.get('/species/search', { params: { q } })
  },

  getById(id) {
    return api.get(`/species/${id}`)
  },

  update(id, data) {
    return api.put(`/species/${id}`, data)
  },

  delete(id) {
    return api.delete(`/species/${id}`)
  },
}
