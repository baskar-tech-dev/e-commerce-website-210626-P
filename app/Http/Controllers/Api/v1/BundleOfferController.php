<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\BundleOffer;
use App\Models\ProductVariant;
use App\Services\Promotion\BundlePricingService;
use App\Services\Promotion\PromotionResolutionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BundleOfferController extends Controller
{
    public function __construct(
        protected BundlePricingService $bundlePricingService,
        protected PromotionResolutionService $promotionResolutionService
    ) {}

    /**
     * List currently active and visible bundle offers (optionally filtered by category_id, product_id, or placement).
     */
    public function active(Request $request): JsonResponse
    {
        $categoryId = $request->filled('category_id') ? (int) $request->input('category_id') : null;
        $productId = $request->filled('product_id') ? (int) $request->input('product_id') : null;
        $placement = $request->input('placement');

        $offers = $this->bundlePricingService->getActiveOffers($categoryId)
            ->filter(fn (BundleOffer $o) => $o->is_visible);

        if ($placement === 'home') {
            $offers = $offers->filter(fn (BundleOffer $o) => (bool) $o->show_on_home);
        } elseif ($placement === 'announcement') {
            $offers = $offers->filter(fn (BundleOffer $o) => (bool) $o->show_in_announcement);
        }

        if ($productId) {
            $product = \App\Models\Product::find($productId);
            $offers = $product
                ? $offers->filter(fn (BundleOffer $o) => $this->bundlePricingService->isProductEligible($o, $product))
                : collect();
        }

        return response()->json([
            'success' => true,
            'data' => $offers->values(),
        ]);
    }

    /**
     * Get active bundle offer details by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $offer = BundleOffer::with(['categories:id,name,slug'])
            ->where('slug', $slug)
            ->first();

        if (!$offer || !$offer->isCurrentlyActive()) {
            return response()->json([
                'success' => false,
                'message' => 'This bundle offer is not currently active or has expired.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $offer,
        ]);
    }

    /**
     * Get paginated eligible products & variants for a bundle offer.
     */
    public function products(string $slug, Request $request): JsonResponse
    {
        $offer = BundleOffer::where('slug', $slug)->first();

        if (!$offer || !$offer->isCurrentlyActive()) {
            return response()->json([
                'success' => false,
                'message' => 'This bundle offer is not currently active.',
            ], 404);
        }

        $query = $this->bundlePricingService->getEligibleProductsQuery($offer);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhereHas('variants', fn ($vq) => $vq->where('sku', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('size')) {
            $size = trim($request->input('size'));
            $query->whereHas('variants', fn ($vq) => $vq->where('is_active', true)->where('stock_quantity', '>', 0)->where('size', $size));
        }

        if ($request->filled('color')) {
            $color = trim($request->input('color'));
            $query->whereHas('variants', fn ($vq) => $vq->where('is_active', true)->where('stock_quantity', '>', 0)->where('color', $color));
        }

        $perPage = min(48, max(1, (int) $request->input('per_page', 24)));
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    /**
     * Validate cart items & optional coupon against server-side bundle pricing rules.
     */
    public function validateCart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_variant_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.bundle_offer_id' => 'nullable|integer',
            'items.*.bundle_group_id' => 'nullable|string',
            'coupon_code' => 'nullable|string|max:50',
        ]);

        $user = $request->user('sanctum') ?? auth('sanctum')->user() ?? auth()->user();

        $evaluation = $this->bundlePricingService->evaluateCart($validated['items'], $user);
        $couponResolution = $this->promotionResolutionService->resolveCoupon(
            $evaluation,
            $validated['coupon_code'] ?? null,
            $user?->id
        );

        $netAfterCoupon = max(0, round($evaluation['net_merchandise_total'] - $couponResolution['coupon_discount'], 2));

        return response()->json([
            'success' => true,
            'data' => array_merge($evaluation, [
                'coupon' => $couponResolution['coupon'] ? [
                    'id' => $couponResolution['coupon']->id,
                    'code' => $couponResolution['coupon']->code,
                    'type' => $couponResolution['coupon']->type,
                    'value' => $couponResolution['coupon']->value,
                ] : null,
                'coupon_applied' => $couponResolution['coupon_applied'],
                'coupon_discount' => $couponResolution['coupon_discount'],
                'coupon_message' => $couponResolution['coupon_message'],
                'net_after_coupon' => $netAfterCoupon,
            ]),
        ]);
    }

    /**
     * Validate a completed bundle selection before adding it to the customer's cart.
     */
    public function addBundle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bundle_offer_id' => 'required|integer|exists:bundle_offers,id',
            'items' => 'required|array|min:1',
            'items.*.product_variant_id' => 'required|integer|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $offer = BundleOffer::with(['categories', 'products', 'excludedProducts'])->find($validated['bundle_offer_id']);
        if (!$offer || !$offer->isCurrentlyActive()) {
            return response()->json([
                'success' => false,
                'message' => 'This combo offer has expired. Please refresh the page.',
            ], 422);
        }

        $totalUnits = collect($validated['items'])->sum('quantity');
        if ($totalUnits < $offer->required_quantity) {
            $missing = $offer->required_quantity - $totalUnits;
            return response()->json([
                'success' => false,
                'message' => "Add {$missing} more eligible item to unlock your bundle price.",
            ], 422);
        }

        $user = $request->user('sanctum') ?? auth('sanctum')->user() ?? auth()->user();
        if ($offer->logged_in_only && !$user) {
            return response()->json([
                'success' => false,
                'error_code' => 'login_required',
                'message' => 'Please sign in to your account to add this combo offer.',
            ], 422);
        }

        $taggedItems = array_map(fn ($i) => array_merge($i, ['bundle_offer_id' => $offer->id]), $validated['items']);
        $evaluation = $this->bundlePricingService->evaluateCart($taggedItems, $user);

        if (!$evaluation['is_valid'] || empty($evaluation['bundles'])) {
            $firstWarning = $evaluation['warnings'][0] ?? null;
            $msg = $firstWarning['message'] ?? 'Unable to validate bundle selection. Please check item eligibility and stock.';
            return response()->json([
                'success' => false,
                'error_code' => $firstWarning['code'] ?? 'validation_failed',
                'message' => $msg,
                'warnings' => $evaluation['warnings'],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Combo validated and ready for cart',
            'data' => $evaluation['bundles'][0],
        ]);
    }
}
