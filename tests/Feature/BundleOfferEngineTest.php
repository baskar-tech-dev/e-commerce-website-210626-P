<?php

namespace Tests\Feature;

use App\Models\BundleOffer;
use App\Models\BundleOfferRedemption;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderBundleGroup;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Role;
use App\Models\User;
use App\Services\CashfreePaymentService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Mockery;
use Tests\TestCase;

class BundleOfferEngineTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;
    protected Category $blouseCategory;
    protected Category $sareeCategory;
    protected array $blouseVariants = [];

    protected function setUp(): void
    {
        parent::setUp();

        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super_admin'],
            ['display_name' => 'Super Admin']
        );

        $customerRole = Role::firstOrCreate(
            ['name' => 'customer'],
            ['display_name' => 'Customer']
        );

        $this->admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@mayasree.com',
            'role_id' => $superAdminRole->id,
        ]);

        $this->customer = User::factory()->create([
            'name' => 'Priya Customer',
            'email' => 'priya@example.com',
            'phone' => '9876543210',
            'role_id' => $customerRole->id,
        ]);

        $this->blouseCategory = Category::create([
            'name' => 'Ready-Made Blouses',
            'slug' => 'ready-made-blouses',
            'is_active' => true,
        ]);

        $this->sareeCategory = Category::create([
            'name' => 'Silk Sarees',
            'slug' => 'silk-sarees',
            'is_active' => true,
        ]);

        foreach (['A', 'B', 'C'] as $idx => $letter) {
            $product = Product::create([
                'category_id' => $this->blouseCategory->id,
                'name' => "Designer Blouse {$letter}",
                'slug' => "designer-blouse-{$letter}",
                'mrp' => 699.00,
                'selling_price' => 499.00,
                'gst_rate' => 5.00,
                'is_active' => true,
            ]);

            $sizes = ['M', 'L', 'XL'];
            $colors = ['Red', 'Blue', 'Black'];

            $this->blouseVariants[$letter] = ProductVariant::create([
                'product_id' => $product->id,
                'sku' => "BL-{$letter}-001",
                'size' => $sizes[$idx],
                'color' => $colors[$idx],
                'mrp' => 699.00,
                'selling_price' => 499.00,
                'stock_quantity' => 10,
                'reserved_quantity' => 0,
                'is_active' => true,
            ]);
        }
    }

    private function createBlouseComboOffer(array $overrides = []): BundleOffer
    {
        $offer = BundleOffer::create(array_merge([
            'name' => 'December Blouse Combo',
            'slug' => 'december-blouse-combo-' . uniqid(),
            'internal_reference' => 'DEC-BLOUSE-999',
            'customer_title' => 'Pick Any 3 Blouses for ₹999',
            'customer_description' => 'Mix & match styles, colors, and sizes.',
            'offer_type' => BundleOffer::OFFER_TYPE_FIXED_BUNDLE,
            'required_quantity' => 3,
            'bundle_price' => 999.00,
            'eligibility_type' => 'category',
            'start_at' => now()->subHour(),
            'end_at' => now()->addDays(5),
            'timezone' => 'Asia/Kolkata',
            'status' => BundleOffer::STATUS_ACTIVE,
            'priority' => 1,
            'allow_multiple_bundles' => true,
            'allow_coupon_combination' => false,
            'is_visible' => true,
        ], $overrides));

        if ($offer->eligibility_type === 'category') {
            $offer->categories()->sync([$this->blouseCategory->id]);
        }

        BundleOffer::clearActiveCache();

        return $offer;
    }

    public function test_admin_can_create_category_and_product_bundle_campaigns(): void
    {
        Sanctum::actingAs($this->admin);

        // 1 & 2. Fixed bundle, category-based
        $res = $this->postJson('/api/admin/bundle-offers', [
            'name' => 'December Blouse Combo',
            'internal_reference' => 'DEC-999',
            'customer_title' => 'Choose Any 3 Ready-Made Blouses for ₹999',
            'offer_type' => 'fixed_bundle',
            'required_quantity' => 3,
            'bundle_price' => 999,
            'eligibility_type' => 'category',
            'category_ids' => [$this->blouseCategory->id],
            'start_at' => '2026-12-01 00:00:00',
            'end_at' => '2026-12-31 23:59:59',
            'timezone' => 'Asia/Kolkata',
            'status' => 'active',
        ]);

        $res->assertStatus(201)->assertJsonPath('success', true);
        $this->assertDatabaseHas('bundle_offers', ['name' => 'December Blouse Combo', 'bundle_price' => 999.00]);

        // 3. Product-specific campaign
        $prodId = $this->blouseVariants['A']->product_id;
        $res2 = $this->postJson('/api/admin/bundle-offers', [
            'name' => 'Specific Blouse Deal',
            'customer_title' => '2 for 799',
            'offer_type' => 'fixed_bundle',
            'required_quantity' => 2,
            'bundle_price' => 799,
            'eligibility_type' => 'products',
            'product_ids' => [$prodId],
            'start_at' => now()->subDay()->toDateTimeString(),
            'end_at' => now()->addDay()->toDateTimeString(),
            'status' => 'active',
        ]);

        $res2->assertStatus(201);
        $this->assertDatabaseHas('bundle_offer_products', ['product_id' => $prodId]);
    }

    public function test_campaign_lifecycle_states_scheduled_active_expired_disabled(): void
    {
        $scheduled = $this->createBlouseComboOffer([
            'name' => 'Scheduled Offer',
            'start_at' => now()->addDays(2),
            'end_at' => now()->addDays(5),
        ]);
        $active = $this->createBlouseComboOffer(['name' => 'Active Offer']);
        $expired = $this->createBlouseComboOffer([
            'name' => 'Expired Offer',
            'start_at' => now()->subDays(5),
            'end_at' => now()->subMinute(),
        ]);
        $disabled = $this->createBlouseComboOffer([
            'name' => 'Disabled Offer',
            'status' => BundleOffer::STATUS_DISABLED,
        ]);

        $this->assertEquals('scheduled', $scheduled->effective_status);
        $this->assertEquals('active', $active->effective_status);
        $this->assertEquals('expired', $expired->effective_status);
        $this->assertEquals('disabled', $disabled->effective_status);

        $res = $this->getJson('/api/bundle-offers/active');
        $res->assertStatus(200)->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $active->id);
    }

    public function test_bundle_validation_incomplete_complete_multiple_and_removal(): void
    {
        $offer = $this->createBlouseComboOffer();

        // Fewer than required (2 of 3)
        $resIncomplete = $this->postJson('/api/bundle-offers/validate', [
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 1, 'bundle_offer_id' => $offer->id],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 1, 'bundle_offer_id' => $offer->id],
            ],
        ]);
        $resIncomplete->assertStatus(200)
            ->assertJsonPath('data.bundle_discount_total', 0)
            ->assertJsonPath('data.warnings.0.code', 'bundle_incomplete');

        // Complete 3 different sizes & colors (₹1497 -> ₹999, discount ₹498)
        $resComplete = $this->postJson('/api/bundle-offers/validate', [
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 1],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 1],
                ['product_variant_id' => $this->blouseVariants['C']->id, 'quantity' => 1],
            ],
        ]);
        $resComplete->assertStatus(200)
            ->assertJsonPath('data.regular_total', 1497)
            ->assertJsonPath('data.bundle_discount_total', 498)
            ->assertJsonPath('data.net_merchandise_total', 999);

        // Duplicate products (3 of Blouse A, even in different sizes) are blocked by default
        $variantASizeL = ProductVariant::create([
            'product_id' => $this->blouseVariants['A']->product_id,
            'sku' => 'BL-A-L-002',
            'size' => 'L',
            'color' => 'Red',
            'mrp' => 699.00,
            'selling_price' => 499.00,
            'stock_quantity' => 5,
            'is_active' => true,
        ]);

        $resDup = $this->postJson('/api/bundle-offers/validate', [
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 2],
                ['product_variant_id' => $variantASizeL->id, 'quantity' => 1],
            ],
        ]);
        $resDup->assertStatus(200)
            ->assertJsonPath('data.bundle_discount_total', 0)
            ->assertJsonPath('data.warnings.0.code', 'duplicate_product_not_allowed');

        // 6 products (2xA, 2xB, 2xC) -> 2 distinct-product bundles of 3 (₹2994 -> ₹1998, discount ₹996)
        $resTwo = $this->postJson('/api/bundle-offers/validate', [
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 2],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 2],
                ['product_variant_id' => $this->blouseVariants['C']->id, 'quantity' => 2],
            ],
        ]);
        $resTwo->assertStatus(200)
            ->assertJsonCount(2, 'data.bundles')
            ->assertJsonPath('data.bundle_discount_total', 996)
            ->assertJsonPath('data.net_merchandise_total', 1998);
    }

    public function test_unavailable_variant_and_coupon_stacking_rules(): void
    {
        $this->createBlouseComboOffer(['allow_coupon_combination' => false]);

        $coupon = Coupon::create([
            'code' => 'FESTIVE10',
            'name' => '10% Off',
            'type' => 'percentage',
            'value' => 10,
            'max_uses_per_user' => 5,
            'first_order_only' => false,
            'is_auto_apply' => false,
            'is_combinable' => false,
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addDay(),
        ]);

        // Unauthorized coupon stacking on bundle items is blocked
        $resStack = $this->postJson('/api/bundle-offers/validate', [
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 1],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 1],
                ['product_variant_id' => $this->blouseVariants['C']->id, 'quantity' => 1],
            ],
            'coupon_code' => 'FESTIVE10',
        ]);
        $resStack->assertStatus(200)
            ->assertJsonPath('data.coupon_applied', false)
            ->assertJsonPath('data.coupon_discount', 0)
            ->assertJsonPath('data.net_after_coupon', 999);

        // Unavailable stock check
        $this->blouseVariants['C']->update(['stock_quantity' => 0]);
        $resStock = $this->postJson('/api/bundle-offers/validate', [
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 1],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 1],
                ['product_variant_id' => $this->blouseVariants['C']->id, 'quantity' => 1],
            ],
        ]);
        $resStock->assertStatus(200)->assertJsonPath('data.is_valid', false);
    }

    public function test_checkout_ignores_tampered_price_and_rejects_expired_offer(): void
    {
        $offer = $this->createBlouseComboOffer();

        Sanctum::actingAs($this->customer);

        // Even if client sends fake price fields, backend computes ₹999 (+ shipping)
        $res = $this->postJson('/api/storefront/checkout', [
            'shipping_first_name' => 'Priya',
            'shipping_last_name' => 'Sharma',
            'shipping_phone' => '9876543210',
            'shipping_address_line_1' => '12 Anna Salai',
            'shipping_city' => 'Chennai',
            'shipping_state' => 'Tamil Nadu',
            'shipping_postal_code' => '600002',
            'payment_method' => 'cod',
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 1, 'selling_price' => 1, 'bundle_offer_id' => $offer->id],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 1, 'selling_price' => 1, 'bundle_offer_id' => $offer->id],
                ['product_variant_id' => $this->blouseVariants['C']->id, 'quantity' => 1, 'selling_price' => 1, 'bundle_offer_id' => $offer->id],
            ],
        ]);

        $res->assertStatus(200)->assertJsonPath('success', true);
        $order = Order::first();
        $this->assertEquals(498.00, (float) $order->discount_amount);
        // 999 merchandise + 100 default shipping = 1099
        $this->assertEquals(1099.00, (float) $order->grand_total);
        $this->assertDatabaseHas('order_bundle_groups', [
            'order_id' => $order->id,
            'bundle_offer_id' => $offer->id,
            'promotional_amount' => 999.00,
        ]);

        // Historical snapshot remains intact even after campaign is edited and disabled
        $offer->update(['bundle_price' => 1299.00, 'status' => BundleOffer::STATUS_DISABLED]);
        $snapshot = OrderBundleGroup::where('order_id', $order->id)->first();
        $this->assertEquals(999.00, (float) $snapshot->promotional_amount);

        // Expired campaign during checkout returns 422
        \Illuminate\Support\Facades\Cache::flush();
        $resExpired = $this->postJson('/api/storefront/checkout', [
            'shipping_first_name' => 'Priya',
            'shipping_last_name' => 'Sharma',
            'shipping_phone' => '9876543210',
            'shipping_address_line_1' => '12 Anna Salai',
            'shipping_city' => 'Chennai',
            'shipping_state' => 'Tamil Nadu',
            'shipping_postal_code' => '600002',
            'payment_method' => 'cod',
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 1, 'bundle_offer_id' => $offer->id],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 1, 'bundle_offer_id' => $offer->id],
                ['product_variant_id' => $this->blouseVariants['C']->id, 'quantity' => 1, 'bundle_offer_id' => $offer->id],
            ],
        ]);
        $resExpired->assertStatus(422)->assertJsonPath('error_code', 'offer_expired');
    }

    public function test_online_payment_success_and_failure_inventory_and_reports(): void
    {
        $offer = $this->createBlouseComboOffer();
        Sanctum::actingAs($this->customer);

        // Set stock of A to 1 to verify reservation & release
        $this->blouseVariants['A']->update(['stock_quantity' => 1]);

        $checkoutRes = $this->postJson('/api/storefront/checkout', [
            'shipping_first_name' => 'Priya',
            'shipping_last_name' => 'Sharma',
            'shipping_phone' => '9876543210',
            'shipping_address_line_1' => '12 Anna Salai',
            'shipping_city' => 'Chennai',
            'shipping_state' => 'Tamil Nadu',
            'shipping_postal_code' => '600002',
            'payment_method' => 'online',
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 1, 'bundle_offer_id' => $offer->id],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 1, 'bundle_offer_id' => $offer->id],
                ['product_variant_id' => $this->blouseVariants['C']->id, 'quantity' => 1, 'bundle_offer_id' => $offer->id],
            ],
        ]);
        $checkoutRes->assertStatus(200);
        $failedOrderId = $checkoutRes->json('data.order_id');

        // Stock A is now 0 available, 1 reserved
        $this->assertEquals(0, $this->blouseVariants['A']->fresh()->stock_quantity);
        $this->assertEquals(1, $this->blouseVariants['A']->fresh()->reserved_quantity);

        // Cancel payment -> releases stock, 0 redemptions
        $this->postJson('/api/payment/cashfree/cancel', ['order_id' => $failedOrderId])->assertStatus(200);
        $this->assertEquals(1, $this->blouseVariants['A']->fresh()->stock_quantity);
        $this->assertEquals(0, BundleOfferRedemption::count());

        // Second order that succeeds via Cashfree verify
        $checkout2 = $this->postJson('/api/storefront/checkout', [
            'shipping_first_name' => 'Priya',
            'shipping_last_name' => 'Sharma',
            'shipping_phone' => '9876543210',
            'shipping_address_line_1' => '12 Anna Salai',
            'shipping_city' => 'Chennai',
            'shipping_state' => 'Tamil Nadu',
            'shipping_postal_code' => '600002',
            'payment_method' => 'online',
            'items' => [
                ['product_variant_id' => $this->blouseVariants['A']->id, 'quantity' => 1],
                ['product_variant_id' => $this->blouseVariants['B']->id, 'quantity' => 1],
                ['product_variant_id' => $this->blouseVariants['C']->id, 'quantity' => 1],
            ],
        ]);
        $paidOrderId = $checkout2->json('data.order_id');

        $mockCashfree = Mockery::mock(CashfreePaymentService::class);
        $mockCashfree->shouldReceive('getOrderPayments')->once()->andReturn([
            [
                'cf_payment_id' => 'CF_999111',
                'payment_status' => 'SUCCESS',
                'payment_amount' => 1099.00,
                'payment_group' => 'upi',
            ],
        ]);
        $this->app->instance(CashfreePaymentService::class, $mockCashfree);

        $this->postJson('/api/payment/cashfree/verify', ['order_id' => $paidOrderId])->assertStatus(200);
        $this->assertEquals(1, BundleOfferRedemption::count());

        // Admin report counts only the 1 paid order
        Sanctum::actingAs($this->admin);
        $reportRes = $this->getJson('/api/admin/bundle-offers/reports/overview');
        $reportRes->assertStatus(200)
            ->assertJsonPath('data.summary.total_bundle_orders', 1)
            ->assertJsonPath('data.summary.total_bundle_units_sold', 3)
            ->assertJsonPath('data.summary.actual_revenue', 999);
    }

    public function test_banner_upload_and_placement_filtering(): void
    {
        Sanctum::actingAs($this->admin);
        \Illuminate\Support\Facades\Storage::fake('public');

        $file = \Illuminate\Http\UploadedFile::fake()->image('combo-banner.jpg', 1200, 400);
        $uploadRes = $this->postJson('/api/admin/bundle-offers/upload-banner', ['image' => $file]);
        $uploadRes->assertStatus(200)->assertJsonPath('success', true);
        $this->assertNotEmpty($uploadRes->json('resolved_url'));

        $offer = $this->createBlouseComboOffer([
            'banner_image' => $uploadRes->json('url'),
            'show_on_home' => true,
            'show_in_announcement' => false,
        ]);

        // Placement filtering
        $this->getJson('/api/bundle-offers/active?placement=home')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/bundle-offers/active?placement=announcement')
            ->assertStatus(200)
            ->assertJsonCount(0, 'data');

        // Product eligibility filtering
        $blouseProductId = $this->blouseVariants['A']->product_id;
        $this->getJson("/api/bundle-offers/active?product_id={$blouseProductId}")
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $offer->id);
    }

    public function test_hero_slide_supports_image_only_display_mode(): void
    {
        Sanctum::actingAs($this->admin);

        $res = $this->postJson('/api/admin/hero-slides', [
            'display_mode' => 'image_only',
            'left_image' => '/storage/hero_banners/promo.jpg',
            'button_link' => '/offers/december-blouse-combo',
            'is_active' => true,
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.display_mode', 'image_only')
            ->assertJsonPath('data.button_link', '/offers/december-blouse-combo');

        $slides = $this->getJson('/api/storefront/hero-slides')
            ->assertStatus(200)
            ->json('data');
        $this->assertTrue(collect($slides)->contains(fn ($s) => ($s['display_mode'] ?? null) === 'image_only'));
    }
}
