<template>
  <div class="layout">
    <Sidebar />
    <main class="content">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import Sidebar from '@/components/Sidebar.vue'
</script>

<style>
.layout {
  display: flex;
}

.content {
  margin-left: 15vw;
  padding: 1rem;
  width: 100vw;
  height: 100vh;
  min-width: 0;
  overflow-y: auto;
  position: relative;
  z-index: 1;
  background-color: #f0f0f0;
}
</style>
