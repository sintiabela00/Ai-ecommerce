<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('warehouses')) {
            return;
        }

        if (DB::table('warehouses')->count() > 0) {
            return;
        }

        DB::table('warehouses')->insert([
            ['name' => 'Gudang Pusat', 'code' => 'WH-001', 'address' => 'Jl. Gudang Pusat No.1', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gudang Cabang', 'code' => 'WH-002', 'address' => 'Jl. Gudang Cabang No.2', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
