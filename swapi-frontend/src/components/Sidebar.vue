<template>
  <nav class="sidebar">
    <h2>SWAPI</h2>

    <RouterLink to="/people">People</RouterLink>
    <RouterLink to="/films">Films</RouterLink>
    <RouterLink to="/planets">Planets</RouterLink>
    <RouterLink to="/species">Species</RouterLink>
    <RouterLink to="/starships">Starships</RouterLink>
    <RouterLink to="/vehicles">Vehicles</RouterLink>
  </nav>
</template>

<script setup>
import { RouterLink } from 'vue-router'
</script>

<style scoped>
.sidebar {
  width: 15vw;
  background: #1e1e2f;
  color: white;
  height: 100dvh;
  padding: 1rem;
  display: flex;
  flex-direction: column;
  position: fixed;
}

.sidebar h2 {
  margin-bottom: 1rem;
}

a {
  color: white;
  text-decoration: none;
  margin-bottom: 0.5rem;
  padding: 0.5rem;

  &:hover {
    background: #33334d;
    border-radius: 30px;
  }
}

a.router-link-active {
  font-weight: bold;
  color: #4fc3f7;
}
</style>
