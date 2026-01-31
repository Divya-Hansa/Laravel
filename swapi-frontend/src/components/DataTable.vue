<template>
  <div class="data-table">
    <table>
      <thead>
        <tr>
          <th v-for="col in columns" :key="col.key">
            {{ col.label }}
          </th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="row in paginatedRows" :key="row.id">
          <td v-for="col in columns" :key="col.key">
            {{ row[col.key] }}
          </td>

          <td class="actions">
            <button class="edit" @click="$emit('edit', row)">Edit</button>
            <button class="delete" @click="$emit('delete', row.id)">Delete</button>
          </td>
        </tr>

        <tr v-if="paginatedRows.length === 0">
          <td :colspan="columns.length + 1">No data found</td>
        </tr>
      </tbody>
    </table>

    <!-- Pagination -->
    <div class="pagination">
      <button class="page" @click="prevPage" :disabled="currentPage === 1">Prev</button>

      <span> Page {{ currentPage }} of {{ totalPages }} </span>

      <button class="page" @click="nextPage" :disabled="currentPage === totalPages">Next</button>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'

const props = defineProps({
  title: {
    type: String,
    default: '',
  },
  rows: {
    type: Array,
    required: true,
  },
  columns: {
    type: Array,
    required: true,
  },
  searchableFields: {
    type: Array,
    default: () => [],
  },
})

const searchQuery = ref('')
const currentPage = ref(1)
const pageSize = 15

// 🔍 Filter first
const filteredRows = computed(() => {
  if (!searchQuery.value) return props.rows

  const query = searchQuery.value.toLowerCase()

  return props.rows.filter((row) =>
    props.searchableFields.some((field) =>
      String(row[field] ?? '')
        .toLowerCase()
        .includes(query),
    ),
  )
})

// 📄 Total pages
const totalPages = computed(() => Math.ceil(filteredRows.value.length / pageSize))

// 📌 Paginated rows
const paginatedRows = computed(() => {
  const start = (currentPage.value - 1) * pageSize
  return filteredRows.value.slice(start, start + pageSize)
})

// ⏮ ⏭ Controls
function nextPage() {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
  }
}

function prevPage() {
  if (currentPage.value > 1) {
    currentPage.value--
  }
}
</script>

<style scoped>
.data-table {
  padding: 1rem;
}

.title {
  margin-bottom: 0.5rem;
}

.search-input {
  margin-bottom: 1rem;
  padding: 0.4rem;
  width: 250px;
}

table {
  width: 100%;
  border-collapse: collapse;
  background-color: #ebe8f7;
}

th,
td {
  border: 1px solid #978fb9;
  padding: 0.5rem;
  text-align: left;
}

th {
  background-color: #978fb9;
}

.actions button {
  margin-right: 0.5rem;
}

.pagination {
  margin-top: 1rem;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
}

.pagination button {
  padding: 0.3rem 0.8rem;
}

.edit {
  background-color: #36803a;
  color: white;
  border: 2px solid #2e6c2f;
  padding: 0.4rem 0.8rem;
  cursor: pointer;
  border-radius: 4px;
  margin-bottom: 0.5rem;
}

.delete {
  background-color: #9e2920;
  color: white;
  border: 2px solid #7b1f1c;
  padding: 0.4rem 0.8rem;
  cursor: pointer;
  border-radius: 4px;
}

.page {
  background-color: #1e1e41;
  color: white;
  border: none;
  padding: 0.4rem 0.8rem;
  cursor: pointer;
  border-radius: 4px;
}
</style>
