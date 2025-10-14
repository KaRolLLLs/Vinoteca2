<template>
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

<script setup>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
</script>

<style scoped>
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