<script setup>
import { HomeIcon, UsersIcon, ArchiveBoxIcon } from '@heroicons/vue/24/outline'
import { useRoute } from 'vue-router'

const route = useRoute()
</script>

<template>
  <div class="flex h-screen bg-gray-900 text-white">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 p-4">
      <h1 class="text-xl font-bold mb-6 flex items-center gap-2">
        <ArchiveBoxIcon class="w-6 h-6" />
        FacturaMX
      </h1>
      <nav class="space-y-2">
        <RouterLink to="/" class="flex items-center gap-3 px-4 py-2 rounded" :class="{
          'bg-blue-600': route.path === '/',
          'hover:bg-blue-500': route.path !== '/'
        }">
          <HomeIcon class="w-5 h-5" />
          Inicio
        </RouterLink>
        <RouterLink to="/clients" class="flex items-center gap-3 px-4 py-2 rounded" :class="{
          'bg-blue-600': route.path === '/clients',
          'hover:bg-blue-500': route.path !== '/clients'
        }">
          <UsersIcon class="w-5 h-5" />
          Clientes
        </RouterLink>
        <RouterLink to="/catalogs" class="flex items-center gap-3 px-4 py-2 rounded" :class="{
          'bg-blue-600': route.path.startsWith('/catalogs'),
          'hover:bg-blue-500': !route.path.startsWith('/catalogs')
        }">
          <ArchiveBoxIcon class="w-5 h-5" />
          Catálogos
        </RouterLink>
      </nav>
    </aside>

    <main class="flex-1 p-6 overflow-y-auto">
      <router-view />
    </main>
  </div>
</template>
