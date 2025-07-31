<template>
  <div class="prints-for-fans">
    <!-- Sidebar -->
    <div v-if="menuOpen" class="sidebar">
      <div class="close" @click="toggleMenu">✖️</div>
      <div class="sidebar-header">
        <img src="/images/logo.png" alt="Logo" class="logo-img" />
      </div>
      <ul class="sidebar-menu">
        <li><Link href="/">Home</Link></li>
        <li><Link href="/prints-for-fans">Prints For Fans</Link></li>
        <li><Link href="/limited-editions">Limited Editions</Link></li>
        <li><Link href="/originals">Originals</Link></li>
        <li><Link href="/about">About</Link></li>
        <li><Link href="/contact">Contact</Link></li>
      </ul>
      <div class="sidebar-footer">
        <button>Log In</button>
      </div>
    </div>

    <!-- Header -->
    <header class="header">
      <div class="hamburger" @click="toggleMenu">☰</div>
    </header>

    <!-- Logo -->
    <div>
      <img src="/images/logo.png" alt="Logo" class="logo-img" />
    </div>

    <!-- Search/Filter Bar -->
    <div class="search-filter-bar">
      <i class="fas fa-search"></i>
      <i class="fas fa-filter"></i>
    </div>

    <!-- Art Sections -->
    <div
      class="content-container"
      v-for="(section, sectionIndex) in sections"
      :key="section.title"
    >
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
          <p>
            Price: Br
            {{ art.priceRange.min.toLocaleString() }} - Br
            {{ art.priceRange.max.toLocaleString() }} ETB
          </p>
        </div>
      </div>
      <button class="explore-more" @click="toggleExplore(sectionIndex)">
        {{ expandedSections.includes(sectionIndex) ? 'Show Less' : 'Explore More' }}
      </button>
    </div>

    <!-- Modal -->
    <div v-if="modalOpen" class="modal-overlay" @click.self="closeModal">
      <div class="modal-content">
        <button class="modal-close" @click="closeModal">✖️</button>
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
            <p class="price">
              Total Price:
              <strong>Br{{ formattedPrice }} ETB</strong>
            </p>
          </div>

          <!-- Purchase Options -->
          <div class="purchase-options">
            <button class="btn add-cart" @click="addToCart">🛒 Add to Cart</button>
            <button class="btn apple-pay">🍏 Buy with Apple Pay</button>
            <button class="btn more-payments">More Payment Options</button>
          </div>

          <!-- Related artworks placeholder -->
          <div class="related-artworks">
            <h3>Other Artworks in this Collection</h3>
            <p>Coming soon...</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
      <div class="footer-columns">
        <div class="footer-col">
          <h4>Yishak Art Gallery</h4>
          <p>Addis Ababa, Ethiopia</p>
          <p>Artist & Creative Studio</p>
        </div>
        <div class="footer-col">
          <h4>Explore</h4>
          <ul>
            <li><Link href="/">Home</Link></li>
            <li><Link href="/prints-for-fans">Prints For Fans</Link></li>
            <li><Link href="/limited-editions">Limited Editions</Link></li>
            <li><Link href="/originals">Originals</Link></li>
            <li><Link href="/about">About</Link></li>
            <li><Link href="/contact">Contact</Link></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Contact</h4>
          <p>Email: contact@yishakart.com</p>
          <div class="social-icons">
            <a href="https://instagram.com/yishak_art" target="_blank"
              ><i class="fab fa-instagram"></i
            ></a>
            <a href="https://tiktok.com/@yishak_art" target="_blank"
              ><i class="fab fa-tiktok"></i
            ></a>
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
      selectedSectionIndex: null,
      selectedIndex: null,
      quantity: 1,
      sizes: [
        { name: 'S', priceMultiplier: 0.4 },
        { name: 'M', priceMultiplier: 0.7 },
        { name: 'L', priceMultiplier: 1 },
      ],
      selectedSize: { name: 'L', priceMultiplier: 1 },
      expandedSections: [],
      sections: [
        {
          title: 'Live Sketches of Strangers',
          artworks: Array(4)
            .fill(0)
            .map((_, i) => ({
              title: `Stranger ${i + 1}`,
              image: '/images/placeholder.jpg',
              priceRange: { min: 50000, max: 134384 },
              basePrice: 134384,
            })),
        },
        {
          title: 'Live Sketches of Buildings or Monuments',
          artworks: Array(4)
            .fill(0)
            .map((_, i) => ({
              title: `Building ${i + 1}`,
              image: '/images/placeholder.jpg',
              priceRange: { min: 50000, max: 134384 },
              basePrice: 134384,
            })),
        },
        {
          title: 'Monolithic Church Series',
          artworks: Array(4)
            .fill(0)
            .map((_, i) => ({
              title: `Church ${i + 1}`,
              image: '/images/placeholder.jpg',
              priceRange: { min: 50000, max: 134384 },
              basePrice: 134384,
            })),
        },
      ],
    };
  },
  computed: {
    selectedArt() {
      if (
        this.selectedSectionIndex === null ||
        this.selectedIndex === null
      )
        return {};
      return this.sections[this.selectedSectionIndex].artworks[
        this.selectedIndex
      ];
    },
    formattedPrice() {
      if (!this.selectedArt.basePrice) return '0.00';
      const total =
        this.quantity *
        this.selectedArt.basePrice *
        this.selectedSize.priceMultiplier;
      return total.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
    },
  },
  methods: {
    toggleMenu() {
      this.menuOpen = !this.menuOpen;
    },
    toggleExplore(sectionIndex) {
      if (this.expandedSections.includes(sectionIndex)) {
        this.expandedSections = this.expandedSections.filter(
          (i) => i !== sectionIndex
        );
      } else {
        this.expandedSections.push(sectionIndex);
      }
    },
    visibleArtworks(sectionIndex) {
      const section = this.sections[sectionIndex];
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
    },
    closeModal() {
      this.modalOpen = false;
      this.selectedSectionIndex = null;
      this.selectedIndex = null;
      this.quantity = 1;
      this.selectedSize = this.sizes.find((s) => s.name === 'L');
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
    addToCart() {
      alert(
        `Added ${this.quantity} of "${this.selectedArt.title}" (${this.selectedSize.name}) to your cart!`
      );
      this.closeModal();
    },
  },
};
</script>

<style scoped>
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

body,
.prints-for-fans {
  background-color: #fff;
  color: #000;
  font-family: sans-serif;
}

.logo-img {
  display: block;
  margin: 0rem auto;
  max-width: 150px;
}

.header {
  display: flex;
  justify-content: flex-start;
  padding: 1rem;
  background-color: #fff;
}
.hamburger {
  font-size: 2rem;
  cursor: pointer;
  padding: 0.5rem 1rem;
  background-color: transparent;
  border: none;
}

.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 20%;
  height: 100%;
  background: #9e9c9c;
  color: #222;
  padding: 2rem 1.5rem;
  z-index: 1000;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.sidebar-header {
  text-align: center;
  margin-bottom: 2rem;
}
.close {
  font-size: 1.5rem;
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
  color: inherit;
  text-decoration: none;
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

.search-filter-bar {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
  padding: 1rem;
  font-size: 1.2rem;
  color: #333;
}

.headline {
  font-family: 'Brush Script MT', cursive;
  font-size: 2rem;
  text-align: center;
  color: #222;
  margin-top: 2rem;
}

.artworks {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
  max-width: 1000px;
  margin: 1rem auto;
  padding: 0 1rem;
}

.art-card {
  background: #f9f9f9;
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 1rem;
  cursor: pointer;
  transition: transform 0.2s;
  color: #000;
  text-align: center;
}

.art-card:hover {
  transform: scale(1.02);
}

.art-card img {
  width: 100%;
  border-radius: 4px;
}

.explore-more {
  display: block;
  margin: 1.5rem auto;
  padding: 0.5rem 1rem;
  font-size: 1rem;
  background: #222;
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

/* Modal styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 2000;
}

.modal-content {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  max-width: 700px;
  width: 90%;
  position: relative;
  font-family: sans-serif;
  color: #222;
}

.modal-close {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
}

.modal-body img.modal-art-image {
  width: 100%;
  max-width: 400px;
  margin-bottom: 1rem;
  border-radius: 6px;
}

.modal-body h2 {
  font-family: 'Brush Script MT', cursive;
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
  background-color: #222;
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
  background-color: #222;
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
  flex: 1 1 150px;
  padding: 0.75rem;
  font-size: 1rem;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  user-select: none;
  transition: background-color 0.3s ease;
}

.purchase-options .add-cart {
  background-color: #222;
  color: white;
}

.purchase-options .add-cart:hover {
  background-color: #444;
}

.purchase-options .apple-pay {
  background-color: #222;
  color: white;
}

.purchase-options .apple-pay:hover {
  background-color: #333;
}

.purchase-options .more-payments {
  background-color: #666;
  color: white;
}

.purchase-options .more-payments:hover {
  background-color: #444;
}

/* Footer */
.footer {
  background: #111;
  color: #eee;
  padding: 2rem 1rem;
  font-family: sans-serif;
}

.footer-columns {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
}

.footer-col {
  flex: 1 1 200px;
  margin: 1rem;
}

.footer-col h4 {
  margin-bottom: 1rem;
}

.footer-col ul {
  list-style: none;
  padding: 0;
}

.footer-col ul li {
  margin-bottom: 0.5rem;
}

.footer-col a {
  color: #eee;
  text-decoration: none;
}

.social-icons a {
  margin-right: 1rem;
  font-size: 1.5rem;
  color: #eee;
}

.footer-bottom {
  text-align: center;
  margin-top: 2rem;
  font-size: 0.9rem;
  color: #aaa;
}
</style>
