<template>
  <AdminLayout title="Orders & Requests Management">
    <div class="admin-container">
      <!-- Header Section -->
      <div class="admin-header">
        <div class="header-content">
          <h1 class="header-title">
            <i class="fas fa-shopping-bag me-2"></i>Orders & Requests Management
          </h1>
          <p class="header-subtitle">Manage orders, price requests, and payment verifications</p>
        </div>
        <button @click="refreshAll" class="refresh-btn">
          <i class="fas fa-sync-alt"></i> Refresh Data
        </button>
      </div>

      <!-- Stats Overview -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon pending">
            <i class="fas fa-clock"></i>
          </div>
          <div class="stat-info">
            <h3>{{ orders.filter(o => o.status === 'pending').length }}</h3>
            <p>Pending Orders</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon requests">
            <i class="fas fa-question-circle"></i>
          </div>
          <div class="stat-info">
            <h3>{{ priceRequests.length }}</h3>
            <p>Price Requests</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon payments">
            <i class="fas fa-money-check-alt"></i>
          </div>
          <div class="stat-info">
            <h3>{{ paymentProofs.filter(p => p.status === 'pending').length }}</h3>
            <p>Payments to Verify</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon delivered">
            <i class="fas fa-check-circle"></i>
          </div>
          <div class="stat-info">
            <h3>{{ orders.filter(o => o.status === 'delivered').length }}</h3>
            <p>Delivered Orders</p>
          </div>
        </div>
      </div>

      <!-- Tabs Navigation -->
      <div class="tabs-container">
        <div class="tabs-header">
          <h2>Management Sections</h2>
          <div class="tabs-actions">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input v-model="searchQuery" type="text" placeholder="Search...">
            </div>
            <select v-model="statusFilter" class="filter-select">
              <option value="">All Statuses</option>
              <option value="pending">Pending</option>
              <option value="accepted">Accepted</option>
              <option value="completed">Completed</option>
              <option value="delivered">Delivered</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>
        </div>

        <div class="tabs-navigation">
          <button
            v-for="(tab, index) in tabs"
            :key="index"
            @click="activeTab = tab.id"
            :class="['tab-button', { active: activeTab === tab.id }]"
          >
            <i :class="tab.icon"></i>
            {{ tab.name }}
            <span v-if="tab.count !== undefined" class="tab-badge">{{ tab.count }}</span>
          </button>
        </div>

        <!-- Orders Tab -->
        <div v-if="activeTab === 'orders'" class="tab-content">
          <div class="content-header">
            <h3><i class="fas fa-shopping-bag me-2"></i>All Orders</h3>
            <select v-model="sortBy" class="sort-select">
              <option value="newest">Newest First</option>
              <option value="oldest">Oldest First</option>
              <option value="amount-high">Amount: High to Low</option>
              <option value="amount-low">Amount: Low to High</option>
            </select>
          </div>

          <div v-if="isLoading" class="loading-state">
            <div class="spinner"></div>
            <p>Loading orders...</p>
          </div>

          <div v-else-if="filteredOrders.length === 0" class="empty-state">
            <i class="fas fa-shopping-bag"></i>
            <h4>No orders found</h4>
            <p>Orders will appear here once placed by users.</p>
          </div>

          <div v-else class="cards-grid">
            <div v-for="order in filteredOrders" :key="order.id" class="order-card">
              <div class="card-header">
                <div class="order-id">#{{ order.id }}</div>
                <div :class="['status-badge', order.status]">
                  {{ order.status ? order.status.charAt(0).toUpperCase() + order.status.slice(1) : 'Unknown' }}
                </div>
              </div>

              <div class="customer-info">
                <h4>{{ order.user_name }}</h4>
                <p>{{ order.user_email }}</p>
                <p v-if="order.contact_info?.phone || order.phone">
                  <i class="fas fa-phone"></i> {{ order.contact_info?.phone || order.phone }}
                </p>
              </div>

              <div class="order-items">
                <div v-for="(item, idx) in order.items" :key="idx" class="order-item">
                  <div class="item-name">{{ item.title }}</div>
                  <div class="item-details">
                    <span class="item-size">{{ item.selectedSize || 'N/A' }}</span>
                    <span class="item-quantity">x{{ item.quantity }}</span>
                  </div>
                </div>
              </div>

              <div class="order-footer">
                <div class="order-total">
                  {{ order.formatted_total || formatCurrency(order.total_amount) }}
                </div>
                <div class="order-date">
                  {{ formatDate(order.created_at) }}
                </div>
              </div>

              <div class="card-actions">
                <button @click="openOrderDetails(order)" class="action-btn view">
                  <i class="fas fa-eye"></i> Details
                </button>
                <button
                  v-if="order.status !== 'delivered' && order.status !== 'cancelled'"
                  @click="updateOrderStatus(order, 'delivered')"
                  class="action-btn delivered"
                >
                  <i class="fas fa-truck"></i> Mark as Delivered
                </button>
                <button
                  v-if="order.status !== 'cancelled' && order.status !== 'delivered'"
                  @click="updateOrderStatus(order, 'cancelled')"
                  class="action-btn cancel"
                >
                  <i class="fas fa-times"></i> Cancel Order
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Price Requests Tab -->
        <div v-if="activeTab === 'price-requests'" class="tab-content">
          <div class="content-header">
            <h3><i class="fas fa-question-circle me-2"></i>Price Requests</h3>
          </div>

          <div v-if="isLoadingPriceRequests" class="loading-state">
            <div class="spinner"></div>
            <p>Loading price requests...</p>
          </div>

          <div v-else-if="priceRequests.length === 0" class="empty-state">
            <i class="fas fa-question-circle"></i>
            <h4>No price requests found</h4>
            <p>Price requests will appear here once submitted by users.</p>
          </div>

          <div v-else class="cards-grid">
            <div v-for="request in priceRequests" :key="request.id" class="request-card">
              <div class="card-header">
                <div class="request-id">#PR{{ request.id }}</div>
                <div :class="['status-badge', request.status]">
                  {{ request.status ? request.status.charAt(0).toUpperCase() + request.status.slice(1) : 'Unknown' }}
                </div>
              </div>

              <div class="customer-info">
                <h4>{{ request.user_name }}</h4>
                <p>{{ request.user_email }}</p>

                <div v-if="request.contact_info" class="contact-methods">
                  <div v-if="request.contact_info.phone">
                    <i class="fas fa-phone"></i> {{ request.contact_info.phone }}
                  </div>
                  <div v-if="request.contact_info.instagram">
                    <i class="fab fa-instagram"></i> {{ request.contact_info.instagram }}
                  </div>
                  <div v-if="request.contact_info.whatsapp">
                    <i class="fab fa-whatsapp"></i> {{ request.contact_info.whatsapp }}
                  </div>
                  <div v-if="request.contact_info.telegram">
                    <i class="fab fa-telegram"></i> {{ request.contact_info.telegram }}
                  </div>
                </div>
              </div>

              <div class="request-items">
                <div v-for="(item, idx) in request.items" :key="idx" class="request-item">
                  <div class="item-name">{{ item.title }}</div>
                  <div class="item-details">
                    <span class="item-size">{{ item.selectedSize || 'N/A' }}</span>
                    <span class="item-quantity">x{{ item.quantity }}</span>
                  </div>
                </div>
              </div>

              <div class="request-footer">
                <div class="request-date">
                  {{ formatDate(request.created_at) }}
                </div>
              </div>

              <div class="card-actions">
                <button @click="openPriceRequestModal(request)" class="action-btn view">
                  <i class="fas fa-eye"></i> Details
                </button>
                <button @click="convertToOrder(request)" class="action-btn convert">
                  <i class="fas fa-cart-plus"></i> Convert to Order
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Payment Verification Tab -->
        <div v-if="activeTab === 'payment-verification'" class="tab-content">
          <div class="content-header">
            <h3><i class="fas fa-money-check-alt me-2"></i>Payment Verification</h3>
          </div>

          <div v-if="isLoadingPaymentProofs" class="loading-state">
            <div class="spinner"></div>
            <p>Loading payment proofs...</p>
          </div>

          <div v-else-if="paymentProofs.length === 0" class="empty-state">
            <i class="fas fa-receipt"></i>
            <h4>No payment proofs found</h4>
            <p>Payment proofs will appear here once submitted by users.</p>
          </div>

          <div v-else class="cards-grid">
            <div v-for="proof in paymentProofs" :key="proof.id" class="payment-card">
              <div class="card-header">
                <div class="payment-id">Order #{{ proof.order_id }}</div>
                <div :class="['status-badge', proof.status]">
                  {{ proof.status ? proof.status.charAt(0).toUpperCase() + proof.status.slice(1) : 'Pending' }}
                </div>
              </div>

              <div class="payment-info">
                <div class="payment-amount">
                  <i class="fas fa-money-bill-wave"></i>
                  {{ formatCurrency(proof.amount) }}
                </div>

                <div class="transaction-id" v-if="proof.transaction_id">
                  <i class="fas fa-receipt"></i>
                  {{ proof.transaction_id }}
                </div>

                <div class="payment-date">
                  <i class="fas fa-calendar"></i>
                  {{ formatDate(proof.created_at) }}
                </div>
              </div>

              <div class="customer-info">
                <h4>{{ proof.user_name }}</h4>
                <p>{{ proof.user_email }}</p>
              </div>

              <div class="card-actions">
                <button @click="viewScreenshot(proof)" class="action-btn view">
                  <i class="fas fa-image"></i> View Screenshot
                </button>
                <button
                  v-if="proof.status !== 'verified'"
                  @click="verifyPayment(proof, 'verified')"
                  class="action-btn verify"
                >
                  <i class="fas fa-check-circle"></i> Verify
                </button>
                <button
                  v-if="proof.status !== 'rejected'"
                  @click="verifyPayment(proof, 'rejected')"
                  class="action-btn reject"
                >
                  <i class="fas fa-times-circle"></i> Reject
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Order Details Modal -->
      <div v-if="selectedOrder" class="modal-overlay" @click.self="selectedOrder = null">
        <div class="modal-container">
          <div class="modal-header">
            <h2>Order Details - #{{ selectedOrder.id }}</h2>
            <button class="modal-close" @click="selectedOrder = null">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <div class="modal-body">
            <div class="details-grid">
              <div class="detail-section">
                <h3><i class="fas fa-user"></i> Customer Information</h3>
                <div class="detail-item">
                  <label>Name:</label>
                  <span>{{ selectedOrder.user_name }}</span>
                </div>
                <div class="detail-item">
                  <label>Email:</label>
                  <span>{{ selectedOrder.user_email }}</span>
                </div>
                <div v-if="selectedOrder.contact_info?.phone" class="detail-item">
                  <label>Phone:</label>
                  <span>{{ selectedOrder.contact_info.phone }}</span>
                </div>
              </div>

              <div class="detail-section">
                <h3><i class="fas fa-info-circle"></i> Order Information</h3>
                <div class="detail-item">
                  <label>Status:</label>
                  <span :class="['status-label', selectedOrder.status]">{{ selectedOrder.status }}</span>
                </div>
                <div class="detail-item">
                  <label>Date:</label>
                  <span>{{ formatDate(selectedOrder.created_at) }}</span>
                </div>
                <div class="detail-item">
                  <label>Total Amount:</label>
                  <span class="total-amount">{{ selectedOrder.formatted_total || formatCurrency(selectedOrder.total_amount) }}</span>
                </div>
              </div>
            </div>

            <div v-if="selectedOrder.shipping_address" class="detail-section">
              <h3><i class="fas fa-truck"></i> Shipping Address</h3>
              <div class="address-box">
                {{ selectedOrder.shipping_address.street }},<br>
                {{ selectedOrder.shipping_address.city }}, {{ selectedOrder.shipping_address.state }}
              </div>
            </div>

            <div class="detail-section">
              <h3><i class="fas fa-box-open"></i> Order Items</h3>
              <div class="items-table">
                <div class="table-header">
                  <div>Item</div>
                  <div>Size</div>
                  <div>Quantity</div>
                  <div>Price</div>
                  <div>Subtotal</div>
                </div>
                <div v-for="item in selectedOrder.items" :key="item.id" class="table-row">
                  <div class="item-name">
                    {{ item.title }}
                    <span v-if="item.category" class="item-category">[{{ item.category }}]</span>
                  </div>
                  <div>{{ item.selectedSize || 'N/A' }}</div>
                  <div>{{ item.quantity }}</div>
                  <div>{{ formatCurrency(item.basePrice || item.minPrice || 0) }}</div>
                  <div>{{ formatCurrency((item.basePrice || item.minPrice || 0) * item.quantity) }}</div>
                </div>
              </div>
            </div>

            <div v-if="selectedOrder.notes" class="detail-section">
              <h3><i class="fas fa-sticky-note"></i> Customer Notes</h3>
              <div class="notes-box">
                {{ selectedOrder.notes }}
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="selectedOrder = null">Close</button>
            <button
              v-if="selectedOrder.status !== 'delivered' && selectedOrder.status !== 'cancelled'"
              class="btn btn-success"
              @click="updateOrderStatus(selectedOrder, 'delivered')"
            >
              Mark as Delivered
            </button>
            <button
              v-if="selectedOrder.status !== 'cancelled' && selectedOrder.status !== 'delivered'"
              class="btn btn-danger"
              @click="updateOrderStatus(selectedOrder, 'cancelled')"
            >
              Cancel Order
            </button>
          </div>
        </div>
      </div>

      <!-- Price Request Modal -->
      <div v-if="selectedPriceRequest" class="modal-overlay" @click.self="selectedPriceRequest = null">
        <div class="modal-container">
          <div class="modal-header">
            <h2>Price Request - #PR{{ selectedPriceRequest.id }}</h2>
            <button class="modal-close" @click="selectedPriceRequest = null">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <div class="modal-body">
            <div class="details-grid">
              <div class="detail-section">
                <h3><i class="fas fa-user"></i> Customer Information</h3>
                <div class="detail-item">
                  <label>Name:</label>
                  <span>{{ selectedPriceRequest.user_name }}</span>
                </div>
                <div class="detail-item">
                  <label>Email:</label>
                  <span>{{ selectedPriceRequest.user_email }}</span>
                </div>

                <div v-if="selectedPriceRequest.contact_info" class="contact-details">
                  <div v-if="selectedPriceRequest.contact_info.phone" class="detail-item">
                    <label><i class="fas fa-phone"></i> Phone:</label>
                    <span>{{ selectedPriceRequest.contact_info.phone }}</span>
                  </div>
                  <div v-if="selectedPriceRequest.contact_info.instagram" class="detail-item">
                    <label><i class="fab fa-instagram"></i> Instagram:</label>
                    <span>{{ selectedPriceRequest.contact_info.instagram }}</span>
                  </div>
                  <div v-if="selectedPriceRequest.contact_info.whatsapp" class="detail-item">
                    <label><i class="fab fa-whatsapp"></i> WhatsApp:</label>
                    <span>{{ selectedPriceRequest.contact_info.whatsapp }}</span>
                  </div>
                  <div v-if="selectedPriceRequest.contact_info.telegram" class="detail-item">
                    <label><i class="fab fa-telegram"></i> Telegram:</label>
                    <span>{{ selectedPriceRequest.contact_info.telegram }}</span>
                  </div>
                </div>
              </div>

              <div class="detail-section">
                <h3><i class="fas fa-info-circle"></i> Request Information</h3>
                <div class="detail-item">
                  <label>Status:</label>
                  <span :class="['status-label', selectedPriceRequest.status]">{{ selectedPriceRequest.status }}</span>
                </div>
                <div class="detail-item">
                  <label>Date:</label>
                  <span>{{ formatDate(selectedPriceRequest.created_at) }}</span>
                </div>
              </div>
            </div>

            <div class="detail-section">
              <h3><i class="fas fa-list"></i> Requested Items</h3>
              <div class="items-table">
                <div class="table-header">
                  <div>Item</div>
                  <div>Size</div>
                  <div>Quantity</div>
                </div>
                <div v-for="item in selectedPriceRequest.items" :key="item.id" class="table-row">
                  <div class="item-name">
                    {{ item.title }}
                    <span v-if="item.category" class="item-category">[{{ item.category }}]</span>
                  </div>
                  <div>{{ item.selectedSize || 'N/A' }}</div>
                  <div>{{ item.quantity }}</div>
                </div>
              </div>
            </div>

            <div v-if="selectedPriceRequest.notes" class="detail-section">
              <h3><i class="fas fa-sticky-note"></i> Customer Notes</h3>
              <div class="notes-box">
                {{ selectedPriceRequest.notes }}
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="selectedPriceRequest = null">Close</button>
            <button class="btn btn-primary" @click="convertToOrder(selectedPriceRequest)">
              Convert to Order
            </button>
          </div>
        </div>
      </div>

      <!-- Screenshot Modal -->
      <div v-if="selectedScreenshot" class="modal-overlay dark" @click.self="selectedScreenshot = null">
        <div class="modal-container image-modal">
          <div class="modal-header">
            <h2>Payment Screenshot - Order #{{ selectedScreenshot.order_id }}</h2>
            <button class="modal-close" @click="selectedScreenshot = null">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <div class="modal-body">
            <div class="screenshot-container">
              <img :src="selectedScreenshot.screenshot_url" alt="Payment screenshot">
            </div>

            <div class="payment-details">
              <div class="detail-item">
                <label>Transaction ID:</label>
                <span>{{ selectedScreenshot.transaction_id || 'Not provided' }}</span>
              </div>
              <div class="detail-item">
                <label>Amount:</label>
                <span class="amount">{{ formatCurrency(selectedScreenshot.amount) }}</span>
              </div>
              <div class="detail-item">
                <label>Status:</label>
                <span :class="['status-label', selectedScreenshot.status]">{{ selectedScreenshot.status }}</span>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="selectedScreenshot = null">Close</button>
            <button
              v-if="selectedScreenshot.status !== 'verified'"
              class="btn btn-success"
              @click="verifyPayment(selectedScreenshot, 'verified')"
            >
              Verify Payment
            </button>
            <button
              v-if="selectedScreenshot.status !== 'rejected'"
              class="btn btn-danger"
              @click="verifyPayment(selectedScreenshot, 'rejected')"
            >
              Reject Payment
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'

// Data and state management
const orders = ref([])
const priceRequests = ref([])
const paymentProofs = ref([])
const isLoading = ref(false)
const isLoadingPriceRequests = ref(false)
const isLoadingPaymentProofs = ref(false)

const searchQuery = ref('')
const statusFilter = ref('')
const sortBy = ref('newest')
const selectedOrder = ref(null)
const selectedPriceRequest = ref(null)
const selectedScreenshot = ref(null)
const activeTab = ref('orders')

// Tabs configuration - removed church requests tab
const tabs = computed(() => [
  { id: 'orders', name: 'Orders', icon: 'fas fa-shopping-bag', count: orders.value.length },
  { id: 'price-requests', name: 'Price Requests', icon: 'fas fa-question-circle', count: priceRequests.value.length },
  { id: 'payment-verification', name: 'Payment Verification', icon: 'fas fa-money-check-alt', count: paymentProofs.value.filter(p => p.status === 'pending').length }
])

// Computed properties and methods
const filteredOrders = computed(() => {
  let result = orders.value
  const query = searchQuery.value.toLowerCase()

  if (query) {
    result = result.filter(order =>
      order.user_name?.toLowerCase().includes(query) ||
      order.user_email?.toLowerCase().includes(query) ||
      order.id?.toString().includes(query)
    )
  }

  if (statusFilter.value) {
    result = result.filter(order => order.status === statusFilter.value)
  }

  switch (sortBy.value) {
    case 'oldest':
      result = [...result].sort((a, b) => new Date(a.created_at) - new Date(b.created_at))
      break
    case 'amount-high':
      result = [...result].sort((a, b) => b.total_amount - a.total_amount)
      break
    case 'amount-low':
      result = [...result].sort((a, b) => a.total_amount - b.total_amount)
      break
    default:
      result = [...result].sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
  }

  return result
})

// Fetch methods
const fetchOrders = async () => {
  isLoading.value = true
  try {
    const res = await fetch('/api/orders', { credentials: 'include', headers: { 'Accept': 'application/json' } })
    const isJson = res.headers.get('content-type')?.includes('application/json')
    const data = isJson ? await res.json() : { orders: [] }
    orders.value = data.orders || data.data || []
  } catch (err) {
    console.error('Error fetching orders:', err)
    orders.value = []
  } finally {
    isLoading.value = false
  }
}

const fetchPriceRequests = async () => {
  isLoadingPriceRequests.value = true
  try {
    const res = await fetch('/api/orders?status=price-request', { credentials: 'include', headers: { 'Accept': 'application/json' } })
    const isJson = res.headers.get('content-type')?.includes('application/json')
    const data = isJson ? await res.json() : { orders: [] }
    priceRequests.value = data.orders || data.data || []
  } catch (err) {
    console.error('Error fetching price requests:', err)
    priceRequests.value = []
  } finally {
    isLoadingPriceRequests.value = false
  }
}

const fetchPaymentProofs = async () => {
  isLoadingPaymentProofs.value = true
  try {
    const res = await fetch('/api/payment-proofs', {
      credentials: 'include',
      headers: { 'Accept': 'application/json' },
      redirect: 'follow'
    })

    if (res.status === 401) {
      console.warn('Admin not authenticated; cannot load payment proofs')
      paymentProofs.value = []
      return
    }

    let data
    try {
      data = await res.json()
    } catch (_) {
      data = { payment_proofs: [] }
    }

    const proofs = data.payment_proofs || data.data || []
    paymentProofs.value = Array.isArray(proofs) ? proofs : []
  } catch (err) {
    console.error('Error fetching payment proofs:', err)
    paymentProofs.value = []
  } finally {
    isLoadingPaymentProofs.value = false
  }
}

// Action methods
const updateOrderStatus = async (order, status) => {
  try {
    const res = await fetch(`/api/orders/${order.id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      credentials: 'include',
      body: JSON.stringify({ status })
    })

    if (res.ok) {
      const updatedOrder = await res.json()
      const index = orders.value.findIndex(o => o.id === order.id)
      if (index !== -1) orders.value[index] = updatedOrder.order

      if (selectedOrder.value && selectedOrder.value.id === order.id) {
        selectedOrder.value.status = status
      }

      alert('Order status updated successfully!')
    } else {
      alert('Failed to update order status')
    }
  } catch (err) {
    console.error('Error updating order status:', err)
    alert('Error updating order status')
  }
}

const verifyPayment = async (proof, status) => {
  try {
    const res = await fetch(`/api/payment-proofs/${proof.id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      credentials: 'include',
      body: JSON.stringify({ status })
    })

    if (res.ok) {
      const updatedProof = await res.json()
      const index = paymentProofs.value.findIndex(p => p.id === proof.id)
      if (index !== -1) paymentProofs.value[index] = updatedProof.payment_proof

      if (selectedScreenshot.value && selectedScreenshot.value.id === proof.id) {
        selectedScreenshot.value = null
      }

      alert('Payment status updated successfully!')
    } else {
      alert('Failed to update payment status')
    }
  } catch (err) {
    console.error('Error updating payment status:', err)
    alert('Error updating payment status')
  }
}

const convertToOrder = async (priceRequest) => {
  try {
    const res = await fetch(`/api/price-requests/${priceRequest.id}/convert`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      credentials: 'include'
    })

    if (res.ok) {
      alert('Price request converted to order successfully!')
      priceRequests.value = priceRequests.value.filter(req => req.id !== priceRequest.id)

      if (selectedPriceRequest.value && selectedPriceRequest.value.id === priceRequest.id) {
        selectedPriceRequest.value = null
      }

      fetchOrders()
    } else {
      alert('Failed to convert price request to order')
    }
  } catch (err) {
    console.error('Error converting price request:', err)
    alert('Error converting price request to order')
  }
}

// UI methods
const openOrderDetails = (order) => {
  selectedOrder.value = order
}

const openPriceRequestModal = (request) => {
  selectedPriceRequest.value = request
}

const viewScreenshot = (proof) => {
  selectedScreenshot.value = proof
}

const refreshAll = () => {
  fetchOrders()
  fetchPriceRequests()
  fetchPaymentProofs()
}

// Helper methods
const formatCurrency = amount => `Br${amount?.toLocaleString() || '0'} ETB`
const formatDate = dateString => new Date(dateString).toLocaleDateString('en-US', { year:'numeric', month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' })

// Auto refresh every 30 seconds
onMounted(() => {
  refreshAll()
  setInterval(refreshAll, 30000)
})
</script>

<style scoped>
/* Added delivered status style */
.status-badge.delivered {
  background: rgba(5, 150, 105, 0.1);
  color: #059669;
}

/* Added delivered stat icon style */
.stat-icon.delivered {
  background: linear-gradient(135deg, #10b981, #059669);
}

/* Added delivered action button style */
.action-btn.delivered {
  background: rgba(5, 150, 105, 0.1);
  color: #059669;
}

.action-btn.delivered:hover {
  background: #059669;
  color: white;
}
/* Modern Admin Container */
.admin-container {
  padding: 2rem;
  background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
  min-height: 100vh;
}

/* Header Styles */
.admin-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 2rem;
  background: white;
  border-radius: 16px;
  padding: 1.5rem 2rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.header-content {
  flex: 1;
}

.header-title {
  font-size: 1.8rem;
  font-weight: 700;
  color: #2d3748;
  margin: 0 0 0.5rem 0;
  display: flex;
  align-items: center;
}

.header-subtitle {
  color: #718096;
  margin: 0;
  font-size: 1rem;
}

.refresh-btn {
  background: linear-gradient(135deg, #4f46e5, #7c3aed);
  color: white;
  border: none;
  border-radius: 12px;
  padding: 0.75rem 1.5rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.refresh-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(79, 70, 229, 0.4);
}

.refresh-btn:active i {
  animation: spin 0.5s ease;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Stats Grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: white;
  border-radius: 16px;
  padding: 1.5rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.stat-icon {
  width: 60px;
  height: 60px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  color: white;
}

.stat-icon.pending {
  background: linear-gradient(135deg, #f59e0b, #d97706);
}

.stat-icon.requests {
  background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}

.stat-icon.payments {
  background: linear-gradient(135deg, #10b981, #059669);
}

.stat-icon.church {
  background: linear-gradient(135deg, #ec4899, #db2777);
}

.stat-info h3 {
  font-size: 1.8rem;
  font-weight: 700;
  margin: 0;
  color: #2d3748;
}

.stat-info p {
  margin: 0.25rem 0 0 0;
  color: #718096;
  font-size: 0.9rem;
}

/* Tabs Container */
.tabs-container {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.tabs-header {
  padding: 1.5rem 2rem;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.tabs-header h2 {
  margin: 0;
  color: #2d3748;
  font-size: 1.4rem;
}

.tabs-actions {
  display: flex;
  gap: 1rem;
  align-items: center;
}

.search-box {
  position: relative;
  display: flex;
  align-items: center;
}

.search-box i {
  position: absolute;
  left: 1rem;
  color: #a0aec0;
}

.search-box input {
  padding: 0.75rem 1rem 0.75rem 2.5rem;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  width: 250px;
  transition: all 0.3s ease;
}

.search-box input:focus {
  outline: none;
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
}

.filter-select, .sort-select {
  padding: 0.75rem 1rem;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
    background: white;
  cursor: pointer;
  transition: all 0.3s ease;
}

.filter-select:focus, .sort-select:focus {
  outline: none;
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
}

/* Tabs Navigation */
.tabs-navigation {
  display: flex;
  padding: 0 2rem;
  border-bottom: 1px solid #e2e8f0;
  background: #f8fafc;
}

.tab-button {
  padding: 1rem 1.5rem;
  background: none;
  border: none;
  border-bottom: 3px solid transparent;
  font-weight: 600;
  color: #64748b;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: all 0.3s ease;
  position: relative;
}

.tab-button:hover {
  color: #4f46e5;
  background: rgba(79, 70, 229, 0.05);
}

.tab-button.active {
  color: #4f46e5;
  border-bottom-color: #4f46e5;
  background: rgba(79, 70, 229, 0.08);
}

.tab-badge {
  background: #4f46e5;
  color: white;
  border-radius: 20px;
  padding: 0.15rem 0.5rem;
  font-size: 0.75rem;
  font-weight: 600;
}

/* Tab Content */
.tab-content {
  padding: 2rem;
}

.content-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.content-header h3 {
  margin: 0;
  color: #2d3748;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

/* Cards Grid */
.cards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 1.5rem;
}

.order-card, .request-card, .payment-card {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  border: 1px solid #e2e8f0;
  transition: all 0.3s ease;
}

.order-card:hover, .request-card:hover, .payment-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.order-id, .request-id, .payment-id {
  font-weight: 600;
  color: #4f46e5;
}

.status-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
}

.status-badge.pending {
  background: rgba(245, 158, 11, 0.1);
  color: #d97706;
}

.status-badge.accepted, .status-badge.verified {
  background: rgba(16, 185, 129, 0.1);
  color: #059669;
}

.status-badge.rejected, .status-badge.cancelled {
  background: rgba(239, 68, 68, 0.1);
  color: #dc2626;
}

.status-badge.completed {
  background: rgba(79, 70, 229, 0.1);
  color: #4f46e5;
}

.customer-info {
  margin-bottom: 1rem;
}

.customer-info h4 {
  margin: 0 0 0.25rem 0;
  color: #2d3748;
}

.customer-info p {
  margin: 0.25rem 0;
  color: #64748b;
  font-size: 0.9rem;
}

.contact-methods div {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin: 0.25rem 0;
  color: #64748b;
  font-size: 0.9rem;
}

.order-items, .request-items {
  margin-bottom: 1rem;
}

.order-item, .request-item {
  display: flex;
  justify-content: space-between;
  padding: 0.5rem 0;
  border-bottom: 1px solid #f1f5f9;
}

.order-item:last-child, .request-item:last-child {
  border-bottom: none;
}

.item-name {
  font-weight: 500;
  color: #374151;
}

.item-details {
  display: flex;
  gap: 0.75rem;
  color: #6b7280;
  font-size: 0.9rem;
}

.order-footer, .request-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
  padding-top: 0.5rem;
  border-top: 1px solid #f1f5f9;
}

.order-total {
  font-weight: 700;
  color: #059669;
  font-size: 1.1rem;
}

.order-date, .request-date {
  color: #6b7280;
  font-size: 0.9rem;
}

.payment-info {
  margin-bottom: 1rem;
}

.payment-info div {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin: 0.5rem 0;
  color: #4b5563;
}

.transaction-id {
  font-family: monospace;
  background: #f3f4f6;
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
}

.card-actions {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
}

.action-btn {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 0.25rem;
}

.action-btn.view {
  background: rgba(79, 70, 229, 0.1);
  color: #4f46e5;
}

.action-btn.view:hover {
  background: #4f46e5;
  color: white;
}

.action-btn.convert {
  background: rgba(16, 185, 129, 0.1);
  color: #059669;
}

.action-btn.convert:hover {
  background: #059669;
  color: white;
}

.action-btn.verify {
  background: rgba(16, 185, 129, 0.1);
  color: #059669;
}

.action-btn.verify:hover {
  background: #059669;
  color: white;
}

.action-btn.reject {
  background: rgba(239, 68, 68, 0.1);
  color: #dc2626;
}

.action-btn.reject:hover {
  background: #dc2626;
  color: white;
}

.action-btn.cancel {
  background: rgba(239, 68, 68, 0.1);
  color: #dc2626;
}

.action-btn.cancel:hover {
  background: #dc2626;
  color: white;
}

/* Loading and Empty States */
.loading-state, .empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 3rem;
  text-align: center;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 4px solid #e2e8f0;
  border-top: 4px solid #4f46e5;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin-bottom: 1rem;
}

.empty-state i {
  font-size: 3rem;
  color: #cbd5e1;
  margin-bottom: 1rem;
}

.empty-state h4 {
  margin: 0 0 0.5rem 0;
  color: #64748b;
}

.empty-state p {
  margin: 0;
  color: #94a3b8;
}

/* Modal Styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 1rem;
}

.modal-overlay.dark {
  background: rgba(0, 0, 0, 0.8);
}

.modal-container {
  background: white;
  border-radius: 16px;
  max-width: 800px;
  width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.image-modal {
  max-width: 600px;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem 2rem;
  border-bottom: 1px solid #e2e8f0;
  position: sticky;
  top: 0;
  background: white;
  z-index: 10;
  border-radius: 16px 16px 0 0;
}

.modal-header h2 {
  margin: 0;
  color: #2d3748;
}

.modal-close {
  background: none;
  border: none;
  font-size: 1.25rem;
  color: #64748b;
  cursor: pointer;
  padding: 0.25rem;
  border-radius: 4px;
  transition: all 0.3s ease;
}

.modal-close:hover {
  color: #dc2626;
  background: rgba(239, 68, 68, 0.1);
}

.modal-body {
  padding: 2rem;
}

.modal-footer {
  padding: 1.5rem 2rem;
  border-top: 1px solid #e2e8f0;
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  position: sticky;
  bottom: 0;
  background: white;
  z-index: 10;
  border-radius: 0 0 16px 16px;
}

.btn {
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-secondary {
  background: #f1f5f9;
  color: #64748b;
}

.btn-secondary:hover {
  background: #e2e8f0;
}

.btn-primary {
  background: #4f46e5;
  color: white;
}

.btn-primary:hover {
  background: #4338ca;
}

.btn-success {
  background: #10b981;
  color: white;
}

.btn-success:hover {
  background: #059669;
}

.btn-danger {
  background: #ef4444;
  color: white;
}

.btn-danger:hover {
  background: #dc2626;
}

/* Details Grid */
.details-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2rem;
  margin-bottom: 2rem;
}

.detail-section {
  margin-bottom: 2rem;
}

.detail-section h3 {
  margin: 0 0 1rem 0;
  color: #2d3748;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 1.1rem;
}

.detail-item {
  display: flex;
  justify-content: space-between;
  padding: 0.75rem 0;
  border-bottom: 1px solid #f1f5f9;
}

.detail-item:last-child {
  border-bottom: none;
}

.detail-item label {
  font-weight: 600;
  color: #4b5563;
}

.detail-item span {
  color: #6b7280;
}

.status-label {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
}

.total-amount {
  font-weight: 700;
  color: #059669;
  font-size: 1.1rem;
}

.address-box, .notes-box {
  background: #f8fafc;
  border-radius: 8px;
  padding: 1rem;
  margin-top: 0.5rem;
  line-height: 1.5;
  color: #4b5563;
}

/* Items Table */
.items-table {
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  overflow: hidden;
  margin-top: 0.5rem;
}

.table-header {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
  background: #f8fafc;
  padding: 0.75rem 1rem;
  font-weight: 600;
  color: #374151;
  border-bottom: 1px solid #e2e8f0;
}

.table-row {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
  padding: 0.75rem 1rem;
  border-bottom: 1px solid #e2e8f0;
  align-items: center;
}

.table-row:last-child {
  border-bottom: none;
}

.item-name {
  font-weight: 500;
}

.item-category {
  color: #6b7280;
  font-size: 0.85rem;
  margin-left: 0.5rem;
}

/* Screenshot Container */
.screenshot-container {
  margin-bottom: 1.5rem;
  text-align: center;
}

.screenshot-container img {
  max-width: 100%;
  max-height: 400px;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.payment-details {
  background: #f8fafc;
  border-radius: 8px;
  padding: 1rem;
}

.amount {
  font-weight: 700;
  color: #059669;
}

/* Responsive Design */
@media (max-width: 1024px) {
  .admin-container {
    padding: 1rem;
  }

  .admin-header {
    flex-direction: column;
    gap: 1rem;
  }

  .tabs-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }

  .tabs-actions {
    width: 100%;
    flex-direction: column;
    align-items: stretch;
  }

  .search-box input {
    width: 100%;
  }

  .details-grid {
    grid-template-columns: 1fr;
  }

  .cards-grid {
    grid-template-columns: 1fr;
  }

  .table-header, .table-row {
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
  }

  .modal-container {
    margin: 1rem;
  }
}

@media (max-width: 640px) {
  .tabs-navigation {
    overflow-x: auto;
    padding: 0 1rem;
  }

  .tab-button {
    white-space: nowrap;
    padding: 1rem;
  }

  .content-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }

  .card-actions {
    flex-direction: column;
  }

  .action-btn {
    width: 100%;
    justify-content: center;
  }

  .modal-footer {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }
}
</style>
