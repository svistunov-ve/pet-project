<template>
  <nav class="navbar">
    <div class="navbar-inner">
      <router-link to="/board" class="navbar-brand">TaskBoard</router-link>

      <div class="navbar-links">
        <router-link to="/board" exact-active-class="active">Board</router-link>
        <router-link to="/tasks/new" class="btn-new">+ New Task</router-link>
      </div>

      <div class="navbar-user">
        <span class="user-name">{{ user && user.name }}</span>
        <div class="user-menu">
          <router-link to="/profile">Profile</router-link>
          <button @click="logout">Logout</button>
        </div>
      </div>
    </div>
  </nav>
</template>

<script>
import { mapGetters } from 'vuex'

export default {
  name: 'AppNavbar',

  computed: {
    ...mapGetters({ user: 'auth/user' }),
  },

  methods: {
    logout() {
      this.$store.dispatch('auth/logout')
      this.$router.push('/login')
    },
  },
}
</script>

<style scoped>
.navbar {
  background: #1a1a2e;
  padding: 0 24px;
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}

.navbar-inner {
  max-width: 1280px;
  margin: 0 auto;
  height: 56px;
  display: flex;
  align-items: center;
  gap: 24px;
}

.navbar-brand {
  font-weight: 800;
  font-size: 18px;
  color: #6366f1;
  letter-spacing: -0.5px;
}

.navbar-links {
  display: flex;
  align-items: center;
  gap: 16px;
  flex: 1;
}

.navbar-links a {
  color: #94a3b8;
  font-size: 14px;
  font-weight: 500;
  transition: color 0.15s;
}

.navbar-links a:hover,
.navbar-links a.active { color: #fff; }

.btn-new {
  margin-left: auto;
  background: #6366f1 !important;
  color: #fff !important;
  padding: 7px 16px;
  border-radius: 8px;
  font-weight: 600 !important;
  font-size: 13px !important;
}

.btn-new:hover { background: #4f46e5 !important; }

.navbar-user {
  position: relative;
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
}

.user-name {
  color: #e2e8f0;
  font-size: 14px;
  font-weight: 500;
}

.user-menu {
  display: flex;
  align-items: center;
  gap: 12px;
}

.user-menu a,
.user-menu button {
  color: #94a3b8;
  font-size: 13px;
  background: none;
  border: none;
  padding: 0;
  transition: color 0.15s;
}

.user-menu a:hover,
.user-menu button:hover { color: #fff; }
</style>
