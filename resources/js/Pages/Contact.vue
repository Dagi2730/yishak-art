<template>
  <div class="home-container">
    <!-- Header -->
    <header class="header">
      <div class="hamburger" @click="toggleMenu">☰</div>
    </header>

    <!-- Sidebar -->
    <div v-if="menuOpen" class="sidebar">
      <div class="close" @click="toggleMenu">✖</div>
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

    <!-- Main Contact Content -->
    <main class="main-content contact-details">
            <!-- Logo -->
    <div>
      <img src="/images/logo.png" alt="Logo" class="logo-img" />
    </div>
      <h2 class="headline artistic-brand">Contact Yishak Art Gallery</h2>

      <div class="datetime">
        <p>{{ date }}</p>
        <span>|</span>
        <p>{{ time }}</p>
      </div>

      <section>
        <h3><i class="fas fa-id-badge"></i> Contact Information</h3>
        <p><i class="fas fa-phone-alt"></i> <strong></strong> +251 911 123 456</p>
        <p><i class="fas fa-envelope"></i> <strong></strong> contact@yishakart.com</p>
        <p><i class="fas fa-map-marker-alt"></i> <strong></strong> Addis Ababa, Ethiopia</p>
      </section>

      <section>
        <h5><i class="fas fa-share-alt"></i> Follow Us</h5>
        <div class="social-icons">
          <a href="https://instagram.com/yishak_art" target="_blank" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://tiktok.com/@yishak_art" target="_blank" aria-label="TikTok">
            <i class="fab fa-tiktok"></i>
          </a>
        </div>
      </section>
    </main>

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
          <p><i class="fas fa-envelope"></i> contact@yishakart.com</p>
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
  name: 'Contact',
  components: { Link },
  data() {
    return {
      menuOpen: false,
      date: '',
      time: '',
    }
  },
  mounted() {
    this.updateDateTime()
    setInterval(this.updateDateTime, 1000)
  },
  methods: {
    toggleMenu() {
      this.menuOpen = !this.menuOpen
    },
    updateDateTime() {
      const now = new Date()
      this.date = now.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      })
      this.time = now.toLocaleTimeString()
    },
  },
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');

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
.sidebar-footer button:hover {
  background-color: #555;
}
.logo-img {
  display: block;
  margin: 0rem auto;
  max-width: 150px;
}
.headline {
  font-size: 2.2rem;
  font-family: 'Pacifico', cursive;
  margin-bottom: 2rem;
  line-height: 1.6;
  color: #333;
  text-align: center;
}
.datetime {
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 1.3rem;
  gap: 1rem;
  margin: 1rem 0 2rem;
  font-family: 'Georgia', serif;
  color: #444;
}
section h3 {
  font-size: 1.4rem;
  color: #222;
  margin-bottom: 1rem;
}
section p {
  font-size: 1.1rem;
  margin: 0.5rem 0;
}
section i {
  margin-right: 0.5rem;
  color: #333;
}
.social-icons a {
  font-size: 1.6rem;
  color: #111;
  margin-right: 1rem;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-weight: 600;
}
.social-icons a:hover {
  color: #666;
}
@media (max-width: 768px) {
  .datetime {
    flex-direction: column;
    gap: 0.5rem;
  }
}
/* Footer */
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
</style>
