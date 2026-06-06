<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('carts') && Schema::hasColumn('carts', 'product_variant_id')) {
            DB::statement('ALTER TABLE carts MODIFY product_variant_id BIGINT UNSIGNED NULL');
        }

        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'product_variant_id')) {
            DB::statement('ALTER TABLE order_items MODIFY product_variant_id BIGINT UNSIGNED NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('carts') && Schema::hasColumn('carts', 'product_variant_id')) {
            DB::statement('ALTER TABLE carts MODIFY product_variant_id BIGINT UNSIGNED NOT NULL');
        }

        if (Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'product_variant_id')) {
            DB::statement('ALTER TABLE order_items MODIFY product_variant_id BIGINT UNSIGNED NOT NULL');
        }
    }
};
