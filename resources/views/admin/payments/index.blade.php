@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')

@section('content')
<h1 class="mb-4">Pembayaran</h1>

<table class="table">
    <thead>
        <tr>
            <th>No. Pesanan</th>
            <th>User</th>
            <th>Metode</th>
            <th>Jumlah</th>
            <th>Bukti</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($payments as $payment)
            <tr>
                <td>{{ $payment->order->order_number }}</td>
                <td>{{ $payment->order->user->name }}</td>
                <td>{{ str_replace('_', ' ', ucfirst($payment->method)) }}</td>
                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                <td>
                    @if ($payment->proof_image)
                        <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>
                    @else
                        <span class="text-muted">Belum upload</span>
                    @endif
                </td>
                <td>
                    <span class="badge bg-{{ $payment->status == 'approved' ? 'success' : ($payment->status == 'rejected' ? 'danger' : 'warning') }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
                <td>
                    @if ($payment->status === 'pending')
                        <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                        </form>
                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $payment->id }}">Tolak</button>

                        <div class="modal fade" id="rejectModal{{ $payment->id }}">
                            <div class="modal-dialog">
                                <form action="{{ route('admin.payments.reject', $payment) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Tolak Pembayaran</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="notes" class="form-label">Alasan Penolakan</label>
                                                <textarea name="notes" class="form-control" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Tolak</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div class="d-flex justify-content-center">{{ $payments->links() }}</div>
@endsection
