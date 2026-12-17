<template>
  <div>
    <div class="admin-page__header">
      <div class="admin-page__title-section">
        <h1 class="admin-page__title">Campaign Performance Reports</h1>
        <span class="admin-page__subtitle">Paid order analytics across bundle promotions (excludes failed/abandoned carts).</span>
      </div>
    </div>

    <!-- Filters -->
    <div class="glass-panel" style="padding: var(--spacing-md); margin: var(--spacing-md) 0 var(--spacing-lg);">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-md); align-items: end;">
        <div>
          <label class="form-label" style="font-size: 0.75rem;">Filter Campaign</label>
          <select v-model="filters.bundle_offer_id" @change="fetchReport" class="form-input">
            <option value="">All Campaigns</option>
            <option v-for="o in offers" :key="o.id" :value="o.id">{{ o.name }}</option>
          </select>
        </div>
        <div>
          <label class="form-label" style="font-size: 0.75rem;">From Date</label>
          <input type="date" v-model="filters.start_date" @change="fetchReport" class="form-input" />
        </div>
        <div>
          <label class="form-label" style="font-size: 0.75rem;">To Date</label>
          <input type="date" v-model="filters.end_date" @change="fetchReport" class="form-input" />
        </div>
      </div>
    </div>

    <!-- KPI Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: var(--spacing-md); margin-bottom: var(--spacing-lg);">
      <div class="glass-panel" style="padding: var(--spacing-md);">
        <div style="font-size: 0.78rem; color: var(--color-text-muted);">Campaigns (Active / Total)</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-primary);">
          {{ summary.active_campaigns }} / {{ summary.total_campaigns }}
        </div>
        <div style="font-size: 0.72rem; color: var(--color-text-muted);">
          {{ summary.scheduled_campaigns }} Scheduled · {{ summary.expired_campaigns }} Expired
        </div>
      </div>

      <div class="glass-panel" style="padding: var(--spacing-md);">
        <div style="font-size: 0.78rem; color: var(--color-text-muted);">Total Bundle Orders</div>
        <div style="font-size: 1.5rem; font-weight: 800;">{{ summary.total_bundle_orders }}</div>
        <div style="font-size: 0.72rem; color: var(--color-text-muted);">{{ summary.total_bundle_units_sold }} units sold</div>
      </div>

      <div class="glass-panel" style="padding: var(--spacing-md);">
        <div style="font-size: 0.78rem; color: var(--color-text-muted);">Gross Product Value</div>
        <div style="font-size: 1.5rem; font-weight: 800;">₹{{ formatCurrency(summary.gross_product_value) }}</div>
      </div>

      <div class="glass-panel" style="padding: var(--spacing-md);">
        <div style="font-size: 0.78rem; color: var(--color-text-muted);">Bundle Discount Given</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-success);">₹{{ formatCurrency(summary.bundle_discount_amount) }}</div>
      </div>

      <div class="glass-panel" style="padding: var(--spacing-md);">
        <div style="font-size: 0.78rem; color: var(--color-text-muted);">Actual Revenue</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--color-primary);">₹{{ formatCurrency(summary.actual_revenue) }}</div>
        <div style="font-size: 0.72rem; color: var(--color-text-muted);">Avg Bundle: ₹{{ formatCurrency(summary.average_bundle_value) }}</div>
      </div>
    </div>

    <!-- Per-Campaign Table -->
    <div class="glass-panel" style="overflow-x: auto;">
      <table class="data-table" style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr>
            <th>Campaign Name</th>
            <th>Orders</th>
            <th>Bundles Redeemed</th>
            <th>Gross Value</th>
            <th>Discount</th>
            <th>Actual Revenue</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="campaigns.length === 0">
            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--color-text-muted);">No paid campaign data in selected range.</td>
          </tr>
          <tr v-for="row in campaigns" :key="row.bundle_offer_id">
            <td><strong>{{ row.bundle_offer?.name || `Campaign #${row.bundle_offer_id}` }}</strong></td>
            <td>{{ row.bundle_orders }}</td>
            <td>{{ row.bundles_redeemed }}</td>
            <td>₹{{ formatCurrency(row.gross_value) }}</td>
            <td style="color: var(--color-success);">−₹{{ formatCurrency(row.discount_amount) }}</td>
            <td><strong>₹{{ formatCurrency(row.actual_revenue) }}</strong></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const offers = ref([]);
const campaigns = ref([]);
const summary = ref({
  total_campaigns: 0,
  active_campaigns: 0,
  scheduled_campaigns: 0,
  expired_campaigns: 0,
  total_bundle_orders: 0,
  total_bundle_units_sold: 0,
  gross_product_value: 0,
  bundle_discount_amount: 0,
  actual_revenue: 0,
  average_bundle_value: 0,
});
const filters = ref({ bundle_offer_id: '', start_date: '', end_date: '' });

const fetchReport = async () => {
  try {
    const res = await axios.get('/api/admin/bundle-offers/reports/overview', { params: filters.value });
    if (res.data?.success) {
      summary.value = res.data.data.summary;
      campaigns.value = res.data.data.campaigns || [];
    }
  } catch (e) {}
};

const formatCurrency = (v) => Number(v || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

onMounted(async () => {
  try {
    const res = await axios.get('/api/admin/bundle-offers', { params: { per_page: 100 } });
    offers.value = res.data?.data || [];
  } catch (e) {}
  fetchReport();
});
</script>
