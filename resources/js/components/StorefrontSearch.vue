<template>
  <div
    ref="containerRef"
    :class="['sf-search', { 'sf-search--mobile': mobile, 'sf-search--open': isOpen }]"
  >
    <form
      class="sf-search__form"
      role="search"
      @submit.prevent="submitSearch()"
    >
      <span class="sf-search__leading-icon" aria-hidden="true">
        <Sparkles :size="16" />
      </span>

      <input
        ref="inputRef"
        type="text"
        :value="modelValue"
        class="sf-search__input"
        :placeholder="animatedPlaceholder"
        aria-label="Search for Stretchable, Shimmer, Kalamkari Blouses"
        role="combobox"
        :aria-expanded="isOpen ? 'true' : 'false'"
        :aria-controls="dropdownId"
        autocomplete="off"
        @input="onInput"
        @focus="openDropdown"
        @keydown.esc="closeDropdown"
      />

      <button
        v-if="modelValue && modelValue.trim().length > 0"
        type="button"
        class="sf-search__clear-btn"
        aria-label="Clear search"
        @click="clearSearch"
      >
        <X :size="15" />
      </button>

      <button
        type="submit"
        class="sf-search__submit-btn"
        aria-label="Search"
      >
        <Search :size="16" />
      </button>
    </form>

    <transition name="sf-dropdown-fade">
      <div
        v-if="isOpen"
        :id="dropdownId"
        class="sf-search__dropdown"
        role="region"
        aria-label="Search suggestions"
      >
        <!-- Live Search Results (when user types 2+ characters) -->
        <div v-if="hasActiveQuery" class="sf-search__section">
          <div class="sf-search__section-header">
            <div class="sf-search__section-title">
              <Search :size="15" class="sf-search__title-icon" />
              <h3>Matching Products</h3>
            </div>
            <button
              type="button"
              class="sf-search__view-all"
              @click="submitSearch()"
            >
              View All <ArrowRight :size="13" />
            </button>
          </div>

          <div v-if="isSearching" class="sf-search__skeleton-list" aria-busy="true">
            <div v-for="n in 3" :key="n" class="sf-search__skeleton-row">
              <div class="sf-search__skeleton-thumb"></div>
              <div class="sf-search__skeleton-lines">
                <div class="sf-search__skeleton-line sf-search__skeleton-line--title"></div>
                <div class="sf-search__skeleton-line sf-search__skeleton-line--price"></div>
              </div>
            </div>
          </div>

          <div v-else-if="liveResults.length > 0" class="sf-search__products-list">
            <router-link
              v-for="prod in liveResults"
              :key="prod.id"
              :to="`/products/${prod.uuid}`"
              class="sf-search__product-card"
              @click="closeDropdown"
            >
              <div class="sf-search__product-thumb">
                <img
                  :src="getPrimaryImage(prod)"
                  :alt="prod.name"
                  loading="lazy"
                  @error="$event.target.src = '/asset/product-placeholder.jpg'"
                />
              </div>
              <div class="sf-search__product-info">
                <h4 class="sf-search__product-name">{{ prod.name }}</h4>
                <div class="sf-search__product-prices">
                  <span class="sf-search__price-sell">{{ formatSellingPrice(prod) }}</span>
                  <span v-if="formatMrpPrice(prod)" class="sf-search__price-mrp">{{ formatMrpPrice(prod) }}</span>
                </div>
              </div>
              <span class="sf-search__view-pill">
                View Product <ArrowRight :size="13" />
              </span>
            </router-link>
          </div>

          <div v-else class="sf-search__empty-query">
            No exact matches for "{{ modelValue.trim() }}". Try a trending category or popular search below.
          </div>
        </div>

        <!-- Trending Categories -->
        <div v-if="trendingCategories.length > 0" class="sf-search__section">
          <div class="sf-search__section-header">
            <div class="sf-search__section-title">
              <Tag :size="15" class="sf-search__title-icon sf-search__title-icon--filled" />
              <h3>Trending Categories</h3>
            </div>
            <router-link to="/shop" class="sf-search__view-all" @click="closeDropdown">
              View All <ArrowRight :size="13" />
            </router-link>
          </div>

          <div class="sf-search__categories-grid">
            <router-link
              v-for="cat in trendingCategories"
              :key="cat.id || cat.name"
              :to="cat.link"
              class="sf-search__category-card"
              @click="closeDropdown"
            >
              <div class="sf-search__category-img-wrap">
                <img
                  :src="cat.image"
                  :alt="cat.name"
                  loading="lazy"
                  @error="$event.target.src = '/asset/product-placeholder.jpg'"
                />
              </div>
              <span class="sf-search__category-name">{{ cat.name }}</span>
            </router-link>
          </div>
        </div>

        <!-- Popular Searches -->
        <div class="sf-search__section">
          <div class="sf-search__section-header">
            <div class="sf-search__section-title">
              <Sparkles :size="15" class="sf-search__title-icon" />
              <h3>Popular Searches</h3>
            </div>
          </div>

          <div class="sf-search__popular-chips">
            <button
              v-for="term in popularSearches"
              :key="term"
              type="button"
              class="sf-search__chip"
              @click="selectPopularSearch(term)"
            >
              <TrendingUp :size="13" class="sf-search__chip-icon" />
              <span>{{ term }}</span>
            </button>
          </div>
        </div>

        <!-- Best Selling Products -->
        <div v-if="bestsellerProducts.length > 0" class="sf-search__section">
          <div class="sf-search__section-header">
            <div class="sf-search__section-title">
              <Tag :size="15" class="sf-search__title-icon sf-search__title-icon--filled" />
              <h3>Best Selling Products</h3>
            </div>
            <router-link to="/shop?sort=bestseller" class="sf-search__view-all" @click="closeDropdown">
              View All <ArrowRight :size="13" />
            </router-link>
          </div>

          <div class="sf-search__products-list">
            <router-link
              v-for="prod in bestsellerProducts"
              :key="prod.id"
              :to="`/products/${prod.uuid}`"
              class="sf-search__product-card"
              @click="closeDropdown"
            >
              <div class="sf-search__product-thumb">
                <img
                  :src="getPrimaryImage(prod)"
                  :alt="prod.name"
                  loading="lazy"
                  @error="$event.target.src = '/asset/product-placeholder.jpg'"
                />
              </div>
              <div class="sf-search__product-info">
                <h4 class="sf-search__product-name">{{ prod.name }}</h4>
                <div class="sf-search__product-prices">
                  <span class="sf-search__price-sell">{{ formatSellingPrice(prod) }}</span>
                  <span v-if="formatMrpPrice(prod)" class="sf-search__price-mrp">{{ formatMrpPrice(prod) }}</span>
                </div>
              </div>
              <span class="sf-search__view-pill">
                View Product <ArrowRight :size="13" />
              </span>
            </router-link>
          </div>
        </div>

        <!-- Explore Our Collection Promo Banner -->
        <div class="sf-search__promo">
          <div class="sf-search__promo-content">
            <h4 class="sf-search__promo-title">Explore Our Collection</h4>
            <p class="sf-search__promo-subtitle">Fashion for Every You</p>
            <router-link to="/shop" class="sf-search__promo-cta" @click="closeDropdown">
              Shop Now <ArrowRight :size="14" />
            </router-link>
          </div>
          <div class="sf-search__promo-media" aria-hidden="true">
            <img
              :src="'/asset/banner-1-right.png'"
              alt=""
              loading="lazy"
              @error="$event.target.src = '/asset/festive-collection.jpg'"
            />
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import { Search, Sparkles, Tag, TrendingUp, ArrowRight, X } from 'lucide-vue-next';

const props = defineProps({
  modelValue: {
    type: String,
    default: ''
  },
  categories: {
    type: Array,
    default: () => []
  },
  bestsellerProducts: {
    type: Array,
    default: () => []
  },
  mobile: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['update:modelValue']);

const router = useRouter();
const route = useRoute();

const containerRef = ref(null);
const inputRef = ref(null);
const isOpen = ref(false);
const isSearching = ref(false);
const liveResults = ref([]);
let searchTimer = null;

const placeholderPhrases = [
  'Search for Stretchable Blouses...',
  'Search for Shimmer Blouses...',
  'Search for Kalamkari Blouses...',
  'Search for Side Smocked Blouses...',
  'Search for Silk Cotton Blouses...',
  'Search for Bridal & Festive Blouses...'
];
const animatedPlaceholder = ref(placeholderPhrases[0]);
let typingTimer = null;
let phraseIdx = 0;
let charIdx = 0;
let isDeleting = false;

const stopTypingAnimation = () => {
  if (typingTimer) {
    clearTimeout(typingTimer);
    typingTimer = null;
  }
};

const runTypingStep = () => {
  if (props.modelValue && props.modelValue.length > 0) {
    stopTypingAnimation();
    return;
  }
  const currentPhrase = placeholderPhrases[phraseIdx];
  if (!isDeleting) {
    charIdx = Math.min(charIdx + 1, currentPhrase.length);
    animatedPlaceholder.value = currentPhrase.slice(0, charIdx) || ' ';
    if (charIdx === currentPhrase.length) {
      isDeleting = true;
      typingTimer = setTimeout(runTypingStep, 1400);
      return;
    }
    typingTimer = setTimeout(runTypingStep, 62);
  } else {
    charIdx = Math.max(charIdx - 1, 0);
    animatedPlaceholder.value = currentPhrase.slice(0, charIdx) || ' ';
    if (charIdx === 0) {
      isDeleting = false;
      phraseIdx = (phraseIdx + 1) % placeholderPhrases.length;
      typingTimer = setTimeout(runTypingStep, 350);
      return;
    }
    typingTimer = setTimeout(runTypingStep, 32);
  }
};

const startTypingAnimation = () => {
  stopTypingAnimation();
  if (typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) {
    animatedPlaceholder.value = 'Search for Stretchable, Shimmer, Kalamkari Blouses...';
    return;
  }
  if (props.modelValue && props.modelValue.length > 0) return;
  charIdx = 0;
  isDeleting = false;
  animatedPlaceholder.value = ' ';
  typingTimer = setTimeout(runTypingStep, 300);
};

const dropdownId = computed(() => (props.mobile ? 'sf-search-dropdown-mobile' : 'sf-search-dropdown-desktop'));
const trendingCategories = computed(() => props.categories.slice(0, 6));
const hasActiveQuery = computed(() => props.modelValue.trim().length >= 2);

const popularSearches = [
  'Readymade Blouse',
  'Silk Saree',
  'Cotton Blouse',
  'Ladies T-Shirt'
];

const openDropdown = () => {
  isOpen.value = true;
};

const closeDropdown = () => {
  isOpen.value = false;
};

const onInput = (event) => {
  const val = event.target.value;
  emit('update:modelValue', val);
  if (!isOpen.value) {
    isOpen.value = true;
  }
  scheduleLiveSearch(val);
};

const clearSearch = () => {
  emit('update:modelValue', '');
  liveResults.value = [];
  isSearching.value = false;
  if (searchTimer) clearTimeout(searchTimer);
  inputRef.value?.focus();
};

const scheduleLiveSearch = (query) => {
  if (searchTimer) clearTimeout(searchTimer);
  const trimmed = query.trim();
  if (trimmed.length < 2) {
    liveResults.value = [];
    isSearching.value = false;
    return;
  }

  isSearching.value = true;
  searchTimer = setTimeout(async () => {
    try {
      const response = await axios.get('/api/storefront/products', {
        params: { search: trimmed, per_page: 4 }
      });
      if (response.data && response.data.success) {
        liveResults.value = response.data.data || [];
      } else {
        liveResults.value = [];
      }
    } catch (err) {
      console.error('Live search failed:', err);
      liveResults.value = [];
    } finally {
      isSearching.value = false;
    }
  }, 260);
};

const submitSearch = (overrideTerm = null) => {
  const query = (overrideTerm !== null ? overrideTerm : props.modelValue).trim();
  if (!query) return;
  closeDropdown();
  router.push({ path: '/shop', query: { search: query } });
};

const selectPopularSearch = (term) => {
  emit('update:modelValue', term);
  submitSearch(term);
};

const getPrimaryImage = (product) => {
  if (product?.images && product.images.length > 0) {
    const path = product.images[0].image_path;
    if (path) return path;
  }
  return '/asset/product-placeholder.jpg';
};

const formatRupees = (val) => {
  const num = Math.round(parseFloat(val));
  if (isNaN(num)) return '0';
  return num.toLocaleString('en-IN');
};

const formatSellingPrice = (product) => {
  if (!product) return '₹0';
  if (product.variants && product.variants.length > 0) {
    const prices = product.variants
      .map(v => parseFloat(v.selling_price))
      .filter(p => !isNaN(p) && p > 0);
    if (prices.length > 0) {
      return `₹${formatRupees(Math.min(...prices))}`;
    }
  }
  const base = parseFloat(product.selling_price || product.min_price || 0);
  return `₹${formatRupees(base)}`;
};

const formatMrpPrice = (product) => {
  if (!product) return null;
  let mrp = parseFloat(product.mrp || product.regular_price || 0);
  let sell = parseFloat(product.selling_price || product.min_price || 0);

  if (product.variants && product.variants.length > 0) {
    const mrps = product.variants.map(v => parseFloat(v.mrp)).filter(m => !isNaN(m) && m > 0);
    const sells = product.variants.map(v => parseFloat(v.selling_price)).filter(s => !isNaN(s) && s > 0);
    if (mrps.length > 0) mrp = Math.min(...mrps);
    if (sells.length > 0) sell = Math.min(...sells);
  }

  if (mrp > sell && mrp > 0) {
    return `₹${formatRupees(mrp)}`;
  }
  return null;
};

const handleOutsideClick = (event) => {
  if (containerRef.value && !containerRef.value.contains(event.target)) {
    closeDropdown();
  }
};

watch(
  () => route.fullPath,
  () => {
    closeDropdown();
  }
);

watch(
  () => props.modelValue,
  (val) => {
    if (val && val.length > 0) {
      stopTypingAnimation();
    } else if (!typingTimer) {
      startTypingAnimation();
    }
  }
);

onMounted(() => {
  document.addEventListener('click', handleOutsideClick);
  startTypingAnimation();
});

onUnmounted(() => {
  document.removeEventListener('click', handleOutsideClick);
  if (searchTimer) clearTimeout(searchTimer);
  stopTypingAnimation();
});
</script>

<style scoped>
.sf-search {
  position: relative;
  width: 100%;
  flex: 1 1 auto;
  min-width: 0;
  max-width: 560px;
  margin: 0 28px;
}

.sf-search--mobile {
  max-width: 100%;
  margin: 0;
}

/* Search Input Pill */
.sf-search__form {
  width: 100%;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  gap: 8px;
  background-color: var(--color-surface, #ffffff);
  border: 1.5px solid var(--color-primary, #4a0e2e);
  border-radius: 9999px;
  padding: 4px 4px 4px 14px;
  min-height: 44px;
  box-shadow: 0 2px 10px rgba(74, 14, 46, 0.06);
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.sf-search__form:focus-within {
  border-color: var(--color-primary, #4a0e2e);
  box-shadow: 0 0 0 3px rgba(74, 14, 46, 0.1);
}

.sf-search__leading-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: var(--color-secondary, #d4af37);
  flex-shrink: 0;
}

.sf-search__input {
  flex: 1;
  min-width: 0;
  border: none;
  background: transparent;
  outline: none;
  font-family: 'Poppins', sans-serif;
  font-size: 0.85rem;
  color: var(--color-text-primary, #2d2d2d);
  padding: 6px 0;
}

.sf-search__input::placeholder {
  color: var(--color-text-secondary, #72626a);
  font-style: italic;
  font-size: 0.82rem;
}

.sf-search__clear-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: none;
  background: rgba(74, 14, 46, 0.08);
  color: var(--color-primary, #4a0e2e);
  cursor: pointer;
  flex-shrink: 0;
  transition: background-color 0.2s ease;
}

.sf-search__clear-btn:hover {
  background: rgba(74, 14, 46, 0.16);
}

.sf-search__submit-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: none;
  background-color: var(--color-primary, #4a0e2e);
  color: #ffffff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  flex-shrink: 0;
  box-shadow: 0 3px 10px rgba(74, 14, 46, 0.24);
  transition: background-color 0.2s ease, transform 0.15s ease;
}

.sf-search__submit-btn:hover {
  background-color: var(--color-primary-hover, #6c1945);
  transform: scale(1.04);
}

.sf-search__submit-btn:active {
  transform: scale(0.96);
}

/* Dropdown Container */
.sf-search__dropdown {
  position: absolute;
  top: calc(100% + 10px);
  left: 50%;
  transform: translateX(-50%);
  width: min(620px, 92vw);
  max-height: 78vh;
  overflow-y: auto;
  background-color: var(--color-bg, #fffcf7);
  border: 1px solid rgba(212, 175, 55, 0.28);
  border-radius: 20px;
  box-shadow: 0 18px 48px rgba(74, 14, 46, 0.14);
  padding: 20px;
  z-index: 1200;
  text-align: left;
}

.sf-search--mobile .sf-search__dropdown {
  left: 0;
  transform: none;
  width: 100%;
  max-height: 74vh;
  padding: 16px;
  border-radius: 18px;
}

/* Sections */
.sf-search__section {
  margin-bottom: 20px;
}

.sf-search__section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 12px;
}

.sf-search__section-title {
  display: flex;
  align-items: center;
  gap: 8px;
}

.sf-search__title-icon {
  color: var(--color-secondary, #d4af37);
  flex-shrink: 0;
}

.sf-search__title-icon--filled {
  fill: rgba(212, 175, 55, 0.22);
}

.sf-search__section-title h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--color-primary, #4a0e2e);
  margin: 0;
  line-height: 1.25;
}

.sf-search__view-all {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-family: 'Poppins', sans-serif;
  font-size: 0.78rem;
  font-weight: 600;
  color: var(--color-secondary-hover, #b59226);
  text-decoration: none;
  background: transparent;
  border: none;
  padding: 4px 2px;
  cursor: pointer;
  transition: color 0.2s ease, transform 0.2s ease;
}

.sf-search__view-all:hover {
  color: var(--color-primary, #4a0e2e);
  transform: translateX(2px);
}

/* Trending Categories Grid */
.sf-search__categories-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 10px;
}

.sf-search--mobile .sf-search__categories-grid {
  display: flex;
  overflow-x: auto;
  gap: 10px;
  padding-bottom: 4px;
  scrollbar-width: none;
}

.sf-search--mobile .sf-search__categories-grid::-webkit-scrollbar {
  display: none;
}

.sf-search__category-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  padding: 8px 6px;
  background-color: #ffffff;
  border: 1px solid rgba(212, 175, 55, 0.22);
  border-radius: 12px;
  text-decoration: none;
  color: var(--color-text-primary, #2d2d2d);
  transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.sf-search--mobile .sf-search__category-card {
  flex: 0 0 86px;
}

.sf-search__category-card:hover {
  transform: translateY(-2px);
  border-color: var(--color-secondary, #d4af37);
  box-shadow: 0 6px 16px rgba(74, 14, 46, 0.08);
}

.sf-search__category-img-wrap {
  width: 100%;
  aspect-ratio: 1 / 1;
  border-radius: 8px;
  overflow: hidden;
  background-color: #faf3e8;
}

.sf-search__category-img-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.sf-search__category-name {
  font-family: 'Poppins', sans-serif;
  font-size: 0.72rem;
  font-weight: 500;
  line-height: 1.25;
  text-align: center;
  color: var(--color-text-primary, #2d2d2d);
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Popular Searches Chips */
.sf-search__popular-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.sf-search__chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 36px;
  padding: 6px 14px;
  background-color: #ffffff;
  border: 1px solid rgba(212, 175, 55, 0.35);
  border-radius: 9999px;
  font-family: 'Poppins', sans-serif;
  font-size: 0.78rem;
  font-weight: 500;
  color: var(--color-text-primary, #2d2d2d);
  cursor: pointer;
  transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
}

.sf-search__chip:hover {
  background-color: #faf3e8;
  border-color: var(--color-secondary, #d4af37);
  transform: translateY(-1px);
}

.sf-search__chip-icon {
  color: var(--color-secondary-hover, #b59226);
  flex-shrink: 0;
}

/* Best Selling & Matching Products List */
.sf-search__products-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.sf-search__product-card {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 10px 14px;
  background-color: #ffffff;
  border: 1px solid rgba(212, 175, 55, 0.2);
  border-radius: 14px;
  text-decoration: none;
  color: inherit;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}

.sf-search__product-card:hover {
  background-color: #fffdf9;
  border-color: var(--color-secondary, #d4af37);
  box-shadow: 0 6px 18px rgba(74, 14, 46, 0.06);
}

.sf-search__product-thumb {
  width: 56px;
  height: 56px;
  border-radius: 10px;
  overflow: hidden;
  background-color: #faf3e8;
  flex-shrink: 0;
}

.sf-search__product-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.sf-search__product-info {
  flex: 1;
  min-width: 0;
}

.sf-search__product-name {
  font-family: 'Poppins', sans-serif;
  font-size: 0.86rem;
  font-weight: 600;
  color: var(--color-text-primary, #2d2d2d);
  margin: 0 0 4px 0;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.sf-search__product-prices {
  display: flex;
  align-items: baseline;
  gap: 8px;
}

.sf-search__price-sell {
  font-family: 'Poppins', sans-serif;
  font-size: 0.88rem;
  font-weight: 700;
  color: var(--color-primary, #4a0e2e);
}

.sf-search__price-mrp {
  font-family: 'Poppins', sans-serif;
  font-size: 0.78rem;
  color: var(--color-text-muted, #9c8a94);
  text-decoration: line-through;
}

.sf-search__view-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 14px;
  border: 1px solid var(--color-primary, #4a0e2e);
  border-radius: 9999px;
  font-family: 'Poppins', sans-serif;
  font-size: 0.76rem;
  font-weight: 600;
  color: var(--color-primary, #4a0e2e);
  white-space: nowrap;
  flex-shrink: 0;
  transition: background-color 0.2s ease, color 0.2s ease;
}

.sf-search__product-card:hover .sf-search__view-pill {
  background-color: var(--color-primary, #4a0e2e);
  color: #ffffff;
}

/* Promo Banner */
.sf-search__promo {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 18px 20px;
  border-radius: 16px;
  background: linear-gradient(135deg, #fbf4e4 0%, #f5e6c4 100%);
  border: 1px solid rgba(212, 175, 55, 0.35);
  overflow: hidden;
  position: relative;
}

.sf-search__promo-content {
  position: relative;
  z-index: 1;
}

.sf-search__promo-title {
  font-family: 'Playfair Display', serif;
  font-style: italic;
  font-size: 1.25rem;
  font-weight: 600;
  color: var(--color-primary, #4a0e2e);
  margin: 0 0 4px 0;
  line-height: 1.2;
}

.sf-search__promo-subtitle {
  font-family: 'Poppins', sans-serif;
  font-size: 0.82rem;
  color: var(--color-text-secondary, #72626a);
  margin: 0 0 12px 0;
}

.sf-search__promo-cta {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 38px;
  padding: 8px 18px;
  border-radius: 9999px;
  background-color: var(--color-primary, #4a0e2e);
  color: #ffffff;
  font-family: 'Poppins', sans-serif;
  font-size: 0.8rem;
  font-weight: 600;
  text-decoration: none;
  box-shadow: 0 4px 14px rgba(74, 14, 46, 0.22);
  transition: background-color 0.2s ease, transform 0.15s ease;
}

.sf-search__promo-cta:hover {
  background-color: var(--color-primary-hover, #6c1945);
  transform: translateY(-1px);
}

.sf-search__promo-media {
  width: 110px;
  height: 92px;
  border-radius: 12px;
  overflow: hidden;
  flex-shrink: 0;
}

.sf-search__promo-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top center;
  display: block;
}

/* Skeleton & Empty States */
.sf-search__skeleton-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.sf-search__skeleton-row {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 10px 14px;
  background: #ffffff;
  border-radius: 14px;
  border: 1px solid rgba(212, 175, 55, 0.15);
}

.sf-search__skeleton-thumb {
  width: 56px;
  height: 56px;
  border-radius: 10px;
  background: linear-gradient(90deg, #f3ece2 25%, #faf5ee 50%, #f3ece2 75%);
  background-size: 200% 100%;
  animation: sfShimmer 1.2s infinite;
}

.sf-search__skeleton-lines {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.sf-search__skeleton-line {
  height: 12px;
  border-radius: 6px;
  background: linear-gradient(90deg, #f3ece2 25%, #faf5ee 50%, #f3ece2 75%);
  background-size: 200% 100%;
  animation: sfShimmer 1.2s infinite;
}

.sf-search__skeleton-line--title {
  width: 68%;
}

.sf-search__skeleton-line--price {
  width: 34%;
}

.sf-search__empty-query {
  font-family: 'Poppins', sans-serif;
  font-size: 0.82rem;
  color: var(--color-text-secondary, #72626a);
  padding: 10px 14px;
  background: #ffffff;
  border-radius: 12px;
  border: 1px dashed rgba(212, 175, 55, 0.4);
}

@keyframes sfShimmer {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

/* Dropdown Transition */
.sf-dropdown-fade-enter-active,
.sf-dropdown-fade-leave-active {
  transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
}

.sf-dropdown-fade-enter-from,
.sf-dropdown-fade-leave-to {
  opacity: 0;
  transform: translateX(-50%) translateY(-6px);
}

.sf-search--mobile .sf-dropdown-fade-enter-from,
.sf-search--mobile .sf-dropdown-fade-leave-to {
  transform: translateY(-6px);
}

@media (max-width: 640px) {
  .sf-search__product-card {
    gap: 10px;
    padding: 10px;
  }

  .sf-search__view-pill {
    padding: 6px 10px;
    font-size: 0.72rem;
  }

  .sf-search__promo {
    padding: 14px 16px;
  }

  .sf-search__promo-media {
    width: 86px;
    height: 82px;
  }
}
</style>
