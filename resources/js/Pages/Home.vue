<template>
  <div class="home-container">
    <!-- Header -->
    <header class="header">
      <div class="hamburger" v-if="!menuOpen" @click="toggleMenu">☰</div>

      <!-- Cart Icon with badge -->
      <div class="cart-container" @click="toggleCart" title="View Orders">
        <i class="bi bi-cart3" style="font-size: 1.8rem; cursor: pointer;"></i>
        <span v-if="totalOrders > 0" class="badge bg-danger cart-badge">{{ totalOrders }}</span>
      </div>
    </header>

    <!-- Sidebar Menu -->
    <div v-if="menuOpen" class="sidebar">
      <div class="close" @click="toggleMenu" style="color: black;">x</div>
      <div>
        <img src="/images/logo.png" alt="Logo" class="logo-img" />
      </div>
      <ul class="sidebar-menu">
        <li><Link href="/">Home</Link></li>
        <li><Link href="/prints-for-fans">Prints For Fans</Link></li>
        <li><Link href="/limited-editions">Limited Editions</Link></li>
        <li><Link href="/originals">Originals</Link></li>
        <li><Link href="/contact">Contact</Link></li>
      </ul>
      <div class="sidebar-footer">
        <button @click="showLoginModal = true">Log In</button>
      </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
      <div>
        <img src="/images/logo.png" alt="Logo" class="logo-img" />
      </div>

      <div class="datetime">
        <p>{{ date }}</p>
        <span>|</span>
        <p>{{ time }}</p>
      </div>

      <ul class="section-links">
        <li><Link href="/">Home</Link></li>
        <li><Link href="/prints-for-fans">Prints For Fans</Link></li>
        <li><Link href="/limited-editions">Limited Editions</Link></li>
        <li><Link href="/originals">Originals</Link></li>
        <li><Link href="/contact">Contact</Link></li>
      </ul>

      <div class="social-icons">
        <a href="https://instagram.com/yishak_art" target="_blank" aria-label="Instagram">
          <i class="bi bi-instagram"></i>
        </a>
        <a href="https://tiktok.com/@yishak_art" target="_blank" aria-label="TikTok">
          <i class="bi bi-tiktok"></i>
        </a>
      </div>
    </main>

    <!-- Login Modal -->
<div v-if="showLoginModal" class="modal-backdrop" @click.self="showLoginModal = false">
  <div class="modal-card">
    <div class="close" @click="showLoginModal = false" style="color: black;">x</div>
    <div>
      <img src="/images/logo.png" alt="Logo" class="logo-img" />
    </div>
    
    <div v-if="!showForgotPassword && !showRegister">
      <h3>Login</h3>
      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label for="login-email">Email</label>
          <input type="email" id="login-email" v-model="loginEmail" required>
        </div>
        <div class="form-group password-container">
          <label for="login-password">Password</label>
          <div class="password-input-wrapper">
            <input 
              :type="showLoginPassword ? 'text' : 'password'" 
              id="login-password" 
              v-model="loginPassword" 
              required
            >
            <i 
              class="bi password-toggle"
              :class="showLoginPassword ? 'bi-eye' : 'bi-eye-slash'"
              @click="showLoginPassword = !showLoginPassword"
            ></i>
          </div>
        </div>
        <button type="submit" class="btn-login">Login</button>
      </form>
      <p class="forgot-password" @click="showForgotPassword = true">Forgot Password?</p>
      <p class="register-link">Don't have an account? <span @click="showRegister = true">Register</span></p>
    </div>

    <!-- Forgot Password Form -->
    <div v-if="showForgotPassword" class="forgot-password-form">
      <h3>Reset Password</h3>
      <form @submit.prevent="handleResetPassword">
        <div class="form-group">
          <label for="reset-email">Email</label>
          <input type="email" id="reset-email" v-model="resetEmail" required>
        </div>
        <button type="submit" class="btn-reset">Send Reset Link</button>
      </form>
      <p class="back-to-login" @click="showForgotPassword = false">Back to Login</p>
    </div>

    <!-- Register Form -->
    <div v-if="showRegister" class="register-form">
      <h3>Register</h3>
      <form @submit.prevent="handleRegister">
        <div class="form-group">
          <label for="register-name">Full Name</label>
          <input type="text" id="register-name" v-model="registerName" required>
        </div>
        <div class="form-group">
          <label for="register-email">Email</label>
          <input type="email" id="register-email" v-model="registerEmail" required>
        </div>
        <div class="form-group password-container">
          <label for="register-password">Password</label>
          <div class="password-input-wrapper">
            <input 
              :type="showRegisterPassword ? 'text' : 'password'" 
              id="register-password" 
              v-model="registerPassword" 
              required
            >
            <i 
              class="bi password-toggle"
              :class="showRegisterPassword ? 'bi-eye' : 'bi-eye-slash'"
              @click="showRegisterPassword = !showRegisterPassword"
            ></i>
          </div>
        </div>
        <div class="form-group password-container">
          <label for="register-confirm-password">Confirm Password</label>
          <div class="password-input-wrapper">
            <input 
              :type="showConfirmPassword ? 'text' : 'password'" 
              id="register-confirm-password" 
              v-model="registerConfirmPassword" 
              required
            >
            <i 
              class="bi password-toggle"
              :class="showConfirmPassword ? 'bi-eye' : 'bi-eye-slash'"
              @click="showConfirmPassword = !showConfirmPassword"
            ></i>
          </div>
        </div>
        <button type="submit" class="btn-register">Register</button>
      </form>
      <p class="login-link">Already have an account? <span @click="showRegister = false">Login</span></p>
    </div>
  </div>
</div>

    <!-- Orders Card Modal -->
    <div v-if="showCart" class="orders-modal-backdrop" @click.self="toggleCart">
      <div class="orders-card">
        <h3>Your Orders</h3>
        
        <!-- Search Bar for Orders -->
        <div class="search-container">
          <div class="search-bar">
            <i class="bi bi-search search-icon"></i>
            <input
              type="text"
              class="search-input"
              placeholder="Search orders..."
              v-model="orderSearchQuery"
              @input="filterOrders"
            />
          </div>
        </div>

        <div v-if="filteredOrders.length === 0 && !orderSearchQuery">
          <p>No orders yet.</p>
        </div>
        <div v-else-if="filteredOrders.length === 0 && orderSearchQuery">
          <p class="no-results">No matching orders found.</p>
        </div>
        <div v-else>
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Title</th>
                <th>Quantity</th>
                <th>Size</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(order, index) in filteredOrders" :key="order.id">
                <td>{{ order.category }}</td>
                <td>
                  <input
                    type="number"
                    min="1"
                    class="form-control"
                    v-model.number="order.quantity"
                    @input="onQuantityChange(order)"
                  />
                </td>
                <td>{{ order.size }}</td>
                <td>
                  <button class="btn btn-danger btn-sm" @click="removeOrder(index)">
                    <i class="bi bi-trash"></i> Remove
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
          <p class="mt-3 fw-bold">Total Orders: {{ totalOrders }}</p>
        </div>
        <button class="btn btn-secondary mt-3" @click="toggleCart">Close</button>
      </div>
    </div>

    <!-- FAQ Modal -->
    <div v-if="showFAQ" class="faq-modal-backdrop" @click.self="toggleFAQ">
      <div class="faq-card">
        <h3>Frequently Asked Questions</h3>

        <!-- Functional Search Bar -->
        <div class="search-container">
          <div class="search-bar">
            <i class="bi bi-search search-icon"></i>
            <input
              type="text"
              class="search-input"
              placeholder="search with keyword..."
              v-model="faqSearchQuery"
              @input="filterFAQs"
            />
          </div>
        </div>

        <!-- Display filtered FAQs or all FAQs if no search -->
        <div v-if="filteredFAQs.length > 0">
          <div v-for="(faq, index) in filteredFAQs" :key="index" class="faq-item">
            <strong>{{ faq.question }}</strong>
            <p>{{ faq.answer }}</p>
          </div>
        </div>
        <div v-else-if="faqSearchQuery">
          <p class="no-results">No matching FAQs found.</p>
        </div>
        <div v-else>
          <div class="faq-item">
            <strong>Can I contact you directly about the artwork I want?</strong>
            <p>Yes, you can directly contact me through one of the contact addresses listed below in the website.</p>
          </div>

          <div class="faq-item">
            <strong>Do you ship your works globally?</strong>
            <p>Yes I do, via DHL or other options. And depending on your location you will cover the shipping cost.</p>
          </div>

          <div class="faq-item">
            <strong>How am I able to receive the artwork/print after I make the payment?</strong>
            <p>After you finish the payment process we will ask you to give us your contact information, & we will let you know that through the address you gave us.</p>
          </div>

          <div class="faq-item">
            <strong>What are the dispatch policies?</strong>
            <p>Items up to 42cm on the long edge (A3 size) are sent flat in an envelope, while anything larger is shipped/sent rolled in a tube. This policy helps ensure that items are shipped in the most appropriate and safe manner based on their size and destination.</p>
          </div>

          <div class="faq-item">
            <strong>Are the prints archival?</strong>
            <p>My fine art prints are designed to last, and are only printed on archival fine art papers using processes that maintain the details of my work. The print holds the highest details that are contained in the image. So you will not be disappointed.</p>
          </div>

          <div class="faq-item">
            <strong>What is the policy on returns?</strong>
            <p>We cannot accept returns. However if your artwork/print is damaged in transit, or in the very unlikely event that it arrives with a defect, we will replace it.</p>
          </div>
        </div>

        <button class="btn btn-secondary mt-3" @click="toggleFAQ">Close</button>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
      <div class="footer-columns">
        <div class="footer-col">
          <h4>Yishak Art Gallery</h4>
          <p><i class="fas fa-map-marker-alt"></i> Addis Ababa, Ethiopia</p>
          <p>Artist & Creative Studio</p>
          <!-- FAQ Icon -->
            <p class="faq-link" @click="toggleFAQ"><i class="bi bi-question-circle"></i> FAQ</p>
        </div>

        <div class="footer-col">
          <h4>Explore</h4>
          <ul>
            <li><Link href="/">Home</Link></li>
            <li><Link href="/prints-for-fans">Prints For Fans</Link></li>
            <li><Link href="/limited-editions">Limited Editions</Link></li>
            <li><Link href="/originals">Originals</Link></li>
            <li><Link href="/contact">Contact</Link></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Contact</h4>
          <p><i class="fas fa-envelope"></i> contact@yishakart.com</p>
          <p><i class="fas fa-phone-alt"></i> +251 911 123 456</p>
          <div class="social-icons">
            <a href="https://instagram.com/yishak_art" target="_blank" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="https://tiktok.com/@yishak_art" target="_blank" aria-label="TikTok">
              <i class="fab fa-tiktok"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <p>©2025 Omishtu-Joy | All rights reserved</p>
      </div>
    </footer>
  </div>
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3'

export default {
  components: { Link },
  data() {
    return {
      menuOpen: false,
      showCart: false,
      showFAQ: false,
      showLoginModal: false,
      showForgotPassword: false,
      showRegister: false,
      loginEmail: '',
      loginPassword: '',
      resetEmail: '',
      registerName: '',
      registerEmail: '',
      registerPassword: '',
      registerConfirmPassword: '',
      orders: [
        { id: 1, category: 'Prints For Fans', quantity: 1, size: 'L' },
        { id: 2, category: 'Limited Editions', quantity: 2, size: 'M' },
      ],
      filteredOrders: [],
      orderSearchQuery: '',
      totalOrders: 3,
      date: '',
      time: '',
      faqs: [
        {
          question: 'Can I contact you directly about the artwork I want?',
          answer: 'Yes, you can directly contact me through one of the contact addresses listed below in the website.'
        },
        {
          question: 'Do you ship your works globally?',
          answer: 'Yes I do, via DHL or other options. And depending on your location you will cover the shipping cost.'
        },
        {
          question: 'How am I able to receive the artwork/print after I make the payment?',
          answer: 'After you finish the payment process we will ask you to give us your contact information, & we will let you know that through the address you gave us.'
        },
        {
          question: 'What are the dispatch policies?',
          answer: 'Items up to 42cm on the long edge (A3 size) are sent flat in an envelope, while anything larger is shipped/sent rolled in a tube. This policy helps ensure that items are shipped in the most appropriate and safe manner based on their size and destination.'
        },
        {
          question: 'Are the prints archival?',
          answer: 'My fine art prints are designed to last, and are only printed on archival fine art papers using processes that maintain the details of my work. The print holds the highest details that are contained in the image. So you will not be disappointed.'
        },
        {
          question: 'What is the policy on returns?',
          answer: 'We cannot accept returns. However if your artwork/print is damaged in transit, or in the very unlikely event that it arrives with a defect, we will replace it.'
        }
      ],
      filteredFAQs: [],
      faqSearchQuery: ''
    }
  },
  mounted() {
    this.updateDateTime()
    setInterval(this.updateDateTime, 1000)
    this.updateTotalOrders()
    this.filteredOrders = [...this.orders]
    this.filteredFAQs = [...this.faqs]
  },
  methods: {
    toggleMenu() {
      this.menuOpen = !this.menuOpen
    },
    toggleCart() {
      this.showCart = !this.showCart
      if (!this.showCart) {
        this.orderSearchQuery = ''
        this.filteredOrders = [...this.orders]
      }
    },
    toggleFAQ() {
      this.showFAQ = !this.showFAQ
      if (!this.showFAQ) {
        this.faqSearchQuery = ''
        this.filteredFAQs = [...this.faqs]
      }
    },
    updateDateTime() {
      const now = new Date()
      this.date = now.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })
      this.time = now.toLocaleTimeString()
    },
    updateTotalOrders() {
      this.totalOrders = this.orders.reduce((sum, o) => sum + (o.quantity > 0 ? o.quantity : 0), 0)
    },
    removeOrder(index) {
      this.orders.splice(index, 1)
      this.updateTotalOrders()
      this.filterOrders() // Update filtered list after removal
    },
    onQuantityChange(order) {
      if (order.quantity < 1 || isNaN(order.quantity)) {
        order.quantity = 1
      }
      this.updateTotalOrders()
    },
    filterOrders() {
      if (!this.orderSearchQuery) {
        this.filteredOrders = [...this.orders]
        return
      }
      
      const query = this.orderSearchQuery.toLowerCase()
      this.filteredOrders = this.orders.filter(order => 
        order.category.toLowerCase().includes(query) || 
        order.size.toLowerCase().includes(query) ||
        order.quantity.toString().includes(query)
      )
    },
    filterFAQs() {
      if (!this.faqSearchQuery) {
        this.filteredFAQs = [...this.faqs]
        return
      }
      
      const query = this.faqSearchQuery.toLowerCase()
      this.filteredFAQs = this.faqs.filter(faq => 
        faq.question.toLowerCase().includes(query) || 
        faq.answer.toLowerCase().includes(query)
      )
    },
    handleLogin() {
      // Handle login logic here
      console.log('Logging in with:', this.loginEmail);
      // After successful login:
      this.showLoginModal = false;
    },
    handleResetPassword() {
      // Handle reset password logic here
      console.log('Reset password for:', this.resetEmail);
      // After sending reset link:
      this.showForgotPassword = false;
      alert('Password reset link sent to your email');
    },
    handleRegister() {
      // Handle registration logic here
      if (this.registerPassword !== this.registerConfirmPassword) {
        alert('Passwords do not match');
        return;
      }
      console.log('Registering:', this.registerName, this.registerEmail);
      // After successful registration:
      this.showRegister = false;
      alert('Registration successful! Please login.');
    }
  }
}
</script>

<style scoped>
/* Existing styles unchanged... */
@import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');

.logo-img {
  display: block;
  margin: auto;
  max-width: 150px;
  height: auto;
}

/* Align cart icon right */
.header {
  position: relative;
  padding: 1rem;
}

.hamburger {
  position: absolute;
  left: 1rem;
  top: 1rem;
  cursor: pointer;
  font-size: 1.8rem;
  color: #111;
  user-select: none;
  z-index: 1100; /* ensure it's on top */
}

.cart-container {
  position: absolute;
  right: 1rem;
  top: 1rem;
  cursor: pointer;
  color: #111;
  user-select: none;
  z-index: 1100;
}

.cart-badge {
  position: absolute;
  top: -6px;
  right: -10px;
  font-size: 0.7rem;
  font-weight: bold;
  padding: 2px 6px;
  border-radius: 50%;
  color: white;
  background-color: #000;
}

/* Login Modal */
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 2000;
}

.modal-card {
  background: white;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0,0,0,0.25);
  max-width: 400px;
  width: 90%;
  text-align: center;
  color: #111;
  position: relative;
}

.modal-card h2 {
  font-size: 2rem;
  margin-bottom: 1.5rem;
  font-weight: bold;
}

.modal-card h3 {
  font-size: 1.5rem;
  margin-bottom: 1rem;
}

.close {
  position: absolute;
  top: 1rem;
  right: 1rem;
  font-size: 1.5rem;
  cursor: pointer;
}

.form-group {
  margin-bottom: 1rem;
  text-align: left;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: bold;
}

.form-group input {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
}

.btn-login, .btn-reset, .btn-register {
  width: 100%;
  padding: 0.75rem;
  border: none;
  border-radius: 4px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  margin-top: 1rem;
}

.btn-login {
  background-color: #000;
  color: white;
}

.btn-reset {
  background-color: #333;
  color: white;
}

.btn-register {
  background-color: #000;
  color: white;
}

.forgot-password, .back-to-login, .register-link, .login-link {
  margin-top: 1rem;
  cursor: pointer;
  color: #666;
}

.forgot-password:hover, .back-to-login:hover, .register-link span:hover, .login-link span:hover {
  text-decoration: underline;
  color: #000;
}

.contact-info {
  margin-top: 2rem;
  font-size: 0.9rem;
  color: #666;
}

.contact-info a {
  color: #666;
  text-decoration: none;
}

.contact-info a:hover {
  text-decoration: underline;
}

/* Orders Modal */
.orders-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 2000;
}
.orders-card {
  background: white;
  padding: 2rem 3rem;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0,0,0,0.25);
  max-width: 450px;
  width: 90%;
  text-align: center;
  color: #111;
  max-height: 80vh;
  overflow-y: auto;
}
.orders-card h3 {
  margin-bottom: 1rem;
  font-family: Arial, Helvetica, sans-serif;
}
.orders-card table {
  width: 100%;
  margin-top: 1rem;
}
.orders-card input[type="number"] {
  width: 60px;
  margin: 0 auto;
}

/* Search Bar Styles */
.search-container {
  margin-bottom: 1.5rem;
}
.search-bar {
  display: flex;
  align-items: center;
  border: 1px solid #ddd;
  border-radius: 4px;
  padding: 0.5rem 0.75rem;
  background: white;
}
.search-icon {
  color: #888;
  margin-right: 0.5rem;
  font-size: 1.1rem;
}
.search-input {
  border: none;
  outline: none;
  width: 100%;
  font-size: 0.95rem;
  background: transparent;
}
.search-input::placeholder {
  color: #aaa;
}

.no-results {
  text-align: center;
  color: #666;
  font-style: italic;
  padding: 1rem 0;
}

/* All existing styles are unchanged */
.home-container {
  background: white;
  color: #111;
  font-family: 'Arial', sans-serif;
  min-height: 100vh;
  text-align: center;
  padding: 1rem;
}
.header {
  position: relative;
  padding: 1rem;
}
.logo {
  font-size: 1.8rem;
  font-weight: bold;
  color: #111;
}
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 20%;
  height: 100%;
  background: rgba(255, 248, 248, 0.363);
  color: #222;
  padding: 2rem 1.5rem;
  z-index: 1000;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.sidebar-header {
  font-size: 1.8rem;
  font-weight: bold;
  text-align: center;
  margin-bottom: 2rem;
}
.close {
  font-size: 1.5rem;
  font-weight: 500;
  text-align: right;
  cursor: pointer;
  color: #222;
}
.sidebar-menu {
  list-style: none;
  padding: 0;
  flex-grow: 1;
}
.sidebar-menu li {
  padding: 1rem 0;
  border-bottom: 1px solid #ccc;
  font-size: 1.1rem;
}

/* ✅ Silver glowing underline effect for sidebar links */
.sidebar-menu li a {
  position: relative;
  color: inherit;
  text-decoration: none;
  display: inline-block;
}

.sidebar-menu li a::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: -4px;
  transform: translateX(-50%);
  width: 50%;
  height: 2px;
  background: silver;
  box-shadow: 0 0 8px rgba(192,192,192,0.8), 0 0 12px rgba(192,192,192,0.6);
  opacity: 0;
  transition: opacity 0.3s ease, width 0.3s ease;
}

.sidebar-menu li a:hover::after {
  opacity: 1;
  width: 70%;
}

.sidebar-footer {
  text-align: center;
  margin-top: 2rem;
}
.sidebar-footer button {
  padding: 0.5rem 1.5rem;
  font-size: 1rem;
  background-color: #333;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
.sidebar-footer button:hover {
  background-color: #555;
}
.main-content {
  margin-top: 2rem;
}
.headline {
  font-size: 2.2rem;
  font-family: 'Pacifico', cursive;
  margin-bottom: 2rem;
  line-height: 1.6;
  color: #333;
}
.datetime {
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 1rem;
  gap: 1rem;
  margin: 0 0;
  font-family: Arial, sans-serif;
  color: #333;
}
.section-links {
  list-style: none;
  padding: 0;
  margin: 2rem 0;
}
.section-links li {
  margin: 1.8rem 0;
  font-size: 1.1rem;
}
.section-links li a {
  color: #111;
  text-decoration: none;
}
.social-icons {
  margin-top: 2rem;
}
.social-icons a {
  font-size: 1.6rem;
  color: #111;
  margin: 0 1rem;
  text-decoration: none;
  transition: color 0.3s ease;
}
.social-icons a:hover {
  color: #666;
}
@media (max-width: 768px) {
  .datetime {
    flex-direction: column;
    gap: 0.5rem;
  }
  .sidebar {
    width: 70%;
  }
}
/* Footer styles */
.footer {
  background: rgb(218, 217, 217);
  color: white;
  padding: 2rem 1rem 1rem;
  margin-top: 4rem;
  font-size: 0.95rem;
}
.footer-columns {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 2rem;
}
.footer-col {
  flex: 1;
  min-width: 180px;
}
.footer-col h4 {
  margin-bottom: 0.8rem;
  font-size: 1.1rem;
  font-weight: bold;
}
.footer-col ul {
  list-style: none;
  padding: 0;
}
.footer-col li {
  margin-bottom: 0.4rem;
}
.footer-col li a {
  color: white;
  text-decoration: none;
}
.footer-col li a:hover {
  text-decoration: underline;
}
.footer-col p {
  margin: 0.4rem 0;
}
.footer-col .social-icons a {
  color: white;
  margin-right: 1rem;
  font-size: 1.4rem;
  transition: color 0.3s ease;
}
.footer-col .social-icons a:hover {
  color: #aaa;
}
.footer-bottom {
  border-top: 1px solid white;
  margin-top: 2rem;
  padding-top: 1rem;
  text-align: center;
  font-size: 0.9rem;
}

/* ✅ Silver glowing underline effect for main content section links */
.section-links li a {
  position: relative;
  color: #111;
  text-decoration: none;
  display: inline-block;
}

.section-links li a::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: -4px;
  transform: translateX(-50%);
  width: 50%;
  height: 2px;
  background: silver;
  box-shadow: 0 0 8px rgba(192,192,192,0.8), 0 0 12px rgba(192,192,192,0.6);
  opacity: 0;
  transition: opacity 0.3s ease, width 0.3s ease;
}

.section-links li a:hover::after {
  opacity: 1;
  width: 70%;
}
/* FAQ Icon */

.faq-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: white;
  color: black;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 1.4rem;
  margin: 1rem auto; /* Changed from margin-top to margin for auto horizontal centering */
  cursor: pointer;
  transition: 0.3s;
}

/* FAQ Modal */
.faq-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 3000;
}
.faq-card {
  background: white;
  padding: 2rem;
  border-radius: 12px;
  max-width: 600px;
  width: 90%;
  color: #111;
  box-shadow: 0 0 15px rgba(0,0,0,0.25);
  max-height: 80vh;
  overflow-y: auto;
}
.faq-card h3 {
  margin-bottom: 1rem;
  text-align: center;
}
.faq-item {
  margin-bottom: 1rem;
  text-align: left;
}
.faq-item strong {
  display: block;
  margin-bottom: 0.4rem;
}

.btn-secondary {
  background: #333;
  color: white;
  border: none;
  padding: 0.5rem 1.5rem;
  border-radius: 4px;
  cursor: pointer;
  transition: background 0.2s;
}
.btn-secondary:hover {
  background: #555;
}

.faq-link {
  cursor: pointer;
  transition: color 0.3s ease; /* Smooth transition */
  font-size:1.2rem ;
}

.faq-link:hover {
  color: #333; /* Change to your preferred hover color */
  text-decoration: underline; /* Optional underline */
}

/* Optional: Hover effect on the icon */
.faq-link:hover i {
  opacity: 0.8;
}

/* Password Input Container Styles */
.password-container {
  position: relative;
  margin-bottom: 1rem;
}

.password-input-wrapper {
  position: relative;
}

.password-toggle {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  color: #666;
  font-size: 1.2rem;
  z-index: 2;
}

.password-toggle:hover {
  color: #333;
}

/* Adjust input padding to prevent text overlap with icon */
.password-input-wrapper input {
  padding-right: 35px;
  width: 100%;
}



/* Password Toggle Icon Styles */
.password-container {
  position: relative;
}

.password-input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.password-toggle {
  position: absolute;
  right: 10px;
  cursor: pointer;
  color: #666;
  font-size: 1.2rem;
  z-index: 2;
}

.password-toggle:hover {
  color: #333;
}

.password-input-wrapper input {
  padding-right: 35px;
  width: 100%;
  flex: 1;
}

/* Hide any browser-generated password toggle */
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear {
  display: none;
}
</style>