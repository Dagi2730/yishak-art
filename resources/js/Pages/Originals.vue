<template>
    <div class="prints-for-fans">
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

      <!-- Logo -->
      <div>
        <img src="/images/logo.png" alt="Logo" class="logo-img" />
      </div>

      <div class="datetime">
        <p>{{ date }}<span>  |  </span>{{ time }}</p>
      </div>

      <!-- Search/Filter Bar -->
      <div class="search-filter-bar">
        <div class="search-container" :class="{ active: searchActive }">
          <i class="fas fa-search" @click="toggleSearch"></i>
          <input
            v-if="searchActive"
            v-model="searchQuery"
            @input="applySearch"
            placeholder="Search artworks..."
            class="search-input"
            ref="searchInput"
          />
        </div>
        <div class="filter-container">
          <i class="fas fa-filter" @click="toggleFilter"></i>
          <div v-if="filterOpen" class="filter-dropdown">
            <div class="filter-option">
              <label>Price Range:</label>
              <div class="price-range">
                <input type="number" v-model="priceFilter.min" placeholder="Min" @input="applyFilters">
                <span>to</span>
                <input type="number" v-model="priceFilter.max" placeholder="Max" @input="applyFilters">
              </div>
            </div>
            <div class="filter-option">
              <label>Collection:</label>
              <select v-model="collectionFilter" @change="applyFilters">
                <option value="">All Collections</option>
                <option v-for="section in sections" :key="section.title" :value="section.title">
                  {{ section.title }}
                </option>
              </select>
            </div>
            <button class="clear-filters" @click="clearFilters">Clear Filters</button>
          </div>
        </div>
      </div>

      <!-- Art Sections -->
      <div class="content-container" v-for="(section, sectionIndex) in filteredSections" :key="section.title">
        <div class="headline">{{ section.title }}</div>
        <div class="artworks">
          <div
            class="art-card"
            v-for="(art, index) in visibleArtworks(sectionIndex)"
            :key="index"
            @click="openModal(sectionIndex, index)"
          >
            <img :src="art.image" :alt="art.title" />
            <h3>{{ art.title }}</h3>
            <p v-if="section.title.toLowerCase() !== 'monolithic church series'">
              Price: Br
              {{ art.priceRange.min.toLocaleString() }} - Br
              {{ art.priceRange.max.toLocaleString() }} ETB
            </p>
          </div>
        </div>
        <button
          class="explore-more"
          @click="toggleExplore(sectionIndex)"
          v-if="section.artworks.length > 3"
        >
          {{ expandedSections.includes(sectionIndex) ? 'Show Less' : 'Explore More' }}
        </button>
      </div>

      <!-- Modal -->
      <div v-if="modalOpen" class="modal-overlay" @click.self="closeModal">
        <div class="modal-content">
          <button class="modal-close" @click="closeModal">x</button>
          <div class="modal-body">
            <img
              :src="selectedArt.image"
              :alt="selectedArt.title"
              class="modal-art-image"
            />
            <h2>{{ selectedArt.title }}</h2>

            <!-- Size Selector -->
            <div class="size-selector">
              <label>Sizes Available:</label>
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

            <!-- Quantity & Pricing -->
            <div class="quantity-pricing">
              <label>Quantity:</label>
              <div class="quantity-controls">
                <button @click="decreaseQuantity">−</button>
                <span>{{ quantity }}</span>
                <button @click="increaseQuantity">+</button>
              </div>
              <p
                class="price"
                v-if="sections[selectedSectionIndex]?.title.toLowerCase() !== 'monolithic church series'"
              >
                Total Price:
                <strong>Br{{ formattedPrice }} ETB</strong>
              </p>
            </div>

            <!-- Purchase Options -->
            <div class="purchase-options">
              <!-- Only show Add to Cart for non-Monolithic Church items -->
              <button
                v-if="sections[selectedSectionIndex]?.title.toLowerCase() !== 'monolithic church series'"
                class="btn add-cart"
                @click="addArtworkToCart"
              >
                🛒 Add to Cart
              </button>

              <!-- Show Request Price button for Monolithic Church items -->
              <button
                v-if="sections[selectedSectionIndex]?.title.toLowerCase() === 'monolithic church series'"
                class="btn add-cart"
                @click="toggleRequestSection"
              >
                📩 Request Price
              </button>

              <!-- Preview button for all items -->
              <button class="btn view-preview" @click="openPreview">
                <i class="fas fa-eye"></i> Preview on Wall
              </button>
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

            <!-- Request Price form -->
            <div
              v-if="requestSectionOpen"
              class="request-section"
            >
              <div class="contact-user-fields">
                <label class="field-label">Your Name (optional)</label>
                <input
                  type="text"
                  v-model="userName"
                  placeholder="Enter your name"
                  class="input-field"
                />

                <label class="field-label">Your Email (preferred)</label>
                <input
                  type="email"
                  v-model="userEmail"
                  placeholder="Enter your email address"
                  class="input-field"
                />
              </div>

              <p class="request-intro">
                Select your preferred contact method, then fill your info.
              </p>
              <div class="social-checkboxes">
                <label
                  v-for="(option, idx) in socialOptions"
                  :key="option.name"
                  class="social-option"
                  :class="{ selected: selectedContactIndex === idx }"
                >
                  <input
                    type="radio"
                    name="contactMethod"
                    :value="idx"
                    v-model="selectedContactIndex"
                  />
                  <span class="checkbox-box" :class="{ checked: selectedContactIndex === idx }"></span>
                  <i :class="option.icon"></i>
                </label>
              </div>

              <div v-if="selectedContactIndex !== null" class="contact-inputs">
                <p class="platform-title">{{ socialOptions[selectedContactIndex].name }} details:</p>
                <input
                  v-if="socialOptions[selectedContactIndex].name === 'Email'"
                  type="email"
                  v-model="socialOptions[selectedContactIndex].email"
                  placeholder="Enter your email address"
                  class="input-field"
                  required
                />
                <input
                  v-else
                  type="text"
                  v-model="socialOptions[selectedContactIndex].username"
                  placeholder="Enter your username / handle"
                  class="input-field"
                  required
                />
              </div>

              <div class="request-submit-wrap">
                <button class="btn request-submit" @click="submitRequest">Request Price</button>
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

    <!-- Artwork Preview Modal -->
    <ArtworkPreviewModal
      :show="showPreview"
      :imageUrl="selectedArt?.image"
      :title="selectedArt?.title"
      @close="showPreview = false"
    />
  </template>

  <script>
  import { Link } from '@inertiajs/vue3';
  import { useCart } from '@/composables/useCart';
  import ArtworkPreviewModal from '@/components/ArtworkPreviewModal.vue';

  export default {
    components: { Link, ArtworkPreviewModal },
    setup() {
      const cart = useCart();
      return { ...cart };
    },
    data() {
      return {
        menuOpen: false,
        modalOpen: false,
        showFAQ: false,
        selectedSectionIndex: null,
        selectedIndex: null,
        quantity: 1,
        requestSectionOpen: false,
        showPaymentOptions: false,
        showPreview: false,
        selectedContactIndex: null,
        paymentScreenshot: null,
        paymentScreenshotPreview: null,
        transactionId: '',
        orderId: localStorage.getItem('last_order_id') || '',

        // User info for price request
        userName: '',
        userEmail: '',
        notes: '',
        requestedPrice: null, // for price request

        // Search functionality
        searchActive: false,
        searchQuery: '',

        // Filter functionality
        filterOpen: false,
        priceFilter: { min: null, max: null },
        collectionFilter: '',

        sizes: [
          { name: 'S', priceMultiplier: 0.4 },
          { name: 'M', priceMultiplier: 0.7 },
          { name: 'L', priceMultiplier: 1 },
        ],
        selectedSize: { name: 'L', priceMultiplier: 1 },
        expandedSections: [],
        sections: [
          { title: 'Live sketches of strangers', artworks: [] },
          { title: 'Live sketches of buildings or monuments', artworks: [] },
          { title: 'Monolithic church series', artworks: [] },
        ],
        originalSections: [],

        socialOptions: [
          { name: 'Email', icon: 'bi bi-envelope-fill', username: '', email: '' },
          { name: 'WhatsApp', icon: 'bi bi-whatsapp', username: '', email: '' },
          { name: 'Telegram', icon: 'bi bi-telegram', username: '', email: '' },
          { name: 'Instagram', icon: 'bi bi-instagram', username: '', email: '' },
        ],

        date: '',
        time: '',

        faqs: [
          { question: 'Can I contact you directly about the artwork I want?', answer: 'Yes, you can directly contact me through one of the contact addresses listed below in the website.' },
          { question: 'Do you ship your works globally?', answer: 'Yes I do, via DHL or other options. And depending on your location you will cover the shipping cost.' },
          { question: 'How am I able to receive the artwork/print after I make the payment?', answer: 'After you finish the payment process we will ask you to give us your contact information, & we will let you know that through the address you gave us.' },
          { question: 'What are the dispatch policies?', answer: 'Items up to 42cm on the long edge (A3 size) are sent flat in an envelope, while anything larger is shipped/sent rolled in a tube. This policy helps ensure that items are shipped in the most appropriate and safe manner based on their size and destination.' },
          { question: 'Are the prints archival?', answer: 'My fine art prints are designed to last, and are only printed on archival fine art papers using processes that maintain the details of my work. The print holds the highest details that are contained in the image. So you will not be disappointed.' },
          { question: 'What is the policy on returns?', answer: 'We cannot accept returns. However if your artwork/print is damaged in transit, or in the very unlikely event that it arrives with a defect, we will replace it.' }
        ],
        filteredFAQs: [],
        faqSearchQuery: '',
      };
    },

    computed: {
      selectedArt() {
        if (this.selectedSectionIndex === null || this.selectedIndex === null) return {};
        return this.sections[this.selectedSectionIndex].artworks[this.selectedIndex];
      },

      formattedPrice() {
        if (!this.selectedArt.basePrice) return '0.00';
        const total = this.quantity * this.selectedArt.basePrice * this.selectedSize.priceMultiplier;
        return total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      },

      filteredSections() {
        if (!this.searchQuery && !this.priceFilter.min && !this.priceFilter.max && !this.collectionFilter) {
          return this.sections;
        }

        return this.sections.map(section => {
          const filteredArtworks = section.artworks.filter(art => {
            const matchesSearch = !this.searchQuery || art.title.toLowerCase().includes(this.searchQuery.toLowerCase());
            const matchesPrice = (!this.priceFilter.min || art.priceRange.min >= this.priceFilter.min) &&
                                 (!this.priceFilter.max || art.priceRange.max <= this.priceFilter.max);
            return matchesSearch && matchesPrice;
          });

          const matchesCollection = !this.collectionFilter || section.title === this.collectionFilter;
          if (matchesCollection && filteredArtworks.length > 0) {
            return { ...section, artworks: filteredArtworks };
          }
          return null;
        }).filter(section => section !== null);
      }
    },

    methods: {
      async fetchArtworks() {
        try {
          const response = await fetch('/api/artworks');
          const data = await response.json();
          if (response.ok) {
            const originalsArtworks = data.artworks.filter(a => a.category === 'originals');

            this.sections.forEach(section => {
              let subcategoryValue = '';
              switch (section.title) {
                case 'Live sketches of strangers': subcategoryValue = 'live-sketches-strangers'; break;
                case 'Live sketches of buildings or monuments': subcategoryValue = 'live-sketches-buildings'; break;
                case 'Monolithic church series': subcategoryValue = 'monolithic-church-series'; break;
              }

              section.artworks = originalsArtworks.filter(a => a.subcategory === subcategoryValue)
                .map(a => ({
                  title: a.title,
                  image: a.images && a.images.length > 0
                    ? ((a.images[0].startsWith('http') || a.images[0].startsWith('/storage/')) ? a.images[0] : `/storage/${a.images[0]}`)
                    : '/images/placeholder.jpg',
                  priceRange: { min: a.min_price || a.base_price, max: a.base_price },
                  basePrice: a.base_price,
                  description: a.description || '',
                  sizes: a.sizes || []
                }));
            });

            this.originalSections = JSON.parse(JSON.stringify(this.sections));
          } else {
            console.error('Failed to fetch artworks:', data.message);
          }
        } catch (err) {
          console.error('Error fetching artworks:', err);
        }
      },

      toggleMenu() { this.menuOpen = !this.menuOpen; },

      toggleFAQ() {
        this.showFAQ = !this.showFAQ;
        if (!this.showFAQ) { this.faqSearchQuery = ''; this.filteredFAQs = [...this.faqs]; }
      },

      filterFAQs() {
        if (!this.faqSearchQuery) { this.filteredFAQs = [...this.faqs]; return; }
        const q = this.faqSearchQuery.toLowerCase();
        this.filteredFAQs = this.faqs.filter(f => f.question.toLowerCase().includes(q) || f.answer.toLowerCase().includes(q));
      },

      toggleExplore(sectionIndex) {
        this.expandedSections = this.expandedSections.includes(sectionIndex)
          ? this.expandedSections.filter(i => i !== sectionIndex)
          : [...this.expandedSections, sectionIndex];
      },

      visibleArtworks(sectionIndex) {
        const section = this.filteredSections[sectionIndex];
        return this.expandedSections.includes(sectionIndex) ? section.artworks : section.artworks.slice(0, 3);
      },

      openModal(sectionIndex, index) {
        this.selectedSectionIndex = sectionIndex;
        this.selectedIndex = index;
        this.quantity = 1;
        this.selectedSize = this.sizes.find(s => s.name === 'L');
        this.modalOpen = true;
        this.menuOpen = false;
        this.requestSectionOpen = false;
        this.showPaymentOptions = false;
        this.selectedContactIndex = null;
        this.socialOptions.forEach(o => { o.username = ''; o.email = ''; });
        this.userName = '';
        this.userEmail = '';
        this.notes = '';
        this.requestedPrice = null;
        this.paymentScreenshot = null;
        this.paymentScreenshotPreview = null;
        this.transactionId = '';
      },

      closeModal() {
        this.modalOpen = false;
        this.selectedSectionIndex = null;
        this.selectedIndex = null;
        this.quantity = 1;
        this.selectedSize = this.sizes.find(s => s.name === 'L');
        this.requestSectionOpen = false;
        this.showPaymentOptions = false;
        this.showPreview = false;
        this.selectedContactIndex = null;
        this.socialOptions.forEach(o => { o.username = ''; o.email = ''; });
        this.userName = '';
        this.userEmail = '';
        this.notes = '';
        this.requestedPrice = null;
        this.paymentScreenshot = null;
        this.paymentScreenshotPreview = null;
        this.transactionId = '';
      },

      openPreview() {
        this.showPreview = true;
      },

      increaseQuantity() { this.quantity++; },
      decreaseQuantity() { if (this.quantity > 1) this.quantity--; },
      selectSize(size) { this.selectedSize = size; },

      toggleRequestSection() {
        this.requestSectionOpen = !this.requestSectionOpen;
        if (!this.requestSectionOpen) {
          this.selectedContactIndex = null;
          this.socialOptions.forEach(o => { o.username = ''; o.email = ''; });
        }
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
      },

      async submitRequest() {
        try {
          const contact = this.buildContactInfo();
          const derivedName = this.userName || contact.email || (this.selectedContactIndex !== null
            ? (this.socialOptions[this.selectedContactIndex].username || this.socialOptions[this.selectedContactIndex].email || 'Guest User')
            : 'Guest User');
          const derivedEmail = this.userEmail || contact.email || localStorage.getItem('user_email') || 'guest@example.com';

          const res = await fetch("http://127.0.0.1:8000/api/orders", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({
              items: [
                {
                  title: this.selectedArt.title,
                  quantity: this.quantity,
                  selectedSize: this.selectedSize.name,
                  basePrice: null,
                  minPrice: null
                }
              ],
              user_name: derivedName,
              user_email: derivedEmail,
              contact_info: contact,
              notes: this.notes || "",
            }),
          });

          let data = null;
          try { data = await res.json(); } catch (_) { data = null; }
          if (!res.ok) throw new Error((data && data.message) || "Failed to submit request");

          alert(data.message);
          this.closeModal();
        } catch (err) {
          console.error("Error submitting price request:", err);
          alert(err?.message || "There was an error submitting your request. Please try again later.");
        }
      },

      buildContactInfo() {
        const info = {}
        this.socialOptions.forEach(opt => {
          if (opt.name === 'Email' && opt.email) info.email = opt.email
          if (opt.name === 'WhatsApp' && opt.username) info.whatsapp = opt.username
          if (opt.name === 'Telegram' && opt.username) info.telegram = opt.username
          if (opt.name === 'Instagram' && opt.username) info.instagram = opt.username
        })
        return info
      },

      addArtworkToCart() {
        const art = this.selectedArt;
        if (!art) return;
        const isLoggedIn = localStorage.getItem('user_token') || document.cookie.includes('laravel_session');
        if (!isLoggedIn) {
          this.setPendingItem({
            title: art.title,
            image: art.image,
            basePrice: art.basePrice,
            minPrice: art.priceRange.min,
            selectedSize: this.selectedSize.name,
            quantity: this.quantity,
            category: 'originals',
            subcategory: this.sections[this.selectedSectionIndex]?.title.toLowerCase().replace(/\s+/g, '-')
          });
          this.closeModal();
          window.location.href = '/?showLogin=true';
          return;
        }
        this.addToCart({
          title: art.title,
          image: art.image,
          basePrice: art.basePrice,
          minPrice: art.priceRange.min,
          selectedSize: this.selectedSize.name,
          quantity: this.quantity,
          category: 'originals',
          subcategory: this.sections[this.selectedSectionIndex]?.title.toLowerCase().replace(/\s+/g, '-')
        });
        alert(`Added ${this.quantity} of "${art.title}" (${this.selectedSize.name}) to your cart!`);
        this.closeModal();
      },

      updateDateTime() {
        const now = new Date();
        this.date = now.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        this.time = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
      },

      toggleSearch() { this.searchActive = !this.searchActive; if (!this.searchActive) this.searchQuery = ''; },
      applySearch() { this.filterOpen = false; },
      toggleFilter() { this.filterOpen = !this.filterOpen; this.searchActive = false; },
      applyFilters() {},
      clearFilters() { this.priceFilter = { min: null, max: null }; this.collectionFilter = ''; this.filterOpen = false; }

    },

    mounted() {
      this.originalSections = JSON.parse(JSON.stringify(this.sections));
      this.updateDateTime();
      setInterval(this.updateDateTime, 1000);
      this.filteredFAQs = [...this.faqs];
      this.fetchArtworks();
    }
  };
  </script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
@import url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css');

/* Logo */
.logo-img {
  display: block;
  margin: auto;
  max-width: 150px;
  height: auto;
}

/* Main container */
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

/* Artworks grid */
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
  padding: 0;
  background-color: #f9f9f9;
  width: 100%;
  max-width: 300px;
  transition: box-shadow 0.3s ease;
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
  margin: 0;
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

.filter-option {
  margin-bottom: 1rem;
}

.filter-option label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: bold;
}

.price-range {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.price-range input {
  width: 70px;
  padding: 0.3rem;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.filter-option select {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.clear-filters {
  background: #f1f1f1;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  cursor: pointer;
  margin-top: 0.5rem;
  width: 100%;
}

.clear-filters:hover {
  background: extreme;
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
  background: rgba(255, 248, 248, 0.9);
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

/* Modal styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0,0,0,0.7);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 2000;
}

.modal-content {
  background: white;
  border-radius: 8px;
  max-width: 800px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  padding: 2rem;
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

.modal-body {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2rem;
  text-align: left;
}

.modal-art-image {
  width: 100%;
  max-width: 400px;
  height: auto;
  border-radius: 6px;
  grid-column: 1;
  grid-row: 1 / span 5;
}

.modal-body h2 {
  font-family: Arial, sans-serif;
  font-size: 2rem;
  margin-bottom: 1rem;
  grid-column: 2;
  margin-top: 0;
}

/* Size selector */
.size-selector {
  margin-bottom: 1.5rem;
  grid-column: 2;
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
  extreme-color: #333;
  color: white;
}

/* Quantity and pricing */
.quantity-pricing {
  margin: 1rem 0 2rem;
  font-size: 1.1rem;
  grid-column: 2;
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
  user-select: extreme;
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
  font-size: 1.2rem;
}

/* Purchase buttons */
.purchase-options {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 2rem;
  grid-column: 2;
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
  background-color: #555;
}

.purchase-options .payment-options {
  background-color: #666;
}

.purchase-options .payment-options:hover {
  background-color: #444;
}

.purchase-options .request-price {
  background-color: #0066cc;
}

.purchase-options .request-price:hover {
  background-color: #004c99;
}

/* Request Price Section */
.request-section {
  grid-column: 2;
  margin-top: 1rem;
  padding: 1rem;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.request-intro {
  margin-bottom: 1rem;
}

.social-checkboxes {
  display: flex;
  gap: 1rem;
  margin-bottom: 1rem;
}

.social-option {
  display: flex;
  flex-direction: column;
  align-items: center;
  cursor: pointer;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  transition: all 0.3s;
}

.social-option.selected {
  border-color: #2196F3;
  background-color: #f0f8ff;
}

.social-option i {
  font-size: 1.5rem;
  margin-bottom: 0.5rem;
}

.checkbox-box {
  width: 16px;
  height: 16px;
  border: 1px solid #ddd;
  border-radius: 3px;
  display: inline-block;
  position: relative;
  margin-right: 0.5rem;
}








/* Request section */
.request-section {
  margin-top: 1.25rem;
  text-align: center;
  padding-top: 1rem;
  border-top: 1px solid #eee;
}

.request-intro {
  margin-bottom: 0.75rem;
  color: #444;
  font-size: 0.95rem;
}

/* Social contact options container */
.social-checkboxes {
  display: flex;
  justify-content: center;
  gap: 1.5rem;
  margin-bottom: 1rem;
  user-select: none;
}

.social-option {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
  user-select: none;
}

.social-option i {
  font-size: 1.8rem;
  color: #000;
  pointer-events: none;
}

/* Hide native radio inputs */
.social-option input[type="radio"] {
  display: none;
}

/* Custom radio circle before the icon */
.checkbox-box {
  width: 20px;
  height: 20px;
  border: 2px solid #666;
  border-radius: 50%;
  position: relative;
  transition: border-color 0.2s ease;
}

/* Inner filled circle when checked */
.checkbox-box.checked::after {
  content: "";
  width: 15px;
  height: 15px;
  background-color: #000;
  border-radius: 50%;
  position: absolute;
  top: 3px;
  left: 3px;
}

/* Border color change on selected */
.social-option.selected .checkbox-box {
  border-color: #000;
}

/* Input fields centered */
.contact-inputs {
  margin: 0.6rem 0 1rem 0;
  max-width: 320px;
  margin-left: auto;
  margin-right: auto;
  text-align: left;
}

.platform-title {
  margin: 0 0 0.4rem;
  font-weight: 700;
  text-align: center;
  font-size: 1.1rem;
}

.input-field {
  display: block;
  width: 100%;
  padding: 0.6rem 0.75rem;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 1rem;
  box-sizing: border-box;
}

/* Request Price submit button aligned right */
.request-submit-wrap {
  margin-top: 0.75rem;
  text-align: right;
}

.btn.request-submit {
  background: #000;
  color: #fff;
  border: none;
  padding: 0.65rem 1.25rem;
  font-weight: 700;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.btn.request-submit:hover {
  background: #222;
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
  border: 1px extreme #ddd;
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
  max-width: extreme0px;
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
  width: 100%;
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
  margin: 1rem auto;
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
  transition: color 0.3s ease;
  font-size: 1.2rem;
}

.faq-link:hover {
  color: #333;
  text-decoration: underline;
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

/* Related artworks */
.related-artworks {
  grid-column: 1 / span 2;
  margin-top: 2rem;
  padding-top: 1rem;
  border-top: 1px solid #ddd;
  font-style: italic;
  color: #666;
  font-size: 0.9rem;
}

/* Explore More button */
.explore-more {
  margin-top: 1.5rem;
  padding: 0.8rem 1.5rem;
  background-color: #333;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
  transition: background-color 0.3s;
}

.explore-more:hover {
  background-color: #555;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .datetime {
    flex-direction: row;
    gap: 0.5rem;
  }

  .sidebar {
    width: 70%;
    background: white;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
  }

  .modal-body {
    grid-template-columns: 1fr;
  }

  .modal-art-image {
    grid-column: 1;
    grid-row: 1;
  }

  .modal-body h2,
  .size-selector,
  .quantity-pricing,
  .purchase-options,
  .request-section {
    grid-column: 1;
  }

  .payment-methods {
    grid-template-columns: 1fr;
  }

  .artworks {
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
  }

  .art-card {
    max-width: none;
    width: 100%;
  }

  .footer-columns {
    grid-template-columns: 1fr;
  }

  .search-filter-bar {
    flex-direction: row;
    gap: 1rem;
    justify-content: center;
  }

  .search-container,
  .filter-container {
    flex: 0 0 auto;
  }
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
