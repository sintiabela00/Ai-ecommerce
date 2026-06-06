@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('content')
<h1 class="mb-4">Edit Brand</h1>

<form action="{{ route('admin.brands.update', $brand) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Nama Brand</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $brand->name) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
