import { createRouter, createWebHistory } from 'vue-router'
import User from '../components/User.vue'
import Header from '../components/Header.vue'
import Carrito from '../components/Carrito.vue'
import SearchResults from '../components/SearchResults.vue'

const routes = [
  { path: '/', component: User },         // login
  { path: '/dashboard', component: Header }, // dashboard
  { path: '/carrito', component: Carrito }, // carrito
  { path: '/search/:query', component: SearchResults, name: 'searchResults' } // search results
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router