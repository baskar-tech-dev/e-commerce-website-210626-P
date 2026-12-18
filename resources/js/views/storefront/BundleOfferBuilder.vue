<template>
  <div class="bundle-builder-page">
    <div v-if="loading" class="bundle-builder-state">
      <p>Loading your combo builder...</p>
    </div>

    <div v-else-if="errorMsg" class="bundle-builder-state">
      <h2>Offer Unavailable</h2>
      <p>{{ errorMsg }}</p>
      <router-link to="/shop" class="btn btn--primary" style="margin-top: 16px;">Browse All Collections</router-link>
    </div>

    <template v-else-if="offer">
      <!-- Campaign Hero Header -->
      <header class="bundle-hero">
        <span class="bundle-hero__tag">LIMITED TIME COMBO</span>
        <h1 class="bundle-hero__title">{{ offer.customer_title }}</h1>
        <p v-if="offer.customer_description" class="bundle-hero__desc">{{ offer.customer_description }}</p>
      </header>

      <!-- Sticky Progress Bar with Selected Product Images -->
      <div class="bundle-progress-sticky" :style="{ top: stickyTopOffset + 'px' }">
        <BundleOfferProgress
          :selected-count="bundleStore.selectedCount"
          :required-count="bundleStore.requiredQuantity"
          :bundle-price="offer.offer_type === 'fixed_bundle' ? offer.bundle_price : null"
          :selected-items="bundleStore.selectedItems"
          @remove="bundleStore.removeItemFromBundle"
        />
      </div>

      <!-- Filter Bar + 1-Tap Quick Size Pills -->
      <div class="bundle-filters">
        <input
          type="text"
          v-model="search"
          @input="debouncedLoadProducts"
          placeholder="Search styles, colors, or SKU..."
          class="form-input"
          style="max-width: 380px;"
        />
        <div v-if="availableFilterSizes.length > 0" class="bundle-size-filter-bar" role="group" aria-label="Filter by Size">
          <button
            type="button"
            class="bundle-size-pill"
            :class="{ 'bundle-size-pill--active': selectedSizeFilter === '' }"
            @click="selectSizeFilter('')"
          >
            All Sizes
          </button>
          <button
            v-for="sz in availableFilterSizes"
            :key="sz"
            type="button"
            class="bundle-size-pill"
            :class="{ 'bundle-size-pill--active': selectedSizeFilter === sz }"
            @click="selectSizeFilter(sz)"
          >
            {{ sz }}
          </button>
        </div>
      </div>

      <div v-if="actionError" class="badge badge--danger" style="padding: 12px; margin-bottom: 16px; width: 100%; border-radius: 8px;">
        {{ actionError }}
      </div>

      <!-- Main Builder Grid -->
      <div class="bundle-layout">
        <div class="bundle-products-grid">
          <BundleOfferProductCard
            v-for="prod in products"
            :key="prod.id"
            :product="prod"
            :bundle-full="bundleStore.isBundleComplete"
            :already-selected="!offer.allow_duplicate_products && selectedProductIds.includes(prod.id)"
            :preferred-size="selectedSizeFilter"
            :required-count="bundleStore.requiredQuantity"
            @add="onAddItem"
          />
        </div>

        <!-- Desktop Sticky Summary Sidebar -->
        <div class="bundle-summary-col">
          <BundleOfferSummary
            :offer="offer"
            :items="bundleStore.selectedItems"
            :adding="addingToCart"
            @remove="bundleStore.removeItemFromBundle"
            @add-to-cart="addComboToCart"
          />
        </div>
      </div>

      <!-- Instant Tap Toast Feedback -->
      <Transition name="toast-fade">
        <div v-if="toastMsg" class="bundle-toast" role="status">
          {{ toastMsg }}
        </div>
      </Transition>

      <!-- Mobile Sticky Bottom Thumb-Reach Bar -->
      <div v-if="!showMobileBag" class="bundle-mobile-bar">
        <button
          type="button"
          class="bundle-mobile-bar__bag-btn"
          @click="showMobileBag = true"
        >
          <span class="bundle-mobile-bar__count">
            {{ bundleStore.selectedCount }}/{{ bundleStore.requiredQuantity }}
          </span>
          <span class="bundle-mobile-bar__bag-text">
            <template v-if="bundleStore.isBundleComplete && offer.offer_type === 'fixed_bundle'">
              View Bag · ₹{{ Number(offer.bundle_price).toLocaleString('en-IN') }}
            </template>
            <template v-else>
              View Bag
            </template>
          </span>
        </button>

        <button
          type="button"
          class="bundle-mobile-bar__cta"
          :disabled="!bundleStore.isBundleComplete || addingToCart"
          @click="addComboToCart"
        >
          <template v-if="addingToCart">Adding...</template>
          <template v-else-if="bundleStore.isBundleComplete">ADD COMBO TO CART</template>
          <template v-else>Pick {{ bundleStore.requiredQuantity - bundleStore.selectedCount }} More</template>
        </button>
      </div>

      <!-- Mobile Slide-Up Combo Bag Drawer -->
      <div
        v-if="showMobileBag"
        class="bundle-drawer-backdrop"
        @click="showMobileBag = false"
      >
        <div class="bundle-drawer-sheet" @click.stop>
          <div class="bundle-drawer-header">
            <span>Review Your Combo</span>
            <button
              type="button"
              class="bundle-drawer-close"
              @click="showMobileBag = false"
              aria-label="Close Combo Bag"
            >
              ✕
            </button>
          </div>
          <BundleOfferSummary
            :offer="offer"
            :items="bundleStore.selectedItems"
            :adding="addingToCart"
            @remove="bundleStore.removeItemFromBundle"
            @add-to-cart="addComboToCart"
          />
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { useBundleOfferStore } from '@/stores/bundleOffer';
import { useAuthStore } from '@/stores/auth';
import BundleOfferProgress from '@/components/storefront/BundleOfferProgress.vue';
import BundleOfferProductCard from '@/components/storefront/BundleOfferProductCard.vue';
import BundleOfferSummary from '@/components/storefront/BundleOfferSummary.vue';

const route = useRoute();
const router = useRouter();
const bundleStore = useBundleOfferStore();
const authStore = useAuthStore();

const offer = ref(null);
const products = ref([]);
const loading = ref(true);
const errorMsg = ref('');
const actionError = ref('');
const search = ref('');
const addingToCart = ref(false);
const showMobileBag = ref(false);
const toastMsg = ref('');
const stickyTopOffset = ref(124);
const selectedSizeFilter = ref('');
const availableFilterSizes = ref([]);
const selectedProductIds = computed(() => bundleStore.selectedItems.map(i => i.product_id));

watch(() => authStore.isAuthenticated, (isAuth) => {
  if (isAuth) {
    actionError.value = '';
  }
});

const selectSizeFilter = (sz) => {
  selectedSizeFilter.value = sz;
  loadProducts();
};

let timer = null;
let toastTimer = null;

const debouncedLoadProducts = () => {
  clearTimeout(timer);
  timer = setTimeout(loadProducts, 300);
};

const loadProducts = async () => {
  try {
    const res = await axios.get(`/api/bundle-offers/${route.params.slug}/products`, {
      params: { search: search.value, size: selectedSizeFilter.value || undefined, per_page: 24 },
    });
    const list = res.data?.data || [];
    products.value = list;
    if (availableFilterSizes.value.length === 0 && list.length > 0) {
      const sizes = new Set();
      list.forEach(p => (p.variants || []).forEach(v => {
        if (v.is_active && v.stock_quantity > 0 && v.size) sizes.add(v.size);
      }));
      const order = ['XS', 'S', 'M', 'L', 'XL', '2XL', 'XXL', '3XL', 'Free Size'];
      availableFilterSizes.value = [...sizes].sort((a, b) => {
        const ia = order.indexOf(a);
        const ib = order.indexOf(b);
        return (ia === -1 ? 99 : ia) - (ib === -1 ? 99 : ib);
      });
    }
  } catch (e) {}
};

const updateStickyOffset = () => {
  const header = document.querySelector('.storefront-header');
  if (header) {
    stickyTopOffset.value = header.offsetHeight + 6;
  } else {
    stickyTopOffset.value = window.innerWidth >= 768 ? 84 : 124;
  }
};

onMounted(async () => {
  updateStickyOffset();
  window.addEventListener('resize', updateStickyOffset);
  loading.value = true;
  try {
    offer.value = await bundleStore.fetchOfferBySlug(route.params.slug);
    await loadProducts();
  } catch (e) {
    errorMsg.value = e.response?.data?.message || 'This combo offer has expired or is unavailable.';
  } finally {
    loading.value = false;
  }
});

onUnmounted(() => {
  window.removeEventListener('resize', updateStickyOffset);
});

const onAddItem = (item) => {
  actionError.value = '';
  const added = bundleStore.addItemToBundle(item);
  if (added) {
    clearTimeout(toastTimer);
    toastMsg.value = bundleStore.isBundleComplete
      ? `✨ Combo Ready! (${bundleStore.selectedCount}/${bundleStore.requiredQuantity})`
      : `✓ Added to Combo (${bundleStore.selectedCount}/${bundleStore.requiredQuantity})`;
    toastTimer = setTimeout(() => {
      toastMsg.value = '';
    }, 2000);
  }
};

const addComboToCart = async () => {
  if (!bundleStore.isBundleComplete || !offer.value) return;
  addingToCart.value = true;
  actionError.value = '';

  try {
    const map = {};
    bundleStore.selectedItems.forEach(item => {
      if (!map[item.product_variant_id]) {
        map[item.product_variant_id] = { ...item, quantity: 0 };
      }
      map[item.product_variant_id].quantity += 1;
    });

    const payloadItems = Object.values(map).map(i => ({
      product_variant_id: i.product_variant_id,
      quantity: i.quantity,
    }));

    const res = await axios.post('/api/cart/bundle', {
      bundle_offer_id: offer.value.id,
      items: payloadItems,
    });

    if (res.data?.success) {
      const existingCart = JSON.parse(localStorage.getItem('vibe_cart_items') || '[]');
      const bundleGroupUid = res.data.data.bundle_group_uid;

      Object.values(map).forEach(selected => {
        const existingIdx = existingCart.findIndex(c => c.product_variant_id === selected.product_variant_id);
        if (existingIdx >= 0) {
          existingCart[existingIdx].quantity += selected.quantity;
          existingCart[existingIdx].bundle_offer_id = offer.value.id;
          existingCart[existingIdx].bundle_group_id = bundleGroupUid;
        } else {
          existingCart.push({
            product_id: selected.product_id,
            product_uuid: selected.product_uuid,
            product_variant_id: selected.product_variant_id,
            name: selected.name,
            sku: selected.sku,
            size: selected.size,
            color: selected.color,
            selling_price: selected.selling_price,
            mrp: selected.mrp,
            image: selected.image,
            stock_quantity: selected.stock_quantity,
            quantity: selected.quantity,
            bundle_offer_id: offer.value.id,
            bundle_group_id: bundleGroupUid,
          });
        }
      });

      localStorage.setItem('vibe_cart_items', JSON.stringify(existingCart));
      window.dispatchEvent(new Event('storage'));
      bundleStore.clearSelection();
      showMobileBag.value = false;
      router.push('/cart');
    }
  } catch (e) {
    actionError.value = e.response?.data?.message || 'Unable to add combo to cart. Please check stock availability.';
    if (e.response?.data?.error_code === 'login_required') {
      authStore.openAuthModal('login', 'bundle');
    }
  } finally {
    addingToCart.value = false;
  }
};
</script>

<style scoped>
.bundle-builder-page {
  max-width: 1280px;
  margin: 0 auto;
  padding: 16px 12px 96px;
}
@media (min-width: 1024px) {
  .bundle-builder-page {
    padding: 24px 16px 48px;
  }
}
.bundle-builder-state {
  text-align: center;
  padding: 64px 16px;
}
.bundle-hero {
  text-align: center;
  margin-bottom: 16px;
}
.bundle-hero__tag {
  display: inline-block;
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  color: #800020;
  background: rgba(212, 175, 55, 0.22);
  padding: 4px 12px;
  border-radius: 99px;
  margin-bottom: 6px;
}
.bundle-hero__title {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
  font-weight: 700;
  color: #1F2937;
  margin: 0 0 6px;
}
@media (min-width: 768px) {
  .bundle-hero__title {
    font-size: 2rem;
  }
}
.bundle-hero__desc {
  font-size: 0.88rem;
  color: #4B5563;
  max-width: 600px;
  margin: 0 auto;
}
.bundle-progress-sticky {
  position: sticky;
  top: 64px;
  z-index: 25;
  margin-bottom: 16px;
}
.bundle-filters {
  margin-bottom: 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.bundle-size-filter-bar {
  display: flex;
  gap: 8px;
  overflow-x: auto;
  padding-bottom: 2px;
  scrollbar-width: none;
}
.bundle-size-filter-bar::-webkit-scrollbar {
  display: none;
}
.bundle-size-pill {
  min-height: 36px;
  padding: 0 14px;
  border-radius: 99px;
  border: 1px solid #D1D5DB;
  background: #FFFFFF;
  color: #374151;
  font-size: 0.78rem;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  flex-shrink: 0;
}
.bundle-size-pill--active {
  background: #800020;
  border-color: #800020;
  color: #FFFDF9;
}
.bundle-layout {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
}
.bundle-summary-col {
  display: none;
}
@media (min-width: 1024px) {
  .bundle-layout {
    grid-template-columns: 1fr 340px;
    align-items: start;
  }
  .bundle-summary-col {
    display: block;
    position: sticky;
    top: 210px;
  }
}
.bundle-products-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
}
@media (min-width: 768px) {
  .bundle-products-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
  }
}

/* Mobile Toast */
.bundle-toast {
  position: fixed;
  bottom: 84px;
  left: 50%;
  transform: translateX(-50%);
  background: #1F2937;
  color: #FFFDF9;
  padding: 10px 18px;
  border-radius: 99px;
  font-size: 0.82rem;
  font-weight: 600;
  z-index: 60;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
  white-space: nowrap;
}
@media (min-width: 1024px) {
  .bundle-toast {
    bottom: 24px;
  }
}
.toast-fade-enter-active,
.toast-fade-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}
.toast-fade-enter-from,
.toast-fade-leave-to {
  opacity: 0;
  transform: translate(-50%, 8px);
}

/* Mobile Fixed Bottom Thumb-Reach Bar */
.bundle-mobile-bar {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  z-index: 950;
  background: #FFFDF9;
  border-top: 1px solid rgba(212, 175, 55, 0.45);
  box-shadow: 0 -6px 20px rgba(0, 0, 0, 0.08);
  padding: 10px 12px calc(10px + env(safe-area-inset-bottom, 0px));
  display: flex;
  align-items: center;
  gap: 10px;
}
@media (min-width: 1024px) {
  .bundle-mobile-bar {
    display: none;
  }
}
.bundle-mobile-bar__bag-btn {
  min-height: 48px;
  padding: 0 12px;
  border-radius: 10px;
  border: 1px solid #800020;
  background: #FFFFFF;
  color: #800020;
  display: flex;
  align-items: center;
  gap: 8px;
  font-weight: 600;
  font-size: 0.82rem;
  cursor: pointer;
  flex-shrink: 0;
}
.bundle-mobile-bar__count {
  background: rgba(128, 0, 32, 0.1);
  padding: 2px 7px;
  border-radius: 99px;
  font-weight: 800;
}
.bundle-mobile-bar__cta {
  flex: 1;
  min-height: 48px;
  border: none;
  border-radius: 10px;
  background: #800020;
  color: #FFFDF9;
  font-weight: 700;
  font-size: 0.88rem;
  cursor: pointer;
}
.bundle-mobile-bar__cta:disabled {
  background: #D1D5DB;
  color: #6B7280;
  cursor: not-allowed;
}

/* Mobile Slide-Up Bag Drawer */
.bundle-drawer-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.55);
  z-index: 1200;
  display: flex;
  align-items: flex-end;
}
.bundle-drawer-sheet {
  width: 100%;
  max-height: 88vh;
  overflow-y: auto;
  background: #FFFDF9;
  border-radius: 20px 20px 0 0;
  padding: 16px 16px calc(24px + env(safe-area-inset-bottom, 0px));
}
.bundle-drawer-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: 700;
  font-size: 1rem;
  color: #5B163A;
  margin-bottom: 12px;
}
.bundle-drawer-close {
  width: 40px;
  height: 40px;
  border: none;
  background: #F3F4F6;
  border-radius: 99px;
  font-size: 1rem;
  cursor: pointer;
}
</style>
