<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ProductReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('product_reviews') || ! Schema::hasTable('products') || ! Schema::hasTable('users')) {
            return;
        }

        if (DB::table('product_reviews')->count() > 0) {
            return;
        }

        $product = DB::table('products')->first();
        $user = DB::table('users')->first();

        if (! $product || ! $user) {
            return;
        }

        DB::table('product_reviews')->insert([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
            'review' => 'Produk bagus, recommended!',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
