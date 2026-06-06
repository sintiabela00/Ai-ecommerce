<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipment;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = Order::with('items.productVariant.product', 'items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.productVariant.product', 'items.product', 'payment', 'shipment');

        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        $cartItems = Cart::with('productVariant.product', 'product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        $total = $cartItems->sum(fn($item) => $this->itemPrice($item) * $item->quantity);

        return view('orders.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'courier' => 'required|string',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $cartItems = Cart::with('productVariant.product', 'product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        DB::beginTransaction();
        try {
            $total = $cartItems->sum(fn($item) => $this->itemPrice($item) * $item->quantity);

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_price' => $total,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            foreach ($cartItems as $item) {
                if ($item->productVariant) {
                    $variant = $item->productVariant()->lockForUpdate()->first();
                    if (! $variant || $variant->stock < $item->quantity) {
                        throw ValidationException::withMessages([
                            'stock' => 'Stok produk tidak mencukupi saat checkout. Mohon perbarui keranjang Anda.',
                        ]);
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_variant_id' => $item->product_variant_id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $variant->price,
                    ]);

                    $variant->decrement('stock', $item->quantity);

                    if (Schema::hasTable('warehouse_stocks')) {
                        $this->decreaseWarehouseStock($variant->id, $item->quantity);
                    }
                } else {
                    $product = $item->product()->lockForUpdate()->first();
                    if (! $product || $product->stock < $item->quantity) {
                        throw ValidationException::withMessages([
                            'stock' => 'Stok produk tidak mencukupi saat checkout. Mohon perbarui keranjang Anda.',
                        ]);
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_variant_id' => null,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $product->price,
                    ]);

                    $product->decrement('stock', $item->quantity);

                    if (Schema::hasTable('warehouse_stocks')) {
                        $this->decreaseWarehouseStockByProduct($product->id, $item->quantity);
                    }
                }
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $request->payment_method,
                'status' => 'pending',
                'amount' => $total,
            ]);

            Shipment::create([
                'order_id' => $order->id,
                'courier' => $request->courier,
                'status' => 'pending',
                'address' => $request->address,
            ]);

            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Pesanan berhasil dibuat dan tersimpan di Pesanan Saya. No. Pesanan: ' . $order->order_number);
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function uploadPaymentProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if (! $order->payment) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $path = $validated['proof_image']->store('payment-proofs', 'public');

        $order->payment->update([
            'proof_image' => $path,
            'status' => 'pending',
            'notes' => null,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    private function decreaseWarehouseStock(int $productVariantId, int $quantity): void
    {
        $remaining = $quantity;
        // Prefer stocks tied to the product variant; fall back to product-level stocks
        $stocks = WarehouseStock::where('product_variant_id', $productVariantId)
            ->where('stock', '>', 0)
            ->orderByDesc('stock')
            ->lockForUpdate()
            ->get();

        if ($stocks->isEmpty()) {
            $variant = \App\Models\ProductVariant::find($productVariantId);
            if ($variant) {
                $stocks = WarehouseStock::where('product_id', $variant->product_id)
                    ->where('stock', '>', 0)
                    ->orderByDesc('stock')
                    ->lockForUpdate()
                    ->get();
            }
        }

        foreach ($stocks as $stock) {
            if ($remaining <= 0) {
                break;
            }

            $deduct = min($stock->stock, $remaining);
            $stock->decrement('stock', $deduct);
            $remaining -= $deduct;
        }

        if ($remaining > 0) {
            throw ValidationException::withMessages([
                'stock' => 'Stok gudang tidak mencukupi untuk menyelesaikan checkout.',
            ]);
        }
    }

    private function decreaseWarehouseStockByProduct(int $productId, int $quantity): void
    {
        $remaining = $quantity;
        $stocks = WarehouseStock::where('product_id', $productId)
            ->where('stock', '>', 0)
            ->orderByDesc('stock')
            ->lockForUpdate()
            ->get();

        foreach ($stocks as $stock) {
            if ($remaining <= 0) {
                break;
            }

            $deduct = min($stock->stock, $remaining);
            $stock->decrement('stock', $deduct);
            $remaining -= $deduct;
        }

        if ($remaining > 0) {
            throw ValidationException::withMessages([
                'stock' => 'Stok gudang tidak mencukupi untuk menyelesaikan checkout.',
            ]);
        }
    }

    private function itemPrice(Cart $item): float
    {
        if ($item->productVariant) {
            return (float) $item->productVariant->price;
        }

        return (float) ($item->product->price ?? 0);
    }
}
