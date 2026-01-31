<template>
  <div>
    <h2 class="title">Films</h2>

    <input
      type="text"
      v-model="searchQuery"
      @input="doSearch"
      placeholder="Search People..."
      class="search-input"
    />

    <DataTable
      title="Films"
      :rows="films"
      :columns="columns"
      :searchableFields="['title', 'director']"
      @edit="openEdit"
      @delete="deleteFilm"
    />

    <!-- Edit Modal -->
    <div v-if="showEdit" class="modal">
      <div class="modal-content">
        <h3>Edit Film</h3>

        <!-- Only editable fields -->
        <label>
          Director:
          <input v-model="editForm.director" />
        </label>

        <label>
          Producer:
          <input v-model="editForm.producer" />
        </label>

        <div class="actions">
          <button @click="updateFilm">Save</button>
          <button @click="closeEdit">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DataTable from '@/components/DataTable.vue'
import filmsService from '@/services/filmsService'

// state
const films = ref([])
const showEdit = ref(false)
const currentId = ref(null)
const searchQuery = ref('')

const editForm = ref({
  director: '',
  producer: '',
})

// table config (display all fields)
const columns = [
  { key: 'title', label: 'Title' },
  { key: 'episode_id', label: 'Episode' },
  { key: 'opening_crawl', label: 'Opening Crawl' },
  { key: 'director', label: 'Director' },
  { key: 'producer', label: 'Producer' },
  { key: 'release_date', label: 'Release Date' },
]

// lifecycle
onMounted(fetchFilms)

// methods
async function fetchFilms() {
  const res = await filmsService.getAll()
  films.value = res.data
}

async function doSearch() {
  if (!searchQuery.value) {
    await fetchFilms()
    return
  }
  const res = await filmsService.search(searchQuery.value)
  films.value = res.data.data
}

function openEdit(row) {
  currentId.value = row.id
  editForm.value = {
    director: row.director,
    producer: row.producer,
  }
  showEdit.value = true
}

function closeEdit() {
  showEdit.value = false
  currentId.value = null
}

async function updateFilm() {
  await filmsService.update(currentId.value, editForm.value)
  await fetchFilms()
  closeEdit()
}

async function deleteFilm(id) {
  if (!confirm('Delete this film?')) return
  await filmsService.delete(id)
  await fetchFilms()
}
</script>

<style scoped>
/* reuse same modal styles as PeoplePage */
.modal {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
}

.modal-content {
  background: white;
  padding: 1rem;
  width: 400px;
}

label {
  display: block;
  margin-bottom: 0.5rem;
}

.actions {
  margin-top: 1rem;
}

.search-input {
  padding: 0.5rem;
  margin-bottom: 1rem;
  width: 300px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
</style>
