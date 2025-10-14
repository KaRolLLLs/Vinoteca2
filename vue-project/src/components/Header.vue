<template>
  <header>
    <div class="container-hero">
      <div class="container hero">
        <!-- 🟣 Soporte -->
        <div class="customer-support">
          <font-awesome-icon icon="headset" class="icon-lg" />
          <div class="content-customer-support">
            <span class="text">Soporte al cliente</span>
            <span class="number">123-456-7890</span>
          </div>
        </div>

        <!-- 🟣 Logo -->
        <div class="container-logo">
          <font-awesome-icon icon="wine-bottle" class="icon-lg" />
          <h1 class="logo"><a href="/">Vinoteca</a></h1>
        </div>

        <!-- 🟣 Usuario -->
        <div class="container-user">
          <a href="User.html"><font-awesome-icon icon="user" class="icon-lg" /></a>

          <div id="user-info">
            <span v-if="usuario">Hola, {{ usuario }}</span>
            <span v-else>No has iniciado sesión.</span>
          </div>

          <router-link to="/carrito" class="shopping-cart-link">
           <font-awesome-icon icon="basket-shopping" class="icon-lg" />
            <div class="content-shopping-cart">
            <span class="text">Carrito</span>
            <span class="number">(0)</span>
          </div>
         </router-link>
        </div>
      </div>
    </div>

    <!-- 🟣 Navbar -->
    <div class="container-navbar">
      <nav class="navbar container">
        <font-awesome-icon icon="bars" class="icon-lg menu-icon" @click="toggleMenu" />

        <ul class="menu" :class="{ 'menu-active': menuVisible }">
          <li><router-link to="/dashboard">Inicio</router-link></li>

          <li class="dropdown">
            <a href="#" @click.prevent="toggleCategorias">Categorías <font-awesome-icon :icon="['fas', 'chevron-down']" /></a>
            <ul v-show="mostrarCategorias" class="dropdown-menu">
              <li><router-link to="/tintos">Vinos Tintos</router-link></li>
              <li><router-link to="/espumosos">Espumosos</router-link></li>
              <li><router-link to="/blancos">Blancos</router-link></li>
              <li><router-link to="/rosados">Rosados</router-link></li>
            </ul>
          </li>
        </ul>

        <!-- 🟣 Buscador -->
        <form class="search-form" @submit.prevent="buscarYRedirigir">
          <input
            type="search"
            v-model="terminoBusqueda"
            placeholder="Buscar..."
            required
          />
          <button class="btn-search">
            <font-awesome-icon icon="magnifying-glass" class="icon-lg" />
          </button>
        </form>
      </nav>
    </div>

    <!-- 🟣 Banner -->
    <section class="banner">
      <div class="content-banner">
        <p>Vino de calidad</p>
        <h2>100% Natural <br />Vino Elegante</h2>
        <a href="#">Comprar ahora</a>
      </div>
    </section>
  </header>

  <!-- 🟢 Aquí importamos la siguiente sección -->
  <MainContent />
  <Footer />
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import MainContent from './MainContent.vue' // 👈 Importamos el componente
import Footer from './Footer.vue'

const usuario = ref(null)
const mostrarCategorias = ref(false)
const terminoBusqueda = ref('')
const router = useRouter()
const menuVisible = ref(false)

onMounted(() => {
  const token = localStorage.getItem('token')

  if (token) {
    fetch('http://localhost:8000/api/usuarios-jwt/miUsuario', {
      method: 'GET',
      headers: {
        'Authorization': 'Bearer ' + token,
        'Content-Type': 'application/json',
      },
    })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          usuario.value = data.user.name
        } else {
          usuario.value = null
        }
      })
      .catch(() => {
        usuario.value = null
      })
  }
})

function buscarYRedirigir() {
  if (terminoBusqueda.value.trim()) {
    router.push({ name: 'searchResults', params: { query: terminoBusqueda.value } })
  }
}

function toggleCategorias() {
  mostrarCategorias.value = !mostrarCategorias.value;
}

function toggleMenu() {
  menuVisible.value = !menuVisible.value;
}
</script>

<style scoped>
/* 🔹 Banner */
.banner {
  background-image: url('@/assets/img/Banner-vino.jpg');
  background-size: cover;
  background-position: center;
  height: 450px;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
  position: relative;
}

.banner::before {
  content: '';
  position: absolute;
  inset: 0;
  background-color: rgba(0, 0, 0, 0.5);
}

.content-banner {
  position: relative;
  z-index: 1;
}

.content-banner p {
  font-size: 1.2rem;
  margin-bottom: 0.5rem;
  letter-spacing: 1px;
}

.content-banner h2 {
  font-size: 2.5rem;
  font-weight: bold;
  margin-bottom: 1.5rem;
}

.content-banner a {
  background-color: #a4743f;
  color: white;
  text-decoration: none;
  padding: 0.8rem 1.5rem;
  border-radius: 0.5rem;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

.content-banner a:hover {
  background-color: #8c6031;
}

.icon-lg {
  font-size: 2.5rem;
  margin-right: 0.5rem;
  vertical-align: middle;
}

/* Dropdown Menu */
.dropdown {
  position: relative;
}

.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  background-color: white;
  border: 1px solid #ddd;
  border-radius: 0.5rem;
  list-style: none;
  padding: 0.5rem 0;
  margin: 0.5rem 0 0;
  min-width: 200px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  z-index: 1000;
}

.dropdown-menu li a {
  display: block;
  padding: 0.75rem 1.5rem;
  color: #333;
  text-decoration: none;
  transition: background-color 0.2s ease;
}

.dropdown-menu li a:hover {
  background-color: #f5f5f5;
}

.dropdown > a {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.menu-icon {
  display: none;
}

.search-form {
  display: flex;
  align-items: center;
}

.search-form input {
  flex-grow: 1;
  border: 1px solid #ccc;
  padding: 0.5rem;
  border-radius: 0.5rem 0 0 0.5rem;
}

.btn-search {
  border-radius: 0 0.5rem 0.5rem 0;
  border: 1px solid #ccc;
  border-left: none;
  padding: 0.5rem;
  background-color: #a4743f;
  color: white;
  cursor: pointer;
}

@media (max-width: 768px) {
  .container-hero {
    padding: 1rem;
  }

  .hero {
    flex-direction: column;
    gap: 1rem;
  }

  .customer-support {
    order: 1;
  }

  .container-logo {
    order: 2;
  }

  .container-user {
    order: 3;
  }

  .menu-icon {
    display: block;
    cursor: pointer;
  }

  .menu {
    display: none;
    flex-direction: column;
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background-color: white;
    padding: 1rem 0;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  }

  .menu-active {
    display: flex;
  }

  .navbar {
    position: relative;
    flex-wrap: wrap;
  }

  .search-form {
    width: 100%;
    margin-top: 1rem;
    order: 4;
  }

  .content-banner h2 {
    font-size: 2rem;
  }
}
</style>