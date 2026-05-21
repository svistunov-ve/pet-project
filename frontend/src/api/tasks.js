import http from './http'

export const tasksApi = {
  getList: (params) => http.get('/tasks', { params }),
  getById: (id) => http.get(`/tasks/${id}`),
  create: (payload) => http.post('/tasks', payload),
  update: (id, payload) => http.put(`/tasks/${id}`, payload),
  changeStatus: (id, status) => http.patch(`/tasks/${id}/status`, { status }),
  delete: (id) => http.delete(`/tasks/${id}`),
}
