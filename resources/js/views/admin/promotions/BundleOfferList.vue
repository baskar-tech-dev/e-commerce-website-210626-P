<template>
  <div>
    <div class="admin-page__header">
      <div class="admin-page__title-section">
        <h1 class="admin-page__title">Bundle Offers &amp; Campaigns</h1>
        <span class="admin-page__subtitle">Create and schedule combo deals like "Pick Any 3 Blouses for ₹999".</span>
      </div>
      <router-link to="/admin/bundle-offers/create" class="btn btn--primary">
        <span>➕</span> Create Bundle Offer
      </router-link>
    </div>

    <!-- Filters Bar -->
    <div class="glass-panel" style="padding: var(--spacing-md); margin-bottom: var(--spacing-lg); margin-top: var(--spacing-md);">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: var(--spacing-sm); align-items: end;">
        <div>
          <label class="form-label" style="font-size: 0.75rem;">Campaign Name / Code</label>
          <input
            type="text"
            v-model="filters.search"
            @input="debouncedFetch"
            placeholder="Search name or code..."
            class="form-input"
          />
        </div>

        <div>
          <label class="form-label" style="font-size: 0.75rem;">Status</label>
          <select v-model="filters.status" @change="fetchOffers(1)" class="form-input">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="scheduled">Scheduled</option>
            <option value="expired">Expired</option>
            <option value="draft">Draft</option>
            <option value="disabled">Disabled</option>
          </select>
        </div>

        <div>
          <label class="form-label" style="font-size: 0.75rem;">Offer Type</label>
          <select v-model="filters.offer_type" @change="fetchOffers(1)" class="form-input">
            <option value="">All Types</option>
            <option value="fixed_bundle">Fixed Bundle Price</option>
            <option value="buy_x_get_y">Buy X Get Y</option>
            <option value="quantity_discount">Quantity Discount</option>
          </select>
        </div>

        <div>
          <label class="form-label" style="font-size: 0.75rem;">Category</label>
          <select v-model="filters.category_id" @change="fetchOffers(1)" class="form-input">
            <option value="">All Categories</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
        </div>

        <div>
          <label class="form-label" style="font-size: 0.75rem;">Start From</label>
          <input type="date" v-model="filters.start_from" @change="fetchOffers(1)" class="form-input" />
        </div>

        <div>
          <label class="form-label" style="font-size: 0.75rem;">End Before</label>
          <input type="date" v-model="filters.end_to" @change="fetchOffers(1)" class="form-input" />
        </div>
      </div>
    </div>

    <div v-if="successMsg" class="badge badge--success" style="margin-bottom: 1rem; padding: 0.75rem; width: 100%; border-radius: 8px;">
      {{ successMsg }}
    </div>
    <div v-if="errorMsg" class="badge badge--danger" style="margin-bottom: 1rem; padding: 0.75rem; width: 100%; border-radius: 8px;">
      {{ errorMsg }}
    </div>

    <div v-if="loading" style="text-align: center; padding: 3rem;">
      <div class="stat-card__value">Loading Bundle Offers...</div>
    </div>

    <div v-else class="glass-panel" style="overflow-x: auto;">
      <table class="data-table" style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr>
            <th @click="sortBy('name')" style="cursor: pointer;">Offer Name</th>
            <th>Offer Code</th>
            <th>Offer Type</th>
            <th>Category</th>
            <th>Quantity</th>
            <th @click="sortBy('bundle_price')" style="cursor: pointer;">Bundle Price</th>
            <th @click="sortBy('start_at')" style="cursor: pointer;">Start Date</th>
            <th @click="sortBy('end_at')" style="cursor: pointer;">End Date</th>
            <th>Status</th>
            <th>Usage</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="offers.length === 0">
            <td colspan="11" style="text-align: center; padding: 2rem; color: var(--color-text-muted);">
              No bundle offers found. Click "Create Bundle Offer" to launch your first campaign.
            </td>
          </tr>
          <tr v-for="offer in offers" :key="offer.id">
            <td>
              <div style="font-weight: 600;">{{ offer.name }}</div>
              <div style="font-size: 0.75rem; color: var(--color-text-muted);">{{ offer.customer_title }}</div>
            </td>
            <td><code>{{ offer.internal_reference || '—' }}</code></td>
            <td>{{ formatOfferType(offer.offer_type) }}</td>
            <td>
              <span v-if="offer.eligibility_type === 'category' && offer.categories?.length">
                {{ offer.categories.map(c => c.name).join(', ') }}
              </span>
              <span v-else>{{ offer.products?.length || 0 }} Selected Products</span>
            </td>
            <td>{{ offer.required_quantity }}</td>
            <td>
              <strong v-if="offer.offer_type === 'fixed_bundle'">₹{{ offer.bundle_price }}</strong>
              <span v-else-if="offer.offer_type === 'buy_x_get_y'">Buy {{ offer.buy_quantity }} Get {{ offer.get_quantity }}</span>
              <span v-else>{{ offer.discount_value }}{{ offer.discount_type === 'flat' ? '₹' : '%' }} Off</span>
            </td>
            <td style="font-size: 0.8rem;">{{ formatDate(offer.start_at) }}</td>
            <td style="font-size: 0.8rem;">{{ formatDate(offer.end_at) }}</td>
            <td>
              <span class="badge" :class="statusBadgeClass(offer.effective_status)">
                {{ offer.effective_status }}
              </span>
            </td>
            <td>{{ offer.usage_count ?? 0 }}</td>
            <td>
              <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                <a :href="`/offers/${offer.slug}`" target="_blank" class="btn btn--secondary btn--sm" title="View Storefront">View</a>
                <router-link :to="`/admin/bundle-offers/${offer.id}/edit`" class="btn btn--secondary btn--sm">Edit</router-link>
                <button type="button" @click="duplicateOffer(offer)" class="btn btn--secondary btn--sm">Duplicate</button>
                <button type="button" @click="toggleOffer(offer)" class="btn btn--secondary btn--sm">
                  {{ offer.status === 'active' ? 'Disable' : 'Enable' }}
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="meta.last_page > 1" style="display: flex; justify-content: space-between; align-items: center; padding: var(--spacing-md);">
        <span style="font-size: 0.82rem; color: var(--color-text-muted);">
          Page {{ meta.current_page }} of {{ meta.last_page }} ({{ meta.total }} total)
        </span>
        <div style="display: flex; gap: 8px;">
          <button :disabled="meta.current_page <= 1" @click="fetchOffers(meta.current_page - 1)" class="btn btn--secondary btn--sm">Prev</button>
          <button :disabled="meta.current_page >= meta.last_page" @click="fetchOffers(meta.current_page + 1)" class="btn btn--secondary btn--sm">Next</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const offers = ref([]);
const categories = ref([]);
const loading = ref(false);
const successMsg = ref('');
const errorMsg = ref('');
const meta = ref({ current_page: 1, last_page: 1, total: 0 });

const filters = ref({
  search: '',
  status: '',
  offer_type: '',
  category_id: '',
  start_from: '',
  end_to: '',
  sort_by: 'created_at',
  sort_dir: 'desc',
});

let timer = null;
const debouncedFetch = () => {
  clearTimeout(timer);
  timer = setTimeout(() => fetchOffers(1), 300);
};

const sortBy = (col) => {
  if (filters.value.sort_by === col) {
    filters.value.sort_dir = filters.value.sort_dir === 'asc' ? 'desc' : 'asc';
  } else {
    filters.value.sort_by = col;
    filters.value.sort_dir = 'asc';
  }
  fetchOffers(1);
};

const fetchOffers = async (page = 1) => {
  loading.value = true;
  errorMsg.value = '';
  try {
    const res = await axios.get('/api/admin/bundle-offers', {
      params: { ...filters.value, page, per_page: 15 },
    });
    offers.value = res.data?.data || [];
    meta.value = res.data?.meta || { current_page: 1, last_page: 1, total: 0 };
  } catch (e) {
    errorMsg.value = 'Failed to load bundle offers.';
  } finally {
    loading.value = false;
  }
};

const fetchCategories = async () => {
  try {
    const res = await axios.get('/api/admin/categories', { params: { per_page: 100 } });
    categories.value = res.data?.data || [];
  } catch (e) {}
};

const duplicateOffer = async (offer) => {
  try {
    await axios.post(`/api/admin/bundle-offers/${offer.id}/duplicate`);
    successMsg.value = `Duplicated "${offer.name}" as Draft.`;
    fetchOffers(meta.value.current_page);
  } catch (e) {
    errorMsg.value = 'Failed to duplicate offer.';
  }
};

const toggleOffer = async (offer) => {
  try {
    await axios.post(`/api/admin/bundle-offers/${offer.id}/toggle-status`);
    successMsg.value = `Updated status for "${offer.name}".`;
    fetchOffers(meta.value.current_page);
  } catch (e) {
    errorMsg.value = 'Failed to update offer status.';
  }
};

const formatOfferType = (t) => ({
  fixed_bundle: 'Fixed Bundle',
  buy_x_get_y: 'Buy X Get Y',
  quantity_discount: 'Quantity Discount',
}[t] || t);

const statusBadgeClass = (s) => ({
  active: 'badge--success',
  scheduled: 'badge--warning',
  expired: 'badge--secondary',
  draft: 'badge--secondary',
  disabled: 'badge--danger',
}[s] || 'badge--secondary');

const formatDate = (d) => {
  if (!d) return '—';
  return new Date(d).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' });
};

onMounted(() => {
  fetchCategories();
  fetchOffers(1);
});
</script>
