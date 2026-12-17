<template>
  <div class="glass-panel" style="padding: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
    <h3 class="card-header-title" style="margin-bottom: var(--spacing-md);">D. Date &amp; Time Scheduling</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--spacing-md);">
      <div>
        <label class="form-label">Campaign Start Date &amp; Time *</label>
        <input
          type="datetime-local"
          :value="startAt"
          @input="$emit('update:startAt', $event.target.value)"
          class="form-input"
          required
        />
      </div>

      <div>
        <label class="form-label">Campaign End Date &amp; Time *</label>
        <input
          type="datetime-local"
          :value="endAt"
          @input="$emit('update:endAt', $event.target.value)"
          class="form-input"
          required
        />
      </div>

      <div>
        <label class="form-label">Store Timezone</label>
        <select
          :value="timezone"
          @change="$emit('update:timezone', $event.target.value)"
          class="form-input"
        >
          <option value="Asia/Kolkata">Asia/Kolkata (IST, UTC+05:30)</option>
          <option value="UTC">UTC</option>
        </select>
      </div>
    </div>

    <p style="font-size: 0.78rem; color: var(--color-text-muted); margin-top: var(--spacing-sm);">
      Campaigns automatically activate at Start Date/Time and expire immediately at End Date/Time based on server time.
    </p>
  </div>
</template>

<script setup>
defineProps({
  startAt: { type: String, default: '' },
  endAt: { type: String, default: '' },
  timezone: { type: String, default: 'Asia/Kolkata' },
});

defineEmits(['update:startAt', 'update:endAt', 'update:timezone']);
</script>
