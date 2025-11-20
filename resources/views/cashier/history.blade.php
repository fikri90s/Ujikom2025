@extends('layouts.cashier')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="bi bi-journal-text me-3"></i>Riwayat Transaksi</h1>
                <p>Lihat semua riwayat transaksi dan pembayaran</p>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="filter-card">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="statusFilter">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Dari</label>
                        <input type="date" class="form-control" id="dateFrom">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Sampai</label>
                        <input type="date" class="form-control" id="dateTo">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" onclick="applyFilter()">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <button class="btn btn-outline-secondary" onclick="resetFilter()">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="content-card">
                <div class="card-header">
                    <h5>Riwayat Pembayaran</h5>
                    <div class="header-actions">
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari transaksi..." id="searchTransaction">
                        </div>
                        <button class="btn btn-outline-success btn-sm" onclick="exportData()">
                            <i class="bi bi-download"></i> Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Tamu</th>
                                    <th>Hotel</th>
                                    <th>Kamar</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Metode</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="transactionTable">
                                @forelse($payments as $payment)
                                <tr data-status="{{ $payment->status }}" data-date="{{ $payment->created_at->format('Y-m-d') }}">
                                    <td>
                                        <span class="transaction-id">#{{ $payment->id }}</span>
                                    </td>
                                    <td>
                                        <div class="date-info">
                                            <strong>{{ $payment->created_at->format('d M Y') }}</strong>
                                            <small>{{ $payment->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="user-info">
                                            <strong>{{ $payment->booking->user->name }}</strong>
                                            <small>{{ $payment->booking->user->email }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $payment->booking->kamar->hotel->nama_hotel ?? 'N/A' }}</td>
                                    <td>{{ $payment->booking->kamar->nama_kamar ?? 'N/A' }}</td>
                                    <td>
                                        <strong class="amount">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if($payment->status == 'pending')
                                            <span class="badge bg-warning">
                                                <i class="bi bi-clock"></i> Pending
                                            </span>
                                        @elseif($payment->status == 'paid')
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Paid
                                            </span>
                                        @elseif($payment->status == 'failed')
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle"></i> Failed
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="method-badge">
                                            @if($payment->method == 'online')
                                                <i class="bi bi-credit-card"></i> Online
                                            @else
                                                <i class="bi bi-bank"></i> Transfer
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-outline-primary" onclick="viewTransaction({{ $payment->id }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @if($payment->status == 'paid')
                                            <button class="btn btn-sm btn-outline-info" onclick="printInvoice({{ $payment->id }})">
                                                <i class="bi bi-printer"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="bi bi-journal-x"></i>
                                            <p>Belum ada riwayat transaksi</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mt-4">
        <div class="col-md-3">
            <div class="summary-card bg-primary">
                <div class="summary-icon">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div class="summary-content">
                    <h4>Rp {{ number_format($payments->where('status', 'paid')->sum('amount'), 0, ',', '.') }}</h4>
                    <p>Total Pendapatan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="summary-card bg-success">
                <div class="summary-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="summary-content">
                    <h4>{{ $payments->where('status', 'paid')->count() }}</h4>
                    <p>Transaksi Berhasil</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="summary-card bg-warning">
                <div class="summary-icon">
                    <i class="bi bi-clock"></i>
                </div>
                <div class="summary-content">
                    <h4>{{ $payments->where('status', 'pending')->count() }}</h4>
                    <p>Transaksi Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="summary-card bg-danger">
                <div class="summary-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div class="summary-content">
                    <h4>{{ $payments->where('status', 'failed')->count() }}</h4>
                    <p>Transaksi Gagal</p>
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

.filter-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(15, 26, 48, 0.06);
    border: 1px solid rgba(226, 232, 240, 0.8);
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

.transaction-id {
    font-family: 'Courier New', monospace;
    background: var(--light-blue);
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--accent-blue);
}

.date-info strong {
    display: block;
    color: var(--text-dark);
    font-size: 0.9rem;
}

.date-info small {
    color: var(--text-light);
    font-size: 0.8rem;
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

.amount {
    color: var(--accent-blue);
    font-size: 0.95rem;
}

.method-badge {
    background: var(--light-gray);
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.8rem;
    color: var(--text-dark);
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.summary-card {
    color: white;
    border-radius: 15px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.summary-icon {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.summary-content h4 {
    margin: 0 0 0.25rem 0;
    font-weight: 700;
    font-size: 1.5rem;
}

.summary-content p {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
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
    
    .summary-card {
        text-align: center;
        flex-direction: column;
    }
}
</style>

<script>
function viewTransaction(id) {
    alert('View transaction detail for ID: ' + id);
}

function printInvoice(id) {
    window.open('/payment/' + id + '/invoice', '_blank');
}

function exportData() {
    alert('Export functionality will be implemented');
}

function applyFilter() {
    const status = document.getElementById('statusFilter').value;
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    const rows = document.querySelectorAll('#transactionTable tr');
    
    rows.forEach(row => {
        let show = true;
        
        if (status && row.dataset.status !== status) {
            show = false;
        }
        
        if (dateFrom && row.dataset.date < dateFrom) {
            show = false;
        }
        
        if (dateTo && row.dataset.date > dateTo) {
            show = false;
        }
        
        row.style.display = show ? '' : 'none';
    });
}

function resetFilter() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('dateFrom').value = '';
    document.getElementById('dateTo').value = '';
    
    const rows = document.querySelectorAll('#transactionTable tr');
    rows.forEach(row => {
        row.style.display = '';
    });
}

document.getElementById('searchTransaction').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#transactionTable tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>
@endsection