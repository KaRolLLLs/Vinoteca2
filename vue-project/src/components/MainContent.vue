<template>
  <main class="main-content">
    <!-- Sección de características -->
    <section class="container container-features">
      <div class="card-feature" v-for="(feature, i) in features" :key="i">
        <font-awesome-icon :icon="feature.icon" class="icon-md" />
        <div class="feature-content">
          <span>{{ feature.title }}</span>
          <p>{{ feature.text }}</p>
        </div>
      </div>
    </section>

    <!-- Mejores categorías -->
    <section class="container top-categories">
      <h1 class="heading-1">Mejores Categorías</h1>
      <div class="container-categories">
        <div
          v-for="(cat, i) in categories"
          :key="i"
          class="card-category"
          :class="cat.class"
        >
          <p>{{ cat.name }}</p>
          <span><a :href="cat.link">Ver más</a></span>
        </div>
      </div>
    </section>

    <!-- Productos -->
    <section class="productos container">
      <h2>Vinos Disponibles</h2>
      <div class="grid-productos">
        <div v-for="vino in vinos" :key="vino.id" class="producto-card">
          <div class="producto-imagen">
            <img :src="vino.imagen_url" :alt="vino.nombre" />
            <div class="iconos-acciones">
              <button title="Ver"><font-awesome-icon icon="eye" class="icon-md" /></button>
              <button title="Favorito"><font-awesome-icon icon="heart" class="icon-md" /></button>
              <button title="Compartir"><font-awesome-icon icon="share-nodes" class="icon-md" /></button>
            </div>
          </div>
          <div class="producto-detalles">
            <div class="estrellas">
              <font-awesome-icon icon="star" class="icon-md" v-for="i in 4" :key="i" />
              <font-awesome-icon :icon="['far', 'star']" class="icon-md" />
            </div>
            <h3>{{ vino.nombre }}</h3>
            <div class="producto-precio">
              <button class="agregar-carrito" @click="agregarAlCarrito(vino)">
                <font-awesome-icon icon="shopping-basket" class="icon-md" />
              </button>
              <span class="precio">${{ parseFloat(vino.precio).toFixed(2) }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Galería -->
    <section class="gallery">
      <img
        v-for="(img, i) in gallery"
        :key="i"
        :src="img.src"
        :alt="img.alt"
        :class="img.class"
      />
    </section>

    <!-- Carrusel de Vinos Recomendados -->
    <section class="container carrusel-vinos">
      <h1 class="heading-1">Vinos Recomendados</h1>
      <div class="carousel-track">
        <div v-for="vino in vinosCarrusel" :key="vino.id" class="producto-card carrusel-item">
          <div class="producto-imagen">
            <img :src="vino.imagen_url" :alt="vino.nombre" />
            <div class="iconos-acciones">
              <button title="Ver"><font-awesome-icon icon="eye" class="icon-md" /></button>
              <button title="Favorito"><font-awesome-icon icon="heart" class="icon-md" /></button>
              <button title="Compartir"><font-awesome-icon icon="share-nodes" class="icon-md" /></button>
            </div>
          </div>
          <div class="producto-detalles">
            <div class="estrellas">
              <font-awesome-icon icon="star" class="icon-md" v-for="i in 4" :key="i" />
              <font-awesome-icon :icon="['far', 'star']" class="icon-md" />
            </div>
            <h3>{{ vino.nombre }}</h3>
            <div class="producto-precio">
              <button class="agregar-carrito" @click="agregarAlCarrito(vino)">
                <font-awesome-icon icon="shopping-basket" class="icon-md" />
              </button>
              <span class="precio">${{ parseFloat(vino.precio).toFixed(2) }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Carrusel de Vinos Tintos -->
    <section class="container carrusel-vinos">
      <h1 class="heading-1">Vinos Tintos</h1>
      <div class="carousel-track">
        <div v-for="vino in vinosTinto" :key="vino.id" class="producto-card carrusel-item">
          <div class="producto-imagen">
            <img :src="vino.imagen_url" :alt="vino.nombre" />
            <div class="iconos-acciones">
              <button title="Ver"><font-awesome-icon icon="eye" class="icon-md" /></button>
              <button title="Favorito"><font-awesome-icon icon="heart" class="icon-md" /></button>
              <button title="Compartir"><font-awesome-icon icon="share-nodes" class="icon-md" /></button>
            </div>
          </div>
          <div class="producto-detalles">
            <div class="estrellas">
              <font-awesome-icon icon="star" class="icon-md" v-for="i in 4" :key="i" />
              <font-awesome-icon :icon="['far', 'star']" class="icon-md" />
            </div>
            <h3>{{ vino.nombre }}</h3>
            <div class="producto-precio">
              <button class="agregar-carrito" @click="agregarAlCarrito(vino)">
                <font-awesome-icon icon="shopping-basket" class="icon-md" />
              </button>
              <span class="precio">${{ parseFloat(vino.precio).toFixed(2) }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Especiales -->
    <section class="container specials">
      <h1 class="heading-1">Especiales</h1>
      <div class="grid-productos">
        <div v-for="vino in especiales" :key="vino.id" class="producto-card">
          <div class="producto-imagen">
            <img :src="vino.imagen_url" :alt="vino.nombre" />
            <div class="iconos-acciones">
              <button title="Ver"><font-awesome-icon icon="eye" class="icon-md" /></button>
              <button title="Favorito"><font-awesome-icon icon="heart" class="icon-md" /></button>
              <button title="Compartir"><font-awesome-icon icon="share-nodes" class="icon-md" /></button>
            </div>
          </div>
          <div class="producto-detalles">
            <div class="estrellas">
              <font-awesome-icon icon="star" class="icon-md" v-for="i in 4" :key="i" />
              <font-awesome-icon :icon="['far', 'star']" class="icon-md" />
            </div>
            <h3>{{ vino.nombre }}</h3>
            <div class="producto-precio">
              <button class="agregar-carrito" @click="agregarAlCarrito(vino)">
                <font-awesome-icon icon="shopping-basket" class="icon-md" />
              </button>
              <span class="precio">${{ parseFloat(vino.precio).toFixed(2) }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Blogs -->
    <section class="container blogs">
      <h1 class="heading-1">Últimos Blogs</h1>
      <div class="container-blogs">
        <div class="card-blog" v-for="(blog, i) in blogs" :key="i">
          <div class="container-img">
            <img :src="blog.img" :alt="blog.title" />
            <div class="button-group-blog">
              <span><font-awesome-icon icon="magnifying-glass" class="icon-md" /></span>
              <span><font-awesome-icon icon="link" class="icon-md" /></span>
            </div>
          </div>
          <div class="content-blog">
            <h3>{{ blog.title }}</h3>
            <span>{{ blog.date }}</span>
            <p>{{ blog.text }}</p>
            <div class="btn-read-more">Leer más</div>
          </div>
        </div>
      </div>
    </section>
  </main>
</template>

<script setup>
import { ref, onMounted } from "vue";

const vinos = ref([]);
const especiales = ref([]);

const features = [
  { icon: ['fas', 'plane-up'], title: "Envío gratuito a nivel mundial", text: "En pedido superior a $150" },
  { icon: ['fas', 'wallet'], title: "Contrareembolso", text: "100% garantía de devolución de dinero" },
  { icon: ['fas', 'gift'], title: "Tarjeta regalo especial", text: "Ofrece bonos especiales con regalo" },
  { icon: ['fas', 'headset'], title: "Servicio al cliente 24/7", text: "LLámenos 24/7 al 123-456-7890" }
];

const categories = [
  { name: "Tinto", link: "tintos.html", class: "category-moca" },
  { name: "Espumoso", link: "espumosos.html", class: "category-expreso" },
  { name: "Blanco", link: "blancos.html", class: "category-capuchino" }
];

const vinosCarrusel = ref([]);

onMounted(async () => {
  const res = await fetch("http://localhost:8000/api/vinos");
  const data = await res.json();
  vinos.value = data;
  especiales.value = data.slice(0, 6);
  vinosCarrusel.value = data.slice(6, 12); // ajusta según lo que quieras mostrar
});

const vinosTinto = ref([]);

onMounted(async () => {
  const res = await fetch("http://localhost:8000/api/vinos");
  const data = await res.json();

  vinos.value = data;
  especiales.value = data.slice(0, 6);
  vinosCarrusel.value = data.slice(6, 12);

  vinosTinto.value = data.filter(v => v.categoria_id === 1);
});

const gallery = [
  { src: new URL('@/assets/img/g1.jpeg', import.meta.url).href, alt: 'Gallery Img1', class: 'gallery-img-1' },
  { src: new URL('@/assets/img/g2.jpeg', import.meta.url).href, alt: 'Gallery Img2', class: 'gallery-img-2' },
  { src: new URL('@/assets/img/g3.jpeg', import.meta.url).href, alt: 'Gallery Img3', class: 'gallery-img-3' },
  { src: new URL('@/assets/img/g4.jpeg', import.meta.url).href, alt: 'Gallery Img4', class: 'gallery-img-4' },
  { src: new URL('@/assets/img/g5.jpeg', import.meta.url).href, alt: 'Gallery Img5', class: 'gallery-img-5' }
];

const blogs = [
  { img: new URL('@/assets/img/blog-1.jpg', import.meta.url).href, title: "Lorem, ipsum dolor sit", date: "29 Noviembre 2022", text: "Lorem ipsum dolor sit amet consectetur adipisicing elit." },
  { img: new URL('@/assets/img/blog-2.jpg', import.meta.url).href, title: "Lorem, ipsum dolor sit", date: "29 Noviembre 2022", text: "Ratione et, dolore ipsum quaerat iure illum reprehenderit." },
  { img: new URL('@/assets/img/blog-3.jpeg', import.meta.url).href, title: "Lorem, ipsum dolor sit", date: "29 Noviembre 2022", text: "Maxime amet dolor voluptas facilis corporis consequatur." }
];

onMounted(async () => {
  const res = await fetch("http://localhost:8000/api/vinos");
  const data = await res.json();
  vinos.value = data;
  especiales.value = data.slice(0, 6);
});

function agregarAlCarrito(vino) {
  let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
  const index = carrito.findIndex((item) => item.id === vino.id);

  if (index >= 0) carrito[index].cantidad += 1;
  else carrito.push({ ...vino, cantidad: 1 });

  localStorage.setItem("carrito", JSON.stringify(carrito));
  alert(`${vino.nombre} fue agregado al carrito.`);
}
</script>


<style scoped>

/* 🔸 Layout general */

/* ********************************** */
/*            MAIN CONTENT            */
/* ********************************** */
.main-content {
	background-color: var(--background-color);
}

.precio {
  font-weight: bold;
  font-size: 1.4rem;
  color: rgb(22, 18, 18); /* Puedes cambiar el color si lo deseas */
}

/* ********************************** */
/*              FEATURES              */
/* ********************************** */
.container-features {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 3rem;
	padding: 3rem 0;
}

.card-feature {
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 1.5rem;

	background-color: #fff;
	border-radius: 1rem;
	padding: 1.5rem 0;
}

.card-feature i {
	font-size: 2.7rem;
	color: var(--primary-color);
}

.feature-content {
	display: flex;
	flex-direction: column;
	gap: 0.5rem;
}

.feature-content span {
	font-weight: 700;
	font-size: 1.2rem;
	color: var(--dark-color);
}

.feature-content p {
	color: #777;
	font-weight: 500;
}

/* ********************************** */
/*             CATEGORIES             */
/* ********************************** */

.top-categories {
  display: flex;
  flex-direction: column;
  gap: 2rem;
  margin-bottom: 3rem;
}

.container-categories {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 3rem;
}

.card-category {
  height: 20rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  border-radius: 2rem;
  gap: 2rem;
  position: relative;
  overflow: hidden;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.card-category::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(#00000080, #00000080);
  z-index: 0;
}

.card-category p,
.card-category span {
  position: relative;
  z-index: 1;
}

/* 🔸 Fondos específicos con rutas adaptadas para Vue */
.category-moca {
  background-image: url('@/assets/img/VIno-tinto-categoria.avif');
  background-position: bottom;
}

.category-capuchino {
  background-image: url('@/assets/img/vino-blanco-categoria.webp');
}

.category-expreso {
  background-image: url('@/assets/img/Espumoso-categoria.jpeg');
}

/* 🔸 Texto */
.card-category p {
  font-size: 2.5rem;
  color: #fff;
  text-transform: capitalize;
  position: relative;
}

.card-category p::after {
  content: '';
  width: 2.5rem;
  height: 2px;
  background-color: #fff;
  position: absolute;
  bottom: -1rem;
  left: 50%;
  transform: translate(-50%, 50%);
}

.card-category span a {
  font-size: 1.6rem;
  color: #fff;
  cursor: pointer;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s ease;
}

.card-category span a:hover {
  color: var(--primary-color);
}

/* 🔸 Hover visual */
.card-category:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}
/* ********************************** */
/*            TOP PRODUCTS            */
/* ********************************** */
.top-products {
	display: flex;
	flex-direction: column;
	gap: 2rem;
	margin-bottom: 3rem;
}

.container-options {
	display: flex;
	justify-content: center;
	gap: 2rem;
	margin-bottom: 1rem;
}

.container-options span {
	color: #777;
	background-color: #fff;
	padding: 0.7rem 3rem;
	font-size: 1.4rem;
	text-transform: capitalize;
	border-radius: 2rem;
	cursor: pointer;
}

.container-options span:hover {
	background-color: var(--primary-color);
	color: #fff;
}

.container-options span.active {
	background-color: var(--primary-color);
	color: #fff;
}
/* ____________________________________________ */
.productos {
  margin-bottom: 4rem; /* Ajusta según tu diseño */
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
  border-radius: 0.5rem;
}

.icon-md {
  font-size: 2rem;
  margin-right: 0.3rem;
  vertical-align: middle;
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

/* _______________CARRUSEL__________________ */

.carrusel-vinos {
  margin: 3rem auto;
  width: 100%;
  max-width: 1200px; /* o el ancho que uses en otras secciones */
  padding: 0 1rem;
}

.carousel-track {
  display: flex;
  gap: 2rem;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  padding: 1rem 0;
}

.carrusel-item {
  flex: 0 0 auto;
  scroll-snap-align: start;
  width: 240px; /* igual al minmax de grid-productos */
}

.carousel-card {
  min-width: 200px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  text-align: center;
  padding: 1rem;
}

.carousel-img img {
  max-width: 100%;
  border-radius: 4px;
}

.carousel-info h3 {
  font-size: 1rem;
  margin: 0.5rem 0;
}

.precio {
  font-weight: bold;
  color: #a00;
}

/* 🔸 Galería */
/* ********************************** */
/*               GALLERY              */
/* ********************************** */
.gallery {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	grid-template-rows: repeat(2, 30rem);
	gap: 1.5rem;
	margin-bottom: 3rem;
}

.gallery img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.gallery-img-3 {
	grid-column: 2/4;
	grid-row: 1/3;
}


/* ********************************** */
/*                BLOGS               */
/* ********************************** */
.blogs {
	display: flex;
	flex-direction: column;
	gap: 2rem;
}

.container-blogs {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 3rem;
}

.card-blog {
	display: flex;
	flex-direction: column;
	gap: 2rem;
}

.card-blog .container-img {
	border-radius: 2rem;
	cursor: pointer;
	position: relative;
	overflow: hidden;
}

.button-group-blog {
	position: absolute;
	bottom: 1.5rem;
	right: -2.5rem;

	display: flex;
	gap: 0.7rem;
	z-index: -1;
	transition: all 0.3s ease;
}

.card-blog:hover .button-group-blog {
	z-index: 0;
	right: 1.5rem;
}

.button-group-blog span {
	background-color: #fff;
	padding: 1rem;
	border-radius: 50%;
	transition: all 0.4s ease;

	display: flex;
	align-items: center;
	justify-content: center;
}

.button-group-blog span i {
	font-size: 1.3rem;
}

.button-group-blog span:hover {
	background-color: var(--primary-color);
}

.button-group-blog span:hover i {
	color: #fff;
}

.content-blog h3 {
	font-size: 1.8rem;
	margin-bottom: 1.7rem;
	color: var(--dark-color);
	font-weight: 500;
}

.content-blog h3:hover {
	color: var(--primary-color);
	cursor: pointer;
}

.content-blog p {
	margin-top: 1rem;
	font-size: 1.4rem;
	color: #777;
}

.content-blog span {
	color: var(--primary-color);
	font-size: 1.3rem;
}

.btn-read-more {
	padding: 1rem 3rem;
	background-color: var(--primary-color);
	color: #fff;
	text-transform: uppercase;
	font-size: 1.4rem;
	border-radius: 2rem;
	margin: 3rem 0 5rem;
	display: inline-block;
	cursor: pointer;
}

.btn-read-more:hover {
	background-color: var(--dark-color);
}

/* 🔸 Responsividad adicional */
@media (max-width: 992px) {
    .container-features {
        grid-template-columns: repeat(2, 1fr);
    }
    .container-blogs {
        grid-template-columns: repeat(2, 1fr);
    }
    .gallery {
        grid-template-rows: repeat(3, 20rem);
    }
    .gallery-img-3 {
        grid-column: 1/-1;
        grid-row: 1/2;
    }
}

@media (max-width: 768px) {
  .producto-precio {
    flex-direction: column;
    gap: 0.5rem;
  }

  .agregar-carrito {
    width: 100%;
  }

  .card-feature,
  .card-category,
  .producto-card,
  .card-blog {
    padding: 1rem;
  }

  .container-features,
  .container-categories,
  .container-blogs {
    gap: 1rem;
  }

  .grid-productos {
    gap: 1rem;
    grid-template-columns: repeat(2, 1fr);
  }

  .gallery {
	grid-template-columns: repeat(2, 1fr);
    grid-template-rows: repeat(4, 20rem);
  }
  .gallery-img-3 {
    grid-column: 1/-1;
    grid-row: initial;
  }
}

@media (max-width: 576px) {
    .container-features {
        grid-template-columns: 1fr;
    }
    .container-categories {
        grid-template-columns: 1fr;
    }
    .container-blogs {
        grid-template-columns: 1fr;
    }
    .grid-productos {
        grid-template-columns: 1fr;
    }
    .gallery {
        grid-template-columns: 1fr;
        grid-template-rows: repeat(5, 20rem);
    }
}

html, body {
  overflow-x: hidden;
}
</style>
