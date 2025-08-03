<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm bg-black/30">
    <div class="bg-gray-900 text-white rounded-xl w-full max-w-sm p-6 shadow-2xl border border-white/10">
      <h2 class="text-lg font-semibold mb-4">
        {{ title }}
      </h2>
      <p class="mb-6 text-sm text-gray-300">{{ message }}</p>

      <div class="flex justify-end gap-3">
        <button
          @click="$emit('cancel')"
          class="cursor-pointer px-4 py-2 rounded bg-white/10 hover:bg-white/20 text-white text-sm">
          Cancelar
        </button>
        <button
          @click="$emit('confirm')"
          class="cursor-pointer px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white text-sm">
          {{ confirmText }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  show: Boolean,
  title: {
    type: String,
    default: 'Estas segura?'
  },
  message: {
    type: String,
    default: 'Esta acción no se puede deshacer.'
  },
  confirmText: {
    type: String,
    default: 'Si, Confirmar'
  }
})
defineEmits(['confirm', 'cancel'])
</script>
