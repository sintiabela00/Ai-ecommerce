@extends('layouts.admin')

@section('title', 'Kelola Stok Gudang')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah / Update Stok</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.warehouse-stocks.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Gudang</label>
                        <select name="warehouse_id" class="form-select" required>
                            <option value="">Pilih gudang</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }} ({{ $warehouse->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Produk (opsional jika pilih varian)</label>
                        <select name="product_id" class="form-select">
                            <option value="">Pilih produk</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Varian Produk</label>
                        <select name="product_variant_id" class="form-select" required>
                            <option value="">Pilih varian</option>
                            @foreach ($variants as $variant)
                                <option value="{{ $variant->id }}">{{ $variant->product->name ?? '-' }} - {{ $variant->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Stok</label>
                        <input type="number" min="0" name="stock" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Data Stok Gudang</div>
            <div class="card-body table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Gudang</th>
                            <th>Produk</th>
                            <th>Varian</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stocks as $stock)
                            <tr>
                                <td>{{ $stock->warehouse->name }}</td>
                                <td>
                                    @if ($stock->product)
                                        {{ $stock->product->name }}
                                    @else
                                        {{ $stock->productVariant->product->name ?? '-' }}
                                    @endif
                                </td>
                                <td>
                                    @if ($stock->productVariant)
                                        {{ $stock->productVariant->name }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $stock->stock }}</td>
                                <td>
                                    <form action="{{ route('admin.warehouse-stocks.update', $stock) }}" method="POST" class="d-flex gap-2 align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" min="0" name="stock" class="form-control form-control-sm" style="width: 95px" value="{{ $stock->stock }}">
                                        <button class="btn btn-sm btn-outline-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data stok gudang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">{{ $stocks->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
