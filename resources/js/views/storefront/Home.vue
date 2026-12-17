<template>
  <div class="storefront-home">
    <!-- 4. Hero Carousel Section -->
    <section 
      class="hero-section" 
      :class="{ 'hero-section--festive': festivalStore.hasHeroSection }"
      :style="heroSectionBackgroundStyle"
    >
      <!-- Festive Background Overlay Tint -->
      <div 
        v-if="festivalStore.hasHeroSection && hasHeroBackgroundImage"
        class="festive-hero-overlay"
        :style="{ opacity: festivalStore.heroOverlayOpacity }"
      ></div>

      <!-- Festive Hanging Toran along Top Edge -->
      <div v-if="festivalStore.hasOrnaments" class="festive-hero-toran" aria-hidden="true">
        <div class="toran-gold-bar"></div>
        <div class="toran-garland-mesh"></div>
      </div>

      <!-- Festive Floating Brass Diya / Motif Lamp (Interactive Hero Visual Enhancement) -->
      <div 
        v-if="festivalStore.hasOrnaments" 
        class="festive-hero-diya-wrapper festive-diya--interactive"
        role="button"
        tabindex="0"
        @click="triggerWelcomeGiftModal"
        @keydown.enter="triggerWelcomeGiftModal"
        :aria-label="`${festivalStore.festivalName || 'Festive'} Gift — Click to reveal your festive offer`"
        :title="`Click to reveal your ${festivalStore.festivalName || 'festive'} gift!`"
      >
        <div class="hero-diya-container">
          <!-- Ambient Halo Glow -->
          <div class="hero-diya-halo"></div>
          
          <!-- Dynamic Festive Icon -->
          <FestiveIcon :name="festivalStore.festivalIcon || 'diya'" size="hero" />

          <!-- Golden Particle Sparkle Embers -->
          <div class="hero-diya-sparkles" aria-hidden="true">
            <span class="sparkle-dot sparkle-dot--1">✦</span>
            <span class="sparkle-dot sparkle-dot--2">✨</span>
          </div>

          <!-- Subtle Festive Hint Badge -->
          <div class="hero-diya-badge">
            <span>{{ festivalStore.heroOfferText || `${festivalStore.festivalName || 'Diwali'} Offer ✨` }}</span>
          </div>
        </div>
      </div>

      <div class="hero-carousel">
        <!-- Slides -->
        <div 
          v-for="(slide, index) in slides" 
          :key="index"
          class="hero-slide"
          :class="{ active: currentSlide === index }"
        >
          <!-- Image-Only Full-Width Banner Mode -->
          <div v-if="slide.displayMode === 'image_only'" style="position: relative; width: 100%; border-radius: 16px; overflow: hidden;">
            <component
              :is="slide.btnLink ? 'router-link' : 'div'"
              :to="slide.btnLink || undefined"
              style="display: block; width: 100%;"
            >
              <picture style="display: block; width: 100%;">
                <source v-if="slide.mobileImage" media="(max-width: 767px)" :srcset="slide.mobileImage" />
                <img
                  :src="slide.leftImage"
                  alt="Maya Sree Fashion Promotional Banner"
                  style="width: 100%; height: auto; max-height: 540px; object-fit: cover; display: block;"
                />
              </picture>
            </component>
            <button class="carousel-control prev" @click="prevSlide" aria-label="Previous Slide">
              <ChevronLeft :size="20" />
            </button>
            <button class="carousel-control next" @click="nextSlide" aria-label="Next Slide">
              <ChevronRight :size="20" />
            </button>
          </div>

          <div v-else class="hero-grid">
            <div class="hero-images-wrapper">
              <div class="hero-main-card">
                <img :src="slide.leftImage" alt="Maya Sree Fashion Main Banner" class="hero-img">
              </div>
              <div v-if="slide.rightImage" class="hero-sub-card">
                <img :src="slide.rightImage" alt="Maya Sree Fashion Showcase" class="hero-img">
              </div>
              <!-- Carousel Nav buttons inside image view -->
              <button class="carousel-control prev" @click="prevSlide" aria-label="Previous Slide">
                <ChevronLeft :size="20" />
              </button>
              <button class="carousel-control next" @click="nextSlide" aria-label="Next Slide">
                <ChevronRight :size="20" />
              </button>
            </div>
            
            <div class="hero-content">
              <span class="hero-tag">{{ festivalStore.hasHeroSection && festivalStore.headerBadgeText ? festivalStore.headerBadgeText : slide.tag }}</span>
              <h2 class="hero-script">{{ slide.script }} <span class="heart-icon">♡</span></h2>
              <h1 class="hero-title" v-html="slide.title"></h1>
              <p class="hero-desc">{{ slide.desc }}</p>
              <router-link :to="slide.btnLink || '/shop'" class="btn-shop-now">
                {{ slide.btnText }} <ArrowRight :size="16" />
              </router-link>
              
              <div class="hero-trust-badges">
                <div class="trust-badge">
                  <div class="badge-icon"><Gem :size="16" /></div>
                  <span>PREMIUM QUALITY</span>
                </div>
                <div class="trust-badge">
                  <div class="badge-icon"><RotateCcw :size="16" /></div>
                  <span>EASY 7-DAY RETURNS</span>
                </div>
                <div class="trust-badge">
                  <div class="badge-icon"><Lock :size="16" /></div>
                  <span>100% SECURE PAYMENT</span>
                </div>
                <div class="trust-badge">
                  <div class="badge-icon"><Truck :size="16" /></div>
                  <span>EXPRESS DELIVERY</span>
                </div>
              </div>

              <!-- Customer Rating Badge -->
              <div class="hero-rating-badge" style="margin-top: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 0.9rem; font-weight: 500; color: var(--color-text-primary); width: 100%;">
                <Star :size="16" class="star-filled" style="fill: var(--color-secondary); color: var(--color-secondary);" />
                <span>Rated <strong>4.8★</strong> by 1000+ customers</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Promotional Bundle Offer Banner (Below Hero) -->
    <section v-if="homeBundleOffers.length > 0" class="section" style="padding: 24px 16px 0; max-width: 1280px; margin: 0 auto;">
      <BundleOfferCampaignBanner
        v-for="offer in homeBundleOffers"
        :key="offer.id"
        :offer="offer"
      />
    </section>

    <!-- 5. Featured Collection Section -->
    <section class="section featured-collection-section">
      <div class="section-header text-center" :class="{ 'section-header--festive': festivalStore.hasSectionHeaders }">
        <span class="section-tag">{{ festivalStore.hasSectionHeaders ? '✦ Festive Collection ✦' : 'Curated For You' }}</span>
        <h2 class="section-title">Featured Collection</h2>
        <div class="header-line">
          <span class="line"></span>
          <span v-if="festivalStore.hasSectionHeaders && festivalStore.sectionHeaderMotif === 'diya'" class="festive-motif flame-glow">🪔</span>
          <span v-else-if="festivalStore.hasSectionHeaders && festivalStore.sectionHeaderMotif === 'sparkle'" class="festive-motif">✨</span>
          <span v-else class="diamond">♦</span>
          <span class="line"></span>
        </div>
      </div>
      <div class="container-fluid featured-container">
        <div class="featured-grid">
          <div 
            v-for="product in visibleFeaturedProducts" 
            :key="product.id" 
            class="product-card"
            :class="{ 'card-sold-out': isProductSoldOut(product), 'product-card--festive': festivalStore.isProductBadgeFestive }"
          >
            <span v-if="isProductSoldOut(product)" class="product-tag badge-sold-out">SOLD OUT</span>
            <span v-else-if="isProductLowStock(product)" class="product-tag badge-low-stock">⚡ ONLY FEW LEFT</span>
            <span v-else-if="product.badge" class="product-tag selling-fast">{{ product.badge }}</span>
            <span 
              v-else-if="festivalStore.isProductBadgeFestive" 
              class="product-tag festive-discount-tag"
              :class="`festive-badge--${festivalStore.productBadgeStyle || 'maroon_gold'}`"
            >
              <span v-if="festivalStore.productBadgeIcon && festivalStore.productBadgeIcon !== 'none'">{{ festivalStore.productBadgeIcon }} </span>
              <span v-if="festivalStore.productBadgePrefix">{{ festivalStore.productBadgePrefix.trim() }} </span>
              {{ getProductDiscount(product) ? getProductDiscount(product) + '% OFF' : 'FESTIVE PICK' }}
            </span>
            <span v-else class="product-tag selling-fast">Featured</span>
            <div class="product-image-container">
              <router-link :to="`/products/${product.uuid}`" class="product-img-link" style="display: block; width: 100%; height: 100%;">
                <img 
                  v-protect-image
                  :src="getPrimaryImage(product)" 
                  :alt="product.name" 
                  class="product-image"
                />
              </router-link>
              <button class="btn-wishlist" @click.stop="toggleWishlist(product)" aria-label="Toggle Wishlist">
                <Heart :size="16" :class="{ 'heart-filled': isInWishlist(product.id) }" />
              </button>
              <div class="quick-add">
                <span class="quick-add-title">Quick Add</span>
                <div class="size-options">
                  <span @click.stop="quickAdd(product, 'Free Size')">Free Size</span>
                  <span @click.stop="quickAdd(product, 'L')">L</span>
                  <span @click.stop="quickAdd(product, 'XL')">XL</span>
                </div>
              </div>
            </div>
            <div class="product-info">
              <h4 class="product-title">
                <router-link :to="`/products/${product.uuid}`">{{ product.name }}</router-link>
              </h4>
              <div class="product-price">
                <span class="current-price">{{ formatProductPrice(product) }}</span>
                <span v-if="formatProductMrp(product)" class="old-price">{{ formatProductMrp(product) }}</span>
              </div>
              <div class="product-rating">
                <span class="stars"><Star :size="12" class="star-filled inline" /> 4.8</span>
                <span class="reviews-count">({{ Math.floor(Math.random() * 40) + 20 }})</span>
                <span class="product-live-view"><Eye :size="12" /> {{ Math.floor(Math.random() * 15) + 10 }} viewing</span>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center mt-3 explore-btn-wrapper">
          <router-link to="/shop" class="btn-explore-luxury">Explore More ➔</router-link>
        </div>
      </div>
    </section>

    <!-- 6. Our Story Legacy Section -->
    <section class="section story-section">
      <div class="container story-grid">
        <div class="story-image-block">
          <div class="story-img-frame">
            <img 
              :src="storyImageUrl || '/asset/mother.jpg'" 
              alt="Founder Mrs. Archana Ayyapparaj" 
              class="story-founder-img"
              :style="{ objectFit: storyImageFit || 'contain', objectPosition: storyImagePosition || 'top center' }"
            >
          </div>
        </div>
        
        <div class="story-content-block">
          <span class="story-tag">OUR STORY</span>
          <h2 class="story-title">Where Comfort Meets Beauty & Elegance <span class="heart-icon">♡</span></h2>
          <div class="story-body">
            <p class="story-lead"><strong>Comfort is the foundation of true confidence.</strong></p>
            <p>At <strong>Maya Sree Fashion</strong>, we believe every woman deserves a blouse that feels as beautiful as it looks. Too often, traditional blouses become restrictive as the day goes on, making comfort something you look forward to only after changing.</p>
            <p>We chose a different path. Our signature stretchable blouses are thoughtfully crafted to move with your body, offering exceptional comfort from your first step in the morning to your final moment of the day. No tightness. No restrictions. Just effortless freedom that lets you focus on the moments that matter.</p>
            <blockquote class="story-quote" style="margin: 0.75rem 0; padding: 0.75rem 1rem; border-left: 3px solid #6E1F3A; background: rgba(110, 31, 58, 0.04); font-style: italic; color: #6E1F3A; font-family: 'Playfair Display', serif; font-size: 0.95rem;">
              "When comfort becomes effortless, beauty shines naturally. When beauty feels effortless, elegance becomes timeless."
            </blockquote>
            <p style="font-weight: 700; color: #6E1F3A; font-size: 0.95rem;">Comfort that stays. Beauty that inspires. Elegance that lasts.</p>
          </div>
          <button class="btn-story-read" @click="showStoryModal = true">READ OUR STORY ➔</button>
        </div>
        
        <div class="story-stats-block">
          <div class="stat-card">
            <div class="stat-icon"><CalendarCheck :size="24" /></div>
            <h3>5+</h3>
            <p>Years of Journey</p>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><Users :size="24" /></div>
            <h3>1000+</h3>
            <p>Happy Customers</p>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><Handshake :size="24" /></div>
            <h3>50+</h3>
            <p>Trusted Suppliers</p>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><ShieldCheck :size="24" /></div>
            <h3>100%</h3>
            <p>Quality Checked</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. New Arrivals Section -->
    <section class="section new-arrivals-section">
      <div class="section-header text-center" :class="{ 'section-header--festive': festivalStore.hasSectionHeaders }">
        <span class="section-tag">{{ festivalStore.hasSectionHeaders && festivalStore.sectionHeaderTag ? festivalStore.sectionHeaderTag : 'Fresh Off The Runway' }}</span>
        <h2 class="section-title">New Arrivals</h2>
        <div class="header-line">
          <span class="line"></span>
          <span v-if="festivalStore.hasSectionHeaders && festivalStore.sectionHeaderMotif === 'diya'" class="festive-motif flame-glow">🪔</span>
          <span v-else-if="festivalStore.hasSectionHeaders && festivalStore.sectionHeaderMotif === 'sparkle'" class="festive-motif">✨</span>
          <span v-else class="diamond">♦</span>
          <span class="line"></span>
        </div>
      </div>
      <div class="container-fluid featured-container">
        <div class="featured-grid">
          <div 
            v-for="product in visibleNewArrivalsProducts" 
            :key="product.id" 
            class="product-card"
            :class="{ 'card-sold-out': isProductSoldOut(product), 'product-card--festive': festivalStore.isProductBadgeFestive }"
          >
            <span v-if="isProductSoldOut(product)" class="product-tag badge-sold-out">SOLD OUT</span>
            <span v-else-if="isProductLowStock(product)" class="product-tag badge-low-stock">⚡ ONLY FEW LEFT</span>
            <span v-else-if="product.badge" class="product-tag new-arrival">{{ product.badge }}</span>
            <span 
              v-else-if="festivalStore.isProductBadgeFestive" 
              class="product-tag festive-discount-tag"
              :class="`festive-badge--${festivalStore.productBadgeStyle || 'maroon_gold'}`"
            >
              <span v-if="festivalStore.productBadgeIcon && festivalStore.productBadgeIcon !== 'none'">{{ festivalStore.productBadgeIcon }} </span>
              <span v-if="festivalStore.productBadgePrefix">{{ festivalStore.productBadgePrefix.trim() }} </span>
              {{ getProductDiscount(product) ? getProductDiscount(product) + '% OFF' : 'FESTIVE EDIT' }}
            </span>
            <span v-else class="product-tag new-arrival">New</span>
            <div class="product-image-container" :class="{ 'image-sold-out': isProductSoldOut(product) }">
              <router-link :to="`/products/${product.uuid}`" class="product-img-link" style="display: block; width: 100%; height: 100%;">
                <img 
                  v-protect-image
                  :src="getPrimaryImage(product)" 
                  :alt="product.name" 
                  class="product-image"
                />
              </router-link>
              <div v-if="isProductSoldOut(product)" class="home-sold-out-overlay">
                <span class="home-sold-out-pill">SOLD OUT</span>
              </div>
              <button class="btn-wishlist" @click.stop="toggleWishlist(product)" aria-label="Toggle Wishlist">
                <Heart :size="16" :class="{ 'heart-filled': isInWishlist(product.id) }" />
              </button>
              <div class="quick-add" v-if="!isProductSoldOut(product)">
                <span class="quick-add-title">Quick Add</span>
                <div class="size-options">
                  <span @click.stop="quickAdd(product, 'Free Size')">Free Size</span>
                  <span @click.stop="quickAdd(product, 'L')">L</span>
                  <span @click.stop="quickAdd(product, 'XL')">XL</span>
                </div>
              </div>
            </div>
            <div class="product-info">
              <h4 class="product-title">
                <router-link :to="`/products/${product.uuid}`">{{ product.name }}</router-link>
              </h4>
              <div class="product-price">
                <span class="current-price" :class="{ 'price-muted': isProductSoldOut(product) }">{{ formatProductPrice(product) }}</span>
                <span v-if="formatProductMrp(product)" class="old-price">{{ formatProductMrp(product) }}</span>
              </div>
              <div class="product-rating">
                <span class="stars"><Star :size="12" class="star-filled inline" /> 4.8</span>
                <span class="reviews-count">({{ Math.floor(Math.random() * 40) + 20 }})</span>
                <span class="product-live-view"><Eye :size="12" /> {{ Math.floor(Math.random() * 15) + 10 }} viewing</span>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center mt-3 explore-btn-wrapper">
          <router-link to="/shop" class="btn-explore-luxury">Explore More ➔</router-link>
        </div>
      </div>
    </section>

      <!-- 8. Shop by Occasion Section -->
    <section class="section occasion-section">
      <div class="section-header text-center">
        <span class="section-tag">Celebrate in Style</span>
        <h2 class="section-title">Shop by Occasion</h2>
        <div class="header-line">
          <span class="line"></span>
          <span class="diamond">♦</span>
          <span class="line"></span>
        </div>
      </div>
      <div class="occasion-grid">
        <router-link 
          v-for="occ in categoriesToShow" 
          :key="occ.id" 
          :to="occ.link" 
          class="occasion-card"
        >
          <div class="occasion-img-wrapper">
            <img :src="occ.image" :alt="occ.name" class="occasion-img">
          </div>
          <div class="occasion-content-overlay">
            <div class="occasion-icon-badge">
              <component :is="getOccasionIcon(occ.name)" :size="20" />
            </div>
            <h3 class="occasion-title">{{ occ.name }}</h3>
            <p class="occasion-desc">{{ occ.subtitle }}</p>
            <!-- Decorative Gold Divider -->
            <div class="decor-divider">
              <span class="divider-line"></span>
              <span class="divider-diamond">♦</span>
              <span class="divider-line"></span>
            </div>
          </div>
        </router-link>
      </div>
    </section>

    <!-- 8. Why Customers Love Mayasree -->
    <section class="section values-section">
      <div class="section-header text-center">
        <span class="section-tag">Our Promise</span>
        <h2 class="section-title">Why Customers Love Maya Sree</h2>
        <div class="header-line">
          <span class="line"></span>
          <span class="diamond">♦</span>
          <span class="line"></span>
        </div>
      </div>
      <div class="container values-grid">
        <div class="value-item">
          <div class="value-icon"><Shirt :size="24" /></div>
          <h4>Premium Fabrics</h4>
          <p>Soft, durable & skin-friendly</p>
        </div>
        <div class="value-item">
          <div class="value-icon"><Sparkles :size="24" /></div>
          <h4>Latest Fashion</h4>
          <p>Trendy styles, always updated</p>
        </div>
        <div class="value-item">
          <div class="value-icon"><CheckCircle :size="24" /></div>
          <h4>100% Quality</h4>
          <p>Checked before every delivery</p>
        </div>
        <div class="value-item">
          <div class="value-icon"><Leaf :size="24" /></div>
          <h4>Eco Friendly</h4>
          <p>Sustainable fashion for a better tomorrow</p>
        </div>
        <div class="value-item">
          <div class="value-icon"><RefreshCw :size="24" /></div>
          <h4>Easy Returns</h4>
          <p>7-Day easy exchange</p>
        </div>
        <div class="value-item">
          <div class="value-icon"><Headset :size="24" /></div>
          <h4>Dedicated Support</h4>
          <p>We're here to help you</p>
        </div>
      </div>
    </section>



    <!-- The Maya Sree Edit Section -->
    <section class="section new-popular-section">
      <div class="section-header text-center edit-header">
        <h2 class="edit-title">The Maya Sree Edit</h2>
        <p class="edit-subtitle">A curated collection of handcrafted ready-made blouses designed for every celebration.</p>
        <div class="edit-divider">
          <span class="line"></span>
          <span class="diamond">♦</span>
          <span class="line"></span>
        </div>
      </div>
      
      <div class="container-fluid" style="max-width: 1400px; margin: 0 auto; padding: 0 var(--spacing-md);">
        <!-- Tabs Nav Wrapper -->
        <div class="tabs-nav-wrapper">
          <div class="tabs-scroll-container" ref="tabsContainerRef">
            <button
              v-for="tab in tabs"
              :key="tab.id"
              class="tab-btn"
              :class="{ active: activeTab === tab.id }"
              @click="setActiveTab(tab.id)"
            >
              {{ tab.label }}
            </button>
          </div>
        </div>

        <!-- Products Carousel -->
        <div class="carousel-outer-wrapper">
          <button class="carousel-arrow-btn left" @click="scrollCarousel('left')" aria-label="Scroll Carousel Left">
            <ChevronLeft :size="20" />
          </button>

          <div v-if="isTabLoading" class="products-carousel-scroll">
            <div v-for="n in 4" :key="n" class="skeleton-card" style="flex: 0 0 290px;">
              <div class="skeleton-image"></div>
              <div class="skeleton-info">
                <div class="skeleton-line title"></div>
                <div class="skeleton-line price"></div>
              </div>
            </div>
          </div>
          <div v-else class="products-carousel-scroll" ref="carouselScrollRef">
            <div 
              v-for="product in tabProducts" 
              :key="product.id" 
              class="luxury-product-card"
              :class="{ 'card-sold-out': isProductSoldOut(product) }"
            >
              <div class="card-image-wrapper" :class="{ 'image-sold-out': isProductSoldOut(product) }">
                <router-link :to="`/products/${product.uuid}`" class="card-image-link">
                  <img 
                    v-protect-image
                    :src="getPrimaryImage(product)" 
                    :alt="product.name" 
                    class="luxury-product-image"
                  />
                </router-link>
                
                <!-- Sold Out Center Overlay -->
                <div v-if="isProductSoldOut(product)" class="home-sold-out-overlay">
                  <span class="home-sold-out-pill">SOLD OUT</span>
                </div>

                <!-- Wishlist -->
                <button class="btn-card-wishlist" @click.stop="toggleWishlist(product)" aria-label="Add to Wishlist">
                  <Heart :size="16" :class="{ 'heart-filled': isInWishlist(product.id) }" />
                </button>

                <!-- New / Premium / Sold Out Badge -->
                <span v-if="isProductSoldOut(product)" class="luxury-badge badge-sold-out">SOLD OUT</span>
                <span v-else-if="isProductLowStock(product)" class="luxury-badge badge-low-stock">⚡ ONLY FEW LEFT</span>
                <span v-else-if="product.is_new_arrival" class="luxury-badge new">NEW</span>
                <span v-else-if="product.is_bestseller" class="luxury-badge best">BEST SELLER</span>

                <!-- Quick Add Hover Overlay (matching Featured section style) -->
                <div class="luxury-quick-add" v-if="!isProductSoldOut(product)">
                  <span class="luxury-quick-add-title">Quick Add</span>
                  <div class="luxury-size-options">
                    <span 
                      v-for="size in getProductSizes(product)" 
                      :key="size" 
                      @click.stop="quickAdd(product, size)"
                    >
                      {{ size }}
                    </span>
                  </div>
                </div>
              </div>

              <div class="card-details-wrapper">
                <h4 class="luxury-product-title">
                  <router-link :to="`/products/${product.uuid}`" :title="product.name">{{ product.name }}</router-link>
                </h4>

                <div class="luxury-price-row">
                  <span class="selling-price" :class="{ 'price-muted': isProductSoldOut(product) }">{{ formatProductPrice(product) }}</span>
                  <span v-if="formatProductMrp(product)" class="original-price">{{ formatProductMrp(product) }}</span>
                </div>

                <!-- Rating Row at bottom -->
                <div class="card-rating-row">
                  <template v-if="product.total_reviews > 0">
                    <span class="stars"><Star :size="12" class="star-filled inline" /> {{ Number(product.avg_rating || 0).toFixed(1) }}</span>
                    <span class="rating-count">({{ product.total_reviews }})</span>
                  </template>
                  <template v-else>
                    <span class="rating-count" style="color: #9C8A94;">No reviews yet</span>
                  </template>
                  <span class="product-live-view"><Eye :size="12" /> {{ Math.floor(Math.random() * 15) + 10 }} viewing</span>
                </div>
              </div>
            </div>
          </div>

          <button class="carousel-arrow-btn right" @click="scrollCarousel('right')" aria-label="Scroll Carousel Right">
            <ChevronRight :size="20" />
          </button>
        </div>
        
        <div class="text-center mt-3 explore-btn-wrapper">
          <router-link to="/shop" class="btn-explore-luxury">
            Explore All Collections ➔
          </router-link>
        </div>
      </div>
    </section>

    <!-- 11. Customer Social Proof & Video Brand Section -->
    <!-- <section class="section media-reviews-section">
      <div class="media-reviews-grid"> 
        <div class="customer-gallery-block">
          <h3 class="block-title">REAL WOMEN. REAL MOMENTS.</h3>
          <div class="customer-cards-grid">
            <div v-for="(rev, idx) in reviews" :key="idx" class="customer-review-card">
              <span class="avatar-fallback-reviewer">👤</span>
              <div class="review-meta">
                <strong>{{ rev.name }}</strong>
                <span class="review-city">{{ rev.city }}</span>
                <span class="stars">
                  <Star v-for="n in 5" :key="n" :size="12" class="star-filled inline" />
                </span>
                <span class="review-product">{{ rev.product }}</span>
              </div>
            </div>
          </div>
          <div class="text-center mt-3">
            <button class="btn-customer-photos" @click="$router.push('/shop')">SEE MORE CUSTOMER PHOTOS ➔</button>
          </div>
        </div>
 
        <div class="video-brand-block">
          <h3 class="block-title">SEE MAYA SREE FASHION COME TO LIFE</h3>
          <div class="video-interactive-container">
            <div class="video-thumbnail-wrapper" @click="showVideoModal = true">
              <img src="https://images.unsplash.com/photo-1608962714026-af9a76d88f6a?auto=format&fit=crop&w=800&q=80" alt="Video cover" class="video-cover-img">
              <div class="play-overlay">
                <div class="play-circle"><Play :size="24" class="play-icon-svg" /></div>
              </div>
              <div class="video-vertical-tabs">
                <span 
                  v-for="(tab, i) in videoTabs" 
                  :key="i" 
                  class="v-tab"
                  :class="{ active: activeVideoTab === i }"
                  @click.stop="activeVideoTab = i"
                >
                  {{ tab }}
                </span>
              </div>
            </div>
          </div>
          <div class="text-center mt-3">
            <button class="btn-watch-story" @click="showVideoModal = true">WATCH OUR STORY ➔</button>
          </div>
        </div>
      </div>
    </section>  -->

    <!-- 12. Complete the Look, Trending Collections & WhatsApp Assistant -->
    <!-- <section class="section mix-match-section">
      <div class="container mix-match-grid"> 
        <div class="complete-look-block">
          <h3 class="block-title">COMPLETE THE LOOK</h3>
          <div class="look-card">
            <div class="look-product-showcase">
              <div class="look-item-thumb" title="Kurti" @click="$router.push('/shop?category=kurtis')">
                <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=150&q=80" alt="Kurti">
                <span>Kurti</span>
              </div>
              <span class="plus-sign">+</span>
              <div class="look-item-thumb" title="Dupatta" @click="$router.push('/shop')">
                <img src="https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=150&q=80" alt="Dupatta">
                <span>Dupatta</span>
              </div>
              <span class="plus-sign">+</span>
              <div class="look-item-thumb" title="Handbag" @click="$router.push('/shop')">
                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=150&q=80" alt="Handbag">
                <span>Handbag</span>
              </div>
              <span class="plus-sign">+</span>
              <div class="look-item-thumb" title="Accessories" @click="$router.push('/shop')">
                <img src="https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=150&q=80" alt="Accessories">
                <span>Accessories</span>
              </div>
            </div>
            <div class="look-summary">
              <p>Buy this styled ensemble and get a flat 15% discount!</p>
              <button class="btn-shop-look" @click="$router.push('/shop')">SHOP THE LOOK ➔</button>
            </div>
          </div>
        </div>
 
        <div class="trending-collections-block">
          <h3 class="block-title">TRENDING COLLECTIONS</h3>
          <div class="trending-bubbles-container">
            <div class="bubble-item" @click="$router.push('/shop')">
              <img src="https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=150&q=80" alt="Wedding Wear">
              <span>Wedding Wear</span>
            </div>
            <div class="bubble-item" @click="$router.push('/shop')">
              <img :src="'/asset/festive-collection.jpg'" alt="Festive Collection">
              <span>Festive Collection</span>
            </div>
            <div class="bubble-item" @click="$router.push('/shop')">
              <img src="https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=150&q=80" alt="Summer Collection">
              <span>Summer Collection</span>
            </div>
            <div class="bubble-item" @click="$router.push('/shop')">
              <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&q=80" alt="Office Wear">
              <span>Office Wear</span>
            </div>
            <div class="bubble-item" @click="$router.push('/shop')">
              <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=150&q=80" alt="Premium Elites">
              <span>Premium Elites</span>
            </div>
          </div>
          <div class="text-center mt-3">
            <button class="btn-explore-collections" @click="$router.push('/shop')">EXPLORE COLLECTIONS ➔</button>
          </div>
        </div>
 
        <div class="whatsapp-assistant-block">
          <div class="expert-chat-card">
            <div class="expert-header">
              <h4>NEED HELP CHOOSING?</h4>
              <p>Chat directly with our Fashion Expert</p>
            </div>
            <div class="expert-body">
              <ul class="chat-features">
                <li><span class="check-icon"><Check :size="14" /></span> Size Selection</li>
                <li><span class="check-icon"><Check :size="14" /></span> Style Suggestions</li>
                <li><span class="check-icon"><Check :size="14" /></span> Product Availability</li>
                <li><span class="check-icon"><Check :size="14" /></span> Order Tracking</li>
                <li><span class="check-icon"><Check :size="14" /></span> Exchange Support</li>
              </ul>
              <a href="https://wa.me/919944285102" target="_blank" class="btn-whatsapp-chat">
                <MessageCircle :size="16" /> CHAT ON WHATSAPP
              </a>
            </div>
            <div class="expert-phone-mock">
              <div class="mock-screen">
                <div class="mock-header"><MessageCircle :size="12" /> Maya Sree Expert</div>
                <div class="mock-chat-bubble received">Hello! How can I help you choose your outfit today?</div>
                <div class="mock-chat-bubble sent">I'm looking for a Festive Kurti in size L.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section> -->

    <!-- 13. Follow Us & Become Insider Banner -->
    <section class="section social-insider-section">
      <!-- Instagram / Reels Feed Grid -->
      <div class="insta-section">
        <h3 class="social-title">FOLLOW OUR JOURNEY</h3>
        <a href="https://www.instagram.com/mayasreefashion/" target="_blank" class="social-handle">@mayasreefashion</a>
        
        <!-- Dynamic Autoplay Reels/Videos if available -->
        <div v-if="activeReels.length > 0" class="reels-container-wrapper">
          <div class="reels-scroll-row">
            <div 
              v-for="reel in activeReels" 
              :key="reel.id" 
              class="reel-card"
              @click="openReelModal(reel)"
            >
              <div class="reel-video-wrapper">
                <!-- Autoplay YouTube Iframe -->
                <iframe 
                  v-if="reel.type === 'youtube' && reel.video_url"
                  :src="getYouTubeEmbedUrl(reel.video_url, true)" 
                  frameborder="0" 
                  allow="autoplay; encrypted-media"
                  allowfullscreen
                  class="reel-youtube-element"
                ></iframe>

                <!-- Direct HTML5 video autoplay muted loop playsinline -->
                <video 
                  v-else-if="reel.type === 'file' && reel.video_url"
                  :src="reel.video_url" 
                  autoplay 
                  loop 
                  muted 
                  playsinline 
                  class="reel-video-element"
                ></video>

                <!-- Instagram Embed Iframe -->
                <iframe 
                  v-else-if="reel.instagram_url"
                  :src="getInstagramEmbedUrl(reel.instagram_url)" 
                  frameborder="0" 
                  scrolling="no"
                  allowtransparency="true"
                  allow="autoplay; encrypted-media"
                  class="reel-insta-element"
                  style="width: 100%; height: 100%; border: none;"
                ></iframe>

                <!-- Fallback Placeholder -->
                <div v-else class="reel-placeholder-card" style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--color-primary) 0%, #1e0513 100%); color: #fff; padding: var(--spacing-md); text-align: center; box-sizing: border-box; gap: 8px;">
                  <Instagram :size="32" style="color: var(--color-secondary);" />
                  <span style="font-size: 0.7rem; font-weight: 700; color: var(--color-secondary); letter-spacing: 0.1em; text-transform: uppercase;">View Post</span>
                </div>
              </div>
              <div class="reel-card-overlay">
                <div class="reel-icon-badge">
                  <Play v-if="reel.type === 'file' && reel.video_url" :size="14" style="fill: currentColor;" />
                  <Youtube v-else-if="reel.type === 'youtube' && reel.video_url" :size="14" />
                  <Instagram v-else :size="14" />
                </div>
                <div class="reel-caption-overlay" v-if="reel.caption">
                  {{ reel.caption }}
                </div>
              </div>
            </div>
          </div>
        </div>
        
        
      </div>

      <!-- Insider Club Form Box -->
      <div class="insider-block">
        <div class="insider-banner-card">
          <div class="insider-info">
            <h4>BECOME A MAYA SREE INSIDER</h4>
            <div class="insider-perks">
              <div class="perk"><Coins :size="16" /> Earn Points on Every Order</div>
              <div class="perk"><Cake :size="16" /> Birthday Special Offers</div>
              <div class="perk"><Star :size="16" /> Early Access to New Collections</div>
              <div class="perk"><Tag :size="16" /> Referral Rewards & Discounts</div>
            </div>
            <button class="btn-insider-join" @click="joinInsiderMock">JOIN NOW • IT'S FREE ➔</button>
          </div>
          
          <div class="whatsapp-club-box">
            <span class="badge-discount">GET 5% OFF</span>
            <h5>ON YOUR FIRST ORDER</h5>
            <p>Join our WhatsApp Club & be the first to know about new launches & offers!</p>
            <form class="whatsapp-club-form" @submit.prevent="joinClub">
              <input type="tel" v-model="clubPhone" placeholder="Enter WhatsApp Number" required class="club-input">
              <button type="submit" class="club-submit-btn">JOIN NOW</button>
            </form>
            <span class="privacy-note">We respect your privacy. No spam, ever.</span>
          </div>
        </div>
      </div>
    </section>

    <!-- 14. Interactive FAQs Section -->
    <section class="section faq-section">
      <div class="container faq-container">
        <h2 class="section-title text-center">Frequently Asked Questions</h2>
        <div class="accordion-list">
          <div 
            v-for="(faq, i) in faqs" 
            :key="i" 
            class="accordion-item"
            :class="{ active: activeFaq === i }"
          >
            <button class="accordion-header" @click="toggleFaq(i)">
              <span>{{ faq.question }}</span>
              <span class="icon-toggle">
                <Plus v-if="activeFaq !== i" :size="16" />
                <Minus v-else :size="16" />
              </span>
            </button>
            <div class="accordion-body">
              <p>{{ faq.answer }}</p>
            </div>
          </div>
        </div>
        <div class="text-center mt-3">
          <button class="btn-faq-all" @click="$router.push('/shop')">VIEW ALL FAQS</button>
        </div>
      </div>
    </section>

    <!-- Story Modal -->
    <div class="modal" :class="{ active: showStoryModal }" @click.self="showStoryModal = false">
      <div class="modal-content" style="max-width: 680px; padding: 2rem;">
        <button class="modal-close" @click="showStoryModal = false"><X :size="18" /></button>
        <div class="modal-header" style="border-bottom: 1px solid var(--color-border); padding-bottom: 1rem; margin-bottom: 1rem;">
          <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #6E1F3A; margin: 0;">Where Comfort Meets Beauty & Elegance</h3>
          <span style="font-size: 0.85rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-top: 4px;">The Maya Sree Fashion Story</span>
        </div>
        <div class="modal-body" style="display: flex; flex-direction: column; gap: 1rem; color: #334155; line-height: 1.7; font-size: 0.95rem;">
          <p><strong>Comfort is the foundation of true confidence.</strong></p>
          <p>At <strong>Maya Sree Fashion</strong>, we believe every woman deserves a blouse that feels as beautiful as it looks. Too often, traditional blouses become restrictive as the day goes on, making comfort something you look forward to only after changing.</p>
          <p><strong>We chose a different path.</strong></p>
          <p>Our signature stretchable blouses are thoughtfully crafted to move with your body, offering exceptional comfort from your first step in the morning to your final moment of the day. No tightness. No restrictions. Just effortless freedom that lets you focus on the moments that matter.</p>
          <div style="background: rgba(110, 31, 58, 0.04); border-left: 4px solid #6E1F3A; padding: 1rem; border-radius: 0 8px 8px 0; margin: 0.5rem 0;">
            <p style="margin: 0; font-style: italic; font-family: 'Playfair Display', serif; font-size: 1.05rem; color: #6E1F3A;">
              "When comfort becomes effortless, beauty shines naturally. When beauty feels effortless, elegance becomes timeless."
            </p>
          </div>
          <p>Because true luxury isn't just about how you look—it's about how you feel, every single moment you wear it.</p>
          <p style="font-weight: 700; color: #6E1F3A; font-size: 1.05rem; text-align: center; margin-top: 0.5rem; letter-spacing: 0.02em;">
            Comfort that stays. Beauty that inspires. Elegance that lasts.
          </p>
        </div>
      </div>
    </div>

    <!-- Video Modal Player -->
    <div class="modal" :class="{ active: showVideoModal }" @click.self="showVideoModal = false">
      <div class="modal-content video-modal-content">
        <button class="modal-close" @click="showVideoModal = false" style="color: #fff;"><X :size="18" /></button>
        <div class="video-aspect-wrapper">
          <div class="mock-video-player">
            <div class="mock-video-inner">
              <Play :size="48" class="play-icon-pulse" />
              <span>Playing Brand Documentary video...</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Storefront Reels Modal Player Lightbox -->
    <div class="modal reel-detail-modal" :class="{ active: showReelModal }" @click.self="closeReelModal" v-if="selectedReel">
      <div class="modal-content reel-modal-content" style="max-width: 420px; background: #000; border-radius: 16px; overflow: hidden; position: relative; aspect-ratio: 9/16; border: 1px solid rgba(255,255,255,0.15);">
        <button class="modal-close" @click="closeReelModal" style="color: #fff; background: rgba(0,0,0,0.5); border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; position: absolute; right: 15px; top: 15px; z-index: 100; border: 1px solid rgba(255,255,255,0.25); font-size: 1.25rem;">
          <X :size="18" />
        </button>

        <div style="width: 100%; height: 100%; position: relative;">
          <!-- YouTube video with sound enabled by default in modal (user clicked to open) -->
          <iframe 
            v-if="selectedReel.type === 'youtube' && selectedReel.video_url"
            :src="getYouTubeEmbedUrl(selectedReel.video_url, false)" 
            frameborder="0" 
            allow="autoplay; encrypted-media"
            allowfullscreen
            class="full-modal-video"
            style="width: 100%; height: 100%; object-fit: cover;"
          ></iframe>

          <!-- HTML5 Video with sound option -->
          <video 
            v-else-if="selectedReel.type === 'file' && selectedReel.video_url"
            :src="selectedReel.video_url" 
            autoplay 
            loop 
            :muted="isReelMuted" 
            playsinline 
            class="full-modal-video"
            style="width: 100%; height: 100%; object-fit: cover;"
          ></video>

          <!-- Instagram Embed Iframe for modal (user clicked to open) -->
          <iframe 
            v-else-if="selectedReel.instagram_url"
            :src="getInstagramEmbedUrl(selectedReel.instagram_url)" 
            frameborder="0" 
            scrolling="no"
            allowtransparency="true"
            allow="autoplay; encrypted-media"
            class="full-modal-video"
            style="width: 100%; height: 100%; border: none; background: #000;"
          ></iframe>

          <!-- Fallback if neither exists -->
          <div v-else class="full-modal-video" style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--color-primary) 0%, #1e0513 100%); color: #fff; padding: var(--spacing-lg); text-align: center; gap: 15px; box-sizing: border-box;">
            <Instagram :size="48" style="color: var(--color-secondary);" />
            <h4 style="font-family: 'Playfair Display', serif; font-size: 1.15rem; color: var(--color-secondary); margin-bottom: 2px;">Exclusive Style Post</h4>
            <p style="font-size: 0.8rem; color: #cbd5e1; line-height: 1.4; max-width: 250px; margin: 0 auto;">Check out this special design showcase directly on our Instagram feed.</p>
          </div>

          <!-- Unmute/Mute Toggle overlay (only for direct files with a video URL) -->
          <button 
            v-if="selectedReel.type === 'file' && selectedReel.video_url"
            class="reel-volume-btn" 
            @click="toggleReelMute"
            style="position: absolute; right: 15px; bottom: 85px; z-index: 90; background: rgba(0,0,0,0.6); border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; width: 40px; height: 40px; color: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; border: none;"
          >
            <component :is="isReelMuted ? VolumeX : Volume2" :size="20" />
          </button>

          <!-- Caption & Social link overlay -->
          <div class="reel-modal-info-panel" style="position: absolute; bottom: 0; left: 0; width: 100%; background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.4) 70%, transparent 100%); padding: var(--spacing-md) var(--spacing-lg) var(--spacing-lg) var(--spacing-lg); color: #fff; display: flex; flex-direction: column; gap: var(--spacing-sm); box-sizing: border-box;">
            <p style="font-size: 0.9rem; line-height: 1.4; margin-bottom: var(--spacing-xs); text-shadow: 1px 1px 2px rgba(0,0,0,0.8); font-weight: 500;">
              {{ selectedReel.caption || 'Maya Sree Premium Fashion Collection' }}
            </p>
            <a 
              v-if="selectedReel.instagram_url"
              :href="selectedReel.instagram_url" 
              target="_blank"
              class="btn btn--primary"
              style="background-color: var(--color-secondary); color: var(--color-primary); font-weight: 700; width: 100%; text-decoration: none; border-radius: 30px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-size: 0.85rem; padding: 10px 0; border: none; transition: transform 0.2s;"
              onmouseover="this.style.transform='scale(1.02)'"
              onmouseout="this.style.transform='scale(1)'"
            >
              <ExternalLink :size="16" /> View Original Post ➔
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { useCategoryStore } from '../../stores/category';
import axios from 'axios';
import BundleOfferCampaignBanner from '../../components/storefront/BundleOfferCampaignBanner.vue';

const homeBundleOffers = ref([]);
const fetchHomeBundleOffers = async () => {
  try {
    const res = await axios.get('/api/bundle-offers/active', { params: { placement: 'home' } });
    if (res.data?.success) {
      homeBundleOffers.value = res.data.data || [];
    }
  } catch (e) {}
};
import { 
  ChevronLeft, 
  ChevronRight, 
  ArrowRight, 
  MessageCircle, 
  Eye, 
  ShoppingBag, 
  Star, 
  Gem, 
  RotateCcw, 
  Lock, 
  Truck, 
  CalendarCheck, 
  Users, 
  Handshake, 
  ShieldCheck, 
  Shirt, 
  Sparkles, 
  CheckCircle, 
  Leaf, 
  RefreshCw, 
  Headset, 
  Award, 
  Smile, 
  Store, 
  ClipboardCheck, 
  Heart, 
  Play, 
  Check, 
  Coins, 
  Cake, 
  Tag, 
  Plus, 
  Minus, 
  X,
  Volume2,
  VolumeX,
  Youtube,
  ExternalLink,
  Instagram,
  Briefcase,
  Compass,
  Gift,
  Flame,
  Crown,
  Camera,
  UploadCloud
} from 'lucide-vue-next';

import { useAuthStore } from '../../stores/auth';
import { useFestivalStore } from '../../stores/festival';
import FestiveIcon from '../../components/FestiveIcon.vue';

const emit = defineEmits(['update-wishlist-count', 'update-cart-count']);

const categoryStore = useCategoryStore();
const authStore = useAuthStore();
const festivalStore = useFestivalStore();

const triggerWelcomeGiftModal = () => {
  window.dispatchEvent(new CustomEvent('open-welcome-gift'));
};

const products = ref([]);
const loading = ref(true);
const currentSlide = ref(0);
const liveVisitors = ref(23);
const liveOrders = ref(8);
const activeVideoTab = ref(0);
const activeFaq = ref(null);
const showStoryModal = ref(false);
const showVideoModal = ref(false);
const clubPhone = ref('');

// Story Image State & Loader
const storyImageUrl = ref('/asset/mother.jpg');
const storyImageFit = ref('contain');
const storyImagePosition = ref('top center');

const fetchStorySettings = async () => {
  try {
    const res = await axios.get('/api/storefront/story-settings');
    if (res.data?.success && res.data.data) {
      if (res.data.data.story_image) storyImageUrl.value = res.data.data.story_image;
      if (res.data.data.story_image_fit) storyImageFit.value = res.data.data.story_image_fit;
      if (res.data.data.story_image_position) storyImagePosition.value = res.data.data.story_image_position;
    }
  } catch (err) {
    console.warn('Failed to load story settings:', err);
  }
};

const activeReels = ref([]);
const showReelModal = ref(false);
const selectedReel = ref(null);
const isReelMuted = ref(true);

const openReelModal = (reel) => {
  selectedReel.value = reel;
  isReelMuted.value = false;
  showReelModal.value = true;
};

const closeReelModal = () => {
  showReelModal.value = false;
  selectedReel.value = null;
};

const toggleReelMute = () => {
  isReelMuted.value = !isReelMuted.value;
};

const fetchActiveReels = async () => {
  try {
    const response = await axios.get('/api/storefront/instagram-reels');
    if (response.data && response.data.success) {
      activeReels.value = response.data.data;
    }
  } catch (err) {
    console.error('Failed to load active reels:', err);
  }
};

// YouTube helper to get embeddable iframe URL with autoplay parameters
const getYouTubeEmbedUrl = (url, isMutedPreview = false) => {
  if (!url) return '';
  let videoId = '';
  
  if (url.includes('youtube.com/shorts/')) {
    videoId = url.split('youtube.com/shorts/')[1]?.split('?')[0]?.split('&')[0];
  } else if (url.includes('youtube.com/watch')) {
    const urlParams = new URLSearchParams(new URL(url).search);
    videoId = urlParams.get('v');
  } else if (url.includes('youtu.be/')) {
    videoId = url.split('youtu.be/')[1]?.split('?')[0]?.split('&')[0];
  } else if (url.includes('youtube.com/embed/')) {
    videoId = url.split('youtube.com/embed/')[1]?.split('?')[0]?.split('&')[0];
  } else {
    videoId = url;
  }

  if (!videoId) return '';
  const autoplay = isMutedPreview ? '1' : '0';
  const mute = isMutedPreview ? '1' : '0';
  return `https://www.youtube.com/embed/${videoId}?autoplay=${autoplay}&mute=${mute}&loop=1&playlist=${videoId}&controls=0&modestbranding=1&playsinline=1&enablejsapi=1`;
};

const getInstagramEmbedUrl = (url) => {
  if (!url) return '';
  let cleanUrl = url.trim();
  if (cleanUrl.includes('?')) {
    cleanUrl = cleanUrl.split('?')[0];
  }
  if (!cleanUrl.endsWith('/')) {
    cleanUrl += '/';
  }
  return `${cleanUrl}embed`;
};

const productsGridContainer = ref(null);
let slideInterval = null;
let visitorInterval = null;

const slides = ref([
  {
    leftImage: '/asset/Bottle-Green-Designer-Stretchable-Blouse.jpeg',
    rightImage: '/asset/hero-bottle-green-sub.png',
    tag: 'SIGNATURE STRETCHABLE BLOUSE',
    script: 'Signature Craftsmanship',
    title: 'Stretchable Bottle Green Blouse<br><span class="highlight">Peacock & Flute Art</span>',
    desc: 'Engineered with breathable 4-way cotton lycra, exquisite peacock embroidery, and seamless all-day comfort for silk sarees and festive occasions.',
    btnText: 'SHOP THIS BLOUSE',
    btnLink: '/shop'
  },
  {
    leftImage: '/asset/banner-2-left.png',
    rightImage: '/asset/banner-2-right.png',
    tag: 'FESTIVAL & WEDDING SPECIAL',
    script: 'Royal Heritage',
    title: 'Grand Festive Weaves<br><span class="highlight">& Bridal Blouses</span>',
    desc: 'Radiate timeless allure during weddings and celebrations with our rich zari borders and flawless fits.',
    btnText: 'SHOP OCCASIONS',
    btnLink: '/shop'
  }
]);

const fetchHeroSlides = async () => {
  try {
    const res = await axios.get('/api/storefront/hero-slides');
    if (res.data && res.data.success && Array.isArray(res.data.data) && res.data.data.length > 0) {
      slides.value = res.data.data.map(s => ({
        id: s.id,
        displayMode: s.display_mode || 'standard',
        leftImage: s.left_image,
        mobileImage: s.mobile_image || null,
        rightImage: s.right_image,
        tag: s.tag || 'EXCLUSIVE COLLECTION',
        script: s.script_text || 'Signature Style',
        title: s.title,
        desc: s.description,
        btnText: s.button_text || 'SHOP NOW',
        btnLink: s.button_link || '/shop'
      }));
    }
  } catch (err) {
    console.error('Failed to load storefront hero slides:', err);
  }
};

const occasions = ref([
  { id: 1, name: 'Bridal', image_url: '/asset/occasion/wedding-Collection.png', subtitle: 'Royal heavy work & bridal stretchable blouses' },
  { id: 2, name: 'Wedding Collection', image_url: '/asset/occasion/wedding-Collection.png', subtitle: 'Timeless wedding elegance & silk rich designs' },
  { id: 3, name: 'Wedding Guest', image_url: '/asset/occasion/wedding-guest.png', subtitle: 'Chic & graceful outfits for wedding attendees' },
  { id: 4, name: 'Festival Collection', image_url: '/asset/occasion/festival-collection.png', subtitle: 'Vibrant festive wear & auspicious hues' },
  { id: 5, name: 'Temple Wear', image_url: '/asset/occasion/temple-collection.png', subtitle: 'Sacred traditional motifs & temple styles' },
  { id: 6, name: 'Family Functions', image_url: '/asset/occasion/family-function.png', subtitle: 'Comfortable luxury for intimate get-togethers' },
  { id: 7, name: 'Party Wear', image_url: '/asset/occasion/Party-wear.png', subtitle: 'Glamorous evening styles & glitter statements' },
  { id: 8, name: 'Office Wear', image_url: '/asset/occasion/office-wear.png', subtitle: 'Sophisticated, elegant workwear essentials' },
  { id: 9, name: 'Daily Wear', image_url: '/asset/occasion/daily-wear.png', subtitle: 'Everyday breathable comfort & graceful cuts' },
]);

const fetchOccasions = async () => {
  try {
    const res = await axios.get('/api/storefront/occasions');
    if (res.data && res.data.success && Array.isArray(res.data.data) && res.data.data.length > 0) {
      occasions.value = res.data.data;
    }
  } catch (err) {
    // fallback
  }
};

const getOccasionDetails = (name) => {
  const normalized = (name || '').toLowerCase();
  if (normalized.includes('bridal') || normalized.includes('wedding collection')) {
    return { sub: 'Bridal splendour & legacy silk', icon: Sparkles };
  } else if (normalized.includes('wedding guest')) {
    return { sub: 'Stand out. Celebrate in style', icon: Users };
  } else if (normalized.includes('festival') || normalized.includes('festive')) {
    return { sub: 'Radiate joy in festive prints', icon: Flame };
  } else if (normalized.includes('temple')) {
    return { sub: 'Divine traditional elegance', icon: Crown };
  } else if (normalized.includes('family')) {
    return { sub: 'Cherished styles for celebrations', icon: Heart };
  } else if (normalized.includes('office')) {
    return { sub: 'Sophisticated styling for work', icon: Briefcase };
  } else if (normalized.includes('daily')) {
    return { sub: 'Graceful comfort for every day', icon: Smile };
  } else if (normalized.includes('party')) {
    return { sub: 'Sleek silhouettes for the night', icon: Sparkles };
  } else if (normalized.includes('traditional')) {
    return { sub: 'Timeless heritage & custom drapes', icon: Award };
  } else {
    return { sub: "Be the first to wear the season's best", icon: Compass };
  }
};

const getOccasionIcon = (name) => {
  return getOccasionDetails(name).icon;
};

const categoriesToShow = computed(() => {
  return occasions.value.map(o => ({
    id: o.id,
    name: o.name,
    image: o.image_url || o.image || '/asset/occasion/wedding-Collection.png',
    subtitle: o.subtitle || getOccasionDetails(o.name).sub,
    link: `/shop?occasion=${encodeURIComponent(o.name)}`
  }));
});

const videoTabs = ['Process & Fabrics', 'Skilled Craftsmanship', 'Healthy Wash/Dye', 'Made with Love'];

const reviews = [
  { name: 'Priya S.', city: 'Chennai', product: 'Festive Anarkali' },
  { name: 'Anitha R.', city: 'Madurai', product: 'Straight Kurta' },
  { name: 'Kavya M.', city: 'Tirupur', product: 'Wedding Collection' },
  { name: 'Sneha V.', city: 'Erode', product: 'A-Line Kurta' },
  { name: 'Meera K.', city: 'Salem', product: 'Designer Set' }
];

const faqs = [
  { question: 'What is your return/exchange policy?', answer: 'Returns are accepted ONLY for damaged products. An uninterrupted unboxing video is mandatory to process any return or replacement request. The video must clearly show the package being opened from its sealed condition.' },
  { question: 'How long will my order take to arrive?', answer: 'Standard delivery takes 3 to 5 business days for major metro cities and 5 to 7 business days for other regions across India.' },
  { question: 'Do you offer cash on delivery (COD)?', answer: 'No, we do not offer Cash on Delivery (COD). We accept 100% secure online prepaid payments via UPI (Google Pay, PhonePe, Paytm), Net Banking, and Debit/Credit Cards.' },
  { question: 'How do I choose the right size?', answer: 'Please check our detailed Sizing Guide available on every product page. If you are between sizes, we recommend selecting one size up for a more comfortable ethnic wear fit.' },
  { question: 'How can I contact support?', answer: 'You can contact our support team via email at support@mayasreefashion.com, call us at +91 99442 85102, or chat directly via the WhatsApp Floating Widget.' }
];

const activityToasts = ref([
  { name: 'Priya', city: 'Chennai', action: 'purchased', item: 'Festive Kurti', time: '2m ago' },
  { name: 'Anitha', city: 'Madurai', action: 'ordered', item: 'Wedding Saree', time: '5m ago' },
  { name: 'Kavya', city: 'Tirupur', action: 'added', item: '4 items to cart', time: '8m ago' },
  { name: 'Sneha', city: 'Salem', action: 'purchased', item: 'Kids Wear Set', time: '10m ago' },
  { name: 'Deepa', city: 'Tiruppur', action: 'purchased', item: 'Bridal Lehenga', time: '14m ago' }
]);

const featuredProducts = ref([]);
const newArrivalsProducts = ref([]);
const bestSellersProducts = ref([]);

const isMobileScreen = ref(false);

const updateScreenSize = () => {
  isMobileScreen.value = window.innerWidth <= 768;
};

const hasHeroBackgroundImage = computed(() => {
  if (!festivalStore.hasHeroSection) return false;
  return Boolean(
    (isMobileScreen.value && festivalStore.heroMobileImage) || 
    festivalStore.heroDesktopImage
  );
});

const heroSectionBackgroundStyle = computed(() => {
  if (!festivalStore.hasHeroSection) return {};
  const bgImg = (isMobileScreen.value && festivalStore.heroMobileImage) 
    ? festivalStore.heroMobileImage 
    : (festivalStore.heroDesktopImage || '');
  if (!bgImg) return {};
  return {
    backgroundImage: `url(${bgImg})`,
    backgroundSize: 'cover',
    backgroundPosition: 'center',
    backgroundRepeat: 'no-repeat',
    position: 'relative',
  };
});

const getProductDiscount = (product) => {
  if (!product) return 0;
  if (product.variants && product.variants.length > 0) {
    const discounts = product.variants
      .filter(v => parseFloat(v.mrp) > parseFloat(v.selling_price))
      .map(v => Math.round(((parseFloat(v.mrp) - parseFloat(v.selling_price)) / parseFloat(v.mrp)) * 100));
    if (discounts.length > 0) {
      return Math.max(...discounts);
    }
  }
  const mrp = parseFloat(product.mrp || 0);
  const sell = parseFloat(product.selling_price || 0);
  if (mrp > sell && mrp > 0) {
    return Math.round(((mrp - sell) / mrp) * 100);
  }
  return 0;
};

const visibleFeaturedProducts = computed(() => {
  return isMobileScreen.value 
    ? featuredProducts.value.slice(0, 4) 
    : featuredProducts.value.slice(0, 6);
});

const visibleNewArrivalsProducts = computed(() => {
  return isMobileScreen.value 
    ? newArrivalsProducts.value.slice(0, 4) 
    : newArrivalsProducts.value.slice(0, 6);
});

// New and Popular Tabs Section Data (The Maya Sree Edit)
const tabsContainerRef = ref(null);
const carouselScrollRef = ref(null);
const activeTab = ref('NEW_ARRIVALS');
const tabProducts = ref([]);
const isTabLoading = ref(false);

const defaultTabs = [
  { id: 'NEW_ARRIVALS', label: 'New Arrivals', active: true, type: 'new_arrival' },
  { id: 'BEST_SELLERS', label: 'Best Sellers', active: true, type: 'bestseller' },
  { id: 'TRENDING', label: 'Trending', active: true, type: 'featured' },
  { id: 'PREMIUM_COLLECTION', label: 'Premium Collection', active: true, type: 'badge', badge_name: 'Premium Collection' },
  { id: 'DESIGNER', label: 'Designer', active: true, type: 'badge', badge_name: 'Designer' },
  { id: 'EMBROIDERED', label: 'Embroidered', active: true, type: 'badge', badge_name: 'Embroidered' },
  { id: 'MIRROR_WORK', label: 'Mirror Work', active: true, type: 'badge', badge_name: 'Mirror Work' },
  { id: 'STONE_WORK', label: 'Stone Work', active: true, type: 'badge', badge_name: 'Stone Work' },
  { id: 'FLORAL_COLLECTION', label: 'Floral Collection', active: true, type: 'badge', badge_name: 'Floral Collection' },
  { id: 'TEMPLE_COLLECTION', label: 'Temple Collection', active: true, type: 'badge', badge_name: 'Temple Collection' }
];

const tabs = ref([...defaultTabs]);

const fetchEditBadges = async () => {
  try {
    const res = await axios.get('/api/storefront/edit-badges');
    if (res.data && res.data.success && Array.isArray(res.data.data) && res.data.data.length > 0) {
      const activeBadges = res.data.data.filter(b => b.active !== false);
      if (activeBadges.length > 0) {
        tabs.value = activeBadges;
        if (!tabs.value.some(t => t.id === activeTab.value)) {
          activeTab.value = tabs.value[0].id;
        }
      }
    }
  } catch (err) {
    console.error('Failed to load edit badges from admin:', err);
  }
};

const fetchProductsForTab = async (tabId) => {
  const selectedTab = tabs.value.find(t => t.id === tabId);
  if (!selectedTab) return;
  
  isTabLoading.value = true;
  try {
    const params = { per_page: 8 };

    if (selectedTab.type === 'new_arrival' || tabId === 'NEW_ARRIVALS') {
      params.is_new_arrival = 1;
    } else if (selectedTab.type === 'bestseller' || tabId === 'BEST_SELLERS') {
      params.is_bestseller = 1;
    } else if (selectedTab.type === 'featured' || tabId === 'TRENDING') {
      params.is_featured = 1;
    } else {
      params.badge = selectedTab.badge_name || selectedTab.label;
    }

    const response = await axios.get('/api/storefront/products', { params });
    if (response.data && response.data.success && response.data.data && response.data.data.length > 0) {
      tabProducts.value = response.data.data;
    } else {
      // If no exact match for custom badge, search fallback
      const fallbackRes = await axios.get('/api/storefront/products', { 
        params: { search: selectedTab.label, per_page: 8 } 
      });
      if (fallbackRes.data && fallbackRes.data.success && fallbackRes.data.data && fallbackRes.data.data.length > 0) {
        tabProducts.value = fallbackRes.data.data;
      } else {
        tabProducts.value = bestSellersProducts.value.slice(0, 8);
      }
    }
  } catch (err) {
    console.error(`Failed to load products for tab ${tabId}:`, err);
    tabProducts.value = bestSellersProducts.value.slice(0, 8);
  } finally {
    isTabLoading.value = false;
  }
};

const setActiveTab = async (tabId) => {
  activeTab.value = tabId;
  await fetchProductsForTab(tabId);
};

const scrollCarousel = (direction) => {
  const el = carouselScrollRef.value;
  if (!el) return;
  const scrollAmount = el.clientWidth * 0.75;
  if (direction === 'left') {
    el.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
  } else {
    el.scrollBy({ left: scrollAmount, behavior: 'smooth' });
  }
};

const getProductColors = (product) => {
  if (!product.variants || product.variants.length === 0) {
    return ['Maroon', 'Gold'];
  }
  const colors = [...new Set(product.variants.filter(v => v.color).map(v => v.color))];
  return colors.length > 0 ? colors.slice(0, 4) : ['Maroon', 'Gold'];
};

const getProductSizes = (product) => {
  if (!product.variants || product.variants.length === 0) {
    return ['L', 'XL', 'Free Size'];
  }
  const sizes = [...new Set(product.variants.filter(v => v.size).map(v => v.size))];
  return sizes.length > 0 ? sizes.slice(0, 3) : ['L', 'XL'];
};

const getColorHex = (colorName) => {
  const name = colorName.toLowerCase();
  if (name.includes('maroon') || name.includes('plum') || name.includes('red')) return '#6E1F3A';
  if (name.includes('gold') || name.includes('zari')) return '#B68D40';
  if (name.includes('white') || name.includes('cream') || name.includes('ivory')) return '#FAF8F5';
  if (name.includes('black')) return '#2D2D2D';
  if (name.includes('navy') || name.includes('blue')) return '#0F172A';
  if (name.includes('green') || name.includes('olive')) return '#15803d';
  if (name.includes('pink') || name.includes('peach')) return '#f472b6';
  return '#B68D40';
};

const fetchProducts = async () => {
  loading.value = true;
  try {
    const [featuredRes, newArrivalsRes, bestSellersRes] = await Promise.all([
      axios.get('/api/storefront/products', { params: { is_featured: 1, per_page: 6 } }),
      axios.get('/api/storefront/products', { params: { is_new_arrival: 1, per_page: 6 } }),
      axios.get('/api/storefront/products', { params: { is_bestseller: 1, per_page: 8 } })
    ]);
    
    if (featuredRes.data && featuredRes.data.success) {
      featuredProducts.value = featuredRes.data.data;
    }
    if (newArrivalsRes.data && newArrivalsRes.data.success) {
      newArrivalsProducts.value = newArrivalsRes.data.data;
    }
    if (bestSellersRes.data && bestSellersRes.data.success) {
      bestSellersProducts.value = bestSellersRes.data.data;
      products.value = bestSellersRes.data.data;
    }
    
    // Safety Fallback: if any of the custom flag results are empty, fallback to slices of standard products
    if (featuredProducts.value.length === 0 || newArrivalsProducts.value.length === 0 || bestSellersProducts.value.length === 0) {
      const fallbackRes = await axios.get('/api/storefront/products', { params: { per_page: 12 } });
      if (fallbackRes.data && fallbackRes.data.success) {
        const fbData = fallbackRes.data.data;
        if (featuredProducts.value.length === 0) {
          featuredProducts.value = fbData.slice(0, 6);
        }
        if (newArrivalsProducts.value.length === 0) {
          newArrivalsProducts.value = fbData.slice(0, 6);
        }
        if (bestSellersProducts.value.length === 0) {
          bestSellersProducts.value = fbData.slice(2, 6);
          products.value = fbData.slice(2, 6);
        }
      }
    }
  } catch (err) {
    console.error('Failed to load boutique products:', err);
  } finally {
    loading.value = false;
  }
};

const nextSlide = () => {
  if (!slides.value || !slides.value.length) return;
  currentSlide.value = (currentSlide.value + 1) % slides.value.length;
};

const prevSlide = () => {
  if (!slides.value || !slides.value.length) return;
  currentSlide.value = (currentSlide.value - 1 + slides.value.length) % slides.value.length;
};

const toggleFaq = (index) => {
  activeFaq.value = activeFaq.value === index ? null : index;
};

const scrollProducts = (direction) => {
  if (productsGridContainer.value) {
    productsGridContainer.value.scrollBy({ left: direction * 280, behavior: 'smooth' });
  }
};

const joinInsiderMock = () => {
  alert('Thank you for your interest! Maya Sree Insider program registration is successful.');
};

const isSubscribing = ref(false);
const joinClub = async () => {
  if (!clubPhone.value.trim()) return;
  isSubscribing.value = true;
  try {
    const res = await axios.post('/api/storefront/subscribe', {
      phone: clubPhone.value.trim(),
      source: 'whatsapp_club'
    });
    if (res.data && res.data.success) {
      alert(res.data.message || `Thank you for joining our WhatsApp Club! Code: MSF5 (5% OFF) sent to ${clubPhone.value}.`);
      clubPhone.value = '';
    }
  } catch (err) {
    alert(err.response?.data?.message || 'Thank you! Your request has been received.');
    clubPhone.value = '';
  } finally {
    isSubscribing.value = false;
  }
};

// Wishlist
const wishlist = ref([]);
const loadWishlist = () => {
  try {
    wishlist.value = JSON.parse(localStorage.getItem('vibe_wishlist_items') || '[]');
  } catch (e) {
    wishlist.value = [];
  }
};

const isInWishlist = (id) => {
  return wishlist.value.some(item => item.id === id);
};

const toggleWishlist = async (product) => {
  const index = wishlist.value.findIndex(item => item.id === product.id);
  const isAdding = index < 0;

  if (index >= 0) {
    wishlist.value.splice(index, 1);
    if (authStore.isAuthenticated) {
      try {
        await axios.delete(`/api/customer/wishlist/${product.uuid || product.id}`);
      } catch (err) {}
    }
  } else {
    wishlist.value.push({
      id: product.id,
      uuid: product.uuid,
      name: product.name,
      selling_price: product.selling_price,
      image: getPrimaryImage(product)
    });
    if (authStore.isAuthenticated) {
      try {
        await axios.post('/api/customer/wishlist', { product_id: product.id });
      } catch (err) {}
    }
  }

  localStorage.setItem('vibe_wishlist_items', JSON.stringify(wishlist.value));
  emit('update-wishlist-count');

  // Progressive auth trigger: Prompt guest to create account when adding a wishlist item
  if (isAdding && !authStore.isAuthenticated) {
    authStore.openAuthModal('register', 'wishlist');
  }
};

// Quick Add
const quickAdd = (product, size) => {
  try {
    const cartItems = JSON.parse(localStorage.getItem('vibe_cart_items') || '[]');
    const primaryVariant = product.variants && product.variants.length ? product.variants[0] : null;
    
    const existingIndex = cartItems.findIndex(item => item.product_id === product.id && item.size === size);
    if (existingIndex >= 0) {
      cartItems[existingIndex].quantity += 1;
    } else {
      cartItems.push({
        product_id: product.id,
        product_uuid: product.uuid,
        product_variant_id: primaryVariant ? primaryVariant.id : 1,
        name: product.name,
        size: size,
        color: primaryVariant ? primaryVariant.color : null,
        selling_price: product.selling_price,
        mrp: product.mrp,
        image: getPrimaryImage(product),
        quantity: 1,
        stock_quantity: primaryVariant ? primaryVariant.stock_quantity : 99
      });
    }
    localStorage.setItem('vibe_cart_items', JSON.stringify(cartItems));
    emit('update-cart-count');

    // Progressive auth trigger: Prompt guest user to create account when adding to cart
    if (!authStore.isAuthenticated) {
      authStore.openAuthModal('register', 'cart');
    }
  } catch (err) {
    console.error('Failed to quick add to cart:', err);
  }
};

// Simulation activities
const runSimulations = () => {
  slideInterval = setInterval(nextSlide, 6000);

  visitorInterval = setInterval(() => {
    const diff = Math.floor(Math.random() * 5) - 2;
    let nextVal = liveVisitors.value + diff;
    if (nextVal < 15) nextVal = 18;
    if (nextVal > 40) nextVal = 35;
    liveVisitors.value = nextVal;

    if (Math.random() > 0.8) {
      liveOrders.value += 1;
      triggerMockToast();
    }
  }, 5000);
};

const triggerMockToast = () => {
  const buyers = [
    { name: 'Meenakshi', city: 'Trichy', item: 'Erode Cotton Saree' },
    { name: 'Divya', city: 'Salem', item: 'Temple Border Silk Saree' },
    { name: 'Abirami', city: 'Thanjavur', item: 'Girls Pattu Pavadai Set' }
  ];
  const b = buyers[Math.floor(Math.random() * buyers.length)];
  activityToasts.value.unshift({
    name: b.name,
    city: b.city,
    action: 'ordered',
    item: b.item,
    time: '1m ago'
  });
  if (activityToasts.value.length > 5) {
    activityToasts.value.pop();
  }
};

const isProductSoldOut = (product) => {
  if (!product) return false;
  if (product.is_sold_out) return true;
  if (!product.variants || product.variants.length === 0) return true;
  return !product.variants.some(v => (v.stock_quantity - (v.reserved_quantity || 0)) > 0);
};

const isProductLowStock = (product) => {
  if (!product || isProductSoldOut(product)) return false;
  if (product.is_low_stock) return true;
  const total = product.variants?.reduce((sum, v) => sum + (v.stock_quantity || 0), 0) || 0;
  return total > 0 && total <= 5;
};

const formatCurrency = (val) => {
  const n = parseFloat(val);
  if (isNaN(n)) return '0';
  if (Math.floor(n) === n) {
    return n.toLocaleString('en-IN');
  }
  return n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};

const formatProductPrice = (product) => {
  if (!product) return '₹0';

  if (product.variants && product.variants.length > 0) {
    const prices = product.variants
      .map(v => parseFloat(v.selling_price))
      .filter(p => !isNaN(p) && p > 0);

    if (prices.length > 0) {
      const min = Math.min(...prices);
      const max = Math.max(...prices);
      if (min < max) {
        return `₹${formatCurrency(min)} - ₹${formatCurrency(max)}`;
      }
      return `₹${formatCurrency(min)}`;
    }
  }

  if (product.min_price && product.max_price && parseFloat(product.min_price) < parseFloat(product.max_price)) {
    return `₹${formatCurrency(product.min_price)} - ₹${formatCurrency(product.max_price)}`;
  }

  if (product.price_display) {
    return product.price_display;
  }

  const basePrice = parseFloat(product.selling_price || product.min_price || 0);
  return `₹${formatCurrency(basePrice)}`;
};

const formatProductMrp = (product) => {
  if (!product) return null;

  if (product.variants && product.variants.length > 0) {
    const mrps = product.variants
      .map(v => parseFloat(v.mrp))
      .filter(m => !isNaN(m) && m > 0);
    const sellPrices = product.variants
      .map(v => parseFloat(v.selling_price))
      .filter(p => !isNaN(p) && p > 0);

    if (mrps.length > 0) {
      const minMrp = Math.min(...mrps);
      const maxMrp = Math.max(...mrps);
      const minSell = sellPrices.length > 0 ? Math.min(...sellPrices) : parseFloat(product.selling_price || 0);
      const maxSell = sellPrices.length > 0 ? Math.max(...sellPrices) : parseFloat(product.selling_price || 0);

      if (maxMrp > maxSell || minMrp > minSell) {
        if (minMrp < maxMrp) {
          return `₹${formatCurrency(minMrp)} - ₹${formatCurrency(maxMrp)}`;
        }
        return `₹${formatCurrency(maxMrp)}`;
      }
    }
  }

  if (product.mrp_display) {
    return product.mrp_display;
  }

  const baseMrp = parseFloat(product.mrp || product.max_mrp || 0);
  const baseSell = parseFloat(product.selling_price || product.min_price || 0);
  if (baseMrp > baseSell) {
    return `₹${formatCurrency(baseMrp)}`;
  }
  return null;
};

const getPrimaryImage = (product) => {
  if (!product.images || product.images.length === 0) {
    return 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=300&auto=format&fit=crop';
  }
  const primary = product.images.find(img => img.is_primary);
  return primary ? (primary.image_path || primary.url) : (product.images[0].image_path || product.images[0].url);
};

onMounted(() => {
  fetchHomeBundleOffers();
  updateScreenSize();
  fetchHeroSlides();
  fetchStorySettings();
  fetchProducts();
  fetchEditBadges();
  fetchOccasions();
  fetchProductsForTab('NEW_ARRIVALS');
  loadWishlist();
  runSimulations();
  categoryStore.fetchPublicCategories();
  fetchActiveReels();
  window.addEventListener('resize', updateScreenSize);
});

onUnmounted(() => {
  clearInterval(slideInterval);
  clearInterval(visitorInterval);
  window.removeEventListener('resize', updateScreenSize);
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap');

/* ==========================================================================
   Maya Sree Style System
   ========================================================================== */
.storefront-home {
  font-family: 'Poppins', sans-serif;
  color: var(--color-text-primary);
  background-color: #ffffff;
}

/* ==========================================================================
   New and Popular Tabs Section
   ========================================================================== */

/* ==========================================================================
   New and Popular (The Maya Sree Edit) Tabs Section
   ========================================================================== */
.new-popular-section {
  background-color: #FAF8F5; /* Silk white background */
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cpath d='M9 15c-2 0-3.9 1.2-4.5 3c-.6 1.8.2 3.8 2 4.4 1.8.6 3.8-.2 4.4-2 .6-1.8-.2-3.8-2-4.4-.3-.1-.6-.2-.9-.2zm15 30c-2 0-3.9 1.2-4.5 3c-.6 1.8.2 3.8 2 4.4 1.8.6 3.8-.2 4.4-2 .6-1.8-.2-3.8-2-4.4-.3-.1-.6-.2-.9-.2zm60-15c-2 0-3.9 1.2-4.5 3c-.6 1.8.2 3.8 2 4.4 1.8.6 3.8-.2 4.4-2 .6-1.8-.2-3.8-2-4.4-.3-.1-.6-.2-.9-.2zm15 30c-2 0-3.9 1.2-4.5 3c-.6 1.8.2 3.8 2 4.4 1.8.6 3.8-.2 4.4-2 .6-1.8-.2-3.8-2-4.4-.3-.1-.6-.2-.9-.2zM30 75c-2 0-3.9 1.2-4.5 3c-.6 1.8.2 3.8 2 4.4 1.8.6 3.8-.2 4.4-2 .6-1.8-.2-3.8-2-4.4-.3-.1-.6-.2-.9-.2zm60 15c-2 0-3.9 1.2-4.5 3c-.6 1.8.2 3.8 2 4.4 1.8.6 3.8-.2 4.4-2 .6-1.8-.2-3.8-2-4.4-.3-.1-.6-.2-.9-.2z' fill='%23b68d40' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
  padding: 48px 0;
  border-top: 1px solid #E8DED2;
  border-bottom: 1px solid #E8DED2;
}

@media (max-width: 768px) {
  .new-popular-section {
    padding: 32px 0;
  }
}

/* Edit Header */
.edit-header {
  margin-bottom: 16px;
}

.edit-title {
  font-family: 'Cormorant Garamond', 'Playfair Display', serif;
  font-size: 2.75rem;
  font-weight: 500;
  color: #2F2A26;
  letter-spacing: 2px;
  margin-bottom: 8px;
  text-transform: none;
}

.edit-subtitle {
  font-family: 'Poppins', sans-serif;
  font-size: 0.95rem;
  font-weight: 400;
  color: #72626a;
  max-width: 600px;
  margin: 0 auto 16px;
  line-height: 1.6;
}

.edit-divider {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-bottom: 24px;
}

.edit-divider .line {
  width: 60px;
  height: 1px;
  background-color: #D8C7A3;
}

.edit-divider .diamond {
  color: #B68D40;
  font-size: 0.8rem;
}

.tabs-nav-wrapper {
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 16px;
  width: 100%;
}

.tabs-scroll-container {
  display: flex;
  gap: 12px;
  overflow-x: auto;
  scroll-behavior: smooth;
  -webkit-overflow-scrolling: touch;
  padding: 10px 5px;
  max-width: 100%;
  scrollbar-width: none;
}

.tabs-scroll-container::-webkit-scrollbar {
  display: none;
}

.tab-btn {
  font-family: 'Poppins', sans-serif;
  font-size: 0.85rem;
  font-weight: 600;
  color: #2F2A26;
  background-color: #ffffff;
  border: 1px solid #D8C7A3; /* Champagne Gold border */
  border-radius: 30px; /* 30px radius */
  padding: 10px 24px;
  cursor: pointer;
  white-space: nowrap;
  letter-spacing: 0.5px;
  text-transform: none;
  min-height: 44px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
  box-shadow: 0 2px 8px rgba(182, 141, 64, 0.05);
}

.tab-btn:hover {
  background-color: #FAF8F5;
  border-color: #B68D40;
  color: #B68D40;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(182, 141, 64, 0.1);
}

.tab-btn.active {
  background-color: #6E1F3A; /* Deep maroon */
  color: #ffffff;
  border-color: #6E1F3A;
  box-shadow: 0 8px 20px rgba(110, 31, 58, 0.2);
}

/* Custom Scrollbar under tabs */
.tabs-scrollbar-control {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  margin-bottom: 40px;
  max-width: 500px;
  margin-left: auto;
  margin-right: auto;
}

.scrollbar-arrow {
  background: none;
  border: none;
  color: var(--color-text-muted);
  cursor: pointer;
  padding: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: color 0.2s;
}

.scrollbar-arrow:hover {
  color: var(--color-text-primary);
}

.scrollbar-track {
  position: relative;
  flex: 1;
  height: 4px;
  background-color: #e2e8f0;
  border-radius: 2px;
  overflow: hidden;
}

.scrollbar-thumb {
  position: absolute;
  top: 0;
  height: 100%;
  background-color: #718096;
  border-radius: 2px;
  transition: left 0.1s ease-out;
}

/* Products Carousel Outer Wrapper */
.carousel-outer-wrapper {
  position: relative;
  width: 100%;
  display: flex;
  align-items: center;
}

.products-carousel-scroll {
  display: flex;
  gap: 24px;
  overflow-x: auto;
  scroll-behavior: smooth;
  -webkit-overflow-scrolling: touch;
  padding: 10px 10px 24px 10px;
  scrollbar-width: none;
  width: 100%;

/* Snap to cards on mobile */
  scroll-snap-type: x mandatory;
}

.products-carousel-scroll::-webkit-scrollbar {
  display: none;
}

.carousel-arrow-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background-color: #ffffff;
  border: 1px solid #E8DED2;
  color: #2F2A26;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 10;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.carousel-arrow-btn:hover {
  background-color: #6E1F3A;
  color: #ffffff;
  border-color: #6E1F3A;
  box-shadow: 0 8px 20px rgba(110, 31, 58, 0.15);
}

.carousel-arrow-btn.left {
  left: -24px;
}

.carousel-arrow-btn.right {
  right: -24px;
}

@media (max-width: 768px) {
  .carousel-arrow-btn {
    display: none;
  }
}

/* Luxury Product Card */
.luxury-product-card {
  flex: 0 0 290px;
  background-color: #ffffff;
  border-radius: 18px; /* 18px rounded corners */
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(47, 42, 38, 0.04);
  border: 1px solid #E8DED2;
  transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
  display: flex;
  flex-direction: column;
  scroll-snap-align: start;
}

@media (max-width: 768px) {
  .products-carousel-scroll {
    gap: 12px;
    padding: 8px 16px 20px 16px;
  }

  .luxury-product-card {
    flex: 0 0 calc(50% - 6px);
    border-radius: 12px;
  }
}

.luxury-product-card:hover {
  transform: translateY(-8px); /* Card lifts by 8px */
  box-shadow: 0 15px 35px rgba(110, 31, 58, 0.08); /* soft shadow */
  border-color: #D8C7A3;
}

.card-image-wrapper {
  position: relative;
  width: 100%;
  aspect-ratio: 3/4;
  overflow: hidden;
  background-color: #FAF8F5;
}

.image-sold-out .luxury-product-image,
.image-sold-out .product-image {
  filter: grayscale(30%) brightness(0.92);
  opacity: 0.85;
}

.home-sold-out-overlay {
  position: absolute;
  inset: 0;
  background: rgba(18, 10, 14, 0.4);
  backdrop-filter: blur(1px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 4;
  pointer-events: none;
}

.home-sold-out-pill {
  background: rgba(26, 15, 20, 0.92);
  color: #ffffff;
  border: 1px solid #B68D40;
  font-family: 'Playfair Display', serif;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 2px;
  padding: 5px 14px;
  border-radius: 20px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  text-transform: uppercase;
}

.badge-sold-out {
  background-color: #1a0f14 !important;
  color: #FDFBF7 !important;
  border: 1px solid #B68D40 !important;
  letter-spacing: 1px !important;
  font-weight: 800 !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
}

.badge-low-stock {
  background: linear-gradient(135deg, #b45309, #d97706) !important;
  color: #ffffff !important;
  font-weight: 700 !important;
  letter-spacing: 0.5px !important;
}

.price-muted {
  opacity: 0.6;
}

.luxury-quick-add {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background-color: rgba(110, 31, 58, 0.9); /* Deep Maroon with opacity */
  padding: 12px 10px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  transform: translateY(100%);
  transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
  z-index: 5;
}

.card-image-wrapper:hover .luxury-quick-add {
  transform: translateY(0);
}

.luxury-quick-add-title {
  font-family: 'Poppins', sans-serif;
  font-size: 0.75rem;
  font-weight: 700;
  color: #D8C7A3; /* Gold */
  text-transform: uppercase;
  letter-spacing: 1px;
}

.luxury-size-options {
  display: flex;
  gap: 6px;
  justify-content: center;
  flex-wrap: wrap;
  width: 100%;
}

.luxury-size-options span {
  font-family: 'Poppins', sans-serif;
  font-size: 0.7rem;
  font-weight: 600;
  color: #ffffff;
  background-color: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.3);
  padding: 4px 10px;
  border-radius: 4px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.luxury-size-options span:hover {
  background-color: #ffffff;
  color: #6E1F3A;
  border-color: #ffffff;
  transform: scale(1.05);
}

.luxury-product-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.luxury-product-card:hover .luxury-product-image {
  transform: scale(1.05); /* zoom slightly on hover */
}

.btn-card-wishlist {
  position: absolute;
  top: 15px;
  right: 15px;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.9);
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #72626a;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.btn-card-wishlist:hover {
  color: #6E1F3A;
  background-color: #ffffff;
  transform: scale(1.1);
}

.btn-card-wishlist .heart-filled {
  color: #6E1F3A;
  fill: #6E1F3A;
}

.luxury-badge {
  position: absolute;
  top: 15px;
  left: 15px;
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 1px;
  padding: 4px 10px;
  border-radius: 4px;
  color: #ffffff;
}

.luxury-badge.new {
  background-color: #6E1F3A;
}

.luxury-badge.best {
  background-color: #B68D40;
}

.card-details-wrapper {
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  flex-grow: 1;
}

.card-rating-row {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 0.75rem;
  color: #72626a;
  margin-top: auto;
  padding-top: 10px;
}

.card-rating-row .stars {
  color: #B68D40;
  font-weight: 600;
}

.luxury-product-title {
  font-family: 'Poppins', sans-serif;
  font-size: 0.95rem;
  font-weight: 600;
  line-height: 1.4;
  color: #2F2A26;
  margin: 0;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
  min-height: 2.8em;
}

.luxury-product-title a {
  text-decoration: none;
  color: inherit;
  transition: color 0.2s;
}

.luxury-product-title a:hover {
  color: #6E1F3A;
}

.luxury-price-row {
  display: flex;
  align-items: baseline;
  gap: 8px;
}

.luxury-price-row .selling-price {
  font-size: 1.1rem;
  font-weight: 700;
  color: #6E1F3A;
}

.luxury-price-row .original-price {
  font-size: 0.85rem;
  color: #9c8a94;
  text-decoration: line-through;
}

/* Explore Button */
.explore-btn-wrapper {
  margin-top: 24px !important;
  margin-bottom: 8px;
}

@media (max-width: 768px) {
  .explore-btn-wrapper {
    margin-top: 16px !important;
    margin-bottom: 4px;
  }
}

.btn-explore-luxury {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: transparent;
  border: 1px solid #B68D40;
  color: #B68D40;
  font-family: 'Poppins', sans-serif;
  font-size: 0.9rem;
  font-weight: 600;
  padding: 12px 30px;
  border-radius: 30px;
  text-decoration: none;
  transition: all 0.3s ease;
  letter-spacing: 1px;
  box-shadow: 0 2px 8px rgba(182, 141, 64, 0.05);
}

.btn-explore-luxury:hover {
  background-color: #B68D40;
  color: #ffffff;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(182, 141, 64, 0.2);
}

/* Skeleton loader for transition state */
.skeleton-card {
  background: #ffffff;
  border-radius: 18px;
  padding: 16px;
  box-shadow: var(--shadow-sm);
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.skeleton-image {
  width: 100%;
  aspect-ratio: 3/4;
  background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
  background-size: 200% 100%;
  animation: loading-pulse 1.5s infinite;
  border-radius: 8px;
}

.skeleton-info {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.skeleton-line {
  height: 12px;
  background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
  background-size: 200% 100%;
  animation: loading-pulse 1.5s infinite;
  border-radius: 4px;
}

.skeleton-line.title {
  width: 80%;
}

.skeleton-line.price {
  width: 40%;
}

@keyframes loading-pulse {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

.luxury-product-card {
  animation: tabProductFadeIn 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
}

@keyframes tabProductFadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

.section {
  padding: 60px 0;
}

@media (max-width: 768px) {
  .section {
    padding: 24px 0;
  }

  .featured-collection-section {
    padding: 16px 0 20px;
  }
}

.section-header {
  margin-bottom: 24px;
  text-align: center;
}

@media (max-width: 768px) {
  .section-header {
    margin-bottom: 16px;
  }
}

.section-tag {
  font-family: 'Poppins', sans-serif;
  font-size: 0.75rem;
  font-weight: 600;
  color: #B68D40; /* Gold */
  letter-spacing: 2px;
  text-transform: uppercase;
  margin-bottom: 8px;
  display: block;
}

.section-title {
  font-family: 'Cormorant Garamond', 'Playfair Display', serif;
  font-size: 2.75rem;
  font-weight: 500;
  color: #6E1F3A; /* Deep Maroon */
  letter-spacing: 2px;
  text-transform: none;
  margin-bottom: 8px;
  margin-top: 0;
}

@media (max-width: 768px) {
  .section-title {
    font-size: 1.8rem;
    letter-spacing: 1px;
  }
}

.header-line {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-top: 12px;
}

@media (max-width: 768px) {
  .header-line {
    margin-top: 8px;
  }
}

.header-line .line {
  width: 60px;
  height: 1px;
  background-color: #D8C7A3;
}

.header-line .diamond {
  color: #B68D40;
  font-size: 0.8rem;
}

.text-center {
  text-align: center;
}

.heart-icon {
  color: var(--color-secondary);
  font-size: 1.1rem;
  display: inline-block;
  vertical-align: middle;
}

/* 4. Hero Carousel Section */
.hero-section {
  position: relative;
  background-color: var(--blush-bg);
}

.hero-carousel {
  position: relative;
  width: 100%;
}

.hero-slide {
  display: none;
  animation: fadeEffect 0.8s ease-in-out;
}

.hero-slide.active {
  display: block;
}

@keyframes fadeEffect {
  from { opacity: 0.4; }
  to { opacity: 1; }
}

.hero-grid {
  display: grid;
  grid-template-columns: 2fr 3fr;
  min-height: 520px;
  align-items: center;
  justify-items: center;
  gap: 40px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.hero-images-wrapper {
  position: relative;
  width: 100%;
  max-width: 520px;
  padding: 40px 0;
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 0 auto;
}

.hero-main-card {
  width: 280px;
  height: 420px;
  border-radius: 120px 120px 8px 8px;
  overflow: hidden;
  box-shadow: var(--shadow-lg);
  border: 6px solid #ffffff;
  transform: rotate(-3deg);
  transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1);
  z-index: 2;
}

.hero-sub-card {
  width: 220px;
  height: 330px;
  border-radius: 100px 100px 8px 8px;
  overflow: hidden;
  box-shadow: var(--shadow-md);
  border: 5px solid #ffffff;
  position: absolute;
  bottom: 20px;
  right: 40px;
  transform: rotate(4deg);
  transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1);
  z-index: 1;
}

.hero-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1);
}

.hero-images-wrapper:hover .hero-main-card {
  transform: rotate(0deg) scale(1.02);
}

.hero-images-wrapper:hover .hero-sub-card {
  transform: rotate(0deg) translate(-20px, -10px);
}

/* Slider Controls */
.carousel-control {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background-color: var(--color-primary);
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0.7;
  z-index: 5;
  transition: opacity 0.2s, background-color 0.2s;
  border: none;
}

.carousel-control:hover {
  opacity: 1;
  background-color: var(--color-secondary);
}

.carousel-control.prev {
  left: 20px;
}

.carousel-control.next {
  right: 20px;
}

/* Hero Content Styling */
.hero-content {
  padding: 40px 60px 40px 20px;
  text-align: left;
}

.hero-tag {
  font-size: 0.72rem;
  font-weight: 600;
  color: #e2c286;
  background-color: var(--color-primary);
  padding: 6px 16px;
  border-radius: 20px;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  display: inline-block;
  margin-bottom: 15px;
}

.hero-script {
  font-family: 'Playfair Display', serif;
  font-size: 2.2rem;
  color: var(--color-primary);
  font-style: italic;
  font-weight: 400;
  margin-top: 0;
  margin-bottom: 12px;
}

.hero-title {
  font-family: 'Playfair Display', serif;
  font-size: 3rem;
  color: var(--color-primary);
  line-height: 1.15;
  font-weight: 700;
  margin-bottom: 20px;
}

.hero-title :deep(.highlight) {
  color: var(--color-primary);
  border-bottom: 3px solid var(--color-secondary);
}

.hero-desc {
  color: var(--color-text-secondary);
  font-size: 1.05rem;
  margin-bottom: 30px;
  max-width: 460px;
}

.btn-shop-now {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background-color: var(--color-primary);
  color: #ffffff;
  padding: 15px 35px;
  border-radius: 30px;
  font-weight: 600;
  letter-spacing: 1px;
  box-shadow: 0 10px 20px rgba(74, 14, 46, 0.15);
  transition: background-color 0.2s, transform 0.2s, box-shadow 0.2s;
}

.btn-shop-now:hover {
  background-color: var(--color-primary-hover);
  transform: translateY(-3px);
  box-shadow: 0 15px 30px rgba(74, 14, 46, 0.25);
}

/* Trust Badges inside hero */
.hero-trust-badges {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 15px;
  margin-top: 40px;
  border-top: 1px solid var(--color-border);
  padding-top: 25px;
}

.trust-badge {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.badge-icon {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background-color: #ffffff;
  color: var(--color-primary);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.95rem;
  margin-bottom: 8px;
  box-shadow: var(--shadow-sm);
  border: 1px solid var(--color-border);
}

.trust-badge span {
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.5px;
  color: var(--color-text-primary);
}

/* 5. Real-time Social Ticker Banner */
.ticker-section {
  background: linear-gradient(135deg, var(--blush-bg) 0%, #fdf6ec 100%);
  border-top: 1px solid var(--color-border);
  border-bottom: 2px solid var(--color-border);
  padding: 14px 20px 18px;
}

.ticker-metrics {
  display: flex;
  justify-content: center;
  align-items: center;
  flex-wrap: wrap;
  gap: 0;
  font-size: 0.875rem;
  font-weight: 500;
  margin-bottom: 2px;
}

.metric-item {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 0 22px;
  color: var(--color-text-primary);
}

.metric-item .star-filled {
  color: var(--color-secondary);
}

.metric-item strong {
  color: var(--color-primary);
  font-weight: 700;
}

.metric-divider {
  width: 1px;
  height: 20px;
  background-color: var(--color-border);
}

.live-activity-container {
  margin: 12px auto 0;
  border-top: 1px dashed var(--color-border);
  padding-top: 12px;
  display: flex;
  align-items: center;
  gap: 14px;
  overflow: hidden;
  max-width: 1200px;
}

.live-title {
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 1.5px;
  color: #ffffff;
  background-color: var(--color-primary);
  padding: 5px 12px 5px 10px;
  border-radius: 20px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  gap: 6px;
  box-shadow: 0 2px 8px rgba(74, 14, 46, 0.2);
}

.live-pulse-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background-color: #ff4d4d;
  display: inline-block;
  flex-shrink: 0;
  animation: pulse-dot-anim 1.5s ease-in-out infinite;
}

@keyframes pulse-dot-anim {
  0%, 100% { transform: scale(1); opacity: 1; }
  50%       { transform: scale(1.5); opacity: 0.6; }
}

.live-marquee-wrapper {
  flex: 1;
  width: 100%;
  overflow: hidden;
  -webkit-mask-image: linear-gradient(to right, transparent 0%, black 6%, black 94%, transparent 100%);
  mask-image: linear-gradient(to right, transparent 0%, black 6%, black 94%, transparent 100%);
}

.live-activity-track {
  display: flex;
  gap: 16px;
  width: max-content;
  min-width: 100%;
  will-change: transform;
  animation: marquee-anim 35s linear infinite;
}

.live-activity-track:hover {
  animation-play-state: paused;
}

@keyframes marquee-anim {
  0%   { transform: translate3d(0, 0, 0); }
  100% { transform: translate3d(-30%, 0, 0); }
}

.activity-toast {
  display: flex;
  align-items: center;
  gap: 10px;
  background-color: #ffffff;
  padding: 7px 16px 7px 12px;
  border-radius: 40px;
  box-shadow: var(--shadow-sm);
  white-space: nowrap;
  border: 1px solid var(--color-border);
  border-left: 3px solid var(--color-secondary);
}

.toast-avatar-fallback {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background-color: var(--blush-bg);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.95rem;
  border: 2px solid var(--color-border);
}

.toast-content {
  font-size: 0.8rem;
  display: flex;
  align-items: center;
  gap: 4px;
}

.toast-action {
  color: var(--color-text-secondary);
}

.toast-highlight {
  color: var(--color-primary);
  font-weight: 700;
}

.toast-time {
  color: var(--color-text-secondary);
  font-size: 0.72rem;
  margin-left: 4px;
}

/* 6. Shop by Category Section */
.occasion-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  padding: 0 var(--spacing-md);
  max-width: 1400px;
  margin: 0 auto;
}

.occasion-card {
  position: relative;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(73, 59, 84, 0.08);
  aspect-ratio: 1.15 / 1;
  background-color: var(--blush-bg);
  border: 1px solid rgba(212, 175, 55, 0.15);
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.occasion-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 30px rgba(73, 59, 84, 0.15);
}

.occasion-img-wrapper {
  width: 100%;
  height: 100%;
  overflow: hidden;
}

.occasion-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
}

.occasion-card:hover .occasion-img {
  transform: scale(1.06);
}

.occasion-content-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  background: #ffffff;
  padding: 30px 16px 20px 16px;
  text-align: center;
  border-top: 1px solid rgba(212, 175, 55, 0.35);
  border-top-left-radius: 50% 16px;
  border-top-right-radius: 50% 16px;
  box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.03);
  transition: transform 0.3s ease;
}

.occasion-icon-badge {
  position: absolute;
  top: 0;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 52px;
  height: 52px;
  border-radius: 50%;
  background: #ffffff;
  border: 1.5px solid rgba(212, 175, 55, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #bca070;
  box-shadow: 0 4px 12px rgba(73, 59, 84, 0.06);
  transition: transform 0.3s ease, background-color 0.3s ease, color 0.3s ease;
}

.occasion-card:hover .occasion-icon-badge {
  transform: translate(-50%, -55%) scale(1.05);
  background-color: var(--color-primary);
  color: #ffffff;
  border-color: var(--color-primary);
}

.occasion-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.25rem;
  font-weight: 600;
  color: var(--color-primary);
  margin: 0;
  letter-spacing: 0.5px;
}

.occasion-desc {
  font-family: 'Poppins', sans-serif;
  font-size: 0.8rem;
  color: #555555;
  margin: 4px 0 0 0;
  line-height: 1.4;
}

.decor-divider {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  margin-top: 14px;
}

.divider-line {
  width: 32px;
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.6), transparent);
}

.divider-diamond {
  color: rgba(212, 175, 55, 0.8);
  font-size: 0.5rem;
  transform: rotate(45deg);
}

/* 7. Our Story Legacy Section */
.story-section {
  background-color: var(--blush-bg);
  border-top: 1px solid var(--color-border);
  border-bottom: 1px solid var(--color-border);
}

.story-grid {
  display: grid;
  grid-template-columns: 1fr 1.3fr 1fr;
  gap: 40px;
  align-items: center;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.story-image-block {
  display: flex;
  justify-content: center;
}

.story-img-frame {
  position: relative;
  width: 100%;
  max-width: 280px;
  aspect-ratio: 4/5;
  border-radius: 100px 100px 8px 8px;
  overflow: hidden;
  border: 5px solid #ffffff;
  box-shadow: var(--shadow-md);
  background: #faf8f5;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.story-img-frame:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 28px -6px rgba(110, 31, 58, 0.15);
}

.story-founder-img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  object-position: top center;
  display: block;
}

.story-content-block {
  padding: 0 10px;
  text-align: left;
}

.story-tag {
  font-size: 0.85rem;
  font-weight: 800;
  color: var(--color-secondary);
  letter-spacing: 3px;
  display: block;
  margin-bottom: 10px;
}

.story-title {
  font-family: 'Playfair Display', serif;
  font-size: 2.2rem;
  color: var(--color-primary);
  line-height: 1.25;
  margin-bottom: 20px;
}

.story-body p {
  color: var(--color-text-secondary);
  font-size: 0.95rem;
  margin-bottom: 15px;
}

.story-body p strong {
  color: var(--color-text-primary);
}

.btn-story-read {
  margin-top: 15px;
  color: var(--color-primary);
  font-weight: 700;
  font-size: 0.9rem;
  border: none;
  background: none;
  border-bottom: 2px solid var(--color-secondary);
  padding-bottom: 4px;
  cursor: pointer;
  transition: color 0.2s, border-color 0.2s;
}

.btn-story-read:hover {
  color: var(--color-primary-hover);
  border-color: var(--color-primary);
}

.story-stats-block {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 15px;
}

.stat-card {
  background-color: #ffffff;
  padding: 20px 15px;
  border-radius: 8px;
  text-align: center;
  box-shadow: var(--shadow-sm);
  border: 1px solid var(--color-border);
  transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--shadow-md);
  border-color: var(--color-secondary);
}

.stat-icon {
  font-size: 1.5rem;
  color: var(--color-secondary);
  margin-bottom: 10px;
  display: flex;
  justify-content: center;
}

.stat-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.8rem;
  color: var(--color-primary);
  margin-bottom: 5px;
}

.stat-card p {
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--color-text-secondary);
  text-transform: uppercase;
}

/* 8. Why Customers Love Mayasree Values Grid */
.values-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 20px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.value-item {
  text-align: center;
  padding: 10px;
}

.value-icon {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background-color: var(--blush-bg);
  color: var(--color-primary);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  margin: 0 auto 15px auto;
  border: 1px solid var(--color-border);
  transition: background-color 0.2s, color 0.2s, transform 0.2s;
}

.value-item:hover .value-icon {
  background-color: var(--color-primary);
  color: #ffffff;
  transform: rotate(360deg);
}

.value-item h4 {
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--color-text-primary);
  margin-bottom: 6px;
}

.value-item p {
  font-size: 0.75rem;
  color: var(--color-text-secondary);
  line-height: 1.4;
}

/* 9. Dark Stats Banner */
.dark-stats-banner {
  background-color: var(--color-primary);
  color: #ffffff;
  padding: 40px 0;
}

.dark-stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.dark-stat-item {
  display: flex;
  align-items: center;
  gap: 20px;
}

.dark-stat-icon {
  font-size: 2.2rem;
  color: #f5e1a4;
}

.dark-stat-item h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.8rem;
  font-weight: 700;
  line-height: 1.1;
  text-align: left;
  color: #ffffff !important;
}

.dark-stat-item p {
  font-size: 0.8rem;
  font-weight: 500;
  color: var(--blush-bg);
  opacity: 0.85;
  text-align: left;
}

/* 10. Best Sellers Showcase Grid */
.best-sellers-carousel-wrapper {
  position: relative;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 50px;
}

.products-grid {
  display: flex;
  gap: 20px;
  overflow-x: auto;
  scroll-behavior: smooth;
  padding: 10px 0;
}

.products-grid::-webkit-scrollbar {
  display: none;
}

/* Static Products Grid for Featured & New Arrivals */
.products-grid-static {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  max-width: 1400px;
  margin: 0 auto;
}

@media (max-width: 1024px) {
  .products-grid-static {
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }
}

@media (max-width: 768px) {
  .products-grid-static {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    padding: 0 10px;
  }
}

/* Featured Grid: 6 columns on desktop (single row), 3 columns on tablet, 2 columns on mobile (2*2 grid) */
/* Featured container — replaces inline styles for controllable responsiveness */
.featured-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
  box-sizing: border-box;
  width: 100%;
}

@media (max-width: 768px) {
  .featured-container {
    padding: 0 8px;
  }
}

.featured-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 16px;
  width: 100%;
}

@media (max-width: 1200px) {
  .featured-grid {
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }
}

@media (max-width: 768px) {
  .featured-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
    padding: 0;
    width: 100%;
  }

  /* Compact card for 2-up mobile layout */
  .featured-grid .product-card {
    width: 100%;
    min-width: 0;
    flex-shrink: 1;
    box-sizing: border-box;
    border-radius: 6px;
  }

  /* Fixed tall image height on mobile */
  .featured-grid .product-image-container {
    aspect-ratio: unset;
    height: 220px;
  }

  /* Compact product info */
  .featured-grid .product-info {
    padding: 8px 10px 10px;
  }

  .featured-grid .product-title a {
    font-size: 0.78rem;
    margin-bottom: 4px;
  }

  .featured-grid .current-price {
    font-size: 0.88rem;
  }

  .featured-grid .old-price {
    font-size: 0.72rem;
  }

  .featured-grid .product-price {
    gap: 6px;
    margin-bottom: 4px;
  }

  .featured-grid .product-rating {
    font-size: 0.68rem;
    padding-top: 4px;
  }

  /* Smaller wishlist button */
  .featured-grid .btn-wishlist {
    width: 26px;
    height: 26px;
    top: 6px;
    right: 6px;
  }

  /* Smaller featured tag */
  .featured-grid .product-tag {
    font-size: 0.6rem;
    padding: 3px 7px;
    top: 6px;
    left: 6px;
  }
}

.scroll-control {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background-color: #ffffff;
  border: 1px solid var(--color-border);
  box-shadow: var(--shadow-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--color-primary);
  z-index: 5;
  transition: background-color 0.2s, color 0.2s;
  border: none;
  cursor: pointer;
}

.scroll-control:hover {
  background-color: var(--color-primary);
  color: #ffffff;
}

.scroll-control.left {
  left: 10px;
}

.scroll-control.right {
  right: 10px;
}

/* Product Card design */
.product-card {
  position: relative;
  background-color: #ffffff;
  border-radius: 8px;
  overflow: hidden;
  border: 1px solid var(--color-border);
  box-shadow: var(--shadow-sm);
  transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
  width: 210px; /* overridden to 100% inside grid layouts */
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--shadow-md);
  border-color: var(--color-secondary);
}

.product-tag {
  position: absolute;
  top: 10px;
  left: 10px;
  z-index: 3;
  font-size: 0.68rem;
  font-weight: 700;
  color: #ffffff;
  background-color: #5B163A;
  padding: 4px 10px;
  border-radius: 4px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.product-tag.new-arrival {
  background: linear-gradient(135deg, #5B163A 0%, #3D0E26 100%);
  border: 1px solid rgba(212, 175, 55, 0.6);
  color: #ffffff;
  box-shadow: 0 2px 8px rgba(91, 22, 58, 0.45);
}

.product-tag.selling-fast {
  background: linear-gradient(135deg, #B68D40 0%, #8C6219 100%);
  color: #ffffff;
  box-shadow: 0 2px 8px rgba(182, 141, 64, 0.4);
}

.product-image-container {
  position: relative;
  width: 100%;
  aspect-ratio: 3/4;
  overflow: hidden;
  background-color: var(--blush-bg);
}

.product-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.product-card:hover .product-image {
  transform: scale(1.06);
}

.btn-wishlist {
  position: absolute;
  top: 10px;
  right: 10px;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.9);
  color: var(--color-primary);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: var(--shadow-sm);
  z-index: 3;
  transition: background-color 0.2s, color 0.2s;
  border: none;
  cursor: pointer;
}

.btn-wishlist .heart-filled {
  color: #ef4444;
  fill: #ef4444;
}

.btn-wishlist:hover {
  background-color: var(--color-primary);
  color: #ffffff;
}

/* Quick Add Overlay on Card hover */
.quick-add {
  position: absolute;
  bottom: -60px;
  left: 0;
  width: 100%;
  background-color: rgba(74, 14, 46, 0.9);
  padding: 10px;
  text-align: center;
  transition: bottom 0.3s ease;
  z-index: 4;
}

.product-card:hover .quick-add {
  bottom: 0;
}

.quick-add-title {
  font-size: 0.75rem;
  font-weight: 700;
  color: #f5e1a4;
  display: block;
  margin-bottom: 6px;
  text-transform: uppercase;
}

.size-options {
  display: flex;
  justify-content: center;
  gap: 8px;
}

.size-options span {
  padding: 4px 8px;
  border-radius: 4px;
  background-color: rgba(255, 255, 255, 0.15);
  color: #ffffff;
  font-size: 0.75rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background-color 0.2s, color 0.2s;
  cursor: pointer;
}

.size-options span:hover {
  background-color: var(--color-secondary);
  color: var(--color-primary);
}

.product-info {
  padding: 15px;
  text-align: left;
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}

.product-title a {
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--color-text-primary);
  margin-bottom: 6px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  display: block;
}

.product-price {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 8px;
}

.current-price {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-primary);
}

.old-price {
  font-size: 0.85rem;
  text-decoration: line-through;
  color: var(--color-text-secondary);
}

.product-rating {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 0.75rem;
  color: var(--color-text-secondary);
  margin-top: auto;
  padding-top: 10px;
}

.product-rating .stars {
  font-weight: 700;
  color: var(--color-secondary);
}

.star-filled {
  fill: currentColor;
}

.product-live-view {
  color: #e21b5a;
  font-weight: 500;
}

.btn-view-all {
  background-color: transparent;
  color: var(--color-primary);
  border: 2px solid var(--color-primary);
  padding: 12px 30px;
  border-radius: 30px;
  font-weight: 700;
  font-size: 0.85rem;
  letter-spacing: 1px;
  transition: background-color 0.2s, color 0.2s;
  display: inline-block;
}

.btn-view-all:hover {
  background-color: var(--color-primary);
  color: #ffffff;
}

/* 11. Customer Reviews & Video Brand Section */
.media-reviews-section {
  background-color: #fffcf7;
  padding: 60px 40px;
}

@media (max-width: 768px) {
  .media-reviews-section {
    padding: 32px 16px;
  }
}

.media-reviews-grid {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 50px;
}

.block-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.6rem;
  color: var(--color-primary);
  margin-bottom: 25px;
  letter-spacing: 1px;
  border-bottom: 1px dashed var(--color-secondary);
  padding-bottom: 12px;
  text-align: left;
}

.customer-cards-grid {
  display: flex;
  flex-direction: column;
  gap: 15px;
  max-height: 420px;
  overflow-y: auto;
  padding-right: 15px;
}

.customer-cards-grid::-webkit-scrollbar {
  width: 6px;
}

.customer-cards-grid::-webkit-scrollbar-thumb {
  background-color: var(--color-border);
  border-radius: 3px;
}

.customer-review-card {
  display: flex;
  align-items: center;
  gap: 20px;
  background-color: #ffffff;
  padding: 15px 20px;
  border-radius: 8px;
  box-shadow: var(--shadow-sm);
  border: 1px solid var(--color-border);
}

.avatar-fallback-reviewer {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background-color: var(--blush-bg);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.8rem;
  border: 2px solid var(--color-border);
}

.review-meta {
  display: flex;
  flex-direction: column;
  text-align: left;
}

.review-meta strong {
  font-size: 0.95rem;
  color: var(--color-text-primary);
}

.review-city {
  font-size: 0.8rem;
  color: var(--color-text-secondary);
}

.review-meta .stars {
  color: var(--color-secondary);
  font-size: 0.8rem;
  margin: 4px 0;
}

.review-product {
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--color-primary);
  background-color: var(--blush-bg);
  padding: 2px 8px;
  border-radius: 4px;
  display: inline-block;
  align-self: flex-start;
}

.btn-customer-photos {
  font-size: 0.85rem;
  font-weight: 700;
  color: var(--color-primary);
  border: none;
  background: none;
  border-bottom: 2px solid var(--color-secondary);
  padding-bottom: 3px;
  cursor: pointer;
}

.video-brand-block {
  display: flex;
  flex-direction: column;
}

.video-interactive-container {
  width: 100%;
  flex: 1;
  position: relative;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: var(--shadow-md);
  aspect-ratio: 16/9;
}

.video-thumbnail-wrapper {
  position: relative;
  width: 100%;
  height: 100%;
  cursor: pointer;
}

.video-cover-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.play-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(74, 14, 46, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background-color 0.2s;
}

.play-circle {
  width: 68px;
  height: 68px;
  border-radius: 50%;
  background-color: #ffffff;
  color: var(--color-primary);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: var(--shadow-lg);
  transition: transform 0.3s, background-color 0.3s, color 0.3s;
}

.play-icon-svg {
  fill: currentColor;
}

.video-thumbnail-wrapper:hover .play-overlay {
  background-color: rgba(74, 14, 46, 0.45);
}

.video-thumbnail-wrapper:hover .play-circle {
  transform: scale(1.1);
  background-color: var(--color-secondary);
  color: var(--color-primary);
}

.video-vertical-tabs {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  background-color: rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: space-around;
  padding: 10px 0;
  backdrop-filter: blur(5px);
}

.v-tab {
  font-size: 0.75rem;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.7);
  cursor: pointer;
  transition: color 0.2s;
}

.v-tab.active, .v-tab:hover {
  color: #f5e1a4;
}

.btn-watch-story {
  font-size: 0.85rem;
  font-weight: 700;
  color: var(--color-primary);
  border: none;
  background: none;
  border-bottom: 2px solid var(--color-secondary);
  padding-bottom: 3px;
  cursor: pointer;
}

/* 12. Complete Look / Trending Collections / WhatsApp Assistant */
.mix-match-section {
  background-color: #ffffff;
}

.mix-match-grid {
  display: grid;
  grid-template-columns: 1.2fr 1fr 1fr;
  gap: 40px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.look-card {
  background-color: var(--blush-bg);
  border-radius: 16px;
  padding: 25px;
  border: 1px dashed var(--color-secondary);
  box-shadow: var(--shadow-sm);
}

.look-product-showcase {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 25px;
}

.look-item-thumb {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 20%;
  cursor: pointer;
}

.look-item-thumb img {
  border-radius: 50%;
  aspect-ratio: 1/1;
  object-fit: cover;
  border: 2px solid #ffffff;
  box-shadow: var(--shadow-sm);
  transition: transform 0.2s, border-color 0.2s;
  width: 100%;
}

.look-item-thumb:hover img {
  transform: scale(1.1);
  border-color: var(--color-secondary);
}

.look-item-thumb span {
  font-size: 0.7rem;
  font-weight: 600;
  margin-top: 6px;
  color: var(--color-text-secondary);
}

.plus-sign {
  font-size: 1.2rem;
  font-weight: 600;
  color: var(--color-secondary);
}

.look-summary p {
  font-size: 0.85rem;
  color: var(--color-text-primary);
  margin-bottom: 15px;
  font-weight: 500;
}

.btn-shop-look {
  background-color: var(--color-primary);
  color: #ffffff;
  padding: 12px 25px;
  border-radius: 30px;
  font-size: 0.85rem;
  font-weight: 700;
  box-shadow: var(--shadow-sm);
  transition: background-color 0.2s, transform 0.2s;
  border: none;
  cursor: pointer;
}

.btn-shop-look:hover {
  background-color: var(--color-primary-hover);
  transform: translateY(-2px);
}

.trending-bubbles-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
  padding: 10px 0;
}

.bubble-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 80px;
  text-align: center;
  cursor: pointer;
}

.bubble-item img {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid var(--blush-bg);
  box-shadow: var(--shadow-sm);
  transition: transform 0.3s, border-color 0.3s;
}

.bubble-item span {
  font-size: 0.7rem;
  font-weight: 700;
  margin-top: 8px;
  color: var(--color-text-primary);
  line-height: 1.2;
}

.bubble-item:hover img {
  transform: rotate(10deg) scale(1.08);
  border-color: var(--color-secondary);
}

.btn-explore-collections {
  font-size: 0.85rem;
  font-weight: 700;
  color: var(--color-primary);
  border: none;
  background: none;
  border-bottom: 2px solid var(--color-secondary);
  padding-bottom: 3px;
  cursor: pointer;
}

.expert-chat-card {
  background-color: #ffffff;
  border-radius: 16px;
  box-shadow: var(--shadow-md);
  border: 1px solid var(--color-border);
  overflow: hidden;
  text-align: left;
}

.expert-header {
  background-color: var(--color-primary);
  color: #ffffff;
  padding: 20px;
  text-align: center;
}

.expert-header h4 {
  font-size: 0.95rem;
  font-weight: 700;
  letter-spacing: 0.5px;
  color: #f5e1a4;
  margin: 0;
}

.expert-header p {
  font-size: 0.75rem;
  opacity: 0.85;
  margin: 4px 0 0 0;
}

.expert-body {
  padding: 20px;
}

.chat-features {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 20px;
}

.chat-features li {
  font-size: 0.8rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 8px;
}

.check-icon {
  color: #25d366;
  font-weight: 700;
  display: flex;
  align-items: center;
}

.btn-whatsapp-chat {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  background-color: #25d366;
  color: #ffffff;
  padding: 12px;
  border-radius: 8px;
  font-size: 0.8rem;
  font-weight: 700;
  box-shadow: 0 4px 10px rgba(37, 211, 102, 0.2);
  transition: background-color 0.2s, transform 0.2s;
}

.btn-whatsapp-chat:hover {
  background-color: #20ba59;
  transform: translateY(-2px);
}

.expert-phone-mock {
  background-color: var(--blush-bg);
  padding: 15px;
  border-top: 1px solid var(--color-border);
}

.mock-screen {
  background-color: #efeae2;
  border-radius: 8px;
  padding: 10px;
  box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.05);
}

.mock-header {
  background-color: #075e54;
  color: #ffffff;
  font-size: 0.7rem;
  font-weight: 600;
  padding: 4px 8px;
  border-radius: 4px;
  display: flex;
  align-items: center;
  gap: 4px;
  margin-bottom: 10px;
}

.mock-chat-bubble {
  font-size: 0.75rem;
  padding: 6px 10px;
  border-radius: 6px;
  margin-bottom: 8px;
  max-width: 85%;
  line-height: 1.3;
}

.mock-chat-bubble.received {
  background-color: #ffffff;
  color: var(--color-text-primary);
  align-self: flex-start;
  text-align: left;
}

.mock-chat-bubble.sent {
  background-color: #dcf8c6;
  color: var(--color-text-primary);
  margin-left: auto;
  text-align: right;
}

/* 13. Follow Us & Become Insider Banner */
.social-insider-section {
  background-color: var(--blush-bg);
  padding: 60px 0;
}

@media (max-width: 768px) {
  .social-insider-section {
    padding: 32px 0;
  }
}

.social-title {
  text-align: center;
  font-family: 'Playfair Display', serif;
  font-size: 1.6rem;
  color: var(--color-primary);
  margin-bottom: 5px;
}

.social-handle {
  display: block;
  text-align: center;
  font-size: 0.9rem;
  color: var(--color-secondary);
  font-weight: 700;
  margin-top: -5px;
  margin-bottom: 30px;
  text-decoration: none;
  transition: opacity 0.2s;
}

.social-handle:hover {
  text-decoration: underline;
  opacity: 0.85;
}

.insta-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 15px;
  max-width: 1200px;
  margin: 0 auto 50px auto;
  padding: 0 20px;
}

.insta-item {
  position: relative;
  aspect-ratio: 1/1;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  cursor: pointer;
}

.insta-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.insta-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(74, 14, 46, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  color: #ffffff;
  font-size: 1.8rem;
  transition: opacity 0.2s;
}

.insta-item:hover img {
  transform: scale(1.08);
}

.insta-item:hover .insta-overlay {
  opacity: 1;
}

.insider-block {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

.insider-banner-card {
  background-color: var(--color-primary);
  border-radius: 16px;
  padding: 40px;
  color: #ffffff;
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  gap: 40px;
  align-items: center;
  border: 2px solid var(--color-secondary);
  box-shadow: var(--shadow-lg);
  text-align: left;
}

.insider-info h4 {
  font-family: 'Playfair Display', serif;
  font-size: 1.8rem;
  color: #f5e1a4;
  margin: 0 0 20px 0;
  letter-spacing: 1px;
}

.insider-perks {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 25px;
}

.perk {
  font-size: 0.9rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 10px;
}

.btn-insider-join {
  background-color: var(--color-secondary);
  color: var(--color-primary);
  padding: 14px 30px;
  border-radius: 30px;
  font-weight: 700;
  font-size: 0.85rem;
  letter-spacing: 1px;
  transition: background-color 0.2s, transform 0.2s;
  box-shadow: 0 4px 15px rgba(197, 160, 89, 0.3);
  border: none;
  cursor: pointer;
  align-self: flex-start;
  max-width: fit-content;
}

.btn-insider-join:hover {
  background-color: #ffffff;
  color: var(--color-primary);
  transform: translateY(-2px);
}

.whatsapp-club-box {
  background-color: #ffffff;
  color: var(--color-text-primary);
  border-radius: 8px;
  padding: 30px;
  text-align: center;
  box-shadow: var(--shadow-md);
  position: relative;
  border: 1px solid var(--color-border);
}

.badge-discount {
  position: absolute;
  top: -12px;
  left: 50%;
  transform: translateX(-50%);
  background-color: #e21b5a;
  color: #ffffff;
  font-size: 0.75rem;
  font-weight: 800;
  padding: 4px 14px;
  border-radius: 20px;
  box-shadow: 0 2px 6px rgba(226, 27, 90, 0.3);
}

.whatsapp-club-box h5 {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-primary);
  margin-top: 5px;
  margin-bottom: 10px;
}

.whatsapp-club-box p {
  font-size: 0.8rem;
  color: var(--color-text-secondary);
  margin-bottom: 20px;
}

.whatsapp-club-form {
  display: flex;
  gap: 8px;
  margin-bottom: 12px;
}

.club-input {
  flex: 1;
  padding: 10px 15px;
  border: 1px solid var(--color-border);
  border-radius: 4px;
  font-size: 0.85rem;
  outline: none;
}

.club-submit-btn {
  background-color: var(--color-primary);
  color: #ffffff;
  padding: 10px 20px;
  font-size: 0.8rem;
  font-weight: 700;
  border-radius: 4px;
  transition: background-color 0.2s;
  border: none;
  cursor: pointer;
}

.club-submit-btn:hover {
  background-color: var(--color-primary-hover);
}

.privacy-note {
  font-size: 0.7rem;
  color: var(--color-text-secondary);
}

/* 15. Sizing & FAQs Accordions */
.faq-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 0 var(--spacing-md);
}

.accordion-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 30px;
}

.accordion-item {
  background-color: #ffffff;
  border: 1px solid var(--color-border);
  border-radius: 8px;
  overflow: hidden;
  box-shadow: var(--shadow-sm);
}

.accordion-header {
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 25px;
  background-color: #ffffff;
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--color-primary);
  text-align: left;
  transition: background-color 0.2s;
  border: none;
  cursor: pointer;
}

.accordion-header:hover {
  background-color: var(--blush-bg);
}

.icon-toggle {
  font-size: 0.9rem;
  color: var(--color-secondary);
  display: flex;
  align-items: center;
}

.accordion-body {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.3s ease-out;
  background-color: #ffffff;
}

.accordion-body p {
  padding: 18px 25px;
  font-size: 0.85rem;
  color: var(--color-text-secondary);
  line-height: 1.5;
  margin: 0;
  text-align: left;
}

.accordion-item.active .accordion-body {
  max-height: 200px;
  border-top: 1px solid var(--color-border);
}

.btn-faq-all {
  background-color: transparent;
  color: var(--color-primary);
  border: 2px solid var(--color-primary);
  padding: 10px 25px;
  border-radius: 30px;
  font-size: 0.8rem;
  font-weight: 700;
  transition: background-color 0.2s, color 0.2s;
  cursor: pointer;
}

.btn-faq-all:hover {
  background-color: var(--color-primary);
  color: #ffffff;
}

/* Modals */
.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.6);
  z-index: 10001;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s, visibility 0.3s;
}

.modal.active {
  opacity: 1;
  visibility: visible;
}

.modal-content {
  background-color: #ffffff;
  width: 90%;
  max-width: 550px;
  border-radius: 16px;
  box-shadow: var(--shadow-lg);
  padding: 30px;
  position: relative;
  transform: translateY(20px);
  transition: transform 0.3s;
}

.modal.active .modal-content {
  transform: translateY(0);
}

.modal-close {
  position: absolute;
  top: 15px;
  right: 15px;
  font-size: 1.3rem;
  color: var(--color-text-secondary);
  background: none;
  border: none;
  cursor: pointer;
}

.modal-header h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  color: var(--color-primary);
  margin-bottom: 15px;
  border-bottom: 1px solid var(--color-border);
  padding-bottom: 10px;
  margin-top: 0;
  text-align: left;
}

.modal-body p {
  font-size: 0.9rem;
  color: var(--color-text-secondary);
  margin-bottom: 15px;
  line-height: 1.5;
  text-align: left;
}

.video-modal-content {
  max-width: 800px;
  padding: 10px;
  background-color: #000000;
}

.video-aspect-wrapper {
  position: relative;
  width: 100%;
  padding-top: 56.25%;
}

.mock-video-player {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #1a1a1a;
}

.mock-video-inner {
  display: flex;
  flex-direction: column;
  align-items: center;
  color: #ffffff;
  gap: 15px;
}

.play-icon-pulse {
  color: var(--color-secondary);
  animation: pulse-icon-anim 1.5s infinite;
}

@keyframes pulse-icon-anim {
  0% { transform: scale(1); opacity: 0.8; }
  50% { transform: scale(1.1); opacity: 1; }
  100% { transform: scale(1); opacity: 0.8; }
}

/* ==========================================================================
   Responsive Breakpoints
   ========================================================================== */
@media (max-width: 1024px) {
  .hero-grid {
    grid-template-columns: 1fr;
    gap: 30px;
    min-height: auto;
    padding-bottom: 40px;
  }
  
  .hero-images-wrapper {
    order: 1;
    padding: 20px;
  }
  
  .hero-content {
    order: 2;
    padding: 0 20px;
    text-align: center;
  }
  
  .hero-desc {
    margin-left: auto;
    margin-right: auto;
  }
  
  .hero-trust-badges {
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
  }
  
  .occasion-grid {
    grid-template-columns: repeat(3, 1fr);
  }
  
  .occasion-card {
    aspect-ratio: 3/4 !important;
  }
  
  .story-grid {
    grid-template-columns: 1fr;
    gap: 30px;
  }
  
  .story-image-block {
    order: 1;
  }
  
  .story-content-block {
    order: 2;
    text-align: center;
  }
  
  .story-stats-block {
    order: 3;
    max-width: 500px;
    margin: 0 auto;
    width: 100%;
  }
  
  .values-grid {
    grid-template-columns: repeat(3, 1fr);
  }
  
  .dark-stats-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
  }
  
  .products-grid {
    padding: 10px 15px;
  }
  
  .media-reviews-grid {
    grid-template-columns: 1fr;
  }
  
  .mix-match-grid {
    grid-template-columns: 1fr;
  }
  
  .insta-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .insider-banner-card {
    grid-template-columns: 1fr;
    text-align: center !important;
    padding: 30px 16px !important;
  }

  .insider-info {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    text-align: center !important;
  }

  .insider-perks {
    align-items: center !important;
    text-align: center !important;
    width: 100% !important;
  }

  .perk {
    justify-content: center !important;
    text-align: center !important;
  }

  .btn-insider-join {
    align-self: center !important;
  }
}

@media (max-width: 768px) {
  .hero-title {
    font-size: 2.2rem;
  }
  
  .hero-main-card {
    width: 180px !important;
    height: 270px !important;
    margin: 0 !important;
    position: relative !important;
    left: 10px !important;
    right: auto !important;
    bottom: auto !important;
    transform: rotate(-3deg) !important;
    border-radius: 80px 80px 8px 8px !important;
    border: 4px solid #ffffff !important;
    z-index: 2 !important;
  }
  
  .hero-sub-card {
    width: 180px !important;
    height: 270px !important;
    margin: 0 !important;
    position: absolute !important;
    left: 130px !important;
    bottom: 20px !important;
    right: auto !important;
    transform: rotate(4deg) !important;
    border-radius: 80px 80px 8px 8px !important;
    border: 4px solid #ffffff !important;
    z-index: 1 !important;
  }

  .hero-images-wrapper {
    position: relative !important;
    width: 100% !important;
    max-width: 320px !important;
    margin: 0 auto !important;
    padding: 20px 0 !important;
    display: block !important;
  }

  .carousel-control {
    top: 50%;
    transform: translateY(-50%);
  }

  .carousel-control.prev {
    left: 12px;
  }

  .carousel-control.next {
    right: 12px;
  }
  
  .hero-trust-badges {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 12px 10px;
    margin-top: 25px;
    padding-top: 15px;
  }

  .trust-badge {
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .badge-icon {
    width: 30px;
    height: 30px;
    margin-bottom: 0;
    font-size: 0.8rem;
    flex-shrink: 0;
  }

  .trust-badge span {
    font-size: 0.65rem;
    text-align: left;
  }

  .ticker-metrics {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px 16px;
    font-size: 0.8rem;
  }

  .metric-item {
    padding: 0 4px;
    font-size: 0.8rem;
    gap: 5px;
  }

  .metric-divider {
    display: none;
  }
  
  .occasion-grid {
    grid-template-columns: repeat(3, 1fr);
  }

  .occasion-card {
    aspect-ratio: 3/4 !important;
  }
  
  .values-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .dark-stats-grid {
    grid-template-columns: repeat(2, 1fr);
    justify-items: center;
    gap: 20px 15px;
  }

  .dark-stat-item {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 12px;
  }

  .dark-stat-item h3,
  .dark-stat-item p {
    text-align: center !important;
  }

  .dark-stat-icon {
    margin-bottom: 8px;
  }
  
  .whatsapp-club-form {
    flex-direction: column;
  }
}

@media (max-width: 480px) {
  .hero-content {
    padding: 0 16px 24px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .hero-tag {
    align-self: center;
  }

  .btn-shop-now {
    align-self: center;
  }

  .hero-rating-badge {
    justify-content: center !important;
  }

  .dark-stats-grid {
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 20px 10px;
  }

  .dark-stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 8px;
    padding: 12px 10px;
  }

  .dark-stat-icon {
    font-size: 2.6rem;
    margin-bottom: 4px;
  }

  .dark-stat-item h3 {
    font-size: 1.4rem;
    margin: 0;
    line-height: 1.1;
    text-align: center !important;
  }

  .dark-stat-item p {
    font-size: 0.85rem;
    margin: 0;
    color: var(--blush-bg);
    opacity: 0.95;
    text-align: center !important;
  }

  .hero-title {
    font-size: 1.85rem;
  }

  .hero-desc {
    font-size: 0.95rem;
    max-width: 100%;
  }

  .hero-trust-badges {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 12px 8px;
    margin-top: 20px;
    padding-top: 15px;
  }

  .trust-badge {
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }

  .badge-icon {
    width: 26px;
    height: 26px;
    margin-bottom: 0;
    font-size: 0.75rem;
    flex-shrink: 0;
  }

  .trust-badge span {
    font-size: 0.62rem;
    text-align: left;
  }

  .ticker-metrics {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px 12px;
    font-size: 0.75rem;
    margin-bottom: 0;
  }

  .metric-item {
    padding: 0 2px;
    font-size: 0.75rem;
    gap: 4px;
  }

  .metric-divider {
    display: none;
  }

  .hero-main-card {
    width: 160px !important;
    height: 240px !important;
    border-radius: 70px 70px 8px 8px !important;
    border: 3px solid #ffffff !important;
  }

  .hero-sub-card {
    width: 160px !important;
    height: 240px !important;
    left: 110px !important;
    bottom: 15px !important;
    border-radius: 70px 70px 8px 8px !important;
    border: 3px solid #ffffff !important;
  }

  .hero-images-wrapper {
    max-width: 320px !important;
  }

  .occasion-grid {
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    padding: 0 8px;
  }

  .occasion-card {
    aspect-ratio: 3/4 !important;
  }

  .occasion-content-overlay {
    padding: 16px 4px 8px 4px !important;
    border-top-left-radius: 50% 12px;
    border-top-right-radius: 50% 12px;
  }

  .occasion-icon-badge {
    width: 32px !important;
    height: 32px !important;
  }

  .occasion-icon-badge svg {
    width: 12px !important;
    height: 12px !important;
  }

  .occasion-title {
    font-size: 0.8rem !important;
    line-height: 1.25 !important;
  }

  .occasion-desc,
  .decor-divider {
    display: none !important;
  }

  .values-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 10px 8px;
    padding: 0 var(--spacing-sm);
  }

  .value-item {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 8px;
    padding: 6px 10px;
    background-color: var(--blush-bg);
    border-radius: 40px;
    border: 1px solid var(--color-border);
  }

  .value-icon {
    width: 28px !important;
    height: 28px !important;
    font-size: 0.95rem !important;
    margin: 0 !important;
    flex-shrink: 0;
    background-color: #ffffff !important;
  }

  .value-item h4 {
    font-size: 0.72rem !important;
    margin-bottom: 0 !important;
    text-align: left;
    color: var(--color-text-primary);
  }

  .value-item p {
    display: none !important;
  }

  .live-activity-container {
    padding: 12px 10px;
  }

  .live-marquee-wrapper {
    max-width: 100%;
  }
}

/* ==========================================================================
   Storefront Reels Styles
   ========================================================================== */
.reels-container-wrapper {
  max-width: 1200px;
  margin: 0 auto 50px auto;
  padding: 0 20px;
  overflow: hidden;
}

.reels-scroll-row {
  display: flex;
  gap: 20px;
  overflow-x: auto;
  padding-bottom: 15px;
  scroll-behavior: smooth;
  scrollbar-width: thin;
  scrollbar-color: var(--color-primary) transparent;
}

.reels-scroll-row::-webkit-scrollbar {
  height: 6px;
}
.reels-scroll-row::-webkit-scrollbar-track {
  background: transparent;
}
.reels-scroll-row::-webkit-scrollbar-thumb {
  background-color: rgba(74, 14, 46, 0.3);
  border-radius: 10px;
}
.reels-scroll-row::-webkit-scrollbar-thumb:hover {
  background-color: var(--color-primary);
}

.reel-card {
  flex: 0 0 calc(25% - 15px); /* 4 reels side-by-side on desktop */
  min-width: 220px;
  aspect-ratio: 9/16;
  position: relative;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: var(--shadow-md);
  cursor: pointer;
  background-color: #000;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

@media (max-width: 1024px) {
  .reel-card {
    flex: 0 0 calc(33.333% - 14px); /* 3 reels on tablet */
    min-width: 200px;
  }
}

@media (max-width: 768px) {
  .reel-card {
    flex: 0 0 calc(55% - 10px); /* 1.8 reels visible on mobile */
    min-width: 160px;
  }
  .reels-container-wrapper {
    padding: 0 10px;
  }
}

.reel-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 20px rgba(74, 14, 46, 0.15);
}

.reel-video-wrapper {
  width: 100%;
  height: 100%;
  position: relative;
}

.reel-video-element,
.reel-youtube-element {
  width: 100%;
  height: 100%;
  object-fit: cover;
  pointer-events: none;
}

.reel-card-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.1) 50%, rgba(0, 0, 0, 0.2) 100%);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 12px;
  box-sizing: border-box;
  opacity: 0.9;
  transition: opacity 0.3s ease;
}

.reel-card:hover .reel-card-overlay {
  opacity: 1;
}

.reel-icon-badge {
  align-self: flex-end;
  background: rgba(74, 14, 46, 0.85);
  color: #fff;
  border-radius: 50%;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(255, 255, 255, 0.2);
  font-size: 0.8rem;
  box-shadow: var(--shadow-sm);
}

.reel-caption-overlay {
  color: #ffffff;
  font-size: 0.8rem;
  font-weight: 500;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.6);
}

.full-modal-video {
  box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}

.reel-volume-btn:hover {
  transform: scale(1.1);
  background: var(--color-primary) !important;
  border-color: var(--color-secondary) !important;
}

/* Full-Width / Full-Screen Viewport Layout Overrides */
.storefront-home {
  width: 100% !important;
  max-width: 100% !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow-x: hidden;
}

/* Override all centered grid boxes to spread full-screen */
.storefront-home .hero-grid,
.storefront-home .story-grid,
.storefront-home .values-grid,
.storefront-home .dark-stats-grid,
.storefront-home .best-sellers-carousel-wrapper,
.storefront-home .media-reviews-grid,
.storefront-home .mix-match-grid,
.storefront-home .social-insider-section .container,
.storefront-home .newsletter .container,
.storefront-home .faq-container,
.storefront-home .reels-container-wrapper,
.storefront-home .occasion-grid {
  max-width: 100% !important;
  width: 100% !important;
  margin-left: 0 !important;
  margin-right: 0 !important;
  padding-left: 5% !important;
  padding-right: 5% !important;
}

/* Ensure subcomponents like hero wrap appropriately under full width */
@media (min-width: 1025px) {
  .storefront-home .hero-grid {
    grid-template-columns: 2fr 3fr;
    padding-top: var(--spacing-lg) !important;
    padding-bottom: var(--spacing-lg) !important;
  }
}

/* Allow reels to spread out nicely */
.storefront-home .reels-grid {
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)) !important;
}

/* Adapt grids for mobile full width */
@media (max-width: 768px) {
  .storefront-home .hero-grid,
  .storefront-home .story-grid,
  .storefront-home .values-grid,
  .storefront-home .dark-stats-grid,
  .storefront-home .best-sellers-carousel-wrapper,
  .storefront-home .media-reviews-grid,
  .storefront-home .mix-match-grid,
  .storefront-home .social-insider-section .container,
  .storefront-home .newsletter .container,
  .storefront-home .faq-container,
  .storefront-home .reels-container-wrapper,
  .storefront-home .occasion-grid,
  .storefront-home .products-carousel-scroll {
    padding-left: 16px !important;
    padding-right: 16px !important;
  }
}

/* ====================================================
   FESTIVAL MODE - LUXURY ETHNIC TOUCHPOINTS
   ==================================================== */

/* Section 1: Hero Section Festive Layering */
.hero-section--festive {
  position: relative;
  overflow: hidden;
  transition: background-image 0.5s ease-in-out;
}

.festive-hero-overlay {
  position: absolute;
  inset: 0;
  background-color: #2D0A16; /* Deep Maroon tint */
  pointer-events: none;
  z-index: 1;
}

/* Hanging Toran Garland along top edge */
.festive-hero-toran {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  z-index: 15;
  pointer-events: none;
}

.toran-gold-bar {
  height: 4px;
  background: linear-gradient(90deg, #B8860B 0%, #D4AF37 25%, #F7E7A9 50%, #D4AF37 75%, #B8860B 100%);
  box-shadow: 0 2px 8px rgba(212, 175, 55, 0.4);
}

.toran-garland-mesh {
  height: 16px;
  background-image: 
    radial-gradient(circle at 10px 0, #D4AF37 5px, transparent 6px),
    radial-gradient(circle at 30px 0, #6E1F3A 6px, transparent 7px);
  background-size: 40px 18px;
  opacity: 0.95;
}

/* Festive Floating Brass Diya Lamp (Interactive Hero Visual Enhancement) */
.festive-hero-diya-wrapper {
  position: absolute;
  top: 24px;
  left: 28px;
  z-index: 25;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  align-items: center;
  user-select: none;
  touch-action: manipulation;
  outline: none;
}

.festive-hero-diya-wrapper:focus-visible {
  outline: 2px solid #C8A15A;
  border-radius: 50%;
}

.hero-diya-container {
  position: relative;
  width: 58px;
  height: 58px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  animation: heroDiyaFloat 4.2s ease-in-out infinite;
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.festive-hero-diya-wrapper:hover .hero-diya-container {
  transform: scale(1.12) translateY(-4px);
}

.hero-diya-halo {
  position: absolute;
  inset: -10px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(200, 161, 90, 0.45) 0%, rgba(200, 161, 90, 0) 70%);
  animation: pulseGlow 2.5s ease-in-out infinite;
  pointer-events: none;
}

.hero-diya-svg {
  width: 100%;
  height: 100%;
  filter: drop-shadow(0 4px 12px rgba(200, 161, 90, 0.45));
}

.hero-flame-path {
  animation: flameFlicker 1.8s ease-in-out infinite alternate;
  transform-origin: 24px 29px;
}

.hero-flame-aura {
  animation: pulseGlow 2s ease-in-out infinite;
  transform-origin: 24px 18px;
}

.hero-diya-sparkles {
  position: absolute;
  top: -8px;
  right: -6px;
  pointer-events: none;
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.sparkle-dot {
  font-size: 0.72rem;
  color: #C8A15A;
  animation: sparkleDrift 2.2s ease-in-out infinite alternate;
}
.sparkle-dot--2 {
  animation-delay: 1.1s;
  font-size: 0.8rem;
}

.hero-diya-badge {
  position: absolute;
  bottom: -16px;
  background: #FCFAF7;
  border: 1px solid #C8A15A;
  color: #6E1F3A;
  font-family: 'Poppins', sans-serif;
  font-size: 0.62rem;
  font-weight: 700;
  letter-spacing: 0.5px;
  padding: 1px 7px;
  border-radius: 12px;
  white-space: nowrap;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
  pointer-events: none;
}

@keyframes heroDiyaFloat {
  0%, 100% {
    transform: translateY(0) rotate(0deg);
  }
  50% {
    transform: translateY(-8px) rotate(1.5deg);
  }
}

@keyframes sparkleDrift {
  0% { transform: translateY(0) scale(0.85); opacity: 0.6; }
  100% { transform: translateY(-4px) scale(1.15); opacity: 1; }
}

@media (prefers-reduced-motion: reduce) {
  .hero-diya-container {
    animation: none !important;
  }
  .hero-flame-path, .hero-flame-aura, .sparkle-dot {
    animation: none !important;
  }
}

@media (max-width: 768px) {
  .festive-hero-diya-wrapper {
    top: 12px;
    left: 14px;
  }
  .hero-diya-container {
    width: 44px;
    height: 44px;
  }
  .hero-diya-badge {
    display: none;
  }
}

/* Floating Brass Diyas in Negative Flanks */
.festive-floating-diya {
  position: absolute;
  z-index: 15;
  pointer-events: none;
  user-select: none;
}

.festive-diya--left {
  top: 18px;
  left: 20px;
  animation: diyaFloatingMotion 4.2s ease-in-out infinite alternate;
}

.festive-diya--right {
  bottom: 24px;
  right: 24px;
  animation: diyaFloatingMotion 3.8s ease-in-out 1.5s infinite alternate;
}

.diya-glow-symbol {
  font-size: 1.8rem;
  display: block;
}

@keyframes diyaFloatingMotion {
  0% {
    transform: translateY(0) rotate(0deg);
  }
  100% {
    transform: translateY(-9px) rotate(2deg);
  }
}

.flame-glow {
  animation: diyaFlickerFlame 2s ease-in-out infinite;
}

@keyframes diyaFlickerFlame {
  0%, 100% {
    filter: drop-shadow(0 0 5px rgba(245, 158, 11, 0.75));
    opacity: 0.92;
  }
  50% {
    filter: drop-shadow(0 0 12px rgba(245, 158, 11, 1));
    opacity: 1;
    transform: scale(1.05);
  }
}

/* Section 2: Section Header Festive Motif */
.section-header--festive .section-tag {
  color: #B8860B !important;
  font-weight: 700 !important;
  letter-spacing: 0.15em !important;
}

.section-header--festive .header-line .line {
  background: linear-gradient(90deg, transparent 0%, #D4AF37 50%, transparent 100%) !important;
  height: 1.5px !important;
}

.section-header--festive .festive-motif {
  font-size: 1.1rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0 4px;
}

/* Section 3: Product Card Festive Discount Badge */
.festive-discount-tag {
  font-weight: 700 !important;
  letter-spacing: 0.04em !important;
  border-radius: 6px !important;
  transition: all 0.25s ease !important;
}

.festive-badge--maroon_gold {
  background: linear-gradient(135deg, #6E1F3A 0%, #4A1224 100%) !important;
  color: #F7E7A9 !important;
  border: 1px solid #D4AF37 !important;
  box-shadow: 0 4px 10px rgba(110, 31, 58, 0.3) !important;
}

.festive-badge--gold_maroon {
  background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%) !important;
  color: #4A1224 !important;
  border: 1px solid #FFE58F !important;
  box-shadow: 0 4px 10px rgba(212, 175, 55, 0.35) !important;
}

.festive-badge--emerald_gold {
  background: linear-gradient(135deg, #065F46 0%, #064E3B 100%) !important;
  color: #F7E7A9 !important;
  border: 1px solid #34D399 !important;
  box-shadow: 0 4px 10px rgba(6, 95, 70, 0.35) !important;
}

.festive-badge--crimson_gold {
  background: linear-gradient(135deg, #9F1239 0%, #4C0519 100%) !important;
  color: #FEE2E2 !important;
  border: 1px solid #F43F5E !important;
  box-shadow: 0 4px 10px rgba(159, 18, 57, 0.35) !important;
}

.product-card--festive:hover {
  border-color: rgba(212, 175, 55, 0.4);
}

@media (max-width: 768px) {
  .festive-floating-diya {
    display: none; /* Keep mobile view clean and uncluttered */
  }
  .toran-garland-mesh {
    height: 10px;
    background-size: 24px 12px;
  }
}
</style>
