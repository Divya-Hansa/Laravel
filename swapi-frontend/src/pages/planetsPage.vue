<template>
  <div>
    <h2 class="title">Planets</h2>

    <input
      type="text"
      v-model="searchQuery"
      @input="doSearch"
      placeholder="Search Planets..."
      class="search-input"
    />
    <DataTable
      title="Planets"
      :rows="planets"
      :columns="columns"
      :searchableFields="['name', 'climate']"
      @edit="openEdit"
      @delete="deletePlanet"
    />

    <!-- Edit Modal -->
    <div v-if="showEdit" class="modal">
      <div class="modal-content">
        <h3>Edit Planet</h3>

        <!-- Editable fields only -->
        <label>
          Climate:
          <input v-model="editForm.climate" />
        </label>

        <label>
          Terrain:
          <input v-model="editForm.terrain" />
        </label>

        <label>
          Population:
          <input v-model="editForm.population" />
        </label>

        <div class="actions">
          <button @click="updatePlanet">Save</button>
          <button @click="closeEdit">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DataTable from '@/components/DataTable.vue'
import planetsService from '@/services/planetsService'

const planets = ref([])
const showEdit = ref(false)
const currentId = ref(null)
const searchQuery = ref('')

const editForm = ref({
  climate: '',
  terrain: '',
  population: '',
})

// Table columns (all fields)
const columns = [
  { key: 'name', label: 'Name' },
  { key: 'rotation_period', label: 'Rotation Period' },
  { key: 'orbital_period', label: 'Orbital Period' },
  { key: 'diameter', label: 'Diameter' },
  { key: 'climate', label: 'Climate' },
  { key: 'gravity', label: 'Gravity' },
  { key: 'terrain', label: 'Terrain' },
  { key: 'surface_water', label: 'Surface Water' },
  { key: 'population', label: 'Population' },
]

onMounted(fetchPlanets)

async function fetchPlanets() {
  const res = await planetsService.getAll()
  planets.value = res.data
}

async function doSearch() {
  if (!searchQuery.value) {
    await fetchPlanets()
    return
  }
  const res = await planetsService.search(searchQuery.value)
  planets.value = res.data.data
}

function openEdit(row) {
  currentId.value = row.id
  editForm.value = {
    climate: row.climate,
    terrain: row.terrain,
    population: row.population,
  }
  showEdit.value = true
}

function closeEdit() {
  showEdit.value = false
  currentId.value = null
}

async function updatePlanet() {
  await planetsService.update(currentId.value, editForm.value)
  await fetchPlanets()
  closeEdit()
}

async function deletePlanet(id) {
  if (!confirm('Delete this planet?')) return
  await planetsService.delete(id)
  await fetchPlanets()
}
</script>

<style scoped>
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
