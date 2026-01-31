<template>
  <div>
    <h2 class="title">People</h2>

    <input
      type="text"
      v-model="searchQuery"
      @input="doSearch"
      placeholder="Search People..."
      class="search-input"
    />

    <DataTable
      title="People"
      :rows="people"
      :columns="columns"
      :searchableFields="['name', 'gender']"
      @edit="openEdit"
      @delete="deletePerson"
    />

    <!-- Edit Modal -->
    <div v-if="showEdit" class="modal">
      <div class="modal-content">
        <h3>Edit Person</h3>

        <label>
          Height:
          <input v-model="editForm.height" />
        </label>

        <label>
          Mass:
          <input v-model="editForm.mass" />
        </label>

        <label>
          Gender:
          <input v-model="editForm.gender" />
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
          <button @click="updatePerson">Save</button>
          <button @click="closeEdit">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import DataTable from '@/components/DataTable.vue'
import peopleService from '@/services/peopleService'

// state
const people = ref([])
const showEdit = ref(false)
const currentId = ref(null)

const editForm = ref({
  height: '',
  mass: '',
  gender: '',
})

// table config
const columns = [
  { key: 'name', label: 'Name' },
  { key: 'height', label: 'Height' },
  { key: 'mass', label: 'Mass' },
  { key: 'gender', label: 'Gender' },
  { key: 'skin_color', label: 'Skin Color' },
  { key: 'hair_color', label: 'Hair Color' },
  { key: 'eye_color', label: 'Eye Color' },
  { key: 'birth_year', label: 'Birth Year' },
]

// lifecycle
onMounted(fetchPeople)

const searchQuery = ref('')

// methods
async function fetchPeople() {
  const res = await peopleService.getAll()
  people.value = res.data
}

async function doSearch() {
  if (!searchQuery.value) {
    await fetchPeople()
    return
  }
  const res = await peopleService.search(searchQuery.value)
  people.value = res.data.data
}

function openEdit(row) {
  currentId.value = row.id
  editForm.value = {
    height: row.height,
    mass: row.mass,
    gender: row.gender,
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

async function updatePerson() {
  await peopleService.update(currentId.value, editForm.value)
  await fetchPeople()
  closeEdit()
}

async function deletePerson(id) {
  if (!confirm('Delete this person?')) return
  await peopleService.delete(id)
  await fetchPeople()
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
  width: 300px;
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
