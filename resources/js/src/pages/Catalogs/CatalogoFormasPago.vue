<template>
  <div class="p-8 min-h-screen bg-gray-800 text-white">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-semibold">Catálogo de Formas de Pago</h1>
      <button
        class="cursor-pointer flex items-center justify-center w-10 h-10 bg-stone-50 text-black rounded-full shadow"
        @click="openCreateModal">
        <PlusIcon class="w-5 h-5" />
      </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div v-for="item in paymentForms" :key="item.id" class="bg-gray-900 rounded-xl p-4 shadow-md">
        <div class="flex items-center justify-between">
          <div>
            <p class="font-bold">{{ item.code }}</p>
            <p class="text-sm text-gray-400">{{ item.description }}</p>
          </div>
          <div class="flex gap-2">
            <button @click="editItem(item)" class="p-2 rounded-full bg-teal-500 hover:bg-teal-600 text-white">
              <PencilIcon class="w-4 h-4" />
            </button>
            <button @click="promptDelete(item)" class="p-2 rounded-full bg-rose-500 hover:bg-rose-600 text-white">
              <TrashIcon class="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Form -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm bg-black/30">
      <div class="bg-gray-900 text-white rounded-xl w-full max-w-md p-6 shadow-2xl border border-white/10">
        <h2 class="text-lg font-semibold mb-4">
          {{ editMode ? 'Editar Forma de Pago' : 'Nueva Forma de Pago' }}
        </h2>
        <form @submit.prevent="saveItem">
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Código</label>
            <input v-model="form.code" type="text" class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-600" required />
          </div>
          <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Descripción</label>
            <textarea v-model="form.description" rows="3" class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-600" required></textarea>
          </div>
          <div class="flex justify-end gap-3">
            <button type="button" @click="closeModal" class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded text-white">Cancelar</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded text-white">Guardar</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Confirm Modal -->
    <ConfirmModal
      :show="showConfirm"
      title="Eliminar Forma de Pago"
      :message="`¿Seguro que deseas eliminar '${selectedItem?.code}'?`"
      confirmText="Eliminar"
      @confirm="deleteItem"
      @cancel="showConfirm = false"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { PlusIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/solid'
import ConfirmModal from '@/components/ConfirmModal.vue'
import { toastSuccess, toastError } from '@/utils/toast'

const paymentForms = ref([])
const showModal = ref(false)
const editMode = ref(false)
const selectedItem = ref(null)
const showConfirm = ref(false)

const form = ref({ code: '', description: '' })
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

const fetchPaymentForms = async () => {
  try {
    const res = await fetch('/catalog-payment-forms')
    const json = await res.json()
    paymentForms.value = json.data
  } catch (err) {
    toastError('Error al cargar formas de pago')
  }
}

const openCreateModal = () => {
  form.value = { code: '', description: '' }
  selectedItem.value = null
  editMode.value = false
  showModal.value = true
}

const editItem = (item) => {
  form.value = { code: item.code, description: item.description }
  selectedItem.value = item
  editMode.value = true
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editMode.value = false
  form.value = { code: '', description: '' }
  selectedItem.value = null
}

const saveItem = async () => {
  const id = parseInt(selectedItem.value?.id)
  const isEditing = editMode.value && !isNaN(id)

  const url = isEditing
    ? `/catalog-payment-forms/${id}`
    : `/catalog-payment-forms`

  const method = isEditing ? 'PUT' : 'POST'

  try {
    const res = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: JSON.stringify(form.value)
    })

    const json = await res.json()
    if (!res.ok) throw new Error(json.message || 'Error')

    toastSuccess(isEditing ? 'Forma de pago actualizada' : 'Forma de pago creada')
    await fetchPaymentForms()
    closeModal()
  } catch (err) {
    toastError(err.message)
  }
}

const promptDelete = (item) => {
  selectedItem.value = item
  showConfirm.value = true
}

const deleteItem = async () => {
  try {
    const res = await fetch(`/catalog-payment-forms/${selectedItem.value.id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      }
    })
    const json = await res.json()
    if (!res.ok) throw new Error(json.message || 'Error')

    toastSuccess('Forma de pago eliminada')
    await fetchPaymentForms()
  } catch (err) {
    toastError('Error al eliminar la forma de pago')
  } finally {
    showConfirm.value = false
    selectedItem.value = null
  }
}

onMounted(fetchPaymentForms)
</script>
