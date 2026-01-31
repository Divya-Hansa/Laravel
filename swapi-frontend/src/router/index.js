import { createRouter, createWebHistory } from 'vue-router'

import PeoplePage from '@/pages/peoplePage.vue'
import FilmsPage from '@/pages/filmsPage.vue'
import PlanetsPage from '@/pages/planetsPage.vue'
import SpeciesPage from '@/pages/speciesPage.vue'
import StarshipsPage from '@/pages/starshipsPage.vue'
import VehiclesPage from '@/pages/vechiclesPage.vue'

const routes = [
  { path: '/', redirect: '/people' },

  { path: '/people', component: PeoplePage },
  { path: '/films', component: FilmsPage },
  { path: '/planets', component: PlanetsPage },
  { path: '/species', component: SpeciesPage },
  { path: '/starships', component: StarshipsPage },
  { path: '/vehicles', component: VehiclesPage },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
