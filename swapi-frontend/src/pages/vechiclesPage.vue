<template>
  <div>
    <h2 class="title">Vehicles</h2>

    <input
      type="text"
      v-model="searchQuery"
      @input="doSearch"
      placeholder="Search Vehicles..."
      class="search-input"
    />

    <DataTable
      title="Vehicles"
      :rows="vehicles"
      :columns="columns"
      :searchableFields="['name', 'model']"
      @edit="openEdit"
      @delete="deleteVehicle"
    />

    <div v-if="showEdit" class="modal">
      <div class="modal-content">
        <h3>Edit Vehicle</h3>

        <label>
          Model:
          <input v-model="editForm.model" />
        </label>

        <label>
          Manufacturer:
          <input v-model="editForm.manufacturer" />
        </label>

        <label>
          Cost:
          <input v-model="editForm.cost_in_credits" />
        </label>

        <label>
          Length:
          <input v-model="editForm.length" />
        </label>

        <label>
          Crew:
          <input v-model="editForm.crew" />
        </label>

        <label>
          Passengers:
          <input v-model="editForm.passengers" />
        </label>

        <div class="actions">
          <button @click="updateVehicle">Save</button>
          <button @click="closeEdit">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DataTable from '@/components/DataTable.vue'
import vehiclesService from '@/services/vehiclesService'

const vehicles = ref([])
const showEdit = ref(false)
const currentId = ref(null)
const searchQuery = ref('')

const editForm = ref({
  model: '',
  manufacturer: '',
})

// Table columns
const columns = [
  { key: 'name', label: 'Name' },
  { key: 'model', label: 'Model' },
  { key: 'manufacturer', label: 'Manufacturer' },
  { key: 'cost_in_credits', label: 'Cost' },
  { key: 'length', label: 'Length' },
  { key: 'max_atmosphering_speed', label: 'Max Speed' },
  { key: 'crew', label: 'Crew' },
  { key: 'passengers', label: 'Passengers' },
  { key: 'cargo_capacity', label: 'Cargo Capacity' },
  { key: 'consumables', label: 'Consumables' },
  { key: 'vehicle_class', label: 'Class' },
]

onMounted(fetchVehicles)

async function fetchVehicles() {
  const res = await vehiclesService.getAll()
  vehicles.value = res.data
}

async function doSearch() {
  if (!searchQuery.value) {
    await fetchVehicles()
    return
  }
  const res = await vehiclesService.search(searchQuery.value)
  vehicles.value = res.data.data
}

function openEdit(row) {
  currentId.value = row.id
  editForm.value = {
    model: row.model,
    manufacturer: row.manufacturer,
    cost_in_credits: row.cost_in_credits,
    length: row.length,
    crew: row.crew,
    passengers: row.passengers,
  }
  showEdit.value = true
}

function closeEdit() {
  showEdit.value = false
  currentId.value = null
}

async function updateVehicle() {
  await vehiclesService.update(currentId.value, editForm.value)
  await fetchVehicles()
  closeEdit()
}

async function deleteVehicle(id) {
  if (!confirm('Delete this vehicle?')) return
  await vehiclesService.delete(id)
  await fetchVehicles()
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
