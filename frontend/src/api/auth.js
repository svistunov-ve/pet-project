import http from './http'

export const authApi = {
  register: (payload) => http.post('/auth/register', payload),
  login: (payload) => http.post('/auth/login', payload),
  refresh: (refreshToken) => http.post('/auth/refresh', { refresh_token: refreshToken }),
}
