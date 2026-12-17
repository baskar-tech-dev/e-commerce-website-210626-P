<template>
  <div>
    <div class="admin-page__header">
      <div class="admin-page__title-section">
        <h1 class="admin-page__title">Promotion Redemption History</h1>
        <span class="admin-page__subtitle">Completed &amp; paid bundle redemptions across all campaigns.</span>
      </div>
    </div>

    <div class="glass-panel" style="padding: var(--spacing-md); margin: var(--spacing-md) 0 var(--spacing-lg);">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-md); align-items: end;">
        <div>
          <label class="form-label" style="font-size: 0.75rem;">Campaign</label>
          <select v-model="filters.bundle_offer_id" @change="fetchHistory(1)" class="form-input">
            <option value="">All Campaigns</option>
            <option v-for="o in offers" :key="o.id" :value="o.id">{{ o.name }}</option>
          </select>
        </div>
        <div>
          <label class="form-label" style="font-size: 0.75rem;">From Date</label>
          <input type="date" v-model="filters.start_date" @change="fetchHistory(1)" class="form-input" />
        </div>
        <div>
          <label class="form-label" style="font-size: 0.75rem;">To Date</label>
          <input type="date" v-model="filters.end_date" @change="fetchHistory(1)" class="form-input" />
        </div>
      </div>
    </div>

    <div class="glass-panel" style="overflow-x: auto;">
      <table class="data-table" style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Campaign</th>
            <th>Customer</th>
            <th>Bundles</th>
            <th>Regular Total</th>
            <th>Discount</th>
            <th>Promotional Total</th>
            <th>Redeemed At</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading">
            <td colspan="8" style="text-align: center; padding: 2rem;">Loading history...</td>
          </tr>
          <tr v-else-if="records.length === 0">
            <td colspan="8" style="text-align: center; padding: 2rem; color: var(--color-text-muted);">No paid bundle redemptions found.</td>
          </tr>
          <tr v-else v-for="rec in records" :key="rec.id">
            <td>
              <router-link v-if="rec.order" :to="`/admin/orders/${rec.order.id}`" style="font-weight: 600; color: var(--color-primary);">
                {{ rec.order.order_number }}
              </router-link>
            </td>
            <td>{{ rec.bundle_offer?.name || '—' }}</td>
            <td>{{ rec.customer?.name || rec.customer?.email || 'Guest' }}</td>
            <td>{{ rec.bundle_count }}</td>
            <td>₹{{ rec.original_amount }}</td>
            <td style="color: var(--color-success); font-weight: 600;">−₹{{ rec.discount_amount }}</td>
            <td><strong>₹{{ rec.promotional_amount }}</strong></td>
            <td style="font-size: 0.8rem;">{{ formatDate(rec.redeemed_at) }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const records = ref([]);
const offers = ref([]);
const loading = ref(false);
const filters = ref({ bundle_offer_id: '', start_date: '', end_date: '' });

const fetchHistory = async (page = 1) => {
  loading.value = true;
  try {
    const res = await axios.get('/api/admin/bundle-offers/redemptions/history', {
      params: { ...filters.value, page, per_page: 20 },
    });
    records.value = res.data?.data || [];
  } catch (e) {} finally {
    loading.value = false;
  }
};

const formatDate = (d) => d ? new Date(d).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' }) : '—';

onMounted(async () => {
  try {
    const res = await axios.get('/api/admin/bundle-offers', { params: { per_page: 100 } });
    offers.value = res.data?.data || [];
  } catch (e) {}
  fetchHistory(1);
});
</script>
