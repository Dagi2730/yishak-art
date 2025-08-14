<template>
  <AdminLayout>
    <div class="dashboard-wrapper p-4 bg-light text-dark" style="min-height: 100vh;">
      <!-- System Alerts (empty for now) -->
      <div v-if="alerts.length" class="alert alert-warning d-flex align-items-center mb-4" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <div>
          <strong>System Alerts:</strong>
          <ul class="mb-0">
            <li v-for="(alert, i) in alerts" :key="i">{{ alert }}</li>
          </ul>
        </div>
      </div>

      <h1 class="mb-4">Admin Dashboard</h1>

      <!-- Summary KPIs -->
      <div class="summary-row mb-4">
        <div
          v-for="stat in summaryStats"
          :key="stat.label"
          class="summary-card cursor-pointer"
          @click="navigateTo(stat.route)"
          title="Click to view details"
        >
          <div class="stat-value">{{ stat.value }}</div>
          <div class="stat-label">{{ stat.label }}</div>
        </div>
      </div>

      <div class="row">
        <!-- Left Column: Recent Activity + Order Status -->
        <div class="col-lg-4 mb-4">
          <!-- Recent Activity Section -->
          <section class="mb-4 p-3 bg-white rounded shadow-sm">
            <h5 class="mb-3 border-bottom pb-2">Recent Activity</h5>
            <ul class="list-group list-group-flush" style="max-height: 250px; overflow-y:auto;">
              <li
                v-for="(event, i) in recentActivity"
                :key="i"
                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center cursor-pointer"
                @click="handleActivityClick(event)"
              >
                <div>
                  <strong>{{ event.title }}</strong><br />
                  <small class="text-muted">{{ event.timeAgo }}</small>
                </div>
                <i class="fas fa-chevron-right text-secondary"></i>
              </li>
              <li v-if="!recentActivity.length" class="text-muted text-center py-3">No recent activity</li>
            </ul>
          </section>

          <!-- Order Status Section -->
          <section class="p-3 bg-white rounded shadow-sm">
            <h5 class="mb-3 border-bottom pb-2">Order Status</h5>
            <div class="d-flex flex-wrap gap-2">
              <button
                v-for="status in orderStatuses"
                :key="status.label"
                class="btn btn-sm"
                :class="status.btnClass"
                @click="filterOrders(status.label)"
                type="button"
              >
                {{ status.label }} ({{ status.count }})
              </button>
            </div>
          </section>
        </div>

        <!-- Right Column: Sales Trend Chart -->
        <div class="col-lg-8">
          <section class="mb-4 p-3 bg-white rounded shadow-sm">
            <h5 class="mb-3 border-bottom pb-2">Sales Trend (Last 30 days)</h5>
            <canvas ref="salesLineChart" height="180"></canvas>
          </section>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Chart from 'chart.js/auto';

const alerts = ref([]);

const summaryStats = ref([
  { label: 'Total Artworks', value: 120, route: '/artworks' },
  { label: 'Registered Users', value: 45, route: '/users' },
  { label: 'Sold Artworks', value: 32, route: '/orders?sold=true' },
  { label: 'Messages', value: 15, route: '/messages' },
  { label: 'Total Orders', value: 78, route: '/orders' },
  { label: 'Total Revenue', value: '$12,450', route: '/reports' },
]);

const recentActivity = ref([
  { title: 'New order placed by Alice', timeAgo: '2 hours ago', route: '/orders/101' },
  { title: 'Artwork "Sunset" added by Admin', timeAgo: '1 day ago', route: '/artworks/15' },
  { title: 'User Bob signed up', timeAgo: '3 days ago', route: '/users/23' },
  { title: 'Message received from John', timeAgo: '5 days ago', route: '/messages/54' },
]);

const orderStatuses = ref([
  { label: 'Pending', count: 15, btnClass: 'btn-warning' },
  { label: 'Shipped', count: 30, btnClass: 'btn-info' },
  { label: 'Delivered', count: 20, btnClass: 'btn-success' },
  { label: 'Cancelled', count: 13, btnClass: 'btn-danger' },
]);

function navigateTo(route) {
  alert(`Navigate to: ${route} (replace with actual router navigation)`);
}

function handleActivityClick(event) {
  alert(`Go to: ${event.route}`);
}

function filterOrders(status) {
  alert(`Filter orders by status: ${status}`);
}

const salesLineChart = ref(null);
let salesChart = null;

onMounted(() => {
  if (salesLineChart.value) {
    const salesCtx = salesLineChart.value.getContext('2d');
    salesChart = new Chart(salesCtx, {
      type: 'line',
      data: {
        labels: Array.from({ length: 30 }, (_, i) => `Day ${i + 1}`),
        datasets: [{
          label: 'Sales',
          data: Array.from({ length: 30 }, () => Math.floor(Math.random() * 10) + 1),
          borderColor: '#222',
          backgroundColor: 'rgba(0,0,0,0.1)',
          fill: true,
          tension: 0.3,
        }],
      },
      options: {
        responsive: true,
        plugins: {
          legend: { labels: { color: '#222' } },
          tooltip: { enabled: true }
        },
        scales: {
          x: { ticks: { color: '#222' } },
          y: { ticks: { color: '#222' }, beginAtZero: true },
        },
      },
    });
  }
});
</script>

<style scoped>
.summary-row {
  display: flex;
  gap: 1rem;
  flex-wrap: nowrap;
  overflow-x: auto;
}

.summary-card {
  flex: 1 1 0;
  min-width: 110px;
  background-color: #eaeaea;
  border-radius: 10px;
  padding: 1rem 0.75rem;
  text-align: center;
  box-shadow: 0 0 8px rgba(0,0,0,0.05);
  cursor: pointer;
  transition: box-shadow 0.3s ease, background-color 0.3s ease;
  color: #222;
}

.summary-card:hover {
  box-shadow: 0 0 12px rgba(0,0,0,0.15);
  background-color: #d6d6d6;
}

.stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: #222;
  line-height: 1;
}

.stat-label {
  font-size: 0.75rem;
  font-weight: 600;
  color: #555;
  text-transform: uppercase;
  margin-top: 0.25rem;
}

.cursor-pointer {
  cursor: pointer;
}
.hover-shadow:hover {
  box-shadow: 0 0 12px rgba(0, 0, 0, 0.3);
}

.order-status h5 {
  font-weight: 600;
  color: #222;
  margin-bottom: 1rem;
}

.order-status .btn {
  font-size: 0.85rem;
  padding: 0.25rem 0.75rem;
  user-select: none;
}
</style>
