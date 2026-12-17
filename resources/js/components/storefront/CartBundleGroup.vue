<template>
  <div class="cart-bundle-group">
    <div class="cart-bundle-group__header">
      <div>
        <span class="cart-bundle-group__badge">COMBO OFFER</span>
        <h3 class="cart-bundle-group__title">{{ bundle.campaign_name }}</h3>
      </div>
      <div class="cart-bundle-group__pricing">
        <span class="cart-bundle-group__regular">₹{{ Number(bundle.original_amount).toLocaleString('en-IN') }}</span>
        <span class="cart-bundle-group__promo">₹{{ Number(bundle.promotional_amount).toLocaleString('en-IN') }}</span>
      </div>
    </div>

    <div class="cart-bundle-group__items">
      <div v-for="item in bundle.items" :key="item.product_variant_id" class="cart-bundle-group__row">
        <img :src="item.image || 'https://via.placeholder.com/48'" alt="" class="cart-bundle-group__img" />
        <div class="cart-bundle-group__info">
          <div class="cart-bundle-group__name">{{ item.name }}</div>
          <div class="cart-bundle-group__meta">
            Size: {{ item.size || 'OS' }} <span v-if="item.color">| Color: {{ item.color }}</span> · Qty: {{ item.quantity }}
          </div>
        </div>
        <div class="cart-bundle-group__line-price">
          ₹{{ Number(item.line_gross).toLocaleString('en-IN') }}
        </div>
      </div>
    </div>

    <div class="cart-bundle-group__footer">
      <span>Bundle Savings Applied</span>
      <span class="cart-bundle-group__savings">− ₹{{ Number(bundle.discount_amount).toLocaleString('en-IN') }}</span>
    </div>
  </div>
</template>

<script setup>
defineProps({
  bundle: { type: Object, required: true },
});
</script>

<style scoped>
.cart-bundle-group {
  background: #FFFDF9;
  border: 1px solid rgba(212, 175, 55, 0.5);
  border-radius: 14px;
  padding: 16px;
  margin-bottom: 16px;
}
.cart-bundle-group__header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  padding-bottom: 12px;
  border-bottom: 1px solid #EFEAE2;
  margin-bottom: 12px;
}
.cart-bundle-group__badge {
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  color: #800020;
  background: rgba(212, 175, 55, 0.22);
  padding: 2px 8px;
  border-radius: 99px;
}
.cart-bundle-group__title {
  font-family: 'Playfair Display', serif;
  font-size: 1.05rem;
  font-weight: 700;
  color: #1F2937;
  margin: 4px 0 0;
}
.cart-bundle-group__pricing {
  text-align: right;
}
.cart-bundle-group__regular {
  font-size: 0.82rem;
  color: #9CA3AF;
  text-decoration: line-through;
  margin-right: 6px;
}
.cart-bundle-group__promo {
  font-size: 1.15rem;
  font-weight: 800;
  color: #800020;
}
.cart-bundle-group__items {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.cart-bundle-group__row {
  display: flex;
  align-items: center;
  gap: 12px;
}
.cart-bundle-group__img {
  width: 44px;
  height: 52px;
  object-fit: cover;
  border-radius: 6px;
}
.cart-bundle-group__info {
  flex: 1;
}
.cart-bundle-group__name {
  font-size: 0.88rem;
  font-weight: 600;
  color: #1F2937;
}
.cart-bundle-group__meta {
  font-size: 0.76rem;
  color: #6B7280;
}
.cart-bundle-group__line-price {
  font-size: 0.85rem;
  color: #6B7280;
}
.cart-bundle-group__footer {
  margin-top: 12px;
  padding-top: 10px;
  border-top: 1px dashed #E5E7EB;
  display: flex;
  justify-content: space-between;
  font-size: 0.85rem;
  font-weight: 700;
  color: #0E6245;
}
</style>
