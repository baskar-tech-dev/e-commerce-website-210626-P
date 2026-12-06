<template>
  <div class="storefront-layout" :class="{ 'storefront-layout--announcement-sticky': isAnnouncementSticky && !isScrolled, 'storefront-layout--scrolled': isScrolled }">
    <!-- Brand Splash Screen Overlay -->
    <SplashScreen :show="showSplash" @close="showSplash = false" />

    <!-- Luxury Welcome Gift Modal -->
    <WelcomeGiftModal />

    <!-- Unified Customer Auth Modal -->
    <AuthModal />

    <!-- Top Announcement Bar -->
    <StorefrontAnnouncementBar :is-scrolled="isScrolled" @config-loaded="handleAnnouncementConfig" />

    <!-- Store Header -->
    <header class="storefront-header">
      <div class="storefront-header__container">
        <!-- Hamburger Menu (Mobile Only) -->
        <button class="mobile-hamburger" @click="mobileDrawerOpen = true" aria-label="Open navigation menu">
          ☰
        </button>

        <!-- Logo -->
        <div class="brand-logo">
          <router-link to="/" class="logo-link" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
            <img :src="'/asset/profile/logo.png'" alt="Maya Sree Fashion Logo" class="header-logo-img">
            <div class="logo-text">
              <span class="brand-name">MAYA SREE FASHION</span>
            </div>
          </router-link>
        </div>

        <!-- Global Search Bar (Desktop Only) -->
        <div class="search-bar-container desktop-only" ref="searchContainerRef">
          <form class="search-form" @submit.prevent="executeSearch">
            <input 
              type="text" 
              v-model="searchQuery" 
              placeholder="Search - Trending Blouses, ReadyMade Blouses, Stretchable Blouses..." 
              class="search-input"
              @focus="showSuggestions = true"
            >
            <button type="submit" class="search-btn"><Search :size="16" /></button>
          </form>

          <!-- Search Suggestions Dropdown Overlay -->
          <div v-if="showSuggestions" class="search-suggestions-dropdown">
            <!-- Top Categories -->
            <div v-if="suggestionCategories.length > 0" class="suggestions-section">
              <div class="suggestions-header">
                <span class="suggestions-icon">🏷️</span>
                <h4>TOP CATEGORIES</h4>
              </div>
              <div class="suggestions-categories-grid">
                <router-link 
                  v-for="cat in suggestionCategories" 
                  :key="cat.id || cat.name" 
                  :to="cat.link"
                  class="suggestion-category-tag"
                  @click="showSuggestions = false"
                >
                  <img :src="cat.image" :alt="cat.name" class="suggestion-cat-img" @error="$event.target.src = '/asset/product-placeholder.jpg'">
                  <span>{{ cat.name }}</span>
                </router-link>
              </div>
            </div>

            <!-- Best Selling Products -->
            <div class="suggestions-section">
              <div class="suggestions-header">
                <span class="suggestions-icon">🔥</span>
                <h4>BEST SELLING PRODUCTS</h4>
              </div>
              <div class="suggestions-products-list">
                <router-link 
                  v-for="prod in suggestionProducts" 
                  :key="prod.id" 
                  :to="`/products/${prod.uuid}`"
                  class="suggestion-product-item"
                  @click="showSuggestions = false"
                >
                  <div class="suggestion-prod-img-wrapper">
                    <img :src="getPrimaryImage(prod)" :alt="prod.name" class="suggestion-prod-img">
                  </div>
                  <div class="suggestion-prod-info">
                    <h5>{{ prod.name }}</h5>
                    <span class="suggestion-prod-price">₹{{ prod.selling_price }}</span>
                  </div>
                  <span class="suggestion-prod-view-link">View ➔</span>
                </router-link>
              </div>
            </div>
          </div>
        </div>

        <!-- Header Action Icons -->
        <div class="header-actions">
          <div 
            class="header-account-wrapper" 
            @mouseenter="showAccountDropdown = true" 
            @mouseleave="showAccountDropdown = false"
          >
            <div class="action-item" @click="handleAccountClick" style="cursor: pointer; display: flex; align-items: center; gap: 6px;">
              <div v-if="authStore.user?.avatar" style="width: 22px; height: 22px; border-radius: 50%; overflow: hidden; border: 1.5px solid #6E1F3A; flex-shrink: 0;">
                <img :src="authStore.user.avatar" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;" />
              </div>
              <User v-else :size="18" />
              <span>{{ authStore.isAuthenticated ? authStore.userName : 'Account' }}</span>
            </div>

            <!-- Account Dropdown Menu -->
            <div v-if="showAccountDropdown" class="account-dropdown-menu">
              <template v-if="!authStore.isAuthenticated">
                <div class="account-dropdown-header">
                  <h4>Welcome to Maya Sree</h4>
                  <p>Sign in to access your account & orders</p>
                </div>
                <div class="account-dropdown-actions">
                  <button type="button" class="btn-dropdown-primary" @click="openAuthModal('login')">Sign In</button>
                  <button type="button" class="btn-dropdown-secondary" @click="openAuthModal('register')">Create Account</button>
                </div>
              </template>
              <template v-else>
                <div class="account-dropdown-header" style="display: flex; align-items: center; gap: 10px;">
                  <div v-if="authStore.user?.avatar" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: 2px solid #6E1F3A; flex-shrink: 0;">
                    <img :src="authStore.user.avatar" alt="User Avatar" style="width: 100%; height: 100%; object-fit: cover;" />
                  </div>
                  <div>
                    <h4 style="margin: 0;">Hello, {{ authStore.userName }}</h4>
                    <p style="font-size: 0.75rem; color: #888; margin: 0;">{{ authStore.user?.email }}</p>
                  </div>
                </div>
                <ul class="account-dropdown-list">
                  <li><router-link to="/my-account?tab=profile" @click="showAccountDropdown = false">👤 Personal Profile</router-link></li>
                  <li><router-link to="/my-account?tab=orders" @click="showAccountDropdown = false">📦 My Orders</router-link></li>
                  <li><router-link to="/my-account?tab=wishlist" @click="showAccountDropdown = false">❤️ My Wishlist</router-link></li>
                  <li><router-link to="/my-account?tab=reviews" @click="showAccountDropdown = false">⭐ My Reviews</router-link></li>
                  <li><router-link to="/my-account?tab=addresses" @click="showAccountDropdown = false">📍 Address Book</router-link></li>
                  <li class="dropdown-divider"></li>
                  <li><button type="button" class="logout-btn-link" @click="handleLogout">🚪 Sign Out</button></li>
                </ul>
              </template>
            </div>
          </div>

          <router-link to="/my-account?tab=wishlist" class="action-item" title="Wishlist">
            <div class="cart-icon-wrapper">
              <Heart :size="18" />
              <span class="cart-badge" v-if="wishlistCount">{{ wishlistCount }}</span>
            </div>
            <span>Wishlist</span>
          </router-link>

          <router-link to="/cart" class="action-item" title="Shopping Cart">
            <div class="cart-icon-wrapper">
              <ShoppingBag :size="18" />
              <span class="cart-badge" v-if="cartCount">{{ cartCount }}</span>
            </div>
            <span>Cart</span>
          </router-link>

          <a href="https://wa.me/919944285102" target="_blank" class="action-item" title="WhatsApp Chat">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 18px; height: 18px; fill: #25D366; margin-bottom: 4px;">
              <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
            </svg>
            <span>WhatsApp</span>
          </a>
        </div>
      </div>

      <!-- Sticky Mobile Search Bar -->
      <div class="mobile-search-bar-container mobile-only" ref="searchContainerMobileRef">
        <form class="search-form mobile-search-form" @submit.prevent="executeSearch">
          <input 
            type="text" 
            v-model="searchQuery" 
            placeholder="Search - Trending Blouses, ReadyMade Blouses, Stretchable Blouses..." 
            class="search-input"
            @focus="showSuggestionsMobile = true"
          >
          <button type="submit" class="search-btn"><Search :size="16" /></button>
        </form>

        <!-- Search Suggestions Dropdown Overlay for Mobile -->
        <div v-if="showSuggestionsMobile" class="search-suggestions-dropdown search-suggestions-dropdown--mobile">
          <!-- Top Categories -->
          <div v-if="suggestionCategories.length > 0" class="suggestions-section">
            <div class="suggestions-header">
              <span class="suggestions-icon">🏷️</span>
              <h4>TOP CATEGORIES</h4>
            </div>
            <div class="suggestions-categories-grid">
              <router-link 
                v-for="cat in suggestionCategories" 
                :key="cat.id || cat.name" 
                :to="cat.link"
                class="suggestion-category-tag"
                @click="showSuggestionsMobile = false"
              >
                <img :src="cat.image" :alt="cat.name" class="suggestion-cat-img" @error="$event.target.src = '/asset/product-placeholder.jpg'">
                <span>{{ cat.name }}</span>
              </router-link>
            </div>
          </div>

          <!-- Best Selling Products -->
          <div class="suggestions-section">
            <div class="suggestions-header">
              <span class="suggestions-icon">🔥</span>
              <h4>BEST SELLING PRODUCTS</h4>
            </div>
            <div class="suggestions-products-list">
              <router-link 
                v-for="prod in suggestionProducts" 
                :key="prod.id" 
                :to="`/products/${prod.uuid}`"
                class="suggestion-product-item"
                @click="showSuggestionsMobile = false"
              >
                <div class="suggestion-prod-img-wrapper">
                  <img :src="getPrimaryImage(prod)" :alt="prod.name" class="suggestion-prod-img">
                </div>
                <div class="suggestion-prod-info">
                  <h5>{{ prod.name }}</h5>
                  <span class="suggestion-prod-price">₹{{ prod.selling_price }}</span>
                </div>
                <span class="suggestion-prod-view-link">View ➔</span>
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigation Menu (Desktop Subheader) -->
      <nav class="desktop-navigation desktop-only">
        <ul class="nav-links">
          <template v-for="cat in categories" :key="cat.id">
            <li v-if="cat.children && cat.children.length > 0" class="has-dropdown">
              <router-link :to="`/shop?category_id=${cat.id}`">
                {{ cat.name }} <ChevronDown :size="14" />
              </router-link>
              <ul class="dropdown-menu">
                <li v-for="child in cat.children" :key="child.id">
                  <router-link :to="`/shop?category_id=${child.id}`" class="dropdown-item-link">
                    <img
                      :src="formatCategoryImageUrl(child.image)"
                      :alt="child.name"
                      class="dropdown-item-img"
                      @error="$event.target.src = '/asset/product-placeholder.jpg'"
                    />
                    <span>{{ child.name }}</span>
                  </router-link>
                </li>
              </ul>
            </li>
            <li v-else>
              <router-link :to="`/shop?category_id=${cat.id}`">{{ cat.name }}</router-link>
            </li> 
          </template>
          <li><router-link to="/shop?category=trending">Trending Now</router-link></li>
          <li><router-link to="/about-us">About Us</router-link></li>
        </ul>
      </nav>
    </header>

    <!-- Mobile Drawer Overlay -->
    <div v-if="mobileDrawerOpen" class="storefront-drawer-overlay" @click="mobileDrawerOpen = false"></div>
    
    <!-- Mobile Navigation Drawer -->
    <div class="storefront-drawer" :class="{ active: mobileDrawerOpen }">
      <div class="drawer-header">
        <div class="logo-text">
          <span class="brand-name" style="font-size: 1.15rem;">MAYA SREE FASHION</span>
        </div>
        <button class="drawer-close" @click="mobileDrawerOpen = false">✕</button>
      </div>
      <nav class="drawer-nav">
        <router-link to="/" class="drawer-nav-link" active-class="active" exact @click="mobileDrawerOpen = false">🏠 Home</router-link>
        <a href="/shop" class="drawer-nav-link" :class="{ active: route.path === '/shop' }" @click.prevent="handleMobileShopClick">🛍️ Shop</a>
        <router-link to="/my-account" class="drawer-nav-link" active-class="active" @click="mobileDrawerOpen = false">👤 My Account</router-link>
        <router-link v-if="authStore.isAdminUser" to="/admin" class="drawer-nav-link admin-btn" @click="mobileDrawerOpen = false">⚙️ Admin Dashboard</router-link>
      </nav>
      <div class="drawer-footer">
        <p>📞 Helpline: 99442 85102</p>
        <p>📍 Tirupur, Tamil Nadu</p>
      </div>
    </div>

    <!-- Mobile Fixed Bottom Navigation Bar -->
    <div class="storefront-bottom-nav">
      <router-link to="/" class="bottom-nav-item" active-class="active" exact>
        <Home :size="20" class="nav-icon-svg" />
        <span class="nav-text">Home</span>
      </router-link>
      <a href="/shop" class="bottom-nav-item" :class="{ active: route.path === '/shop' }" @click.prevent="handleMobileShopClick">
        <Store :size="20" class="nav-icon-svg" />
        <span class="nav-text">Shop</span>
      </a>
      <router-link to="/my-account?tab=wishlist" class="bottom-nav-item" active-class="active">
        <div class="cart-icon-wrapper" style="display: flex; flex-direction: column; align-items: center;">
          <Heart :size="20" class="nav-icon-svg" />
          <span class="badge" v-if="wishlistCount">{{ wishlistCount }}</span>
        </div>
        <span class="nav-text">Wishlist</span>
      </router-link>
      <router-link to="/cart" class="bottom-nav-item" active-class="active">
        <div class="cart-icon-wrapper" style="display: flex; flex-direction: column; align-items: center;">
          <ShoppingBag :size="20" class="nav-icon-svg" />
          <span class="badge" v-if="cartCount">{{ cartCount }}</span>
        </div>
        <span class="nav-text">Cart</span>
      </router-link>
      <router-link to="/my-account" class="bottom-nav-item" active-class="active">
        <User :size="20" class="nav-icon-svg" />
        <span class="nav-text">Profile</span>
      </router-link>
    </div>

    <!-- Global Floating WhatsApp Widget -->
    <a 
      href="https://wa.me/919944285102" 
      target="_blank" 
      class="whatsapp-floating-bubble-global" 
      :class="{ 'whatsapp-bubble-on-pdp': isProductDetailPage }"
      title="Chat on WhatsApp"
    >
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="whatsapp-bubble-icon">
        <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
      </svg>
    </a>

    <!-- Main View Content -->
    <main class="storefront-main" :class="{ 'storefront-main--full-width': isHomePage }">
      <div class="storefront-container" :class="{ 'storefront-container--full-width': isHomePage }">
        <router-view @update-cart-count="getCartCount" @update-wishlist-count="getWishlistCount"></router-view>
      </div>
    </main>

    <!-- Multi-Column Footer -->
    <footer class="storefront-footer">
      <div class="storefront-footer__container">
        <!-- Brand Intro -->
        <div class="storefront-footer__col">
          <div class="storefront-logo" style="margin-bottom: var(--spacing-sm);">
            <div class="logo-text">
              <span class="brand-name" style="color: #fff;">MAYA SREE FASHION</span>
            </div>
          </div>
          <p style="color: #c9b1bd; font-size: 0.85rem; line-height: 1.6;">
            A Mother's Dream That Became A Fashion Legacy. Discover premium Indian ethnic wear, sarees, kurtis, and stretchable ready-made blouses designed for ultimate elegance.
          </p>
        </div>

        <!-- Shop Categories Links -->
        <div class="storefront-footer__col">
          <h4 class="storefront-footer__title">Collections</h4>
          <ul class="storefront-footer__list">
            <li><router-link to="/shop?category=womens">Womens wear</router-link></li>
            <li><router-link to="/shop?category=kids">Kids wear</router-link></li>
            <li><router-link to="/shop?category=mens">Mens wear</router-link></li>
          </ul>
        </div>

        <!-- Help Info -->
        <div class="storefront-footer__col">
          <h4 class="storefront-footer__title">Customer Support</h4>
          <ul class="storefront-footer__list">
            <li><router-link to="/my-account?tab=orders">Track Orders</router-link></li>
            <li><router-link to="/about-us">About Us</router-link></li>
            <li><router-link to="/contact-us">Contact Us</router-link></li>
            <li><router-link to="/faq">FAQs</router-link></li>
          </ul>
        </div>

        <!-- Newsletter Subscription Form -->
        <div class="storefront-footer__col">
          <h4 class="storefront-footer__title">Newsletter Join</h4>
          <p style="color: #c9b1bd; font-size: 0.82rem; margin-bottom: var(--spacing-sm);">Subscribe to get early access alerts on collection launches.</p>
          <form @submit.prevent="subscribeNewsletter" style="display: flex; gap: var(--spacing-xs);">
            <input type="email" placeholder="Enter email..." class="form-input" style="flex: 1; padding: 0.35rem var(--spacing-sm); font-size: 0.85rem;" required />
            <button type="submit" class="btn btn--primary" style="padding: 0 1rem; font-size: 0.85rem;">Join</button>
          </form>
        </div>
      </div>
      <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1400px; margin: 0 auto; padding: var(--spacing-md) 40px; border-top: 1px solid #4a1936; margin-top: var(--spacing-lg); flex-wrap: wrap; gap: var(--spacing-md);">
        <div style="font-size: 0.8rem; color: #a18a96; display: flex; flex-direction: column; gap: 4px;">
          <div>© 2026 MAYA SREE FASHION. All Rights Reserved.</div>
          <div style="font-size: 0.76rem; color: #c9b1bd;">
            Designed &amp; Developed by 
            <a 
              href="https://futuremindstudio.com" 
              target="_blank" 
              rel="noopener noreferrer" 
              style="color: #D4AF37; text-decoration: none; font-weight: 500; transition: color 0.2s;" 
              onmouseover="this.style.color='#fff'" 
              onmouseout="this.style.color='#D4AF37'"
            >
              Future Mind Studio
            </a>
          </div>
        </div>
        <div style="display: flex; gap: var(--spacing-md); flex-wrap: wrap;">
          <router-link to="/privacy-policy" style="color: #a18a96; text-decoration: none; font-size: 0.78rem; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a18a96'">Privacy Policy</router-link>
          <router-link to="/terms-conditions" style="color: #a18a96; text-decoration: none; font-size: 0.78rem; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a18a96'">Terms & Conditions</router-link>
          <router-link to="/refund-policy" style="color: #a18a96; text-decoration: none; font-size: 0.78rem; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a18a96'">Refund Policy</router-link>
          <router-link to="/shipping-policy" style="color: #a18a96; text-decoration: none; font-size: 0.78rem; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a18a96'">Shipping Policy</router-link>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import { Search, User, Heart, ShoppingBag, MessageCircle, ChevronDown, Home, Store } from 'lucide-vue-next';
import StorefrontAnnouncementBar from '../components/StorefrontAnnouncementBar.vue';
import SplashScreen from '../components/SplashScreen.vue';
import WelcomeGiftModal from '../components/WelcomeGiftModal.vue';
import AuthModal from '../components/AuthModal.vue';
import { useAuthStore } from '../stores/auth';
import { useFestivalStore } from '../stores/festival';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();
const festivalStore = useFestivalStore();

const showAccountDropdown = ref(false);

const openAuthModal = (tab = 'login') => {
  showAccountDropdown.value = false;
  authStore.openAuthModal(tab);
};

const handleAccountClick = () => {
  if (authStore.isAuthenticated) {
    router.push('/my-account');
  } else {
    openAuthModal('login');
  }
};

const handleLogout = async () => {
  showAccountDropdown.value = false;
  await authStore.logout();
  router.push('/');
};

const isHomePage = computed(() => {
  return route.name === 'storefront.home' || route.path === '/';
});

const isProductDetailPage = computed(() => {
  return route.name === 'product-detail' || (route.path && route.path.includes('/products/'));
});

const isAnnouncementSticky = ref(false);
const isAnnouncementEnabled = ref(false);

const handleAnnouncementConfig = (config) => {
  isAnnouncementSticky.value = !!(config.is_enabled && config.is_sticky && config.active_count > 0);
  isAnnouncementEnabled.value = !!(config.is_enabled && config.active_count > 0);
};

const cartCount = ref(0);
const wishlistCount = ref(0);
const mobileDrawerOpen = ref(false);

const handleMobileShopClick = () => {
  mobileDrawerOpen.value = false;
  if (route.path === '/shop') {
    window.dispatchEvent(new CustomEvent('open-mobile-categories'));
  } else {
    router.push({ path: '/shop', query: { open_categories: '1' } });
  }
};
const searchQuery = ref('');
const categories = ref([]);

const showSuggestions = ref(false);
const showSuggestionsMobile = ref(false);
const searchContainerRef = ref(null);
const searchContainerMobileRef = ref(null);

const formatCategoryImageUrl = (imagePath) => {
  if (!imagePath || typeof imagePath !== 'string') return '/asset/product-placeholder.jpg';
  const trimmed = imagePath.trim();
  if (trimmed.startsWith('http://') || trimmed.startsWith('https://') || trimmed.startsWith('data:')) {
    return trimmed;
  }
  if (trimmed.startsWith('/')) {
    return trimmed;
  }
  if (trimmed.startsWith('storage/') || trimmed.startsWith('asset/')) {
    return `/${trimmed}`;
  }
  return `/storage/${trimmed}`;
};

const suggestionCategories = computed(() => {
  if (categories.value && categories.value.length > 0) {
    // Flatten both root categories and child categories loaded from the database table
    const allCategories = [];
    categories.value.forEach(cat => {
      allCategories.push(cat);
      if (cat.children && Array.isArray(cat.children)) {
        cat.children.forEach(child => allCategories.push(child));
      }
    });

    return allCategories.slice(0, 8).map(cat => {
      const displayName = cat.name.replace('Stretchable ', '');
      const storageImage = formatCategoryImageUrl(cat.image);

      return {
        id: cat.id,
        name: displayName,
        link: `/shop?category_id=${cat.id}`,
        image: storageImage
      };
    });
  }

  return [];
});

const suggestionProducts = ref([]);

const fetchSuggestionProducts = async () => {
  try {
    const response = await axios.get('/api/storefront/products', {
      params: { is_bestseller: 1, per_page: 3 }
    });
    if (response.data && response.data.success) {
      suggestionProducts.value = response.data.data;
    }
    if (suggestionProducts.value.length === 0) {
      const responseFallback = await axios.get('/api/storefront/products', {
        params: { per_page: 3 }
      });
      if (responseFallback.data && responseFallback.data.success) {
        suggestionProducts.value = responseFallback.data.data;
      }
    }
  } catch (err) {
    console.error('Failed to load suggestion products:', err);
  }
};

const getPrimaryImage = (product) => {
  if (product.images && product.images.length > 0) {
    return product.images[0].image_path;
  }
  return '/asset/profile/logo.png';
};

const handleClickOutside = (event) => {
  if (searchContainerRef.value && !searchContainerRef.value.contains(event.target)) {
    showSuggestions.value = false;
  }
  if (searchContainerMobileRef.value && !searchContainerMobileRef.value.contains(event.target)) {
    showSuggestionsMobile.value = false;
  }
};

const showSplash = ref(false);
const isInitialLoad = ref(true);

const triggerSplash = (duration) => {
  showSplash.value = true;
  setTimeout(() => {
    showSplash.value = false;
  }, duration);
};

// Watch route changes
watch(
  () => route.path,
  (newPath) => {
    // When opening a product detail view, trigger the splash screen as transition loader
    if (newPath && newPath.includes('/products/')) {
      triggerSplash(1000);
    }
  }
);

const getCartCount = () => {
  try {
    const items = JSON.parse(localStorage.getItem('vibe_cart_items') || '[]');
    cartCount.value = items.reduce((acc, item) => acc + item.quantity, 0);
  } catch (err) {
    cartCount.value = 0;
  }
};

const getWishlistCount = () => {
  try {
    const items = JSON.parse(localStorage.getItem('vibe_wishlist_items') || '[]');
    wishlistCount.value = items.length;
  } catch (err) {
    wishlistCount.value = 0;
  }
};

const executeSearch = () => {
  if (searchQuery.value.trim()) {
    router.push({ path: '/shop', query: { search: searchQuery.value } });
  }
};

const alertAboutUs = () => {
  alert('Maya Sree Fashion - Premium traditional clothing since 2021. Designed and crafted in Tirupur, Tamil Nadu.');
};

const subscribeNewsletter = () => {
  alert('✓ Thank you for subscribing! Check your email inbox for discount codes.');
};

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/storefront/categories');
    if (response.data.success) {
      categories.value = response.data.data;
    }
  } catch (err) {
    console.error('Failed to fetch categories:', err);
  }
};

const handleContextMenu = (e) => {
  e.preventDefault();
};

const isScrolled = ref(false);

const handleLayoutScroll = () => {
  const scrollTop = window.scrollY || document.documentElement.scrollTop;
  isScrolled.value = scrollTop > 20;
};

onMounted(() => {
  if (isInitialLoad.value) {
    triggerSplash(3400); // 3.4s cinematic splash sequence on initial load
    isInitialLoad.value = false;
  }
  if (authStore.token) {
    authStore.fetchUser();
  }
  festivalStore.fetchFestivalConfig();
  getCartCount();
  getWishlistCount();
  fetchCategories();
  fetchSuggestionProducts();
  window.addEventListener('contextmenu', handleContextMenu);
  window.addEventListener('click', handleClickOutside);
  window.addEventListener('scroll', handleLayoutScroll, { passive: true });
});

onUnmounted(() => {
  window.removeEventListener('contextmenu', handleContextMenu);
  window.removeEventListener('click', handleClickOutside);
  window.removeEventListener('scroll', handleLayoutScroll);
});
</script>

<style>
/* Storefront Base Layout System Rules */
.storefront-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background: var(--cream-bg);
  color: var(--color-text-primary); 
}
.storefront-announcement {
  background: var(--color-primary);
  color: var(--blush-bg);
  font-size: 0.8rem;
  font-weight: 500;
  text-align: center;
  padding: 0.4rem 1rem;
  display: flex;
  justify-content: center;
  gap: 0.8rem;
  letter-spacing: 0.03em;
}
.storefront-announcement__divider {
  opacity: 0.5;
}
.storefront-header {
  background: rgba(255, 252, 247, 0.95);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--color-border);
  position: sticky;
  top: 0;
  z-index: 1000;
  padding: var(--spacing-sm) 0;
  transition: box-shadow 0.25s ease, background-color 0.25s ease;
}
.storefront-layout--scrolled .storefront-header {
  background: rgba(255, 252, 247, 0.98);
  box-shadow: 0 4px 20px rgba(128, 0, 32, 0.06);
}
.storefront-header__container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
/* Brand Logo */
.brand-logo .logo-link {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Header Account Wrapper & Dropdown */
.header-account-wrapper {
    position: relative;
    display: inline-block;
}
.account-dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    width: 240px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(74, 25, 54, 0.15);
    border: 1px solid rgba(212, 175, 55, 0.25);
    padding: 1rem;
    z-index: 1100;
    animation: slideDownFade 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.account-dropdown-header {
    border-bottom: 1px solid #f0e6eb;
    padding-bottom: 0.6rem;
    margin-bottom: 0.6rem;
    text-align: left;
}
.account-dropdown-header h4 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--color-primary);
    margin: 0 0 2px 0;
}
.account-dropdown-header p {
    font-family: 'Poppins', sans-serif;
    font-size: 0.78rem;
    color: #666666;
    margin: 0;
}
.account-dropdown-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.btn-dropdown-primary {
    width: 100%;
    padding: 0.5rem;
    background: var(--color-primary);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.825rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-dropdown-primary:hover {
    background: #361126;
}
.btn-dropdown-secondary {
    width: 100%;
    padding: 0.5rem;
    background: #faf5f0;
    color: var(--color-primary);
    border: 1px solid rgba(74, 25, 54, 0.2);
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.825rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-dropdown-secondary:hover {
    background: #f0e6eb;
}
.account-dropdown-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.account-dropdown-list li a,
.logout-btn-link {
    display: block;
    width: 100%;
    text-align: left;
    padding: 0.45rem 0.6rem;
    color: var(--color-text-primary);
    font-family: 'Poppins', sans-serif;
    font-size: 0.825rem;
    font-weight: 500;
    text-decoration: none;
    border-radius: 6px;
    background: transparent;
    border: none;
    cursor: pointer;
    transition: background-color 0.15s, color 0.15s;
    box-sizing: border-box;
}
.account-dropdown-list li a:hover,
.logout-btn-link:hover {
    background-color: #faf5f0;
    color: var(--color-primary);
}
.dropdown-divider {
    height: 1px;
    background-color: #f0e6eb;
    margin: 0.3rem 0;
}
.header-logo-img {
    height: 48px;
    width: 48px;
    object-fit: contain;
    border-radius: 50%;
    border: 1.5px solid var(--color-secondary);
    background-color: #ffffff;
}
.logo-text {
    display: flex;
    flex-direction: column;
}
.brand-name {
    font-family: var(--font-family-heading);
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--color-primary);
    letter-spacing: 2px;
    line-height: 1.1;
}
.brand-sub {
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--color-secondary);
    letter-spacing: 4px;
}

/* Search Bar */
.search-bar-container {
    flex: 1;
    max-width: 440px;
    margin: 0 var(--spacing-md);
    position: relative;
}
.search-form {
    display: flex;
    align-items: center;
    border: 1px solid rgba(17, 17, 17, 0.6);
    border-radius: 30px;
    padding: 2px 4px;
    width: 100%;
    background-color: #FAF5F0 !important;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02);
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.search-form:focus-within {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px rgba(110, 31, 58, 0.1);
}
.search-input {
    flex: 1;
    border: none;
    padding: 6px 14px;
    font-size: 0.825rem;
    background: transparent;
    outline: none;
    font-family: 'Poppins', sans-serif;
    color: var(--color-text-primary);
}
.search-input::placeholder {
    color: rgba(73, 59, 84, 0.55);
    font-size: 0.8rem;
}
.search-btn {
    width: 32px;
    height: 32px;
    background: transparent;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.2s ease, opacity 0.2s ease;
    margin-left: auto;
    padding: 0 4px 0 0;
    flex-shrink: 0;
}
.search-btn:hover {
    background: transparent;
    transform: scale(1.1);
    opacity: 0.8;
}
.search-btn svg {
    color: #111111;
    width: 18px;
    height: 18px;
}

/* Suggestions dropdown styles */
.search-suggestions-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    width: 100%;
    background-color: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    padding: 24px;
    z-index: 1000;
    border: 1px solid rgba(73, 59, 84, 0.06);
    animation: slideDownFade 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes slideDownFade {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.suggestions-section {
    margin-bottom: 24px;
}
.suggestions-section:last-child {
    margin-bottom: 0;
}
.suggestions-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
    text-align: left;
}
.suggestions-icon {
    font-size: 1rem;
}
.suggestions-header h4 {
    font-family: 'Poppins', sans-serif;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--color-primary);
    letter-spacing: 1.5px;
    margin: 0;
}
.suggestions-categories-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}
.suggestion-category-tag {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background-color: #FAF8F5;
    border: 1px solid rgba(212, 175, 55, 0.25);
    border-radius: 30px;
    padding: 6px 16px 6px 8px;
    color: var(--color-primary);
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 0.82rem;
    font-weight: 600;
    transition: transform 0.2s, background-color 0.2s, border-color 0.2s;
}
.suggestion-category-tag:hover {
    background-color: #FAF5F0;
    border-color: var(--color-secondary);
    transform: translateY(-1px);
}
.suggestion-cat-img {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid rgba(212, 175, 55, 0.15);
}
.suggestions-products-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.suggestion-product-item {
    display: flex;
    align-items: center;
    gap: 16px;
    background-color: #FAF8F5;
    border: 1px solid rgba(212, 175, 55, 0.15);
    border-radius: 12px;
    padding: 10px 16px;
    text-decoration: none;
    color: inherit;
    transition: background-color 0.2s, border-color 0.2s;
    text-align: left;
}
.suggestion-product-item:hover {
    background-color: #FAF5F0;
    border-color: var(--color-secondary);
}
.suggestion-prod-img-wrapper {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}
.suggestion-prod-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.suggestion-prod-info {
    flex: 1;
}
.suggestion-prod-info h5 {
    font-family: 'Poppins', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--color-text-primary);
    margin: 0 0 2px 0;
}
.suggestion-prod-price {
    font-family: 'Poppins', sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--color-primary);
}
.suggestion-prod-view-link {
    font-size: 0.8rem;
    font-weight: 600;
    color: #888888;
    transition: color 0.2s;
}
.suggestion-product-item:hover .suggestion-prod-view-link {
    color: var(--color-primary);
}

/* Header Actions */
.header-actions {
    display: flex;
    align-items: center;
    gap: 20px;
}
.action-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 0.72rem;
    color: var(--color-text-secondary);
    font-weight: 600;
    text-decoration: none;
}
.action-item i {
    font-size: 1.3rem;
    margin-bottom: 4px;
    color: var(--color-primary);
}
.action-item:hover i {
    color: var(--color-primary-hover);
}
.cart-icon-wrapper {
    position: relative;
    display: inline-block;
}
.cart-badge {
    position: absolute;
    top: -5px;
    right: -10px;
    background-color: var(--color-primary);
    color: #ffffff;
    font-size: 0.65rem;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    border: 1px solid #ffffff;
}
.whatsapp-btn-header {
    background-color: #25d366;
    color: #ffffff;
    padding: 10px 18px;
    border-radius: 30px;
    font-size: 0.82rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(37, 211, 102, 0.2);
    transition: transform 0.2s, background-color 0.2s;
}
.whatsapp-btn-header:hover {
    background-color: #20ba59;
    transform: translateY(-2px);
}

/* Desktop sub-navigation */
.desktop-navigation {
    border-top: 1px solid var(--color-border);
    border-bottom: 1px solid var(--color-border);
    background-color: #ffffff;
    width: 100%;
}
.nav-links {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 12px 40px;
    list-style: none;
}
.nav-links > li {
    position: relative;
    padding: 0 18px;
}
.nav-links > li > a {
    font-weight: 500;
    font-size: 0.9rem;
    color: var(--color-text-primary);
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
}
.nav-links > li > a:hover {
    color: var(--color-primary);
}
.dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    left: 50%;
    transform: translateX(-50%) translateY(8px);
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: var(--shadow-md);
    border: 1px solid var(--color-border);
    padding: 8px;
    width: max-content;
    min-width: 220px;
    display: flex;
    flex-direction: column;
    gap: 2px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.25s ease;
    z-index: 100;
    list-style: none;
}
.dropdown-menu::before {
    content: '';
    position: absolute;
    top: -6px;
    left: 50%;
    transform: translateX(-50%) rotate(45deg);
    width: 12px;
    height: 12px;
    background-color: #ffffff;
    border-top: 1px solid var(--color-border);
    border-left: 1px solid var(--color-border);
}
.has-dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0);
}
.dropdown-menu li a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 12px;
    font-size: 0.85rem;
    color: var(--color-text-primary);
    text-decoration: none;
    white-space: nowrap;
    border-radius: 8px;
    transition: background-color 0.2s, padding-left 0.2s, color 0.2s;
    text-align: left;
}
.dropdown-item-img {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    object-fit: cover;
    flex-shrink: 0;
    border: 1px solid var(--color-border);
    background-color: var(--blush-bg);
}
.dropdown-menu li a:hover {
    background-color: var(--blush-bg);
    color: var(--color-primary);
    padding-left: 16px;
}
.storefront-action-btn .badge {
  position: absolute;
  top: -8px;
  right: -8px;
  font-size: 0.6rem;
  padding: 2px 5px;
  border-radius: 50%;
  color: #fff;
  font-weight: bold;
}
.storefront-main {
    flex: 1;
    padding: var(--spacing-lg) 40px;
}
/* .storefront-container-fluid {
    max-width: 1400px;
    margin: 0 auto;
} */
.storefront-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 40px;
}
.storefront-footer {
  background: #2d051c; /* Deep Maroon / Plum */
  border-top: 1px solid #4a1936;
  padding: var(--spacing-xl) 0 var(--spacing-md);
  color: var(--blush-bg);
}
.storefront-footer__container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 40px;
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 2fr;
  gap: var(--spacing-xl);
}
.storefront-footer__col {
  display: flex;
  flex-direction: column;
}
.storefront-footer__title {
  color: #fff;
  font-size: 0.95rem;
  font-weight: 700;
  margin-bottom: var(--spacing-md);
  letter-spacing: 0.05em;
  text-transform: uppercase;
}
.storefront-footer__list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: var(--spacing-xs);
}
.storefront-footer__list a {
  color: #c9b1bd;
  text-decoration: none;
  font-size: 0.85rem;
  transition: color 0.2s;
}
.storefront-footer__list a:hover {
  color: #fff;
}

/* --- Mobile Responsive Additions --- */
.mobile-only {
  display: none;
}
.mobile-hamburger {
  display: none;
  font-size: 1.6rem;
  color: var(--color-primary);
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px;
}

.desktop-only {
  display: inline-flex;
}

/* Mobile Bottom Navigation Bar */
.storefront-bottom-nav {
  display: none;
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  height: 64px;
  background: rgba(255, 252, 247, 0.95);
  backdrop-filter: blur(10px);
  border-top: 1px solid var(--color-border);
  box-shadow: 0 -4px 20px rgba(74, 14, 46, 0.05);
  z-index: 999;
  justify-content: space-around;
  align-items: center;
  padding: 0 8px;
}

.bottom-nav-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  color: var(--color-text-secondary);
  font-size: 0.7rem;
  font-weight: 500;
  position: relative;
  flex: 1;
  height: 100%;
  transition: color var(--transition-fast), transform var(--transition-fast);
}

.bottom-nav-item.active {
  color: var(--color-primary);
  font-weight: 600;
}

.nav-icon-svg {
  margin-bottom: 3px;
  transition: transform 0.2s ease;
}

.bottom-nav-item.active .nav-icon-svg {
  transform: translateY(-2px);
}

.bottom-nav-item .badge {
  position: absolute;
  top: -4px;
  right: -8px;
  font-size: 0.65rem;
  background: var(--color-primary);
  color: #fff;
  font-weight: 700;
  width: 16px;
  height: 16px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #fff;
}

/* Global Floating WhatsApp Bubble */
.whatsapp-floating-bubble-global {
  position: fixed;
  bottom: 24px; /* Default desktop positioning */
  right: 24px;
  background-color: #25d366;
  color: #ffffff;
  width: 60px; /* Large format size */
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 24px rgba(37, 211, 102, 0.3);
  z-index: 1005; /* High z-index to stay visible above layout overlays */
  transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.3s, box-shadow 0.3s;
  cursor: pointer;
}

.whatsapp-floating-bubble-global::after {
  content: '';
  position: absolute;
  inset: -4px;
  border-radius: 50%;
  border: 2px solid #25d366;
  opacity: 0;
  animation: whatsapp-pulse 2.5s infinite;
  pointer-events: none;
}

.whatsapp-bubble-icon {
  width: 32px;
  height: 32px;
  fill: #ffffff;
  display: block;
  transition: transform 0.3s ease;
}

.whatsapp-floating-bubble-global:hover {
  transform: scale(1.25) rotate(10deg); /* Grow significantly larger and rotate on hover! */
  background-color: #20ba59;
  box-shadow: 0 16px 36px rgba(37, 211, 102, 0.55); /* Bigger, softer glow on hover */
}

.whatsapp-floating-bubble-global:hover .whatsapp-bubble-icon {
  transform: scale(1.15); /* Scale up the icon inside as well */
}

.whatsapp-floating-bubble-global:active {
  transform: scale(0.95);
}

@keyframes whatsapp-pulse {
  0% {
    transform: scale(1);
    opacity: 0.65;
  }
  50% {
    transform: scale(1.18);
    opacity: 0;
  }
  100% {
    transform: scale(1);
    opacity: 0;
  }
}

/* Mobile Drawer Styles */
.storefront-drawer-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  z-index: 1001;
  backdrop-filter: blur(2px);
}

.storefront-drawer {
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  width: 280px;
  background: #ffffff;
  z-index: 1002;
  box-shadow: 4px 0 20px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
  transform: translateX(-100%);
  transition: transform 0.3s ease;
}

.storefront-drawer.active {
  transform: translateX(0);
}

.drawer-header {
  padding: var(--spacing-md);
  border-bottom: 1px solid var(--color-border);
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: var(--blush-bg);
}

.drawer-close {
  background: none;
  border: none;
  font-size: 1.25rem;
  color: var(--color-primary);
  cursor: pointer;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  border: 1px solid var(--color-border);
}

.drawer-nav {
  display: flex;
  flex-direction: column;
  padding: var(--spacing-md) 0;
  flex: 1;
}

.drawer-nav-link {
  padding: var(--spacing-sm) var(--spacing-md);
  color: var(--color-text-primary);
  text-decoration: none;
  font-size: 1rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: var(--spacing-sm);
  transition: background-color 0.2s, color 0.2s;
}

.drawer-nav-link:hover, .drawer-nav-link.active {
  background: var(--blush-bg);
  color: var(--color-primary);
  font-weight: 600;
}

.drawer-nav-link.admin-btn {
  margin-top: auto;
  border-top: 1px solid var(--color-border);
  padding-top: var(--spacing-md);
  opacity: 0.9;
}

.drawer-footer {
  padding: var(--spacing-md);
  border-top: 1px solid var(--color-border);
  font-size: 0.75rem;
  color: var(--color-text-secondary);
  background: var(--blush-bg);
}

/* Tablet & Mobile Media Queries */
@media (max-width: 767px) {
  .storefront-announcement {
    flex-direction: column;
    gap: 4px;
    padding: 6px 12px;
  }
  .storefront-announcement__divider {
    display: none;
  }
  .mobile-hamburger {
    display: block;
  }
  .storefront-nav {
    display: none;
  }
  .desktop-only {
    display: none;
  }
  .mobile-only {
    display: block;
  }
  .storefront-bottom-nav {
    display: flex;
  }
  .storefront-layout {
    padding-bottom: 64px; /* Space for bottom nav */
  }
  .nav-links,
  .storefront-main,
  .storefront-container,
  .storefront-footer__container {
    padding-left: 16px;
    padding-right: 16px;
  }
  .storefront-header__container {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-left: 16px;
    padding-right: 16px;
    height: 56px;
  }
  .header-actions {
    gap: 16px;
  }
  .action-item span {
    display: none;
  }
  .brand-logo {
    position: static;
    transform: none;
    margin-left: 12px;
    margin-right: auto;
  }
  .brand-logo .brand-name {
    font-size: 1.1rem;
  }
  .brand-logo .brand-sub {
    font-size: 0.55rem;
    letter-spacing: 2px;
  }
  .header-logo-img {
    height: 36px;
    width: 36px;
  }
  .storefront-footer__container {
    grid-template-columns: 1fr;
    gap: var(--spacing-lg);
  }
  .storefront-bottom-nav {
    left: 0;
    right: 0;
  }
  .whatsapp-floating-bubble-global {
    bottom: 80px; /* Positions it nicely above the 64px bottom nav on normal pages */
    right: 16px;
    width: 54px; /* Touch-friendly and large on mobile */
    height: 54px;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.25);
    transition: bottom 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.3s, box-shadow 0.3s;
  }
  .whatsapp-floating-bubble-global.whatsapp-bubble-on-pdp {
    bottom: 140px; /* Elevated on Product Detail page so it never covers the sticky bottom Add to Cart bar */
  }
  .whatsapp-bubble-icon {
    width: 28px;
    height: 28px;
  }

  /* Sticky search styles inside media query */
  .mobile-search-bar-container {
    padding: 0 16px var(--spacing-sm) 16px;
    width: 100%;
    position: relative;
  }
  .mobile-search-form {
    display: flex;
    align-items: center;
    background-color: #FAF5F0 !important;
    border: 1px solid rgba(17, 17, 17, 0.6);
    border-radius: 30px;
    padding: 2px 4px;
    width: 100%;
    height: 38px;
  }
  .mobile-search-form .search-btn {
    width: 30px;
    height: 30px;
    background: transparent;
    border: none;
    border-radius: 0;
  }
  .search-suggestions-dropdown--mobile {
    width: calc(100% - 32px) !important;
    left: 16px !important;
    top: 54px !important;
    max-height: 70vh;
    overflow-y: auto;
    padding: 16px !important;
  }
  .search-form-icon {
    color: var(--color-text-secondary);
    display: flex;
    align-items: center;
    padding-left: 8px;
  }
  .search-addon-icons {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-right: 8px;
    color: var(--color-text-secondary);
  }
}

/* Vue Transition styling */
.splash-fade-enter-active,
.splash-fade-leave-active {
  transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

.splash-fade-enter-from,
.splash-fade-leave-to {
  opacity: 0;
}

.storefront-main--full-width {
  padding: 0 !important;
}

.storefront-container--full-width {
  max-width: 100% !important;
  padding: 0 !important;
  margin: 0 !important;
}
</style>
