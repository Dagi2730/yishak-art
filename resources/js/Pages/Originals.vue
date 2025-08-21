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
          <p v-if="section.title.toLowerCase() !== 'monolithic churche series'">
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
              v-if="sections[selectedSectionIndex]?.title.toLowerCase() !== 'monolithic churche series'"
            >
              Total Price:
              <strong>Br{{ formattedPrice }} ETB</strong>
            </p>
          </div>

          <!-- Purchase Options -->
          <div class="purchase-options">
            <button class="btn add-cart" @click="addToCart">🛒 Add to Cart</button>

            <template v-if="sections[selectedSectionIndex]?.title.toLowerCase() === 'monolithic churche series'">
              <button class="btn add-cart" @click="toggleRequestSection">
                📩 Request Price
              </button>
            </template>

            <template v-else>
              <button class="btn apple-pay">🍏 Buy with Apple Pay</button>
              <button class="btn more-payments">More Payment Options</button>
            </template>
          </div>

          <!-- Request Price form -->
          <div
            v-if="requestSectionOpen && sections[selectedSectionIndex]?.title.toLowerCase() === 'monolithic churche series'"
            class="request-section"
          >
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
              />
              <input
                v-else
                type="text"
                v-model="socialOptions[selectedContactIndex].username"
                placeholder="Enter your username / handle"
                class="input-field"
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
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3';
export default {
  components: { Link },
  data() {
    return {
      menuOpen: false,
      modalOpen: false,
      showFAQ: false,
      selectedSectionIndex: null,
      selectedIndex: null,
      quantity: 1,
      requestSectionOpen: false,
      selectedContactIndex: null,

      // Search functionality
      searchActive: false,
      searchQuery: '',

      // Filter functionality
      filterOpen: false,
      priceFilter: {
        min: null,
        max: null
      },
      collectionFilter: '',

      sizes: [
        { name: 'S', priceMultiplier: 0.4 },
        { name: 'M', priceMultiplier: 0.7 },
        { name: 'L', priceMultiplier: 1 },
      ],
      selectedSize: { name: 'L', priceMultiplier: 1 },
      expandedSections: [],
      sections: [
        {
          title: 'Live sketches of strangers',
          artworks: Array(4).fill(0).map((_, i) => ({
            title: `Portrait ${i + 1}`,
            image: '/images/placeholder.jpg',
            priceRange: { min: 50000, max: 134384 },
            basePrice: 134384,
          })),
        },
        {
          title: 'Live sketches of bulidings or monuments',
          artworks: Array(4).fill(0).map((_, i) => ({
            title: `Landscape ${i + 1}`,
            image: '/images/placeholder.jpg',
            priceRange: { min: 50000, max: 134384 },
            basePrice: 134384,
          })),
        },
        {
          title: 'monolithic churche series',
          artworks: Array(4).fill(0).map((_, i) => ({
            title: `Church Art ${i + 1}`,
            image: '/images/placeholder.jpg',
            priceRange: { min: 50000, max: 134384 },
            basePrice: 134384,
          })),
        },
      ],
      originalSections: [], // We'll store the original data here for resetting filters

      socialOptions: [
        { name: 'Email', icon: 'bi bi-envelope-fill', username: '', email: '' },
        { name: 'WhatsApp', icon: 'bi bi-whatsapp', username: '', email: '' },
        { name: 'Telegram', icon: 'bi bi-telegram', username: '', email: '' },
        { name: 'Instagram', icon: 'bi bi-instagram', username: '', email: '' }
      ],

      date: '',
      time: '',

      // FAQ data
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
      return total.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
    },

    // Filtered sections based on search and filter criteria
    filteredSections() {
      if (!this.searchQuery && !this.priceFilter.min && !this.priceFilter.max && !this.collectionFilter) {
        return this.sections;
      }

      return this.sections.map(section => {
        // Filter artworks based on search and price range
        const filteredArtworks = section.artworks.filter(art => {
          // Search by title
          const matchesSearch = !this.searchQuery ||
            art.title.toLowerCase().includes(this.searchQuery.toLowerCase());

          // Filter by price range
          const matchesPrice = (!this.priceFilter.min || art.priceRange.min >= this.priceFilter.min) &&
                             (!this.priceFilter.max || art.priceRange.max <= this.priceFilter.max);

          return matchesSearch && matchesPrice;
        });

        // Filter by collection if specified
        const matchesCollection = !this.collectionFilter ||
          section.title === this.collectionFilter;

        // Only include section if it has matching artworks and matches collection filter
        if (matchesCollection && filteredArtworks.length > 0) {
          return {
            ...section,
            artworks: filteredArtworks
          };
        }
        return null;
      }).filter(section => section !== null);
    }
  },

  methods: {
    toggleMenu() {
      this.menuOpen = !this.menuOpen;
    },
    
    toggleFAQ() {
      this.showFAQ = !this.showFAQ;
      if (!this.showFAQ) {
        this.faqSearchQuery = '';
        this.filteredFAQs = [...this.faqs];
      }
    },
    
    filterFAQs() {
      if (!this.faqSearchQuery) {
        this.filteredFAQs = [...this.faqs];
        return;
      }
      
      const query = this.faqSearchQuery.toLowerCase();
      this.filteredFAQs = this.faqs.filter(faq => 
        faq.question.toLowerCase().includes(query) || 
        faq.answer.toLowerCase().includes(query)
      );
    },

    toggleExplore(sectionIndex) {
      if (this.expandedSections.includes(sectionIndex)) {
        this.expandedSections = this.expandedSections.filter((i) => i !== sectionIndex);
      } else {
        this.expandedSections.push(sectionIndex);
      }
    },

    visibleArtworks(sectionIndex) {
      const section = this.filteredSections[sectionIndex];
      return this.expandedSections.includes(sectionIndex)
        ? section.artworks
        : section.artworks.slice(0, 3);
    },

    openModal(sectionIndex, index) {
      this.selectedSectionIndex = sectionIndex;
      this.selectedIndex = index;
      this.quantity = 1;
      this.selectedSize = this.sizes.find((s) => s.name === 'L');
      this.modalOpen = true;
      this.menuOpen = false;
      this.requestSectionOpen = false;
      this.selectedContactIndex = null;
      this.socialOptions.forEach(o => {
        o.username = '';
        o.email = '';
      });
    },

    closeModal() {
      this.modalOpen = false;
      this.selectedSectionIndex = null;
      this.selectedIndex = null;
      this.quantity = 1;
      this.selectedSize = this.sizes.find((s) => s.name === 'L');
      this.requestSectionOpen = false;
      this.selectedContactIndex = null;
      this.socialOptions.forEach(o => {
        o.username = '';
        o.email = '';
      });
    },

    increaseQuantity() {
      this.quantity++;
    },

    decreaseQuantity() {
      if (this.quantity > 1) this.quantity--;
    },

    selectSize(size) {
      this.selectedSize = size;
    },

    toggleRequestSection() {
      this.requestSectionOpen = !this.requestSectionOpen;
      if (!this.requestSectionOpen) {
        this.selectedContactIndex = null;
        this.socialOptions.forEach(o => {
          o.username = '';
          o.email = '';
        });
      }
    },

    addToCart() {
      console.log('Added to cart:', {
        artwork: this.selectedArt,
        quantity: this.quantity,
        size: this.selectedSize,
      });
      this.closeModal();
    },
    

    updateDateTime() {
      const now = new Date();
      this.date = now.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      });
      this.time = now.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
      });
    },

    submitRequest() {
      if (this.selectedContactIndex === null) {
        alert('Please select a contact method.');
        return;
      }
      const selected = this.socialOptions[this.selectedContactIndex];

      if (selected.name === 'Email' && !selected.email) {
        alert('Please enter your email address.');
        return;
      }
      if (selected.name !== 'Email' && !selected.username) {
        alert(`Please enter your ${selected.name} username or handle.`);
        return;
      }

      const payload = {
        artwork: (this.selectedArt && this.selectedArt.title) || null,
        platform: {
          name: selected.name,
          username: selected.username,
          email: selected.email,
        },
      };

      console.log('Request Price payload:', payload);

      this.socialOptions.forEach(o => {
        o.username = '';
        o.email = '';
      });
      this.selectedContactIndex = null;
      this.requestSectionOpen = false;

      alert('Your request has been sent. Thank you!');
    },

    // Search methods
    toggleSearch() {
      this.searchActive = !this.searchActive;
      if (this.searchActive) {
        this.$nextTick(() => {
          this.$refs.searchInput.focus();
        });
      } else {
        this.searchQuery = '';
        this.applySearch();
      }
    },

    applySearch() {
      // The filteredSections computed property will automatically update
      this.filterOpen = false;
    },

    // Filter methods
    toggleFilter() {
      this.filterOpen = !this.filterOpen;
      this.searchActive = false;
    },

    applyFilters() {
      // The filteredSections computed property will automatically update
    },

    clearFilters() {
      this.priceFilter = { min: null, max: null };
      this.collectionFilter = '';
      this.filterOpen = false;
    }
  },

  mounted() {
    // Store original sections data for resetting filters
    this.originalSections = JSON.parse(JSON.stringify(this.sections));
    this.updateDateTime();
    setInterval(this.updateDateTime, 1000);
    this.filteredFAQs = [...this.faqs];
  }
};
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

.purchase-options .request-price {
  background-color: #0066cc;
}
.purchase-options .request-price:hover {
  background-color: #004c99;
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
/* Footer styles */
.footer {
  background: rgb(218, 217, 217);
  color: #fff;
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
  color: #fff;
  text-decoration: none;
}
.footer-col li a:hover {
  text-decoration: underline;
}
.footer-col p {
  margin: 0.4rem 0;
}
.footer-col .social-icons a {
  color: #fff;
  margin-right: 1rem;
  font-size: 1.4rem;
  transition: color 0.3s ease;
}
.footer-col .social-icons a:hover {
  color: #666;
}
.footer-bottom {
  border-top: 1px solid #fff;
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
  font-weight: normal;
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

.explore-more {
  display: inline-block;
  margin-top: 1rem;
  padding: 0.5rem 1rem;
  background: none;
  color: #333;
  border: none;
  cursor: pointer;
  font-size: 1rem;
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

.purchase-options .apple-pay {
  background-color: #000;
}

.purchase-options .apple-pay:hover {
  background-color: #333;
}

.purchase-options .more-payments {
  background-color: #666;
}

.purchase-options .more-payments:hover {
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

/* FAQ Icon */
.footer-columns .footer-col .faq-icon {
  display: flex;
  flex-direction: column;
  align-items: center; /* Centers both text and icon */
  text-align: center;
}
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
.footer-columns .footer-col .faq-icon {
  display: flex;
  flex-direction: column;
  align-items: center; /* Centers both text and icon */
  text-align: center;
}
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
</style>
