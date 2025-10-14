<template>
  <div>
    <!-- Aquí podríamos poner un encabezado/navegación común -->
    <header>
      <nav>
        <router-link to="/">Inicio</router-link> |
        <router-link to="/tintos">Tinto</router-link> |
        <router-link to="/blancos">Blanco</router-link> |
        <router-link to="/rosados">Rosado</router-link> |
        <router-link to="/espumosos">Espumoso</router-link> |
        <router-link to="/carrito">Carrito</router-link>
      </nav>
    </header>

    <!-- El contenido de la página actual se renderizará aquí -->
    <main>
      <router-view></router-view>
    </main>

    <!-- Aquí podríamos poner un pie de página común -->
    <footer>
      <p>&copy; 2025 Proyecto de Vinos</p>
    </footer>
  </div>
</template>

<script>
export default {
  name: 'App'
}
</script>

<style>
/* Importamos los estilos globales que ya tenías */
@import '../../../public/styles.css';

/* Estilos básicos para la navegación */
header {
  background-color: #333;
  color: white;
  padding: 1rem;
  text-align: center;
}
nav a {
  color: white;
  margin: 0 10px;
  text-decoration: none;
}
nav a.router-link-exact-active {
  font-weight: bold;
  text-decoration: underline;
}
main {
    padding: 1rem;
}
footer {
    text-align: center;
    padding: 1rem;
    margin-top: 2rem;
    background-color: #f2f2f2;
}
</style>
