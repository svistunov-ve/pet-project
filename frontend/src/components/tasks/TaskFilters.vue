<template>
  <div class="filters">
    <input
      v-model="localSearch"
      class="filter-input"
      type="text"
      placeholder="🔍 Search tasks…"
      @input="debounceSearch"
    />

    <select v-model="localStatus" class="filter-select" @change="apply">
      <option value="">All statuses</option>
      <option value="todo">To Do</option>
      <option value="in_progress">In Progress</option>
      <option value="review">Review</option>
      <option value="done">Done</option>
    </select>

    <select v-model="localPriority" class="filter-select" @change="apply">
      <option value="">All priorities</option>
      <option value="critical">Critical</option>
      <option value="high">High</option>
      <option value="medium">Medium</option>
      <option value="low">Low</option>
    </select>

    <button v-if="hasFilters" class="btn-clear" @click="clearFilters">✕ Clear</button>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'

export default {
  name: 'TaskFilters',

  data() {
    return {
      localSearch: '',
      localStatus: '',
      localPriority: '',
      searchTimer: null,
    }
  },

  computed: {
    ...mapGetters({ filters: 'tasks/filters' }),
    hasFilters() {
      return this.localSearch || this.localStatus || this.localPriority
    },
  },

  mounted() {
    this.localSearch = this.filters.search
    this.localStatus = this.filters.status
    this.localPriority = this.filters.priority
  },

  methods: {
    debounceSearch() {
      clearTimeout(this.searchTimer)
      this.searchTimer = setTimeout(() => this.apply(), 400)
    },

    apply() {
      this.$store.commit('tasks/SET_FILTER', { key: 'search', value: this.localSearch })
      this.$store.commit('tasks/SET_FILTER', { key: 'status', value: this.localStatus })
      this.$store.commit('tasks/SET_FILTER', { key: 'priority', value: this.localPriority })
      this.$emit('change')
    },

    clearFilters() {
      this.localSearch = ''
      this.localStatus = ''
      this.localPriority = ''
      this.$store.commit('tasks/RESET_FILTERS')
      this.$emit('change')
    },
  },
}
</script>

<style scoped>
.filters {
  display: flex;
  gap: 12px;
  align-items: center;
  flex-wrap: wrap;
}

.filter-input {
  padding: 9px 14px;
  border: 1.5px solid #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
  width: 220px;
  outline: none;
  background: #fff;
  transition: border-color 0.15s;
}

.filter-input:focus { border-color: #6366f1; }

.filter-select {
  padding: 9px 14px;
  border: 1.5px solid #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
  background: #fff;
  outline: none;
  cursor: pointer;
  transition: border-color 0.15s;
}

.filter-select:focus { border-color: #6366f1; }

.btn-clear {
  padding: 9px 14px;
  background: #fef2f2;
  color: #dc2626;
  border: 1.5px solid #fecaca;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  transition: background 0.15s;
}

.btn-clear:hover { background: #fee2e2; }
</style>
