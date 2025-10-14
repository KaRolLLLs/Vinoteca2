<template>
  <div>
    <h1>Este es un componente de Vue de ejemplo</h1>
    <p>{{ message }}</p>
  </div>
</template>

<script>
export default {
  data() {
    return {
      message: '¡Hola desde Vue!'
    };
  }
};
</script>

<style scoped>
h1 {
  color: green;
}
</style>
