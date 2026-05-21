import Vue from 'vue'
import App from './App.vue'
import router from './router'
import store from './store'
import { setupInterceptors } from './api/http'

Vue.config.productionTip = false

setupInterceptors(store, router)

new Vue({
  router,
  store,
  render: h => h(App),
}).$mount('#app')
