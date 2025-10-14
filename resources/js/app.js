import './bootstrap';

import { createApp } from 'vue';
import App from './components/App.vue';
import router from './router';
import axios from 'axios';

// Hacemos axios accesible globalmente en los componentes Vue
// No es estrictamente necesario con <script setup>, pero puede ser útil.
const app = createApp(App);
app.config.globalProperties.$axios = axios;

app.use(router);

app.mount('#app');
