<template>
  <div class="auth-layout">
    <div class="auth-card">
      <h1 class="auth-title">TaskBoard</h1>
      <h2 class="auth-subtitle">Sign in to your account</h2>

      <form @submit.prevent="handleSubmit" novalidate>
        <div class="field">
          <label>Email</label>
          <input
            v-model="form.email"
            type="email"
            placeholder="you@example.com"
            autocomplete="email"
            :class="{ error: errors.email }"
          />
          <span v-if="errors.email" class="field-error">{{ errors.email }}</span>
        </div>

        <div class="field">
          <label>Password</label>
          <input
            v-model="form.password"
            type="password"
            placeholder="••••••••"
            autocomplete="current-password"
            :class="{ error: errors.password }"
          />
          <span v-if="errors.password" class="field-error">{{ errors.password }}</span>
        </div>

        <p v-if="serverError" class="server-error">{{ serverError }}</p>

        <button type="submit" class="btn-primary" :disabled="loading">
          <span v-if="loading">Signing in…</span>
          <span v-else>Sign in</span>
        </button>
      </form>

      <p class="auth-link">
        No account? <router-link to="/register">Register</router-link>
      </p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'LoginView',

  data() {
    return {
      form: { email: '', password: '' },
      errors: {},
      serverError: '',
      loading: false,
    }
  },

  methods: {
    validate() {
      const errors = {}
      if (!this.form.email) errors.email = 'Email is required'
      if (!this.form.password) errors.password = 'Password is required'
      this.errors = errors
      return Object.keys(errors).length === 0
    },

    async handleSubmit() {
      if (!this.validate()) return
      this.loading = true
      this.serverError = ''
      try {
        await this.$store.dispatch('auth/login', this.form)
        const redirect = this.$route.query.redirect || '/board'
        this.$router.push(redirect)
      } catch (err) {
        this.serverError = err.response?.data?.error?.message || 'Login failed'
      } finally {
        this.loading = false
      }
    },
  },
}
</script>

<style scoped>
.auth-layout {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
}

.auth-card {
  background: #fff;
  border-radius: 16px;
  padding: 48px 40px;
  width: 100%;
  max-width: 420px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.auth-title {
  margin: 0 0 4px;
  font-size: 28px;
  font-weight: 800;
  color: #1a1a2e;
}

.auth-subtitle {
  margin: 0 0 32px;
  font-size: 15px;
  color: #64748b;
  font-weight: 400;
}

.field {
  margin-bottom: 20px;
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.field label {
  font-size: 13px;
  font-weight: 600;
  color: #374151;
}

.field input {
  padding: 10px 14px;
  border: 1.5px solid #e2e8f0;
  border-radius: 8px;
  font-size: 15px;
  transition: border-color 0.15s;
  outline: none;
}

.field input:focus { border-color: #6366f1; }
.field input.error { border-color: #ef4444; }

.field-error {
  font-size: 12px;
  color: #ef4444;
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
  width: 100%;
  padding: 12px;
  background: #6366f1;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  font-weight: 600;
  transition: background 0.15s;
}

.btn-primary:hover:not(:disabled) { background: #4f46e5; }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }

.auth-link {
  text-align: center;
  margin-top: 24px;
  font-size: 14px;
  color: #64748b;
}

.auth-link a { color: #6366f1; font-weight: 600; }
</style>
