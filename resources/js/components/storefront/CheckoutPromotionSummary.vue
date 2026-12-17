<template>
  <div v-if="evaluation && (evaluation.bundles?.length || evaluation.warnings?.length)" class="checkout-promo-summary">
    <div v-for="w in evaluation.warnings" :key="w.code + w.message" class="checkout-promo-warning">
      ⚠️ {{ w.message }}
    </div>

    <div v-if="evaluation.bundles?.length" class="checkout-promo-box">
      <div class="checkout-promo-box__title">Applied Combo Promotions</div>
      <div v-for="b in evaluation.bundles" :key="b.bundle_group_uid" class="checkout-promo-box__row">
        <span>{{ b.campaign_name }} ({{ b.required_quantity }} items)</span>
        <span style="color: #0E6245; font-weight: 700;">−₹{{ Number(b.discount_amount).toLocaleString('en-IN') }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  evaluation: { type: Object, default: null },
});
</script>

<style scoped>
.checkout-promo-summary {
  margin-bottom: 16px;
}
.checkout-promo-warning {
  background: #FEF3C7;
  color: #92400E;
  padding: 10px 12px;
  border-radius: 8px;
  font-size: 0.82rem;
  font-weight: 600;
  margin-bottom: 8px;
}
.checkout-promo-box {
  background: #FFFDF9;
  border: 1px solid rgba(212, 175, 55, 0.45);
  border-radius: 10px;
  padding: 12px;
  font-size: 0.85rem;
}
.checkout-promo-box__title {
  font-weight: 700;
  color: #5B163A;
  margin-bottom: 6px;
}
.checkout-promo-box__row {
  display: flex;
  justify-content: space-between;
  padding: 4px 0;
}
</style>
