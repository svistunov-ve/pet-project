<template>
  <div class="page">
    <app-navbar />

    <main class="board-main">
      <div class="board-header">
        <h1>Board</h1>
        <task-filters @change="loadTasks" />
      </div>

      <div v-if="loading" class="loader">Loading tasks…</div>

      <div v-else class="columns">
        <div
          v-for="col in columns"
          :key="col.status"
          class="column"
        >
          <div class="col-header">
            <span class="col-title">{{ col.label }}</span>
            <span class="col-count">{{ tasksByStatus(col.status).length }}</span>
          </div>

          <div class="col-body">
            <task-card
              v-for="task in tasksByStatus(col.status)"
              :key="task.id"
              :task="task"
              @delete="confirmDelete"
              @status-change="onStatusChange"
            />

            <p v-if="tasksByStatus(col.status).length === 0" class="empty-col">
              No tasks here
            </p>
          </div>
        </div>
      </div>

      <div v-if="total > 0" class="pagination">
        <button :disabled="currentPage === 0" @click="loadPage(currentPage - 1)">← Prev</button>
        <span>Page {{ currentPage + 1 }} / {{ totalPages }}</span>
        <button :disabled="currentPage + 1 >= totalPages" @click="loadPage(currentPage + 1)">Next →</button>
      </div>
    </main>

    <div v-if="deleteTarget" class="modal-overlay" @click.self="deleteTarget = null">
      <div class="modal">
        <h3>Delete task?</h3>
        <p>This action cannot be undone.</p>
        <div class="modal-actions">
          <button class="btn-cancel" @click="deleteTarget = null">Cancel</button>
          <button class="btn-danger" @click="doDelete">Delete</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters, mapState } from 'vuex'
import AppNavbar from '../components/common/AppNavbar.vue'
import TaskCard from '../components/tasks/TaskCard.vue'
import TaskFilters from '../components/tasks/TaskFilters.vue'

export default {
  name: 'BoardView',
  components: { AppNavbar, TaskCard, TaskFilters },

  data() {
    return {
      deleteTarget: null,
      columns: [
        { status: 'todo', label: 'To Do' },
        { status: 'in_progress', label: 'In Progress' },
        { status: 'review', label: 'Review' },
        { status: 'done', label: 'Done' },
      ],
    }
  },

  computed: {
    ...mapGetters({
      loading: 'tasks/loading',
      total: 'tasks/total',
    }),
    ...mapState({
      currentPage: state => state.tasks.currentPage,
      totalPages: state => state.tasks.totalPages,
    }),
    tasksByStatus() {
      return status => this.$store.getters['tasks/byStatus'](status)
    },
  },

  mounted() {
    this.loadTasks()
    this.$store.dispatch('users/fetchUsers')
  },

  methods: {
    loadTasks() {
      this.$store.dispatch('tasks/fetchTasks', 0)
    },

    loadPage(page) {
      this.$store.dispatch('tasks/fetchTasks', page)
    },

    confirmDelete(id) {
      this.deleteTarget = id
    },

    async doDelete() {
      try {
        await this.$store.dispatch('tasks/deleteTask', this.deleteTarget)
      } finally {
        this.deleteTarget = null
      }
    },

    async onStatusChange({ id, status }) {
      await this.$store.dispatch('tasks/changeStatus', { id, status })
    },
  },
}
</script>

<style scoped>
.page { min-height: 100vh; background: #f5f7fa; }

.board-main {
  max-width: 1280px;
  margin: 0 auto;
  padding: 32px 24px;
}

.board-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 16px;
  margin-bottom: 28px;
}

.board-header h1 {
  margin: 0;
  font-size: 24px;
  font-weight: 800;
  color: #1a1a2e;
}

.loader {
  text-align: center;
  color: #64748b;
  padding: 80px;
  font-size: 15px;
}

.columns {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  align-items: start;
}

@media (max-width: 1024px) { .columns { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .columns { grid-template-columns: 1fr; } }

.column {
  background: #eef0f5;
  border-radius: 12px;
  padding: 16px;
  min-height: 200px;
}

.col-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 14px;
}

.col-title {
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: #475569;
}

.col-count {
  background: #cbd5e1;
  color: #475569;
  font-size: 12px;
  font-weight: 700;
  padding: 1px 8px;
  border-radius: 999px;
}

.col-body { display: flex; flex-direction: column; gap: 10px; }

.empty-col {
  text-align: center;
  color: #94a3b8;
  font-size: 13px;
  padding: 24px 0;
}

.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20px;
  margin-top: 32px;
  font-size: 14px;
  color: #475569;
}

.pagination button {
  padding: 8px 16px;
  background: #fff;
  border: 1.5px solid #e2e8f0;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  transition: background 0.15s;
}

.pagination button:hover:not(:disabled) { background: #f1f5f9; }
.pagination button:disabled { opacity: 0.4; cursor: not-allowed; }

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 200;
}

.modal {
  background: #fff;
  border-radius: 16px;
  padding: 32px;
  width: 360px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.modal h3 { margin: 0 0 8px; font-size: 18px; color: #1e293b; }
.modal p { margin: 0 0 24px; color: #64748b; font-size: 14px; }

.modal-actions { display: flex; gap: 12px; justify-content: flex-end; }

.btn-cancel {
  padding: 10px 20px;
  background: #f1f5f9;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
}

.btn-danger {
  padding: 10px 20px;
  background: #ef4444;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
}

.btn-danger:hover { background: #dc2626; }
</style>
