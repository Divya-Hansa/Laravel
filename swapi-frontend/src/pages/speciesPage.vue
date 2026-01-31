<template>
  <div>
    <h2 class="title">Species</h2>

    <input
      type="text"
      v-model="searchQuery"
      @input="doSearch"
      placeholder="Search Species..."
      class="search-input"
    />

    <DataTable
      title="Species"
      :rows="species"
      :columns="columns"
      :searchableFields="['name', 'classification']"
      @edit="openEdit"
      @delete="deleteSpecies"
    />

    <!-- Edit Modal -->
    <div v-if="showEdit" class="modal">
      <div class="modal-content">
        <h3>Edit Species</h3>

        <!-- Only editable fields -->
        <label>
          Language:
          <input v-model="editForm.language" />
        </label>

        <label>
          Skin Color:
          <input v-model="editForm.skin_color" />
        </label>

        <label>
          Hair Color:
          <input v-model="editForm.hair_color" />
        </label>

        <label>
          Eye Color:
          <input v-model="editForm.eye_color" />
        </label>

        <div class="actions">
          <button @click="updateSpecies">Save</button>
          <button @click="closeEdit">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DataTable from '@/components/DataTable.vue'
import speciesService from '@/services/speciesService'

// state
const species = ref([])
const showEdit = ref(false)
const currentId = ref(null)
const searchQuery = ref('')

const editForm = ref({
  language: '',
  homeworld: '',
})

// table config (all fields displayed)
const columns = [
  { key: 'name', label: 'Name' },
  { key: 'classification', label: 'Classification' },
  { key: 'designation', label: 'Designation' },
  { key: 'average_height', label: 'Avg Height' },
  { key: 'skin_color', label: 'Skin Color' },
  { key: 'hair_color', label: 'Hair Color' },
  { key: 'eye_color', label: 'Eye Color' },
  { key: 'average_lifespan', label: 'Avg Lifespan' },
  { key: 'language', label: 'Language' },
]

// lifecycle
onMounted(fetchSpecies)

// methods
async function fetchSpecies() {
  const res = await speciesService.getAll()
  species.value = res.data
}

async function doSearch() {
  if (!searchQuery.value) {
    await fetchSpecies()
    return
  }
  const res = await speciesService.search(searchQuery.value)
  species.value = res.data.data
}
function openEdit(row) {
  currentId.value = row.id
  editForm.value = {
    language: row.language,
    homeworld: row.homeworld,
    skin_color: row.skin_color,
    hair_color: row.hair_color,
    eye_color: row.eye_color,
  }
  showEdit.value = true
}

function closeEdit() {
  showEdit.value = false
  currentId.value = null
}

async function updateSpecies() {
  await speciesService.update(currentId.value, editForm.value)
  await fetchSpecies()
  closeEdit()
}

async function deleteSpecies(id) {
  if (!confirm('Delete this species?')) return
  await speciesService.delete(id)
  await fetchSpecies()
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
