<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_bundle_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('bundle_offer_id')->nullable()->constrained('bundle_offers')->nullOnDelete();
            $table->string('bundle_group_uid', 64)->index();
            $table->string('campaign_name', 200);
            $table->string('offer_type', 40)->default('fixed_bundle');
            $table->unsignedInteger('required_quantity')->default(3);
            $table->unsignedInteger('bundle_count')->default(1);
            $table->decimal('original_amount', 12, 2)->default(0);
            $table->decimal('promotional_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->json('offer_snapshot')->nullable();
            $table->timestamps();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('order_bundle_group_id')
                ->nullable()
                ->constrained('order_bundle_groups')
                ->nullOnDelete();
            $table->decimal('bundle_discount', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['order_bundle_group_id']);
            $table->dropColumn(['order_bundle_group_id', 'bundle_discount']);
        });

        Schema::dropIfExists('order_bundle_groups');
    }
};
