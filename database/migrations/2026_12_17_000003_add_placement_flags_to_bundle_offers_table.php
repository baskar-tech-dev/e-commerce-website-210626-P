<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bundle_offers', function (Blueprint $table) {
            $table->boolean('show_on_home')->default(true);
            $table->boolean('show_in_announcement')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('bundle_offers', function (Blueprint $table) {
            $table->dropColumn(['show_on_home', 'show_in_announcement']);
        });
    }
};
