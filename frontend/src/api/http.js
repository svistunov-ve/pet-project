import axios from 'axios'

const http = axios.create({
  baseURL: process.env.VUE_APP_API_URL || '/api',
  timeout: 10000,
  headers: { 'Content-Type': 'application/json' },
})

export function setupInterceptors(store, router) {
  http.interceptors.request.use(config => {
    const token = store.getters['auth/accessToken']
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  })

  let isRefreshing = false
  let refreshQueue = []

  http.interceptors.response.use(
    response => response,
    async error => {
      const original = error.config

      if (error.response?.status === 401 && !original._retry) {
        if (isRefreshing) {
          return new Promise((resolve, reject) => {
            refreshQueue.push({ resolve, reject })
          }).then(token => {
            original.headers.Authorization = `Bearer ${token}`
            return http(original)
          })
        }

        original._retry = true
        isRefreshing = true

        try {
          const refreshToken = store.getters['auth/refreshToken']
          const { data } = await http.post('/auth/refresh', { refresh_token: refreshToken })
          const newToken = data.data.access_token

          store.commit('auth/SET_TOKENS', data.data)
          refreshQueue.forEach(p => p.resolve(newToken))
          refreshQueue = []
          original.headers.Authorization = `Bearer ${newToken}`

          return http(original)
        } catch {
          refreshQueue.forEach(p => p.reject(error))
          refreshQueue = []
          store.dispatch('auth/logout')
          router.push('/login')
          return Promise.reject(error)
        } finally {
          isRefreshing = false
        }
      }

      return Promise.reject(error)
    },
  )
}

export default http
