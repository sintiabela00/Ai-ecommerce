@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h1 class="mb-4 fw-bold">Checkout</h1>

<div class="row">
    <div class="col-md-7">
        <div class="card border-0 glass-card">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-bold">Form Pesanan</div>
            <div class="card-body">
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat Pengiriman</label>
                        <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="courier" class="form-label">Kurir</label>
                        <select name="courier" id="courier" class="form-select @error('courier') is-invalid @enderror" required>
                            <option value="">Pilih Kurir</option>
                            <option value="jne" {{ old('courier') == 'jne' ? 'selected' : '' }}>JNE</option>
                            <option value="jnt" {{ old('courier') == 'jnt' ? 'selected' : '' }}>J&T</option>
                            <option value="sicepat" {{ old('courier') == 'sicepat' ? 'selected' : '' }}>SiCepat</option>
                            <option value="pos" {{ old('courier') == 'pos' ? 'selected' : '' }}>POS Indonesia</option>
                        </select>
                        @error('courier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                            <option value="">Pilih Pembayaran</option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>COD</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan (opsional)</label>
                        <textarea name="notes" id="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-brand w-100">Buat Pesanan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 glass-card">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-bold">Ringkasan Pesanan</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jml</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cartItems as $item)
                            <tr>
                                <td>
                                    {{ $item->productVariant->product->name ?? $item->product->name ?? '-' }}
                                    @if ($item->productVariant)
                                        - {{ $item->productVariant->name }}
                                    @endif
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format(($item->productVariant->price ?? $item->product->price ?? 0) * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <h5 class="text-end">Total: <span class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span></h5>
            </div>
        </div>
    </div>
</div>
@endsection
