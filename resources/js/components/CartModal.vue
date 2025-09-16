<template>
  <div v-if="isCartOpen" class="cart-modal-overlay" @click="closeCart">
    <div class="cart-modal" @click.stop>
      <div class="cart-header">
        <h3>Shopping Cart ({{ cartCount }} items)</h3>
        <button @click="closeCart" class="close-btn">&times;</button>
      </div>

             <div v-if="isCartEmpty" class="empty-cart">
         <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
         <p>Your cart is empty</p>
         <button @click="closeCart" class="btn btn-primary">Continue Shopping</button>
       </div>

       <!-- Pending Item Notification -->
       <div v-if="pendingItem && !isCartEmpty" class="pending-item-notification">
         <div class="alert alert-info">
           <i class="fas fa-info-circle me-2"></i>
           <strong>Pending Item:</strong> {{ pendingItem.title }} ({{ pendingItem.selectedSize }})
           will be added to your cart after login.
         </div>
       </div>

      <div v-else class="cart-content">
        <div class="cart-items">
          <div v-for="item in cartItems" :key="item.id" class="cart-item">
            <div class="item-image">
              <img :src="item.image" :alt="item.title" />
            </div>
            <div class="item-details">
              <h5>{{ item.title }}</h5>
              <p class="item-category">{{ formatCategory(item.category) }}</p>
              <p class="item-size">Size: {{ item.selectedSize }}</p>
              <p class="item-price">
                Price: Br{{ (item.minPrice || item.basePrice).toLocaleString() }} ETB
              </p>
            </div>
            <div class="item-quantity">
              <div class="quantity-controls">
                <button @click="updateQuantity(item.id, item.quantity - 1)" class="qty-btn">−</button>
                <span class="qty-display">{{ item.quantity }}</span>
                <button @click="updateQuantity(item.id, item.quantity + 1)" class="qty-btn">+</button>
              </div>
            </div>
            <div class="item-total">
              <p class="total-price">
                Br{{ ((item.minPrice || item.basePrice) * item.quantity).toLocaleString() }} ETB
              </p>
              <button @click="removeFromCart(item.id)" class="remove-btn" title="Remove">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </div>
        </div>

        <div class="cart-summary">
          <div class="summary-row">
            <span>Subtotal:</span>
            <span>Br{{ cartTotal.toLocaleString() }} ETB</span>
          </div>
          <div class="summary-row total">
            <strong>Total:</strong>
            <strong>Br{{ cartTotal.toLocaleString() }} ETB</strong>
          </div>
        </div>

        <div class="cart-actions">
          <button @click="closeCart" class="btn btn-outline-secondary">
            Continue Shopping
          </button>
          <button @click="proceedToOrder" class="btn btn-primary btn-lg">
            <i class="fas fa-shopping-bag me-2"></i>
            Place Order
          </button>
        </div>

        <!-- Payment Options Card (appears after placing order) -->
        <div v-if="showPaymentCard" class="payment-card">
          <div class="payment-card-header">
            <h4>Payment Options</h4>
            <small>Order ID: {{ orderId }}</small>
          </div>
          <div class="payment-methods">
            <div class="payment-method">
              <h5>Bank Transfer</h5>
              <p><strong>Bank:</strong> Commercial Bank of Ethiopia</p>
              <p><strong>Account Name:</strong> Yishak Art Gallery</p>
              <p><strong>Account Number:</strong> 1000 2345 6789</p>
            </div>
            <div class="payment-method">
              <h5>TeleBirr</h5>
              <p><strong>Phone Number:</strong> +251 911 123 456</p>
              <p><strong>Name:</strong> Yishak Art</p>
            </div>
          </div>

          <div class="upload-proof">
            <label class="upload-label">
              <i class="fas fa-cloud-upload-alt"></i>
              <span>Upload Payment Screenshot</span>
              <input type="file" accept="image/*" @change="handlePaymentScreenshot" class="file-input" />
            </label>
            <div v-if="paymentScreenshotPreview" class="file-preview">
              <img :src="paymentScreenshotPreview" alt="Payment proof preview" />
              <button @click="removePaymentScreenshot" class="remove-btn">×</button>
            </div>
            <div class="txn-input">
              <label>Transaction ID</label>
              <input type="text" v-model="transactionId" placeholder="Enter your transaction ID" />
            </div>
            <button class="btn btn-primary" @click="submitPaymentProof">Submit Payment Proof</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useCart } from '@/composables/useCart'
import type { CartItem } from '@/composables/useCart'
import { ref } from 'vue'

const {
  cartItems,
  isCartOpen,
  cartCount,
  cartTotal,
  isCartEmpty,
  pendingItem,
  removeFromCart,
  updateQuantity,
  clearCart,
  closeCart
} = useCart()

const showPaymentCard = ref(false)
const orderId = ref<string>('')
const paymentScreenshot = ref<File | null>(null)
const paymentScreenshotPreview = ref<string | null>(null)
const transactionId = ref<string>('')

const handlePaymentScreenshot = (e: Event) => {
  const input = e.target as HTMLInputElement
  const file = input.files && input.files[0]
  if (file) {
    paymentScreenshot.value = file
    paymentScreenshotPreview.value = URL.createObjectURL(file)
  }
}

const removePaymentScreenshot = () => {
  paymentScreenshot.value = null
  paymentScreenshotPreview.value = null
}

const submitPaymentProof = async () => {
  if (!orderId.value) {
    alert('Missing Order ID')
    return
  }
  if (!paymentScreenshot.value) {
    alert('Please upload a payment screenshot')
    return
  }

  const form = new FormData()
  form.append('order_id', orderId.value)
  if (transactionId.value) form.append('transaction_id', transactionId.value)
  form.append('screenshot', paymentScreenshot.value)

  try {
    const res = await fetch('/api/payment-proofs', {
      method: 'POST',
      body: form,
      credentials: 'include'
    })
    const data = await res.json().catch(() => null)
    if (res.ok) {
      alert('Payment proof submitted successfully! We will verify your payment and contact you shortly.')
      // Reset inputs
      paymentScreenshot.value = null
      paymentScreenshotPreview.value = null
      transactionId.value = ''
      // Optionally keep card visible for another upload
    } else {
      alert((data && data.message) || 'Failed to submit payment proof')
    }
  } catch (e) {
    console.error('Payment proof upload failed', e)
    alert('An error occurred while submitting your payment proof')
  }
}

const formatCategory = (category: string) => {
  const categories = {
    'originals': 'Originals',
    'limited-editions': 'Limited Editions',
    'prints-for-fans': 'Prints for Fans'
  }
  return categories[category as keyof typeof categories] || category
}

const proceedToOrder = async () => {
  // Check if user is logged in
  const isLoggedIn = localStorage.getItem('user_token') || document.cookie.includes('laravel_session')

  if (!isLoggedIn) {
    // Show login modal or redirect to login
    alert('Please login or register to place an order')
    closeCart()
    // Redirect to home with login modal
    window.location.href = '/?showLogin=true'
    return
  }

  // Get user info from localStorage or prompt user
  let userName = localStorage.getItem('user_name') || ''
  let userEmail = localStorage.getItem('user_email') || ''

  if (!userName || !userEmail) {
    userName = prompt('Please enter your full name:')
    userEmail = prompt('Please enter your email:')

    if (!userName || !userEmail) {
      alert('Name and email are required to place an order')
      return
    }

    // Save for future use
    localStorage.setItem('user_name', userName)
    localStorage.setItem('user_email', userEmail)
  }

  try {
    const orderData = {
      items: cartItems.value,
      user_name: userName,
      user_email: userEmail,
      shipping_address: null,
      contact_info: null,
      notes: ''
    }

    const response = await fetch('http://127.0.0.1:8000/api/orders', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      credentials: 'include',
      body: JSON.stringify(orderData)
    })

    const data = await response.json()

    if (response.ok) {
      try {
        if (data && data.order_id) {
          localStorage.setItem('last_order_id', String(data.order_id))
        }
      } catch (_) {}
      alert(`Order placed successfully! Your Order ID is ${data.order_id}. You can submit payment proof below.`)
      orderId.value = String(data.order_id)
      showPaymentCard.value = true
      clearCart()
    } else {
      alert(data.message || 'Failed to place order')
    }
  } catch (error) {
    console.error('Error placing order:', error)
    alert('An error occurred while placing your order')
  }
}
</script>

<style scoped>
.cart-modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.cart-modal {
  background: white;
  border-radius: 12px;
  width: 90%;
  max-width: 800px;
  max-height: 90vh;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.cart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #eee;
  background: #f8f9fa;
}

.cart-header h3 {
  margin: 0;
  color: #333;
}

.close-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #666;
  padding: 0;
  width: 30px;
  height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.close-btn:hover {
  color: #333;
}

.empty-cart {
  text-align: center;
  padding: 3rem;
  color: #666;
}

.pending-item-notification {
  margin-bottom: 1rem;
}

.alert {
  padding: 0.75rem 1rem;
  border-radius: 6px;
  margin-bottom: 0;
}

.alert-info {
  background-color: #d1ecf1;
  border: 1px solid #bee5eb;
  color: #0c5460;
}

.cart-content {
  flex: 1;
  overflow-y: auto;
  padding: 1.5rem;
}

.cart-items {
  margin-bottom: 2rem;
}

.cart-item {
  display: grid;
  grid-template-columns: 80px 1fr auto auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid #eee;
  border-radius: 8px;
  margin-bottom: 1rem;
  background: #fafafa;
}

.item-image img {
  width: 80px;
  height: 80px;
  object-fit: cover;
  border-radius: 6px;
}

.item-details h5 {
  margin: 0 0 0.5rem 0;
  font-size: 1rem;
  color: #333;
}

.item-category, .item-size, .item-price {
  margin: 0.25rem 0;
  font-size: 0.875rem;
  color: #666;
}

.quantity-controls {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.qty-btn {
  width: 30px;
  height: 30px;
  border: 1px solid #ddd;
  background: white;
  border-radius: 4px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
}

.qty-btn:hover {
  background: #f8f9fa;
}

.qty-display {
  min-width: 30px;
  text-align: center;
  font-weight: bold;
}

.item-total {
  text-align: right;
}

.total-price {
  margin: 0 0 0.5rem 0;
  font-weight: bold;
  color: #333;
}

.remove-btn {
  background: #dc3545;
  color: white;
  border: none;
  border-radius: 4px;
  padding: 0.25rem 0.5rem;
  cursor: pointer;
  font-size: 0.875rem;
}

.remove-btn:hover {
  background: #c82333;
}

.cart-summary {
  border-top: 2px solid #eee;
  padding-top: 1rem;
  margin-bottom: 1.5rem;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 0.5rem;
  font-size: 1rem;
}

.summary-row.total {
  font-size: 1.25rem;
  border-top: 1px solid #eee;
  padding-top: 0.5rem;
  margin-top: 0.5rem;
}

.cart-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
}

.payment-card {
  margin-top: 1.5rem;
  border: 1px solid #eee;
  border-radius: 8px;
  padding: 1rem;
  background: #fafafa;
}

.payment-card-header {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  margin-bottom: 1rem;
}

.payment-methods {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.payment-method {
  background: white;
  border: 1px solid #eee;
  border-radius: 6px;
  padding: 0.75rem 1rem;
}

.upload-label {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  background: #f1f1f1;
  border: 1px dashed #ccc;
  border-radius: 4px;
  cursor: pointer;
}

.file-input { display: none; }

.file-preview { margin-top: 0.75rem; position: relative; display: inline-block; }
.file-preview img { max-width: 180px; border: 1px solid #ddd; border-radius: 4px; }
.remove-btn { position: absolute; top: -8px; right: -8px; background: #ff4444; color: white; border: none; border-radius: 50%; width: 22px; height: 22px; cursor: pointer; }

.txn-input { margin-top: 0.75rem; }
.txn-input input { width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; }

.btn {
  padding: 0.75rem 1.5rem;
  border-radius: 6px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-primary {
  background: #007bff;
  color: white;
  border: none;
}

.btn-primary:hover {
  background: #0056b3;
}

.btn-outline-secondary {
  background: white;
  color: #6c757d;
  border: 1px solid #6c757d;
}

.btn-outline-secondary:hover {
  background: #6c757d;
  color: white;
}

@media (max-width: 768px) {
  .cart-modal {
    width: 95%;
    margin: 1rem;
  }

  .cart-item {
    grid-template-columns: 60px 1fr;
    gap: 0.75rem;
  }

  .item-image img {
    width: 60px;
    height: 60px;
  }

  .quantity-controls, .item-total {
    grid-column: 1 / -1;
    justify-self: start;
    margin-top: 0.5rem;
  }

  .cart-actions {
    flex-direction: column;
  }
}
</style>
