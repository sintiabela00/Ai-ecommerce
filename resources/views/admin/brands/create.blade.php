@extends('layouts.admin')

@section('title', 'Tambah Brand')

@section('content')
<h1 class="mb-4">Tambah Brand</h1>

<form action="{{ route('admin.brands.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nama Brand</label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
