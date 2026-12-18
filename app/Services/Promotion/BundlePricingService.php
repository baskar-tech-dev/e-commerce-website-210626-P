<?php

namespace App\Services\Promotion;

use App\Models\BundleOffer;
use App\Models\BundleOfferRedemption;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BundlePricingService
{
    /**
     * Get all currently active bundle offers (cached, always re-validated against server time).
     */
    public function getActiveOffers(?int $categoryId = null): Collection
    {
        $candidates = Cache::remember(BundleOffer::CACHE_KEY_ACTIVE, 60, function () {
            return BundleOffer::with(['categories:id,name,parent_id', 'products:id', 'excludedProducts:id'])
                ->where('status', BundleOffer::STATUS_ACTIVE)
                ->orderBy('priority')
                ->orderBy('id')
                ->get();
        });

        $active = $candidates->filter(fn (BundleOffer $offer) => $offer->isCurrentlyActive())->values();

        if ($categoryId) {
            $active = $active->filter(function (BundleOffer $offer) use ($categoryId) {
                if ($offer->eligibility_type === 'category') {
                    $offerCatIds = $this->expandCategoryIds($offer->categories->pluck('id')->all());
                    return in_array($categoryId, $offerCatIds, true);
                }
                return false;
            })->values();
        }

        return $active;
    }

    /**
     * Expand parent category IDs to include their active child category IDs.
     */
    public function expandCategoryIds(array $categoryIds): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $childIds = Category::whereIn('parent_id', $categoryIds)
            ->where('is_active', true)
            ->pluck('id')
            ->all();

        return array_values(array_unique(array_merge($categoryIds, $childIds)));
    }

    /**
     * Build an Eloquent query for products eligible for a given BundleOffer.
     */
    public function getEligibleProductsQuery(BundleOffer $offer): Builder
    {
        $query = Product::with(['category', 'images', 'variants' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order');
        }]);

        if ($offer->require_active_products) {
            $query->active();
        }

        if ($offer->eligibility_type === 'category') {
            $categoryIds = $this->expandCategoryIds($offer->categories()->pluck('categories.id')->all());
            if (empty($categoryIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('category_id', $categoryIds);
            }
        } else {
            $productIds = $offer->products()->pluck('products.id')->all();
            if (empty($productIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('id', $productIds);
            }
        }

        $excludedIds = $offer->excludedProducts()->pluck('products.id')->all();
        if (!empty($excludedIds)) {
            $query->whereNotIn('id', $excludedIds);
        }

        if (!is_null($offer->min_product_price)) {
            $query->where('selling_price', '>=', (float) $offer->min_product_price);
        }

        if (!is_null($offer->max_product_price)) {
            $query->where('selling_price', '<=', (float) $offer->max_product_price);
        }

        if ($offer->require_in_stock_variants) {
            $query->whereHas('variants', function ($q) {
                $q->where('is_active', true)->where('stock_quantity', '>', 0);
            });
        }

        return $query;
    }

    /**
     * Check if a specific product is eligible for the given BundleOffer.
     */
    public function isProductEligible(BundleOffer $offer, Product $product): bool
    {
        if ($offer->require_active_products && !$product->is_active) {
            return false;
        }

        $excludedIds = $offer->excludedProducts->pluck('id')->all();
        if (in_array($product->id, $excludedIds, true)) {
            return false;
        }

        $price = (float) $product->selling_price;
        if (!is_null($offer->min_product_price) && $price < (float) $offer->min_product_price) {
            return false;
        }
        if (!is_null($offer->max_product_price) && $price > (float) $offer->max_product_price) {
            return false;
        }

        if ($offer->eligibility_type === 'category') {
            $categoryIds = $this->expandCategoryIds($offer->categories->pluck('id')->all());
            return in_array((int) $product->category_id, $categoryIds, true);
        }

        $productIds = $offer->products->pluck('id')->all();
        return in_array($product->id, $productIds, true);
    }

    /**
     * Evaluate cart items against active bundle offers on the server.
     * Never trusts frontend prices, discounts, or campaign status.
     */
    public function evaluateCart(array $cartItems, ?User $user = null): array
    {
        $warnings = [];
        $hintedOfferIds = [];

        $normalized = [];
        foreach ($cartItems as $rawItem) {
            $variantId = (int) ($rawItem['product_variant_id'] ?? 0);
            $qty = max(0, (int) ($rawItem['quantity'] ?? 0));
            if ($variantId <= 0 || $qty <= 0) {
                continue;
            }
            if (!empty($rawItem['bundle_offer_id'])) {
                $hintedOfferIds[] = (int) $rawItem['bundle_offer_id'];
            }
            $normalized[] = [
                'product_variant_id' => $variantId,
                'quantity' => $qty,
                'bundle_offer_id' => !empty($rawItem['bundle_offer_id']) ? (int) $rawItem['bundle_offer_id'] : null,
                'bundle_group_id' => $rawItem['bundle_group_id'] ?? null,
            ];
        }

        $variantIds = array_values(array_unique(array_column($normalized, 'product_variant_id')));
        $variants = ProductVariant::with(['product.category', 'product.images', 'images'])
            ->whereIn('id', $variantIds)
            ->get()
            ->keyBy('id');

        // Expand into unit pool (preserving line item reference) and check stock
        $unitPool = [];
        $requestedTotalsByVariant = [];
        $hasUnavailableStock = false;

        foreach ($normalized as $lineIndex => $line) {
            $variant = $variants->get($line['product_variant_id']);
            if (!$variant || !$variant->product || !$variant->is_active || !$variant->product->is_active) {
                $hasUnavailableStock = true;
                $warnings[] = [
                    'code' => 'variant_unavailable',
                    'message' => 'One of your selected products is no longer available. Please choose another item.',
                    'product_variant_id' => $line['product_variant_id'],
                ];
                continue;
            }

            $requestedTotalsByVariant[$variant->id] = ($requestedTotalsByVariant[$variant->id] ?? 0) + $line['quantity'];
            if ($variant->stock_quantity < $requestedTotalsByVariant[$variant->id]) {
                $hasUnavailableStock = true;
                $warnings[] = [
                    'code' => 'insufficient_stock',
                    'message' => 'One of your selected products is no longer available. Please choose another item.',
                    'product_variant_id' => $variant->id,
                    'sku' => $variant->sku,
                ];
            }

            $unitPrice = (float) ($variant->selling_price ?? $variant->product->selling_price);
            $unitMrp = (float) ($variant->mrp ?? $variant->product->mrp ?? $unitPrice);

            for ($u = 0; $u < $line['quantity']; $u++) {
                $unitPool[] = [
                    'uid' => "{$lineIndex}_{$u}",
                    'line_index' => $lineIndex,
                    'variant' => $variant,
                    'product' => $variant->product,
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'unit_price_paise' => (int) round($unitPrice * 100),
                    'unit_mrp_paise' => (int) round($unitMrp * 100),
                    'hinted_offer_id' => $line['bundle_offer_id'],
                    'consumed' => false,
                ];
            }
        }

        // Check if any hinted offer has expired or been disabled
        $hintedOfferIds = array_values(array_unique($hintedOfferIds));
        if (!empty($hintedOfferIds)) {
            $hintedOffers = BundleOffer::whereIn('id', $hintedOfferIds)->get();
            foreach ($hintedOffers as $hOffer) {
                if (!$hOffer->isCurrentlyActive()) {
                    $warnings[] = [
                        'code' => 'offer_expired',
                        'bundle_offer_id' => $hOffer->id,
                        'message' => 'This combo offer has expired. Your cart has been updated with the current product prices.',
                    ];
                }
            }
        }

        $cartGrossPaise = array_sum(array_column($unitPool, 'unit_price_paise'));
        $activeOffers = $this->getActiveOffers();

        $bundles = [];
        $totalBundleDiscountPaise = 0;

        foreach ($activeOffers as $offer) {
            // Customer & restriction checks
            if ($offer->logged_in_only && !$user) {
                $hasHint = collect($unitPool)->contains(fn ($u) => $u['hinted_offer_id'] === $offer->id);
                if ($hasHint) {
                    $warnings[] = [
                        'code' => 'login_required',
                        'bundle_offer_id' => $offer->id,
                        'message' => 'Please sign in to your account to unlock this combo offer.',
                    ];
                }
                continue;
            }
            if (!empty($offer->eligible_customer_ids) && (!$user || !in_array((int) $user->id, array_map('intval', $offer->eligible_customer_ids), true))) {
                continue;
            }
            if (!is_null($offer->min_cart_value) && ($cartGrossPaise / 100) < (float) $offer->min_cart_value) {
                $hasHint = collect($unitPool)->contains(fn ($u) => $u['hinted_offer_id'] === $offer->id);
                if ($hasHint) {
                    $warnings[] = [
                        'code' => 'min_cart_value_not_met',
                        'bundle_offer_id' => $offer->id,
                        'message' => 'Minimum order value of ₹' . $offer->min_cart_value . ' required for this combo.',
                    ];
                }
                continue;
            }

            // Remaining redemption caps
            $maxAllowedByCaps = PHP_INT_MAX;
            if (!is_null($offer->max_redemptions)) {
                $usedTotal = (int) BundleOfferRedemption::where('bundle_offer_id', $offer->id)->sum('bundle_count');
                $maxAllowedByCaps = min($maxAllowedByCaps, max(0, $offer->max_redemptions - $usedTotal));
            }
            if (!is_null($offer->max_bundles_per_customer) && $user) {
                $usedCustomer = (int) BundleOfferRedemption::where('bundle_offer_id', $offer->id)
                    ->where('customer_id', $user->id)
                    ->sum('bundle_count');
                $maxAllowedByCaps = min($maxAllowedByCaps, max(0, $offer->max_bundles_per_customer - $usedCustomer));
            }
            if (!$offer->allow_multiple_bundles) {
                $maxAllowedByCaps = min($maxAllowedByCaps, 1);
            }
            if (!is_null($offer->max_bundles_per_order)) {
                $maxAllowedByCaps = min($maxAllowedByCaps, (int) $offer->max_bundles_per_order);
            }

            if ($maxAllowedByCaps <= 0) {
                continue;
            }

            // Gather unconsumed eligible units for this offer
            $eligibleUnitIndices = [];
            foreach ($unitPool as $idx => $unit) {
                if ($unit['consumed']) {
                    continue;
                }
                if ($this->isProductEligible($offer, $unit['product'])) {
                    $eligibleUnitIndices[] = $idx;
                }
            }

            $reqQty = $this->resolveRequiredQuantity($offer);
            if ($reqQty <= 0) {
                continue;
            }

            $eligibleCount = count($eligibleUnitIndices);
            if ($eligibleCount === 0) {
                continue;
            }

            // Sort eligible units: if fixed_bundle, prioritize hinted items first, then higher price to maximize customer value cleanly
            usort($eligibleUnitIndices, function ($a, $b) use ($unitPool, $offer) {
                $aHint = $unitPool[$a]['hinted_offer_id'] === $offer->id ? 0 : 1;
                $bHint = $unitPool[$b]['hinted_offer_id'] === $offer->id ? 0 : 1;
                if ($aHint !== $bHint) {
                    return $aHint <=> $bHint;
                }
                return $unitPool[$b]['unit_price_paise'] <=> $unitPool[$a]['unit_price_paise'];
            });

            $formedBundlesForOffer = 0;
            $remainingPool = $eligibleUnitIndices;

            while ($formedBundlesForOffer < $maxAllowedByCaps && count($remainingPool) >= $reqQty) {
                $sliceIndices = [];
                $usedProductIds = [];
                $nextRemaining = [];

                foreach ($remainingPool as $uIdx) {
                    if (count($sliceIndices) < $reqQty) {
                        $pid = $unitPool[$uIdx]['product_id'];
                        if ($offer->allow_duplicate_products || !in_array($pid, $usedProductIds, true)) {
                            $sliceIndices[] = $uIdx;
                            $usedProductIds[] = $pid;
                            continue;
                        }
                    }
                    $nextRemaining[] = $uIdx;
                }

                if (count($sliceIndices) < $reqQty) {
                    break;
                }

                $remainingPool = $nextRemaining;
                $formedBundlesForOffer++;

                $bundleOriginalPaise = 0;
                $unitPricesInBundle = [];

                foreach ($sliceIndices as $uIdx) {
                    $unitPool[$uIdx]['consumed'] = true;
                    $bundleOriginalPaise += $unitPool[$uIdx]['unit_price_paise'];
                    $unitPricesInBundle[] = $unitPool[$uIdx]['unit_price_paise'];
                }

                $bundlePromoPaise = $this->calculateBundlePromotionalPaise($offer, $bundleOriginalPaise, $unitPricesInBundle);
                $bundlePromoPaise = min($bundleOriginalPaise, max(0, $bundlePromoPaise));
                $bundleDiscountPaise = $bundleOriginalPaise - $bundlePromoPaise;

                $groupedLines = $this->groupUnitsWithAllocatedDiscount($sliceIndices, $unitPool, $bundleDiscountPaise);
                $totalBundleDiscountPaise += $bundleDiscountPaise;

                $bundles[] = [
                    'bundle_group_uid' => (string) Str::uuid(),
                    'bundle_offer_id' => $offer->id,
                    'slug' => $offer->slug,
                    'campaign_name' => $offer->name,
                    'customer_title' => $offer->customer_title,
                    'offer_type' => $offer->offer_type,
                    'required_quantity' => $reqQty,
                    'bundle_count' => 1,
                    'allow_coupon_combination' => (bool) $offer->allow_coupon_combination,
                    'allow_product_discount_combination' => (bool) $offer->allow_product_discount_combination,
                    'original_amount' => round($bundleOriginalPaise / 100, 2),
                    'promotional_amount' => round($bundlePromoPaise / 100, 2),
                    'discount_amount' => round($bundleDiscountPaise / 100, 2),
                    'items' => $groupedLines,
                ];
            }

            if ($formedBundlesForOffer === 0) {
                $distinctProductCount = count(array_unique(array_map(fn ($i) => $unitPool[$i]['product_id'], $eligibleUnitIndices)));
                if ($eligibleCount >= $reqQty && !$offer->allow_duplicate_products && $distinctProductCount < $reqQty) {
                    $warnings[] = [
                        'code' => 'duplicate_product_not_allowed',
                        'bundle_offer_id' => $offer->id,
                        'message' => "Please select {$reqQty} different products to unlock this combo (same product in different sizes is not eligible).",
                    ];
                } else {
                    $missing = $reqQty - ($offer->allow_duplicate_products ? $eligibleCount : $distinctProductCount);
                    if ($missing > 0) {
                        $warnings[] = [
                            'code' => 'bundle_incomplete',
                            'bundle_offer_id' => $offer->id,
                            'missing_quantity' => $missing,
                            'message' => "Add {$missing} more eligible item to unlock your bundle price.",
                        ];
                    }
                }
            }
        }

        // Collect remaining ungrouped units
        $ungroupedUnits = array_filter($unitPool, fn ($u) => !$u['consumed']);
        $ungroupedItems = $this->groupUnitsWithAllocatedDiscount(array_keys($ungroupedUnits), $unitPool, 0);
        $ungroupedTotalPaise = array_sum(array_column($ungroupedUnits, 'unit_price_paise'));

        $regularTotalPaise = $cartGrossPaise;
        $netMerchandisePaise = max(0, $regularTotalPaise - $totalBundleDiscountPaise);

        return [
            'is_valid' => !$hasUnavailableStock,
            'bundles' => $bundles,
            'ungrouped_items' => $ungroupedItems,
            'regular_total' => round($regularTotalPaise / 100, 2),
            'bundle_discount_total' => round($totalBundleDiscountPaise / 100, 2),
            'ungrouped_total' => round($ungroupedTotalPaise / 100, 2),
            'net_merchandise_total' => round($netMerchandisePaise / 100, 2),
            'warnings' => $warnings,
        ];
    }

    private function resolveRequiredQuantity(BundleOffer $offer): int
    {
        if ($offer->offer_type === BundleOffer::OFFER_TYPE_BUY_X_GET_Y) {
            $buy = (int) ($offer->buy_quantity ?? 2);
            $get = (int) ($offer->get_quantity ?? 1);
            return max(1, $buy + $get);
        }

        return max(1, (int) $offer->required_quantity);
    }

    private function calculateBundlePromotionalPaise(BundleOffer $offer, int $originalPaise, array $unitPricesPaise): int
    {
        if ($offer->offer_type === BundleOffer::OFFER_TYPE_FIXED_BUNDLE) {
            return (int) round(((float) $offer->bundle_price) * 100);
        }

        if ($offer->offer_type === BundleOffer::OFFER_TYPE_BUY_X_GET_Y) {
            sort($unitPricesPaise);
            $getQty = max(1, (int) ($offer->get_quantity ?? 1));
            $discountPct = $offer->discount_value !== null ? min(100, max(0, (float) $offer->discount_value)) : 100.0;
            $freeUnitsPaise = array_sum(array_slice($unitPricesPaise, 0, $getQty));
            $discountPaise = (int) round(($freeUnitsPaise * $discountPct) / 100);
            return max(0, $originalPaise - $discountPaise);
        }

        if ($offer->offer_type === BundleOffer::OFFER_TYPE_QUANTITY_DISCOUNT) {
            if ($offer->discount_type === 'flat') {
                $discountPaise = (int) round(((float) $offer->discount_value) * 100);
                return max(0, $originalPaise - $discountPaise);
            }
            $pct = min(100, max(0, (float) ($offer->discount_value ?? 0)));
            $discountPaise = (int) round(($originalPaise * $pct) / 100);
            return max(0, $originalPaise - $discountPaise);
        }

        return $originalPaise;
    }

    /**
     * Group unit indices by product_variant_id and distribute totalDiscountPaise proportionally without rounding loss.
     */
    private function groupUnitsWithAllocatedDiscount(array $unitIndices, array $unitPool, int $totalDiscountPaise): array
    {
        if (empty($unitIndices)) {
            return [];
        }

        $grouped = [];
        $totalGrossPaise = 0;

        foreach ($unitIndices as $idx) {
            $u = $unitPool[$idx];
            $vid = $u['product_variant_id'];
            $totalGrossPaise += $u['unit_price_paise'];

            if (!isset($grouped[$vid])) {
                $variant = $u['variant'];
                $product = $u['product'];
                $image = $variant->images->first()?->url ?? $product->primary_image_url;

                $grouped[$vid] = [
                    'product_id' => $product->id,
                    'product_uuid' => $product->uuid,
                    'product_variant_id' => $vid,
                    'name' => $product->name,
                    'sku' => $variant->sku,
                    'size' => $variant->size,
                    'color' => $variant->color,
                    'color_code' => $variant->color_code,
                    'image' => $image,
                    'quantity' => 0,
                    'unit_price' => round($u['unit_price_paise'] / 100, 2),
                    'unit_mrp' => round($u['unit_mrp_paise'] / 100, 2),
                    'gst_rate' => (float) ($product->gst_rate > 0 ? $product->gst_rate : 5.00),
                    'line_gross_paise' => 0,
                    'bundle_discount_paise' => 0,
                ];
            }

            $grouped[$vid]['quantity']++;
            $grouped[$vid]['line_gross_paise'] += $u['unit_price_paise'];
        }

        $lines = array_values($grouped);
        $allocatedSoFar = 0;
        $count = count($lines);

        foreach ($lines as $i => &$line) {
            if ($totalDiscountPaise > 0 && $totalGrossPaise > 0) {
                if ($i === $count - 1) {
                    $lineDiscountPaise = $totalDiscountPaise - $allocatedSoFar;
                } else {
                    $lineDiscountPaise = (int) round(($totalDiscountPaise * $line['line_gross_paise']) / $totalGrossPaise);
                    $allocatedSoFar += $lineDiscountPaise;
                }
            } else {
                $lineDiscountPaise = 0;
            }

            $line['line_gross'] = round($line['line_gross_paise'] / 100, 2);
            $line['bundle_discount'] = round($lineDiscountPaise / 100, 2);
            $line['line_net'] = round(max(0, $line['line_gross_paise'] - $lineDiscountPaise) / 100, 2);
            unset($line['line_gross_paise'], $line['bundle_discount_paise']);
        }

        return $lines;
    }

    /**
     * Record BundleOfferRedemption rows idempotently for an order's bundle groups.
     */
    public function recordRedemptionsForOrder(\App\Models\Order $order): void
    {
        $groups = $order->bundleGroups()->get();
        if ($groups->isEmpty()) {
            return;
        }

        // Aggregate per bundle_offer_id in case multiple bundle groups of the same offer exist in one order
        $byOffer = $groups->groupBy('bundle_offer_id');

        foreach ($byOffer as $offerId => $offerGroups) {
            if (!$offerId) {
                continue;
            }

            BundleOfferRedemption::firstOrCreate(
                [
                    'bundle_offer_id' => $offerId,
                    'order_id' => $order->id,
                ],
                [
                    'customer_id' => $order->user_id,
                    'bundle_count' => (int) $offerGroups->sum('bundle_count'),
                    'original_amount' => round((float) $offerGroups->sum('original_amount'), 2),
                    'discount_amount' => round((float) $offerGroups->sum('discount_amount'), 2),
                    'promotional_amount' => round((float) $offerGroups->sum('promotional_amount'), 2),
                    'redeemed_at' => now(),
                ]
            );
        }
    }
}
