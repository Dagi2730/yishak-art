<template>
  <div class="admin-layout">
    <Sidebar />

    <main class="main-content">
      <slot />
    </main>

    <Footer />
  </div>
</template>

<script setup>
import Sidebar from '@/Components/Admin/Sidebar.vue';
import Footer from '@/Components/Admin/Footer.vue';
</script>

<style scoped>
.admin-layout {
  display: flex;
  min-height: 100vh;
  background-color: #f5f6fa;
  flex-direction: row;
}

/* Sidebar fixed width */
.main-content {
  flex-grow: 1;
  padding-left: 250px; /* Sidebar width */
  padding-bottom: 80px; /* To prevent content hiding behind footer */
  min-height: 100vh;
  box-sizing: border-box;
  overflow-y: auto;
}

/* Move footer outside main content and fix it */
.footer {
  position: fixed;
  bottom: 0;
  left: 250px; /* Align right to sidebar */
  right: 0;
  height: 60px; /* Adjust if needed */
  background-color: #f8f9fa;
  border-top: 1px solid #ddd;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  color: #6c757d;
  font-size: 0.9rem;
}
</style>
