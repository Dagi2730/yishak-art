<template>
  <AdminLayout>
    <main class="container py-5" style="padding-bottom: 80px;">
      <h2 class="mb-4 text-center">Customer Orders</h2>

      <table class="table table-striped">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Artwork</th>
            <th>Size(s)</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Status</th>
            <th @click="toggleDateOrder()" style="cursor: pointer;">
              Order Date
              <span>
                <i v-if="dateOrder === 'asc'" class="bi bi-arrow-up"></i>
                <i v-else class="bi bi-arrow-down"></i>
              </span>
            </th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="order in sortedOrders" :key="order.id">
            <td>{{ order.id }}</td>
            <td>
              {{ order.customerName }}<br />
              <small>{{ order.customerEmail }}</small>
            </td>
            <td>{{ order.artworkTitle }}</td>
            <td>{{ order.sizes.join(", ") }}</td>
            <td>{{ order.quantity }}</td>
            <td>${{ order.totalPrice.toFixed(2) }}</td>
            <td>
              <span :class="statusClass(order.status)">{{ order.status }}</span>
            </td>
            <td>{{ formatDate(order.orderDate) }}</td>
            <td>
              <button
                class="btn btn-sm btn-light me-1"
                @click="viewDetails(order)"
              >
                View
              </button>
              <select
                class="form-select form-select-sm"
                v-model="order.status"
                @change="statusChanged(order)"
                style="width: auto; display: inline-block;"
              >
                <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
              </select>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Modal for viewing details -->
      <div v-if="selectedOrder" class="modal-backdrop" @click.self="closeDetails">
        <div class="modal-dialog">
          <div class="modal-content p-3">
            <h5>Order Details (ID: {{ selectedOrder.id }})</h5>
            <p><strong>Customer:</strong> {{ selectedOrder.customerName }} ({{ selectedOrder.customerEmail }})</p>
            <p><strong>Artwork:</strong> {{ selectedOrder.artworkTitle }}</p>
            <p><strong>Sizes:</strong> {{ selectedOrder.sizes.join(", ") }}</p>
            <p><strong>Quantity:</strong> {{ selectedOrder.quantity }}</p>
            <p><strong>Total Price:</strong> ${{ selectedOrder.totalPrice.toFixed(2) }}</p>
            <p><strong>Status:</strong> {{ selectedOrder.status }}</p>
            <p><strong>Order Date:</strong> {{ formatDate(selectedOrder.orderDate) }}</p>
            <button class="btn btn-secondary mt-3" @click="closeDetails">Close</button>
          </div>
        </div>
      </div>
    </main>

  </AdminLayout>
</template>

<script setup>
import { ref, computed } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const orders = ref([
  {
    id: 101,
    customerName: "Alice Johnson",
    customerEmail: "alice@example.com",
    artworkTitle: "Sunset Portrait",
    sizes: ["M"],
    quantity: 1,
    totalPrice: 250,
    status: "Pending",
    orderDate: "2025-08-01T10:00:00Z",
  },
  {
    id: 102,
    customerName: "Bob Smith",
    customerEmail: "bob@example.com",
    artworkTitle: "Mountain Landscape",
    sizes: ["L", "M"],
    quantity: 2,
    totalPrice: 750,
    status: "Shipped",
    orderDate: "2025-07-28T14:30:00Z",
  },
]);

const statuses = ["Pending", "Shipped", "Delivered", "Cancelled"];
const selectedOrder = ref(null);

const dateOrder = ref("asc"); // asc or desc

function toggleDateOrder() {
  dateOrder.value = dateOrder.value === "asc" ? "desc" : "asc";
}

const sortedOrders = computed(() => {
  return [...orders.value].sort((a, b) => {
    if (dateOrder.value === "asc") {
      return new Date(a.orderDate) - new Date(b.orderDate);
    } else {
      return new Date(b.orderDate) - new Date(a.orderDate);
    }
  });
});

function statusClass(status) {
  switch (status.toLowerCase()) {
    case "pending":
      return "badge bg-warning text-dark";
    case "shipped":
      return "badge bg-info text-dark";
    case "delivered":
      return "badge bg-success";
    case "cancelled":
      return "badge bg-danger";
    default:
      return "badge bg-secondary";
  }
}

function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString();
}

function viewDetails(order) {
  selectedOrder.value = order;
}

function closeDetails() {
  selectedOrder.value = null;
}

function statusChanged(order) {
  // Placeholder for backend update API call
  alert(`Order #${order.id} status changed to ${order.status}`);
}
</script>

<style scoped>
.badge {
  padding: 0.5em 1em;
  border-radius: 0.25rem;
}

/* Modal styles */
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1050;
}

.modal-dialog {
  background: white;
  border-radius: 0.5rem;
  max-width: 500px;
  width: 100%;
}

.modal-content {
  padding: 1rem;
}

main {
  padding-bottom: 80px;
}

</style>
