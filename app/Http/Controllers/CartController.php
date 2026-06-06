<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cartItems = Cart::with('productVariant.product', 'product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn($item) => $this->itemPrice($item) * $item->quantity);

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'product_id' => 'nullable|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if (! $request->filled('product_variant_id') && ! $request->filled('product_id')) {
            return back()->with('error', 'Produk tidak valid.');
        }

        $existing = Cart::where('user_id', Auth::id())
            ->when($request->filled('product_variant_id'), function ($query) use ($request) {
                $query->where('product_variant_id', $request->product_variant_id);
            })
            ->when($request->filled('product_id'), function ($query) use ($request) {
                $query->where('product_id', $request->product_id);
            })
            ->first();

        if ($request->filled('product_variant_id')) {
            $variant = ProductVariant::findOrFail($request->product_variant_id);

            if ($variant->stock < $request->quantity) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }

            if ($existing) {
                $existing->increment('quantity', $request->quantity);
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_variant_id' => $request->product_variant_id,
                    'quantity' => $request->quantity,
                ]);
            }
        } else {
            $product = Product::findOrFail($request->product_id);

            if ($product->stock < $request->quantity) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }

            if ($existing) {
                $existing->increment('quantity', $request->quantity);
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $request->product_id,
                    'quantity' => $request->quantity,
                ]);
            }
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    private function itemPrice(Cart $item): float
    {
        if ($item->productVariant) {
            return (float) $item->productVariant->price;
        }

        return (float) ($item->product->price ?? 0);
    }
}
