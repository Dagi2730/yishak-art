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
  background-color: var(--admin-bg, #f5f6fa);
  flex-direction: row;
  /* Theme tokens */
  --admin-bg: #f5f6fa;
  --admin-surface: #ffffff;
  --admin-border: #e7e9ee;
  --admin-text: #1f2a37;
  --admin-muted: #6b7280;
  --admin-primary: #0d6efd;
  --admin-shadow: 0 6px 18px rgba(16, 24, 40, 0.06);
}

/* Sidebar fixed width */
.main-content {
  flex-grow: 1;
  padding-left: 250px; /* Sidebar width */
  padding-bottom: 80px; /* To prevent content hiding behind footer */
  min-height: 100vh;
  box-sizing: border-box;
  overflow-y: auto;
  background-color: var(--admin-bg);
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

/* Shared admin styles */
:deep(.admin-heading) {
  color: var(--admin-text);
  font-weight: 700;
  letter-spacing: -0.01em;
}

:deep(.admin-card) {
  background-color: var(--admin-surface);
  border: 1px solid var(--admin-border);
  border-radius: 0.75rem;
  box-shadow: var(--admin-shadow);
}

:deep(.admin-muted) {
  color: var(--admin-muted) !important;
}

:deep(.admin-btn-outline) {
  color: var(--admin-primary);
  border-color: var(--admin-primary);
}
:deep(.admin-btn-outline:hover) {
  color: #fff;
  background-color: var(--admin-primary);
  border-color: var(--admin-primary);
}
</style>
