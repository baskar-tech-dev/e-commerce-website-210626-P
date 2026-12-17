<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bundle_offers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('slug', 220)->unique();
            $table->string('internal_reference', 100)->nullable()->index();
            $table->text('description')->nullable();
            $table->string('customer_title', 200);
            $table->text('customer_description')->nullable();

            // Offer configuration
            $table->string('offer_type', 40)->default('fixed_bundle'); // fixed_bundle, buy_x_get_y, quantity_discount
            $table->unsignedInteger('required_quantity')->default(3);
            $table->decimal('bundle_price', 12, 2)->nullable();
            $table->string('discount_type', 40)->nullable(); // fixed_price, percentage, flat, free_item
            $table->decimal('discount_value', 12, 2)->nullable();
            $table->unsignedInteger('buy_quantity')->nullable(); // For Buy X Get Y
            $table->unsignedInteger('get_quantity')->nullable(); // For Buy X Get Y

            // Eligibility
            $table->string('eligibility_type', 40)->default('category'); // category, products
            $table->decimal('min_product_price', 12, 2)->nullable();
            $table->decimal('max_product_price', 12, 2)->nullable();
            $table->boolean('require_active_products')->default(true);
            $table->boolean('require_in_stock_variants')->default(true);

            // Schedule
            $table->timestamp('start_at')->nullable()->index();
            $table->timestamp('end_at')->nullable()->index();
            $table->string('timezone', 64)->default('Asia/Kolkata');

            // Status & priority
            $table->string('status', 30)->default('draft')->index(); // draft, active, disabled
            $table->unsignedInteger('priority')->default(10)->index();

            // Restrictions & stacking
            $table->decimal('min_cart_value', 12, 2)->nullable();
            $table->unsignedInteger('max_bundles_per_order')->nullable();
            $table->unsignedInteger('max_bundles_per_customer')->nullable();
            $table->unsignedInteger('max_redemptions')->nullable();
            $table->boolean('allow_multiple_bundles')->default(true);
            $table->boolean('allow_additional_non_bundle')->default(true);
            $table->boolean('allow_coupon_combination')->default(false);
            $table->boolean('allow_product_discount_combination')->default(false);
            $table->boolean('logged_in_only')->default(false);
            $table->json('eligible_customer_ids')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->boolean('show_countdown')->default(true);

            $table->string('banner_image', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'start_at', 'end_at']);
        });

        Schema::create('bundle_offer_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bundle_offer_id')->constrained('bundle_offers')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->unique(['bundle_offer_id', 'category_id'], 'bo_cat_unique');
        });

        Schema::create('bundle_offer_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bundle_offer_id')->constrained('bundle_offers')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('eligibility_type', 30)->default('include');
            $table->unique(['bundle_offer_id', 'product_id'], 'bo_prod_unique');
        });

        Schema::create('bundle_offer_exclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bundle_offer_id')->constrained('bundle_offers')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unique(['bundle_offer_id', 'product_id'], 'bo_excl_unique');
        });

        Schema::create('bundle_offer_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bundle_offer_id')->constrained('bundle_offers')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->unsignedInteger('bundle_count')->default(1);
            $table->decimal('original_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('promotional_amount', 12, 2)->default(0);
            $table->timestamp('redeemed_at')->nullable()->index();
            $table->timestamps();

            $table->index(['bundle_offer_id', 'customer_id'], 'bo_redemption_cust_idx');
            $table->unique(['bundle_offer_id', 'order_id'], 'bo_redemption_order_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bundle_offer_redemptions');
        Schema::dropIfExists('bundle_offer_exclusions');
        Schema::dropIfExists('bundle_offer_products');
        Schema::dropIfExists('bundle_offer_categories');
        Schema::dropIfExists('bundle_offers');
    }
};
