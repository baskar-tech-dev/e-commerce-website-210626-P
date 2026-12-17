<template>
  <section
    v-if="offer"
    class="bundle-campaign-banner"
    :class="{ 'bundle-campaign-banner--with-image': !!bannerImageUrl }"
    aria-label="Special Combo Offer"
  >
    <div v-if="bannerImageUrl" class="bundle-campaign-banner__media">
      <img
        :src="bannerImageUrl"
        :alt="offer.customer_title || offer.name"
        loading="lazy"
        class="bundle-campaign-banner__img"
      />
    </div>

    <div class="bundle-campaign-banner__body">
      <div class="bundle-campaign-banner__content">
        <div class="bundle-campaign-banner__badge">SPECIAL COMBO OFFER</div>
        <h2 class="bundle-campaign-banner__title">{{ offer.customer_title }}</h2>
        <p v-if="offer.customer_description" class="bundle-campaign-banner__desc">
          {{ offer.customer_description }}
        </p>
        <div class="bundle-campaign-banner__meta">
          <span v-if="offer.offer_type === 'fixed_bundle'" class="bundle-campaign-banner__price">
            ₹{{ Number(offer.bundle_price).toLocaleString('en-IN') }}
          </span>
          <span class="bundle-campaign-banner__validity">
            <template v-if="offer.show_countdown && countdownText">
              ⏳ Ends in {{ countdownText }}
            </template>
            <template v-else>
              Valid until {{ formatEndDate(offer.end_at) }}
            </template>
          </span>
        </div>
        <div class="bundle-campaign-banner__perks">
          <span>✓ Mix Any {{ offer.required_quantity }} Styles</span>
          <span>✓ Instant Combo Discount</span>
        </div>
      </div>

      <div class="bundle-campaign-banner__cta-wrap">
        <router-link :to="`/offers/${offer.slug}`" class="bundle-campaign-banner__cta">
          BUILD YOUR COMBO →
        </router-link>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  offer: { type: Object, required: true },
});

const bannerImageUrl = computed(() => props.offer?.banner_image_url || props.offer?.banner_image || '');

const countdownText = ref('');
let timer = null;

const updateCountdown = () => {
  if (!props.offer?.end_at || !props.offer?.show_countdown) {
    countdownText.value = '';
    return;
  }
  const diff = new Date(props.offer.end_at).getTime() - Date.now();
  if (diff <= 0) {
    countdownText.value = '';
    return;
  }
  const days = Math.floor(diff / (1000 * 60 * 60 * 24));
  const hrs = Math.floor((diff / (1000 * 60 * 60)) % 24);
  const mins = Math.floor((diff / (1000 * 60)) % 60);
  countdownText.value = days > 0 ? `${days}d ${hrs}h ${mins}m` : `${hrs}h ${mins}m`;
};

onMounted(() => {
  updateCountdown();
  timer = setInterval(updateCountdown, 60000);
});

onUnmounted(() => {
  if (timer) clearInterval(timer);
});

const formatEndDate = (iso) => {
  if (!iso) return 'Limited Time';
  return new Date(iso).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });
};
</script>

<style scoped>
.bundle-campaign-banner {
  background: linear-gradient(135deg, #FFFDF9 0%, #FAF2E6 100%);
  border: 1px solid rgba(212, 175, 55, 0.45);
  border-radius: 16px;
  overflow: hidden;
  margin-bottom: 24px;
  box-shadow: 0 8px 24px rgba(91, 22, 58, 0.06);
  display: flex;
  flex-direction: column;
}
@media (min-width: 768px) {
  .bundle-campaign-banner--with-image {
    flex-direction: row;
    align-items: stretch;
    max-width: 960px;
    margin-left: auto;
    margin-right: auto;
  }
}
.bundle-campaign-banner__media {
  width: 100%;
  overflow: hidden;
  background: #FAF5F0;
}
.bundle-campaign-banner__img {
  width: 100%;
  height: auto;
  display: block;
}
@media (min-width: 768px) {
  .bundle-campaign-banner--with-image .bundle-campaign-banner__media {
    width: 340px;
    flex-shrink: 0;
  }
  .bundle-campaign-banner__img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
}
.bundle-campaign-banner__body {
  flex: 1;
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 16px;
  justify-content: space-between;
}
@media (min-width: 768px) {
  .bundle-campaign-banner__body {
    flex-direction: row;
    align-items: center;
    padding: 32px 40px;
  }
  .bundle-campaign-banner--with-image .bundle-campaign-banner__body {
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    gap: 20px;
  }
  .bundle-campaign-banner--with-image .bundle-campaign-banner__title {
    font-size: 2rem;
    line-height: 1.2;
  }
  .bundle-campaign-banner--with-image .bundle-campaign-banner__price {
    font-size: 1.65rem;
  }
}
.bundle-campaign-banner__perks {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 10px;
  font-size: 0.78rem;
  font-weight: 600;
  color: #0E6245;
}
.bundle-campaign-banner__badge {
  display: inline-block;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  color: #800020;
  background: rgba(212, 175, 55, 0.2);
  padding: 4px 12px;
  border-radius: 99px;
  margin-bottom: 8px;
}
.bundle-campaign-banner__title {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
  font-weight: 700;
  color: #1F2937;
  margin: 0 0 6px;
}
.bundle-campaign-banner__desc {
  font-size: 0.9rem;
  color: #4B5563;
  margin: 0 0 10px;
}
.bundle-campaign-banner__meta {
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
}
.bundle-campaign-banner__price {
  font-size: 1.35rem;
  font-weight: 800;
  color: #800020;
}
.bundle-campaign-banner__validity {
  font-size: 0.82rem;
  font-weight: 600;
  color: #5B163A;
}
.bundle-campaign-banner__cta {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 48px;
  padding: 0 24px;
  background: #800020;
  color: #FFFDF9;
  font-weight: 600;
  font-size: 0.9rem;
  letter-spacing: 0.04em;
  border-radius: 99px;
  text-decoration: none;
  box-shadow: 0 4px 14px rgba(128, 0, 32, 0.25);
  transition: transform 0.2s ease, background 0.2s ease;
}
.bundle-campaign-banner__cta:hover {
  background: #5B163A;
  transform: translateY(-1px);
}
</style>
