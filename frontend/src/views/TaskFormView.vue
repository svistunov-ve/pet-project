<template>
  <div class="page">
    <app-navbar />

    <main class="form-main">
      <div class="form-card">
        <div class="form-head">
          <button class="btn-back" @click="$router.back()">← Back</button>
          <h1>{{ isEdit ? 'Edit Task' : 'New Task' }}</h1>
        </div>

        <form @submit.prevent="handleSubmit" novalidate>
          <div class="field">
            <label>Title <span class="req">*</span></label>
            <input v-model="form.title" type="text" placeholder="Task title" :class="{ error: errors.title }" />
            <span v-if="errors.title" class="field-error">{{ errors.title }}</span>
          </div>

          <div class="field">
            <label>Description</label>
            <textarea v-model="form.description" rows="4" placeholder="Optional description…" />
          </div>

          <div class="row-2">
            <div class="field">
              <label>Status</label>
              <select v-model="form.status">
                <option value="todo">To Do</option>
                <option value="in_progress">In Progress</option>
                <option value="review">Review</option>
                <option value="done">Done</option>
              </select>
            </div>

            <div class="field">
              <label>Priority</label>
              <select v-model="form.priority">
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
              </select>
            </div>
          </div>

          <div class="row-2">
            <div class="field">
              <label>Assignee</label>
              <select v-model="form.assignee_id">
                <option :value="null">Unassigned</option>
                <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
              </select>
            </div>

            <div class="field">
              <label>Due date</label>
              <input v-model="form.due_date" type="date" />
            </div>
          </div>

          <p v-if="serverError" class="server-error">{{ serverError }}</p>

          <div class="form-footer">
            <button type="button" class="btn-cancel" @click="$router.back()">Cancel</button>
            <button type="submit" class="btn-primary" :disabled="loading">
              {{ loading ? 'Saving…' : (isEdit ? 'Save changes' : 'Create task') }}
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import AppNavbar from '../components/common/AppNavbar.vue'
import { tasksApi } from '../api/tasks'

export default {
  name: 'TaskFormView',
  components: { AppNavbar },

  data() {
    return {
      form: {
        title: '',
        description: '',
        status: 'todo',
        priority: 'medium',
        assignee_id: null,
        due_date: '',
      },
      errors: {},
      serverError: '',
      loading: false,
    }
  },

  computed: {
    ...mapGetters({ users: 'users/list' }),
    isEdit() {
      return !!this.$route.params.id
    },
  },

  async mounted() {
    await this.$store.dispatch('users/fetchUsers')

    if (this.isEdit) {
      try {
        const { data } = await tasksApi.getById(this.$route.params.id)
        const t = data.data
        this.form = {
          title: t.title,
          description: t.description || '',
          status: t.status,
          priority: t.priority,
          assignee_id: t.assignee_id,
          due_date: t.due_date || '',
        }
      } catch {
        this.$router.push('/board')
      }
    }
  },

  methods: {
    validate() {
      const errors = {}
      if (!this.form.title.trim()) errors.title = 'Title is required'
      this.errors = errors
      return Object.keys(errors).length === 0
    },

    async handleSubmit() {
      if (!this.validate()) return
      this.loading = true
      this.serverError = ''

      const payload = {
        ...this.form,
        assignee_id: this.form.assignee_id || null,
        due_date: this.form.due_date || null,
      }

      try {
        if (this.isEdit) {
          await this.$store.dispatch('tasks/updateTask', { id: +this.$route.params.id, payload })
        } else {
          await this.$store.dispatch('tasks/createTask', payload)
        }
        this.$router.push('/board')
      } catch (err) {
        this.serverError = err.response?.data?.error?.message || 'Failed to save task'
      } finally {
        this.loading = false
      }
    },
  },
}
</script>

<style scoped>
.page { min-height: 100vh; background: #f5f7fa; }

.form-main {
  max-width: 680px;
  margin: 0 auto;
  padding: 32px 24px;
}

.form-card {
  background: #fff;
  border-radius: 16px;
  padding: 36px;
  box-shadow: 0 4px 24px rgba(0,0,0,0.08);
}

.form-head {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 28px;
}

.form-head h1 { margin: 0; font-size: 22px; font-weight: 800; color: #1a1a2e; }

.btn-back {
  background: none;
  border: none;
  color: #6366f1;
  font-size: 14px;
  font-weight: 600;
  padding: 0;
}

.field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 20px; }

.field label { font-size: 13px; font-weight: 600; color: #374151; }
.req { color: #ef4444; }

.field input,
.field select,
.field textarea {
  padding: 10px 14px;
  border: 1.5px solid #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
  outline: none;
  transition: border-color 0.15s;
  font-family: inherit;
}

.field input:focus,
.field select:focus,
.field textarea:focus { border-color: #6366f1; }

.field input.error { border-color: #ef4444; }
.field textarea { resize: vertical; }
.field-error { font-size: 12px; color: #ef4444; }

.row-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.server-error {
  background: #fef2f2;
  color: #dc2626;
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 16px;
}

.form-footer {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  padding-top: 8px;
}

.btn-cancel {
  padding: 10px 20px;
  background: #f1f5f9;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
}

.btn-primary {
  padding: 10px 24px;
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
