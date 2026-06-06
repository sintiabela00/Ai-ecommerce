<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;

class WarehouseStockController extends Controller
{
    public function index()
    {
        $stocks = WarehouseStock::with('warehouse', 'productVariant.product')
            ->latest()
            ->paginate(15);

        $warehouses = Warehouse::orderBy('name')->get();
        $variants = ProductVariant::with('product')->orderBy('name')->get();
        $products = \App\Models\Product::orderBy('name')->get();

        return view('admin.warehouse-stocks.index', compact('stocks', 'warehouses', 'variants', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'product_id' => 'nullable|exists:products,id',
            'stock' => 'required|integer|min:0',
        ]);

        if (empty($validated['product_variant_id']) && empty($validated['product_id'])) {
            return back()->with('error', 'Pilih produk atau varian.');
        }

        $match = ['warehouse_id' => $validated['warehouse_id']];
        if (! empty($validated['product_variant_id'])) {
            $match['product_variant_id'] = $validated['product_variant_id'];
        } else {
            $match['product_id'] = $validated['product_id'];
        }

        WarehouseStock::updateOrCreate($match, ['stock' => $validated['stock']]);

        return back()->with('success', 'Stok gudang berhasil disimpan.');
    }

    public function update(Request $request, WarehouseStock $warehouseStock)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $warehouseStock->update(['stock' => $validated['stock']]);

        return back()->with('success', 'Stok gudang berhasil diperbarui.');
    }
}
