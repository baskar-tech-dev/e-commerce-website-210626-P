<template>
  <aside class="bundle-summary" aria-label="Selected Combo Summary">
    <h3 class="bundle-summary__heading">Your Combo Bag ({{ items.length }} / {{ requiredCount }})</h3>

    <div v-if="items.length === 0" class="bundle-summary__empty">
      Pick {{ requiredCount }} eligible items to build your combo and unlock savings.
    </div>

    <div v-else class="bundle-summary__list">
      <div v-for="item in items" :key="item.uid" class="bundle-summary__item">
        <img :src="item.image || 'https://via.placeholder.com/48'" alt="" class="bundle-summary__thumb" />
        <div class="bundle-summary__info">
          <div class="bundle-summary__name">{{ item.name }}</div>
          <div class="bundle-summary__meta">
            {{ item.size || 'Free' }} <span v-if="item.color">· {{ item.color }}</span>
          </div>
          <div class="bundle-summary__price">₹{{ item.selling_price }}</div>
        </div>
        <button
          type="button"
          class="bundle-summary__remove"
          @click="$emit('remove', item.uid)"
          aria-label="Remove from combo"
        >
          ✕
        </button>
      </div>
    </div>

    <div class="bundle-summary__totals">
      <div class="bundle-summary__row">
        <span>Regular Value</span>
        <span>₹{{ regularTotal.toLocaleString('en-IN') }}</span>
      </div>
      <div v-if="isComplete && offer.offer_type === 'fixed_bundle'" class="bundle-summary__row bundle-summary__row--highlight">
        <span>Combo Price</span>
        <span>₹{{ Number(offer.bundle_price).toLocaleString('en-IN') }}</span>
      </div>
      <div v-if="isComplete && savings > 0" class="bundle-summary__row bundle-summary__row--savings">
        <span>You Save</span>
        <span>₹{{ savings.toLocaleString('en-IN') }}</span>
      </div>
    </div>

    <button
      type="button"
      class="bundle-summary__cta"
      :disabled="!isComplete || adding"
      @click="$emit('add-to-cart')"
    >
      <template v-if="adding">Validating Combo...</template>
      <template v-else-if="isComplete">ADD COMBO TO CART</template>
      <template v-else>Select {{ requiredCount - items.length }} More Item(s)</template>
    </button>
  </aside>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  offer: { type: Object, required: true },
  items: { type: Array, default: () => [] },
  adding: { type: Boolean, default: false },
});

defineEmits(['remove', 'add-to-cart']);

const requiredCount = computed(() => props.offer?.required_quantity || 3);
const isComplete = computed(() => props.items.length >= requiredCount.value);
const regularTotal = computed(() => props.items.reduce((s, i) => s + Number(i.selling_price || 0), 0));
const savings = computed(() => {
  if (!isComplete.value || props.offer?.offer_type !== 'fixed_bundle') return 0;
  return Math.max(0, regularTotal.value - Number(props.offer.bundle_price || 0));
});
</script>

<style scoped>
.bundle-summary {
  background: #FFFDF9;
  border: 1px solid rgba(212, 175, 55, 0.45);
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
}
.bundle-summary__heading {
  font-family: 'Playfair Display', serif;
  font-size: 1.2rem;
  font-weight: 700;
  color: #5B163A;
  margin: 0 0 16px;
}
.bundle-summary__empty {
  font-size: 0.85rem;
  color: #6B7280;
  padding: 16px;
  text-align: center;
  background: #FFFFFF;
  border-radius: 10px;
  border: 1px dashed #E5E7EB;
  margin-bottom: 16px;
}
.bundle-summary__list {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 16px;
}
.bundle-summary__item {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #FFFFFF;
  padding: 8px;
  border-radius: 10px;
  border: 1px solid #EFEAE2;
}
.bundle-summary__thumb {
  width: 48px;
  height: 56px;
  object-fit: cover;
  border-radius: 6px;
}
.bundle-summary__info {
  flex: 1;
  min-width: 0;
}
.bundle-summary__name {
  font-size: 0.85rem;
  font-weight: 600;
  color: #1F2937;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.bundle-summary__meta {
  font-size: 0.75rem;
  color: #6B7280;
}
.bundle-summary__price {
  font-size: 0.8rem;
  font-weight: 600;
  color: #800020;
}
.bundle-summary__remove {
  min-width: 36px;
  min-height: 36px;
  border: none;
  background: #FEE2E2;
  color: #991B1B;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 700;
}
.bundle-summary__totals {
  border-top: 1px solid #E5E7EB;
  padding-top: 12px;
  margin-bottom: 16px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-size: 0.9rem;
}
.bundle-summary__row {
  display: flex;
  justify-content: space-between;
  color: #4B5563;
}
.bundle-summary__row--highlight {
  font-weight: 800;
  font-size: 1.1rem;
  color: #800020;
}
.bundle-summary__row--savings {
  font-weight: 700;
  color: #0E6245;
}
.bundle-summary__cta {
  width: 100%;
  min-height: 48px;
  border: none;
  border-radius: 12px;
  background: #800020;
  color: #FFFDF9;
  font-weight: 700;
  font-size: 0.95rem;
  cursor: pointer;
  box-shadow: 0 4px 14px rgba(128, 0, 32, 0.25);
}
.bundle-summary__cta:disabled {
  background: #D1D5DB;
  color: #6B7280;
  box-shadow: none;
  cursor: not-allowed;
}
</style>
