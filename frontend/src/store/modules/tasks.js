import { tasksApi } from '../../api/tasks'

export default {
  namespaced: true,

  state: () => ({
    items: [],
    total: 0,
    totalPages: 0,
    currentPage: 0,
    loading: false,
    filters: {
      status: '',
      priority: '',
      search: '',
    },
  }),

  getters: {
    all: state => state.items,
    byStatus: state => status => state.items.filter(t => t.status === status),
    total: state => state.total,
    loading: state => state.loading,
    filters: state => state.filters,
  },

  mutations: {
    SET_TASKS(state, { items, total, totalPages, page }) {
      state.items = items
      state.total = total
      state.totalPages = totalPages
      state.currentPage = page
    },
    SET_LOADING(state, val) {
      state.loading = val
    },
    SET_FILTER(state, { key, value }) {
      state.filters[key] = value
    },
    RESET_FILTERS(state) {
      state.filters = { status: '', priority: '', search: '' }
    },
    ADD_TASK(state, task) {
      state.items.unshift(task)
      state.total++
    },
    UPDATE_TASK(state, updated) {
      const idx = state.items.findIndex(t => t.id === updated.id)
      if (idx !== -1) {
        state.items.splice(idx, 1, updated)
      }
    },
    REMOVE_TASK(state, id) {
      state.items = state.items.filter(t => t.id !== id)
      state.total = Math.max(0, state.total - 1)
    },
  },

  actions: {
    async fetchTasks({ commit, state }, page = 0) {
      commit('SET_LOADING', true)
      try {
        const params = { page, per_page: 20 }
        Object.entries(state.filters).forEach(([k, v]) => {
          if (v) params[k] = v
        })
        const { data } = await tasksApi.getList(params)
        commit('SET_TASKS', {
          items: data.data,
          total: data.meta.total,
          totalPages: data.meta.total_pages,
          page: data.meta.page,
        })
      } finally {
        commit('SET_LOADING', false)
      }
    },

    async createTask({ commit }, payload) {
      const { data } = await tasksApi.create(payload)
      commit('ADD_TASK', data.data)
      return data.data
    },

    async updateTask({ commit }, { id, payload }) {
      const { data } = await tasksApi.update(id, payload)
      commit('UPDATE_TASK', data.data)
      return data.data
    },

    async changeStatus({ commit }, { id, status }) {
      const { data } = await tasksApi.changeStatus(id, status)
      commit('UPDATE_TASK', data.data)
      return data.data
    },

    async deleteTask({ commit }, id) {
      await tasksApi.delete(id)
      commit('REMOVE_TASK', id)
    },
  },
}
