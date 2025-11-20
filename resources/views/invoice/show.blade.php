<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .invoice-header { background: linear-gradient(135deg, #1e293b, #3b82f6); color: white; }
        .invoice-box { max-width: 800px; margin: 20px auto; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="card">
            <div class="invoice-header p-4">
                <div class="row">
                    <div class="col-md-6">
                        <h2>🏨 FookingHotel</h2>
                        <p class="mb-0">Jl. Kemewahan No.88, Jakarta</p>
                        <p class="mb-0">Tel: (021) 8888-7777</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h3>INVOICE</h3>
                        <p class="mb-0">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p class="mb-0">{{ $booking->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Tagihan Kepada:</h5>
                        <p class="mb-1"><strong>{{ $booking->user->name }}</strong></p>
                        <p class="mb-1">{{ $booking->user->email }}</p>
                        <p class="mb-0">{{ $booking->user->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h5>Detail Booking:</h5>
                        <p class="mb-1">Check-in: {{ $booking->check_in->format('d/m/Y') }}</p>
                        <p class="mb-1">Check-out: {{ $booking->check_out->format('d/m/Y') }}</p>
                        <p class="mb-0">Durasi: {{ $booking->check_in->diffInDays($booking->check_out) }} malam</p>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Deskripsi</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>{{ $booking->hotel->nama_hotel }}</strong><br>
                                <small class="text-muted">{{ $booking->room->name ?? 'Standard Room' }}</small><br>
                                <small class="text-muted">{{ $booking->guests }} tamu</small>
                            </td>
                            <td class="text-center">{{ $booking->check_in->diffInDays($booking->check_out) }}</td>
                            <td class="text-end">Rp {{ number_format($booking->hotel->harga_per_malam, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Subtotal:</th>
                            <th class="text-end">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end">Pajak (10%):</th>
                            <th class="text-end">Rp {{ number_format($booking->total_price * 0.1, 0, ',', '.') }}</th>
                        </tr>
                        <tr class="table-primary">
                            <th colspan="3" class="text-end">TOTAL:</th>
                            <th class="text-end">Rp {{ number_format($booking->total_price * 1.1, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6>Status Pembayaran:</h6>
                        <span class="badge bg-{{ $booking->payment_status == 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($booking->payment_status) }}
                        </span>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Status Booking:</h6>
                        <span class="badge bg-{{ $booking->status == 'confirmed' ? 'success' : 'primary' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-footer no-print">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Print Invoice
                </button>
                <a href="{{ route('invoice.download', $booking->id) }}" class="btn btn-success">
                    <i class="bi bi-download"></i> Download PDF
                </a>
            </div>
        </div>
    </div>
</body>
</html>