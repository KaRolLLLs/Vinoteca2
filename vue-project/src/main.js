import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import './assets/styles.css';

// Font Awesome setup
import { library } from '@fortawesome/fontawesome-svg-core';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

// Íconos sólidos
import {
  faEye,
  faHeart,
  faShareNodes,
  faStar,
  faShoppingBasket,
  faPlaneUp,
  faWallet,
  faGift,
  faHeadset,
  faMagnifyingGlass,
  faLink
} from '@fortawesome/free-solid-svg-icons';

// Íconos regulares
import { faStar as faStarRegular } from '@fortawesome/free-regular-svg-icons';

// Agregar íconos a la librería
library.add(
  faEye,
  faHeart,
  faShareNodes,
  faStar,
  faStarRegular,
  faShoppingBasket,
  faPlaneUp,
  faWallet,
  faGift,
  faHeadset,
  faMagnifyingGlass,
  faLink
);

// Crear la app
const app = createApp(App);

// Registrar el componente global
app.component('font-awesome-icon', FontAwesomeIcon);

// Usar router y montar
app.use(router).mount('#app');