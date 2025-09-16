<template>
  <div class="home-container">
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
    <main class="main-content contact-details">
      <div>
        <img src="/images/logo.png" alt="Logo" class="logo-img" />
      </div>

      <div class="datetime">
        <p>{{ date }}</p>
        <span>|</span>
        <p>{{ time }}</p>
      </div>

      <h2 class="headline artistic-brand">Contact Yishak Art Gallery</h2>

      <section>
        <h3>Contact Information</h3>
        <p><strong><i class="fas fa-phone-alt"></i> Phone:</strong> +251 911 123 456</p>
        <p><strong><i class="fas fa-envelope"></i> Email:</strong> contact@yishakart.com</p>
        <p><strong><i class="fas fa-map-marker-alt"></i> Address:</strong> Addis Ababa, Ethiopia</p>
      </section>

      <section>
        <h3>Follow Us</h3>
        <div class="social-icons">
          <a href="https://instagram.com/yishak_art" target="_blank" aria-label="Instagram">
            <i class="fab fa-instagram"></i> Instagram
          </a>
          <a href="https://tiktok.com/@yishak_art" target="_blank" aria-label="TikTok">
            <i class="fab fa-tiktok"></i> TikTok
          </a>
        </div>
      </section>
    </main>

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
              v-model="searchQuery"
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
        <div v-else-if="searchQuery">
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
import { Link } from '@inertiajs/vue3'

export default {
  name: 'Contact',
  components: {
    Link,
  },
  data() {
    return {
      menuOpen: false,
      date: '',
      time: '',
      showFAQ: false,
      searchQuery: '',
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
      filteredFAQs: []
    }
  },
  mounted() {
    this.updateDateTime()
    setInterval(this.updateDateTime, 1000)
    this.filteredFAQs = [...this.faqs] // Initialize with all FAQs
  },
  methods: {
    toggleMenu() {
      this.menuOpen = !this.menuOpen
    },
    toggleFAQ() {
      this.showFAQ = !this.showFAQ
      if (!this.showFAQ) {
        this.searchQuery = ''
        this.filteredFAQs = [...this.faqs]
      }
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
    filterFAQs() {
      if (!this.searchQuery) {
        this.filteredFAQs = [...this.faqs]
        return
      }
      
      const query = this.searchQuery.toLowerCase()
      this.filteredFAQs = this.faqs.filter(faq => 
        faq.question.toLowerCase().includes(query) || 
        faq.answer.toLowerCase().includes(query)
      )
    }
  }
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');

.logo-img {
  display: block;
  margin: auto;
  max-width: 150px;
  height: auto;
}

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

.sidebar-menu li a:hover::after {
  opacity: 1;
  width: 70%;
}
.main-content {
  margin-top: 2rem;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
  text-align: center;
}
.headline {
  font-size: 2.2rem;
  font-family: Arial, sans-serif;
  margin-bottom: 2rem;
  line-height: 1.6;
  color: #333;
  text-align: center;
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
  margin: 0.5rem 0;
  font-weight: bold;
  font-size: 1.1rem;
}
.section-links li a {
  color: #111;
  text-decoration: none;
}
.social-icons {
  margin-top: 1rem;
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
.footer {
  background:rgb(218, 217, 217);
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
  margin-bottom: 1.5rem;
  text-align: center;
  font-size: 1.5rem;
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

.faq-item {
  margin-bottom: 1.5rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #eee;
  text-align: left;
}
.faq-item:last-child {
  border-bottom: none;
}
.faq-item strong {
  display: block;
  margin-bottom: 0.5rem;
  font-size: 1.05rem;
}
.faq-item p {
  color: #555;
  margin: 0;
  font-size: 0.95rem;
  line-height: 1.5;
}

.no-results {
  text-align: center;
  color: #666;
  font-style: italic;
  padding: 1rem 0;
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
</style>