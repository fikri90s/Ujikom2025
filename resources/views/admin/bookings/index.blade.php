@extends('layouts.admin')

@section('title', 'Kelola Booking')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-6 fw-bold text-primary mb-2">Kelola Booking</h1>
            <p class="text-muted">Kelola semua booking hotel</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card luxury-card text-center">
                <div class="card-body">
                    <div class="icon-circle bg-primary mx-auto mb-3">
                        <i class="bi bi-calendar-check text-white"></i>
                    </div>
                    <h4 class="fw-bold text-primary">{{ $totalBookings }}</h4>
                    <p class="text-muted mb-0">Total Booking</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card luxury-card text-center">
                <div class="card-body">
                    <div class="icon-circle bg-warning mx-auto mb-3">
                        <i class="bi bi-hourglass-split text-white"></i>
                    </div>
                    <h4 class="fw-bold text-warning">{{ $pendingBookings }}</h4>
                    <p class="text-muted mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card luxury-card text-center">
                <div class="card-body">
                    <div class="icon-circle bg-success mx-auto mb-3">
                        <i class="bi bi-check-circle text-white"></i>
                    </div>
                    <h4 class="fw-bold text-success">{{ $confirmedBookings }}</h4>
                    <p class="text-muted mb-0">Confirmed</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card luxury-card text-center">
                <div class="card-body">
                    <div class="icon-circle bg-danger mx-auto mb-3">
                        <i class="bi bi-x-circle text-white"></i>
                    </div>
                    <h4 class="fw-bold text-danger">{{ $cancelledBookings }}</h4>
                    <p class="text-muted mb-0">Cancelled</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="card luxury-card">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Daftar Booking</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Hotel</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Tamu</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td><strong>#{{ $booking->id }}</strong></td>
                            <td>
                                <div>
                                    <strong>{{ $booking->user->name }}</strong><br>
                                    <small class="text-muted">{{ $booking->user->email }}</small>
                                </div>
                            </td>
                            <td>{{ $booking->kamar->hotel->nama_hotel }}</td>
                            <td>{{ $booking->kamar->nama_kamar }}</td>
                            <td>{{ $booking->check_in }}</td>
                            <td>{{ $booking->check_out }}</td>
                            <td>{{ $booking->guests }} orang</td>
                            <td><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : ($booking->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td>
                                @if($booking->payment)
                                <span class="badge bg-{{ $booking->payment->status === 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($booking->payment->status) }}
                                </span>
                                @else
                                <span class="badge bg-secondary">No Payment</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Aksi
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" class="dropdown-item text-success">
                                                    <i class="bi bi-check-circle me-2"></i>Konfirmasi
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-x-circle me-2"></i>Batalkan
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="dropdown-item text-info">
                                                    <i class="bi bi-check-all me-2"></i>Selesai
                                                </button>
                                            </form>
                                        </li>
                                        @if($booking->payment)
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a href="{{ route('payment.view-invoice', $booking->payment->id) }}" class="dropdown-item">
                                                <i class="bi bi-file-text me-2"></i>Lihat Invoice
                                            </a>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bi bi-calendar-x display-4 d-block mb-3"></i>
                                    <p>Belum ada booking</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $bookings->links() }}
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

.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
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