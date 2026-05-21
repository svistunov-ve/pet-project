import http from './http'

export const usersApi = {
  getMe: () => http.get('/users/me'),
  update: (payload) => http.put('/users/me', payload),
  getAll: () => http.get('/users'),
}
