@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<h1 class="mb-4">Pesanan Saya</h1>

@if ($orders->isEmpty())
    <div class="alert alert-info">Belum ada pesanan. <a href="{{ route('products.index') }}">Belanja sekarang</a></div>
@else
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : ($order->status == 'processing' ? 'info' : 'warning')) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
