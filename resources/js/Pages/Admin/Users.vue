<template>
  <AdminLayout>
    <div class="d-flex flex-column min-vh-100 bg-light text-dark">
      <main class="container py-5 flex-grow-1">
        <h2 class="mb-4 text-center">Manage Users</h2>

        <div class="card bg-white text-dark shadow-sm border-0">
          <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(user, index) in users" :key="index">
                  <td>{{ user.name }}</td>
                  <td>{{ user.email }}</td>
                  <td>{{ user.role }}</td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-primary me-2">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";

const users = [
  { name: "Admin User", email: "admin@example.com", role: "Admin" },
  { name: "Editor User", email: "editor@example.com", role: "Editor" }
];
</script>
