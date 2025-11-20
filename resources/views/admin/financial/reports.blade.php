@extends('layouts.admin')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-6 fw-bold text-primary mb-2">Laporan Keuangan</h1>
            <p class="text-muted">Pantau pendapatan dan transaksi hotel</p>
        </div>
    </div>

    <!-- Revenue Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-4 col-md-6">
            <div class="card luxury-card h-100">
                <div class="card-body text-center">
                    <div class="icon-circle bg-success mx-auto mb-3">
                        <i class="bi bi-currency-dollar text-white"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <p class="text-muted mb-0">Total Pendapatan</p>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card luxury-card h-100">
                <div class="card-body text-center">
                    <div class="icon-circle bg-info mx-auto mb-3">
                        <i class="bi bi-calendar-month text-white"></i>
                    </div>
                    <h3 class="fw-bold text-info mb-2">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
                    <p class="text-muted mb-0">Pendapatan Bulan Ini</p>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card luxury-card h-100">
                <div class="card-body text-center">
                    <div class="icon-circle bg-warning mx-auto mb-3">
                        <i class="bi bi-calendar-day text-white"></i>
                    </div>
                    <h3 class="fw-bold text-warning mb-2">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                    <p class="text-muted mb-0">Pendapatan Hari Ini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Chart -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card luxury-card">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Grafik Pendapatan Bulanan {{ date('Y') }}</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="card luxury-card">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Transaksi Terbaru</h5>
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
                        @forelse($recentTransactions as $payment)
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
                            <td><strong class="text-success">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge bg-success">Paid</span>
                            </td>
                            <td>
                                <a href="{{ route('payment.view-invoice', $payment->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-text me-1"></i>Invoice
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bi bi-receipt display-4 d-block mb-3"></i>
                                    <p>Belum ada transaksi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Monthly data from backend
    const monthlyData = @json($monthlyData);
    
    // Create array for all 12 months
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const revenues = new Array(12).fill(0);
    
    // Fill in actual data
    monthlyData.forEach(item => {
        revenues[item.month - 1] = item.total;
    });
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: revenues,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection