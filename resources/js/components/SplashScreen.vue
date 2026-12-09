<template>
  <Transition name="splash-fade">
    <div
      v-if="show"
      class="brand-splash-screen"
      role="dialog"
      aria-modal="true"
      aria-label="Maya Sree Fashion Splash Screen"
      tabindex="-1"
      @keydown.esc="$emit('close')"
    >
      <!-- Champagne-Ivory Flowing Silk Backdrop -->
      <div class="splash-silk-backdrop" aria-hidden="true"></div>
      <div class="splash-silk-tint" aria-hidden="true"></div>

      <!-- Subtle Gold Botanical Line-Art Corner Flourishes (Pointer-Events None, Safe Perimeter) -->
      <svg
        class="splash-botanical splash-botanical--top-left"
        viewBox="0 0 220 220"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
      >
        <g stroke="#B88635" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round" opacity="0.58">
          <path d="M12 195 C38 145, 76 108, 128 74" />
          <path d="M48 152 C28 134, 18 112, 26 92 C46 96, 62 118, 48 152 Z" />
          <path d="M48 152 C38 128, 34 110, 26 92" />
          <path d="M78 116 C64 88, 68 58, 92 42 C104 64, 98 94, 78 116 Z" />
          <path d="M78 116 C82 90, 86 68, 92 42" />
          <path d="M98 98 C124 88, 152 94, 168 112 C146 122, 118 118, 98 98 Z" />
          <path d="M98 98 C122 102, 145 106, 168 112" />
          <path d="M128 74 C134 48, 154 28, 178 22 C176 48, 156 68, 128 74 Z" />
          <path d="M128 74 C146 56, 162 40, 178 22" />
          <path d="M62 132 C88 134, 112 146, 124 166 C98 168, 76 154, 62 132 Z" />
        </g>
      </svg>

      <svg
        class="splash-botanical splash-botanical--mid-right"
        viewBox="0 0 180 180"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
      >
        <g stroke="#B88635" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round" opacity="0.52">
          <path d="M172 52 C140 66, 110 88, 86 116" />
          <path d="M126 78 C110 58, 110 34, 128 18 C142 36, 142 60, 126 78 Z" />
          <path d="M126 78 C126 56, 126 38, 128 18" />
          <path d="M104 96 C78 92, 54 102, 42 120 C66 128, 90 120, 104 96 Z" />
          <path d="M104 96 C82 104, 62 112, 42 120" />
          <path d="M138 70 C152 84, 162 104, 158 124 C140 114, 132 94, 138 70 Z" />
        </g>
      </svg>

      <svg
        class="splash-botanical splash-botanical--bottom-left"
        viewBox="0 0 240 240"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
      >
        <g stroke="#B88635" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round" opacity="0.62">
          <path d="M18 228 C52 178, 92 136, 144 96" />
          <path d="M44 196 C22 176, 18 148, 32 130 C52 142, 60 170, 44 196 Z" />
          <path d="M44 196 C38 172, 34 150, 32 130" />
          <path d="M68 172 C94 172, 118 186, 128 208 C102 210, 78 196, 68 172 Z" />
          <path d="M96 142 C78 118, 80 88, 100 70 C118 90, 116 120, 96 142 Z" />
          <path d="M96 142 C98 116, 98 92, 100 70" />
          <!-- Delicate Blossom -->
          <g transform="translate(148, 92)">
            <path d="M0 0 C-10 -18, -8 -36, 4 -44 C14 -32, 14 -14, 0 0 Z" />
            <path d="M0 0 C16 -14, 34 -14, 44 -2 C32 10, 14 12, 0 0 Z" />
            <path d="M0 0 C18 10, 26 28, 18 42 C4 34, -4 18, 0 0 Z" />
            <path d="M0 0 C-16 14, -34 12, -42 -2 C-30 -12, -12 -10, 0 0 Z" />
            <circle cx="0" cy="0" r="4.5" fill="#C99A45" fill-opacity="0.35" />
          </g>
        </g>
      </svg>

      <!-- 5 Floating Deep-Maroon Silk Petals (Perimeter Only, Never Overlapping Text) -->
      <div class="splash-petals" aria-hidden="true">
        <svg class="splash-petal splash-petal--1" viewBox="0 0 40 24" fill="none">
          <defs>
            <linearGradient id="petalGrad1" x1="0" y1="0" x2="40" y2="24" gradientUnits="userSpaceOnUse">
              <stop offset="0%" stop-color="#B84A6A" />
              <stop offset="55%" stop-color="#7D1C3A" />
              <stop offset="100%" stop-color="#4A0D20" />
            </linearGradient>
          </defs>
          <path d="M3 14 C10 2, 26 1, 37 12 C28 21, 13 22, 3 14 Z" fill="url(#petalGrad1)" />
        </svg>

        <svg class="splash-petal splash-petal--2" viewBox="0 0 40 24" fill="none">
          <path d="M4 11 C12 2, 28 3, 37 14 C26 22, 12 20, 4 11 Z" fill="url(#petalGrad1)" />
        </svg>

        <svg class="splash-petal splash-petal--3" viewBox="0 0 40 24" fill="none">
          <path d="M3 13 C12 3, 27 2, 36 11 C28 20, 14 22, 3 13 Z" fill="url(#petalGrad1)" />
        </svg>

        <svg class="splash-petal splash-petal--4" viewBox="0 0 40 24" fill="none">
          <path d="M4 14 C11 3, 25 2, 37 12 C27 21, 14 21, 4 14 Z" fill="url(#petalGrad1)" />
        </svg>

        <svg class="splash-petal splash-petal--5" viewBox="0 0 40 24" fill="none">
          <path d="M3 12 C12 2, 28 3, 37 13 C27 21, 13 20, 3 12 Z" fill="url(#petalGrad1)" />
        </svg>
      </div>

      <!-- Center Warm Ambient Lighting Bloom -->
      <div class="splash-center-glow" aria-hidden="true"></div>

      <!-- Top-Right 'Enter Store' Pill CTA -->
      <button
        type="button"
        class="splash-skip-btn"
        @click="$emit('close')"
        aria-label="Enter Store"
        title="Enter Store"
      >
        <span>Enter Store</span>
        <span class="skip-arrow" aria-hidden="true">→</span>
      </button>

      <!-- Main Centered Brand Composition -->
      <div class="splash-content">
        <!-- Deep Maroon & Metallic Gold Medallion Logo -->
        <div class="splash-logo-wrapper">
          <div class="splash-logo-glow" aria-hidden="true"></div>
          <div class="splash-logo-medallion">
            <div class="splash-logo-inner">
              <img
                :src="'/asset/profile/logo.png'"
                alt="Maya Sree Fashion Logo"
                class="splash-logo-img"
              />
              <div class="splash-logo-shimmer-sweep" aria-hidden="true"></div>
            </div>
          </div>
        </div>

        <!-- Two-Line Editorial Brand Title -->
        <h1 class="splash-brand-name">
          <span class="splash-brand-line">MAYA SREE</span>
          <span class="splash-brand-line">FASHION</span>
        </h1>

        <!-- Ornamental Gold Lotus & Dot Divider -->
        <div class="splash-lotus-divider" aria-hidden="true">
          <span class="divider-wing divider-wing--left"></span>
          <span class="divider-dot"></span>
          <svg class="divider-lotus" viewBox="0 0 48 30" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="lotusGold" x1="0" y1="0" x2="48" y2="30" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#F2D488" />
                <stop offset="50%" stop-color="#C8963E" />
                <stop offset="100%" stop-color="#9A6C22" />
              </linearGradient>
            </defs>
            <path d="M24 3 C28 10, 29 18, 24 25 C19 18, 20 10, 24 3 Z" fill="url(#lotusGold)" stroke="#8F611E" stroke-width="0.7" />
            <path d="M23 25 C16 22, 11 16, 11 9 C16 11, 20 17, 23 25 Z" fill="url(#lotusGold)" fill-opacity="0.88" stroke="#8F611E" stroke-width="0.7" />
            <path d="M25 25 C32 22, 37 16, 37 9 C32 11, 28 17, 25 25 Z" fill="url(#lotusGold)" fill-opacity="0.88" stroke="#8F611E" stroke-width="0.7" />
            <path d="M21 26 C13 25, 7 21, 4 15 C10 16, 16 20, 21 26 Z" fill="url(#lotusGold)" fill-opacity="0.72" stroke="#8F611E" stroke-width="0.6" />
            <path d="M27 26 C35 25, 41 21, 44 15 C38 16, 32 20, 27 26 Z" fill="url(#lotusGold)" fill-opacity="0.72" stroke="#8F611E" stroke-width="0.6" />
          </svg>
          <span class="divider-dot"></span>
          <span class="divider-wing divider-wing--right"></span>
        </div>

        <!-- Brand Tagline -->
        <p class="splash-tagline">A Mother's Dream • A Fashion Legacy</p>

        <!-- Ornate Champagne-Gold Tamil Announcement Plaque -->
        <div
          v-if="displayGreeting"
          class="splash-announcement-wrapper"
        >
          <!-- Top Center Lotus Crest -->
          <div class="plaque-top-ornament" aria-hidden="true">
            <span class="ornament-dot"></span>
            <svg class="ornament-crest" viewBox="0 0 36 22" fill="none">
              <path d="M18 2 C21 8, 22 14, 18 20 C14 14, 15 8, 18 2 Z" fill="#D4A64A" stroke="#8F611E" stroke-width="0.7" />
              <path d="M17 19 C11 17, 7 12, 7 7 C11 8, 15 13, 17 19 Z" fill="#E8C56E" stroke="#8F611E" stroke-width="0.65" />
              <path d="M19 19 C25 17, 29 12, 29 7 C25 8, 21 13, 19 19 Z" fill="#E8C56E" stroke="#8F611E" stroke-width="0.65" />
            </svg>
            <span class="ornament-dot"></span>
          </div>

          <div class="splash-announcement-plaque">
            <!-- Left Lit Traditional Diya -->
            <svg class="plaque-diya" viewBox="0 0 44 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <defs>
                <radialGradient id="diyaGlowL" cx="50%" cy="32%" r="48%">
                  <stop offset="0%" stop-color="#FFF5B8" stop-opacity="0.95" />
                  <stop offset="55%" stop-color="#F6B93B" stop-opacity="0.38" />
                  <stop offset="100%" stop-color="#F6B93B" stop-opacity="0" />
                </radialGradient>
                <linearGradient id="diyaBowlL" x1="6" y1="28" x2="38" y2="42" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#B96528" />
                  <stop offset="50%" stop-color="#7B3412" />
                  <stop offset="100%" stop-color="#4A1D08" />
                </linearGradient>
              </defs>
              <circle cx="22" cy="17" r="16" fill="url(#diyaGlowL)" />
              <path class="diya-flame" d="M22 6 C25.5 12, 27 17, 25 22 C24 24.5, 20 24.5, 19 22 C17 17, 18.5 12, 22 6 Z" fill="#F59E0B" />
              <path class="diya-flame-core" d="M22 11 C24 14.5, 24.5 18, 23 21 C22.5 22.5, 21.5 22.5, 21 21 C19.5 18, 20 14.5, 22 11 Z" fill="#FEF3C7" />
              <path d="M5 29 C11 27, 33 27, 39 29 C37 37, 30 41, 22 41 C14 41, 7 37, 5 29 Z" fill="url(#diyaBowlL)" stroke="#D4A64A" stroke-width="0.9" />
              <ellipse cx="22" cy="29" rx="16.5" ry="3.2" fill="#9A481B" stroke="#E5B95C" stroke-width="0.8" />
              <ellipse cx="22" cy="29" rx="12" ry="1.8" fill="#5A220A" />
            </svg>

            <!-- Tamil Festive Announcement Text -->
            <p class="plaque-text">{{ displayGreeting }}</p>

            <!-- Right Lit Traditional Diya -->
            <svg class="plaque-diya" viewBox="0 0 44 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <circle cx="22" cy="17" r="16" fill="url(#diyaGlowL)" />
              <path class="diya-flame" d="M22 6 C25.5 12, 27 17, 25 22 C24 24.5, 20 24.5, 19 22 C17 17, 18.5 12, 22 6 Z" fill="#F59E0B" />
              <path class="diya-flame-core" d="M22 11 C24 14.5, 24.5 18, 23 21 C22.5 22.5, 21.5 22.5, 21 21 C19.5 18, 20 14.5, 22 11 Z" fill="#FEF3C7" />
              <path d="M5 29 C11 27, 33 27, 39 29 C37 37, 30 41, 22 41 C14 41, 7 37, 5 29 Z" fill="url(#diyaBowlL)" stroke="#D4A64A" stroke-width="0.9" />
              <ellipse cx="22" cy="29" rx="16.5" ry="3.2" fill="#9A481B" stroke="#E5B95C" stroke-width="0.8" />
              <ellipse cx="22" cy="29" rx="12" ry="1.8" fill="#5A220A" />
            </svg>
          </div>

          <!-- Bottom Center 3-Diamond Accent -->
          <div class="plaque-bottom-ornament" aria-hidden="true">
            <span class="ornament-dot"></span>
            <span class="ornament-diamond"></span>
            <span class="ornament-dot"></span>
          </div>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { computed } from 'vue';
import { useFestivalStore } from '../stores/festival';

const DEFAULT_TAMIL_ANNOUNCEMENT =
  '🎄 இந்த கிறிஸ்துமஸில் அழகுடன் ஜொலியுங்கள்! ✨ 2027 உங்கள் ஸ்டைலுக்கும் கனவுகளுக்கும் புதிய தொடக்கமாகட்டும்! 🎁';

defineProps({
  show: {
    type: Boolean,
    default: true,
  },
});

defineEmits(['close']);

const festivalStore = useFestivalStore();

const displayGreeting = computed(() => {
  if (
    festivalStore.isFestivalActive &&
    festivalStore.splashEnabled &&
    festivalStore.splashGreeting &&
    festivalStore.splashGreeting.trim() &&
    festivalStore.splashGreeting !== 'Wishing You a Joyous Festive Season'
  ) {
    return festivalStore.splashGreeting.trim();
  }
  return DEFAULT_TAMIL_ANNOUNCEMENT;
});
</script>

<style scoped>
/* Root Full-Viewport Splash Overlay */
.brand-splash-screen {
  position: fixed;
  inset: 0;
  width: 100%;
  height: 100dvh;
  background-color: #F7E8CF;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 99999;
  overflow: hidden;
  user-select: none;
  box-sizing: border-box;
  will-change: opacity;
}

/* Flowing Champagne-Ivory Silk Backdrop */
.splash-silk-backdrop {
  position: absolute;
  inset: -6%;
  background-image: url('/asset/profile/white_silk_bg.png');
  background-size: cover;
  background-position: center;
  filter: sepia(0.28) saturate(1.18) brightness(0.99) contrast(1.04);
  opacity: 0;
  animation:
    silkFadeIn 0.9s ease-out forwards,
    silkCinematicFlow 24s cubic-bezier(0.4, 0, 0.2, 1) infinite alternate;
  will-change: transform, opacity;
}

@keyframes silkFadeIn {
  from {
    opacity: 0;
    transform: scale(1.03);
  }
  to {
    opacity: 0.96;
    transform: scale(1);
  }
}

@keyframes silkCinematicFlow {
  0% {
    transform: scale(1) translate(0, 0);
  }
  100% {
    transform: scale(1.03) translate(-10px, -8px);
  }
}

/* Warm Champagne Gold Radial Lighting (Preserves Silk Folds) */
.splash-silk-tint {
  position: absolute;
  inset: 0;
  background:
    radial-gradient(circle at 50% 44%, rgba(255, 248, 232, 0.22) 0%, rgba(242, 212, 162, 0.28) 65%, rgba(224, 182, 120, 0.36) 100%);
  pointer-events: none;
}

/* Center Warm Ambient Glow */
.splash-center-glow {
  position: absolute;
  width: clamp(280px, 38vw, 460px);
  height: clamp(280px, 38vw, 460px);
  border-radius: 50%;
  background: radial-gradient(
    circle,
    rgba(255, 244, 214, 0.65) 0%,
    rgba(229, 189, 122, 0.24) 48%,
    rgba(247, 232, 207, 0) 75%
  );
  pointer-events: none;
  z-index: 1;
}

/* Gold Botanical Line-Art Corner Flourishes */
.splash-botanical {
  position: absolute;
  pointer-events: none;
  z-index: 1;
}

.splash-botanical--top-left {
  top: 0;
  left: 0;
  width: clamp(135px, 18vw, 240px);
  height: auto;
}

.splash-botanical--mid-right {
  top: 26%;
  right: 0;
  width: clamp(100px, 14vw, 195px);
  height: auto;
}

.splash-botanical--bottom-left {
  bottom: 0;
  left: 0;
  width: clamp(145px, 20vw, 250px);
  height: auto;
}

/* 5 Floating Maroon Silk Petals (Perimeter Only) */
.splash-petals {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 1;
}

.splash-petal {
  position: absolute;
  width: clamp(22px, 2.4vw, 34px);
  height: auto;
  filter: drop-shadow(0 6px 8px rgba(77, 15, 36, 0.22));
  opacity: 0.92;
  animation: petalFloat 6s ease-in-out infinite alternate;
}

.splash-petal--1 {
  top: 23%;
  right: 11%;
  transform: rotate(22deg);
  animation-delay: 0s;
}

.splash-petal--2 {
  top: 41%;
  left: 9%;
  transform: rotate(-32deg) scale(0.88);
  animation-delay: 0.8s;
}

.splash-petal--3 {
  top: 63%;
  right: 6%;
  transform: rotate(-18deg);
  animation-delay: 1.4s;
}

.splash-petal--4 {
  bottom: 15%;
  right: 14%;
  transform: rotate(15deg) scale(0.92);
  animation-delay: 2s;
}

.splash-petal--5 {
  bottom: 9%;
  left: 32%;
  transform: rotate(36deg) scale(0.84);
  animation-delay: 1.1s;
}

@keyframes petalFloat {
  0% {
    margin-top: 0;
  }
  100% {
    margin-top: -8px;
  }
}

/* Top-Right 'Enter Store' Pill CTA (44px+ Touch Target) */
.splash-skip-btn {
  position: absolute;
  top: 24px;
  right: 24px;
  z-index: 30;
  min-height: 44px;
  min-width: 44px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  background: linear-gradient(180deg, rgba(255, 251, 242, 0.95) 0%, rgba(249, 237, 210, 0.94) 100%);
  border: 1.5px solid #C89943;
  color: #4D0F24;
  font-family: 'Poppins', sans-serif;
  font-size: 0.875rem;
  font-weight: 600;
  letter-spacing: 0.03em;
  padding: 10px 22px;
  border-radius: 9999px;
  cursor: pointer;
  box-shadow:
    0 4px 14px rgba(132, 92, 28, 0.16),
    inset 0 1px 0 rgba(255, 255, 255, 0.85);
  transition: all 0.25s ease;
}

.splash-skip-btn:hover {
  background: #4D0F24;
  color: #F7E7A9;
  border-color: #D4AF37;
  transform: translateY(-1px);
  box-shadow: 0 8px 20px rgba(77, 15, 36, 0.28);
}

.splash-skip-btn:focus-visible {
  outline: 2px solid #4D0F24;
  outline-offset: 3px;
}

.splash-skip-btn .skip-arrow {
  transition: transform 0.2s ease;
}

.splash-skip-btn:hover .skip-arrow {
  transform: translateX(3px);
}

/* Centered Brand Composition */
.splash-content {
  position: relative;
  z-index: 5;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  width: 100%;
  max-width: 640px;
  padding: 24px 20px;
  box-sizing: border-box;
}

/* Logo Medallion */
.splash-logo-wrapper {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 24px;
}

.splash-logo-glow {
  position: absolute;
  width: 196px;
  height: 196px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(243, 212, 136, 0.55) 0%, rgba(212, 166, 74, 0.16) 55%, transparent 75%);
  pointer-events: none;
}

/* Metallic Gold Beveled Medallion Frame (No White Ring) */
.splash-logo-medallion {
  width: 158px;
  height: 158px;
  border-radius: 50%;
  padding: 4px;
  background: linear-gradient(135deg, #FFF3C4 0%, #D9AA4E 35%, #9B6B20 65%, #F2D68A 100%);
  box-shadow:
    0 12px 30px rgba(77, 15, 36, 0.24),
    0 0 0 1px rgba(155, 107, 32, 0.4),
    inset 0 1px 2px rgba(255, 255, 255, 0.8);
  position: relative;
  z-index: 2;
  opacity: 0;
  transform: scale(0.92);
  animation: logoEntrance 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards;
}

@keyframes logoEntrance {
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.splash-logo-inner {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  overflow: hidden;
  background: #4D0F24;
  border: 1.5px solid rgba(249, 229, 158, 0.55);
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}

.splash-logo-img {
  width: 106%;
  height: 106%;
  object-fit: cover;
  display: block;
  filter: sepia(0.18) saturate(1.18) contrast(1.06);
}

/* Subtle Shimmer Sweep Across Medallion */
.splash-logo-shimmer-sweep {
  position: absolute;
  top: 0;
  left: -140%;
  width: 90%;
  height: 100%;
  background: linear-gradient(
    105deg,
    transparent 0%,
    rgba(255, 245, 210, 0) 25%,
    rgba(255, 245, 210, 0.42) 50%,
    rgba(255, 245, 210, 0) 75%,
    transparent 100%
  );
  transform: skewX(-22deg);
  animation: shimmerSweep 1.3s cubic-bezier(0.16, 1, 0.3, 1) 0.8s forwards;
  pointer-events: none;
}

@keyframes shimmerSweep {
  to {
    left: 190%;
  }
}

/* Two-Line Brand Title */
.splash-brand-name {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(2.2rem, 4.2vw, 3.35rem);
  font-weight: 600;
  color: #4D0F24;
  letter-spacing: 0.15em;
  line-height: 1.14;
  text-transform: uppercase;
  margin: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  opacity: 0;
  transform: translateY(12px);
  animation: fadeUpIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.35s forwards;
}

.splash-brand-line {
  display: block;
}

/* Ornamental Gold Lotus Divider */
.splash-lotus-divider {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: min(76%, 290px);
  margin: 14px 0 12px;
  opacity: 0;
  animation: fadeUpIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.5s forwards;
}

.divider-wing {
  flex: 1;
  height: 1.5px;
}

.divider-wing--left {
  background: linear-gradient(90deg, transparent 0%, #C8963E 100%);
}

.divider-wing--right {
  background: linear-gradient(90deg, #C8963E 0%, transparent 100%);
}

.divider-dot {
  width: 4px;
  height: 4px;
  border-radius: 50%;
  background: #B88635;
  flex-shrink: 0;
}

.divider-lotus {
  width: 36px;
  height: 22px;
  flex-shrink: 0;
}

/* Brand Tagline */
.splash-tagline {
  font-family: 'Playfair Display', Georgia, serif;
  font-style: italic;
  font-weight: 400;
  font-size: clamp(0.95rem, 1.5vw, 1.12rem);
  color: #4D2B24;
  letter-spacing: 0.03em;
  margin: 0 0 24px;
  opacity: 0;
  transform: translateY(10px);
  animation: fadeUpIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.65s forwards;
}

/* Ornate Champagne-Gold Tamil Announcement Plaque */
.splash-announcement-wrapper {
  position: relative;
  width: 100%;
  max-width: 560px;
  display: flex;
  flex-direction: column;
  align-items: center;
  opacity: 0;
  transform: translateY(12px);
  animation: fadeUpIn 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.8s forwards;
}

.plaque-top-ornament {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-bottom: -10px;
  z-index: 2;
}

.ornament-crest {
  width: 32px;
  height: 20px;
  filter: drop-shadow(0 1px 2px rgba(143, 97, 30, 0.25));
}

.ornament-dot {
  width: 4px;
  height: 4px;
  border-radius: 50%;
  background: #C8963E;
}

.ornament-diamond {
  width: 6px;
  height: 6px;
  background: #C8963E;
  transform: rotate(45deg);
}

.plaque-bottom-ornament {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-top: 6px;
}

.splash-announcement-plaque {
  width: 100%;
  box-sizing: border-box;
  display: grid;
  grid-template-columns: 36px 1fr 36px;
  align-items: center;
  gap: 14px;
  padding: 18px 20px;
  border-radius: 26px;
  background: linear-gradient(180deg, rgba(254, 245, 222, 0.92) 0%, rgba(246, 224, 178, 0.94) 100%);
  border: 1.5px solid #C8963E;
  box-shadow:
    0 10px 26px rgba(124, 82, 24, 0.14),
    inset 0 0 0 3px rgba(255, 250, 236, 0.55),
    inset 0 1px 6px rgba(212, 166, 74, 0.25);
  position: relative;
}

.plaque-diya {
  width: 36px;
  height: 40px;
  justify-self: center;
  flex-shrink: 0;
}

.diya-flame {
  transform-origin: 22px 22px;
  animation: flameFlicker 1.8s ease-in-out infinite alternate;
}

.diya-flame-core {
  transform-origin: 22px 21px;
  animation: flameFlicker 1.4s ease-in-out infinite alternate-reverse;
}

@keyframes flameFlicker {
  0% {
    transform: scaleY(0.95) scaleX(0.98);
  }
  100% {
    transform: scaleY(1.06) scaleX(1.02);
  }
}

.plaque-text {
  font-family: 'Noto Sans Tamil', 'Poppins', sans-serif;
  font-size: clamp(0.84rem, 1.35vw, 0.98rem);
  font-weight: 600;
  line-height: 1.6;
  color: #4D0F24;
  margin: 0;
  text-align: center;
  word-break: break-word;
}

@keyframes fadeUpIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Vue Fade Transition */
.splash-fade-enter-active,
.splash-fade-leave-active {
  transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1);
}

.splash-fade-enter-from,
.splash-fade-leave-to {
  opacity: 0;
}

/* Mobile Responsive Adjustments (<= 480px) */
@media (max-width: 480px) {
  .splash-skip-btn {
    top: 16px;
    right: 16px;
    padding: 8px 16px;
    font-size: 0.8rem;
  }

  .splash-content {
    padding: 16px 16px;
  }

  .splash-logo-wrapper {
    margin-bottom: 18px;
  }

  .splash-logo-medallion {
    width: 126px;
    height: 126px;
  }

  .splash-logo-glow {
    width: 160px;
    height: 160px;
  }

  .splash-brand-name {
    font-size: 2.1rem;
    letter-spacing: 0.13em;
  }

  .splash-lotus-divider {
    margin: 10px 0 9px;
    width: 78%;
  }

  .splash-tagline {
    font-size: 0.9rem;
    margin-bottom: 18px;
  }

  .splash-announcement-plaque {
    grid-template-columns: 28px 1fr 28px;
    gap: 8px;
    padding: 15px 12px;
    border-radius: 22px;
  }

  .plaque-diya {
    width: 28px;
    height: 32px;
  }

  .plaque-text {
    font-size: 0.82rem;
    line-height: 1.55;
  }

  /* Keep petals strictly on outer perimeter on mobile */
  .splash-petal--1 {
    top: 22%;
    right: 6%;
  }
  .splash-petal--2 {
    top: 40%;
    left: 6%;
  }
  .splash-petal--3 {
    top: 63%;
    right: 3%;
  }
  .splash-petal--4 {
    bottom: 12%;
    right: 10%;
  }
  .splash-petal--5 {
    bottom: 7%;
    left: 33%;
  }
}

/* Short Viewport Guard (e.g., 375x667 or landscape mobile) */
@media (max-height: 700px) {
  .splash-logo-wrapper {
    margin-bottom: 12px;
  }
  .splash-logo-medallion {
    width: 108px;
    height: 108px;
  }
  .splash-brand-name {
    font-size: 1.85rem;
  }
  .splash-tagline {
    margin-bottom: 12px;
  }
  .splash-announcement-plaque {
    padding: 12px 12px;
  }
}

/* Accessibility: Reduced Motion */
@media (prefers-reduced-motion: reduce) {
  .splash-silk-backdrop,
  .splash-petal,
  .splash-logo-medallion,
  .splash-logo-shimmer-sweep,
  .splash-brand-name,
  .splash-lotus-divider,
  .splash-tagline,
  .splash-announcement-wrapper,
  .diya-flame,
  .diya-flame-core {
    animation: none !important;
    opacity: 1 !important;
    transform: none !important;
  }
}
</style>
