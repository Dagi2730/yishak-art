<template>
  <AdminLayout>
    <div class="d-flex flex-column min-vh-100 bg-light text-dark">
      <main class="container py-5 flex-grow-1">
        <h2 class="mb-4 text-center">Manage Contacts</h2>

        <div class="card bg-white text-dark shadow-sm border-0">
          <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Message</th>
                  <th class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(contact, index) in contacts" :key="index">
                  <td>{{ contact.name }}</td>
                  <td>{{ contact.email }}</td>
                  <td class="text-truncate" style="max-width: 250px;">
                    {{ contact.message }}
                  </td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-success me-2">View</button>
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

const contacts = [
  { name: "John Doe", email: "john@example.com", message: "Hello, I need help with my order." },
  { name: "Jane Smith", email: "jane@example.com", message: "Can you update my shipping address?" }
];
</script>
