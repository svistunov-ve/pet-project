import { authApi } from '../../api/auth'
import { usersApi } from '../../api/users'

export default {
  namespaced: true,

  state: () => ({
    accessToken: null,
    refreshToken: null,
    user: null,
  }),

  getters: {
    isAuthenticated: state => !!state.accessToken,
    accessToken: state => state.accessToken,
    refreshToken: state => state.refreshToken,
    user: state => state.user,
  },

  mutations: {
    SET_TOKENS(state, { access_token, refresh_token }) {
      state.accessToken = access_token
      state.refreshToken = refresh_token
    },
    SET_USER(state, user) {
      state.user = user
    },
    CLEAR(state) {
      state.accessToken = null
      state.refreshToken = null
      state.user = null
    },
  },

  actions: {
    async login({ commit, dispatch }, credentials) {
      const { data } = await authApi.login(credentials)
      commit('SET_TOKENS', data.data)
      await dispatch('fetchMe')
    },

    async register({ commit, dispatch }, payload) {
      const { data } = await authApi.register(payload)
      commit('SET_TOKENS', data.data)
      await dispatch('fetchMe')
    },

    async fetchMe({ commit }) {
      const { data } = await usersApi.getMe()
      commit('SET_USER', data.data)
    },

    logout({ commit }) {
      commit('CLEAR')
    },
  },
}
