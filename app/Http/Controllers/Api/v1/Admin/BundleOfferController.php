<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
use App\Models\BundleOffer;
use App\Models\BundleOfferRedemption;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Support\CdnUrl;
use Exception;

class BundleOfferController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = BundleOffer::with(['categories:id,name', 'products:id,name', 'excludedProducts:id,name'])
                ->withCount(['redemptions as usage_count' => function ($q) {
                    $q->whereHas('order', fn ($oq) => $oq->where('payment_status', 'paid'));
                }]);

            if ($request->filled('search')) {
                $search = trim($request->input('search'));
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('internal_reference', 'like', "%{$search}%")
                        ->orWhere('customer_title', 'like', "%{$search}%");
                });
            }

            if ($request->filled('offer_type')) {
                $query->where('offer_type', $request->input('offer_type'));
            }

            if ($request->filled('category_id')) {
                $catId = (int) $request->input('category_id');
                $query->whereHas('categories', fn ($q) => $q->where('categories.id', $catId));
            }

            if ($request->filled('start_from')) {
                $query->where('start_at', '>=', Carbon::parse($request->input('start_from'))->startOfDay()->utc());
            }

            if ($request->filled('end_to')) {
                $query->where('end_at', '<=', Carbon::parse($request->input('end_to'))->endOfDay()->utc());
            }

            if ($request->filled('status')) {
                $status = $request->input('status');
                $now = Carbon::now('UTC');
                if ($status === 'draft') {
                    $query->where('status', BundleOffer::STATUS_DRAFT);
                } elseif ($status === 'disabled') {
                    $query->where('status', BundleOffer::STATUS_DISABLED);
                } elseif ($status === 'scheduled') {
                    $query->where('status', BundleOffer::STATUS_ACTIVE)->where('start_at', '>', $now);
                } elseif ($status === 'expired') {
                    $query->where('status', BundleOffer::STATUS_ACTIVE)->where('end_at', '<', $now);
                } elseif ($status === 'active') {
                    $query->currentlyActive();
                }
            }

            $sortBy = in_array($request->input('sort_by'), ['name', 'created_at', 'start_at', 'end_at', 'priority', 'bundle_price'], true)
                ? $request->input('sort_by')
                : 'created_at';
            $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';
            $query->orderBy($sortBy, $sortDir);

            $perPage = min(100, max(1, (int) $request->input('per_page', 15)));
            $offers = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $offers->items(),
                'meta' => [
                    'current_page' => $offers->currentPage(),
                    'last_page' => $offers->lastPage(),
                    'per_page' => $offers->perPage(),
                    'total' => $offers->total(),
                ],
            ]);
        } catch (Exception $e) {
            Log::error('Admin BundleOfferController@index failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to load bundle offers'], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateOfferPayload($request);

        DB::beginTransaction();
        try {
            $tz = $validated['timezone'] ?? 'Asia/Kolkata';
            $payload = $this->preparePersistencePayload($validated, $tz);
            $payload['created_by'] = auth()->id();
            $payload['updated_by'] = auth()->id();

            $offer = BundleOffer::create($payload);
            $this->syncRelations($offer, $validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Bundle offer created successfully',
                'data' => $offer->load(['categories:id,name', 'products:id,name', 'excludedProducts:id,name']),
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Admin BundleOfferController@store failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to create bundle offer: ' . $e->getMessage()], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        $offer = BundleOffer::with(['categories:id,name', 'products:id,name,selling_price,mrp', 'excludedProducts:id,name'])->find($id);

        if (!$offer) {
            return response()->json(['success' => false, 'message' => 'Bundle offer not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $offer,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $offer = BundleOffer::find($id);
        if (!$offer) {
            return response()->json(['success' => false, 'message' => 'Bundle offer not found'], 404);
        }

        $validated = $this->validateOfferPayload($request, $id);

        DB::beginTransaction();
        try {
            $tz = $validated['timezone'] ?? ($offer->timezone ?: 'Asia/Kolkata');
            $payload = $this->preparePersistencePayload($validated, $tz);
            $payload['updated_by'] = auth()->id();

            $offer->update($payload);
            $this->syncRelations($offer, $validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Bundle offer updated successfully',
                'data' => $offer->fresh(['categories:id,name', 'products:id,name', 'excludedProducts:id,name']),
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Admin BundleOfferController@update failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update bundle offer: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        $offer = BundleOffer::find($id);
        if (!$offer) {
            return response()->json(['success' => false, 'message' => 'Bundle offer not found'], 404);
        }

        $offer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bundle offer deleted successfully',
        ]);
    }

    public function uploadBanner(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        $file = $request->file('image');
        $filename = 'bundle_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('bundle_banners', $filename, 'public');
        $url = Storage::url($path);

        return response()->json([
            'success' => true,
            'message' => 'Banner image uploaded successfully',
            'url' => $url,
            'resolved_url' => $url,
        ]);
    }

    public function duplicate(int $id): JsonResponse
    {
        $offer = BundleOffer::with(['categories', 'products', 'excludedProducts'])->find($id);
        if (!$offer) {
            return response()->json(['success' => false, 'message' => 'Bundle offer not found'], 404);
        }

        DB::beginTransaction();
        try {
            $copy = $offer->replicate(['slug', 'created_at', 'updated_at', 'deleted_at']);
            $copy->name = $offer->name . ' (Copy)';
            $baseSlug = Str::slug($copy->name);
            $slug = $baseSlug;
            $i = 1;
            while (BundleOffer::withTrashed()->where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$i}";
                $i++;
            }
            $copy->slug = $slug;
            $copy->status = BundleOffer::STATUS_DRAFT;
            $copy->created_by = auth()->id();
            $copy->updated_by = auth()->id();
            $copy->save();

            $copy->categories()->sync($offer->categories->pluck('id')->all());
            $copy->products()->sync($offer->products->pluck('id')->all());
            $copy->excludedProducts()->sync($offer->excludedProducts->pluck('id')->all());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Bundle offer duplicated as draft',
                'data' => $copy->load(['categories:id,name', 'products:id,name']),
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to duplicate offer: ' . $e->getMessage()], 500);
        }
    }

    public function toggleStatus(int $id): JsonResponse
    {
        $offer = BundleOffer::find($id);
        if (!$offer) {
            return response()->json(['success' => false, 'message' => 'Bundle offer not found'], 404);
        }

        $offer->status = $offer->status === BundleOffer::STATUS_ACTIVE
            ? BundleOffer::STATUS_DISABLED
            : BundleOffer::STATUS_ACTIVE;
        $offer->updated_by = auth()->id();
        $offer->save();

        return response()->json([
            'success' => true,
            'message' => "Offer status changed to {$offer->status}",
            'data' => $offer,
        ]);
    }

    public function report(int $id, Request $request): JsonResponse
    {
        $offer = BundleOffer::find($id);
        if (!$offer) {
            return response()->json(['success' => false, 'message' => 'Bundle offer not found'], 404);
        }

        $stats = $this->aggregateReportStats($request, $id);

        return response()->json([
            'success' => true,
            'data' => [
                'offer' => $offer,
                'metrics' => $stats,
            ],
        ]);
    }

    public function reportsOverview(Request $request): JsonResponse
    {
        $allOffers = BundleOffer::all();
        $campaignCounts = [
            'total_campaigns' => $allOffers->count(),
            'active_campaigns' => $allOffers->filter(fn ($o) => $o->effective_status === BundleOffer::EFFECTIVE_ACTIVE)->count(),
            'scheduled_campaigns' => $allOffers->filter(fn ($o) => $o->effective_status === BundleOffer::EFFECTIVE_SCHEDULED)->count(),
            'expired_campaigns' => $allOffers->filter(fn ($o) => $o->effective_status === BundleOffer::EFFECTIVE_EXPIRED)->count(),
        ];

        $offerId = $request->filled('bundle_offer_id') ? (int) $request->input('bundle_offer_id') : null;
        $metrics = $this->aggregateReportStats($request, $offerId);

        // Per-campaign breakdown using paid/completed orders only
        $perCampaign = BundleOfferRedemption::select(
            'bundle_offer_id',
            DB::raw('COUNT(DISTINCT order_id) as bundle_orders'),
            DB::raw('SUM(bundle_count) as bundles_redeemed'),
            DB::raw('SUM(original_amount) as gross_value'),
            DB::raw('SUM(discount_amount) as discount_amount'),
            DB::raw('SUM(promotional_amount) as actual_revenue')
        )
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid')
                    ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_REFUNDED]);
            })
            ->when($offerId, fn ($q) => $q->where('bundle_offer_id', $offerId))
            ->when($request->filled('start_date'), fn ($q) => $q->where('redeemed_at', '>=', Carbon::parse($request->input('start_date'))->startOfDay()->utc()))
            ->when($request->filled('end_date'), fn ($q) => $q->where('redeemed_at', '<=', Carbon::parse($request->input('end_date'))->endOfDay()->utc()))
            ->groupBy('bundle_offer_id')
            ->with('bundleOffer:id,name,slug,offer_type,required_quantity,bundle_price,status,start_at,end_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => array_merge($campaignCounts, $metrics),
                'campaigns' => $perCampaign,
            ],
        ]);
    }

    public function redemptionHistory(Request $request): JsonResponse
    {
        $query = BundleOfferRedemption::with([
            'bundleOffer:id,name,slug,offer_type',
            'order:id,order_number,grand_total,payment_status,status,created_at',
            'customer:id,name,email,phone',
        ])
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid');
            });

        if ($request->filled('bundle_offer_id')) {
            $query->where('bundle_offer_id', (int) $request->input('bundle_offer_id'));
        }
        if ($request->filled('start_date')) {
            $query->where('redeemed_at', '>=', Carbon::parse($request->input('start_date'))->startOfDay()->utc());
        }
        if ($request->filled('end_date')) {
            $query->where('redeemed_at', '<=', Carbon::parse($request->input('end_date'))->endOfDay()->utc());
        }

        $perPage = min(100, max(1, (int) $request->input('per_page', 15)));
        $history = $query->orderByDesc('redeemed_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $history->items(),
            'meta' => [
                'current_page' => $history->currentPage(),
                'last_page' => $history->lastPage(),
                'per_page' => $history->perPage(),
                'total' => $history->total(),
            ],
        ]);
    }

    private function aggregateReportStats(Request $request, ?int $offerId = null): array
    {
        $baseQuery = BundleOfferRedemption::query()
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid')
                    ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_REFUNDED]);
            })
            ->when($offerId, fn ($q) => $q->where('bundle_offer_id', $offerId))
            ->when($request->filled('start_date'), fn ($q) => $q->where('redeemed_at', '>=', Carbon::parse($request->input('start_date'))->startOfDay()->utc()))
            ->when($request->filled('end_date'), fn ($q) => $q->where('redeemed_at', '<=', Carbon::parse($request->input('end_date'))->endOfDay()->utc()));

        $totals = (clone $baseQuery)->selectRaw('
            COUNT(DISTINCT order_id) as total_bundle_orders,
            COALESCE(SUM(bundle_count), 0) as total_bundles_redeemed,
            COALESCE(SUM(original_amount), 0) as gross_product_value,
            COALESCE(SUM(discount_amount), 0) as bundle_discount_amount,
            COALESCE(SUM(promotional_amount), 0) as actual_revenue
        ')->first();

        $totalUnitsSold = DB::table('order_items')
            ->join('order_bundle_groups', 'order_items.order_bundle_group_id', '=', 'order_bundle_groups.id')
            ->join('orders', 'order_bundle_groups.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'paid')
            ->whereNotIn('orders.status', [Order::STATUS_CANCELLED, Order::STATUS_REFUNDED])
            ->when($offerId, fn ($q) => $q->where('order_bundle_groups.bundle_offer_id', $offerId))
            ->when($request->filled('start_date'), fn ($q) => $q->where('orders.paid_at', '>=', Carbon::parse($request->input('start_date'))->startOfDay()->utc()))
            ->when($request->filled('end_date'), fn ($q) => $q->where('orders.paid_at', '<=', Carbon::parse($request->input('end_date'))->endOfDay()->utc()))
            ->sum('order_items.quantity');

        $bundleCount = (int) ($totals->total_bundles_redeemed ?? 0);
        $actualRevenue = (float) ($totals->actual_revenue ?? 0);

        return [
            'total_bundle_orders' => (int) ($totals->total_bundle_orders ?? 0),
            'total_bundles_redeemed' => $bundleCount,
            'total_bundle_units_sold' => (int) $totalUnitsSold,
            'gross_product_value' => round((float) ($totals->gross_product_value ?? 0), 2),
            'bundle_discount_amount' => round((float) ($totals->bundle_discount_amount ?? 0), 2),
            'actual_revenue' => round($actualRevenue, 2),
            'average_bundle_value' => $bundleCount > 0 ? round($actualRevenue / $bundleCount, 2) : 0.00,
        ];
    }

    private function validateOfferPayload(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220|unique:bundle_offers,slug,' . ($ignoreId ?? 'NULL'),
            'internal_reference' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'customer_title' => 'required|string|max:200',
            'customer_description' => 'nullable|string|max:1000',
            'offer_type' => 'required|in:fixed_bundle,buy_x_get_y,quantity_discount',
            'required_quantity' => 'required|integer|min:1|max:100',
            'bundle_price' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:fixed_price,percentage,flat,free_item',
            'discount_value' => 'nullable|numeric|min:0',
            'buy_quantity' => 'nullable|integer|min:1',
            'get_quantity' => 'nullable|integer|min:1',
            'eligibility_type' => 'required|in:category,products',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:categories,id',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'integer|exists:products,id',
            'excluded_product_ids' => 'nullable|array',
            'excluded_product_ids.*' => 'integer|exists:products,id',
            'min_product_price' => 'nullable|numeric|min:0',
            'max_product_price' => 'nullable|numeric|min:0',
            'require_active_products' => 'boolean',
            'require_in_stock_variants' => 'boolean',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'timezone' => 'nullable|string|max:64',
            'status' => 'required|in:draft,active,disabled',
            'priority' => 'nullable|integer|min:1|max:1000',
            'min_cart_value' => 'nullable|numeric|min:0',
            'max_bundles_per_order' => 'nullable|integer|min:1',
            'max_bundles_per_customer' => 'nullable|integer|min:1',
            'max_redemptions' => 'nullable|integer|min:1',
            'allow_multiple_bundles' => 'boolean',
            'allow_duplicate_products' => 'boolean',
            'allow_additional_non_bundle' => 'boolean',
            'allow_coupon_combination' => 'boolean',
            'allow_product_discount_combination' => 'boolean',
            'logged_in_only' => 'boolean',
            'eligible_customer_ids' => 'nullable|array',
            'is_visible' => 'boolean',
            'show_on_home' => 'boolean',
            'show_in_announcement' => 'boolean',
            'show_countdown' => 'boolean',
            'banner_image' => 'nullable|string|max:500',
        ]);
    }

    private function preparePersistencePayload(array $validated, string $tz): array
    {
        $data = collect($validated)->except(['category_ids', 'product_ids', 'excluded_product_ids'])->toArray();
        $data['timezone'] = $tz;
        $data['start_at'] = Carbon::parse($validated['start_at'], $tz)->utc();
        $data['end_at'] = Carbon::parse($validated['end_at'], $tz)->utc();

        return $data;
    }

    private function syncRelations(BundleOffer $offer, array $validated): void
    {
        if (array_key_exists('category_ids', $validated)) {
            $offer->categories()->sync($validated['category_ids'] ?? []);
        }
        if (array_key_exists('product_ids', $validated)) {
            $offer->products()->sync($validated['product_ids'] ?? []);
        }
        if (array_key_exists('excluded_product_ids', $validated)) {
            $offer->excludedProducts()->sync($validated['excluded_product_ids'] ?? []);
        }
    }
}
