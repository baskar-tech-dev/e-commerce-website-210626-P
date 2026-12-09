<template>
  <section class="min-h-[65vh] flex items-center justify-center px-4 py-12 bg-[#FAF7F2]">
    <div class="max-w-lg w-full text-center bg-white rounded-2xl shadow-sm border border-[#EADFD2] p-8">
      <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#C89B3C] mb-3 font-['Poppins']">
        Error 404
      </p>
      <h1 class="text-3xl md:text-4xl font-semibold text-[#580000] mb-4 font-['Playfair_Display']">
        Page Not Found
      </h1>
      <p class="text-sm md:text-base text-[#4A403A] leading-relaxed mb-8 font-['Poppins']">
        The page or collection you are looking for may have been moved, renamed, or is no longer available.
      </p>
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <router-link
          to="/"
          class="w-full sm:w-auto min-h-[48px] px-6 py-3 rounded-full bg-[#580000] text-white font-medium text-sm tracking-wide shadow-md hover:bg-[#420000] transition-all inline-flex items-center justify-center font-['Poppins']"
        >
          Back to Home
        </router-link>
        <router-link
          to="/shop"
          class="w-full sm:w-auto min-h-[48px] px-6 py-3 rounded-full border border-[#580000] text-[#580000] font-medium text-sm tracking-wide hover:bg-[#580000]/5 transition-all inline-flex items-center justify-center font-['Poppins']"
        >
          Explore Shop
        </router-link>
      </div>
    </div>
  </section>
</template>

<script setup>
import { onMounted } from 'vue';
import { useSeo } from '../../composables/useSeo';

const { setSeo, buildCanonicalUrl } = useSeo();

onMounted(() => {
  setSeo({
    title: 'Page Not Found (404) | Maya Sree Fashion',
    description: 'The page you are looking for could not be found on Maya Sree Fashion.',
    canonical: buildCanonicalUrl(window.location.pathname),
    robots: 'noindex, nofollow',
    jsonLd: null,
  });
});
</script>
