<template>
  <aside class="sidebar p-3 bg-white rounded shadow-sm">
    <img src="/images/logo.png" alt="Logo" class="logo-img mb-4" />
    <nav>
      <ul>
        <li>
          <Link href="/admin/dashboard" class="btn btn-outline-dark d-flex align-items-center mb-2">
            <i class="fas fa-home me-2"></i> Home
          </Link>
        </li>
        <li>
          <Link href="/admin/manage-edit-artworks" class="btn btn-outline-dark d-flex align-items-center mb-2">
            <i class="fas fa-pencil-alt me-2"></i> Manage Artworks
          </Link>
        </li>
        <li>
          <Link href="/admin/add-artwork" class="btn btn-outline-dark d-flex align-items-center mb-2">
            <i class="fas fa-plus-circle me-2"></i> Add Artwork
          </Link>
        </li>
        <li>
          <Link href="/admin/orders" class="btn btn-outline-dark d-flex align-items-center mb-2">
            <i class="fas fa-box-open me-2"></i> Orders
          </Link>
        </li>
        <li>
          <Link href="/admin/manage-contacts" class="btn btn-outline-dark d-flex align-items-center mb-2">
            <i class="fas fa-address-book me-2"></i> Manage Contacts
          </Link>
        </li>
        <li>
          <Link href="/admin/users" class="btn btn-outline-dark d-flex align-items-center mb-2">
            <i class="fas fa-users me-2"></i> Users
          </Link>
        </li>
      </ul>
    </nav>
  </aside>
</template>

<script setup>
import { Link } from '@inertiajs/inertia-vue3';
</script>

<style scoped>
.sidebar {
  width: 250px;
  height: 100vh;
  position: fixed;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 0 12px rgba(0,0,0,0.08);
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  align-items: center; /* Center children horizontally */
}

.logo-img {
  max-width: 140px;   /* Adjust size as needed */
  height: auto;
  display: block;
  margin: 0 auto 1.5rem auto;
}

nav ul {
  list-style: none;
  padding: 0;
  margin: 0;
  width: 100%; /* full width for nav */
  flex-grow: 1;
}

nav ul li {
  margin-bottom: 0.75rem;
}

nav ul li .btn {
  width: 100%;
  font-weight: 500;
  color: #222;
  padding-left: 1rem;
  border-radius: 8px;
  transition: background-color 0.2s ease, color 0.2s ease;
  text-decoration: none;
}

nav ul li .btn i {
  min-width: 20px; /* keeps icons aligned */
}

nav ul li .btn:hover {
  background-color: #222;
  color: #fff;
  text-decoration: none;
}
</style>
