<template>
  <div class="page-container">
    <!-- Login -->
    <div class="container" v-if="showLogin">
      <h2>Iniciar Sesión</h2>
      <form @submit.prevent="loginUser">
        <label for="name-login">Nombre</label>
        <input type="text" id="name-login" v-model.trim="loginData.name" required placeholder="Tu nombre" />

        <label for="email-login">Correo electrónico</label>
        <input type="email" id="email-login" v-model.trim="loginData.email" required placeholder="usuario@ejemplo.com" />

        <label for="password-login">Contraseña</label>
        <input type="password" id="password-login" v-model="loginData.password" required placeholder="********" />

        <button type="submit">Ingresar</button>
        <div class="error-msg">{{ loginError }}</div>
      </form>

      <div class="toggle-link" @click="toggleForm">¿No tienes cuenta? Regístrate</div>
    </div>

    <!-- Registro -->
    <div class="container" v-else>
      <h2>Crear Cuenta</h2>
      <form @submit.prevent="registerUser">
        <label for="name-register">Nombre</label>
        <input type="text" id="name-register" v-model.trim="registerData.name" required placeholder="Tu nombre" />

        <label for="email-register">Correo electrónico</label>
        <input type="email" id="email-register" v-model.trim="registerData.email" required placeholder="usuario@ejemplo.com" />

        <label for="password-register">Contraseña</label>
        <input type="password" id="password-register" v-model="registerData.password" required placeholder="********" />

        <label for="password-confirm-register">Confirmar contraseña</label>
        <input type="password" id="password-confirm-register" v-model="registerData.password_confirmation" required placeholder="********" />

        <button type="submit">Registrar</button>
        <div class="error-msg">{{ registerError }}</div>
      </form>

      <div class="toggle-link" @click="toggleForm">¿Ya tienes cuenta? Inicia sesión</div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
const router = useRouter()


const showLogin = ref(true)
const API_URL = 'http://localhost:8000/api/usuarios-jwt'

// Datos de formularios
const loginData = ref({
  name: '',
  email: '',
  password: ''
})

const registerData = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

// Mensajes de error
const loginError = ref('')
const registerError = ref('')

// Alternar entre login y registro
function toggleForm() {
  showLogin.value = !showLogin.value
  loginError.value = ''
  registerError.value = ''
}

// Registro
async function registerUser() {
  registerError.value = ''

  if (registerData.value.password !== registerData.value.password_confirmation) {
    registerError.value = 'Las contraseñas no coinciden.'
    return
  }

  try {
    const res = await fetch(`${API_URL}/register`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        name: registerData.value.name,
        email: registerData.value.email,
        password: registerData.value.password
      })
    })

    const data = await res.json()

    if (data.status === 'success') {
      alert('Registro exitoso, por favor inicia sesión')
      toggleForm()
    } else if (data.errors) {
      registerError.value = Object.values(data.errors).flat().join(' ')
    } else if (data.message) {
      registerError.value = data.message
    }
  } catch {
    registerError.value = 'Error al conectar con el servidor.'
  }
}

// Login
async function loginUser() {
  loginError.value = ''

  try {
    const res = await fetch(`${API_URL}/login`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        email: loginData.value.email,
        password: loginData.value.password
      })
    })

    const data = await res.json()

    if (data.status === 'success') {
      localStorage.setItem('token', data.token)
      router.push('/dashboard')
    } else if (data.message) {
      loginError.value = data.message
    }
  } catch {
    loginError.value = 'Error al conectar con el servidor.'
  }
}
</script>

<style scoped>
.page-container {
  display: flex;
  justify-content: center;
  align-items: center;
  background: #f9f5f0;
  height: 100vh;
  padding: 1rem;
}

.container {
  background: white;
  padding: 2rem;
  border-radius: 1rem;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  width: 360px;
}

h2 {
  color: #a4743f;
  text-align: center;
  margin-bottom: 1.5rem;
}

form {
  display: flex;
  flex-direction: column;
}

label {
  margin: 0.5rem 0 0.2rem;
  color: #6b5e44;
  font-weight: bold;
}

input {
  padding: 0.5rem;
  border-radius: 0.5rem;
  border: 1px solid #ccc;
  font-size: 1rem;
}

button {
  margin-top: 1.5rem;
  background: #a4743f;
  color: white;
  border: none;
  border-radius: 0.7rem;
  padding: 0.75rem;
  font-size: 1.1rem;
  cursor: pointer;
  transition: background 0.3s ease;
}

button:hover {
  background: #8c6031;
}

.toggle-link {
  text-align: center;
  margin-top: 1rem;
  color: #a4743f;
  cursor: pointer;
  text-decoration: underline;
  user-select: none;
}

.error-msg {
  color: red;
  margin-top: 0.5rem;
  text-align: center;
  font-size: 0.9rem;
}
</style>
