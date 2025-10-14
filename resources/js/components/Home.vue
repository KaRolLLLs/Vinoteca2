<template>
  <div>
    <section class="banner">
      <div class="content-banner">
        <p>Vino de calidad</p>
        <h2>100% Natural <br />Vino Elegante</h2>
        <a href="#">Comprar ahora</a>
      </div>
    </section>

    <main class="main-content">
      <section class="container container-features">
        <div class="card-feature">
          <i class="fa-solid fa-plane-up"></i>
          <div class="feature-content">
            <span>Envío gratuito a nivel mundial</span>
            <p>En pedido superior a $150</p>
          </div>
        </div>
        <div class="card-feature">
          <i class="fa-solid fa-wallet"></i>
          <div class="feature-content">
            <span>Contrareembolso</span>
            <p>100% garantía de devolución de dinero</p>
          </div>
        </div>
        <div class="card-feature">
          <i class="fa-solid fa-gift"></i>
          <div class="feature-content">
            <span>Tarjeta regalo especial</span>
            <p>Ofrece bonos especiales con regalo</p>
          </div>
        </div>
        <div class="card-feature">
          <i class="fa-solid fa-headset"></i>
          <div class="feature-content">
            <span>Servicio al cliente 24/7</span>
            <p>LLámenos 24/7 al 123-456-7890</p>
          </div>
        </div>
      </section>

      <section class="container top-categories">
        <h1 class="heading-1">Mejores Categorías</h1>
        <div class="container-categories">
          <div class="card-category category-moca">
            <p>Tinto</p>
            <span><router-link to="/tintos">Ver más</router-link></span>
          </div>
          <div class="card-category category-expreso">
            <p>Espumoso</p>
            <span><router-link to="/espumosos">Ver más</router-link></span>
          </div>
          <div class="card-category category-capuchino">
            <p>Blanco</p>
            <span><router-link to="/blancos">Ver más</router-link></span>
          </div>
        </div>
      </section>

      <section class="productos container">
        <h2>Vinos Disponibles</h2>
        <div v-if="vinos.length" class="grid-productos">
          <div v-for="vino in vinos" :key="vino.id" class="producto-card">
            <div class="producto-imagen">
              <img :src="vino.imagen_url" :alt="vino.nombre" />
              <div class="iconos-acciones">
                <button title="Ver"><i class="fa fa-eye"></i></button>
                <button title="Favorito"><i class="fa fa-heart"></i></button>
                <button title="Compartir"><i class="fa fa-share-nodes"></i></button>
              </div>
            </div>
            <div class="producto-detalles">
              <div class="estrellas">
                <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa-regular fa-star"></i>
              </div>
              <h3>{{ vino.nombre }}</h3>
              <div class="producto-precio">
                <button class="agregar-carrito" @click="agregarAlCarrito(vino)">
                  <i class="fa fa-shopping-basket"></i>
                </button>
                <span>${{ parseFloat(vino.precio).toFixed(2) }}</span>
              </div>
            </div>
          </div>
        </div>
        <div v-else>
          <p>Cargando vinos...</p>
        </div>
      </section>

      <!-- Otras secciones como gallery, specials, blogs pueden ir aquí -->

    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const vinos = ref([]);

const fetchVinos = async () => {
  try {
    const response = await axios.get('http://localhost:8000/api/vinos');
    vinos.value = response.data;
  } catch (error) {
    console.error('Error al obtener los vinos:', error);
  }
};

const agregarAlCarrito = (vino) => {
  let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
  const index = carrito.findIndex(item => item.id === vino.id);

  if (index >= 0) {
    carrito[index].cantidad += 1;
  } else {
    carrito.push({ ...vino, cantidad: 1 });
  }

  localStorage.setItem('carrito', JSON.stringify(carrito));
  alert(`${vino.nombre} fue agregado al carrito.`);
  // Aquí podrías actualizar un estado global para el carrito en el header
};

onMounted(() => {
  fetchVinos();
});
</script>

<style scoped>
/* Los estilos de producto-card y otros que estaban en linea en el HTML original */
.productos {
  margin-bottom: 4rem;
}

.grid-productos {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.producto-card {
  background: white;
  border-radius: 1rem;
  padding: 1rem;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  transition: transform 0.3s;
}

.producto-card:hover {
  transform: translateY(-5px);
}

.producto-imagen {
  position: relative;
  text-align: center;
}

.producto-imagen img {
  width: 100%;
  height: 200px; /* Altura fija para consistencia */
  object-fit: cover; /* Para que la imagen cubra el espacio sin deformarse */
  border-radius: 0.5rem;
}

.iconos-acciones {
  position: absolute;
  top: 8px;
  right: 8px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.iconos-acciones button {
  background: white;
  border: none;
  border-radius: 50%;
  padding: 0.5rem;
  cursor: pointer;
  color: #a4743f;
  box-shadow: 0 0 5px rgba(0,0,0,0.1);
}

.producto-detalles {
  text-align: center;
  margin-top: 1rem;
}

.estrellas {
  color: gold;
  margin-bottom: 0.5rem;
}

.producto-precio {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 0.5rem;
}

.agregar-carrito {
  background: none;
  border: none;
  cursor: pointer;
  color: #a4743f;
  font-size: 1.5rem;
}
</style>