<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil - Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0f1a30;
            --accent-blue: #3b82f6;
            --gold: #d4af37;
        }
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .success-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-luxury { background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue)); color: white; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="success-card p-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>

                    <h1 class="fw-bold text-success mb-3">Booking Berhasil!</h1>

                    <div class="card border-0 bg-light mb-4">
                        <div class="card-body">
                            <h4 class="text-primary mb-3">{{ $booking->booking_code }}</h4>
                            <p class="mb-2"><strong>Hotel:</strong> {{ $booking->hotel->nama_hotel }}</p>
                            <p class="mb-2"><strong>Check-in:</strong> {{ $booking->check_in->format('d M Y') }}</p>
                            <p class="mb-2"><strong>Check-out:</strong> {{ $booking->check_out->format('d M Y') }}</p>
                            <p class="mb-2"><strong>Total:</strong> <span class="fw-bold text-success">{{ $booking->formatted_total_harga }}</span></p>
                            <p class="mb-0"><strong>Status:</strong>
                                <span class="badge {{ $booking->status_badge_class }}">
                                    {{ $booking->status_text }}
                                </span>
                            </p>
                        </div>
                    </div>

                    @if($booking->status === 'waiting_approval')
                    <div class="alert alert-info mb-4">
                        <h6><i class="fas fa-info-circle me-2"></i>Menunggu Verifikasi</h6>
                        <p class="mb-0">Booking Anda sedang menunggu verifikasi dari admin. Anda akan mendapat notifikasi via email setelah diverifikasi.</p>
                    </div>
                    @endif

                    @if($booking->payment_method === 'cash')
                    <div class="alert alert-warning mb-4">
                        <h6><i class="fas fa-money-bill-wave me-2"></i>Pembayaran Cash</h6>
                        <p class="mb-0">Tunjukkan kode booking ini di hotel untuk melakukan pembayaran cash.</p>
                    </div>
                    @endif

                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                        <a href="{{ route('riwayat') }}" class="btn btn-luxury btn-lg">
                            <i class="fas fa-history me-2"></i>Lihat Riwayat
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Kembali ke Beranda
                        </a>
                    </div>

                    <div class="mt-4 text-muted">
                        <small>Detail booking telah dikirim ke email: {{ $booking->email }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
