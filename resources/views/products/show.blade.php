@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 glass-card">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge text-bg-light">{{ $product->category->name ?? '-' }}</span>
                    <span class="badge text-bg-light">{{ $product->brand->name ?? '-' }}</span>
                </div>
                <h1 class="fw-bold">{{ $product->name }}</h1>
                <p class="text-muted mb-4">{{ $product->description }}</p>
                <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                    <h3 class="text-primary fw-bold mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                    <small class="text-muted">Stok produk: {{ $product->stock }}</small>
                </div>
                <small class="text-muted">
                    Rating rata-rata:
                    <strong>{{ $averageRating ? number_format($averageRating, 1) : '-' }}/5</strong>
                    ({{ $product->reviews->count() }} review)
                </small>
            </div>
        </div>

        <div class="card border-0 glass-card mt-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="mb-0 fw-bold">Review Produk</h5>
            </div>
            <div class="card-body px-4 pb-4">
                @auth
                    @if ($canReview)
                        <form action="{{ route('products.reviews.store', $product) }}" method="POST" class="mb-4">
                            @csrf
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <select name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                                        <option value="">Rating</option>
                                        @for ($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" name="review" class="form-control @error('review') is-invalid @enderror" value="{{ old('review') }}" placeholder="Tulis pengalaman Anda..." required>
                                </div>
                            </div>
                            <button class="btn btn-brand mt-2" type="submit">Kirim Review</button>
                        </form>
                    @else
                        <div class="alert alert-warning">Review bisa diberikan setelah pesanan Anda berstatus selesai.</div>
                    @endif
                @else
                    <div class="alert alert-info mb-4">Silakan login untuk memberikan review.</div>
                @endauth

                @forelse ($product->reviews as $review)
                    <div class="border rounded-3 p-3 mb-2">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <strong>{{ $review->user->name ?? 'User' }}</strong>
                            <span class="badge text-bg-warning">{{ $review->rating }}/5</span>
                        </div>
                        <p class="mb-0 mt-2">{{ $review->review }}</p>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada review untuk produk ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 glass-card sticky-top" style="top: 92px;">
            <div class="card-header bg-white border-0 pt-4 px-4 fw-bold">Pilih Varian</div>
            <div class="card-body px-4 pb-4">
                @forelse ($product->variants as $variant)
                    <form action="{{ route('cart.store') }}" method="POST" class="mb-3 p-3 border rounded-3">
                        @csrf
                        <input type="hidden" name="product_variant_id" value="{{ $variant->id }}">
                        <h5 class="fw-bold">{{ $variant->name }}</h5>
                        <p class="mb-1">
                            Harga: Rp {{ number_format($variant->price, 0, ',', '.') }} |
                            Stok: {{ $variant->stock }}
                        </p>
                        <div class="input-group">
                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $variant->stock }}">
                            <button type="submit" class="btn btn-brand">+ Keranjang</button>
                        </div>
                    </form>
                @empty
                    <form action="{{ route('cart.store') }}" method="POST" class="mb-3 p-3 border rounded-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <h5 class="fw-bold">Beli produk ini</h5>
                        <p class="mb-1">Harga: Rp {{ number_format($product->price, 0, ',', '.') }} | Stok: {{ $product->stock }}</p>
                        <div class="input-group">
                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}">
                            <button type="submit" class="btn btn-brand">+ Keranjang</button>
                        </div>
                    </form>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
