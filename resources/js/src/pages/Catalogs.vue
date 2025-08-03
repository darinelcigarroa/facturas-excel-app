<template>
  <div class="p-8 min-h-screen bg-gray-800 text-white">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-2xl font-semibold">Gestión de catálogos y clientes</h1>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div
        v-for="card in cards"
        :key="card.title"
        @click="goTo(card.route)"
        class="cursor-pointer bg-gray-900 hover:bg-gray-700 transition rounded-xl p-6 flex flex-col items-center text-center shadow-lg"
      >
        <component :is="card.icon" class="w-10 h-10 text-blue-500 mb-4" />
        <h3 class="font-bold text-lg mb-1">{{ card.title }}</h3>
        <p class="text-sm text-gray-400">{{ card.description }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { DocumentTextIcon, BuildingOfficeIcon, CreditCardIcon } from '@heroicons/vue/24/solid'
import { useRouter } from 'vue-router'

const router = useRouter()
const goTo = (path) => router.push(path)

const cards = [
  {
    title: 'Catálogo de Uso CFDI',
    description: 'Gestiona los tipos de uso de CFDI.',
    icon: DocumentTextIcon,
    route: '/catalogs/uses-cfdi'
  },
  {
    title: 'Catálogo de Régimen Fiscal',
    description: 'Administra los regímenes fiscales.',
    icon: BuildingOfficeIcon,
    route: '/catalogs/tax-regimes'
  },
  {
    title: 'Catálogo de Formas de Pago',
    description: 'Configura las formas de pago aceptadas.',
    icon: CreditCardIcon,
    route: '/catalogs/payment-methods'
  },
  {
    title: 'Catálogo de actividades',
    description: 'Configura las actividades de tus clientes.',
    icon: CreditCardIcon,
    route: '/catalogs/activities'
  }
]
</script>
