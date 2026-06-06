@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<h1 class="mb-4">Tambah Produk</h1>

<form action="{{ route('admin.products.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label for="brand_id" class="form-label">Brand</label>
                <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror" required>
                    <option value="">Pilih Brand</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
                @error('brand_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label for="price" class="form-label">Harga</label>
                <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', 0) }}" min="0" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label for="stock" class="form-label">Stok</label>
                <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}" min="0" required>
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label for="image" class="form-label">URL Gambar</label>
                <input type="text" name="image" id="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image') }}">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" checked>
        <label for="is_active" class="form-check-label">Aktif</label>
    </div>

    <h4 class="mt-4">Varian Produk</h4>
    <div id="variants">
        <div class="row variant-item mb-2">
            <div class="col-md-4">
                <input type="text" name="variants[0][name]" class="form-control" placeholder="Nama varian (mis: Ukuran M)">
            </div>
            <div class="col-md-3">
                <input type="number" name="variants[0][price]" class="form-control" placeholder="Harga" min="0" step="0.01">
            </div>
            <div class="col-md-3">
                <input type="number" name="variants[0][stock]" class="form-control" placeholder="Stok" min="0">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-remove-variant">Hapus</button>
            </div>
        </div>
    </div>
    <button type="button" id="add-variant" class="btn btn-secondary mb-4">+ Tambah Varian</button>

    <div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>

<script>
    let variantIndex = 1;
    document.getElementById('add-variant')?.addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'row variant-item mb-2';
        div.innerHTML = `
            <div class="col-md-4">
                <input type="text" name="variants[${variantIndex}][name]" class="form-control" placeholder="Nama varian">
            </div>
            <div class="col-md-3">
                <input type="number" name="variants[${variantIndex}][price]" class="form-control" placeholder="Harga" min="0" step="0.01">
            </div>
            <div class="col-md-3">
                <input type="number" name="variants[${variantIndex}][stock]" class="form-control" placeholder="Stok" min="0">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-remove-variant">Hapus</button>
            </div>
        `;
        document.getElementById('variants').appendChild(div);
        variantIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove-variant')) {
            e.target.closest('.variant-item').remove();
        }
    });
</script>
@endsection
