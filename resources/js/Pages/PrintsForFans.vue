<template>
  <div class="prints-for-fans layout">
    <!-- Header -->
    <header class="header">
      <div class="hamburger" v-if="!menuOpen" @click="toggleMenu">☰</div>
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

    </div>

    <!-- Main Content -->
    <div :class="['main-content', { shifted: menuOpen }]">
      <!-- Logo -->
      <div>
        <img src="/images/logo.png" alt="Logo" class="logo-img" />
      </div>

      <!-- Date and Time -->
      <div class="datetime">
        <p>{{ date }}<span>  |  </span>{{ time }}</p>
      </div>

      <!-- Search/Filter Bar -->
      <div class="search-filter-bar">
        <div class="search-container" :class="{ active: showSearch }">
          <i class="fas fa-search" @click="toggleSearch"></i>
          <input
            v-if="showSearch"
            v-model="searchQuery"
            @input="applySearch"
            placeholder="Search artworks..."
            class="search-input"
            ref="searchInput"
          />
        </div>
        <div class="filter-container">
          <i class="fas fa-filter" @click="toggleFilter"></i>
          <div v-if="showFilter" class="filter-dropdown">
            <select class="form-select" v-model="selectedFilter">
              <option value="">All</option>
              <option value="available">Available</option>
              <option value="sold">Sold</option>
              <option value="low">Price: Low to High</option>
              <option value="high">Price: High to Low</option>
            </select>
            <button class="clear-filters" @click="clearFilters">Clear Filters</button>
          </div>
        </div>
      </div>

      <div class="content-container">
        <div class="headline">
          Have one to support and to be part of my journey
        </div>

        <div class="artworks">
          <!-- Artwork cards -->
          <div
            class="art-card"
            v-for="(art, index) in filteredArtworks"
            :key="index"
            @click="openModal(index)"
          >
            <img :src="art.image" :alt="art.title" />
            <h3>{{ art.title }}</h3>
            <p>
              Price: Br{{ art.priceRange.min.toLocaleString() }} - Br{{ art.priceRange.max.toLocaleString() }}
              ETB
            </p>
          </div>
        </div>
      </div>

      <!-- Modal for artwork details -->
      <div v-if="modalOpen" class="modal-overlay" @click.self="closeModal">
        <div class="modal-content">
          <button class="modal-close" @click="closeModal" aria-label="Close modal">✖</button>

          <div class="modal-body">
            <img :src="selectedArt.image" :alt="selectedArt.title" class="modal-art-image" />
            <h2>{{ selectedArt.title }}</h2>

            <!-- Size selector -->
            <div class="size-selector">
              <label>Select Size:</label>
              <div class="sizes">
                <button
                  v-for="size in sizes"
                  :key="size.name"
                  :class="{ selected: selectedSize.name === size.name }"
                  @click="selectSize(size)"
                >
                  {{ size.name }}
                </button>
              </div>
            </div>

            <!-- Quantity and pricing -->
            <div class="quantity-pricing">
              <label>Quantity:</label>
              <div class="quantity-controls">
                <button @click="decreaseQuantity">−</button>
                <span>{{ quantity }}</span>
                <button @click="increaseQuantity">+</button>
              </div>
              <p class="price">
                Total Price:
                <strong>Br{{ formattedPrice }} ETB</strong>
              </p>
            </div>

            <!-- Purchase options -->
            <div class="purchase-options">
              <button class="btn add-cart" @click="addArtworkToCart">🛒 Add to Cart</button>
              <button class="btn view-preview" @click="openPreview"><i class="fas fa-eye"></i> Preview on Wall</button>
            </div>

            <!-- Payment Options Modal -->
            <div v-if="showPaymentOptions" class="payment-modal-overlay" @click.self="showPaymentOptions = false">
              <div class="payment-modal-content">
                <button class="modal-close" @click="showPaymentOptions = false" aria-label="Close modal">✖</button>
                <h3>Ethiopian Payment Options</h3>

                <div class="payment-methods">
                  <div class="payment-method">
                    <h4>Bank Transfer</h4>
                    <p><strong>Bank:</strong> Commercial Bank of Ethiopia</p>
                    <p><strong>Account Name:</strong> Yishak Art Gallery</p>
                    <p><strong>Account Number:</strong> 1000 2345 6789</p>
                  </div>

                  <div class="payment-method">
                    <h4>TeleBirr</h4>
                    <p><strong>Phone Number:</strong> +251 911 123 456</p>
                    <p><strong>Name:</strong> Yishak Art</p>
                  </div>

                  <div class="payment-method">
                    <h4>CBE Birr</h4>
                    <p><strong>Phone Number:</strong> +251 911 123 456</p>
                    <p><strong>Name:</strong> Yishak Art Gallery</p>
                  </div>
                </div>

                <div class="payment-proof">
                  <h4>Upload Payment Proof</h4>
                  <div class="upload-section">
                    <label for="payment-screenshot" class="upload-label">
                      <i class="fas fa-cloud-upload-alt"></i>
                      <span>Upload Screenshot</span>
                      <input
                        type="file"
                        id="payment-screenshot"
                        accept="image/*"
                        @change="handlePaymentScreenshot"
                        class="file-input"
                      />
                    </label>
                    <div v-if="paymentScreenshot" class="file-preview">
                      <img :src="paymentScreenshotPreview" alt="Payment proof" class="preview-image" />
                      <button @click="removePaymentScreenshot" class="remove-btn">×</button>
                    </div>
                  </div>

                  <div class="transaction-id">
                    <label for="order-id">Order ID:</label>
                    <input
                      type="text"
                      id="order-id"
                      v-model="orderId"
                      placeholder="Your Order ID (auto-filled after placing order)"
                      class="transaction-input"
                    />
                  </div>
                  <div class="transaction-id">
                    <label for="transaction-id">Transaction ID:</label>
                    <input
                      type="text"
                      id="transaction-id"
                      v-model="transactionId"
                      placeholder="Enter your transaction ID"
                      class="transaction-input"
                    />
                  </div>

                  <button class="btn submit-payment" @click="submitPaymentProof">Submit Payment Proof</button>
                </div>
              </div>
            </div>

            <!-- Related artworks placeholder -->
            <div class="related-artworks">
              <h3>Other Artworks in this Collection</h3>
              <p>Coming soon...</p>
            </div>
          </div>
        </div>
      </div>

      <!-- FAQ Modal -->
    <div v-if="showFAQ" class="faq-modal-backdrop" @click.self="toggleFAQ">
      <div class="faq-card">
        <h3>Frequently Asked Questions</h3>


        <!-- Functional Search Bar -->
        <div class="search-container2">
          <div class="search-bar2">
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
    </div>

    <!-- Artwork Preview Modal -->
    <ArtworkPreviewModal
      :show="showPreview"
      :imageUrl="selectedArt?.image"
      :title="selectedArt?.title"
      @close="showPreview = false"
    />
  </template>

<script>
import { Link } from '@inertiajs/vue3'
import { useCart } from '@/composables/useCart'
import ArtworkPreviewModal from '@/components/ArtworkPreviewModal.vue'

export default {
  components: { Link, ArtworkPreviewModal },
  setup() {
    const cart = useCart()
    return { ...cart }
  },
  data() {
    return {
      menuOpen: false,
      modalOpen: false,
      showFAQ: false,
      selectedIndex: null,
      quantity: 1,
      date: '',
      time: '',
      showSearch: false,
      showFilter: false,
      searchQuery: '',
      selectedFilter: '',
      sizes: [
        { name: 'S', priceMultiplier: 0.4 },
        { name: 'M', priceMultiplier: 0.7 },
        { name: 'L', priceMultiplier: 1 },
      ],
      selectedSize: { name: 'L', priceMultiplier: 1 },
      artworks: [],
      category: 'prints-for-fans', // <-- Set the category for this page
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
          answer: 'Items up to 42cm on the long edge (A3 size) are sent flat in an envelope, while anything larger is shipped/sent rolled in a tube.'
        },
        {
          question: 'Are the prints archival?',
          answer: 'My fine art prints are designed to last, and are only printed on archival fine art papers using processes that maintain the details of my work.'
        },
        {
          question: 'What is the policy on returns?',
          answer: 'We cannot accept returns. However if your artwork/print is damaged in transit, or in the very unlikely event that it arrives with a defect, we will replace it.'
        }
      ],
      filteredFAQs: [],
      faqSearchQuery: '',
        showPaymentOptions: false,
        showPreview: false,
      paymentScreenshot: null,
      paymentScreenshotPreview: null,
      transactionId: '',
      orderId: localStorage.getItem('last_order_id') || ''
    };
  },
  computed: {
    selectedArt() {
      return this.selectedIndex !== null ? this.artworks[this.selectedIndex] : {};
    },
    formattedPrice() {
      if (!this.selectedArt.basePrice) return '0.00';
      const total = this.quantity * this.selectedArt.basePrice * this.selectedSize.priceMultiplier;
      return total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    },
    filteredArtworks() {
      let result = this.artworks;
      if (this.searchQuery) {
        result = result.filter(a => a.title.toLowerCase().includes(this.searchQuery.toLowerCase()));
      }
      if (this.selectedFilter === 'available') result = result.filter(a => a.status === 'available');
      if (this.selectedFilter === 'sold') result = result.filter(a => a.status === 'sold');
      if (this.selectedFilter === 'low') result = [...result].sort((a, b) => a.basePrice - b.basePrice);
      if (this.selectedFilter === 'high') result = [...result].sort((a, b) => b.basePrice - a.basePrice);
      return result;
    }
  },
  mounted() {
    this.updateDateTime();
    setInterval(this.updateDateTime, 1000);
    this.filteredFAQs = [...this.faqs];
    this.fetchArtworks(this.category); // Fetch artworks only for this category
  },
  methods: {
    updateDateTime() {
      const now = new Date();
      this.date = now.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
      this.time = now.toLocaleTimeString();
    },
    async fetchArtworks(category) {
      try {
        const res = await fetch('/api/artworks');
        const data = await res.json();
        if (res.ok) {
          this.artworks = (data.artworks || [])
            .filter(a => a.category === category) // <-- Filter by category
            .map(a => {
              let imgPath = a.images && a.images.length ? a.images[0] : null;

              if (imgPath && (imgPath.startsWith('http://') || imgPath.startsWith('https://') || imgPath.startsWith('/storage/'))) {
                // use as-is
              } else if (imgPath) {
                imgPath = `/storage/${imgPath}`;
              } else {
                imgPath = '/images/placeholder.jpg';
              }

              return {
                title: a.title,
                image: imgPath,
                basePrice: Number(a.base_price),
                priceRange: {
                  min: Number(a.min_price ?? a.base_price),
                  max: Number(a.base_price),
                },
                description: a.description || '',
                status: a.status || 'available',
              };
            });
        }
      } catch (e) {
        console.error('Failed to load artworks', e);
      }
    },
    toggleMenu() { this.menuOpen = !this.menuOpen },
    toggleFAQ() {
      this.showFAQ = !this.showFAQ;
      if (!this.showFAQ) {
        this.faqSearchQuery = '';
        this.filteredFAQs = [...this.faqs];
      }
    },
    openModal(index) {
      this.selectedIndex = index;
      this.quantity = 1;
      this.selectedSize = this.sizes.find(s => s.name === 'L');
      this.modalOpen = true;
      this.menuOpen = false;
    },
    closeModal() {
      this.modalOpen = false;
      this.selectedIndex = null;
      this.quantity = 1;
      this.selectedSize = this.sizes.find(s => s.name === 'L');
      this.showPaymentOptions = false;
      this.showPreview = false;
      this.paymentScreenshot = null;
      this.paymentScreenshotPreview = null;
      this.transactionId = '';
    },

    openPreview() {
      this.showPreview = true;
    },
    increaseQuantity() { this.quantity++ },
    decreaseQuantity() { if (this.quantity > 1) this.quantity-- },
    selectSize(size) { this.selectedSize = size },
    addArtworkToCart() {
      const isLoggedIn = localStorage.getItem('user_token') || document.cookie.includes('laravel_session');
      if (!isLoggedIn) {
        this.setPendingItem({
          title: this.selectedArt.title,
          image: this.selectedArt.image,
          basePrice: this.selectedArt.basePrice,
          minPrice: this.selectedArt.priceRange.min,
          selectedSize: this.selectedSize.name,
          quantity: this.quantity,
          category: this.category
        });
        this.closeModal();
        window.location.href = '/?showLogin=true';
        return;
      }
      this.addToCart({
        title: this.selectedArt.title,
        image: this.selectedArt.image,
        basePrice: this.selectedArt.basePrice,
        minPrice: this.selectedArt.priceRange.min,
        selectedSize: this.selectedSize.name,
        quantity: this.quantity,
        category: this.category
      });
      alert(`Added ${this.quantity} of "${this.selectedArt.title}" (${this.selectedSize.name}) to your cart!`);
      this.closeModal();
    },
    toggleSearch() { this.showSearch = !this.showSearch; this.showFilter = false; if (!this.showSearch) this.searchQuery = '' },
    toggleFilter() { this.showFilter = !this.showFilter; this.showSearch = false; if (!this.showFilter) this.selectedFilter = '' },
    clearFilters() { this.selectedFilter = ''; this.showFilter = false },
    filterFAQs() {
      if (!this.faqSearchQuery) { this.filteredFAQs = [...this.faqs]; return; }
      const query = this.faqSearchQuery.toLowerCase();
      this.filteredFAQs = this.faqs.filter(faq =>
        faq.question.toLowerCase().includes(query) || faq.answer.toLowerCase().includes(query)
      );
    },
    handlePaymentScreenshot(event) {
      const file = event.target.files[0];
      if (file) {
        this.paymentScreenshot = file;
        this.paymentScreenshotPreview = URL.createObjectURL(file);
      }
    },
    removePaymentScreenshot() {
      this.paymentScreenshot = null;
      this.paymentScreenshotPreview = null;
    },
    async submitPaymentProof() {
      if (!this.paymentScreenshot) {
        alert('Please upload a payment screenshot');
        return;
      }

      if (!this.transactionId) {
        alert('Please enter your transaction ID');
        return;
      }

      const form = new FormData();
      if (!this.orderId) { alert('Order ID is required.'); return; }
      form.append('order_id', this.orderId);
      form.append('transaction_id', this.transactionId);
      form.append('screenshot', this.paymentScreenshot);

      try {
        const res = await fetch('http://127.0.0.1:8000/api/payment-proofs', {
          method: 'POST',
          body: form,
          credentials: 'include'
        });
        let data = null;
        try { data = await res.json(); } catch (_) { data = null; }
        if (res.ok) {
          alert('Payment proof submitted successfully! We will verify your payment and contact you shortly.');
          this.showPaymentOptions = false;
          this.paymentScreenshot = null;
          this.paymentScreenshotPreview = null;
          this.transactionId = '';
          try { localStorage.setItem('last_order_id', String(data.payment_proof?.order_id || this.orderId)); } catch (_) {}
        } else {
          alert((data && data.message) || 'Failed to submit payment proof');
        }
      } catch (e) {
        console.error('Payment proof upload failed', e);
        alert('An error occurred while submitting your payment proof.');
      }
    }
  }
}
</script>




<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
@import url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css');

.logo-img {
  display: block;
  margin: auto;
  max-width: 150px;
  height: auto;
}

.prints-for-fans {
  padding: 2rem;
  background-color: white;
  color: #222;
  text-align: center;
}

.headline {
  font-family: Arial, sans-serif;
  font-weight: bold;
  font-size: 1.8rem;
  margin-bottom: 2rem;
  color: #333;
}

.artworks {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 1.5rem;
  justify-content: center;
  max-width: 900px;
  margin: 0 auto;
}

.art-card {
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 1rem;
  background-color: #f9f9f9;
  width: 100%;
  max-width: 300px;
  transition: box-shadow 0.3s ease;
  padding: 0 0;
}

.art-card:hover {
  box-shadow: 0 0 12px rgba(0, 0, 0, 0.2);
}

.art-card img {
  width: 100%;
  height: auto;
  border-radius: 4px;
}

.art-card h3 {
  margin: 1rem 0 0.5rem;
  font-weight: normal;
}

.art-card p {
  color: #666;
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

/* Search and Filter Bar */
.search-filter-bar {
  display: flex;
  justify-content: center;
  gap: 1.5rem;
  margin: 1.5rem 0;
  align-items: center;
}

.search-container {
  display: flex;
  align-items: center;
  position: relative;
}

.search-container.active {
  background: #f1f1f1;
  border-radius: 20px;
  padding: 0.5rem 1rem;
}

.search-container i {
  font-size: 1.2rem;
  cursor: pointer;
  color: #333;
}

.search-input {
  border: none;
  background: transparent;
  padding: 0.3rem 0.5rem;
  margin-left: 0.5rem;
  outline: none;
  width: 200px;
}

.filter-container {
  position: relative;
}

.filter-container i {
  font-size: 1.2rem;
  cursor: pointer;
  color: #333;
}

.filter-dropdown {
  position: absolute;
  top: 100%;
  right: 0;
  background: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 1rem;
  width: 250px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  z-index: 100;
  text-align: left;
}

.filter-dropdown select {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  margin-bottom: 0.5rem;
}

.clear-filters {
  background: #f1f1f1;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  cursor: pointer;
  width: 100%;
}

.clear-filters:hover {
  background: #e1e1e1;
}

/* Sidebar styles */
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
/* Mobile view styles */
@media (max-width: 768px) {
  .datetime {
    flex-direction: row;
    gap: 0.5rem;
  }
  .sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 70%;
  height: 100%;
  background: white; /* Changed to solid white */
  color: #222;
  padding: 2rem 1.5rem;
  z-index: 1000;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: 2px 0 10px rgba(0,0,0,0.1); /* Added subtle shadow for depth */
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

/* Modal styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0,0,0,0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 2000;
}

.modal-content {
  background: white;
  border-radius: 8px;
  max-width: 700px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  padding: 2rem;
  position: relative;
  font-family: Arial, sans-serif;
  color: #222;
}

.modal-close {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: transparent;
  border: none;
  font-size: 1.8rem;
  cursor: pointer;
  color: black;
}

.modal-body img.modal-art-image {
  width: 100%;
  max-width: 400px;
  margin-bottom: 1rem;
  border-radius: 6px;
}

.modal-body h2 {
  font-family: Arial, sans-serif;
  font-size: 2rem;
  margin-bottom: 1rem;
}

/* Size selector */
.size-selector {
  margin-bottom: 1.5rem;
}

.size-selector label {
  font-weight: bold;
  margin-right: 1rem;
  font-size: 1.1rem;
}

.sizes {
  display: inline-flex;
  gap: 1rem;
}

.sizes button {
  background: #ddd;
  border: 1px solid #ccc;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  font-weight: bold;
  font-size: 1.2rem;
  cursor: pointer;
  user-select: none;
  color: #333;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.sizes button.selected,
.sizes button:hover {
  background-color: #333;
  color: white;
}

/* Quantity and pricing */
.quantity-pricing {
  margin: 1rem 0 2rem;
  font-size: 1.1rem;
}

.quantity-pricing label {
  font-weight: bold;
  margin-right: 1rem;
}

.quantity-controls {
  display: inline-flex;
  align-items: center;
  gap: 1rem;
  margin-top: 0.5rem;
}

.quantity-controls button {
  font-size: 1.5rem;
  width: 36px;
  height: 36px;
  background-color: #333;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  user-select: none;
  line-height: 1;
}

.quantity-controls button:hover {
  background-color: #555;
}

.quantity-controls span {
  min-width: 30px;
  display: inline-block;
  text-align: center;
  font-size: 1.3rem;
}

/* Price display */
.price {
  margin-top: 0.8rem;
}

/* Purchase buttons */
.purchase-options {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 2rem;
}

.purchase-options .btn {
  flex: 1;
  padding: 0.7rem 1rem;
  font-size: 1rem;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  color: white;
  user-select: none;
  transition: background-color 0.3s ease;
}

.purchase-options .add-cart {
  background-color: #333;
}

.purchase-options .add-cart:hover {
  background-color: #333;
}

.purchase-options .payment-options {
  background-color: #666;
}

.purchase-options .payment-options:hover {
  background-color: #444;
}

/* Related artworks placeholder */
.related-artworks {
  border-top: 1px solid #ccc;
  padding-top: 1rem;
  font-style: italic;
  color: #666;
  font-size: 0.9rem;
}

.fas {
  font-size: 1.2rem;
  cursor: pointer;
  position: static;
  top: 0;
  right: 0;
}

/* Payment Options Modal */
.payment-modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0,0,0,0.7);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 3000;
}

.payment-modal-content {
  background: white;
  border-radius: 12px;
  max-width: 600px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  padding: 2rem;
  position: relative;
  font-family: Arial, sans-serif;
  color: #222;
}

.payment-modal-content h3 {
  text-align: center;
  margin-bottom: 1.5rem;
  color: #333;
}

.payment-methods {
  margin-bottom: 2rem;
}

.payment-method {
  background: #f9f9f9;
  border-radius: 8px;
  padding: 1rem;
  margin-bottom: 1rem;
  border-left: 4px solid #333;
}

.payment-method h4 {
  margin-top: 0;
  color: #333;
}

.payment-method p {
  margin: 0.5rem 0;
}

.payment-proof {
  border-top: 1px solid #ddd;
  padding-top: 1.5rem;
}

.payment-proof h4 {
  margin-bottom: 1rem;
  color: #333;
}

.upload-section {
  margin-bottom: 1.5rem;
}

.upload-label {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: #f1f1f1;
  border: 1px dashed #ccc;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.upload-label:hover {
  background: #e1e1e1;
}

.file-input {
  display: none;
}

.file-preview {
  position: relative;
  margin-top: 1rem;
  display: inline-block;
}

.preview-image {
  max-width: 200px;
  max-height: 200px;
  border-radius: 4px;
  border: 1px solid #ddd;
}

.remove-btn {
  position: absolute;
  top: -10px;
  right: -10px;
  background: #ff4444;
  color: white;
  border: none;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  cursor: pointer;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.transaction-id {
  margin-bottom: 1.5rem;
}

.transaction-id label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: bold;
}

.transaction-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
}

.submit-payment {
  background-color: #333;
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
  width: 100%;
  transition: background-color 0.3s ease;
}

.submit-payment:hover {
  background-color: #555;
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


.search-container2 {
  display: flex;
  margin-bottom: 1rem;

  width: 100%;
}

.search-bar2 {
  display: flex;
  align-items: center;
  border: 1px solid #ddd;
  border-radius: 4px;
  padding: 0.5rem 0.75rem;
  background: white;
  width: 100%; /* Takes full width of parent */
}



.search-icon {
  font-size: 1.2rem;
  color: #888;
  margin-right: 0.5rem;
  margin-left: 0.5rem;
}

.search-input::placeholder {
  color: #aaa;
}

/* FAQ Content Styles */
.faq-content {
  margin-top: 1rem;
}

.faq-item {
  margin-bottom: 1rem;
  text-align: left;
}
.faq-item strong {
  display: block;
  margin-bottom: 0.4rem;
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
.faq-icon:hover {
  background: #ddd;
  justify-content: center;
  align-items: center;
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

.btn.view-preview {
  background: #6c757d;
  color: white;
  border: none;
  padding: 0.8rem 1.5rem;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
  transition: background-color 0.3s;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.btn.view-preview:hover {
  background: #5a6268;
}
</style>
