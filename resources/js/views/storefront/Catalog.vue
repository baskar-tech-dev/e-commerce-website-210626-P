<template>
  <div class="catalog-layout">
    <!-- Mobile Sticky Filter & Sort Bar -->
    <div class="mobile-filter-bar mobile-only">
      <button @click="showMobileFiltersSheet = true" class="filter-bar-btn">
        <Sliders :size="16" />
        <span>Filter</span>
      </button>
      <div class="filter-bar-divider"></div>
      <button @click="showMobileSortSheet = true" class="filter-bar-btn">
        <ArrowUpDown :size="16" />
        <span>Sort</span>
      </button>
      <div class="filter-bar-divider"></div>
      <button @click="openMobileCategoriesSheet" class="filter-bar-btn">
        <FolderOpen :size="16" />
        <span>Categories</span>
      </button>
    </div>

    <div class="catalog-container">
      <!-- Desktop Sidebar: Filters -->
      <aside class="desktop-sidebar desktop-only glass-panel">
        <div class="sidebar-header">
          <h3 class="sidebar-title">Filters</h3>
          <button @click="resetFilters" class="clear-filters-btn">Clear All</button>
        </div>

        <!-- Keyword Search -->
        <div class="filter-card">
          <h4 class="filter-card-title">Keyword Search</h4>
          <div class="search-input-wrapper">
            <input 
              type="text" 
              v-model="filters.search" 
              @input="debounceSearch"
              placeholder="Search blouses, sarees..." 
              class="form-input search-field" 
            />
            <Search :size="16" class="search-field-icon" />
          </div>
        </div>

        <!-- Collapsible Filter Sections -->
        <!-- Category Section -->
        <div class="filter-card">
          <div class="filter-card-header" @click="toggleSection('category')">
            <span class="filter-section-name">Category</span>
            <ChevronUp v-if="openSections.category" :size="16" />
            <ChevronDown v-else :size="16" />
          </div>
          <div v-show="openSections.category" class="filter-card-body">
            <div class="filter-options-list">
              <!-- All Products Option -->
              <label class="custom-radio-option">
                <input type="radio" value="" v-model="filters.category_id" @change="fetchProducts(1)" />
                <span class="radio-indicator"></span>
                <span class="option-label">All Products</span>
              </label>

              <label class="custom-radio-option" v-for="cat in categories" :key="cat.id">
                <input type="radio" :value="cat.id" v-model="filters.category_id" @change="fetchProducts(1)" />
                <span class="radio-indicator"></span>
                <span class="option-label">{{ cat.name }}</span>
              </label>
            </div>
          </div>
        </div>


        <!-- Price Range Section -->
        <div class="filter-card">
          <div class="filter-card-header" @click="toggleSection('price')">
            <span class="filter-section-name">Price Range</span>
            <ChevronUp v-if="openSections.price" :size="16" />
            <ChevronDown v-else :size="16" />
          </div>
          <div v-show="openSections.price" class="filter-card-body">
            <div class="price-range-wrapper">
              <div class="price-range-labels">
                <span class="price-label-val">₹{{ filters.min_price.toLocaleString() }}</span>
                <span class="price-label-val">₹{{ filters.max_price.toLocaleString() }}</span>
              </div>
              <div class="dual-range-track-wrapper">
                <div class="range-track-bg"></div>
                <div class="range-track-fill" :style="rangeTrackStyle"></div>
                <input
                  type="range"
                  class="dual-range-input range-min"
                  :min="PRICE_MIN" :max="PRICE_MAX" step="100"
                  :value="filters.min_price"
                  @input="onMinRangeInput"
                  @change="fetchProducts(1)"
                />
                <input
                  type="range"
                  class="dual-range-input range-max"
                  :min="PRICE_MIN" :max="PRICE_MAX" step="100"
                  :value="filters.max_price"
                  @input="onMaxRangeInput"
                  @change="fetchProducts(1)"
                />
              </div>
              <div class="price-range-limits">
                <span>₹{{ PRICE_MIN.toLocaleString() }}</span>
                <span>₹{{ PRICE_MAX.toLocaleString() }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Size Section (Mock) -->
        <div class="filter-card">
          <div class="filter-card-header" @click="toggleSection('size')">
            <span class="filter-section-name">Size</span>
            <ChevronUp v-if="openSections.size" :size="16" />
            <ChevronDown v-else :size="16" />
          </div>
          <div v-show="openSections.size" class="filter-card-body">
            <div class="size-pill-grid">
              <span 
                v-for="s in ['XS', 'S', 'M', 'L', 'XL', 'XXL']" 
                :key="s" 
                class="size-pill" 
                :class="{ active: mockFilters.size === s }" 
                @click="toggleMockSize(s)"
              >
                {{ s }}
              </span>
            </div>
          </div>
        </div>

        <!-- Color Section (Mock) -->
        <div class="filter-card">
          <div class="filter-card-header" @click="toggleSection('color')">
            <span class="filter-section-name">Color</span>
            <ChevronUp v-if="openSections.color" :size="16" />
            <ChevronDown v-else :size="16" />
          </div>
          <div v-show="openSections.color" class="filter-card-body">
            <div class="color-dot-grid">
              <span 
                v-for="c in ['Maroon', 'Gold', 'Charcoal', 'Emerald', 'Cream', 'Plum']" 
                :key="c" 
                class="color-dot-wrap" 
                :class="{ active: mockFilters.color === c }" 
                @click="toggleMockColor(c)"
                :title="c"
              >
                <span class="color-dot" :style="{ backgroundColor: getColorCode(c) }"></span>
              </span>
            </div>
          </div>
        </div>

        <!-- Availability Section -->
        <div class="filter-card">
          <div class="filter-card-header" @click="toggleSection('availability')">
            <span class="filter-section-name">Availability</span>
            <ChevronUp v-if="openSections.availability" :size="16" />
            <ChevronDown v-else :size="16" />
          </div>
          <div v-show="openSections.availability" class="filter-card-body">
            <label class="custom-checkbox-option">
              <input type="checkbox" v-model="filters.in_stock_only" @change="fetchProducts(1)" />
              <span class="checkbox-indicator"></span>
              <span class="option-label">In Stock Only</span>
            </label>
          </div>
        </div>
      </aside>

      <!-- Main Content: Catalog Grid -->
      <div class="catalog-main-content">
        <BundleOfferCampaignBanner
          v-if="activeBundleBanner"
          :offer="activeBundleBanner"
        />
        <!-- Subcategories Carousel -->
        <div id="subcategories-section" v-if="selectedCategoryWithChildren" class="subcategories-carousel-container">
          <h3 class="section-title-premium">Shop by Subcategory</h3>
          <div class="subcategories-scroll">
            <!-- Children Options -->
            <div 
              v-for="sub in selectedCategoryWithChildren.children" 
              :key="sub.id"
              @click="selectSubcategory(sub.id)"
              class="subcategory-bubble-item"
              :class="{ active: filters.category_id == sub.id }"
              :title="sub.name"
            >
              <div 
                class="bubble-image-wrap"
                :class="{ active: filters.category_id == sub.id }"
              >
                <img 
                  :src="sub.image || '/asset/product-placeholder.jpg'" 
                  class="bubble-image" 
                  :alt="sub.name"
                  @error="$event.target.src = '/asset/product-placeholder.jpg'"
                />
              </div>
              <div class="bubble-label-viewport">
                <div class="bubble-label-track">
                  <span class="bubble-label" :class="{ active: filters.category_id == sub.id }">{{ sub.name }}</span>
                  <span class="bubble-label" :class="{ active: filters.category_id == sub.id }" aria-hidden="true">{{ sub.name }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>



        <!-- Products List Header Controls -->
        <div class="catalog-grid-header">
          <span class="products-count-label">
            Showing <strong>{{ totalProducts }}</strong> premium styles
          </span>

          <!-- Sort Dropdown (Desktop Only) -->
          <div class="sort-dropdown-desktop desktop-only">
            <span class="sort-label-text">Sort By:</span>
            <select v-model="filters.sort_by" @change="fetchProducts(1)" class="form-input compact-select">
              <option v-for="opt in sortOptions" :key="opt.value" :value="opt.value">
                {{ opt.label }}
              </option>
            </select>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="skeleton-grid-container">
          <div v-for="i in 8" :key="i" class="skeleton-card">
            <div class="skeleton-image"></div>
            <div class="skeleton-text line-1"></div>
            <div class="skeleton-text line-2"></div>
            <div class="skeleton-text line-3"></div>
          </div>
        </div>

        <!-- Grid -->
        <div v-else>
          <div class="products-grid-redesign">
            <div 
              v-for="product in products" 
              :key="product.id" 
              class="premium-product-card"
              :class="{ 'card-sold-out': isProductSoldOut(product) }"
              @click="routeToProduct(product.uuid)"
            >
              <!-- Card Top Section (Images & Badges) -->
              <div class="card-image-wrap" :class="{ 'image-sold-out': isProductSoldOut(product) }">
                <img 
                  v-protect-image
                  :src="getPrimaryImage(product)" 
                  class="card-image" 
                  alt="product cover" 
                  loading="lazy"
                />

                <!-- Badges -->
                <div class="card-badge-top-left badge-sold-out" v-if="isProductSoldOut(product)">
                  SOLD OUT
                </div>
                <div class="card-badge-top-left badge-low-stock" v-else-if="isProductLowStock(product)">
                  ⚡ ONLY FEW LEFT
                </div>
                <div class="card-badge-top-left badge-custom" v-else-if="product.badge">
                  {{ product.badge }}
                </div>
                <div 
                  class="card-badge-top-left" 
                  :class="{ 
                    'festive-card-badge': festivalStore.isProductBadgeFestive,
                    [`festive-badge--${festivalStore.productBadgeStyle || 'maroon_gold'}`]: festivalStore.isProductBadgeFestive 
                  }" 
                  v-else-if="getProductDiscount(product)"
                >
                  <span v-if="festivalStore.isProductBadgeFestive && festivalStore.productBadgeIcon && festivalStore.productBadgeIcon !== 'none'">{{ festivalStore.productBadgeIcon }} </span>
                  <span v-if="festivalStore.isProductBadgeFestive && festivalStore.productBadgePrefix">{{ festivalStore.productBadgePrefix.trim() }} </span>
                  {{ getProductDiscount(product) }}% OFF
                </div>
                <div class="card-badge-top-left best-seller" v-else-if="product.avg_rating >= 4.5 || product.is_bestseller">
                  Best Seller
                </div>
                <div class="card-badge-top-left badge-featured" v-else-if="product.is_featured">
                  Featured
                </div>

                <!-- Sold Out Center Overlay Ribbon -->
                <div v-if="isProductSoldOut(product)" class="card-sold-out-overlay">
                  <span class="sold-out-pill-badge">SOLD OUT</span>
                </div>

                <!-- Wishlist Heart Trigger -->
                <button 
                  class="card-wishlist-btn" 
                  @click.stop="toggleWishlist(product)"
                  :aria-label="isInWishlist(product.id) ? 'Remove from wishlist' : 'Add to wishlist'"
                >
                  <Heart :size="18" :class="{ filled: isInWishlist(product.id) }" />
                </button>

                <!-- Actions Overlay Panel (Desktop Only) -->
                <div class="desktop-hover-overlay desktop-only" @click.stop>
                  <template v-if="!isProductSoldOut(product)">
                    <span class="overlay-sizes-title">SELECT SIZE</span>
                    <div class="overlay-sizes-row">
                      <button 
                        v-for="v in product.variants.filter(v => v.stock_quantity > 0)" 
                        :key="v.id"
                        class="overlay-size-btn"
                        @click="addVariantToCart(product, v)"
                        :title="`Add ${v.size || 'OS'} to Cart`"
                      >
                        {{ v.size || 'OS' }}
                      </button>
                    </div>
                  </template>
                  <template v-else>
                    <div class="overlay-sold-out-banner">
                      <span>TEMPORARILY OUT OF STOCK</span>
                    </div>
                  </template>
                </div>
              </div>
              
              <!-- Card Details Section -->
              <div class="card-details-wrap">
                <h4 class="card-product-title">{{ product.name }}</h4>

                <!-- Product Rating Badge -->
                <div class="card-rating-badge" style="display: flex; align-items: center; gap: 4px; font-size: 0.8rem; margin: 3px 0;">
                  <template v-if="product.total_reviews > 0">
                    <span style="color: #B68D40; font-weight: bold;">★</span>
                    <span style="font-weight: 700; color: #4A423A;">{{ Number(product.avg_rating || 0).toFixed(1) }}</span>
                    <span style="color: #7A726A;">({{ product.total_reviews }})</span>
                  </template>
                  <template v-else>
                    <span style="color: #9C8A94; font-size: 0.75rem;">No reviews yet</span>
                  </template>
                </div>
                
                <!-- Included Sizes List or Sold Out indicator -->
                <div class="card-sizes-info" v-if="!isProductSoldOut(product) && product.variants && product.variants.some(v => v.stock_quantity > 0)">
                  <span class="sizes-info-label">Sizes:</span>
                  <span class="sizes-info-list">
                    {{ product.variants.filter(v => v.stock_quantity > 0).map(v => v.size || 'OS').filter((v, i, self) => self.indexOf(v) === i).join(', ') }}
                  </span>
                </div>
                <div class="card-sizes-info" v-else-if="isProductSoldOut(product)">
                  <span class="sold-out-text-inline">🔴 Sold Out • Restocking Soon</span>
                </div>

                <div class="card-price-row">
                  <div class="price-split-wrap">
                    <span class="card-selling-price" :class="{ 'price-muted': isProductSoldOut(product) }">{{ formatProductPrice(product) }}</span>
                    <span v-if="formatProductMrp(product)" class="card-mrp-price">
                      {{ formatProductMrp(product) }}
                    </span>
                  </div>
                  <!-- Mobile Direct Quick Add CTA -->
                  <button 
                    v-if="!isProductSoldOut(product)"
                    class="mobile-only mobile-quick-add-btn" 
                    @click.stop="openMobileSizeSelector(product)"
                    title="Add directly to cart"
                  >
                    <Plus :size="16" />
                  </button>
                  <span v-else class="mobile-only mobile-sold-out-badge">
                    Sold Out
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="products.length === 0" class="glass-panel empty-catalog-panel">
            <span class="empty-icon">📂</span>
            <p class="empty-message">No matching luxury styles found. Please adjust your filters or search keywords.</p>
            <button @click="resetFilters" class="btn btn--primary">Reset Filters</button>
          </div>

          <!-- Pagination -->
          <div v-if="lastPage > 1" class="catalog-pagination-wrap">
            <button 
              class="btn btn--secondary btn-arrow-nav" 
              :disabled="currentPage === 1"
              @click="fetchProducts(currentPage - 1)"
            >
              Prev
            </button>
            <span class="pagination-indicator-text">
              Page {{ currentPage }} of {{ lastPage }}
            </span>
            <button 
              class="btn btn--secondary btn-arrow-nav" 
              :disabled="currentPage === lastPage"
              @click="fetchProducts(currentPage + 1)"
            >
              Next
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Mobile Filter Bottom Sheet -->
    <div v-if="showMobileFiltersSheet" class="bottom-sheet-overlay" @click="showMobileFiltersSheet = false">
      <div class="bottom-sheet-panel" @click.stop>
        <div class="bottom-sheet-header">
          <h3 class="bottom-sheet-title">Refine Collection</h3>
          <button class="bottom-sheet-close-btn" @click="showMobileFiltersSheet = false">✕</button>
        </div>
        <div class="bottom-sheet-body">
          <!-- Collapsible Sections -->
          <!-- Category Section -->
          <div class="sheet-filter-group">
            <div class="sheet-group-header" @click="toggleSection('category')">
              <span>Category</span>
              <span>{{ openSections.category ? '−' : '+' }}</span>
            </div>
            <div v-show="openSections.category" class="sheet-group-body">
              <!-- All Products Option -->
              <label class="sheet-radio-label">
                <input type="radio" value="" v-model="filters.category_id" @change="fetchProducts(1)" />
                <span class="option-title-text">All Products</span>
              </label>

              <label class="sheet-radio-label" v-for="cat in categories" :key="cat.id">
                <input type="radio" :value="cat.id" v-model="filters.category_id" @change="fetchProducts(1)" />
                <span class="option-title-text">{{ cat.name }}</span>
              </label>
            </div>
          </div>


          <!-- Price Range Section -->
          <div class="sheet-filter-group">
            <div class="sheet-group-header" @click="toggleSection('price')">
              <span>Price Range</span>
              <span>{{ openSections.price ? '−' : '+' }}</span>
            </div>
            <div v-show="openSections.price" class="sheet-group-body">
              <div class="price-range-wrapper" style="padding: 8px 0 16px;">
                <div class="price-range-labels">
                  <span class="price-label-val">₹{{ filters.min_price.toLocaleString() }}</span>
                  <span class="price-label-val">₹{{ filters.max_price.toLocaleString() }}</span>
                </div>
                <div class="dual-range-track-wrapper">
                  <div class="range-track-bg"></div>
                  <div class="range-track-fill" :style="rangeTrackStyle"></div>
                  <input
                    type="range"
                    class="dual-range-input range-min"
                    :min="PRICE_MIN" :max="PRICE_MAX" step="100"
                    :value="filters.min_price"
                    @input="onMinRangeInput"
                    @change="fetchProducts(1)"
                  />
                  <input
                    type="range"
                    class="dual-range-input range-max"
                    :min="PRICE_MIN" :max="PRICE_MAX" step="100"
                    :value="filters.max_price"
                    @input="onMaxRangeInput"
                    @change="fetchProducts(1)"
                  />
                </div>
                <div class="price-range-limits">
                  <span>₹{{ PRICE_MIN.toLocaleString() }}</span>
                  <span>₹{{ PRICE_MAX.toLocaleString() }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Size Section (Mock) -->
          <div class="sheet-filter-group">
            <div class="sheet-group-header" @click="toggleSection('size')">
              <span>Size</span>
              <span>{{ openSections.size ? '−' : '+' }}</span>
            </div>
            <div v-show="openSections.size" class="sheet-group-body">
              <div class="size-pill-grid" style="padding: 10px 0;">
                <span 
                  v-for="s in ['XS', 'S', 'M', 'L', 'XL', 'XXL']" 
                  :key="s" 
                  class="size-pill" 
                  :class="{ active: mockFilters.size === s }" 
                  @click="toggleMockSize(s)"
                >
                  {{ s }}
                </span>
              </div>
            </div>
          </div>

          <!-- Color Section (Mock) -->
          <div class="sheet-filter-group">
            <div class="sheet-group-header" @click="toggleSection('color')">
              <span>Color</span>
              <span>{{ openSections.color ? '−' : '+' }}</span>
            </div>
            <div v-show="openSections.color" class="sheet-group-body">
              <div class="color-dot-grid" style="padding: 10px 0;">
                <span 
                  v-for="c in ['Maroon', 'Gold', 'Charcoal', 'Emerald', 'Cream', 'Plum']" 
                  :key="c" 
                  class="color-dot-wrap" 
                  :class="{ active: mockFilters.color === c }" 
                  @click="toggleMockColor(c)"
                  :title="c"
                >
                  <span class="color-dot" :style="{ backgroundColor: getColorCode(c) }"></span>
                </span>
              </div>
            </div>
          </div>

          <!-- Availability Section -->
          <div class="sheet-filter-group">
            <div class="sheet-group-header" @click="toggleSection('availability')">
              <span>Availability</span>
              <span>{{ openSections.availability ? '−' : '+' }}</span>
            </div>
            <div v-show="openSections.availability" class="sheet-group-body">
              <label class="sheet-checkbox-label">
                <input type="checkbox" v-model="filters.in_stock_only" @change="fetchProducts(1)" />
                <span class="option-title-text">In Stock Only</span>
              </label>
            </div>
          </div>
        </div>
        <div class="bottom-sheet-footer">
          <button class="btn btn--secondary" style="flex: 1; border-radius: 24px; height: 48px;" @click="resetFilters">Clear All</button>
          <button class="btn btn--primary" style="flex: 1; border-radius: 24px; height: 48px;" @click="showMobileFiltersSheet = false">Apply Filters</button>
        </div>
      </div>
    </div>

    <!-- Mobile Sort Bottom Sheet -->
    <div v-if="showMobileSortSheet" class="bottom-sheet-overlay" @click="showMobileSortSheet = false">
      <div class="bottom-sheet-panel" @click.stop>
        <div class="bottom-sheet-header">
          <h3 class="bottom-sheet-title">Sort Collection</h3>
          <button class="bottom-sheet-close-btn" @click="showMobileSortSheet = false">✕</button>
        </div>
        <div class="bottom-sheet-body" style="padding: 1rem 0;">
          <div 
            v-for="opt in sortOptions" 
            :key="opt.value" 
            class="mobile-sort-row"
            :class="{ active: filters.sort_by === opt.value }"
            @click="selectSortOption(opt.value)"
          >
            <span>{{ opt.label }}</span>
            <span v-if="filters.sort_by === opt.value" class="sort-tick">✓</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Mobile Categories Bottom Sheet -->
    <div v-if="showMobileCategoriesSheet" class="bottom-sheet-overlay" @click="showMobileCategoriesSheet = false">
      <div class="bottom-sheet-panel" @click.stop style="max-height: 80vh;">
        <div class="bottom-sheet-header">
          <h3 class="bottom-sheet-title">Explore Categories</h3>
          <button class="bottom-sheet-close-btn" @click="showMobileCategoriesSheet = false">✕</button>
        </div>
        <div class="bottom-sheet-body" style="padding: 1rem 1.15rem;">
          <!-- Categories with Subcategories -->
          <div class="mobile-categories-sections">
            <!-- All Categories Option -->
            <button
              type="button"
              class="mobile-all-categories-btn"
              :class="{ active: !filters.category_id }"
              @click="selectMobileCategory('')"
            >
              <span class="all-cat-label">All Categories</span>
              <span class="all-cat-sub">View entire collection</span>
            </button>

            <div 
              v-for="cat in categories.filter(c => c.children && c.children.length)" 
              :key="'group-' + cat.id" 
              class="mobile-cat-section"
            >
              <h4 
                class="mobile-cat-section-title"
                :class="{ active: filters.category_id == cat.id }"
                @click="selectMobileCategory(cat.id)"
              >
                {{ cat.name }}
              </h4>
              <div class="mobile-categories-grid">
                <div 
                  v-for="sub in cat.children" 
                  :key="sub.id"
                  @click="selectMobileCategory(sub.id)"
                  class="subcategory-bubble-item mobile-grid-card"
                  :class="{ active: filters.category_id == sub.id }"
                  :title="sub.name"
                >
                  <div class="bubble-image-wrap" :class="{ active: filters.category_id == sub.id }">
                    <img 
                      :src="sub.image || '/asset/product-placeholder.jpg'" 
                      class="bubble-image" 
                      :alt="sub.name"
                      loading="lazy"
                      @error="$event.target.src = '/asset/product-placeholder.jpg'"
                    />
                  </div>
                  <div class="bubble-label-viewport">
                    <div class="bubble-label-track">
                      <span class="bubble-label" :class="{ active: filters.category_id == sub.id }">{{ sub.name }}</span>
                      <span class="bubble-label" :class="{ active: filters.category_id == sub.id }" aria-hidden="true">{{ sub.name }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Standalone Categories -->
            <div 
              v-if="categories.some(c => !c.children || !c.children.length)"
              class="mobile-cat-section"
            >
              <h4 class="mobile-cat-section-title">More Categories</h4>
              <div class="mobile-categories-grid">
                <div 
                  v-for="cat in categories.filter(c => !c.children || !c.children.length)" 
                  :key="cat.id"
                  @click="selectMobileCategory(cat.id)"
                  class="subcategory-bubble-item mobile-grid-card"
                  :class="{ active: filters.category_id == cat.id }"
                  :title="cat.name"
                >
                  <div class="bubble-image-wrap" :class="{ active: filters.category_id == cat.id }">
                    <img 
                      :src="cat.image || '/asset/product-placeholder.jpg'" 
                      class="bubble-image" 
                      :alt="cat.name"
                      loading="lazy"
                      @error="$event.target.src = '/asset/product-placeholder.jpg'"
                    />
                  </div>
                  <div class="bubble-label-viewport">
                    <div class="bubble-label-track">
                      <span class="bubble-label" :class="{ active: filters.category_id == cat.id }">{{ cat.name }}</span>
                      <span class="bubble-label" :class="{ active: filters.category_id == cat.id }" aria-hidden="true">{{ cat.name }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Mobile Size Bottom Sheet -->
    <div v-if="showMobileSizeSheet && sizeSelectProduct" class="bottom-sheet-overlay" @click="showMobileSizeSheet = false">
      <div class="bottom-sheet-panel" @click.stop>
        <div class="bottom-sheet-header">
          <h3 class="bottom-sheet-title">Select Size</h3>
          <button class="bottom-sheet-close-btn" @click="showMobileSizeSheet = false">✕</button>
        </div>
        <div class="bottom-sheet-body" style="padding: 1.5rem 1.25rem;">
          <p style="font-size: 0.85rem; color: var(--color-text-secondary); margin-bottom: 1.25rem;">Select size to add to your cart:</p>
          <div class="size-pill-grid">
            <button 
              v-for="v in sizeSelectProduct.variants.filter(v => v.stock_quantity > 0)" 
              :key="v.id"
              class="size-pill"
              style="width: calc(33.33% - 8px); height: 44px; display: inline-flex; align-items: center; justify-content: center; font-weight: bold;"
              @click="selectMobileSize(v)"
            >
              {{ v.size || 'OS' }}
            </button>
            <div v-if="!sizeSelectProduct.variants || sizeSelectProduct.variants.filter(v => v.stock_quantity > 0).length === 0" style="width: 100%; text-align: center;">
              <span class="overlay-no-variants" style="color: var(--color-text-secondary);">Sold Out</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Premium Quick View Modal -->
    <div v-if="quickViewProduct" class="modal-overlay" @click="quickViewProduct = null">
      <div class="modal-panel" @click.stop>
        <button class="modal-close-btn" @click="quickViewProduct = null">✕</button>
        <div class="modal-grid-layout">
          <div class="modal-gallery-wrap">
            <img v-protect-image :src="getPrimaryImage(quickViewProduct)" alt="product cover" class="modal-preview-image" />
          </div>
          <div class="modal-details-wrap">
            <span class="modal-category-label">{{ quickViewProduct.category?.name }}</span>
            <h3 class="modal-product-title">{{ quickViewProduct.name }}</h3>
            
            <div class="modal-price-row">
              <span class="modal-sell-price">{{ formatProductPrice(quickViewProduct) }}</span>
              <span v-if="formatProductMrp(quickViewProduct)" class="modal-mrp-price">
                {{ formatProductMrp(quickViewProduct) }}
              </span>
              <span v-if="getProductDiscount(quickViewProduct)" class="modal-discount-tag">
                {{ getProductDiscount(quickViewProduct) }}% OFF
              </span>
            </div>

            <!-- Quick View Sold Out Alert -->
            <div v-if="isProductSoldOut(quickViewProduct)" style="margin-bottom: 12px; padding: 10px 14px; background: #FFF5F5; border: 1px solid rgba(220, 38, 38, 0.3); border-radius: 8px; display: flex; align-items: center; gap: 8px;">
              <span class="sold-out-pill-badge" style="font-size: 0.75rem; padding: 3px 8px; background: #6E1F3A; color: #fff; border-radius: 4px; font-weight: bold;">SOLD OUT</span>
              <span style="font-size: 0.8rem; color: #991b1b; font-weight: 500;">Currently out of stock in all sizes.</span>
            </div>

            <p class="modal-description-text">
              {{ quickViewProduct.description || 'Premium handpicked designer wear. Crafted with high-grade fabrics for elegant draping and custom styling.' }}
            </p>

            <div class="modal-actions-group">
              <button 
                v-if="!isProductSoldOut(quickViewProduct)"
                @click="addToCartDirect(quickViewProduct)" 
                class="btn btn--primary modal-primary-cta"
              >
                🛒 Add to Cart
              </button>
              <a 
                v-else
                :href="`https://wa.me/919488344773?text=Hi%20Maya%20Sree,%20when%20will%20${encodeURIComponent(quickViewProduct.name)}%20be%20back%20in%20stock?`" 
                target="_blank" 
                class="btn modal-primary-cta"
                style="background: #25D366; color: #fff; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; font-weight: bold;"
              >
                💬 Enquire Restock on WhatsApp
              </a>
              <button @click="routeToProduct(quickViewProduct.uuid)" class="btn btn--secondary modal-secondary-cta">
                View Details
              </button>
            </div>

            <div style="margin-top: 12px; padding: 8px 12px; background: #FAF5F0; border: 1px solid rgba(212, 175, 55, 0.25); border-radius: 8px; font-size: 0.8rem; color: #475569; display: flex; align-items: center; gap: 8px;">
              <span>📦</span>
              <span><strong>Dispatch Time:</strong> 3-5 working days</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { useSeo } from '../../composables/useSeo';
import { useBundleOfferStore } from '../../stores/bundleOffer';
import BundleOfferCampaignBanner from '../../components/storefront/BundleOfferCampaignBanner.vue';

const bundleOfferStore = useBundleOfferStore();
const activeBundleBanner = computed(() => bundleOfferStore.activeOffers?.[0] || null);

const { setSeo, buildCanonicalUrl } = useSeo();
import { 
  Sliders, 
  ArrowUpDown, 
  FolderOpen, 
  Search, 
  ChevronDown, 
  ChevronUp, 
  Heart, 
  Eye, 
  ShoppingBag, 
  Scale, 
  Plus 
} from 'lucide-vue-next';

import { useAuthStore } from '../../stores/auth';
import { useFestivalStore } from '../../stores/festival';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const festivalStore = useFestivalStore();
const emit = defineEmits(['update-wishlist-count', 'update-cart-count']);

const products = ref([]);
const categories = ref([]);
const loading = ref(true);

const totalProducts = ref(0);
const currentPage = ref(1);
const lastPage = ref(1);

const filters = ref({
  search: '',
  category_id: '',
  min_price: 0,
  max_price: 10000,
  sort_by: 'newest',
  in_stock_only: false,
  occasion: '',
  badge: '',
});

const PRICE_MIN = 0;
const PRICE_MAX = 10000;

const onMinRangeInput = (e) => {
  const val = Number(e.target.value);
  if (val >= filters.value.max_price) return;
  filters.value.min_price = val;
};

const onMaxRangeInput = (e) => {
  const val = Number(e.target.value);
  if (val <= filters.value.min_price) return;
  filters.value.max_price = val;
};

const rangeTrackStyle = computed(() => {
  const left = ((filters.value.min_price - PRICE_MIN) / (PRICE_MAX - PRICE_MIN)) * 100;
  const right = 100 - ((filters.value.max_price - PRICE_MIN) / (PRICE_MAX - PRICE_MIN)) * 100;
  return { left: left + '%', right: right + '%' };
});

// Mock Filters State
const mockFilters = ref({
  size: '',
  color: '',
  inStockOnly: false,
});

// Section collapsibility states
const openSections = ref({
  category: true,
  price: false,
  size: false,
  color: false,
  availability: true,
});

const toggleSection = (section) => {
  openSections.value[section] = !openSections.value[section];
};

const toggleMockSize = (size) => {
  mockFilters.value.size = mockFilters.value.size === size ? '' : size;
};

const toggleMockColor = (color) => {
  mockFilters.value.color = mockFilters.value.color === color ? '' : color;
};

const getColorCode = (colorName) => {
  const colors = {
    'Maroon': '#6b0c22',
    'Gold': '#d4af37',
    'Charcoal': '#2e2e2e',
    'Emerald': '#046307',
    'Cream': '#f5ecdb',
    'Plum': '#4a0e2e'
  };
  return colors[colorName] || '#cccccc';
};

const showMobileFiltersSheet = ref(false);
const showMobileSortSheet = ref(false);
const showMobileCategoriesSheet = ref(false);
const quickViewProduct = ref(null);
const activeQuickFilter = ref('');

const openMobileCategoriesSheet = () => {
  showMobileCategoriesSheet.value = true;
};

const selectMobileCategory = (catId) => {
  filters.value.category_id = catId;
  showMobileCategoriesSheet.value = false;
  const nextQuery = { ...route.query };
  delete nextQuery.open_categories;
  if (catId) {
    nextQuery.category_id = String(catId);
  } else {
    delete nextQuery.category_id;
  }
  if (JSON.stringify(nextQuery) !== JSON.stringify(route.query)) {
    router.replace({ query: nextQuery });
  } else {
    fetchProducts(1);
  }
};

const sortOptions = [
  { value: 'newest', label: 'New Arrivals' },
  { value: 'popularity', label: 'Popularity' },
  { value: 'price_low_high', label: 'Price: Low to High' },
  { value: 'price_high_low', label: 'Price: High to Low' },
];

const selectSortOption = (value) => {
  filters.value.sort_by = value;
  showMobileSortSheet.value = false;
  fetchProducts(1);
};

const openQuickView = (prod) => {
  quickViewProduct.value = prod;
};

const routeToProduct = (uuid) => {
  router.push(`/products/${uuid}`);
};

const scrollToCategories = () => {
  openMobileCategoriesSheet();
};

const applyQuickFilter = (pill) => {
  if (activeQuickFilter.value === pill) {
    activeQuickFilter.value = '';
    filters.value.sort_by = 'newest';
    filters.value.search = '';
  } else {
    activeQuickFilter.value = pill;
    if (pill === 'New Arrival') {
      filters.value.sort_by = 'newest';
      filters.value.search = '';
    } else if (pill === 'Best Seller') {
      filters.value.sort_by = 'popularity';
      filters.value.search = '';
    } else {
      filters.value.search = pill;
    }
  }
  fetchProducts(1);
};

const selectedCategoryWithChildren = computed(() => {
  if (!filters.value.category_id) return null;
  
  const parentCat = categories.value.find(c => c.id == filters.value.category_id);
  if (parentCat && parentCat.children && parentCat.children.length > 0) {
    return parentCat;
  }
  
  for (let parent of categories.value) {
    if (parent.children && parent.children.some(c => c.id == filters.value.category_id)) {
      return parent;
    }
  }
  return null;
});

const selectSubcategory = (subId) => {
  if (filters.value.category_id == subId && selectedCategoryWithChildren.value) {
    filters.value.category_id = selectedCategoryWithChildren.value.id;
  } else {
    filters.value.category_id = subId;
  }
  fetchProducts(1);
};

let searchTimeout = null;
const debounceSearch = () => {
  if (searchTimeout) clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    fetchProducts(1);
  }, 350);
};

const updateCatalogSeo = (pageNum = 1) => {
  const search = String(filters.value.search || '').trim();
  const categoryId = filters.value.category_id;
  const occasion = String(filters.value.occasion || '').trim();
  const badge = String(filters.value.badge || '').trim();

  let title = 'Shop Ethnic Wear, Sarees & Designer Blouses | Maya Sree Fashion';
  let description = 'Browse our complete collection of designer blouses, silk sarees, and festive ethnic wear. Filter by category, occasion, and price at Maya Sree Fashion.';
  let robots = 'index, follow';
  const allowedKeys = [];

  if (search) {
    title = `Search results for "${search}" | Maya Sree Fashion`;
    description = `Explore ethnic wear, sarees, and designer blouses matching "${search}" at Maya Sree Fashion.`;
    robots = 'noindex, follow';
  } else if (categoryId) {
    let matchedCat = categories.value.find(c => String(c.id) === String(categoryId));
    if (!matchedCat) {
      for (const parent of categories.value) {
        matchedCat = parent.children?.find(ch => String(ch.id) === String(categoryId));
        if (matchedCat) break;
      }
    }
    if (matchedCat) {
      allowedKeys.push('category_id');
      title = `${matchedCat.name} | Shop Online | Maya Sree Fashion`;
      description = `Shop authentic ${matchedCat.name} online at Maya Sree Fashion.`;
    }
  } else if (occasion) {
    allowedKeys.push('occasion');
    const label = occasion.replace(/[-_]/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
    title = `${label} Collection | Maya Sree Fashion`;
    description = `Shop curated ${label} ethnic wear, sarees, and designer blouses at Maya Sree Fashion.`;
  } else if (badge) {
    allowedKeys.push('badge');
    const label = badge.replace(/[-_]/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
    title = `${label} | Maya Sree Fashion`;
    description = `Explore our ${label} ethnic fashion picks at Maya Sree Fashion.`;
  }

  if (Number(pageNum) > 1) {
    allowedKeys.push('page');
  }

  setSeo({
    title,
    description,
    canonical: buildCanonicalUrl('/shop', { ...filters.value, page: pageNum }, allowedKeys),
    robots,
  });
};

const fetchProducts = async (page = 1) => {
  loading.value = true;
  try {
    const params = {
      page,
      search: filters.value.search,
      category_id: filters.value.category_id,
      min_price: filters.value.min_price,
      max_price: filters.value.max_price,
      sort_by: filters.value.sort_by === 'popularity' ? 'rating' : filters.value.sort_by,
      in_stock_only: filters.value.in_stock_only ? 1 : undefined,
      occasion: filters.value.occasion || undefined,
      badge: filters.value.badge || undefined,
    };

    const response = await axios.get('/api/storefront/products', { params });
    if (response.data && response.data.success) {
      products.value = response.data.data;
      currentPage.value = response.data.meta.current_page;
      lastPage.value = response.data.meta.last_page;
      totalProducts.value = response.data.meta.total;

      updateCatalogSeo(currentPage.value);
    }
  } catch (err) {
    console.error('Failed to load products:', err);
  } finally {
    loading.value = false;
  }
};

const fetchFilterMetadata = async () => {
  try {
    const catRes = await axios.get('/api/storefront/categories');
    if (catRes.data && catRes.data.success) {
      const rawCats = catRes.data.data || [];
      
      // Sort categories so that 'Readymade Blouses' is positioned first
      rawCats.sort((a, b) => {
        const aName = a.name.toLowerCase().replace(/[^a-z0-9]/g, '');
        const bName = b.name.toLowerCase().replace(/[^a-z0-9]/g, '');
        const aIsBlouse = aName === 'readymadeblouses' || aName.includes('readymadeblouse') || aName === 'blouses';
        const bIsBlouse = bName === 'readymadeblouses' || bName.includes('readymadeblouse') || bName === 'blouses';
        if (aIsBlouse && !bIsBlouse) return -1;
        if (!aIsBlouse && bIsBlouse) return 1;
        return 0;
      });
      
      categories.value = rawCats;

      // Validate if a pre-selected category from route query is active; if inactive, reset to All Products
      if (filters.value.category_id) {
        const isCatActive = categories.value.some(c => c.id == filters.value.category_id || (c.children && c.children.some(sub => sub.id == filters.value.category_id)));
        if (!isCatActive) {
          filters.value.category_id = '';
          fetchProducts(1);
        }
      }
    }
  } catch (err) {
    console.error('Failed to load filter metrics:', err);
  }
};

const resetFilters = () => {
  filters.value = {
    search: '',
    category_id: '',
    min_price: 0,
    max_price: 10000,
    sort_by: 'newest',
    in_stock_only: false,
    occasion: '',
    badge: '',
  };
  mockFilters.value = {
    size: '',
    color: '',
    inStockOnly: false,
  };
  activeQuickFilter.value = '';
  fetchProducts(1);
};

watch(
  () => route.query,
  (newQuery) => {
    if (newQuery.category_id) {
      if (categories.value.length > 0) {
        const isCatActive = categories.value.some(c => c.id == newQuery.category_id || (c.children && c.children.some(sub => sub.id == newQuery.category_id)));
        filters.value.category_id = isCatActive ? newQuery.category_id : '';
      } else {
        filters.value.category_id = newQuery.category_id;
      }
    } else {
      filters.value.category_id = '';
    }
    if (newQuery.occasion) {
      filters.value.occasion = newQuery.occasion;
    }
    if (newQuery.badge) {
      filters.value.badge = newQuery.badge;
    }
    if (newQuery.search) {
      filters.value.search = newQuery.search;
    }
    if (newQuery.open_categories) {
      if (window.innerWidth <= 768) {
        showMobileCategoriesSheet.value = true;
      }
      const cleanedQuery = { ...newQuery };
      delete cleanedQuery.open_categories;
      router.replace({ query: cleanedQuery });
    }
    fetchProducts(1);
  },
  { immediate: true }
);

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

const getPrimaryImage = (product) => {
  if (!product.images || product.images.length === 0) return '/asset/profile/logo.png';
  const primary = product.images.find(img => img.is_primary);
  return primary ? (primary.image_path || primary.url) : (product.images[0].image_path || product.images[0].url);
};

const addVariantToCart = (product, variant) => {
  try {
    const cart = JSON.parse(localStorage.getItem('vibe_cart_items') || '[]');
    const existingIndex = cart.findIndex(item => item.product_variant_id === variant.id);
    if (existingIndex >= 0) {
      cart[existingIndex].quantity += 1;
      if (cart[existingIndex].quantity > variant.stock_quantity) {
        cart[existingIndex].quantity = variant.stock_quantity;
      }
    } else {
      cart.push({
        product_id: product.id,
        product_uuid: product.uuid,
        product_variant_id: variant.id,
        sku: variant.sku,
        name: product.name,
        size: variant.size,
        color: variant.color,
        image: getPrimaryImage(product),
        selling_price: variant.selling_price || product.selling_price,
        mrp: variant.mrp || product.mrp,
        quantity: 1,
        stock_quantity: variant.stock_quantity,
      });
    }
    localStorage.setItem('vibe_cart_items', JSON.stringify(cart));
    emit('update-cart-count');

    // Progressive auth trigger: Prompt guest user to create account when adding to cart
    if (!authStore.isAuthenticated) {
      authStore.openAuthModal('register', 'cart');
    }
  } catch (e) {
    console.error('Cart operation failed', e);
  }
};

const addToCartDirect = (prod) => {
  if (!prod.variants || prod.variants.length === 0) {
    alert('This product does not have any variants available.');
    return;
  }
  const variant = prod.variants[0];
  addVariantToCart(prod, variant);
};

const showMobileSizeSheet = ref(false);
const sizeSelectProduct = ref(null);

const openMobileSizeSelector = (product) => {
  sizeSelectProduct.value = product;
  showMobileSizeSheet.value = true;
};

const selectMobileSize = (variant) => {
  if (sizeSelectProduct.value && variant) {
    addVariantToCart(sizeSelectProduct.value, variant);
    showMobileSizeSheet.value = false;
  }
};

const compareProduct = (prod) => {
  alert('⚖️ Added ' + prod.name + ' to compare list!');
};

const handleOpenMobileCategoriesEvent = () => {
  showMobileCategoriesSheet.value = true;
};

onMounted(() => {
  bundleOfferStore.fetchActiveOffers(filters.value?.category_id || null);
  document.title = "Shop - Maya Sree Fashion";
  const metaDescription = document.querySelector('meta[name="description"]');
  if (metaDescription) {
    metaDescription.setAttribute("content", "Explore our premium collections of sarees, designer kurtis, and stretchable ready-made blouses at Maya Sree Fashion.");
  }
  fetchFilterMetadata();
  loadWishlist();
  window.addEventListener('open-mobile-categories', handleOpenMobileCategoriesEvent);
});

onUnmounted(() => {
  window.removeEventListener('open-mobile-categories', handleOpenMobileCategoriesEvent);
});
</script>

<style scoped>
/* Redesigned Premium E-Commerce Layout */
.catalog-layout {
  display: flex;
  flex-direction: column;
  width: 100%;
  min-width: 0;
}

.catalog-container {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: var(--spacing-xl);
  align-items: start;
  width: 100%;
  min-width: 0;
}

/* Sticky Desktop Sidebar Filters */
.desktop-sidebar {
  position: sticky;
  top: 90px;
  max-height: calc(100vh - 120px);
  overflow-y: auto;
  padding: var(--spacing-md);
  border-radius: 16px;
  background-color: var(--color-surface);
  border: 1px solid var(--color-border);
  box-shadow: var(--shadow-sm);
  display: flex;
  flex-direction: column;
  gap: var(--spacing-md);
}

.sidebar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid var(--color-border);
  padding-bottom: 0.5rem;
}

.sidebar-title {
  font-family: var(--font-family-heading);
  font-size: 1.2rem;
  color: var(--color-primary);
  font-weight: 700;
  margin: 0;
}

.clear-filters-btn {
  background: none;
  border: none;
  color: var(--color-text-secondary);
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: color 0.2s;
}

.clear-filters-btn:hover {
  color: var(--color-primary);
}

/* Filter Cards */
.filter-card {
  border-bottom: 1px solid var(--color-border);
  padding-bottom: var(--spacing-md);
}

.filter-card:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.filter-card-title {
  font-size: 0.85rem;
  text-transform: uppercase;
  color: var(--color-text-secondary);
  font-weight: 700;
  margin-bottom: var(--spacing-sm);
}

.search-input-wrapper {
  position: relative;
}

.search-field {
  width: 100%;
  padding-right: 32px;
  font-size: 0.85rem;
}

.search-field-icon {
  position: absolute;
  top: 50%;
  right: 12px;
  transform: translateY(-50%);
  color: var(--color-text-secondary);
}

.filter-card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
  padding: var(--spacing-xs) 0;
}

.filter-section-name {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--color-text-primary);
}

.filter-card-body {
  margin-top: var(--spacing-sm);
}

.filter-options-list {
  display: flex;
  flex-direction: column;
  gap: var(--spacing-xs);
}

/* Custom Checkboxes / Radios */
.custom-radio-option, .custom-checkbox-option {
  display: flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
  font-size: 0.85rem;
  color: var(--color-text-secondary);
  padding: 4px 0;
  user-select: none;
}

.custom-radio-option input, .custom-checkbox-option input {
  display: none;
}

.radio-indicator {
  width: 16px;
  height: 16px;
  border-radius: 50%;
  border: 1.5px solid var(--color-border);
  display: inline-block;
  position: relative;
  transition: all 0.2s;
}

.custom-radio-option input:checked ~ .radio-indicator {
  border-color: var(--color-primary);
  background: var(--color-primary);
}

.custom-radio-option input:checked ~ .radio-indicator::after {
  content: '';
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #ffffff;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}

.checkbox-indicator {
  width: 16px;
  height: 16px;
  border-radius: 4px;
  border: 1.5px solid var(--color-border);
  display: inline-block;
  position: relative;
  transition: all 0.2s;
}

.custom-checkbox-option input:checked ~ .checkbox-indicator {
  border-color: var(--color-primary);
  background: var(--color-primary);
}

.custom-checkbox-option input:checked ~ .checkbox-indicator::after {
  content: '✓';
  color: #ffffff;
  font-size: 0.7rem;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-weight: bold;
}

.compact-input {
  font-size: 0.8rem;
  padding: 6px 12px;
}

/* Size Pills */
.size-pill-grid {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.size-pill {
  border: 1px solid var(--color-border);
  padding: 6px 12px;
  font-size: 0.8rem;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s;
  background-color: var(--color-surface);
  font-weight: 500;
}

.size-pill:hover, .size-pill.active {
  border-color: var(--color-primary);
  background-color: var(--color-primary);
  color: #ffffff;
}

/* Color dots */
.color-dot-grid {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.color-dot-wrap {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  border: 1.5px solid var(--color-border);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s;
}

.color-dot-wrap.active {
  border-color: var(--color-primary);
  box-shadow: 0 0 0 2px rgba(74, 14, 46, 0.15);
}

.color-dot {
  width: 16px;
  height: 16px;
  border-radius: 50%;
}

/* Catalog Main Content */
.catalog-main-content {
  display: flex;
  flex-direction: column;
  gap: var(--spacing-lg);
  min-width: 0;
  width: 100%;
}

/* Subcategories Card Navigation */
.subcategories-carousel-container {
  padding: 0 4px;
  min-width: 0;
  max-width: 100%;
  overflow: hidden;
}

.section-title-premium {
  font-family: var(--font-family-heading);
  font-size: 1.15rem;
  color: var(--color-primary);
  font-weight: 700;
  margin-bottom: 10px;
}

.subcategories-scroll {
  display: flex;
  gap: 10px;
  overflow-x: auto;
  padding-bottom: 4px;
  scroll-behavior: smooth;
  -ms-overflow-style: none;
  scrollbar-width: none;
}
.subcategories-scroll::-webkit-scrollbar {
  display: none;
}

.subcategory-bubble-item {
  flex: 0 0 108px;
  width: 108px;
  min-width: 0;
  text-align: center;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  padding: 6px;
  border-radius: 12px;
  background-color: var(--color-surface);
  border: 1.5px solid var(--color-border);
  transition: all 0.25s ease;
}

.subcategory-bubble-item:hover {
  border-color: rgba(74, 14, 46, 0.35);
  box-shadow: var(--shadow-sm);
}

.subcategory-bubble-item.active {
  border-color: var(--color-primary);
  box-shadow: 0 4px 12px rgba(74, 14, 46, 0.12);
}

.bubble-image-wrap {
  width: 100%;
  aspect-ratio: 1 / 1;
  border-radius: 8px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: var(--blush-bg);
}

.bubble-image-wrap.active .bubble-image {
  transform: scale(1.04);
}

.bubble-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.bubble-label-viewport {
  width: 100%;
  overflow: hidden;
  -webkit-mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
  mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
}

.bubble-label-track {
  display: inline-flex;
  align-items: center;
  gap: 20px;
  width: max-content;
  will-change: transform;
  animation: subcategory-text-marquee 11s linear infinite;
}

.subcategory-bubble-item:hover .bubble-label-track {
  animation-play-state: paused;
}

@keyframes subcategory-text-marquee {
  0% {
    transform: translate3d(0, 0, 0);
  }
  100% {
    transform: translate3d(-50%, 0, 0);
  }
}

.bubble-label {
  font-size: 0.75rem;
  font-weight: 500;
  color: var(--color-text-secondary);
  white-space: nowrap;
  flex-shrink: 0;
}

.bubble-label.active {
  color: var(--color-primary);
  font-weight: 700;
}

/* Quick Filters */
.quick-filters-container {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 0 4px;
}

.quick-filter-label {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--color-text-secondary);
}

.quick-pills-list {
  display: flex;
  gap: 8px;
}

.quick-pill-btn {
  border: 1px solid var(--color-border);
  background: var(--color-surface);
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 0.8rem;
  cursor: pointer;
  transition: all 0.2s;
  font-weight: 500;
}

.quick-pill-btn:hover, .quick-pill-btn.active {
  border-color: var(--color-primary);
  background: var(--color-primary);
  color: #ffffff;
}

/* Grid Headers */
.catalog-grid-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 4px;
  border-bottom: 1px solid var(--color-border);
  padding-bottom: var(--spacing-sm);
}

.products-count-label {
  font-size: 0.9rem;
  color: var(--color-text-secondary);
}

.sort-dropdown-desktop {
  display: flex;
  align-items: center;
  gap: 8px;
}

.sort-label-text {
  font-size: 0.85rem;
  color: var(--color-text-secondary);
}

.compact-select {
  font-size: 0.85rem;
  padding: 6px 12px;
  border-radius: 20px;
}

/* Skeleton loader */
.skeleton-grid-container {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: var(--spacing-lg);
}

.skeleton-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 12px;
  border: 1px solid var(--color-border);
}

.skeleton-image {
  aspect-ratio: 4/5;
  background: #f0f0f0;
  border-radius: 12px;
  margin-bottom: 12px;
}

.skeleton-text {
  background: #f0f0f0;
  border-radius: 4px;
  margin-bottom: 8px;
}

.skeleton-text.line-1 { height: 16px; width: 80%; }
.skeleton-text.line-2 { height: 14px; width: 60%; }
.skeleton-text.line-3 { height: 18px; width: 40%; }

/* Redesigned Responsive Grid */
.products-grid-redesign {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: var(--spacing-lg);
}

@media (max-width: 1200px) {
  .products-grid-redesign {
    grid-template-columns: repeat(3, 1fr);
  }
  .skeleton-grid-container {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 900px) {
  .products-grid-redesign {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
  .skeleton-grid-container {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
}

/* Redesigned Product Card */
.premium-product-card {
  background: var(--color-surface);
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.02);
  border: 1px solid var(--color-border);
  transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s ease, border-color 0.3s ease;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.premium-product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 25px rgba(74, 14, 46, 0.06);
  border-color: var(--color-primary);
}

.card-image-wrap {
  position: relative;
  width: 100%;
  aspect-ratio: 4/5;
  overflow: hidden;
  background-color: var(--blush-bg);
}

.card-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.premium-product-card:hover .card-image {
  transform: scale(1.05);
}

/* Badges */
.card-badge-top-left {
  position: absolute;
  top: 10px;
  left: 10px;
  background-color: #25d366; /* Green discount label */
  color: #ffffff;
  font-size: 0.72rem;
  font-weight: 700;
  padding: 4px 8px;
  border-radius: 4px;
  box-shadow: var(--shadow-sm);
  z-index: 3;
}

.card-badge-top-left.best-seller {
  background-color: var(--color-primary);
}

.card-badge-top-left.badge-sold-out {
  background-color: #1a0f14;
  color: #FDFBF7;
  border: 1px solid #B68D40;
  letter-spacing: 1px;
  font-weight: 800;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
}

.card-badge-top-left.badge-low-stock {
  background: linear-gradient(135deg, #b45309, #d97706);
  color: #ffffff;
  font-weight: 700;
  letter-spacing: 0.5px;
  box-shadow: 0 2px 8px rgba(180, 83, 9, 0.3);
}

.image-sold-out img.card-image {
  filter: grayscale(30%) brightness(0.92);
  opacity: 0.85;
}

.card-sold-out-overlay {
  position: absolute;
  inset: 0;
  background: rgba(18, 10, 14, 0.4);
  backdrop-filter: blur(1.5px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2;
  pointer-events: none;
}

.sold-out-pill-badge {
  background: rgba(26, 15, 20, 0.92);
  color: #ffffff;
  border: 1px solid #B68D40;
  font-family: 'Playfair Display', serif;
  font-size: 0.85rem;
  font-weight: 700;
  letter-spacing: 2px;
  padding: 6px 16px;
  border-radius: 20px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  text-transform: uppercase;
}

.overlay-sold-out-banner {
  color: #ffffff;
  font-size: 0.75rem;
  font-weight: 700;
  letter-spacing: 1px;
  text-align: center;
  padding: 6px 12px;
  background: rgba(0,0,0,0.5);
  border-radius: 12px;
}

.sold-out-text-inline {
  font-size: 0.75rem;
  font-weight: 600;
  color: #b91c1c;
}

.price-muted {
  opacity: 0.6;
}

.mobile-sold-out-badge {
  font-size: 0.7rem;
  font-weight: 700;
  color: #991b1b;
  background: #fee2e2;
  padding: 4px 8px;
  border-radius: 12px;
  letter-spacing: 0.5px;
}

/* Wishlist Heart */
.card-wishlist-btn {
  position: absolute;
  top: 10px;
  right: 10px;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.95);
  color: var(--color-text-secondary);
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: var(--shadow-sm);
  z-index: 3;
  transition: all 0.2s ease;
  cursor: pointer;
}

.card-wishlist-btn:hover {
  transform: scale(1.1);
  color: var(--color-primary);
  background-color: #ffffff;
}

.card-wishlist-btn svg.filled {
  fill: var(--color-primary);
  color: var(--color-primary);
}

/* Desktop Hover Overlay sizes */
.desktop-hover-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(45, 5, 28, 0.9); /* Dark Maroon Transparent */
  backdrop-filter: blur(4px);
  padding: 12px 8px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  transform: translateY(100%);
  opacity: 0;
  transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), opacity 0.2s ease;
  z-index: 4;
}

.premium-product-card:hover .desktop-hover-overlay {
  transform: translateY(0);
  opacity: 1;
}

.overlay-sizes-title {
  color: rgba(255, 255, 255, 0.75);
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 1px;
  margin-bottom: 0.5rem;
  text-align: center;
  display: block;
}

.overlay-sizes-row {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
  justify-content: center;
}

.overlay-size-btn {
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.3);
  color: #ffffff;
  font-size: 0.75rem;
  font-weight: 700;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.overlay-size-btn:hover {
  background: #ffffff;
  color: var(--color-primary);
  transform: scale(1.1);
}

.overlay-size-btn:disabled {
  background: rgba(255, 255, 255, 0.05);
  border-color: rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.3);
  cursor: not-allowed;
  text-decoration: line-through;
}

.overlay-no-variants {
  color: rgba(255, 255, 255, 0.8);
  font-size: 0.8rem;
  font-weight: 600;
}

/* Card details styling */
.card-details-wrap {
  padding: 14px;
  display: flex;
  flex-direction: column;
  flex: 1;
}

.card-product-title {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--color-text-primary);
  line-height: 1.35;
  margin: 0 0 8px 0;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  height: 2.45rem;
}

.card-price-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: auto;
  padding-top: 4px;
  gap: 6px;
}

.price-split-wrap {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  column-gap: 6px;
  row-gap: 2px;
  min-width: 0;
  flex: 1;
}

.card-selling-price {
  font-family: 'Poppins', sans-serif;
  font-size: 1.05rem;
  font-weight: 700;
  color: #5B163A;
  line-height: 1.2;
  white-space: nowrap;
}

.card-mrp-price {
  font-size: 0.8rem;
  text-decoration: line-through;
  color: #9C8A94;
  font-weight: 400;
  white-space: nowrap;
  line-height: 1.2;
}

/* Mobile Quick Add */
.mobile-quick-add-btn {
  background-color: #5B163A;
  color: #ffffff;
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(91, 22, 58, 0.22);
  transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.2s, box-shadow 0.2s;
  flex-shrink: 0;
}

.mobile-quick-add-btn:hover {
  background-color: #4a0e2e;
  transform: scale(1.08);
  box-shadow: 0 4px 12px rgba(91, 22, 58, 0.35);
}

.mobile-quick-add-btn:active {
  background-color: #3b0b24;
  transform: scale(0.92);
}

/* Empty Panel */
.empty-catalog-panel {
  text-align: center;
  padding: 5rem 2rem;
  color: var(--color-text-secondary);
}

.empty-icon {
  font-size: 3rem;
  display: block;
  margin-bottom: var(--spacing-sm);
}

.empty-message {
  margin-bottom: var(--spacing-md);
  font-size: 0.95rem;
}

/* Pagination controls */
.catalog-pagination-wrap {
  display: flex;
  justify-content: center;
  gap: var(--spacing-md);
  margin-top: var(--spacing-xl);
}

.btn-arrow-nav {
  height: 40px;
  border-radius: 20px;
  padding: 0 1.25rem;
  font-weight: 600;
}

.pagination-indicator-text {
  align-self: center;
  font-size: 0.9rem;
  color: var(--color-text-secondary);
}

/* --- Mobile Filter Bar & Redesign overrides --- */
.mobile-only {
  display: none;
}

@media (max-width: 900px) {
  .catalog-container {
    grid-template-columns: 1fr;
  }
  
  .desktop-only {
    display: none !important;
  }
  
  .mobile-only {
    display: flex !important;
  }

  .catalog-grid-header {
    border-bottom: none;
    padding-bottom: 0;
  }

  /* Mobile sticky top filter bar */
  .mobile-filter-bar {
    position: sticky;
    top: 103px;
    margin: -1rem -16px 1.5rem -16px;
    padding: 0 8px;
    display: flex;
    background: rgba(255, 252, 247, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--color-border);
    z-index: 99;
    height: 48px;
    align-items: center;
  }

  .filter-bar-btn {
    flex: 1;
    background: none;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: var(--color-text-secondary);
    font-size: 0.85rem;
    font-weight: 600;
    height: 100%;
    cursor: pointer;
  }

  .filter-bar-btn:active {
    background: var(--blush-bg);
  }

  .filter-bar-divider {
    width: 1px;
    height: 20px;
    background-color: var(--color-border);
  }
}

/* Bottom Sheet Filter System for Mobile */
.bottom-sheet-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1050;
  display: flex;
  align-items: flex-end;
  backdrop-filter: blur(2px);
}

.bottom-sheet-panel {
  background: #ffffff;
  width: 100%;
  max-height: 85vh;
  border-top-left-radius: 20px;
  border-top-right-radius: 20px;
  display: flex;
  flex-direction: column;
  animation: slideUp 0.3s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
  box-shadow: 0 -8px 30px rgba(0,0,0,0.15);
}

@keyframes slideUp {
  from { transform: translateY(100%); }
  to { transform: translateY(0); }
}

.bottom-sheet-header {
  padding: 1rem 1.25rem;
  border-bottom: 1px solid var(--color-border);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.bottom-sheet-title {
  font-family: var(--font-family-heading);
  color: var(--color-primary);
  font-size: 1.15rem;
  font-weight: 700;
  margin: 0;
}

.bottom-sheet-close-btn {
  background: none;
  border: none;
  font-size: 1.2rem;
  cursor: pointer;
  color: var(--color-text-secondary);
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid var(--color-border);
}

.bottom-sheet-body {
  flex: 1;
  overflow-y: auto;
  padding: 1rem 1.25rem;
  display: flex;
  flex-direction: column;
  gap: var(--spacing-sm);
}

.bottom-sheet-footer {
  padding: 1rem 1.25rem;
  border-top: 1px solid var(--color-border);
  display: flex;
  gap: var(--spacing-md);
  background: #fafafa;
}

.sheet-filter-group {
  border-bottom: 1px solid var(--color-border);
  padding-bottom: var(--spacing-sm);
}

.sheet-group-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.5rem 0;
  font-weight: 600;
  color: var(--color-text-primary);
  font-size: 0.95rem;
  cursor: pointer;
}

.sheet-group-body {
  margin-top: 8px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.sheet-radio-label, .sheet-checkbox-label {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 6px 0;
  font-size: 0.9rem;
  color: var(--color-text-secondary);
}

.option-title-text {
  user-select: none;
}

/* Mobile Sort row list */
.mobile-sort-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 1.5rem;
  font-size: 0.95rem;
  color: var(--color-text-primary);
  border-bottom: 1px solid #f9f9f9;
  cursor: pointer;
}

.mobile-sort-row.active {
  color: var(--color-primary);
  font-weight: 700;
  background-color: var(--blush-bg);
}

.sort-tick {
  font-weight: 700;
}

/* Premium Quick View Modal Overlay */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  backdrop-filter: blur(4px);
  z-index: 1100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
}

.modal-panel {
  background: #ffffff;
  width: 100%;
  max-width: 800px;
  border-radius: 16px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.2);
  position: relative;
  overflow: hidden;
  animation: fadeInModal 0.3s ease-out forwards;
}

@keyframes fadeInModal {
  from { transform: scale(0.95); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}

.modal-close-btn {
  position: absolute;
  top: 15px;
  right: 15px;
  background: #ffffff;
  border: 1px solid var(--color-border);
  width: 32px;
  height: 32px;
  border-radius: 50%;
  font-size: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 10;
  color: var(--color-text-secondary);
}

.modal-grid-layout {
  display: grid;
  grid-template-columns: 1fr 1fr;
}

@media (max-width: 768px) {
  .modal-grid-layout {
    grid-template-columns: 1fr;
  }
  .modal-overlay {
    padding: 1rem;
  }
}

.modal-gallery-wrap {
  aspect-ratio: 4/5;
  overflow: hidden;
  background-color: var(--blush-bg);
}

.modal-preview-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.modal-details-wrap {
  padding: var(--spacing-xl);
  display: flex;
  flex-direction: column;
  gap: var(--spacing-sm);
  justify-content: center;
}

.modal-category-label {
  font-size: 0.75rem;
  text-transform: uppercase;
  font-weight: 700;
  letter-spacing: 1px;
  color: var(--color-secondary);
}

.modal-product-title {
  font-family: var(--font-family-heading);
  font-size: 1.4rem;
  color: var(--color-primary);
  font-weight: 700;
  margin: 0;
}

.modal-price-row {
  display: flex;
  align-items: baseline;
  gap: 10px;
}

.modal-sell-price {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--color-primary);
}

.modal-mrp-price {
  font-size: 0.95rem;
  text-decoration: line-through;
  color: var(--color-text-muted);
}

.modal-discount-tag {
  color: #25d366;
  font-weight: 700;
  font-size: 0.85rem;
}

.modal-description-text {
  font-size: 0.88rem;
  color: var(--color-text-secondary);
  line-height: 1.6;
  margin-top: 10px;
}

.modal-actions-group {
  display: flex;
  gap: 12px;
  margin-top: var(--spacing-md);
}

.modal-primary-cta {
  flex: 1.5;
  height: 48px;
  border-radius: 24px;
  justify-content: center;
}

.modal-secondary-cta {
  flex: 1;
  height: 48px;
  border-radius: 24px;
  justify-content: center;
  align-items: center;
  display: inline-flex;
}

/* Card sizes info styles */
.card-sizes-info {
  font-size: 0.72rem;
  color: var(--color-text-muted);
  margin-bottom: 6px;
  display: flex;
  gap: 4px;
  align-items: baseline;
  line-height: 1.2;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.sizes-info-label {
  font-weight: 600;
  color: var(--color-text-secondary);
  flex-shrink: 0;
}

.sizes-info-list {
  font-weight: 500;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* ============================================================
   Premium Dual-Range Price Slider
   ============================================================ */
.price-range-wrapper {
  padding: 8px 2px 4px;
}

.price-range-labels {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.price-label-val {
  font-family: 'Poppins', sans-serif;
  font-size: 0.8rem;
  font-weight: 600;
  color: #6E1F3A;
  background-color: #FAF8F5;
  border: 1px solid #D8C7A3;
  border-radius: 6px;
  padding: 3px 8px;
  min-width: 60px;
  text-align: center;
}

.dual-range-track-wrapper {
  position: relative;
  height: 28px;
  display: flex;
  align-items: center;
}

.range-track-bg {
  position: absolute;
  left: 0; right: 0;
  height: 4px;
  background-color: #E8DED2;
  border-radius: 4px;
  z-index: 0;
}

.range-track-fill {
  position: absolute;
  height: 4px;
  background: linear-gradient(90deg, #6E1F3A, #B68D40);
  border-radius: 4px;
  z-index: 1;
}

.dual-range-input {
  position: absolute;
  width: 100%;
  height: 4px;
  background: transparent;
  pointer-events: none;
  appearance: none;
  -webkit-appearance: none;
  z-index: 2;
  outline: none;
  cursor: pointer;
}

.dual-range-input::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: #6E1F3A;
  border: 3px solid #ffffff;
  box-shadow: 0 2px 8px rgba(110, 31, 58, 0.3);
  pointer-events: all;
  cursor: grab;
  transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.dual-range-input::-webkit-slider-thumb:active {
  cursor: grabbing;
  transform: scale(1.2);
  box-shadow: 0 4px 14px rgba(110, 31, 58, 0.4);
}

.dual-range-input::-moz-range-thumb {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: #6E1F3A;
  border: 3px solid #ffffff;
  box-shadow: 0 2px 8px rgba(110, 31, 58, 0.3);
  pointer-events: all;
  cursor: grab;
}

.price-range-limits {
  display: flex;
  justify-content: space-between;
  font-family: 'Poppins', sans-serif;
  font-size: 0.7rem;
  color: #9c8a94;
  margin-top: 8px;
}

/* ============================================================
   Mobile Categories Bottom Sheet Styles (Desktop Card Parity)
   ============================================================ */
.mobile-categories-sections {
  display: flex;
  flex-direction: column;
  gap: 1.15rem;
}

.mobile-all-categories-btn {
  width: 100%;
  min-height: 48px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem 1rem;
  border-radius: 12px;
  border: 1.5px solid rgba(212, 175, 55, 0.45);
  background: #FCFAF7;
  color: var(--color-primary);
  cursor: pointer;
  transition: all 0.2s ease;
}

.mobile-all-categories-btn.active {
  background: var(--color-primary);
  border-color: var(--color-primary);
  color: #FFFFFF;
}

.mobile-all-categories-btn .all-cat-label {
  font-family: var(--font-family-heading);
  font-size: 0.98rem;
  font-weight: 700;
}

.mobile-all-categories-btn .all-cat-sub {
  font-size: 0.75rem;
  opacity: 0.85;
}

.mobile-cat-section {
  display: flex;
  flex-direction: column;
  gap: 0.6rem;
}

.mobile-cat-section-title {
  font-family: var(--font-family-heading);
  font-size: 1rem;
  font-weight: 700;
  color: var(--color-primary);
  margin: 0;
  cursor: pointer;
}

.mobile-categories-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
}

.mobile-grid-card {
  width: 100%;
  flex: initial;
}

/* Festival Mode - Product Card Discount Badge */
.festive-card-badge {
  font-weight: 700 !important;
  letter-spacing: 0.04em !important;
  border-radius: 6px !important;
  transition: all 0.25s ease !important;
}

.festive-badge--maroon_gold {
  background: linear-gradient(135deg, #6E1F3A 0%, #4A1224 100%) !important;
  color: #F7E7A9 !important;
  border: 1px solid #D4AF37 !important;
  box-shadow: 0 4px 10px rgba(110, 31, 58, 0.35) !important;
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
</style>
