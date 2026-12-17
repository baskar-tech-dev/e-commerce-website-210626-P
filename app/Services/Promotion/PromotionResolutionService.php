<?php

namespace App\Services\Promotion;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;

class PromotionResolutionService
{
    /**
     * Resolve coupon eligibility and discount alongside evaluated bundle offers.
     * Prevents unauthorized discount stacking and double-discounting.
     */
    public function resolveCoupon(array $bundleEvaluation, ?string $couponCode, ?int $userId = null): array
    {
        if (empty($couponCode)) {
            return [
                'coupon' => null,
                'coupon_discount' => 0.00,
                'coupon_message' => null,
                'coupon_applied' => false,
            ];
        }

        $coupon = Coupon::where('code', strtoupper(trim($couponCode)))
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->first();

        if (!$coupon) {
            return [
                'coupon' => null,
                'coupon_discount' => 0.00,
                'coupon_message' => 'Coupon not found or inactive.',
                'coupon_applied' => false,
            ];
        }

        if (!is_null($coupon->max_uses_total) && $coupon->times_used >= $coupon->max_uses_total) {
            return [
                'coupon' => null,
                'coupon_discount' => 0.00,
                'coupon_message' => 'Coupon usage limit has been reached.',
                'coupon_applied' => false,
            ];
        }

        if (!is_null($coupon->max_uses_per_user) && $userId) {
            $userUsages = CouponUsage::where('coupon_id', $coupon->id)
                ->where('user_id', $userId)
                ->count();
            if ($userUsages >= $coupon->max_uses_per_user) {
                return [
                    'coupon' => null,
                    'coupon_discount' => 0.00,
                    'coupon_message' => 'You have already reached the usage limit for this coupon.',
                    'coupon_applied' => false,
                ];
            }
        }

        if ($coupon->first_order_only && $userId) {
            $hasPreviousOrders = Order::where('user_id', $userId)
                ->where('payment_status', 'paid')
                ->exists();
            if ($hasPreviousOrders) {
                return [
                    'coupon' => null,
                    'coupon_discount' => 0.00,
                    'coupon_message' => 'This coupon is valid only on your first order.',
                    'coupon_applied' => false,
                ];
            }
        }

        $hasBundles = !empty($bundleEvaluation['bundles']);
        $allBundlesAllowCoupon = collect($bundleEvaluation['bundles'])->every(fn ($b) => !empty($b['allow_coupon_combination']));

        // Determine eligible base amount for the coupon
        if ($hasBundles && (!$coupon->is_combinable || !$allBundlesAllowCoupon)) {
            $eligibleBase = (float) ($bundleEvaluation['ungrouped_total'] ?? 0);
            if ($eligibleBase <= 0) {
                return [
                    'coupon' => null,
                    'coupon_discount' => 0.00,
                    'coupon_message' => 'Coupon cannot be combined with active bundle offer items.',
                    'coupon_applied' => false,
                ];
            }
        } else {
            // Apply coupon only on post-bundle net merchandise total (never double-discounting)
            $eligibleBase = (float) ($bundleEvaluation['net_merchandise_total'] ?? 0);
        }

        if ($eligibleBase < (float) ($coupon->min_order_value ?? 0)) {
            return [
                'coupon' => null,
                'coupon_discount' => 0.00,
                'coupon_message' => 'Minimum eligible order value of ₹' . $coupon->min_order_value . ' required for this coupon.',
                'coupon_applied' => false,
            ];
        }

        $discount = 0.00;
        if ($coupon->type === 'percentage') {
            $discount = round(($eligibleBase * (float) $coupon->value) / 100, 2);
            if ($coupon->max_discount) {
                $discount = min($discount, (float) $coupon->max_discount);
            }
        } else {
            $discount = min((float) $coupon->value, $eligibleBase);
        }

        return [
            'coupon' => $coupon,
            'coupon_discount' => round($discount, 2),
            'coupon_message' => null,
            'coupon_applied' => $discount > 0,
        ];
    }
}
