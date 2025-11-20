@extends('layouts.cashier')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-header">
                <h1 class="display-6 fw-bold text-primary mb-2">
                    <i class="bi bi-speedometer2 me-3"></i>Dashboard Kasir
                </h1>
                <p class="text-muted">Selamat datang, {{ Auth::user()->name }}! Kelola pembayaran dan verifikasi transaksi dengan mudah.</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="quick-action-card" onclick="window.location.href='{{ route('cashier.bookings') }}'">
                <div class="card-icon bg-warning">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="card-content">
                    <h3>Kelola Booking</h3>
                    <p>Kelola semua booking hotel</p>
                    <span class="badge bg-warning">{{ $pendingPayments }} Pending</span>
                </div>
                <div class="card-arrow">
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="quick-action-card" onclick="window.location.href='{{ route('cashier.rooms') }}'">
                <div class="card-icon bg-info">
                    <i class="bi bi-building"></i>
                </div>
                <div class="card-content">
                    <h3>Kelola Kamar</h3>
                    <p>Atur status & kelola kamar</p>
                    <span class="badge bg-info">Kelola Status</span>
                </div>
                <div class="card-arrow">
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="quick-action-card" onclick="window.location.href='{{ route('cashier.history') }}'">
                <div class="card-icon bg-success">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="card-content">
                    <h3>Riwayat</h3>
                    <p>Lihat riwayat transaksi</p>
                    <span class="badge bg-success">{{ $todayPayments }} Hari Ini</span>
                </div>
                <div class="card-arrow">
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="quick-action-card" onclick="window.location.href='{{ route('cashier.profile') }}'">
                <div class="card-icon bg-primary">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div class="card-content">
                    <h3>Profil Kasir</h3>
                    <p>Kelola profil Anda</p>
                    <span class="badge bg-primary">Edit Profil</span>
                </div>
                <div class="card-arrow">
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="stats-icon bg-warning">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stats-content">
                    <h4>{{ $pendingPayments }}</h4>
                    <p>Pembayaran Pending</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="stats-icon bg-success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stats-content">
                    <h4>{{ $todayPayments }}</h4>
                    <p>Disetujui Hari Ini</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="stats-icon bg-info">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="stats-content">
                    <h4>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h4>
                    <p>Pendapatan Hari Ini</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="stats-icon bg-primary">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div class="stats-content">
                    <h4>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                    <p>Total Pendapatan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row g-4">
        <!-- Pending Payments -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="card-header">
                    <h5><i class="bi bi-clock-history me-2"></i>Pembayaran Menunggu Persetujuan</h5>
                    <a href="{{ route('cashier.pending-payments') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @forelse($pendingPaymentsList as $payment)
                    <div class="payment-item">
                        <div class="payment-info">
                            <div class="payment-icon">
                                <i class="bi bi-credit-card"></i>
                            </div>
                            <div class="payment-details">
                                <h6>{{ $payment->booking->user->name }}</h6>
                                <p>{{ $payment->booking->kamar->hotel->nama_hotel }}</p>
                                <small>{{ $payment->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <div class="payment-actions">
                            <div class="payment-amount">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                            <div class="action-buttons">
                                <form action="{{ route('cashier.payments.approve', $payment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('cashier.payments.reject', $payment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="bi bi-check-circle text-success"></i>
                        <p>Tidak ada pembayaran yang menunggu persetujuan</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-4">
            <div class="content-card">
                <div class="card-header">
                    <h5><i class="bi bi-activity me-2"></i>Aktivitas Terbaru</h5>
                </div>
                <div class="card-body">
                    @forelse($recentApprovals as $payment)
                    <div class="activity-item">
                        <div class="activity-icon bg-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="activity-content">
                            <h6>{{ $payment->booking->user->name }}</h6>
                            <p>{{ $payment->booking->kamar->hotel->nama_hotel }}</p>
                            <small>{{ $payment->updated_at->diffForHumans() }}</small>
                        </div>
                        <span class="badge bg-success">Disetujui</span>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="bi bi-clock text-muted"></i>
                        <p>Belum ada aktivitas hari ini</p>
                    </div>
                    @endforelse
                </div>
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

.welcome-header {
    background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
    color: white;
    padding: 2rem;
    border-radius: 20px;
    margin-bottom: 2rem;
}

.quick-action-card {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
    border: 1px solid rgba(226, 232, 240, 0.8);
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 1rem;
    height: 120px;
}

.quick-action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 50px rgba(15, 26, 48, 0.12);
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.card-content h3 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--text-dark);
}

.card-content p {
    color: var(--text-light);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.card-arrow {
    margin-left: auto;
    color: var(--text-light);
    font-size: 1.2rem;
}

.stats-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(15, 26, 48, 0.06);
    display: flex;
    align-items: center;
    gap: 1rem;
}

.stats-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: white;
}

.stats-content h4 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    color: var(--text-dark);
}

.stats-content p {
    color: var(--text-light);
    margin: 0;
    font-size: 0.9rem;
}

.content-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
    border: 1px solid rgba(226, 232, 240, 0.8);
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid rgba(226, 232, 240, 0.8);
    display: flex;
    justify-content: between;
    align-items: center;
}

.card-header h5 {
    margin: 0;
    font-weight: 600;
    color: var(--text-dark);
}

.card-body {
    padding: 1.5rem;
}

.payment-item {
    display: flex;
    justify-content: between;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
}

.payment-item:last-child {
    border-bottom: none;
}

.payment-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.payment-icon {
    width: 40px;
    height: 40px;
    background: var(--light-blue);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent-blue);
}

.payment-details h6 {
    margin: 0 0 0.25rem 0;
    font-weight: 600;
    color: var(--text-dark);
}

.payment-details p {
    margin: 0 0 0.25rem 0;
    color: var(--text-light);
    font-size: 0.9rem;
}

.payment-details small {
    color: var(--text-light);
    font-size: 0.8rem;
}

.payment-actions {
    text-align: right;
}

.payment-amount {
    font-weight: 600;
    color: var(--accent-blue);
    margin-bottom: 0.5rem;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.9rem;
}

.activity-content {
    flex: 1;
}

.activity-content h6 {
    margin: 0 0 0.25rem 0;
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--text-dark);
}

.activity-content p {
    margin: 0 0 0.25rem 0;
    color: var(--text-light);
    font-size: 0.8rem;
}

.activity-content small {
    color: var(--text-light);
    font-size: 0.75rem;
}

.empty-state {
    text-align: center;
    padding: 2rem;
    color: var(--text-light);
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
}

@media (max-width: 768px) {
    .quick-action-card {
        flex-direction: column;
        text-align: center;
        height: auto;
        padding: 1.5rem;
    }
    
    .card-arrow {
        margin-left: 0;
        margin-top: 1rem;
    }
    
    .payment-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .payment-actions {
        width: 100%;
        display: flex;
        justify-content: between;
        align-items: center;
    }
}
</style>
@endsection