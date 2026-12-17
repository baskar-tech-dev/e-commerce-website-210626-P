<template>
  <div>
    <label class="form-label">{{ label }}</label>
    <div style="display: flex; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
      <input
        type="text"
        v-model="searchQuery"
        @input="debouncedSearch"
        placeholder="Search products by name or SKU..."
        class="form-input"
      />
    </div>

    <!-- Selected chips -->
    <div v-if="selectedProducts.length > 0" style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: var(--spacing-sm);">
      <span
        v-for="prod in selectedProducts"
        :key="prod.id"
        class="badge badge--primary"
        style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px;"
      >
        {{ prod.name }}
        <button type="button" @click="toggleProduct(prod)" style="background: none; border: none; color: inherit; cursor: pointer; font-weight: bold;">×</button>
      </span>
    </div>

    <!-- Searchable product list -->
    <div style="max-height: 280px; overflow-y: auto; border: 1px solid var(--color-border); border-radius: 8px;">
      <div v-if="loading" style="padding: 1rem; text-align: center; font-size: 0.85rem; color: var(--color-text-muted);">
        Searching products...
      </div>
      <div v-else-if="products.length === 0" style="padding: 1rem; text-align: center; font-size: 0.85rem; color: var(--color-text-muted);">
        No products match your search.
      </div>
      <div
        v-else
        v-for="prod in products"
        :key="prod.id"
        @click="toggleProduct(prod)"
        style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-bottom: 1px solid var(--color-border); cursor: pointer;"
        :style="modelValue.includes(prod.id) ? 'background: rgba(128, 0, 32, 0.05);' : ''"
      >
        <input type="checkbox" :checked="modelValue.includes(prod.id)" @click.stop="toggleProduct(prod)" />
        <img
          :src="prod.primary_image_url || 'https://via.placeholder.com/40'"
          alt=""
          style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; flex-shrink: 0;"
        />
        <div style="flex: 1; min-width: 0;">
          <div style="font-weight: 600; font-size: 0.85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ prod.name }}</div>
          <div style="font-size: 0.75rem; color: var(--color-text-muted);">
            {{ prod.category?.name || 'Uncategorized' }} · Stock: {{ prod.total_stock ?? 0 }}
          </div>
        </div>
        <div style="text-align: right; font-size: 0.82rem;">
          <div style="font-weight: 700;">₹{{ prod.selling_price }}</div>
          <div v-if="prod.mrp > prod.selling_price" style="font-size: 0.72rem; text-decoration: line-through; color: var(--color-text-muted);">₹{{ prod.mrp }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const props = defineProps({
  modelValue: { type: Array, default: () => [] },
  initialSelected: { type: Array, default: () => [] },
  label: { type: String, default: 'Select Products' },
});

const emit = defineEmits(['update:modelValue']);

const searchQuery = ref('');
const products = ref([]);
const knownProducts = ref({});
const loading = ref(false);
let timer = null;

const selectedProducts = computed(() => {
  return props.modelValue.map(id => knownProducts.value[id]).filter(Boolean);
});

const fetchProducts = async () => {
  loading.value = true;
  try {
    const res = await axios.get('/api/admin/products', {
      params: { search: searchQuery.value, per_page: 25 },
    });
    const list = res.data?.data || [];
    products.value = list;
    list.forEach(p => {
      knownProducts.value[p.id] = p;
    });
  } catch (e) {
    console.error('Failed to search products', e);
  } finally {
    loading.value = false;
  }
};

const debouncedSearch = () => {
  clearTimeout(timer);
  timer = setTimeout(fetchProducts, 300);
};

const toggleProduct = (prod) => {
  knownProducts.value[prod.id] = prod;
  const next = [...props.modelValue];
  const idx = next.indexOf(prod.id);
  if (idx >= 0) next.splice(idx, 1);
  else next.push(prod.id);
  emit('update:modelValue', next);
};

onMounted(() => {
  props.initialSelected.forEach(p => {
    knownProducts.value[p.id] = p;
  });
  fetchProducts();
});
</script>
