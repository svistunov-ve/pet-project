<template>
  <div class="page">
    <app-navbar />

    <main class="profile-main">
      <div class="form-card">
        <h1>My Profile</h1>

        <form @submit.prevent="handleSubmit" novalidate>
          <div class="field">
            <label>Full name</label>
            <input v-model="form.name" type="text" :class="{ error: errors.name }" />
            <span v-if="errors.name" class="field-error">{{ errors.name }}</span>
          </div>

          <div class="field">
            <label>Email</label>
            <input :value="user && user.email" type="email" disabled class="disabled" />
          </div>

          <div class="field">
            <label>New password <span class="hint">(leave blank to keep current)</span></label>
            <input v-model="form.password" type="password" placeholder="Min 8 characters" />
          </div>

          <p v-if="successMsg" class="success-msg">{{ successMsg }}</p>
          <p v-if="serverError" class="server-error">{{ serverError }}</p>

          <button type="submit" class="btn-primary" :disabled="loading">
            {{ loading ? 'Saving…' : 'Save changes' }}
          </button>
        </form>
      </div>
    </main>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import AppNavbar from '../components/common/AppNavbar.vue'

export default {
  name: 'ProfileView',
  components: { AppNavbar },

  data() {
    return {
      form: { name: '', password: '' },
      errors: {},
      serverError: '',
      successMsg: '',
      loading: false,
    }
  },

  computed: {
    ...mapGetters({ user: 'auth/user' }),
  },

  mounted() {
    if (this.user) this.form.name = this.user.name
  },

  methods: {
    validate() {
      const errors = {}
      if (!this.form.name || this.form.name.length < 2) errors.name = 'Name must be at least 2 characters'
      if (this.form.password && this.form.password.length < 8) errors.password = 'Password must be at least 8 characters'
      this.errors = errors
      return Object.keys(errors).length === 0
    },

    async handleSubmit() {
      if (!this.validate()) return
      this.loading = true
      this.serverError = ''
      this.successMsg = ''

      const payload = { name: this.form.name }
      if (this.form.password) payload.password = this.form.password

      try {
        const user = await this.$store.dispatch('users/updateProfile', payload)
        this.$store.commit('auth/SET_USER', user)
        this.form.password = ''
        this.successMsg = 'Profile updated successfully!'
        setTimeout(() => { this.successMsg = '' }, 3000)
      } catch (err) {
        this.serverError = err.response?.data?.error?.message || 'Failed to update profile'
      } finally {
        this.loading = false
      }
    },
  },
}
</script>

<style scoped>
.page { min-height: 100vh; background: #f5f7fa; }

.profile-main {
  max-width: 540px;
  margin: 0 auto;
  padding: 32px 24px;
}

.form-card {
  background: #fff;
  border-radius: 16px;
  padding: 36px;
  box-shadow: 0 4px 24px rgba(0,0,0,0.08);
}

h1 { margin: 0 0 28px; font-size: 22px; font-weight: 800; color: #1a1a2e; }

.field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 20px; }
.field label { font-size: 13px; font-weight: 600; color: #374151; }
.hint { color: #94a3b8; font-weight: 400; }

.field input {
  padding: 10px 14px;
  border: 1.5px solid #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
  outline: none;
  transition: border-color 0.15s;
}

.field input:focus { border-color: #6366f1; }
.field input.error { border-color: #ef4444; }
.field input.disabled { background: #f8fafc; color: #94a3b8; cursor: not-allowed; }

.field-error { font-size: 12px; color: #ef4444; }

.success-msg {
  background: #f0fdf4;
  color: #16a34a;
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 16px;
}

.server-error {
  background: #fef2f2;
  color: #dc2626;
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 16px;
}

.btn-primary {
  padding: 11px 24px;
  background: #6366f1;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  transition: background 0.15s;
}

.btn-primary:hover:not(:disabled) { background: #4f46e5; }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
</style>
