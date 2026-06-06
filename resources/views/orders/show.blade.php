@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<h1 class="mb-4 fw-bold">Detail Pesanan #{{ $order->order_number }}</h1>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3 border-0 glass-card">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-bold">Item Pesanan</div>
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

        <div class="card mb-3 border-0 glass-card">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-bold">Pengiriman</div>
            <div class="card-body">
                @if ($order->shipment)
                    <p><strong>Kurir:</strong> {{ strtoupper($order->shipment->courier) }}</p>
                    <p><strong>Alamat:</strong> {{ $order->shipment->address }}</p>
                    <p><strong>No. Resi:</strong> {{ $order->shipment->tracking_number ?? '-' }}</p>
                    <p>
                        <strong>Status:</strong>
                        <span class="badge bg-{{ $order->shipment->status == 'delivered' ? 'success' : ($order->shipment->status == 'shipped' ? 'info' : 'warning') }}">
                            {{ ucfirst($order->shipment->status) }}
                        </span>
                    </p>
                @else
                    <p class="text-muted">Belum ada data pengiriman.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3 border-0 glass-card">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-bold">Status Pesanan</div>
            <div class="card-body">
                <p>
                    <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : ($order->status == 'processing' ? 'info' : 'warning')) }} fs-6">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
                <p><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                @if ($order->notes)
                    <p><strong>Catatan:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <div class="card mb-3 border-0 glass-card">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-bold">Pembayaran</div>
            <div class="card-body">
                @if ($order->payment)
                    <p><strong>Metode:</strong> {{ str_replace('_', ' ', ucfirst($order->payment->method)) }}</p>
                    <p><strong>Status:</strong>
                        <span class="badge bg-{{ $order->payment->status == 'approved' ? 'success' : ($order->payment->status == 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($order->payment->status) }}
                        </span>
                    </p>

                    @if ($order->payment->proof_image)
                        <p class="mb-1"><strong>Bukti:</strong></p>
                        <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Pembayaran" class="img-fluid rounded border mb-3">
                    @endif

                    @if (in_array($order->payment->status, ['pending', 'rejected']))
                        <form action="{{ route('orders.payment-proof', $order) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                            @csrf
                            @method('PATCH')
                            <label class="form-label">Upload Bukti Pembayaran</label>
                            <input type="file" name="proof_image" class="form-control @error('proof_image') is-invalid @enderror" accept="image/*" required>
                            @error('proof_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <button class="btn btn-brand btn-sm mt-2" type="submit">Upload</button>
                        </form>
                    @endif

                    @if ($order->payment->notes)
                        <p class="mt-3 mb-0"><strong>Catatan Admin:</strong> {{ $order->payment->notes }}</p>
                    @endif
                @else
                    <p class="text-muted">Belum ada pembayaran.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
