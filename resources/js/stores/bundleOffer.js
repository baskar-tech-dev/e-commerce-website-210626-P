import { defineStore } from 'pinia';
import axios from 'axios';

export const useBundleOfferStore = defineStore('bundleOffer', {
  state: () => ({
    activeOffers: [],
    currentOffer: null,
    selectedItems: [], // Array of { uid, product_id, product_uuid, product_variant_id, name, sku, size, color, selling_price, mrp, image, stock_quantity }
    cartEvaluation: null,
    evaluatingCart: false,
  }),

  getters: {
    selectedCount: (state) => state.selectedItems.length,
    requiredQuantity: (state) => state.currentOffer?.required_quantity || 3,
    isBundleComplete: (state) => {
      const req = state.currentOffer?.required_quantity || 3;
      return state.selectedItems.length >= req;
    },
    regularSelectedTotal: (state) => {
      return state.selectedItems.reduce((sum, item) => sum + Number(item.selling_price || 0), 0);
    },
  },

  actions: {
    async fetchActiveOffers(categoryId = null) {
      try {
        const params = categoryId ? { category_id: categoryId } : {};
        const res = await axios.get('/api/bundle-offers/active', { params });
        if (res.data?.success) {
          this.activeOffers = res.data.data || [];
        }
      } catch (e) {
        this.activeOffers = [];
      }
    },

    async fetchOfferBySlug(slug) {
      const res = await axios.get(`/api/bundle-offers/${slug}`);
      if (res.data?.success) {
        this.currentOffer = res.data.data;
        this.selectedItems = [];
      }
      return this.currentOffer;
    },

    addItemToBundle(item) {
      const req = this.requiredQuantity;
      if (this.selectedItems.length >= req) {
        return false;
      }
      if (!this.currentOffer?.allow_duplicate_products && this.selectedItems.some(i => i.product_id === item.product_id)) {
        return false;
      }
      this.selectedItems.push({
        ...item,
        uid: `${item.product_variant_id}_${Date.now()}_${Math.random().toString(36).slice(2, 7)}`,
      });
      return true;
    },

    removeItemFromBundle(uid) {
      const idx = this.selectedItems.findIndex(i => i.uid === uid);
      if (idx >= 0) {
        this.selectedItems.splice(idx, 1);
      }
    },

    replaceItemInBundle(uid, newItem) {
      const idx = this.selectedItems.findIndex(i => i.uid === uid);
      if (idx >= 0) {
        this.selectedItems.splice(idx, 1, {
          ...newItem,
          uid,
        });
      }
    },

    clearSelection() {
      this.selectedItems = [];
    },

    async validateCartWithServer(cartItems, couponCode = null) {
      if (!cartItems || cartItems.length === 0) {
        this.cartEvaluation = null;
        return null;
      }
      this.evaluatingCart = true;
      try {
        const payload = {
          items: cartItems.map(i => ({
            product_variant_id: i.product_variant_id,
            quantity: i.quantity,
            bundle_offer_id: i.bundle_offer_id || null,
            bundle_group_id: i.bundle_group_id || null,
          })),
          coupon_code: couponCode || null,
        };
        const res = await axios.post('/api/bundle-offers/validate', payload);
        if (res.data?.success) {
          this.cartEvaluation = res.data.data;
        }
        return this.cartEvaluation;
      } catch (e) {
        return null;
      } finally {
        this.evaluatingCart = false;
      }
    },
  },
});
