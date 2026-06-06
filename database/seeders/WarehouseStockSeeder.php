<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class WarehouseStockSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('warehouse_stocks') || ! Schema::hasTable('product_variants') || ! Schema::hasTable('warehouses')) {
            return;
        }

        if (DB::table('warehouse_stocks')->count() > 0) {
            return;
        }

        $variant = DB::table('product_variants')->first();
        $warehouse = DB::table('warehouses')->first();

        if (! $variant || ! $warehouse) {
            return;
        }

        DB::table('warehouse_stocks')->insert([
            'warehouse_id' => $warehouse->id,
            'product_variant_id' => $variant->id,
            'stock' => 50,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
