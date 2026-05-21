import Vue from 'vue'
import Vuex from 'vuex'
import createPersistedState from 'vuex-persistedstate'
import auth from './modules/auth'
import tasks from './modules/tasks'
import users from './modules/users'

Vue.use(Vuex)

export default new Vuex.Store({
  modules: { auth, tasks, users },
  plugins: [
    createPersistedState({
      paths: ['auth.accessToken', 'auth.refreshToken', 'auth.user'],
    }),
  ],
  strict: process.env.NODE_ENV !== 'production',
})
