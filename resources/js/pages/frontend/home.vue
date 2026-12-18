<template>
  <div class="aarong-page">
    <!-- Top Brand & Utility Bar -->
    <Header />

    <!-- Hero Carousel -->

    <!-- Categories Strip -->

    <section class="categories-section container">
      <div class="categories-grid">
        <a
          v-for="cat in categories"
          :key="cat.name"
          href="#"
          class="category-card"
        >
          <img :src="cat.image" :alt="cat.name" />
          <span>{{ cat.name }}</span>
        </a>
      </div>
    </section>

    <!-- What's New Section -->
    <section class="whats-new container">
      <h2 class="section-title">WHAT'S NEW</h2>
      <div class="product-grid">
        <div v-for="product in newArrivals" :key="product.id" class="product-card">
          <img :src="product.image" :alt="product.name" />
          <div class="product-info">
            <p class="product-name">{{ product.name }}</p>
            <p class="product-price">৳ {{ product.price.toLocaleString() }}</p>
          </div>
        </div>
      </div>
      <div class="view-more-wrap">
        <button type="button" class="btn-outline">VIEW MORE</button>
      </div>
    </section>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import Header from '../../components/layout/forntendLayout/Header.vue';
import Footer from '../../components/layout/forntendLayout/Footer.vue';


// Sub-brands
const subBrands = ['TAAGA', 'TAAGA MAN', 'HERSTORY', 'earth'];

// Mega Menu State & Data
const activeMenu = ref(null);

const megaMenuItems = [
  {
    label: 'WOMEN',
    columns: [
      {
        heading: 'Clothing',
        links: ['Sarees', 'Shalwar Kameez', 'Kurtis', 'Tunics & Tops', 'Shawls'],
      },
      {
        heading: 'By Craft',
        links: ['Jamdhani', 'Taant', 'Handloom', 'Block Print', 'Embroidery'],
      },
      {
        heading: 'Accessories',
        links: ['Bags & Clutches', 'Footwear', 'Dupattas', 'Scarves'],
      },
    ],
    featured: {
      tag: 'WINTER 26',
      title: 'Handwoven Shawls & Wraps',
      cta: 'SHOP WOMEN',
      image: 'https://placehold.co/360x220/e8dfd8/222?text=Women+Winter+Edit',
    },
  },
  {
    label: 'MEN',
    columns: [
      {
        heading: 'Ethnic Wear',
        links: ['Panjabi', 'Kabli Sets', 'Fotua', 'Waistcoats'],
      },
      {
        heading: 'Casual & Winter',
        links: ['Shirts', 'Sweaters & Cardigans', 'Jackets', 'Trousers'],
      },
    ],
    featured: {
      tag: 'NEW ARRIVAL',
      title: 'Textured Cotton Panjabis',
      cta: 'SHOP MEN',
      image: 'https://placehold.co/360x220/dfe3e6/222?text=Men+Panjabi+Edit',
    },
  },
  {
    label: "KIDS'",
    columns: [
      {
        heading: 'Age Groups',
        links: ['Newborn (0–12M)', 'Infants (1–3Y)', 'Girls (4–12Y)', 'Boys (4–12Y)'],
      },
      {
        heading: 'Essentials',
        links: ['Knitwear', 'Festive Sets', 'Rompers', 'Caps & Mittens'],
      },
    ],
    featured: {
      tag: 'WINTER FABLE',
      title: 'Cozy Kids Knitwear',
      cta: 'SHOP KIDS',
      image: 'https://placehold.co/360x220/f0e6e1/222?text=Kids+Winter+Edit',
    },
  },
  {
    label: 'HOME DÉCOR',
    columns: [
      {
        heading: 'Living & Dining',
        links: ['Cushion Covers', 'Table Runners', 'Throws & Blankets', 'Curtains'],
      },
      {
        heading: 'Materials',
        links: ['Terracotta', 'Brass & Copper', 'Bamboo & Cane', 'Ceramic'],
      },
    ],
  },
  {
    label: 'JEWELLERY',
    columns: [
      {
        heading: 'Styles',
        links: ['Silver', 'Gold Plated', 'Beaded & Tribal', 'Earrings & Rings'],
      },
    ],
  },
  {
    label: 'SKIN & HAIR',
    columns: [
      {
        heading: 'Care',
        links: ['Hair Oils', 'Soaps & Cleansers', 'Body Lotions', 'Scrubs'],
      },
    ],
  },
  {
    label: 'GIFTS & CRAFTS',
    columns: [
      {
        heading: 'Curated',
        links: ['Gift Hampers', 'Diaries & Stationery', 'Planters', 'Wall Art'],
      },
    ],
  },
  {
    label: 'BRANDS',
    columns: [
      {
        heading: 'Aarong Labels',
        links: ['TAAGA', 'TAAGA MAN', 'HERSTORY', 'earth'],
      },
    ],
  },
  {
    label: 'WEDDING',
    columns: [
      {
        heading: 'Bridal & Groom',
        links: ['Bridal Sarees', 'Lehengas', 'Sherwanis', 'Gift Boxes'],
      },
    ],
  },
  {
    label: 'WINTER 26',
    columns: [
      {
        heading: 'Highlights',
        links: ['Woolen Shawls', 'Layering Pieces', 'Family Matching'],
      },
    ],
  },
];

const currentMegaMenu = computed(
  () => megaMenuItems.find((item) => item.label === activeMenu.value) || null
);

const openMegaMenu = (label) => {
  activeMenu.value = label;
};

const toggleMegaMenu = (label) => {
  activeMenu.value = activeMenu.value === label ? null : label;
};

const closeMegaMenu = () => {
  activeMenu.value = null;
};

// Hero Carousel Data & Logic
const currentSlide = ref(0);
const slides = [
  {
    title: 'The winter trail',
    subtitle: 'Browse kids winter arrivals',
    cta: 'SHOP NOW',
    image: 'https://placehold.co/1400x520/e6dcd3/222222?text=Winter+Trail+Hero+Banner',
  },
  {
    title: 'Winter 26 Collection',
    subtitle: 'Handcrafted warmth for the season',
    cta: 'EXPLORE',
    image: 'https://placehold.co/1400x520/d4c8be/222222?text=Winter+26+Collection',
  },
];

const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % slides.length;
};

const prevSlide = () => {
  currentSlide.value = (currentSlide.value - 1 + slides.length) % slides.length;
};

// Categories Data
const categories = [
  { name: 'WOMEN', image: 'https://placehold.co/320x380/f0ebe6/333?text=Women' },
  { name: 'MEN', image: 'https://placehold.co/320x380/e8e4e1/333?text=Men' },
  { name: 'KIDS', image: 'https://placehold.co/320x380/f2e9e4/333?text=Kids' },
  { name: 'HOME DECOR', image: 'https://placehold.co/320x380/e5e5e5/333?text=Home+Decor' },
  { name: 'JEWELLERY', image: 'https://placehold.co/320x380/ece6df/333?text=Jewellery' },
  { name: 'SKIN & HAIR', image: 'https://placehold.co/320x380/e9ede9/333?text=Skin+%26+Hair' },
  { name: 'GIFTS & CRAFTS', image: 'https://placehold.co/320x380/f1ede6/333?text=Gifts+%26+Crafts' },
  { name: 'WEDDING', image: 'https://placehold.co/320x380/eee0dc/333?text=Wedding' },
];

// What's New Products
const newArrivals = [
  { id: 1, name: 'Printed Cotton Panjabi', price: 2450, image: 'https://placehold.co/300x360/f4f4f4/333?text=Product+1' },
  { id: 2, name: 'Embroidered Silk Shalwar Kameez', price: 6890, image: 'https://placehold.co/300x360/f4f4f4/333?text=Product+2' },
  { id: 3, name: 'Handloom Taant Saree', price: 4200, image: 'https://placehold.co/300x360/f4f4f4/333?text=Product+3' },
  { id: 4, name: 'Kids Knit Poncho', price: 1850, image: 'https://placehold.co/300x360/f4f4f4/333?text=Product+4' },
];

// Newsletter Form Logic
const form = reactive({
  email: '',
  mobile: '',
  location: 'bd',
});
const subscribed = ref(false);

const handleSubscribe = () => {
  subscribed.value = true;
  form.email = '';
  form.mobile = '';
  setTimeout(() => {
    subscribed.value = false;
  }, 4000);
};

// Footer Data
const footerColumns = [
  {
    title: 'WHO WE ARE',
    links: ['About Us', 'Our People', 'Our Artisans', 'Careers', 'News & Events', 'Stories', 'Photos & Videos', 'Lookbook'],
  },
  {
    title: 'CATEGORIES',
    links: ['Women', 'Men', 'Kids', 'Home Décor', 'Jewellery', 'Skin & Hair', 'Gifts & Crafts', 'Wedding'],
  },
  {
    title: 'CUSTOMER SERVICE',
    links: ['Contact Us', 'Return & Exchanges', 'How To Order', 'Fabric Care', 'Billing & Payments', 'My Aarong Rewards', 'Shipping & Delivery', 'Club Taaga', 'Track Your Orders', 'FAQ'],
  },
  {
    title: 'MORE',
    links: ['Terms & Conditions', 'Digital Business Identity', 'Privacy Policy', 'Find a Store', 'Customs Duty', 'Become a Producer', 'VAT Registration', 'Site Map', 'BSTI Licence'],
  },
];
</script>

<style scoped>
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

.aarong-page {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
  color: #222;
  background: #fff;
}

.container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 20px;
}

/* Header */
.site-header {
  border-bottom: 1px solid #eee;
  background: #fff;
  position: sticky;
  top: 0;
  z-index: 100;
}

.top-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 20px;
}

.logo-box {
  background: #000;
  color: #e86f38;
  padding: 8px 14px;
  text-align: center;
  line-height: 1.1;
}

.logo-text {
  display: block;
  font-weight: 700;
  font-size: 1.1rem;
  letter-spacing: 0.5px;
}

.logo-bn {
  font-size: 0.85rem;
}

.sub-brands {
  display: flex;
  gap: 24px;
}

.sub-brands a {
  text-decoration: none;
  color: #222;
  font-size: 0.85rem;
  font-weight: 600;
  letter-spacing: 0.8px;
}

.utility-icons {
  display: flex;
  gap: 16px;
}

.utility-icons button {
  background: none;
  border: none;
  font-size: 1.1rem;
  cursor: pointer;
}

/* Navigation + Mega Menu */
.nav-wrapper {
  position: relative;
}

.main-nav {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 20px;
  padding: 10px 20px 12px;
  border-top: 1px solid #f2f2f2;
}

.nav-link {
  background: none;
  border: none;
  border-bottom: 2px solid transparent;
  padding: 6px 2px;
  color: #111;
  font-size: 0.82rem;
  font-weight: 500;
  letter-spacing: 0.5px;
  cursor: pointer;
}

.nav-link:hover,
.nav-link.active {
  color: #e86f38;
  border-bottom-color: #e86f38;
}

.mega-menu {
  position: absolute;
  left: 0;
  right: 0;
  top: 100%;
  background: #fff;
  border-top: 1px solid #eee;
  border-bottom: 1px solid #ddd;
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
  z-index: 200;
  padding: 28px 0;
}

.mega-menu-inner {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 32px;
  align-items: start;
}

.mega-columns {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 24px;
}

.mega-col h4 {
  font-size: 0.78rem;
  letter-spacing: 0.9px;
  text-transform: uppercase;
  margin-bottom: 12px;
  color: #111;
}

.mega-col ul {
  list-style: none;
}

.mega-col li {
  margin-bottom: 8px;
}

.mega-col a {
  text-decoration: none;
  color: #555;
  font-size: 0.86rem;
}

.mega-col a:hover {
  color: #e86f38;
}

.mega-featured {
  border: 1px solid #efefef;
  background: #fafafa;
}

.mega-featured img {
  width: 100%;
  height: 160px;
  object-fit: cover;
  display: block;
}

.mega-featured-body {
  padding: 14px;
}

.featured-tag {
  font-size: 0.7rem;
  letter-spacing: 1px;
  color: #e86f38;
  font-weight: 700;
  margin-bottom: 4px;
}

.mega-featured-body h5 {
  font-size: 0.95rem;
  margin-bottom: 12px;
}

.mega-fade-enter-active,
.mega-fade-leave-active {
  transition: opacity 0.16s ease, transform 0.16s ease;
}

.mega-fade-enter-from,
.mega-fade-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}

/* Hero Carousel */
.hero-carousel {
  position: relative;
  width: 100%;
  height: 480px;
  overflow: hidden;
}

.hero-slide {
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  display: flex;
  align-items: center;
  justify-content: center;
}

.hero-overlay {
  text-align: center;
  color: #fff;
  background: rgba(0, 0, 0, 0.32);
  padding: 32px 48px;
  border-radius: 4px;
}

.hero-overlay h1 {
  font-size: 2.5rem;
  margin-bottom: 8px;
}

.hero-overlay p {
  font-size: 1.1rem;
  margin-bottom: 20px;
}

.carousel-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(255, 255, 255, 0.6);
  border: none;
  font-size: 2rem;
  width: 44px;
  height: 44px;
  cursor: pointer;
}

.carousel-btn.prev { left: 16px; }
.carousel-btn.next { right: 16px; }

/* Buttons */
.btn-dark {
  display: inline-block;
  text-decoration: none;
  background: #000;
  color: #fff;
  border: none;
  padding: 10px 24px;
  font-size: 0.82rem;
  font-weight: 600;
  letter-spacing: 1px;
  cursor: pointer;
}

.btn-outline {
  background: transparent;
  color: #000;
  border: 1px solid #000;
  padding: 10px 28px;
  font-size: 0.82rem;
  font-weight: 600;
  letter-spacing: 1px;
  cursor: pointer;
}

/* Categories */
.categories-section {
  padding: 40px 20px;
}

.categories-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 16px;
}

.category-card {
  text-decoration: none;
  color: #222;
  text-align: center;
}

.category-card img {
  width: 100%;
  height: 260px;
  object-fit: cover;
  display: block;
}

.category-card span {
  display: block;
  margin-top: 10px;
  font-size: 0.85rem;
  font-weight: 600;
  letter-spacing: 0.5px;
}

/* What's New */
.whats-new {
  padding: 20px 20px 50px;
}

.section-title {
  text-align: center;
  font-size: 1.4rem;
  letter-spacing: 1.5px;
  margin-bottom: 24px;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 20px;
}

.product-card img {
  width: 100%;
  height: 300px;
  object-fit: cover;
}

.product-info {
  padding: 10px 0;
  text-align: center;
}

.product-name {
  font-size: 0.9rem;
  margin-bottom: 4px;
}

.product-price {
  font-weight: 600;
  font-size: 0.9rem;
}

.view-more-wrap {
  text-align: center;
  margin-top: 28px;
}

/* Newsletter */
.newsletter-section {
  background: #f6f6f6;
  padding: 48px 20px;
  text-align: center;
}

.newsletter-inner h2 {
  font-size: 1.3rem;
  letter-spacing: 1px;
  margin-bottom: 8px;
}

.newsletter-inner p {
  color: #555;
  margin-bottom: 20px;
  font-size: 0.92rem;
}

.input-row {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 14px;
}

.input-row input {
  padding: 10px 14px;
  border: 1px solid #ccc;
  min-width: 220px;
}

.radio-row {
  display: flex;
  justify-content: center;
  gap: 24px;
  font-size: 0.88rem;
}

.subscribe-msg {
  margin-top: 12px;
  color: #2e7d32;
  font-weight: 500;
}

/* Footer */
.site-footer {
  background: #111;
  color: #ddd;
  padding: 48px 20px 20px;
}

.footer-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 28px;
  margin-bottom: 32px;
}

.footer-col h4 {
  color: #fff;
  font-size: 0.85rem;
  letter-spacing: 1px;
  margin-bottom: 14px;
}

.footer-col ul {
  list-style: none;
}

.footer-col li {
  margin-bottom: 8px;
}

.footer-col a {
  color: #aaa;
  text-decoration: none;
  font-size: 0.84rem;
}

.footer-col a:hover {
  color: #fff;
}

.footer-bottom {
  text-align: center;
  border-top: 1px solid #333;
  padding-top: 18px;
  font-size: 0.8rem;
  color: #888;
}

@media (max-width: 900px) {
  .mega-menu-inner {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .sub-brands {
    display: none;
  }
  .hero-carousel {
    height: 320px;
  }
  .hero-overlay h1 {
    font-size: 1.6rem;
  }
}
</style>