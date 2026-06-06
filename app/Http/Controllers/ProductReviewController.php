<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        $hasCompletedOrder = $request->user()
            ->orders()
            ->where('status', 'completed')
            ->whereHas('items.productVariant', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        if (! $hasCompletedOrder) {
            return back()->with('error', 'Review hanya bisa diberikan setelah pesanan selesai.');
        }

        ProductReview::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
            ],
            [
                'rating' => $validated['rating'],
                'review' => $validated['review'],
            ]
        );

        return back()->with('success', 'Review berhasil disimpan.');
    }
}
