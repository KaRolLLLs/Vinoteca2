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
        <font-awesome-icon icon="bars" class="icon-lg" />

        <ul class="menu">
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
  </header>
  <div>
    <section class="carrito-container">
      <h2>Carrito de Compras</h2>

      <div v-if="carrito.length === 0">
        <p>El carrito está vacío.</p>
      </div>

      <div v-else>
        <table class="carrito-tabla">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Nombre</th>
              <th>Precio</th>
              <th>Cantidad</th>
              <th>Subtotal</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in carrito" :key="item.id">
              <td><img :src="item.imagen_url" :alt="item.nombre"></td>
              <td>{{ item.nombre }}</td>
              <td>${{ parseFloat(item.precio).toFixed(2) }}</td>
              <td>
                <div class="cantidad-control">
                  <button @click="actualizarCantidad(item.id, item.cantidad - 1)">-</button>
                  <span>{{ item.cantidad }}</span>
                  <button @click="actualizarCantidad(item.id, item.cantidad + 1)">+</button>
                </div>
              </td>
              <td>${{ (item.precio * item.cantidad).toFixed(2) }}</td>
              <td>
                <button @click="eliminarDelCarrito(item.id)" class="boton-eliminar">Eliminar</button>
              </td>
            </tr>
          </tbody>
        </table>

        <div class="total-carrito">
          Total: ${{ total.toFixed(2) }}
        </div>

        <div class="carrito-botones">
          <button @click="finalizarCompra" :disabled="carrito.length === 0">Finalizar Compra</button>
        </div>
      </div>
    </section>
  </div>

    <footer class="footer">
    <div class="footer-top container">
      <!-- Contacto -->
      <div class="footer-section">
        <h3>Vinoteca</h3>
        <p>Avenida Principal #123, Misantla, Veracruz</p>
        <p><font-awesome-icon icon="phone" /> +52 123 456 7890</p>
        <p><font-awesome-icon icon="envelope" /> contacto@vinoteca.mx</p>
      </div>

      <!-- Enlaces útiles -->
      <div class="footer-section">
        <h4>Enlaces útiles</h4>
        <ul>
          <li><router-link to="/">Inicio</router-link></li>
          <li><router-link to="/tienda">Tienda</router-link></li>
          <li><router-link to="/blog">Blog</router-link></li>
          <li><router-link to="/contacto">Contacto</router-link></li>
        </ul>
      </div>

      <!-- Servicios -->
      <div class="footer-section">
        <h4>Servicios</h4>
        <ul>
          <li>Venta de vinos</li>
          <li>Recomendaciones personalizadas</li>
          <li>Blog educativo</li>
          <li>Atención al cliente 24/7</li>
        </ul>
      </div>

      <!-- Redes sociales -->
      <div class="footer-section">
        <h4>Síguenos</h4>
        <p>Conéctate con nosotros en redes sociales para descubrir novedades y promociones.</p>
        <div class="social-icons">
          <a href="https://twitter.com" target="_blank" rel="noopener"><font-awesome-icon :icon="['fab', 'twitter']" /></a>
          <a href="https://facebook.com" target="_blank" rel="noopener"><font-awesome-icon :icon="['fab', 'facebook']" /></a>
          <a href="https://instagram.com" target="_blank" rel="noopener"><font-awesome-icon :icon="['fab', 'instagram']" /></a>
          <a href="https://linkedin.com" target="_blank" rel="noopener"><font-awesome-icon :icon="['fab', 'linkedin']" /></a>
        </div>
      </div>
    </div>

    <!-- Mapa -->
    <div class="footer-map container">
      <h4>Ubicación</h4>
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3762.123456789!2d-96.850000!3d19.930000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cfd123456789ab%3A0xabcdef123456789!2sMisantla%2C%20Veracruz!5e0!3m2!1ses!2smx!4v1660000000000"
        width="100%"
        height="250"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
    </div>

    <!-- Pie final -->
    <div class="footer-bottom">
      <p>&copy; 2025 Vinoteca. Todos los derechos reservados.</p>
    </div>
  </footer>
</template>

<script>
export default {
  name: 'Carrito',
  data() {
    return {
      carrito: [],
    };
  },
  computed: {
    total() {
      return this.carrito.reduce((acc, item) => acc + item.precio * item.cantidad, 0);
    },
  },
  methods: {
    renderizarCarrito() {
      this.carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    },
    actualizarCantidad(id, cantidad) {
      cantidad = parseInt(cantidad);
      if (cantidad < 1) {
        this.eliminarDelCarrito(id);
        return;
      };

      this.carrito = this.carrito.map(item => {
        if (item.id === id) {
          item.cantidad = cantidad;
        }
        return item;
      });

      localStorage.setItem('carrito', JSON.stringify(this.carrito));
    },
    eliminarDelCarrito(id) {
      this.carrito = this.carrito.filter(item => item.id !== id);
      localStorage.setItem('carrito', JSON.stringify(this.carrito));
    },
    async finalizarCompra() {
      const token = localStorage.getItem('token');
      if (!token) {
        alert('Debes iniciar sesión para realizar la compra.');
        return;
      }

      if (this.carrito.length === 0) {
        alert('El carrito está vacío.');
        return;
      }

      const detalles = this.carrito.map(item => ({
        vino_id: item.id,
        cantidad: item.cantidad,
      }));

      try {
        const response = await fetch('http://localhost:8000/api/ventas', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token,
          },
          body: JSON.stringify({ detalles }),
        });

        const data = await response.json();

        if (data.status === 'success') {
          alert('Compra realizada con éxito');
          localStorage.removeItem('carrito');
          this.renderizarCarrito();
        } else {
          alert('Error en la compra: ' + data.message + (data.error ? "\nDetalle: " + data.error : ""));
          console.error("Respuesta del servidor:", data);
        }
      } catch (error) {
        alert('Error al conectar con el servidor: ' + error.message);
        console.error("Error de red:", error);
      }
    },
  },
  mounted() {
    this.renderizarCarrito();
  },
};
</script>

<style scoped>
/* Carrito: estilo general */
.carrito-container {
  max-width: 900px;
  margin: 4rem auto; /* Separación vertical amplia */
  background: #fff;
  border-radius: 1rem;
  padding: 2.5rem;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Separación adicional si el carrito sigue a otra sección */
section + .carrito-container {
  margin-top: 5rem;
}

/* Título del carrito */
.carrito-container h2 {
  text-align: center;
  margin-bottom: 2rem;
  color: #a4743f;
}

/* Tabla de productos */
.carrito-tabla {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 1.5rem;
}

.carrito-tabla th,
.carrito-tabla td {
  padding: 12px 15px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}

.carrito-tabla th {
  background-color: #f5f5f5;
  color: #a4743f;
  font-weight: 600;
}

.carrito-tabla img {
  width: 70px;
  height: auto;
  border-radius: 0.5rem;
}

/* Controles de cantidad */
.cantidad-control {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.5rem;
}

.cantidad-control button {
  background-color: #a4743f;
  border: none;
  color: white;
  font-weight: bold;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  cursor: pointer;
  transition: background-color 0.3s;
}

.cantidad-control button:hover {
  background-color: #785f2c;
}

.cantidad-control span {
  min-width: 24px;
  display: inline-block;
  text-align: center;
  font-weight: 600;
}

/* Botón eliminar */
.boton-eliminar {
  background-color: #ff4c4c;
  border: none;
  color: white;
  padding: 6px 12px;
  border-radius: 0.5rem;
  cursor: pointer;
  transition: background-color 0.3s;
}

.boton-eliminar:hover {
  background-color: #cc3b3b;
}

/* Total del carrito */
.total-carrito {
  text-align: right;
  font-size: 1.3rem;
  font-weight: 700;
  color: #333;
  margin-bottom: 2rem;
}

/* Botones del carrito */
.carrito-botones {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}

.carrito-botones button {
  background-color: #a4743f;
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  font-size: 1rem;
  border-radius: 0.7rem;
  cursor: pointer;
  transition: background-color 0.3s;
}

.carrito-botones button:hover {
  background-color: #785f2c;
}

/* Responsive: celulares y pantallas pequeñas */
@media (max-width: 600px) {
  .carrito-tabla th,
  .carrito-tabla td {
    padding: 8px 6px;
  }

  .carrito-tabla img {
    width: 50px;
  }

  .carrito-botones {
    flex-direction: column;
    align-items: stretch;
  }

  .carrito-botones button {
    width: 100%;
  }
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

.footer {
  background-color: rgb(199,161,122);
  color: #f1f1f1;
  font-family: 'Poppins', sans-serif;
  padding-top: 3rem;
}

.footer-top {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 2rem;
  margin-bottom: 2rem;
}

.footer-section h3,
.footer-section h4 {
  font-size: 1.4rem;
  margin-bottom: 1rem;
  color: #a4743f;
}

.footer-section p,
.footer-section li {
  font-size: 1rem;
  margin-bottom: 0.5rem;
}

.footer-section ul {
  list-style: none;
  padding: 0;
}

.footer-section a {
  text-decoration: none;
  color: #4a3f35;
  transition: color 0.3s ease;
}

.footer-section a:hover {
  color: var(--primary-color);
}

.social-icons a {
  font-size: 1.5rem;
  margin-right: 1rem;
  color: #4a3f35;
  transition: color 0.3s ease;
}

.social-icons a:hover {
  color: var(--primary-color);
}

.footer-map {
  margin-bottom: 2rem;
}

.footer-map h4 {
  margin-bottom: 1rem;
  color: #a4743f;
}

.footer-bottom {
  text-align: center;
  font-size: 0.9rem;
  padding: 1rem 0;
  border-top: 1px solid #ddd;
}
</style>