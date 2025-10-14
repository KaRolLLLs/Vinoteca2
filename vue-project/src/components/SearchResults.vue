<template>
  <div>
    <Header />
    <main class="main-content">
      <section class="productos container">
        <h2>Resultados de la Búsqueda para: "{{ query }}"</h2>
        <div v-if="filteredVinos.length > 0" class="grid-productos">
          <div v-for="vino in filteredVinos" :key="vino.id" class="producto-card">
            <div class="producto-imagen">
              <img :src="vino.imagen_url" :alt="vino.nombre" />
            </div>
            <div class="producto-detalles">
              <h3>{{ vino.nombre }}</h3>
              <p>{{ vino.categoria.nombre }}</p>
              <div class="producto-precio">
                <button class="agregar-carrito" @click="agregarAlCarrito(vino)">
                  <font-awesome-icon icon="shopping-basket" class="icon-md" />
                </button>
                <span class="precio">${{ parseFloat(vino.precio).toFixed(2) }}</span>
              </div>
            </div>
          </div>
        </div>
        <div v-else>
          <p>No se encontraron vinos que coincidan con su búsqueda.</p>
        </div>
      </section>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { useRoute } from 'vue-router';
import Header from './Header.vue';
import Footer from './Footer.vue';

const route = useRoute();
const query = ref(route.params.query);
const vinos = ref([]);

watch(() => route.params.query, (newQuery) => {
  query.value = newQuery;
});

const filteredVinos = computed(() => {
  if (!query.value) {
    return [];
  }
  const lowerCaseQuery = query.value.toLowerCase();
  return vinos.value.filter(vino =>
    vino.nombre.toLowerCase().includes(lowerCaseQuery) ||
    (vino.categoria && vino.categoria.nombre.toLowerCase().includes(lowerCaseQuery))
  );
});

onMounted(async () => {
  try {
    const res = await fetch("http://localhost:8000/api/vinos?include=categoria");
    const data = await res.json();
    vinos.value = data;
  } catch (error) {
    console.error('Error fetching vinos:', error);
  }
});

function agregarAlCarrito(vino) {
  let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
  const index = carrito.findIndex((item) => item.id === vino.id);

  if (index >= 0) {
    carrito[index].cantidad += 1;
  } else {
    carrito.push({ ...vino, cantidad: 1 });
  }

  localStorage.setItem("carrito", JSON.stringify(carrito));
  alert(`${vino.nombre} fue agregado al carrito.`);
}
</script>

<style scoped>
.main-content {
  padding-top: 2rem;
}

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

.producto-imagen img {
  width: 100%;
  border-radius: 0.5rem;
}

.producto-detalles {
  text-align: center;
  margin-top: 1rem;
}

.producto-precio {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 0.5rem;
}

.agregar-carrito {
  background-color: #a4743f;
  border: none;
  color: white;
  padding: 0.4rem 0.8rem;
  border-radius: 0.4rem;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.agregar-carrito:hover {
  background-color: #8c6031;
}

.precio {
  font-weight: bold;
  font-size: 1.4rem;
  color: rgb(22, 18, 18);
}
</style>