@extends('layouts.cashier')

@section('title', 'Pembayaran Pending')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-6 fw-bold text-primary mb-2">Pembayaran Menunggu Persetujuan</h1>
            <p class="text-muted">Verifikasi dan setujui pembayaran customer</p>
        </div>
    </div>

    <!-- Pending Payments Table -->
    <div class="card luxury-card">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Daftar Pembayaran Pending</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Hotel</th>
                            <th>Kamar</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td><strong>#{{ $payment->getInvoiceNumber() }}</strong></td>
                            <td>
                                <div>
                                    <strong>{{ $payment->booking->user->name }}</strong><br>
                                    <small class="text-muted">{{ $payment->booking->user->email }}</small>
                                </div>
                            </td>
                            <td>{{ $payment->booking->kamar->hotel->nama_hotel }}</td>
                            <td>{{ $payment->booking->kamar->nama_kamar }}</td>
                            <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                            <td><strong class="text-primary">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge bg-warning">Pending</span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <form action="{{ route('cashier.payments.approve', $payment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui pembayaran ini?')">
                                            <i class="bi bi-check-circle me-1"></i>Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('cashier.payments.reject', $payment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-danger btn-sm ms-1" onclick="return confirm('Tolak pembayaran ini?')">
                                            <i class="bi bi-x-circle me-1"></i>Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bi bi-check-circle display-4 d-block mb-3 text-success"></i>
                                    <p>Tidak ada pembayaran yang menunggu persetujuan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --primary-blue: #0f1a30;
    --secondary-blue: #1e2f4d;
    --accent-blue: #3b82f6;
    --light-blue: #e6f0ff;
    --gold: #d4af37;
    --white: #ffffff;
    --light-gray: #f8fafc;
    --text-dark: #1e293b;
    --text-light: #64748b;
}

.luxury-card {
    background: var(--white);
    border-radius: 20px;
    box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
    border: 1px solid rgba(226, 232, 240, 0.8);
    transition: all 0.3s ease;
}

.luxury-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 50px rgba(15, 26, 48, 0.12);
}

.table th {
    background: var(--primary-blue) !important;
    color: white !important;
    border: none;
    font-weight: 600;
}

.table-hover tbody tr:hover {
    background-color: var(--light-blue);
}
</style>
@endsection