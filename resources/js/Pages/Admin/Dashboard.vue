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
        <div class="summary-card cursor-pointer" @click="navigateTo('/admin/manage-edit-artworks')" title="Total Artworks">
          <div class="stat-value">{{ totalArtworks }}</div>
          <div class="stat-label">Total Artworks</div>
        </div>
        <div class="summary-card cursor-pointer" @click="navigateTo('/admin/users')" title="Registered Users">
          <div class="stat-value">{{ totalUsers }}</div>
          <div class="stat-label">Registered Users</div>
        </div>
        <div class="summary-card cursor-pointer" @click="navigateTo('/admin/orders')" title="Total Orders">
          <div class="stat-value">{{ totalOrders }}</div>
          <div class="stat-label">Total Orders</div>
        </div>
        <div class="summary-card cursor-pointer" @click="navigateTo('/admin/orders')" title="Sold Artworks (Delivered)">
          <div class="stat-value">{{ soldArtworks }}</div>
          <div class="stat-label">Sold Artworks</div>
        </div>
        <div class="summary-card cursor-pointer" @click="navigateTo('/admin/orders')" title="Total Revenue (Delivered)">
          <div class="stat-value">{{ formattedRevenue }}</div>
          <div class="stat-label">Total Revenue</div>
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
              <button class="btn btn-sm btn-warning" type="button" @click="navigateTo('/admin/orders')">
                Pending ({{ orderStatusCounts.pending }})
              </button>
              <button class="btn btn-sm btn-danger" type="button" @click="navigateTo('/admin/orders')">
                Cancelled ({{ orderStatusCounts.cancelled }})
              </button>
              <button class="btn btn-sm btn-success" type="button" @click="navigateTo('/admin/orders')">
                Delivered ({{ orderStatusCounts.delivered }})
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
import { ref, onMounted, computed } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import Chart from 'chart.js/auto';

const alerts = ref([]);

const totalArtworks = ref(0)
const totalUsers = ref(0)
const totalOrders = ref(0)
const soldArtworks = ref(0)
const totalRevenue = ref(0)
const formattedRevenue = computed(() => 'Br' + Number(totalRevenue.value || 0).toLocaleString() + ' ETB')

const orderStatusCounts = ref({ pending: 0, cancelled: 0, delivered: 0 })

const recentActivity = ref([])

function timeAgo(dateStr) {
  const d = new Date(dateStr)
  const now = new Date()
  const diff = Math.floor((now.getTime() - d.getTime()) / 1000)
  if (diff < 60) return `${diff}s ago`
  const m = Math.floor(diff / 60)
  if (m < 60) return `${m}m ago`
  const h = Math.floor(m / 60)
  if (h < 24) return `${h}h ago`
  const days = Math.floor(h / 24)
  return `${days}d ago`
}

function buildRecentActivity(orders, artworks, users) {
  const events = []
  ;(orders || []).slice(0, 50).forEach(o => {
    events.push({
      title: `Order #${o.id} - ${o.status}`,
      timeAgo: timeAgo(o.created_at),
      created_at: o.created_at,
      route: '/admin/orders'
    })
  })
  ;(artworks || []).slice(0, 50).forEach(a => {
    events.push({
      title: `Artwork added: ${a.title}`,
      timeAgo: timeAgo(a.created_at),
      created_at: a.created_at,
      route: '/admin/manage-edit-artworks'
    })
  })
  ;(users || []).slice(0, 50).forEach(u => {
    events.push({
      title: `New user: ${u.name}`,
      timeAgo: timeAgo(u.created_at),
      created_at: u.created_at,
      route: '/admin/users'
    })
  })
  events.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
  recentActivity.value = events.slice(0, 10)
}

function buildSalesSeries(orders) {
  const today = new Date()
  const labels = []
  const totals = []
  const keyToIdx = {}
  for (let i = 29; i >= 0; i--) {
    const d = new Date(today)
    d.setDate(today.getDate() - i)
    const key = d.toISOString().slice(0, 10)
    labels.push(key)
    totals.push(0)
    keyToIdx[key] = labels.length - 1
  }
  ;(orders || []).forEach(o => {
    if (o.status === 'delivered') {
      const key = (o.created_at || '').slice(0, 10)
      const idx = keyToIdx[key]
      if (idx != null) {
        totals[idx] += Number(o.total_amount || 0)
      }
    }
  })
  return { labels, totals }
}

async function fetchKpis() {
  try {
    // Artworks
    const a = await fetch('http://127.0.0.1:8000/api/admin/artworks', { credentials: 'include' })
    const aData = await a.json()
    if (a.ok) {
      totalArtworks.value = (aData.artworks || []).length
    }

    // Users
    const u = await fetch('http://127.0.0.1:8000/api/users', { credentials: 'include' })
    const uData = await u.json()
    if (u.ok) {
      totalUsers.value = (uData.users || []).length
    }

    // Orders
    const o = await fetch('http://127.0.0.1:8000/api/orders', { credentials: 'include' })
    const oData = await o.json()
    if (o.ok) {
      const orders = oData.orders || []
      totalOrders.value = orders.length
      const counts = { pending: 0, cancelled: 0, delivered: 0 }
      let revenue = 0
      let sold = 0
      for (const ord of orders) {
        if (ord.status === 'pending') counts.pending++
        if (ord.status === 'cancelled') counts.cancelled++
        if (ord.status === 'delivered') {
          counts.delivered++
          revenue += Number(ord.total_amount || 0)
          // Approximate sold artworks as sum of item quantities
          if (Array.isArray(ord.items)) {
            sold += ord.items.reduce((t, it) => t + Number(it.quantity || 0), 0)
          }
        }
      }
      orderStatusCounts.value = counts
      totalRevenue.value = revenue
      soldArtworks.value = sold

      // Build recent activity from fetched entities
      buildRecentActivity(orders, (aData.artworks || []), (uData.users || []))

      // Build sales chart from real orders
      const { labels, totals } = buildSalesSeries(orders)
      if (salesLineChart.value) {
        const ctx = salesLineChart.value.getContext('2d')
        if (salesChart) {
          salesChart.destroy()
        }
        salesChart = new Chart(ctx, {
          type: 'line',
          data: {
            labels: labels.map(l => l.slice(5)),
            datasets: [{
              label: 'Revenue',
              data: totals,
              borderColor: '#222',
              backgroundColor: 'rgba(0,0,0,0.1)',
              fill: true,
              tension: 0.3,
            }]
          },
          options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#222' } } },
            scales: { x: { ticks: { color: '#222' } }, y: { ticks: { color: '#222' }, beginAtZero: true } }
          }
        })
      }
    }
  } catch (e) {
    console.error('Failed to fetch KPIs', e)
  }
}

function navigateTo(route) {
  window.location.href = route
}

function handleActivityClick(event) {
  window.location.href = event.route
}

function filterOrders(status) {
  alert(`Filter orders by status: ${status}`);
}

const salesLineChart = ref(null);
let salesChart = null;

onMounted(() => {
  fetchKpis()
});
</script>

<style scoped>
.dashboard-wrapper {
  background-color: #f8f9fa;
  min-height: 100vh;
  padding: 20px;
}

.summary-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.summary-card {
  background-color: white;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  text-align: center;
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.summary-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.stat-value {
  font-size: 28px;
  font-weight: 700;
  color: #2c3e50;
  line-height: 1.2;
}

.stat-label {
  font-size: 14px;
  color: #7f8c8d;
  text-transform: uppercase;
  margin-top: 8px;
  font-weight: 500;
}

.cursor-pointer {
  cursor: pointer;
}

.bg-white {
  background-color: white;
}

.rounded {
  border-radius: 8px;
}

.shadow-sm {
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.border-bottom {
  border-bottom: 1px solid #ecf0f1 !important;
}

.pb-2 {
  padding-bottom: 10px;
}

.mb-3 {
  margin-bottom: 15px;
}

.mb-4 {
  margin-bottom: 20px;
}

.p-3 {
  padding: 20px;
}

.list-group-item {
  border: none;
  border-bottom: 1px solid #ecf0f1;
  padding: 15px;
  background-color: transparent;
}

.list-group-item:last-child {
  border-bottom: none;
}

.text-muted {
  color: #7f8c8d !important;
}

.d-flex {
  display: flex;
}

.justify-content-between {
  justify-content: space-between;
}

.align-items-center {
  align-items: center;
}

.flex-wrap {
  flex-wrap: wrap;
}

.gap-2 {
  gap: 10px;
}

.btn {
  border-radius: 6px;
  padding: 8px 15px;
  font-weight: 500;
  border: none;
}

.btn-sm {
  padding: 6px 12px;
  font-size: 14px;
}

.btn-warning {
  background-color: #f39c12;
  color: white;
}

.btn-danger {
  background-color: #e74c3c;
  color: white;
}

.btn-success {
  background-color: #27ae60;
  color: white;
}

.btn:hover {
  opacity: 0.9;
}

h1 {
  font-size: 24px;
  font-weight: 600;
  color: #2c3e50;
}

h5 {
  font-size: 18px;
  font-weight: 600;
  color: #2c3e50;
}

.alert {
  border-radius: 8px;
  border: none;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.alert-warning {
  background-color: #ffeaa7;
  color: #2d3436;
}

.row {
  display: flex;
  flex-wrap: wrap;
  margin: 0 -10px;
}

.col-lg-4, .col-lg-8 {
  padding: 0 10px;
}

.col-lg-4 {
  flex: 0 0 33.333333%;
  max-width: 33.333333%;
}

.col-lg-8 {
  flex: 0 0 66.666667%;
  max-width: 66.666667%;
}

@media (max-width: 992px) {
  .col-lg-4, .col-lg-8 {
    flex: 0 0 100%;
    max-width: 100%;
  }

  .summary-row {
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  }
}

@media (max-width: 576px) {
  .dashboard-wrapper {
    padding: 15px;
  }

  .summary-row {
    grid-template-columns: 1fr 1fr;
  }

  .p-3 {
    padding: 15px;
  }
}
</style>
