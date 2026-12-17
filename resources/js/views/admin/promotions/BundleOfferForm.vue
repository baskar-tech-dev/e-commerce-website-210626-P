<template>
  <div>
    <div class="admin-page__header">
      <div class="admin-page__title-section">
        <h1 class="admin-page__title">{{ isEdit ? 'Edit Bundle Offer' : 'Create Bundle Offer' }}</h1>
        <span class="admin-page__subtitle">Configure campaign details, eligibility, schedule, and stacking rules.</span>
      </div>
      <router-link to="/admin/bundle-offers" class="btn btn--secondary">← Back to List</router-link>
    </div>

    <div v-if="errorMsg" class="badge badge--danger" style="margin-bottom: 1rem; padding: 0.75rem; width: 100%; border-radius: 8px;">
      {{ errorMsg }}
    </div>

    <form @submit.prevent="submitForm" style="margin-top: var(--spacing-md);">
      <!-- A. Basic Information -->
      <div class="glass-panel" style="padding: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
        <h3 class="card-header-title" style="margin-bottom: var(--spacing-md);">A. Basic Information</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: var(--spacing-md);">
          <div>
            <label class="form-label">Offer Name *</label>
            <input type="text" v-model="form.name" class="form-input" placeholder="e.g. December Blouse Combo" required />
          </div>
          <div>
            <label class="form-label">Internal Campaign Reference / Code</label>
            <input type="text" v-model="form.internal_reference" class="form-input" placeholder="e.g. DEC-BLOUSE-999" />
          </div>
          <div>
            <label class="form-label">Customer-Facing Offer Title *</label>
            <input type="text" v-model="form.customer_title" class="form-input" placeholder="e.g. Pick Any 3 Blouses for ₹999" required />
          </div>
          <div>
            <label class="form-label">URL Slug (Auto-generated if blank)</label>
            <input type="text" v-model="form.slug" class="form-input" placeholder="december-blouse-combo" />
          </div>
          <div>
            <label class="form-label">Status *</label>
            <select v-model="form.status" class="form-input" required>
              <option value="draft">Draft</option>
              <option value="active">Active (Scheduled / Live)</option>
              <option value="disabled">Disabled</option>
            </select>
          </div>
          <div>
            <label class="form-label">Offer Priority (Lower = Higher Priority)</label>
            <input type="number" v-model.number="form.priority" min="1" class="form-input" />
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-md); margin-top: var(--spacing-md);">
          <div>
            <label class="form-label">Internal Campaign Description</label>
            <textarea v-model="form.description" rows="2" class="form-input"></textarea>
          </div>
          <div>
            <label class="form-label">Customer-Facing Offer Description</label>
            <textarea v-model="form.customer_description" rows="2" class="form-input" placeholder="Mix your favorite blouse styles, colors, and sizes in one special festive combo."></textarea>
          </div>
        </div>

        <!-- Campaign Banner Image Upload & URL -->
        <div style="margin-top: var(--spacing-md); padding-top: var(--spacing-md); border-top: 1px solid var(--color-border);">
          <label class="form-label">Campaign Banner Image (Homepage, Category &amp; Offer Header)</label>
          <div style="display: flex; flex-wrap: wrap; gap: var(--spacing-md); align-items: center;">
            <input
              type="file"
              accept="image/jpeg,image/png,image/webp,image/gif"
              @change="uploadBannerFile"
              class="form-input"
              style="max-width: 280px;"
            />
            <input
              type="text"
              v-model="form.banner_image"
              placeholder="Or paste CDN / R2 image URL..."
              class="form-input"
              style="flex: 1; min-width: 240px;"
            />
            <span v-if="uploadingBanner" style="font-size: 0.82rem; color: var(--color-primary);">Uploading...</span>
          </div>
          <div v-if="bannerPreviewUrl" style="margin-top: var(--spacing-sm);">
            <img
              :src="bannerPreviewUrl"
              alt="Campaign Banner Preview"
              style="max-height: 160px; border-radius: 10px; border: 1px solid var(--color-border); object-fit: cover;"
            />
          </div>
        </div>
      </div>

      <!-- B. Offer Configuration -->
      <div class="glass-panel" style="padding: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
        <h3 class="card-header-title" style="margin-bottom: var(--spacing-md);">B. Offer Configuration</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-md);">
          <div>
            <label class="form-label">Promotion Type *</label>
            <select v-model="form.offer_type" class="form-input" required>
              <option value="fixed_bundle">Fixed Bundle Price (e.g. 3 for ₹999)</option>
              <option value="buy_x_get_y">Buy X Get Y</option>
              <option value="quantity_discount">Quantity-Based Discount</option>
            </select>
          </div>

          <div v-if="form.offer_type !== 'buy_x_get_y'">
            <label class="form-label">Required Bundle Quantity *</label>
            <input type="number" v-model.number="form.required_quantity" min="1" class="form-input" required />
          </div>

          <div v-if="form.offer_type === 'fixed_bundle'">
            <label class="form-label">Fixed Bundle Price (₹) *</label>
            <input type="number" step="0.01" v-model.number="form.bundle_price" min="0" class="form-input" required />
          </div>

          <template v-if="form.offer_type === 'buy_x_get_y'">
            <div>
              <label class="form-label">Buy Quantity (X) *</label>
              <input type="number" v-model.number="form.buy_quantity" min="1" class="form-input" required />
            </div>
            <div>
              <label class="form-label">Get Quantity (Y) *</label>
              <input type="number" v-model.number="form.get_quantity" min="1" class="form-input" required />
            </div>
            <div>
              <label class="form-label">Discount % on Y (100 = Free)</label>
              <input type="number" v-model.number="form.discount_value" min="1" max="100" class="form-input" />
            </div>
          </template>

          <template v-if="form.offer_type === 'quantity_discount'">
            <div>
              <label class="form-label">Discount Type</label>
              <select v-model="form.discount_type" class="form-input">
                <option value="percentage">Percentage (%)</option>
                <option value="flat">Flat Amount (₹)</option>
              </select>
            </div>
            <div>
              <label class="form-label">Discount Value *</label>
              <input type="number" step="0.01" v-model.number="form.discount_value" min="0" class="form-input" required />
            </div>
          </template>
        </div>
      </div>

      <!-- C. Product Eligibility -->
      <div class="glass-panel" style="padding: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
        <h3 class="card-header-title" style="margin-bottom: var(--spacing-md);">C. Product Eligibility</h3>

        <div style="display: flex; gap: var(--spacing-lg); margin-bottom: var(--spacing-md);">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="radio" value="category" v-model="form.eligibility_type" />
            <span><strong>Category-Based</strong> (All eligible products in selected categories)</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="radio" value="products" v-model="form.eligibility_type" />
            <span><strong>Selected Products</strong> (Manually chosen products only)</span>
          </label>
        </div>

        <BundleOfferCategorySelector
          v-if="form.eligibility_type === 'category'"
          :categories="categories"
          v-model="form.category_ids"
          label="Eligible Categories *"
          style="margin-bottom: var(--spacing-md);"
        />

        <BundleOfferProductSelector
          v-else
          v-model="form.product_ids"
          :initial-selected="initialProducts"
          label="Eligible Products *"
          style="margin-bottom: var(--spacing-md);"
        />

        <BundleOfferProductSelector
          v-model="form.excluded_product_ids"
          :initial-selected="initialExcluded"
          label="Excluded Products (Optional)"
          style="margin-bottom: var(--spacing-md);"
        />

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-md);">
          <div>
            <label class="form-label">Min Product Price (₹)</label>
            <input type="number" step="0.01" v-model="form.min_product_price" class="form-input" />
          </div>
          <div>
            <label class="form-label">Max Product Price (₹)</label>
            <input type="number" step="0.01" v-model="form.max_product_price" class="form-input" />
          </div>
        </div>
      </div>

      <!-- D. Date & Time Scheduling -->
      <BundleOfferSchedule
        v-model:startAt="form.start_at"
        v-model:endAt="form.end_at"
        v-model:timezone="form.timezone"
      />

      <!-- E. Customer Restrictions & Stacking -->
      <div class="glass-panel" style="padding: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
        <h3 class="card-header-title" style="margin-bottom: var(--spacing-md);">E. Customer Restrictions &amp; Promotion Stacking</h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
          <div>
            <label class="form-label">Max Bundles per Order</label>
            <input type="number" v-model="form.max_bundles_per_order" min="1" class="form-input" placeholder="Unlimited" />
          </div>
          <div>
            <label class="form-label">Max Bundles per Customer</label>
            <input type="number" v-model="form.max_bundles_per_customer" min="1" class="form-input" placeholder="Unlimited" />
          </div>
          <div>
            <label class="form-label">Max Total Redemptions</label>
            <input type="number" v-model="form.max_redemptions" min="1" class="form-input" placeholder="Unlimited" />
          </div>
          <div>
            <label class="form-label">Minimum Cart Value (₹)</label>
            <input type="number" step="0.01" v-model="form.min_cart_value" min="0" class="form-input" placeholder="None" />
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 10px;">
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.allow_multiple_bundles" />
            <span>Allow Multiple Bundles in One Cart (e.g. 6 items = 2 bundles)</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.allow_duplicate_products" />
            <span>Allow Same Product Multiple Times in One Combo (Different Sizes/Colors)</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.allow_coupon_combination" />
            <span>Allow Coupon Combination</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.allow_product_discount_combination" />
            <span>Allow Other Product Discounts</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.logged_in_only" />
            <span>Logged-in Customers Only</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.is_visible" />
            <span>Visible on Storefront Banners</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.show_on_home" />
            <span>Advertise on Homepage Offers Section</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.show_in_announcement" />
            <span>Show in Top Announcement Bar</span>
          </label>
          <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input type="checkbox" v-model="form.show_countdown" />
            <span>Display Countdown Timer</span>
          </label>
        </div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: var(--spacing-md);">
        <router-link to="/admin/bundle-offers" class="btn btn--secondary">Cancel</router-link>
        <button type="submit" class="btn btn--primary" :disabled="saving">
          {{ saving ? 'Saving...' : (isEdit ? 'Update Campaign' : 'Create Campaign') }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import BundleOfferSchedule from '@/components/admin/BundleOfferSchedule.vue';
import BundleOfferCategorySelector from '@/components/admin/BundleOfferCategorySelector.vue';
import BundleOfferProductSelector from '@/components/admin/BundleOfferProductSelector.vue';

const route = useRoute();
const router = useRouter();
const isEdit = computed(() => !!route.params.id);

const categories = ref([]);
const initialProducts = ref([]);
const initialExcluded = ref([]);
const saving = ref(false);
const uploadingBanner = ref(false);
const bannerPreviewUrl = ref('');
const errorMsg = ref('');

const form = ref({
  name: '',
  slug: '',
  internal_reference: '',
  description: '',
  customer_title: '',
  customer_description: '',
  offer_type: 'fixed_bundle',
  required_quantity: 3,
  bundle_price: 999,
  discount_type: 'percentage',
  discount_value: 15,
  buy_quantity: 2,
  get_quantity: 1,
  eligibility_type: 'category',
  category_ids: [],
  product_ids: [],
  excluded_product_ids: [],
  min_product_price: null,
  max_product_price: null,
  start_at: '',
  end_at: '',
  timezone: 'Asia/Kolkata',
  status: 'active',
  priority: 10,
  min_cart_value: null,
  max_bundles_per_order: null,
  max_bundles_per_customer: null,
  max_redemptions: null,
  allow_multiple_bundles: true,
  allow_duplicate_products: false,
  allow_additional_non_bundle: true,
  allow_coupon_combination: false,
  allow_product_discount_combination: false,
  logged_in_only: false,
  is_visible: true,
  show_on_home: true,
  show_in_announcement: true,
  show_countdown: true,
  banner_image: '',
});

const uploadBannerFile = async (event) => {
  const file = event.target.files?.[0];
  if (!file) return;
  uploadingBanner.value = true;
  errorMsg.value = '';
  try {
    const fd = new FormData();
    fd.append('image', file);
    const res = await axios.post('/api/admin/bundle-offers/upload-banner', fd, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    if (res.data?.success) {
      form.value.banner_image = res.data.url;
      bannerPreviewUrl.value = res.data.resolved_url || res.data.url;
    }
  } catch (e) {
    errorMsg.value = e.response?.data?.message || 'Failed to upload banner image.';
  } finally {
    uploadingBanner.value = false;
  }
};

const toLocalDatetimeInput = (iso) => {
  if (!iso) return '';
  const d = new Date(iso);
  const pad = (n) => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
};

onMounted(async () => {
  try {
    const catRes = await axios.get('/api/admin/categories', { params: { per_page: 100 } });
    categories.value = catRes.data?.data || [];
  } catch (e) {}

  if (isEdit.value) {
    try {
      const res = await axios.get(`/api/admin/bundle-offers/${route.params.id}`);
      const d = res.data?.data;
      if (d) {
        initialProducts.value = d.products || [];
        initialExcluded.value = d.excluded_products || [];
        Object.assign(form.value, {
          ...d,
          category_ids: (d.categories || []).map(c => c.id),
          product_ids: (d.products || []).map(p => p.id),
          excluded_product_ids: (d.excluded_products || []).map(p => p.id),
          start_at: toLocalDatetimeInput(d.start_at),
          end_at: toLocalDatetimeInput(d.end_at),
        });
        bannerPreviewUrl.value = d.banner_image_url || d.banner_image || '';
      }
    } catch (e) {
      errorMsg.value = 'Failed to load bundle offer details.';
    }
  }
});

const submitForm = async () => {
  saving.value = true;
  errorMsg.value = '';
  try {
    const payload = { ...form.value };
    if (payload.offer_type === 'buy_x_get_y') {
      payload.required_quantity = (payload.buy_quantity || 2) + (payload.get_quantity || 1);
    }
    if (isEdit.value) {
      await axios.put(`/api/admin/bundle-offers/${route.params.id}`, payload);
    } else {
      await axios.post('/api/admin/bundle-offers', payload);
    }
    router.push('/admin/bundle-offers');
  } catch (e) {
    errorMsg.value = e.response?.data?.message || 'Validation failed. Please check all required fields.';
  } finally {
    saving.value = false;
  }
};
</script>
