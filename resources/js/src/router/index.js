// router/index.js
import { createRouter, createWebHistory } from 'vue-router'
import MainLayout from '@/layouts/MainLayout.vue'
import Home from '@/pages/Home.vue'
import Clientes from '@/pages/Clients.vue'
import Catalogos from '@/pages/Catalogs.vue'
import CatalogoUsoCfdi from '@/pages/Catalogs/CatalogUseCfdi.vue'
import CatalogoRegimenFiscal from '@/pages/Catalogs/CatalogoRegimenFiscal.vue'

const routes = [
  {
    path: '/',
    component: MainLayout,
    children: [
      { path: '', name: 'home', component: Home },
      { path: 'clients', name: 'clients', component: Clientes },
      { path: 'catalogs', name: 'catalogs', component: Catalogos },
      { path: 'catalogs/uses-cfdi', name: 'CatalogUseCfdi', component: CatalogoUsoCfdi },
      { path: 'catalogs/tax-regimes', name: 'CatalogoRegimenFiscal', component: CatalogoRegimenFiscal },
      {
        path: 'catalogs/payment-methods',
        name: 'CatalogoFormasPago',
        component: () => import('@/pages/Catalogs/CatalogoFormasPago.vue')
      },
      {
        path: 'catalogs/activities',
        name: 'ActivitiesCatalog',
        component: () => import('@/pages/Catalogs/ActivitiesCatalog.vue')
      }

    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
