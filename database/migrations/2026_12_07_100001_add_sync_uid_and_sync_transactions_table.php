<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['categories', 'colors', 'sizes', 'products', 'product_variants'];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'sync_uid')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('sync_uid', 64)->nullable()->unique()->after('id');
                });
            }
        }

        // Backfill sync_uid for all existing rows
        if (Schema::hasTable('products')) {
            DB::table('products')->whereNull('sync_uid')->orderBy('id')->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    DB::table('products')->where('id', $row->id)->update([
                        'sync_uid' => $row->uuid ?: (string) Str::uuid(),
                    ]);
                }
            });
        }

        foreach (['categories', 'colors', 'sizes', 'product_variants'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                DB::table($tableName)->whereNull('sync_uid')->orderBy('id')->chunkById(200, function ($rows) use ($tableName) {
                    foreach ($rows as $row) {
                        DB::table($tableName)->where('id', $row->id)->update([
                            'sync_uid' => (string) Str::uuid(),
                        ]);
                    }
                });
            }
        }

        if (! Schema::hasTable('sync_transactions')) {
            Schema::create('sync_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('transaction_id', 64)->unique();
                $table->string('direction', 30); // outbound_catalog, outbound_event, inbound_stock
                $table->string('entity_type', 40); // catalog, product, category, color, size, stock
                $table->unsignedInteger('records_count')->default(0);
                $table->string('payload_hash', 64);
                $table->string('status', 30)->default('sent'); // sent, verified, failed
                $table->timestamp('verified_at')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ims_pending_events')) {
            Schema::create('ims_pending_events', function (Blueprint $table) {
                $table->id();
                $table->string('entity_type', 30); // product, category, color, size
                $table->unsignedBigInteger('entity_id');
                $table->string('sync_uid', 64)->index();
                $table->string('action', 20); // created, updated
                $table->json('old_payload')->nullable();
                $table->json('new_payload');
                $table->json('diff_summary')->nullable();
                $table->string('transaction_id', 64)->nullable()->index();
                $table->timestamp('dispatched_at')->nullable();
                $table->timestamp('acknowledged_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ims_pending_events');
        Schema::dropIfExists('sync_transactions');

        foreach (['categories', 'colors', 'sizes', 'products', 'product_variants'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'sync_uid')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropUnique(["{$table->getTable()}_sync_uid_unique"]);
                    $table->dropColumn('sync_uid');
                });
            }
        }
    }
};
