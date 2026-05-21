<template>
  <div class="task-card" :class="`priority-${task.priority}`">
    <div class="card-header">
      <span class="priority-badge" :class="`p-${task.priority}`">{{ task.priority }}</span>
      <div class="card-actions">
        <router-link :to="`/tasks/${task.id}/edit`" class="action-btn" title="Edit">✏️</router-link>
        <button class="action-btn" title="Delete" @click.stop="$emit('delete', task.id)">🗑</button>
      </div>
    </div>

    <h3 class="card-title">{{ task.title }}</h3>

    <p v-if="task.description" class="card-desc">{{ truncate(task.description, 80) }}</p>

    <div class="card-meta">
      <span v-if="task.assignee" class="assignee">
        <span class="avatar">{{ initials(task.assignee.name) }}</span>
        {{ task.assignee.name }}
      </span>
      <span v-if="task.due_date" class="due-date" :class="{ overdue: isOverdue(task.due_date) }">
        📅 {{ formatDate(task.due_date) }}
      </span>
    </div>

    <div class="status-select">
      <select :value="task.status" @change="changeStatus($event.target.value)">
        <option value="todo">To Do</option>
        <option value="in_progress">In Progress</option>
        <option value="review">Review</option>
        <option value="done">Done</option>
      </select>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TaskCard',

  props: {
    task: { type: Object, required: true },
  },

  emits: ['delete', 'status-change'],

  methods: {
    truncate(text, len) {
      return text.length > len ? text.slice(0, len) + '…' : text
    },

    initials(name) {
      return name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2)
    },

    formatDate(date) {
      return new Date(date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short' })
    },

    isOverdue(date) {
      return new Date(date) < new Date() && this.task.status !== 'done'
    },

    changeStatus(status) {
      this.$emit('status-change', { id: this.task.id, status })
    },
  },
}
</script>

<style scoped>
.task-card {
  background: #fff;
  border-radius: 12px;
  padding: 16px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.08);
  transition: box-shadow 0.15s, transform 0.15s;
  border-left: 3px solid transparent;
  cursor: default;
}

.task-card:hover {
  box-shadow: 0 4px 16px rgba(0,0,0,0.12);
  transform: translateY(-1px);
}

.priority-critical { border-left-color: #ef4444; }
.priority-high { border-left-color: #f97316; }
.priority-medium { border-left-color: #6366f1; }
.priority-low { border-left-color: #22c55e; }

.card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 10px;
}

.priority-badge {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 2px 8px;
  border-radius: 999px;
}

.p-critical { background: #fef2f2; color: #dc2626; }
.p-high { background: #fff7ed; color: #ea580c; }
.p-medium { background: #eef2ff; color: #4f46e5; }
.p-low { background: #f0fdf4; color: #16a34a; }

.card-actions {
  display: flex;
  gap: 4px;
  opacity: 0;
  transition: opacity 0.15s;
}

.task-card:hover .card-actions { opacity: 1; }

.action-btn {
  background: none;
  border: none;
  padding: 2px 4px;
  font-size: 13px;
  border-radius: 4px;
  transition: background 0.1s;
  text-decoration: none;
}

.action-btn:hover { background: #f1f5f9; }

.card-title {
  margin: 0 0 8px;
  font-size: 14px;
  font-weight: 600;
  color: #1e293b;
  line-height: 1.4;
}

.card-desc {
  margin: 0 0 12px;
  font-size: 13px;
  color: #64748b;
  line-height: 1.5;
}

.card-meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}

.assignee {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  color: #475569;
}

.avatar {
  width: 22px;
  height: 22px;
  border-radius: 50%;
  background: #6366f1;
  color: #fff;
  font-size: 9px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
}

.due-date {
  font-size: 12px;
  color: #64748b;
}

.due-date.overdue { color: #ef4444; }

.status-select select {
  width: 100%;
  padding: 6px 10px;
  border: 1.5px solid #e2e8f0;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 500;
  background: #f8fafc;
  color: #374151;
  cursor: pointer;
  outline: none;
}

.status-select select:focus { border-color: #6366f1; }
</style>
