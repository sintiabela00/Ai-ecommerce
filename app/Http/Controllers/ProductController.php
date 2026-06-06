<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category', 'brand', 'variants')
            ->where('is_active', true)
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->q . '%');
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->when($request->filled('brand'), function ($query) use ($request) {
                $query->where('brand_id', $request->brand);
            })
            ->latest()
            ->paginate(12)
            ->appends($request->query());

        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    public function show(Product $product)
    {
        $product->load([
            'category',
            'brand',
            'variants',
            'reviews' => fn ($query) => $query->with('user')->latest(),
        ]);

        $averageRating = $product->reviews->avg('rating');

        $canReview = false;
        if (Auth::check()) {
            $canReview = Order::query()
                ->where('user_id', Auth::id())
                ->where('status', 'completed')
                ->whereHas('items.productVariant', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->exists();
        }

        return view('products.show', compact('product', 'averageRating', 'canReview'));
    }
}
