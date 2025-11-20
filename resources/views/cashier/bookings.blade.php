@extends('layouts.cashier')

@section('title', 'Kelola Booking')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="bi bi-calendar-check me-3"></i>Kelola Booking</h1>
                <p>Kelola semua booking dan reservasi hotel</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="content-card">
                <div class="card-header">
                    <h5>Daftar Booking</h5>
                    <div class="header-actions">
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari booking..." id="searchBooking">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tamu</th>
                                    <th>Hotel</th>
                                    <th>Kamar</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Pembayaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                <tr>
                                    <td><span class="booking-id">#{{ $booking->id }}</span></td>
                                    <td>
                                        <div class="user-info">
                                            <strong>{{ $booking->user->name }}</strong>
                                            <small>{{ $booking->user->email }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $booking->kamar->hotel->nama_hotel ?? 'N/A' }}</td>
                                    <td>{{ $booking->kamar->nama_kamar ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</td>
                                    <td><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></td>
                                    <td>
                                        @if($booking->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($booking->status == 'confirmed')
                                            <span class="badge bg-success">Confirmed</span>
                                        @elseif($booking->status == 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($booking->payment)
                                            @if($booking->payment->status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($booking->payment->status == 'paid')
                                                <span class="badge bg-success">Paid</span>
                                            @elseif($booking->payment->status == 'failed')
                                                <span class="badge bg-danger">Failed</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">No Payment</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-outline-primary" onclick="viewBooking({{ $booking->id }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @if($booking->payment && $booking->payment->status == 'pending')
                                            <form action="{{ route('cashier.payments.approve', $booking->payment->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-check"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="bi bi-calendar-x"></i>
                                            <p>Belum ada booking</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
    color: white;
    padding: 2rem;
    border-radius: 20px;
    margin-bottom: 2rem;
}

.page-header h1 {
    margin: 0 0 0.5rem 0;
    font-weight: 700;
}

.page-header p {
    margin: 0;
    opacity: 0.9;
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

.header-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.search-box {
    position: relative;
    display: flex;
    align-items: center;
}

.search-box i {
    position: absolute;
    left: 12px;
    color: var(--text-light);
}

.search-box input {
    padding: 8px 12px 8px 35px;
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 10px;
    font-size: 0.9rem;
    width: 250px;
}

.search-box input:focus {
    outline: none;
    border-color: var(--accent-blue);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.table {
    margin: 0;
}

.table th {
    border-top: none;
    border-bottom: 2px solid rgba(226, 232, 240, 0.8);
    font-weight: 600;
    color: var(--text-dark);
    padding: 1rem 0.75rem;
}

.table td {
    border-top: 1px solid rgba(226, 232, 240, 0.5);
    padding: 1rem 0.75rem;
    vertical-align: middle;
}

.booking-id {
    font-family: 'Courier New', monospace;
    background: var(--light-blue);
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--accent-blue);
}

.user-info strong {
    display: block;
    color: var(--text-dark);
    font-size: 0.9rem;
}

.user-info small {
    color: var(--text-light);
    font-size: 0.8rem;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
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
    .header-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box input {
        width: 100%;
    }
    
    .table-responsive {
        font-size: 0.85rem;
    }
}
</style>

<script>
function viewBooking(id) {
    // Implement booking detail modal or redirect
    alert('View booking detail for ID: ' + id);
}

document.getElementById('searchBooking').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>
@endsection