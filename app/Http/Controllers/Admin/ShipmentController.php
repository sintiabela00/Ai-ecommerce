<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with('order.user')
            ->latest()
            ->paginate(10);

        return view('admin.shipments.index', compact('shipments'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $request->validate([
            'tracking_number' => 'nullable|string',
            'status' => 'required|in:pending,shipped,delivered',
        ]);

        $shipment->update([
            'tracking_number' => $request->tracking_number,
            'status' => $request->status,
        ]);

        if ($request->status === 'delivered') {
            $shipment->order->update(['status' => 'completed']);
        }

        return back()->with('success', 'Status pengiriman diperbarui.');
    }
}
