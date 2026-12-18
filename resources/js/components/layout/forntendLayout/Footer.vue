<template>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div
        v-for="(col, index) in columns"
        :key="col.title"
        class="footer-col"
        :class="{ 'is-open': openIndex === index }"
      >
        <button
          type="button"
          class="footer-heading-btn"
          :aria-expanded="openIndex === index"
          @click="toggleColumn(index)"
        >
          <h4>{{ col.title }}</h4>
          <span class="accordion-icon" aria-hidden="true">
            {{ openIndex === index ? '−' : '+' }}
          </span>
        </button>

        <ul class="footer-links">
          <li v-for="item in col.links" :key="item.label">
            <a :href="item.href || '#'" @click="onLinkClick(item, $event)">
              {{ item.label }}
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="container footer-meta">
      <div class="social-links" aria-label="Social media">
        <a
          v-for="social in socialLinks"
          :key="social.name"
          :href="social.href || '#'"
          :aria-label="social.name"
          class="social-pill"
        >
          {{ social.short }}
        </a>
      </div>

      <div class="app-badges" aria-label="Download Aarong app">
        <a href="#" class="store-badge">
          <span class="store-sub">GET IT ON</span>
          <span class="store-name">Google Play</span>
        </a>
        <a href="#" class="store-badge">
          <span class="store-sub">Download on the</span>
          <span class="store-name">App Store</span>
        </a>
      </div>
    </div>

    <div class="footer-bottom">
      <p>Copyright © 2026 Aarong. All rights reserved.</p>
      <p class="tagline">Aarong | Ethically made handcrafted products | A BRAC social enterprise</p>
    </div>
  </footer>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
  columns: {
    type: Array,
    default: () => [
      {
        title: 'WHO WE ARE',
        links: [
          { label: 'About Us', href: 'https://www.aarong.com/bgd/about-aarong' },
          { label: 'Our People', href: 'https://www.aarong.com/bgd/our-people' },
          { label: 'Our Artisans', href: 'https://www.aarong.com/bgd/our-artisans' },
          { label: 'Careers', href: 'https://www.aarong.com/bgd/careers' },
          { label: 'News & Events', href: 'https://www.aarong.com/bgd/news' },
          { label: 'Stories', href: 'https://www.aarong.com/bgd/news-category/stories' },
          { label: 'Photos & Videos', href: 'https://www.aarong.com/bgd/photos-and-videos' },
          { label: 'Lookbook', href: 'https://www.aarong.com/bgd/lookbooks' },
        ],
      },
      {
        title: 'CATEGORIES',
        links: [
          { label: 'Women', href: 'https://www.aarong.com/bgd/women' },
          { label: 'Men', href: 'https://www.aarong.com/bgd/men' },
          { label: 'Kids', href: 'https://www.aarong.com/bgd/kids' },
          { label: 'Home Décor', href: 'https://www.aarong.com/bgd/home-decor' },
          { label: 'Jewellery', href: 'https://www.aarong.com/bgd/jewellery' },
          { label: 'Skin & Hair', href: 'https://www.aarong.com/bgd/skin-hair' },
          { label: 'Gifts & Crafts', href: 'https://www.aarong.com/bgd/gifts-crafts' },
          { label: 'Wedding', href: 'https://www.aarong.com/bgd/wedding' },
        ],
      },
      {
        title: 'CUSTOMER SERVICE',
        links: [
          { label: 'Contact Us', href: 'https://www.aarong.com/bgd/contacts' },
          { label: 'Return & Exchanges', href: 'https://www.aarong.com/bgd/returns-and-exchanges' },
          { label: 'How To Order', href: 'https://www.aarong.com/bgd/how-to-order' },
          { label: 'Fabric Care', href: 'https://www.aarong.com/bgd/fabric-care' },
          { label: 'Billing & Payments', href: 'https://www.aarong.com/bgd/billing-and-payments' },
          { label: 'My Aarong Rewards', href: 'https://www.aarong.com/bgd/my-aarong-rewards' },
          { label: 'Shipping & Delivery', href: 'https://www.aarong.com/bgd/shipping-and-delivery' },
          { label: 'Club Taaga', href: 'https://www.aarong.com/bgd/club-taaga' },
          { label: 'Track Your Orders', href: 'https://www.aarong.com/bgd/track-your-orders' },
          { label: 'FAQ', href: 'https://www.aarong.com/bgd/faq' },
        ],
      },
      {
        title: 'MORE',
        links: [
          { label: 'Terms & Conditions', href: 'https://www.aarong.com/bgd/terms-and-conditions' },
          { label: 'Digital Business Identity', href: 'https://www.aarong.com/bgd/digital-business-identity' },
          { label: 'Privacy Policy', href: 'https://www.aarong.com/bgd/aarong-privacy-policy' },
          { label: 'Find a Store', href: 'https://www.aarong.com/bgd/store-locator' },
          { label: 'Customs Duty', href: 'https://www.aarong.com/bgd/customs-duty' },
          { label: 'Become a Producer', href: 'https://www.aarong.com/bgd/become-a-producer' },
          { label: 'VAT Registration', href: 'https://www.aarong.com/bgd/vat-registration' },
          { label: 'Site Map', href: 'https://www.aarong.com/bgd/html-sitemap' },
          { label: 'BSTI Licence', href: 'https://www.aarong.com/bgd/aarong-earth-bsti-licence' },
        ],
      },
    ],
  },
});

const emit = defineEmits(['navigate']);

const openIndex = ref(null);

const socialLinks = [
  { name: 'Facebook', short: 'FB', href: 'https://www.facebook.com/BRAC.AARONG/' },
  { name: 'Instagram', short: 'IG', href: 'https://www.instagram.com/brac.aarong?igsh=MWZtdnI5NHk3MG5kdg==' },
  { name: 'YouTube', short: 'YT', href: 'https://twitter.com/BRAC_AARONG' },
  { name: 'LinkedIn', short: 'IN', href: 'https://www.pinterest.com/brac_aarong/' },
  { name: 'X', short: 'X', href: 'https://www.youtube.com/user/myaarongrewards' },
  { name: 'Pinterest', short: 'PIN', href: 'https://bd.linkedin.com/company/brac-aarong' },
  { name: 'TikTok', short: 'TT', href: 'https://www.tiktok.com/@brac.aarong' },
];

const toggleColumn = (index) => {
  openIndex.value = openIndex.value === index ? null : index;
};

const onLinkClick = (item, event) => {
  if (!item.href || item.href === '#') {
    event.preventDefault();
  }
  emit('navigate', item);
};
</script>

<style scoped>
.site-footer {
  background: #111;
  color: #ddd;
  padding: 48px 20px 24px;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

.container {
  max-width: 1280px;
  margin: 0 auto;
}

.footer-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(180px, 1fr));
  gap: 28px;
  margin-bottom: 32px;
}

.footer-heading-btn {
  width: 100%;
  background: none;
  border: none;
  padding: 0;
  margin-bottom: 14px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  cursor: default;
  color: #fff;
}

.footer-heading-btn h4 {
  margin: 0;
  font-size: 0.85rem;
  letter-spacing: 1px;
  text-transform: uppercase;
}

.accordion-icon {
  display: none;
  font-size: 1.15rem;
  line-height: 1;
}

.footer-links {
  list-style: none;
  margin: 0;
  padding: 0;
}

.footer-links li {
  margin-bottom: 8px;
}

.footer-links a {
  color: #aaa;
  text-decoration: none;
  font-size: 0.84rem;
}

.footer-links a:hover {
  color: #e86f38;
}

.footer-meta {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  padding: 20px 0 24px;
  border-top: 1px solid #262626;
}

.social-links {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.social-pill {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 36px;
  height: 32px;
  padding: 0 10px;
  border: 1px solid #3a3a3a;
  border-radius: 3px;
  color: #ddd;
  text-decoration: none;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.social-pill:hover {
  border-color: #e86f38;
  color: #e86f38;
}

.app-badges {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}

.store-badge {
  display: inline-flex;
  flex-direction: column;
  padding: 7px 14px;
  border: 1px solid #4a4a4a;
  border-radius: 4px;
  color: #fff;
  text-decoration: none;
  line-height: 1.15;
}

.store-badge:hover {
  border-color: #e86f38;
}

.store-sub {
  font-size: 0.65rem;
  color: #bbb;
}

.store-name {
  font-size: 0.88rem;
  font-weight: 600;
}

.footer-bottom {
  max-width: 1280px;
  margin: 0 auto;
  text-align: center;
  border-top: 1px solid #333;
  padding-top: 18px;
  font-size: 0.8rem;
  color: #888;
}

.tagline {
  margin-top: 6px;
  font-size: 0.76rem;
  color: #777;
}

@media (max-width: 900px) {
  .footer-grid {
    grid-template-columns: repeat(2, minmax(180px, 1fr));
  }
}

@media (max-width: 768px) {
  .footer-grid {
    grid-template-columns: 1fr;
    gap: 0;
  }

  .footer-col {
    border-bottom: 1px solid #262626;
  }

  .footer-heading-btn {
    padding: 14px 0;
    margin-bottom: 0;
    cursor: pointer;
  }

  .accordion-icon {
    display: inline-block;
  }

  .footer-links {
    display: none;
    padding-bottom: 14px;
  }

  .footer-col.is-open .footer-links {
    display: block;
  }
}
</style>