<template>
  <div class="p-8 min-h-screen bg-gray-800 text-white">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-semibold">Clients</h1>
      <button
        class="cursor-pointer flex items-center justify-center w-10 h-10 bg-stone-50 text-black rounded-full shadow"
        @click="openCreateModal">
        <PlusIcon class="w-5 h-5" />
      </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
      <div v-for="client in clients" :key="client.id" class="bg-gray-900 rounded-xl p-5 shadow-md">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div class="flex items-center space-x-4">
            <UserIcon class="w-7 h-7" />
            <div>
              <p class="font-bold">{{ client.name }}</p>
              <p class="text-sm text-gray-400">{{ client.rfc }}</p>
            </div>
          </div>
          <div class="flex justify-start sm:justify-end space-x-4">
            <button @click="editClient(client)"
              class="cursor-pointer p-2 rounded-full bg-teal-500 text-white hover:bg-teal-600 shadow-md">
              <PencilIcon class="w-4 h-4" />
            </button>
            <button @click="promptDeleteClient(client)"
              class="cursor-pointer p-2 rounded-full bg-rose-500 text-white hover:bg-rose-600 shadow-md">
              <TrashIcon class="w-4 h-4" />
            </button>

          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm bg-black/30">
      <div class="bg-gray-900 text-white rounded-xl w-full max-w-md p-6 shadow-2xl border border-white/10">
        <h2 class="text-lg font-semibold mb-4">
          {{ editMode ? 'Editar Cliente' : 'Nuevo Cliente' }}
        </h2>

        <form @submit.prevent="saveClient">
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nombre</label>
            <input v-model="form.name" type="text"
              class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-600 focus:outline-none focus:ring focus:ring-blue-500"
              required />
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-1">RFC</label>
            <input v-model="form.rfc" type="text"
              class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-600 focus:outline-none focus:ring focus:ring-blue-500"
              required />
          </div>

          <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Actividad</label>
            <select v-model="form.catalog_activity_id"
              class="w-full px-3 py-2 rounded bg-gray-900 border border-gray-700 focus:outline-none focus:ring focus:ring-blue-500"
              required>
              <option disabled value="">Select an activity</option>
              <option v-for="activity in catalogActivities" :key="activity.id" :value="activity.id">
                {{ activity.name }}
              </option>
            </select>
          </div>

          <div class="flex justify-end gap-3">
            <button type="button" @click="closeModal"
              class="cursor-pointer px-4 py-2 rounded bg-white/10 hover:bg-white/20 text-white">
              Cancelar
            </button>
            <button type="submit" class="cursor-pointer px-4 py-2 rounded bg-blue-600 hover:bg-blue-700 text-white">
              Confirmar
            </button>
          </div>
        </form>
      </div>
    </div>
    <ConfirmModal :show="showConfirm" title="Eliminar Cliente"
      :message="`¿Estás segura de que quieres eliminar? '${clientToDelete?.name}'?`" confirmText="Eliminar"
      @confirm="confirmDeleteClient" @cancel="showConfirm = false" />

  </div>
</template>

<script setup>
import { PencilIcon, TrashIcon, PlusIcon, UserIcon } from '@heroicons/vue/24/solid'
import { ref, onMounted } from 'vue'
import { toastSuccess, toastError } from '@/utils/toast.js'
import ConfirmModal from '@/components/ConfirmModal.vue'

const showModal = ref(false)
const editMode = ref(false)
const selectedClient = ref(null)

const clients = ref([])
const catalogActivities = ref([])


const showConfirm = ref(false)
const clientToDelete = ref(null)

const form = ref({
  name: '',
  rfc: '',
  catalog_activity_id: ''
})

const promptDeleteClient = (client) => {
  clientToDelete.value = client
  showConfirm.value = true
}

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

// Fetch initial data
onMounted(async () => {
  await fetchClients()
  await fetchCatalogActivities()
})

const fetchClients = async () => {
  try {
    const response = await fetch('clients', {
      headers: { 'Accept': 'application/json' }
    })
    const json = await response.json()
    clients.value = json.data
  } catch (error) {
    toastError()
  }
}

const fetchCatalogActivities = async () => {
  try {
    const response = await fetch('catalog-activities', {
      headers: { 'Accept': 'application/json' }
    })
    const json = await response.json()
    catalogActivities.value = json.data
  } catch (error) {
    toastError()
  }
}

// Modal control
const openCreateModal = () => {
  resetForm()
  editMode.value = false
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editMode.value = false
  selectedClient.value = null
  resetForm()
}

// Form actions
const resetForm = () => {
  form.value = {
    name: '',
    rfc: '',
    catalog_activity_id: ''
  }
}

const saveClient = async () => {
  if (editMode.value && selectedClient.value) {
    await updateClient(selectedClient.value.id)
  } else {
    await storeClient()
  }

  await fetchClients()
  closeModal()
}

const storeClient = async () => {
  try {
    const response = await fetch('clients', {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: JSON.stringify(form.value)
    })
    const json = await response.json()

    toastSuccess()
  } catch (error) {
    toastError()
  }
}

const updateClient = async (id) => {
  try {
    const response = await fetch(`clients/${id}`, {
      method: 'PUT',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: JSON.stringify(form.value)
    })
    const json = await response.json()
    toastSuccess()
  } catch (error) {
    toastError()
  }
}

const editClient = (client) => {
  form.value = {
    name: client.name,
    rfc: client.rfc,
    catalog_activity_id: client.catalog_activity_id
  }
  selectedClient.value = client
  editMode.value = true
  showModal.value = true
}

const confirmDeleteClient = async () => {
  try {
    const response = await fetch(`clients/${clientToDelete.value.id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      }
    })

    await response.json()
    toastSuccess('Cliente eliminado exitosamente')
    await fetchClients()
  } catch (error) {
    console.error('Error deleting client:', error)
  } finally {
    showConfirm.value = false
    clientToDelete.value = null
  }
}

</script>
