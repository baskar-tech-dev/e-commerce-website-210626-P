<template>
  <div class="bundle-progress" role="status" aria-live="polite">
    <div class="bundle-progress__top">
      <div class="bundle-progress__status">
        <span class="bundle-progress__label">
          <template v-if="isComplete">
            ✨ Combo Ready! ({{ selectedCount }}/{{ requiredCount }})
          </template>
          <template v-else>
            {{ selectedCount }}/{{ requiredCount }} Selected · Pick {{ requiredCount - selectedCount }} more
          </template>
        </span>
        <span v-if="savings > 0" class="bundle-progress__savings">
          Save ₹{{ savings.toLocaleString('en-IN') }}
        </span>
      </div>

      <div v-if="bundlePrice" class="bundle-progress__price-wrap">
        <span v-if="isComplete && regularTotal > Number(bundlePrice)" class="bundle-progress__regular">
          ₹{{ regularTotal.toLocaleString('en-IN') }}
        </span>
        <span class="bundle-progress__price">
          ₹{{ Number(bundlePrice).toLocaleString('en-IN') }}
        </span>
      </div>
    </div>

    <div class="bundle-progress__track">
      <div class="bundle-progress__fill" :style="{ width: progressPct + '%' }"></div>
    </div>

    <div class="bundle-progress__slots">
      <div
        v-for="idx in requiredCount"
        :key="idx"
        class="bundle-progress__slot"
        :class="{ 'bundle-progress__slot--filled': !!selectedItems[idx - 1] }"
      >
        <template v-if="selectedItems[idx - 1]">
          <img
            :src="selectedItems[idx - 1].image || 'https://via.placeholder.com/60'"
            :alt="selectedItems[idx - 1].name"
            class="bundle-progress__slot-img"
          />
          <span class="bundle-progress__slot-size">{{ selectedItems[idx - 1].size || 'Free' }}</span>
          <button
            type="button"
            class="bundle-progress__slot-remove"
            @click="$emit('remove', selectedItems[idx - 1].uid)"
            :aria-label="`Remove ${selectedItems[idx - 1].name}`"
            title="Remove"
          >
            ✕
          </button>
        </template>
        <template v-else>
          <span class="bundle-progress__slot-placeholder">+ {{ idx }}</span>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  selectedCount: { type: Number, default: 0 },
  requiredCount: { type: Number, default: 3 },
  bundlePrice: { type: [Number, String], default: null },
  selectedItems: { type: Array, default: () => [] },
});

defineEmits(['remove']);

const isComplete = computed(() => props.selectedCount >= props.requiredCount);
const progressPct = computed(() => {
  if (props.requiredCount <= 0) return 100;
  return Math.min(100, Math.round((props.selectedCount / props.requiredCount) * 100));
});
const regularTotal = computed(() => props.selectedItems.reduce((s, i) => s + Number(i.selling_price || 0), 0));
const savings = computed(() => {
  if (!isComplete.value || !props.bundlePrice) return 0;
  return Math.max(0, regularTotal.value - Number(props.bundlePrice));
});
</script>

<style scoped>
.bundle-progress {
  background: #FFFDF9;
  border: 1px solid rgba(212, 175, 55, 0.5);
  border-radius: 12px;
  padding: 10px 12px;
  box-shadow: 0 4px 16px rgba(91, 22, 58, 0.08);
}
@media (min-width: 768px) {
  .bundle-progress {
    padding: 14px 16px;
  }
}
.bundle-progress__top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
  gap: 8px;
}
.bundle-progress__status {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}
.bundle-progress__label {
  font-weight: 700;
  font-size: 0.82rem;
  color: #5B163A;
}
.bundle-progress__savings {
  background: #DCFCE7;
  color: #0E6245;
  font-size: 0.7rem;
  font-weight: 700;
  padding: 2px 8px;
  border-radius: 99px;
}
.bundle-progress__price-wrap {
  display: flex;
  align-items: baseline;
  gap: 6px;
  flex-shrink: 0;
}
.bundle-progress__regular {
  font-size: 0.78rem;
  color: #9CA3AF;
  text-decoration: line-through;
}
.bundle-progress__price {
  font-weight: 800;
  font-size: 1.05rem;
  color: #800020;
}
.bundle-progress__track {
  width: 100%;
  height: 5px;
  background: #F1E9DF;
  border-radius: 99px;
  overflow: hidden;
  margin-bottom: 10px;
}
.bundle-progress__fill {
  height: 100%;
  background: linear-gradient(90deg, #D4AF37 0%, #800020 100%);
  border-radius: 99px;
  transition: width 0.3s ease;
}
.bundle-progress__slots {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 8px;
}
.bundle-progress__slot {
  height: 48px;
  border-radius: 8px;
  border: 1px dashed #D1D5DB;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.74rem;
  font-weight: 600;
  color: #9CA3AF;
  background: #FFFFFF;
  position: relative;
  overflow: hidden;
  padding: 4px;
  gap: 6px;
}
.bundle-progress__slot--filled {
  border-style: solid;
  border-color: #800020;
  background: rgba(128, 0, 32, 0.04);
  justify-content: center;
}
.bundle-progress__slot-img {
  width: 34px;
  height: 40px;
  object-fit: cover;
  border-radius: 5px;
}
.bundle-progress__slot-size {
  font-size: 0.72rem;
  font-weight: 700;
  color: #5B163A;
  background: rgba(212, 175, 55, 0.22);
  padding: 2px 7px;
  border-radius: 6px;
}
.bundle-progress__slot-remove {
  position: absolute;
  top: 2px;
  right: 2px;
  width: 20px;
  height: 20px;
  border-radius: 99px;
  border: none;
  background: #FEE2E2;
  color: #991B1B;
  font-size: 0.6rem;
  font-weight: 700;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>
