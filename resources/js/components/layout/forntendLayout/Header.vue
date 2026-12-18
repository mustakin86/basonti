<template>
  <header class="site-header" @keydown.escape="closeAll">
    <!-- Top Brand & Utility Bar -->
    <div class="top-bar container">
      <button
        type="button"
        class="mobile-menu-btn"
        :aria-expanded="mobileDrawerOpen"
        aria-label="Toggle navigation menu"
        @click="mobileDrawerOpen = !mobileDrawerOpen"
      >
        {{ mobileDrawerOpen ? '✕' : '☰' }}
      </button>

      <a href="/" class="brand-logo" aria-label="Aarong Home">
        <div class="logo-box">
          <span class="logo-text">Aarong</span>
          <span class="logo-bn">আড়ং</span>
        </div>
      </a>

      <nav class="sub-brands" aria-label="Sub-brands">
        <a v-for="brand in subBrands" :key="brand" href="#">{{ brand }}</a>
      </nav>

      <div class="utility-icons">
        <button
          type="button"
          aria-label="Search"
          :aria-expanded="searchOpen"
          @click="toggleSearch"
        >
          🔍
        </button>
        <button type="button" aria-label="Account" @click="emit('open-account')">
          👤
        </button>
        <button type="button" aria-label="Wishlist" @click="emit('open-wishlist')">
          ♡
        </button>
        <button type="button" class="cart-btn" aria-label="Cart" @click="emit('open-cart')">
          🛍️
          <span v-if="cartCount > 0" class="cart-badge">{{ cartCount }}</span>
        </button>
        <button
          type="button"
          aria-label="More options"
          :aria-expanded="moreOpen"
          @click="moreOpen = !moreOpen"
        >
          ⋯
        </button>
      </div>
    </div>

    <!-- Optional Search Bar -->
    <transition name="slide-down">
      <div v-if="searchOpen" class="search-drawer">
        <form class="container search-form" @submit.prevent="submitSearch">
          <input
            v-model.trim="searchQuery"
            type="search"
            placeholder="Search sarees, panjabis, home décor, crafts..."
            aria-label="Search products"
            autofocus
          />
          <button type="submit" class="btn-dark">SEARCH</button>
          <button type="button" class="icon-close" aria-label="Close search" @click="searchOpen = false">
            ✕
          </button>
        </form>
      </div>
    </transition>

    <!-- Main Navigation + Desktop Mega Menu -->
    <div
      class="nav-wrapper"
      @mouseleave="scheduleCloseMegaMenu"
      @mouseenter="cancelCloseMegaMenu"
      @focusout="handleFocusOut"
    >
      <nav class="main-nav container" aria-label="Main navigation">
        <button
          v-for="item in megaMenuItems"
          :key="item.slug ?? item.label"
          type="button"
          class="nav-link"
          :class="{ active: activeMenuKey === menuKey(item) }"
          :aria-expanded="activeMenuKey === menuKey(item)"
          @mouseenter="openMegaMenu(menuKey(item))"
          @focus="openMegaMenu(menuKey(item))"
          @click="toggleMegaMenu(menuKey(item))"
        >
          {{ item.label }}
        </button>
      </nav>

      <p v-if="categoriesError" class="cat-status container" role="status">
        {{ categoriesError }}
      </p>

      <transition name="mega-fade">
        <div
          v-if="currentMegaMenu"
          class="mega-menu"
          role="region"
          :aria-label="`${currentMegaMenu.label} mega menu`"
        >
          <div class="container mega-menu-inner">
            <div v-if="currentMegaMenu.columns?.length" class="mega-columns">
              <div
                v-for="group in currentMegaMenu.columns"
                :key="group.heading"
                class="mega-col"
              >
                <h4>{{ group.heading }}</h4>
                <ul>
                  <li v-for="link in group.links" :key="linkKey(link)">
                    <a href="#" @click.prevent="selectLink(currentMegaMenu, link)">
                      {{ linkLabel(link) }}
                    </a>
                  </li>
                </ul>
              </div>
            </div>

            <aside v-if="currentMegaMenu.featured" class="mega-featured">
              <img
                :src="currentMegaMenu.featured.image"
                :alt="currentMegaMenu.featured.title"
              />
              <div class="mega-featured-body">
                <p class="featured-tag">{{ currentMegaMenu.featured.tag }}</p>
                <h5>{{ currentMegaMenu.featured.title }}</h5>
                <a
                  href="#"
                  class="btn-dark"
                  @click.prevent="selectLink(currentMegaMenu, currentMegaMenu.featured.cta)"
                >
                  {{ currentMegaMenu.featured.cta }}
                </a>
              </div>
            </aside>
          </div>
        </div>
      </transition>
    </div>

    <!-- Mobile Drawer with Accordions -->
    <transition name="slide-down">
      <div v-if="mobileDrawerOpen" class="mobile-drawer" aria-label="Mobile navigation">
        <div class="mobile-sub-brands">
          <a v-for="brand in subBrands" :key="brand" href="#">{{ brand }}</a>
        </div>

        <div
          v-for="item in megaMenuItems"
          :key="item.slug ?? item.label"
          class="mobile-acc-item"
        >
          <button
            type="button"
            class="mobile-acc-trigger"
            :aria-expanded="expandedMobileMenu === menuKey(item)"
            @click="toggleMobileAccordion(menuKey(item))"
          >
            <span>{{ item.label }}</span>
            <span>{{ expandedMobileMenu === menuKey(item) ? '−' : '+' }}</span>
          </button>

          <div v-if="expandedMobileMenu === menuKey(item)" class="mobile-acc-panel">
            <div v-for="group in item.columns" :key="group.heading" class="mobile-group">
              <h5>{{ group.heading }}</h5>
              <ul>
                <li v-for="link in group.links" :key="linkKey(link)">
                  <a href="#" @click.prevent="selectLink(item, link)">
                    {{ linkLabel(link) }}
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- More Popover -->
    <div v-if="moreOpen" class="more-popover container">
      <a href="#" @click.prevent="closeAll">Find a Store</a>
      <a href="#" @click.prevent="closeAll">Track Your Order</a>
      <a href="#" @click.prevent="closeAll">My Aarong Rewards</a>
      <a href="#" @click.prevent="closeAll">Customer Care</a>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
  cartCount: {
    type: Number,
    default: 0,
  },
  initialCategories: {
    type: Array,
    default: () => [],
  },
  apiUrl: {
    type: String,
    default: '/api/categories',
  },
});

const emit = defineEmits([
  'search',
  'navigate',
  'open-cart',
  'open-wishlist',
  'open-account',
]);

const subBrands = ['TAAGA', 'TAAGA MAN', 'HERSTORY', 'earth'];

const fallbackMegaMenuItems = [
  {
    label: 'WOMEN',
    slug: 'women',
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
    slug: 'men',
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
    slug: 'kids',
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
    slug: 'home-decor',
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
    slug: 'jewellery',
    columns: [
      {
        heading: 'Styles',
        links: ['Silver', 'Gold Plated', 'Beaded & Tribal', 'Earrings & Rings'],
      },
    ],
  },
  {
    label: 'SKIN & HAIR',
    slug: 'skin-and-hair',
    columns: [
      {
        heading: 'Care',
        links: ['Hair Oils', 'Soaps & Cleansers', 'Body Lotions', 'Scrubs'],
      },
    ],
  },
  {
    label: 'GIFTS & CRAFTS',
    slug: 'gifts-and-crafts',
    columns: [
      {
        heading: 'Curated',
        links: ['Gift Hampers', 'Diaries & Stationery', 'Planters', 'Wall Art'],
      },
    ],
  },
  {
    label: 'BRANDS',
    slug: 'brands',
    columns: [
      {
        heading: 'Aarong Labels',
        links: ['TAAGA', 'TAAGA MAN', 'HERSTORY', 'earth'],
      },
    ],
  },
  {
    label: 'WEDDING',
    slug: 'wedding',
    columns: [
      {
        heading: 'Bridal & Groom',
        links: ['Bridal Sarees', 'Lehengas', 'Sherwanis', 'Gift Boxes'],
      },
    ],
  },
  {
    label: 'WINTER 26',
    slug: 'winter-26',
    columns: [
      {
        heading: 'Highlights',
        links: ['Woolen Shawls', 'Layering Pieces', 'Family Matching'],
      },
    ],
  },
];

const megaMenuItems = ref(
  props.initialCategories.length > 0 ? [...props.initialCategories] : fallbackMegaMenuItems
);
const categoriesLoading = ref(false);
const categoriesError = ref(null);

const activeMenuKey = ref(null);
const searchOpen = ref(false);
const moreOpen = ref(false);
const mobileDrawerOpen = ref(false);
const expandedMobileMenu = ref(null);
const searchQuery = ref('');
let closeTimer = null;

const menuKey = (item) => item?.slug ?? item?.id ?? item?.label;
const linkKey = (link) => (typeof link === 'object' && link !== null ? (link.slug ?? link.id ?? link.name) : link);
const linkLabel = (link) => (typeof link === 'object' && link !== null ? link.name : link);

const currentMegaMenu = computed(
  () => megaMenuItems.value.find((item) => menuKey(item) === activeMenuKey.value) || null
);

const fetchCategories = async () => {
  categoriesLoading.value = true;
  categoriesError.value = null;

  try {
    const { data } = await axios.get(props.apiUrl);
    const list = Array.isArray(data)
      ? data
      : (data?.categories ?? data?.data ?? []);

    if (Array.isArray(list) && list.length > 0) {
      megaMenuItems.value = list;
    }
  } catch (err) {
    categoriesError.value = 'Showing default categories (failed to sync from server).';
    console.error('Category fetch failed:', err);
  } finally {
    categoriesLoading.value = false;
  }
};

onMounted(() => {
  if (props.initialCategories.length === 0) {
    fetchCategories();
  }
});

const cancelCloseMegaMenu = () => {
  if (closeTimer) {
    clearTimeout(closeTimer);
    closeTimer = null;
  }
};

const scheduleCloseMegaMenu = () => {
  cancelCloseMegaMenu();
  closeTimer = setTimeout(() => {
    activeMenuKey.value = null;
  }, 120);
};

const handleFocusOut = (event) => {
  const currentTarget = event.currentTarget;
  const nextTarget = event.relatedTarget;
  if (!nextTarget || !currentTarget.contains(nextTarget)) {
    scheduleCloseMegaMenu();
  }
};

const openMegaMenu = (key) => {
  cancelCloseMegaMenu();
  activeMenuKey.value = key;
};

const toggleMegaMenu = (key) => {
  cancelCloseMegaMenu();
  activeMenuKey.value = activeMenuKey.value === key ? null : key;
};

const toggleMobileAccordion = (key) => {
  expandedMobileMenu.value = expandedMobileMenu.value === key ? null : key;
};

const toggleSearch = () => {
  searchOpen.value = !searchOpen.value;
  moreOpen.value = false;
  activeMenuKey.value = null;
};

const submitSearch = () => {
  if (!searchQuery.value) return;
  emit('search', searchQuery.value);
  searchOpen.value = false;
};

const selectLink = (category, item) => {
  const itemObj = typeof item === 'object' && item !== null ? item : { name: item };
  emit('navigate', {
    category: category.label,
    categorySlug: category.slug ?? null,
    item: itemObj.name,
    itemSlug: itemObj.slug ?? null,
  });
  closeAll();
};

const closeAll = () => {
  cancelCloseMegaMenu();
  activeMenuKey.value = null;
  searchOpen.value = false;
  moreOpen.value = false;
  mobileDrawerOpen.value = false;
};

onBeforeUnmount(() => {
  cancelCloseMegaMenu();
});
</script>

<style scoped>
.site-header {
  position: sticky;
  top: 0;
  z-index: 100;
  background: #fff;
  border-bottom: 1px solid #eee;
  color: #222;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

.container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 20px;
}

/* Top bar */
.top-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 12px 20px;
}

.mobile-menu-btn {
  display: none;
  background: none;
  border: none;
  font-size: 1.35rem;
  cursor: pointer;
  color: #111;
}

.brand-logo {
  text-decoration: none;
  flex-shrink: 0;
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

.sub-brands a:hover {
  color: #e86f38;
}

.utility-icons {
  display: flex;
  align-items: center;
  gap: 14px;
}

.utility-icons button {
  position: relative;
  background: none;
  border: none;
  font-size: 1.1rem;
  cursor: pointer;
  padding: 4px;
}

.cart-badge {
  position: absolute;
  top: -4px;
  right: -6px;
  min-width: 17px;
  height: 17px;
  padding: 0 4px;
  border-radius: 999px;
  background: #e86f38;
  color: #fff;
  font-size: 0.68rem;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* Search Drawer */
.search-drawer {
  border-top: 1px solid #f0f0f0;
  background: #fafafa;
  padding: 12px 0;
}

.search-form {
  display: flex;
  align-items: center;
  gap: 10px;
}

.search-form input {
  flex: 1;
  padding: 10px 14px;
  border: 1px solid #ccc;
  background: #fff;
  font-size: 0.92rem;
}

.icon-close {
  background: none;
  border: none;
  font-size: 1.1rem;
  cursor: pointer;
  padding: 6px 10px;
}

/* Main Nav & Mega Menu */
.nav-wrapper {
  position: relative;
}

.main-nav {
  display: flex;
  justify-content: center;
  flex-wrap: nowrap;
  gap: 18px;
  padding: 10px 20px 12px;
  border-top: 1px solid #f2f2f2;
  overflow-x: auto;
  scrollbar-width: none;
}

.main-nav::-webkit-scrollbar {
  display: none;
}

.nav-link {
  flex-shrink: 0;
  background: none;
  border: none;
  border-bottom: 2px solid transparent;
  padding: 6px 2px;
  color: #111;
  font-size: 0.8rem;
  font-weight: 500;
  letter-spacing: 0.5px;
  white-space: nowrap;
  cursor: pointer;
}

.nav-link:hover,
.nav-link.active {
  color: #e86f38;
  border-bottom-color: #e86f38;
}

.cat-status {
  font-size: 0.75rem;
  color: #8a4b26;
  padding: 4px 20px 8px;
  margin: 0;
  text-align: center;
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
  padding: 0;
  margin: 0;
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
  margin: 0 0 4px;
}

.mega-featured-body h5 {
  font-size: 0.95rem;
  margin: 0 0 12px;
}

.btn-dark {
  display: inline-block;
  text-decoration: none;
  background: #000;
  color: #fff;
  border: none;
  padding: 10px 20px;
  font-size: 0.8rem;
  font-weight: 600;
  letter-spacing: 0.8px;
  cursor: pointer;
}

/* More Popover */
.more-popover {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  padding: 10px 20px;
  border-top: 1px solid #f0f0f0;
  background: #fafafa;
}

.more-popover a {
  text-decoration: none;
  color: #333;
  font-size: 0.84rem;
}

.more-popover a:hover {
  color: #e86f38;
}

/* Mobile Drawer */
.mobile-drawer {
  display: none;
  background: #fff;
  border-top: 1px solid #eee;
  padding: 12px 20px 20px;
}

.mobile-sub-brands {
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
  padding-bottom: 12px;
  margin-bottom: 8px;
  border-bottom: 1px solid #f0f0f0;
}

.mobile-sub-brands a {
  text-decoration: none;
  color: #222;
  font-size: 0.8rem;
  font-weight: 600;
}

.mobile-acc-item {
  border-bottom: 1px solid #f2f2f2;
}

.mobile-acc-trigger {
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: none;
  border: none;
  padding: 14px 4px;
  font-size: 0.9rem;
  font-weight: 600;
  color: #111;
  cursor: pointer;
}

.mobile-acc-panel {
  padding: 0 8px 14px;
}

.mobile-group {
  margin-bottom: 12px;
}

.mobile-group h5 {
  font-size: 0.78rem;
  text-transform: uppercase;
  color: #666;
  margin: 0 0 6px;
}

.mobile-group ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.mobile-group li {
  margin-bottom: 6px;
}

.mobile-group a {
  text-decoration: none;
  color: #222;
  font-size: 0.86rem;
}

/* Transitions */
.mega-fade-enter-active,
.mega-fade-leave-active {
  transition: opacity 0.16s ease, transform 0.16s ease;
}

.mega-fade-enter-from,
.mega-fade-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}

.slide-down-enter-active,
.slide-down-leave-active {
  transition: opacity 0.16s ease, transform 0.16s ease;
}

.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}

@media (max-width: 900px) {
  .mega-menu-inner {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .mobile-menu-btn {
    display: inline-flex;
  }
  .sub-brands,
  .nav-wrapper {
    display: none;
  }
  .mobile-drawer {
    display: block;
  }
}
</style>