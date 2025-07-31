<template>
  <div class="prints-for-fans">
    <!-- Sidebar Menu -->
    <div v-if="menuOpen" class="sidebar">
      <div class="close" @click="toggleMenu" style="color: black;">✖</div>
      <div class="sidebar-header"> <div>
      <img src="/images/logo.png" alt="Logo" class="logo-img" />
    </div></div>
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

    <!-- Hamburger icon to open sidebar -->
    <header class="header">
      <div class="hamburger" @click="toggleMenu">☰</div>
    </header>

    <!-- Logo -->
    <div>
      <img src="/images/logo.png" alt="Logo" class="logo-img" />
    </div>

    <!-- Main Content -->
    <div class="content-container">
      <div class="headline">
        Have one to support to be part of my journey
      </div>

      <div class="artworks">
        <!-- Artwork cards -->
        <div class="art-card" v-for="(art, index) in artworks" :key="index" @click="openModal(index)">
          <img :src="art.image" :alt="art.title" />
          <h3>{{ art.title }}</h3>
          <p>Price: Br{{ art.priceRange.min.toLocaleString() }} - Br{{ art.priceRange.max.toLocaleString() }} ETB</p>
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
  components: {
    Link,
  },
  data() {
    return {
      menuOpen: false,
      modalOpen: false,
      selectedIndex: null,
      quantity: 1,
      sizes: [
        { name: 'S', priceMultiplier: 0.4 },
        { name: 'M', priceMultiplier: 0.7 },
        { name: 'L', priceMultiplier: 1 },
      ],
      selectedSize: { name: 'L', priceMultiplier: 1 }, // default large
      artworks: [
        {
          title: 'Artwork Title 1',
          image: 'https://via.placeholder.com/300x300?text=Art+1',
          basePrice: 134384,
          priceRange: { min: 50000, max: 134384 },
        },
        {
          title: 'Artwork Title 2',
          image: 'https://via.placeholder.com/300x300?text=Art+2',
          basePrice: 134384,
          priceRange: { min: 50000, max: 134384 },
        },
        {
          title: 'Artwork Title 3',
          image: 'https://via.placeholder.com/300x300?text=Art+3',
          basePrice: 134384,
          priceRange: { min: 50000, max: 134384 },
        },
        {
          title: 'Artwork Title 4',
          image: 'https://via.placeholder.com/300x300?text=Art+4',
          basePrice: 134384,
          priceRange: { min: 50000, max: 134384 },
        },
        {
          title: 'Artwork Title 5',
          image: 'https://via.placeholder.com/300x300?text=Art+5',
          basePrice: 134384,
          priceRange: { min: 50000, max: 134384 },
        },
        {
          title: 'Artwork Title 6',
          image: 'https://via.placeholder.com/300x300?text=Art+6',
          basePrice: 134384,
          priceRange: { min: 50000, max: 134384 },
        },
      ],
    }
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
  },
  methods: {
    toggleMenu() {
      this.menuOpen = !this.menuOpen;
    },
    openModal(index) {
      this.selectedIndex = index;
      this.quantity = 1;
      this.selectedSize = this.sizes.find(s => s.name === 'L'); // default large
      this.modalOpen = true;
      this.menuOpen = false;
    },
    closeModal() {
      this.modalOpen = false;
      this.selectedIndex = null;
      this.quantity = 1;
      this.selectedSize = this.sizes.find(s => s.name === 'L');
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
      alert(`Added ${this.quantity} of "${this.selectedArt.title}" (${this.selectedSize.name}) to your cart!`);
      this.closeModal();
    },
  },
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');

.prints-for-fans {
  padding: 2rem;
  background-color: white;
  color: #222;
  text-align: center;
}

.headline {
  font-family: 'Brush Script MT', cursive;
  font-size: 2.8rem;
  margin-bottom: 2rem;
  color: #333;
}

.artworks {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 2rem;
  justify-items: center;
  cursor: pointer;
}

.art-card {
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 1rem;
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
}

.art-card p {
  color: #666;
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

.logo-img {
  display: block;
  margin: 0rem auto;
  max-width: 150px;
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
  font-size: 1.8rem;
  font-weight: bold;
  text-align: center;
  margin-bottom: 2rem;
}
.close {
  font-size: 1.5rem;
  text-align: right;
  cursor: pointer;
  color: black; /* keep X button black */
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
.sidebar-footer button:hover {
  background-color: #555;
}

/* Footer styles */
.footer {
  background: #111;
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
  border-top: 1px solid #444;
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
  color: black; /* black close button */
}

.modal-body img.modal-art-image {
  width: 100%;
  max-width: 400px;
  margin-bottom: 1rem;
  border-radius: 6px;
}

.modal-body h2 {
  font-family: 'Pacifico', cursive;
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
</style>
