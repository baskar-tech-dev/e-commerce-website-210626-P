<template>
  <div>
    <label class="form-label">{{ label }}</label>
    <input
      type="text"
      v-model="search"
      placeholder="Search categories..."
      class="form-input"
      style="margin-bottom: var(--spacing-sm);"
    />
    <div style="max-height: 220px; overflow-y: auto; border: 1px solid var(--color-border); border-radius: 8px; padding: var(--spacing-sm); display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 8px;">
      <label
        v-for="cat in filteredCategories"
        :key="cat.id"
        style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; cursor: pointer; padding: 6px 8px; border-radius: 6px;"
        :style="modelValue.includes(cat.id) ? 'background: rgba(128, 0, 32, 0.06); font-weight: 600;' : ''"
      >
        <input
          type="checkbox"
          :checked="modelValue.includes(cat.id)"
          @change="toggleCategory(cat.id)"
        />
        <span>{{ cat.name }}</span>
      </label>
      <div v-if="filteredCategories.length === 0" style="color: var(--color-text-muted); font-size: 0.85rem; padding: 8px;">
        No categories found.
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  categories: { type: Array, default: () => [] },
  modelValue: { type: Array, default: () => [] },
  label: { type: String, default: 'Eligible Categories' },
});

const emit = defineEmits(['update:modelValue']);
const search = ref('');

const filteredCategories = computed(() => {
  const q = search.value.trim().toLowerCase();
  if (!q) return props.categories;
  return props.categories.filter(c => (c.name || '').toLowerCase().includes(q));
});

const toggleCategory = (id) => {
  const next = [...props.modelValue];
  const idx = next.indexOf(id);
  if (idx >= 0) next.splice(idx, 1);
  else next.push(id);
  emit('update:modelValue', next);
};
</script>
