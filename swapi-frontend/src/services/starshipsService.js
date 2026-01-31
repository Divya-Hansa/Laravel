import api from './api'

export default {
  getAll() {
    return api.get('/starships')
  },

  search(q) {
    return api.get('/starships/search', { params: { q } })
  },

  getById(id) {
    return api.get(`/starships/${id}`)
  },

  update(id, data) {
    return api.put(`/starships/${id}`, data)
  },

  delete(id) {
    return api.delete(`/starships/${id}`)
  },
}
