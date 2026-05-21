import { usersApi } from '../../api/users'

export default {
  namespaced: true,

  state: () => ({
    list: [],
  }),

  getters: {
    list: state => state.list,
    byId: state => id => state.list.find(u => u.id === id),
  },

  mutations: {
    SET_USERS(state, users) {
      state.list = users
    },
    UPDATE_ME(state, user) {
      const idx = state.list.findIndex(u => u.id === user.id)
      if (idx !== -1) state.list.splice(idx, 1, user)
    },
  },

  actions: {
    async fetchUsers({ commit }) {
      const { data } = await usersApi.getAll()
      commit('SET_USERS', data.data)
    },

    async updateProfile({ commit }, payload) {
      const { data } = await usersApi.update(payload)
      commit('UPDATE_ME', data.data)
      return data.data
    },
  },
}
