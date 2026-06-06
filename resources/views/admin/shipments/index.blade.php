@extends('layouts.admin')

@section('title', 'Kelola Pengiriman')

@section('content')
<h1 class="mb-4">Pengiriman</h1>

<table class="table">
    <thead>
        <tr>
            <th>No. Pesanan</th>
            <th>User</th>
            <th>Kurir</th>
            <th>Resi</th>
            <th>Alamat</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($shipments as $shipment)
            <tr>
                <td>{{ $shipment->order->order_number }}</td>
                <td>{{ $shipment->order->user->name }}</td>
                <td>{{ strtoupper($shipment->courier) }}</td>
                <td>{{ $shipment->tracking_number ?? '-' }}</td>
                <td>{{ Str::limit($shipment->address, 30) }}</td>
                <td>
                    <span class="badge bg-{{ $shipment->status == 'delivered' ? 'success' : ($shipment->status == 'shipped' ? 'info' : 'warning') }}">
                        {{ ucfirst($shipment->status) }}
                    </span>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#shipmentModal{{ $shipment->id }}">Update</button>

                    <div class="modal fade" id="shipmentModal{{ $shipment->id }}">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.shipments.update', $shipment) }}" method="POST">
                                @csrf @method('PATCH')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5>Update Pengiriman</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="tracking_number" class="form-label">No. Resi</label>
                                            <input type="text" name="tracking_number" class="form-control" value="{{ $shipment->tracking_number }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="pending" {{ $shipment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="shipped" {{ $shipment->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                                                <option value="delivered" {{ $shipment->status == 'delivered' ? 'selected' : '' }}>Terkirim</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div class="d-flex justify-content-center">{{ $shipments->links() }}</div>
@endsection
