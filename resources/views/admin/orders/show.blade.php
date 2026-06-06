@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
<h1 class="mb-4">Detail Pesanan #{{ $order->order_number }}</h1>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">Item Pesanan</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Varian</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->productVariant->product->name ?? '-' }}</td>
                                <td>{{ $item->productVariant->name ?? '-' }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <h5 class="text-end">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <select name="status" class="form-select">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Pembayaran</div>
            <div class="card-body">
                @if ($order->payment)
                    <p>Metode: {{ str_replace('_', ' ', ucfirst($order->payment->method)) }}</p>
                    <p>Status: <span class="badge bg-{{ $order->payment->status == 'approved' ? 'success' : ($order->payment->status == 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($order->payment->status) }}</span></p>
                    <p>Jumlah: Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</p>
                @else
                    <p class="text-muted">Belum ada data pembayaran.</p>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Pengiriman</div>
            <div class="card-body">
                @if ($order->shipment)
                    <p>Kurir: {{ strtoupper($order->shipment->courier) }}</p>
                    <p>Alamat: {{ $order->shipment->address }}</p>
                    <p>Resi: {{ $order->shipment->tracking_number ?? '-' }}</p>
                    <p>Status: <span class="badge bg-{{ $order->shipment->status == 'delivered' ? 'success' : ($order->shipment->status == 'shipped' ? 'info' : 'warning') }}">{{ ucfirst($order->shipment->status) }}</span></p>
                @else
                    <p class="text-muted">Belum ada data pengiriman.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
