<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0f1a30;
            --secondary-blue: #1e2f4d;
            --accent-blue: #3b82f6;
            --light-blue: #e6f0ff;
            --gold: #d4af37;
            --light-gold: #f5e8c8;
            --white: #ffffff;
            --light-gray: #f8fafc;
            --text-dark: #1e293b;
            --text-light: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--light-gray) 0%, var(--white) 100%);
            color: var(--text-dark);
        }

        .history-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .history-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .history-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            padding: 30px;
            text-align: center;
        }

        .history-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .booking-item {
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
        }

        .booking-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .booking-header {
            background: var(--light-blue);
            padding: 20px;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .booking-body {
            padding: 20px;
        }

        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #f59e0b;
        }

        .status-confirmed {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        .status-completed {
            background: #e0e7ff;
            color: #3730a3;
            border: 1px solid #6366f1;
        }

        .status-waiting_approval {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #3b82f6;
        }

        .btn-luxury {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: var(--white);
            border-radius: 12px;
            padding: 8px 16px;
            font-weight: 600;
            border: none;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            font-size: 14px;
        }

        .btn-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
            color: white;
        }

        .btn-outline-luxury {
            border: 2px solid var(--accent-blue);
            color: var(--accent-blue);
            background: transparent;
            border-radius: 12px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-outline-luxury:hover {
            background: var(--accent-blue);
            color: var(--white);
        }

        .room-image {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .payment-info {
            background: var(--light-gold);
            border-radius: 8px;
            padding: 10px 15px;
            margin-top: 10px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .history-container {
                padding: 10px;
            }
            
            .booking-body {
                padding: 15px;
            }
            
            .room-image {
                width: 80px;
                height: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="history-container">
        <!-- Header -->
        <div class="history-card">
            <div class="history-header">
                <h1>Riwayat Booking</h1>
                <p>Kelola dan pantau semua booking Anda</p>
            </div>
        </div>

        <!-- Booking List -->
        <div class="history-card">
            <div class="p-4">
                @if($bookings->count() > 0)
                    @foreach($bookings as $booking)
                    <div class="booking-item">
                        <div class="booking-header">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-1">{{ $booking->booking_code ?? 'CRYSTAL-' . date('Ymd', strtotime($booking->created_at)) . '-' . $booking->id }}</h5>
                                    <p class="text-muted mb-0">{{ $booking->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <span class="status-badge status-{{ str_replace(' ', '_', strtolower($booking->status)) }}">
                                        {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="booking-body">
                            <div class="row">
                                <div class="col-md-2">
                                    <img src="{{ $booking->kamar->gambar ? asset('storage/' . $booking->kamar->gambar) : 'https://via.placeholder.com/100x80' }}" 
                                         alt="{{ $booking->kamar->nama_kamar }}" class="room-image">
                                </div>
                                <div class="col-md-6">
                                    <h6>{{ $booking->kamar->nama_kamar }}</h6>
                                    <p class="text-muted mb-1">{{ $booking->kamar->hotel->nama_hotel }}</p>
                                    <p class="mb-1">
                                        <i class="bi bi-calendar-check text-primary"></i>
                                        {{ $booking->check_in->format('d M Y') }} - {{ $booking->check_out->format('d M Y') }}
                                        ({{ $booking->check_in->diffInDays($booking->check_out) }} malam)
                                    </p>
                                    <p class="mb-0">
                                        <i class="bi bi-people text-primary"></i>
                                        {{ $booking->guests }} tamu
                                    </p>
                                </div>
                                <div class="col-md-2 text-center">
                                    <h5 class="text-primary mb-1">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h5>
                                    <small class="text-muted">Total</small>
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="btn-group-vertical w-100">
                                        <a href="{{ route('booking.detail', $booking->id) }}" class="btn btn-outline-luxury mb-2">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        
                                        @if($booking->status === 'pending' && $booking->bookingPayments->where('status', 'pending')->count() > 0)
                                            <a href="{{ route('booking.payment', $booking->id) }}" class="btn btn-luxury mb-2">
                                                <i class="bi bi-credit-card"></i> Bayar
                                            </a>
                                        @endif
                                        
                                        @if(in_array($booking->status, ['pending', 'waiting_payment', 'waiting_approval']))
                                            <button class="btn btn-outline-danger" onclick="cancelBooking({{ $booking->id }})">
                                                <i class="bi bi-x-circle"></i> Batal
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Info -->
                            @if($booking->bookingPayments->count() > 0)
                                @php $payment = $booking->bookingPayments->first() @endphp
                                <div class="payment-info">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <strong>{{ $payment->paymentMethod->name ?? 'Payment Method' }}</strong>
                                            @if($payment->status === 'pending')
                                                - Menunggu pembayaran
                                                @if($payment->payment_deadline > now())
                                                    ({{ $payment->remaining_time }})
                                                @else
                                                    <span class="text-danger">(Expired)</span>
                                                @endif
                                            @elseif($payment->status === 'processing')
                                                - Menunggu verifikasi
                                            @elseif($payment->status === 'paid')
                                                - Sudah dibayar
                                            @endif
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <strong>Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $bookings->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <h4>Belum ada booking</h4>
                        <p>Anda belum memiliki riwayat booking. Mulai booking kamar sekarang!</p>
                        <a href="{{ route('rooms.index') }}" class="btn btn-luxury">
                            <i class="bi bi-plus-circle me-2"></i>Booking Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Cancel Booking Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Batalkan Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="cancelForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alasan Pembatalan</label>
                            <textarea class="form-control" name="cancellation_reason" rows="3" required placeholder="Masukkan alasan pembatalan..."></textarea>
                        </div>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Booking yang sudah dibatalkan tidak dapat dikembalikan.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function cancelBooking(bookingId) {
            const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
            document.getElementById('cancelForm').action = `/booking/${bookingId}/cancel`;
            modal.show();
        }
    </script>
</body>
</html>