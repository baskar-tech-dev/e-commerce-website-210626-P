<template>
  <article class="bundle-prod-card" :class="{ 'bundle-prod-card--selected': alreadySelected }">
    <div class="bundle-prod-card__img-wrap">
      <img
        :src="activeImage"
        :alt="product.name"
        loading="lazy"
        class="bundle-prod-card__img"
      />
      <span v-if="discountPct > 0" class="bundle-prod-card__badge">{{ discountPct }}% OFF</span>
      <span v-if="alreadySelected" class="bundle-prod-card__picked-badge">✓ Selected</span>
    </div>

    <div class="bundle-prod-card__body">
      <h3 class="bundle-prod-card__title">{{ product.name }}</h3>

      <div class="bundle-prod-card__prices">
        <span class="bundle-prod-card__price">₹{{ activePrice }}</span>
        <span v-if="activeMrp > activePrice" class="bundle-prod-card__mrp">₹{{ activeMrp }}</span>
      </div>

      <!-- Color Indicator / Selector -->
      <div v-if="uniqueColors.length === 1" class="bundle-prod-card__single-color">
        <span class="bundle-prod-card__color-dot" :style="{ backgroundColor: activeColorCode }"></span>
        <span>{{ uniqueColors[0] }}</span>
      </div>
      <div v-else-if="uniqueColors.length > 1" class="bundle-prod-card__variants">
        <div class="bundle-prod-card__chips">
          <button
            v-for="color in uniqueColors"
            :key="color"
            type="button"
            class="bundle-chip bundle-chip--color"
            :class="{ 'bundle-chip--active': selectedColor === color }"
            @click="selectColor(color)"
          >
            {{ color }}
          </button>
        </div>
      </div>

      <!-- Compact Single-Row Size Selector -->
      <div v-if="availableSizes.length > 0" class="bundle-prod-card__variants">
        <div class="bundle-prod-card__size-row">
          <button
            v-for="v in availableSizes"
            :key="v.id"
            type="button"
            class="bundle-chip"
            :class="{
              'bundle-chip--active': selectedVariant?.id === v.id,
              'bundle-chip--disabled': v.stock_quantity <= 0
            }"
            :disabled="v.stock_quantity <= 0"
            @click="selectedVariant = v"
          >
            {{ v.size || 'Free' }}
          </button>
        </div>
      </div>

      <button
        type="button"
        class="bundle-prod-card__add-btn"
        :class="{ 'bundle-prod-card__add-btn--picked': alreadySelected }"
        :disabled="!canAdd"
        @click="handleAdd"
      >
        <template v-if="!selectedVariant || selectedVariant.stock_quantity <= 0">
          Out of Stock
        </template>
        <template v-else-if="alreadySelected">
          ✓ Already in Combo
        </template>
        <template v-else-if="bundleFull">
          Combo Full ({{ requiredCount }}/{{ requiredCount }})
        </template>
        <template v-else>
          + Add ({{ selectedSize || 'Free' }})
        </template>
      </button>
    </div>
  </article>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  product: { type: Object, required: true },
  bundleFull: { type: Boolean, default: false },
  alreadySelected: { type: Boolean, default: false },
  preferredSize: { type: String, default: '' },
  requiredCount: { type: Number, default: 3 },
});

const emit = defineEmits(['add']);

const activeVariants = computed(() => (props.product.variants || []).filter(v => v.is_active));

const uniqueColors = computed(() => {
  const colors = activeVariants.value.map(v => v.color).filter(Boolean);
  return [...new Set(colors)];
});

const selectedColor = ref(uniqueColors.value[0] || '');
const selectedVariant = ref(null);

const availableSizes = computed(() => {
  if (!selectedColor.value) return activeVariants.value;
  return activeVariants.value.filter(v => v.color === selectedColor.value);
});

const pickDefaultVariant = () => {
  if (props.preferredSize) {
    const matched = availableSizes.value.find(
      v => v.size === props.preferredSize && v.stock_quantity > 0
    );
    if (matched) {
      selectedVariant.value = matched;
      return;
    }
  }
  selectedVariant.value = availableSizes.value.find(v => v.stock_quantity > 0) || availableSizes.value[0] || null;
};

const selectColor = (color) => {
  selectedColor.value = color;
  pickDefaultVariant();
};

watch(() => props.product, () => {
  selectedColor.value = uniqueColors.value[0] || '';
  pickDefaultVariant();
}, { immediate: true });

watch(() => props.preferredSize, () => {
  pickDefaultVariant();
});

const selectedSize = computed(() => selectedVariant.value?.size || '');
const activeColorCode = computed(() => selectedVariant.value?.color_code || '#800020');
const activePrice = computed(() => Number(selectedVariant.value?.selling_price ?? props.product.selling_price ?? 0));
const activeMrp = computed(() => Number(selectedVariant.value?.mrp ?? props.product.mrp ?? 0));
const discountPct = computed(() => {
  if (activeMrp.value <= activePrice.value || activeMrp.value <= 0) return 0;
  return Math.round(((activeMrp.value - activePrice.value) / activeMrp.value) * 100);
});
const activeImage = computed(() => props.product.primary_image_url || 'https://via.placeholder.com/400x500');

const canAdd = computed(() => {
  return !props.bundleFull && !props.alreadySelected && selectedVariant.value && selectedVariant.value.stock_quantity > 0;
});

const handleAdd = () => {
  if (!canAdd.value) return;
  emit('add', {
    product_id: props.product.id,
    product_uuid: props.product.uuid,
    product_variant_id: selectedVariant.value.id,
    name: props.product.name,
    sku: selectedVariant.value.sku,
    size: selectedVariant.value.size,
    color: selectedVariant.value.color,
    selling_price: activePrice.value,
    mrp: activeMrp.value,
    image: activeImage.value,
    stock_quantity: selectedVariant.value.stock_quantity,
  });
};
</script>

<style scoped>
.bundle-prod-card {
  background: #FFFFFF;
  border: 1px solid #EFEAE2;
  border-radius: 12px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.bundle-prod-card--selected {
  border: 2px solid #800020;
  box-shadow: 0 6px 18px rgba(128, 0, 32, 0.12);
}
.bundle-prod-card__img-wrap {
  position: relative;
  aspect-ratio: 3 / 4;
  background: #FAF5F0;
  overflow: hidden;
}
.bundle-prod-card__img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.bundle-prod-card__badge {
  position: absolute;
  top: 8px;
  left: 8px;
  background: #800020;
  color: #FFFDF9;
  font-size: 0.65rem;
  font-weight: 700;
  padding: 2px 7px;
  border-radius: 6px;
}
.bundle-prod-card__picked-badge {
  position: absolute;
  bottom: 8px;
  right: 8px;
  background: #0E6245;
  color: #FFFFFF;
  font-size: 0.68rem;
  font-weight: 700;
  padding: 3px 8px;
  border-radius: 99px;
}
.bundle-prod-card__body {
  padding: 10px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  flex: 1;
}
@media (min-width: 768px) {
  .bundle-prod-card__body {
    padding: 14px;
    gap: 8px;
  }
}
.bundle-prod-card__title {
  font-family: 'Playfair Display', serif;
  font-size: 0.88rem;
  font-weight: 600;
  color: #1F2937;
  margin: 0;
  line-height: 1.25;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  min-height: 2.2rem;
}
@media (min-width: 768px) {
  .bundle-prod-card__title {
    font-size: 0.96rem;
  }
}
.bundle-prod-card__prices {
  display: flex;
  align-items: baseline;
  gap: 6px;
}
.bundle-prod-card__price {
  font-weight: 700;
  font-size: 0.95rem;
  color: #800020;
}
.bundle-prod-card__mrp {
  font-size: 0.76rem;
  color: #9CA3AF;
  text-decoration: line-through;
}
.bundle-prod-card__single-color {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 0.74rem;
  color: #4B5563;
  font-weight: 500;
}
.bundle-prod-card__color-dot {
  width: 10px;
  height: 10px;
  border-radius: 99px;
  border: 1px solid rgba(0, 0, 0, 0.15);
  flex-shrink: 0;
}
.bundle-prod-card__chips,
.bundle-prod-card__size-row {
  display: flex;
  flex-wrap: nowrap;
  overflow-x: auto;
  gap: 5px;
  scrollbar-width: none;
}
.bundle-prod-card__size-row::-webkit-scrollbar,
.bundle-prod-card__chips::-webkit-scrollbar {
  display: none;
}
.bundle-chip {
  min-width: 34px;
  height: 30px;
  padding: 0 8px;
  border-radius: 7px;
  border: 1px solid #D1D5DB;
  background: #FFFDF9;
  font-size: 0.72rem;
  font-weight: 600;
  cursor: pointer;
  flex-shrink: 0;
}
.bundle-chip--color {
  font-size: 0.7rem;
}
.bundle-chip--active {
  border-color: #800020;
  background: rgba(128, 0, 32, 0.08);
  color: #800020;
  font-weight: 700;
}
.bundle-chip--disabled {
  opacity: 0.35;
  cursor: not-allowed;
  text-decoration: line-through;
}
.bundle-prod-card__add-btn {
  margin-top: auto;
  min-height: 44px;
  width: 100%;
  border: none;
  border-radius: 9px;
  background: #800020;
  color: #FFFDF9;
  font-weight: 700;
  font-size: 0.82rem;
  cursor: pointer;
  transition: background 0.2s ease;
}
.bundle-prod-card__add-btn:hover:not(:disabled) {
  background: #5B163A;
}
.bundle-prod-card__add-btn:disabled {
  background: #E5E7EB;
  color: #6B7280;
  cursor: not-allowed;
}
.bundle-prod-card__add-btn--picked:disabled {
  background: #DCFCE7;
  color: #0E6245;
}
</style>
