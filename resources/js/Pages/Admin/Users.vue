<template>
  <AdminLayout>
    <div class="d-flex flex-column min-vh-100 bg-light text-dark">
      <main class="container py-5 flex-grow-1">
        <h2 class="mb-4 text-center admin-heading">Manage Users</h2>

        <div class="admin-card bg-white text-dark shadow-sm rounded border-0 p-4">
          <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
              <thead class="table-dark">
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Status</th>
                  <th class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(user, index) in users" :key="user.id">
                  <td class="fw-semibold">{{ user.name }}</td>
                  <td>{{ user.email }}</td>
                  <td>
                    <span
                      :class="[
                        'badge px-3 py-2 rounded-pill',
                        user.email_verified_at ? 'bg-success' : 'bg-warning text-dark'
                      ]"
                    >
                      {{ user.email_verified_at ? 'Verified' : 'Unverified' }}
                    </span>
                  </td>
                  <td class="text-center">
                    <button
                      class="btn btn-sm btn-outline-danger"
                      @click="onDelete(user, index)"
                    >
                      <i class="bi bi-trash"></i> Delete
                    </button>
                  </td>
                </tr>
                <tr v-if="users.length === 0">
                  <td colspan="4" class="text-center text-muted py-4">
                    No users found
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
import AdminLayout from "@/layouts/AdminLayout.vue";
import { ref, onMounted } from "vue";

const users = ref([]);

async function fetchUsers() {
  try {
    const response = await fetch("http://127.0.0.1:8000/api/users", {
      credentials: "include",
      headers: { Accept: "application/json" },
    });
    const data = await response.json();
    if (response.ok) {
      users.value = data.users || [];
    } else {
      console.error("Failed to fetch users:", data.message);
    }
  } catch (e) {
    console.error("Error fetching users:", e);
  }
}

onMounted(fetchUsers);

async function onDelete(user, index) {
  if (
    !confirm(
      `Delete user "${user.name}" (${user.email})? This cannot be undone.`
    )
  )
    return;
  try {
    const resp = await fetch(`http://127.0.0.1:8000/api/users/${user.id}`, {
      method: "DELETE",
      credentials: "include",
      headers: { Accept: "application/json" },
    });
    const data = await resp.json().catch(() => ({}));
    if (resp.ok) {
      users.value.splice(index, 1);
      alert("User deleted");
    } else {
      alert(data.message || "Failed to delete user");
    }
  } catch (e) {
    console.error(e);
    alert("Failed to delete user");
  }
}
</script>

<style scoped>
.admin-heading {
  font-size: 1.8rem;
  font-weight: 700;
  color: #2c3e50;
  letter-spacing: 0.5px;
}

.admin-card {
  border-radius: 12px;
}

.table thead th {
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 1rem;
}

.table tbody td {
  padding: 0.9rem 1rem;
}

.table tbody tr:hover {
  background-color: #f1f8ff;
  transition: background-color 0.2s ease-in-out;
}

.btn {
  border-radius: 20px;
  font-weight: 500;
}

.btn-outline-danger {
  color: #dc3545;
  border-color: #dc3545;
}

.badge {
  font-size: 0.85rem;
}
</style>
