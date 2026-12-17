<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bundle_offers', function (Blueprint $table) {
            $table->boolean('allow_duplicate_products')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('bundle_offers', function (Blueprint $table) {
            $table->dropColumn('allow_duplicate_products');
        });
    }
};
