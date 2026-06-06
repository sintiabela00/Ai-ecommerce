@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<h1 class="mb-4 fw-bold">Keranjang Belanja</h1>

@if ($cartItems->isEmpty())
    <div class="alert alert-info glass-card border-0">Keranjang kosong. <a href="{{ route('products.index') }}">Belanja sekarang</a></div>
@else
    <div class="table-responsive glass-card p-3 border-0 mb-3">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Varian</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cartItems as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->productVariant->product->name ?? $item->product->name ?? '-' }}</td>
                        <td>
                            @if ($item->productVariant)
                                <span class="badge text-bg-light">{{ $item->productVariant->name }}</span>
                            @else
                                <span class="badge text-bg-secondary">Produk langsung</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($item->productVariant->price ?? $item->product->price ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control" style="width: 80px">
                                <button type="submit" class="btn btn-sm btn-secondary">Update</button>
                            </form>
                        </td>
                        <td>Rp {{ number_format(($item->productVariant->price ?? $item->product->price ?? 0) * $item->quantity, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus item?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="glass-card p-3 d-flex justify-content-between align-items-center flex-wrap gap-3 border-0">
        <h4 class="mb-0">Total: <span class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span></h4>
        <a href="{{ route('orders.checkout') }}" class="btn btn-brand btn-lg">Checkout</a>
    </div>
@endif
@endsection
