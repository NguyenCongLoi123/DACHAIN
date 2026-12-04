<template>
  <div class="master-layout">
    <ClientHeader />
    <main class="content-wrapper">
      <slot></slot>
    </main>
    <ClientFooter />
  </div>
</template>

<script setup lang="vi">
import ClientHeader from '../../components/Client/Header.vue'
import ClientFooter from '../../components/Client/Footer.vue'
</script>

<style scoped>
.master-layout {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background-color: var(--secondary-color);
}

.content-wrapper {
  flex-grow: 1;
}
</style>

