<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\Coupon;
use App\Models\User;
use App\Models\Setting;
use App\Models\OrderBundleGroup;
use App\Services\InventoryService;
use App\Services\OrderNotificationService;
use App\Services\Promotion\BundlePricingService;
use App\Services\Promotion\PromotionResolutionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class StorefrontCheckoutController extends Controller
{
    protected $inventoryService;
    protected $orderNotificationService;
    protected $bundlePricingService;
    protected $promotionResolutionService;

    public function __construct(
        InventoryService $inventoryService,
        OrderNotificationService $orderNotificationService,
        BundlePricingService $bundlePricingService,
        PromotionResolutionService $promotionResolutionService
    ) {
        $this->inventoryService = $inventoryService;
        $this->orderNotificationService = $orderNotificationService;
        $this->bundlePricingService = $bundlePricingService;
        $this->promotionResolutionService = $promotionResolutionService;
    }

    public function placeOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'shipping_first_name' => 'required|string|max:100',
            'shipping_last_name' => 'required|string|max:100',
            'shipping_phone' => 'required|string|max:20',
            'shipping_email' => 'nullable|string|email|max:255',
            'email' => 'nullable|string|email|max:255',
            'shipping_address_line_1' => 'required|string|max:255',
            'shipping_address_line_2' => 'nullable|string|max:255',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_map_url' => 'nullable|string|max:1000',
            'save_to_address_book' => 'nullable|boolean',
            'address_label' => 'nullable|string|max:50',
            
            'payment_method' => 'required|string|max:30',
            'coupon_code' => 'nullable|string|max:50',
            
            'items' => 'required|array|min:1',
            'items.*.product_variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.bundle_offer_id' => 'nullable|integer',
            'items.*.bundle_group_id' => 'nullable|string|max:100',
        ]);

        // Sanitize string inputs to prevent stored XSS attacks
        $validated['shipping_first_name'] = strip_tags($validated['shipping_first_name']);
        $validated['shipping_last_name'] = strip_tags($validated['shipping_last_name']);
        $validated['shipping_phone'] = strip_tags($validated['shipping_phone']);
        if (!empty($validated['shipping_email'])) {
            $validated['shipping_email'] = strip_tags($validated['shipping_email']);
        }
        $validated['shipping_address_line_1'] = strip_tags($validated['shipping_address_line_1']);
        if (isset($validated['shipping_address_line_2'])) {
            $validated['shipping_address_line_2'] = strip_tags($validated['shipping_address_line_2']);
        }
        $validated['shipping_city'] = strip_tags($validated['shipping_city']);
        $validated['shipping_state'] = strip_tags($validated['shipping_state']);
        $validated['shipping_postal_code'] = strip_tags($validated['shipping_postal_code']);
        if (isset($validated['shipping_map_url'])) {
            $validated['shipping_map_url'] = strip_tags($validated['shipping_map_url']);
        }

        $user = $request->user('sanctum') ?? auth('sanctum')->user() ?? auth()->user();
        if (!$user) {
            $rawPhone = trim($validated['shipping_phone']);
            $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
            $last10 = substr($cleanPhone, -10);
            $customerEmail = !empty($validated['shipping_email']) ? strtolower(trim($validated['shipping_email'])) : (!empty($validated['email']) ? strtolower(trim($validated['email'])) : null);

            // 1. Try finding existing customer by Email ID
            if ($customerEmail) {
                $user = User::where('email', $customerEmail)->first();
            }

            // 2. Try finding existing customer by Mobile Number
            if (!$user) {
                $user = User::where('phone', $rawPhone)
                    ->orWhere('phone', $cleanPhone)
                    ->when($last10, function ($q) use ($last10) {
                        $q->orWhere('phone', 'like', "%{$last10}");
                    })
                    ->first();
            }

            if ($user) {
                // If user exists, sync phone or email if missing
                if (empty($user->phone) && !empty($rawPhone)) {
                    $user->phone = $rawPhone;
                    $user->save();
                }
                if ($customerEmail && str_contains($user->email, '@mayasree.com') && $customerEmail !== $user->email) {
                    $user->email = $customerEmail;
                    $user->save();
                }
            } else {
                // 3. Create new Customer with provided Email ID or Mobile Number
                $customerRole = \App\Models\Role::where('name', 'customer')->orWhere('name', 'Customer')->first();
                $finalEmail = $customerEmail ?: ('customer_' . ($last10 ?: time()) . '@mayasree.com');
                
                $user = User::create([
                    'uuid' => (string) Str::uuid(),
                    'first_name' => $validated['shipping_first_name'],
                    'last_name' => $validated['shipping_last_name'],
                    'name' => trim("{$validated['shipping_first_name']} {$validated['shipping_last_name']}"),
                    'email' => $finalEmail,
                    'phone' => $rawPhone,
                    'password' => \Illuminate\Support\Facades\Hash::make(Str::random(16)),
                    'role_id' => $customerRole?->id,
                    'is_active' => true,
                ]);
                \App\Models\CustomerProfile::firstOrCreate([
                    'user_id' => $user->id,
                ], [
                    'total_orders' => 0,
                    'total_spent' => 0.00,
                ]);
            }
        }
        $userId = $user->id;

        // Save address into user address book if opted in or first address
        try {
            $hasAddress = \App\Models\Address::where('user_id', $user->id)->exists();
            $shouldSave = $request->boolean('save_to_address_book', true);
            if ($shouldSave || !$hasAddress) {
                \App\Models\Address::firstOrCreate([
                    'user_id' => $user->id,
                    'address_line_1' => $validated['shipping_address_line_1'],
                    'postal_code' => $validated['shipping_postal_code'],
                ], [
                    'label' => !empty($validated['address_label']) ? $validated['address_label'] : 'Home',
                    'first_name' => $validated['shipping_first_name'],
                    'last_name' => $validated['shipping_last_name'],
                    'phone' => $validated['shipping_phone'],
                    'address_line_2' => $validated['shipping_address_line_2'] ?? null,
                    'city' => $validated['shipping_city'],
                    'state' => $validated['shipping_state'],
                    'country' => 'IN',
                    'map_url' => $validated['shipping_map_url'] ?? null,
                    'is_default_shipping' => !$hasAddress,
                    'is_default_billing' => !$hasAddress,
                ]);
            }
        } catch (\Exception $e) {
            Log::warning("Failed to auto-save customer address: " . $e->getMessage());
        }

        // Idempotency check: prevent duplicate submissions within 15 seconds
        $itemsSerialized = json_encode($validated['items']);
        $cacheKey = "checkout_lock_{$userId}_" . md5($itemsSerialized);

        if (\Illuminate\Support\Facades\Cache::has($cacheKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Your checkout is already in progress. Please wait a moment.',
            ], 429);
        }

        // Lock for 15 seconds
        \Illuminate\Support\Facades\Cache::put($cacheKey, true, 15);

        DB::beginTransaction();
        try {
            // 1. Server-side bundle & stock validation (never trust frontend prices/status)
            $bundleEval = $this->bundlePricingService->evaluateCart($validated['items'], $user);

            foreach ($bundleEval['warnings'] as $warning) {
                if (in_array($warning['code'], ['insufficient_stock', 'variant_unavailable'], true)) {
                    DB::rollBack();
                    \Illuminate\Support\Facades\Cache::forget($cacheKey);
                    return response()->json([
                        'success' => false,
                        'message' => $warning['message'],
                        'error_code' => $warning['code'],
                    ], 422);
                }
                if ($warning['code'] === 'offer_expired') {
                    DB::rollBack();
                    \Illuminate\Support\Facades\Cache::forget($cacheKey);
                    return response()->json([
                        'success' => false,
                        'message' => $warning['message'],
                        'error_code' => 'offer_expired',
                    ], 422);
                }
                if ($warning['code'] === 'bundle_incomplete') {
                    $hasHintedBundle = collect($validated['items'])->contains(fn ($i) => !empty($i['bundle_offer_id']));
                    if ($hasHintedBundle) {
                        DB::rollBack();
                        \Illuminate\Support\Facades\Cache::forget($cacheKey);
                        return response()->json([
                            'success' => false,
                            'message' => $warning['message'],
                            'error_code' => 'bundle_incomplete',
                        ], 422);
                    }
                }
            }

            // 2. Coupon resolution (respecting bundle stacking policy)
            $couponRes = $this->promotionResolutionService->resolveCoupon(
                $bundleEval,
                $validated['coupon_code'] ?? null,
                $userId
            );
            $couponModel = $couponRes['coupon'];
            $couponDiscount = (float) $couponRes['coupon_discount'];
            $bundleDiscountTotal = (float) $bundleEval['bundle_discount_total'];
            $discount = round($bundleDiscountTotal + $couponDiscount, 2);

            // 3. Build order line items from server-evaluated bundles + ungrouped items
            $grossItemsTotal = (float) $bundleEval['regular_total'];
            $netAfterBundleTotal = (float) $bundleEval['net_merchandise_total'];
            $totalItems = 0;
            $itemsData = [];
            $effectiveTaxSum = 0;

            // Track bundle groups to create after Order is persisted
            $pendingBundleGroups = [];

            foreach ($bundleEval['bundles'] as $bundle) {
                $groupKey = $bundle['bundle_group_uid'];
                $pendingBundleGroups[$groupKey] = $bundle;

                foreach ($bundle['items'] as $bItem) {
                    $variant = ProductVariant::with('product')->findOrFail($bItem['product_variant_id']);
                    $qty = (int) $bItem['quantity'];
                    $totalItems += $qty;

                    $itemCouponDisc = 0.00;
                    if ($couponDiscount > 0 && !empty($bundle['allow_coupon_combination']) && $netAfterBundleTotal > 0) {
                        $itemCouponDisc = round(($couponDiscount * $bItem['line_net']) / $netAfterBundleTotal, 2);
                    }

                    $itemNetGross = max(0.00, $bItem['line_net'] - $itemCouponDisc);
                    $gstRate = (float) ($bItem['gst_rate'] ?? 5.00);
                    $itemTaxable = round($itemNetGross / (1 + ($gstRate / 100)), 2);
                    $itemTax = round($itemNetGross - $itemTaxable, 2);
                    $effectiveTaxSum += $itemTax;

                    $itemsData[] = [
                        'variant' => $variant,
                        'quantity' => $qty,
                        'price' => $bItem['unit_price'],
                        'mrp' => $bItem['unit_mrp'],
                        'line_gross' => $bItem['line_gross'],
                        'discount' => round($bItem['bundle_discount'] + $itemCouponDisc, 2),
                        'bundle_discount' => $bItem['bundle_discount'],
                        'bundle_group_uid' => $groupKey,
                        'gst_rate' => $gstRate,
                        'taxable_amount' => $itemTaxable,
                        'tax_amount' => $itemTax,
                    ];
                }
            }

            $couponEligibleUngroupedTotal = (float) $bundleEval['ungrouped_total'];
            foreach ($bundleEval['ungrouped_items'] as $uItem) {
                $variant = ProductVariant::with('product')->findOrFail($uItem['product_variant_id']);
                $qty = (int) $uItem['quantity'];
                $totalItems += $qty;

                $itemCouponDisc = 0.00;
                if ($couponDiscount > 0) {
                    $allAllow = collect($bundleEval['bundles'])->every(fn ($b) => !empty($b['allow_coupon_combination']));
                    $base = (!empty($bundleEval['bundles']) && (!$couponModel?->is_combinable || !$allAllow))
                        ? $couponEligibleUngroupedTotal
                        : $netAfterBundleTotal;
                    if ($base > 0) {
                        $itemCouponDisc = round(($couponDiscount * $uItem['line_gross']) / $base, 2);
                    }
                }

                $itemNetGross = max(0.00, $uItem['line_gross'] - $itemCouponDisc);
                $gstRate = (float) ($uItem['gst_rate'] ?? 5.00);
                $itemTaxable = round($itemNetGross / (1 + ($gstRate / 100)), 2);
                $itemTax = round($itemNetGross - $itemTaxable, 2);
                $effectiveTaxSum += $itemTax;

                $itemsData[] = [
                    'variant' => $variant,
                    'quantity' => $qty,
                    'price' => $uItem['unit_price'],
                    'mrp' => $uItem['unit_mrp'],
                    'line_gross' => $uItem['line_gross'],
                    'discount' => $itemCouponDisc,
                    'bundle_discount' => 0.00,
                    'bundle_group_uid' => null,
                    'gst_rate' => $gstRate,
                    'taxable_amount' => $itemTaxable,
                    'tax_amount' => $itemTax,
                ];
            }

            $netMerchandise = round(max(0.00, $grossItemsTotal - $discount), 2);
            $totalTax = round($effectiveTaxSum, 2);
            $taxableSubtotal = round($netMerchandise - $totalTax, 2);

            // Determine Intra-state (Tamil Nadu) vs Inter-state (IGST)
            $shippingState = strtolower(trim($validated['shipping_state']));
            $isIntraState = in_array($shippingState, ['tamil nadu', 'tamilnadu', 'tn']);

            if ($isIntraState) {
                $cgstAmount = round($totalTax / 2, 2);
                $sgstAmount = round($totalTax - $cgstAmount, 2);
                $igstAmount = 0.00;
            } else {
                $cgstAmount = 0.00;
                $sgstAmount = 0.00;
                $igstAmount = $totalTax;
            }

            // 3. Dynamic Shipping charge calculation (Free for orders >= threshold e.g. 1999, else state-specific rate)
            $threshold = (float) (Setting::get('free_shipping_threshold', 'shipping') ?? 1999);
            $defaultShipping = (float) (Setting::get('default_shipping_fee', 'shipping') ?? 100);
            $stateRates = Setting::get('state_rates', 'shipping') ?? [];
            if (is_string($stateRates)) {
                $stateRates = json_decode($stateRates, true) ?: [];
            }

            if ($netMerchandise >= $threshold) {
                $shipping = 0.00;
            } else {
                $state = trim($validated['shipping_state']);
                $matchedRate = null;
                foreach ($stateRates as $sName => $sRate) {
                    if (strcasecmp($sName, $state) === 0) {
                        $matchedRate = (float) $sRate;
                        break;
                    }
                }
                $shipping = $matchedRate !== null ? $matchedRate : $defaultShipping;
            }
            $grandTotal = round($netMerchandise + $shipping, 2);

            // 4. Generate order
            $orderNumber = Order::generateOrderNumber();
            
            $order = Order::create([
                'uuid' => (string) Str::uuid(),
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'coupon_id' => ($couponModel && $discount > 0) ? $couponModel->id : null,
                'status' => Order::STATUS_ORDER_PLACED,
                'payment_status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'subtotal' => $taxableSubtotal,
                'discount_amount' => $discount,
                'tax_amount' => $totalTax,
                'cgst_amount' => $cgstAmount,
                'sgst_amount' => $sgstAmount,
                'igst_amount' => $igstAmount,
                'shipping_amount' => $shipping,
                'grand_total' => $grandTotal,
                'total_items' => $totalItems,
                'currency' => 'INR',
                
                // Shipping address
                'shipping_first_name' => $validated['shipping_first_name'],
                'shipping_last_name' => $validated['shipping_last_name'],
                'shipping_phone' => $validated['shipping_phone'],
                'shipping_address_line_1' => $validated['shipping_address_line_1'],
                'shipping_address_line_2' => $validated['shipping_address_line_2'] ?? null,
                'shipping_city' => $validated['shipping_city'],
                'shipping_state' => $validated['shipping_state'],
                'shipping_postal_code' => $validated['shipping_postal_code'],
                'shipping_country' => 'IN',
                'shipping_map_url' => $validated['shipping_map_url'] ?? null,
                
                // Billing address (same as shipping for simplicity)
                'billing_first_name' => $validated['shipping_first_name'],
                'billing_last_name' => $validated['shipping_last_name'],
                'billing_phone' => $validated['shipping_phone'],
                'billing_address_line_1' => $validated['shipping_address_line_1'],
                'billing_address_line_2' => $validated['shipping_address_line_2'] ?? null,
                'billing_city' => $validated['shipping_city'],
                'billing_state' => $validated['shipping_state'],
                'billing_postal_code' => $validated['shipping_postal_code'],
                'billing_country' => 'IN',
                
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent(), 0, 500),
            ]);

            Log::info("Order Created: #{$order->order_number}");

            // Update customer profile metrics
            try {
                $customerProfile = \App\Models\CustomerProfile::firstOrCreate(['user_id' => $userId], [
                    'total_orders' => 0,
                    'total_spent' => 0.00,
                ]);
                $customerProfile->increment('total_orders');
                $customerProfile->increment('total_spent', $grandTotal);
            } catch (\Exception $cEx) {
                Log::warning("Failed to update customer profile metrics: " . $cEx->getMessage());
            }

            // Save coupon usage details
            if ($couponModel && $couponDiscount > 0) {
                \App\Models\CouponUsage::create([
                    'coupon_id' => $couponModel->id,
                    'user_id' => $userId,
                    'order_id' => $order->id,
                    'discount_amount' => $couponDiscount,
                ]);
                $couponModel->increment('times_used');
            }

            // 4b. Persist OrderBundleGroup snapshots
            $createdBundleGroups = [];
            foreach ($pendingBundleGroups as $groupUid => $bundle) {
                $createdGroup = OrderBundleGroup::create([
                    'order_id' => $order->id,
                    'bundle_offer_id' => $bundle['bundle_offer_id'],
                    'bundle_group_uid' => $groupUid,
                    'campaign_name' => $bundle['campaign_name'],
                    'offer_type' => $bundle['offer_type'],
                    'required_quantity' => $bundle['required_quantity'],
                    'bundle_count' => $bundle['bundle_count'],
                    'original_amount' => $bundle['original_amount'],
                    'promotional_amount' => $bundle['promotional_amount'],
                    'discount_amount' => $bundle['discount_amount'],
                    'offer_snapshot' => $bundle,
                ]);
                $createdBundleGroups[$groupUid] = $createdGroup->id;
            }

            // 5. Create order items & deduct/reserve stock ledger
            foreach ($itemsData as $item) {
                $variantName = trim(($item['variant']->size ? 'Size: ' . $item['variant']->size : '') . ($item['variant']->color ? ' Color: ' . $item['variant']->color : ''));
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['variant']->product_id,
                    'product_variant_id' => $item['variant']->id,
                    'order_bundle_group_id' => $item['bundle_group_uid'] ? ($createdBundleGroups[$item['bundle_group_uid']] ?? null) : null,
                    'product_name' => $item['variant']->product->name,
                    'variant_name' => $variantName ?: null,
                    'sku' => $item['variant']->sku,
                    'quantity' => $item['quantity'],
                    'unit_mrp' => $item['mrp'],
                    'unit_price' => $item['price'],
                    'discount' => $item['discount'] ?? 0.00,
                    'bundle_discount' => $item['bundle_discount'] ?? 0.00,
                    'tax_rate' => $item['gst_rate'] ?? 5.00,
                    'tax_amount' => $item['tax_amount'] ?? 0.00,
                    'total_price' => $item['line_gross'],
                ]);

                if (strtolower($validated['payment_method']) !== 'cod') {
                    // Reserve stock for online payment
                    $this->inventoryService->reserveStock(
                        $item['variant']->id,
                        $item['quantity'],
                        $order->id,
                        $userId
                    );
                } else {
                    // Post sale OUT stock ledger directly for COD
                    $this->inventoryService->postLedgerEntry(
                        $item['variant']->id,
                        'SALE',
                        'OUT',
                        $item['quantity'],
                        null,
                        'Order',
                        $order->id,
                        "Storefront Sale check-out for order #{$order->order_number}",
                        $userId
                    );
                }
            }

            if (strtolower($validated['payment_method']) === 'cod' && !empty($createdBundleGroups)) {
                $this->bundlePricingService->recordRedemptionsForOrder($order);
            }

            DB::commit();

            // Dispatch order placement email notification to admin & configured recipients
            $this->orderNotificationService->sendOrderPlacedNotification($order);

            // Create login token for the user so they are authenticated automatically
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'access_token' => $token,
                'user' => $user->load(['roles', 'customerProfile']),
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'grand_total' => $order->grand_total,
                    'payment_method' => $order->payment_method,
                ],
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            if (isset($cacheKey)) {
                \Illuminate\Support\Facades\Cache::forget($cacheKey);
            }
            return response()->json([
                'success' => false,
                'message' => 'Order placement failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getIndianStates(): JsonResponse
    {
        $states = [
            'Tamil Nadu',
            'Kerala',
            'Karnataka',
            'Andhra Pradesh',
            'Telangana',
            'Puducherry',
            'Arunachal Pradesh',
            'Assam',
            'Bihar',
            'Chhattisgarh',
            'Goa',
            'Gujarat',
            'Haryana',
            'Himachal Pradesh',
            'Jharkhand',
            'Madhya Pradesh',
            'Maharashtra',
            'Manipur',
            'Meghalaya',
            'Mizoram',
            'Nagaland',
            'Odisha',
            'Punjab',
            'Rajasthan',
            'Sikkim',
            'Tripura',
            'Uttar Pradesh',
            'Uttarakhand',
            'West Bengal',
            'Andaman and Nicobar Islands',
            'Chandigarh',
            'Dadra and Nagar Haveli and Daman and Diu',
            'Delhi (NCT)',
            'Jammu and Kashmir',
            'Ladakh',
            'Lakshadweep',
        ];

        return response()->json([
            'success' => true,
            'data' => $states,
        ]);
    }

    /**
     * Get public shipping rates and threshold configurations.
     */
    public function getShippingRates(): JsonResponse
    {
        $threshold = (float) (Setting::get('free_shipping_threshold', 'shipping') ?? 1999);
        $defaultShipping = (float) (Setting::get('default_shipping_fee', 'shipping') ?? 100);
        $stateRates = Setting::get('state_rates', 'shipping') ?? [];
        if (is_string($stateRates)) {
            $stateRates = json_decode($stateRates, true) ?: [];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'free_shipping_threshold' => $threshold,
                'default_shipping_fee' => $defaultShipping,
                'state_rates' => $stateRates,
                'shipping_banner_text' => Setting::get('shipping_banner_text', 'shipping', 'Free Shipping on orders above ₹1,999'),
                'dispatch_time_text' => Setting::get('dispatch_time_text', 'shipping', '3-5 working days'),
            ],
        ]);
    }
}
