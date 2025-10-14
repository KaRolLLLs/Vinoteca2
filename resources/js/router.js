import { createRouter, createWebHistory } from 'vue-router';
import Home from './components/Home.vue';

// Por ahora, solo importamos Home. Los otros componentes se crearán más adelante.
// import Tintos from './components/Tintos.vue';
// import Blancos from './components/Blancos.vue';
// import Rosados from './components/Rosados.vue';
// import Espumosos from './components/Espumosos.vue';
// import Carrito from './components/Carrito.vue';

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home,
  },
  // Rutas de ejemplo (apuntan al mismo componente por ahora)
  {
    path: '/tintos',
    name: 'Tintos',
    component: () => import('./components/Home.vue') // Carga perezosa de ejemplo
  },
  {
    path: '/blancos',
    name: 'Blancos',
    component: () => import('./components/Home.vue')
  },
  {
    path: '/rosados',
    name: 'Rosados',
    component: () => import('./components/Home.vue')
  },
  {
    path: '/espumosos',
    name: 'Espumosos',
    component: () => import('./components/Home.vue')
  },
  {
    path: '/carrito',
    name: 'Carrito',
    component: () => import('./components/Home.vue')
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
