@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<section class="glass-card p-4 mb-4 border-0">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="mb-2 fw-bold">Temukan Produk Favoritmu</h1>
            <p class="text-muted mb-0">Koleksi pilihan dengan kualitas terbaik untuk kebutuhan harian.</p>
        </div>
        <div class="col-lg-4 mt-3 mt-lg-0 text-lg-end">
            <span class="badge text-bg-light px-3 py-2">{{ $products->total() }} produk tersedia</span>
        </div>
    </div>
</section>

<section class="glass-card p-3 p-lg-4 mb-4 border-0">
    <form method="GET" action="{{ route('products.index') }}" class="row g-2">
        <div class="col-lg-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk...">
        </div>
        <div class="col-lg-3">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2">
            <select name="brand" class="form-select">
                <option value="">Semua Brand</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" {{ (string) request('brand') === (string) $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 d-grid">
            <button type="submit" class="btn btn-brand">Filter</button>
        </div>
    </form>
</section>

<div class="row g-3">
    @forelse ($products as $product)
        <div class="col-sm-6 col-lg-3">
            <article class="card h-100 border-0 glass-card">
                <div class="card-body d-flex flex-column">
                    <div class="mb-2 d-flex justify-content-between align-items-start gap-2">
                        <span class="badge text-bg-light">{{ $product->category->name ?? '-' }}</span>
                        <small class="text-muted">{{ $product->brand->name ?? '-' }}</small>
                    </div>
                    <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                    <p class="card-text text-muted small mb-3">{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
                    <p class="fw-bold fs-5 text-primary mt-auto mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Stok {{ $product->stock }}</small>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-brand">Detail</a>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Produk tidak ditemukan.</div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center">
    {{ $products->links() }}
</div>
@endsection
