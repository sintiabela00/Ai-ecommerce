@extends('layouts.admin')

@section('title', 'Kelola Brand')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Brand</h1>
    <a href="{{ route('admin.brands.create') }}" class="btn btn-primary">+ Tambah Brand</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Slug</th>
            <th>Jumlah Produk</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($brands as $brand)
            <tr>
                <td>{{ $brand->name }}</td>
                <td>{{ $brand->slug }}</td>
                <td>{{ $brand->products_count }}</td>
                <td>
                    <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div class="d-flex justify-content-center">{{ $brands->links() }}</div>
@endsection
