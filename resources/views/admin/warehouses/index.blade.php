@extends('layouts.admin')

@section('title', 'Kelola Gudang')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Gudang</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.warehouses.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Gudang</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode</label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror" required></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">Aktif</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Gudang</div>
            <div class="card-body table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kode</th>
                            <th>Alamat</th>
                            <th>Stok Item</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($warehouses as $warehouse)
                            <tr>
                                <td>{{ $warehouse->name }}</td>
                                <td>{{ $warehouse->code }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($warehouse->address, 40) }}</td>
                                <td>{{ $warehouse->stocks_count }}</td>
                                <td>
                                    <span class="badge bg-{{ $warehouse->is_active ? 'success' : 'secondary' }}">{{ $warehouse->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#warehouseModal{{ $warehouse->id }}">Edit</button>
                                    <form action="{{ route('admin.warehouses.destroy', $warehouse) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus gudang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>

                                    <div class="modal fade" id="warehouseModal{{ $warehouse->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form method="POST" action="{{ route('admin.warehouses.update', $warehouse) }}" class="modal-content">
                                                @csrf
                                                @method('PATCH')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Gudang</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Gudang</label>
                                                        <input type="text" name="name" class="form-control" value="{{ $warehouse->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Kode</label>
                                                        <input type="text" name="code" class="form-control" value="{{ $warehouse->code }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Alamat</label>
                                                        <textarea name="address" class="form-control" rows="3" required>{{ $warehouse->address }}</textarea>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive{{ $warehouse->id }}" value="1" {{ $warehouse->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="isActive{{ $warehouse->id }}">Aktif</label>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data gudang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">{{ $warehouses->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
