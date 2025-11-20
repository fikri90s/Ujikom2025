<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--light-gray) 0%, var(--white) 100%);
            color: var(--text-dark);
        }

        .payment-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .btn-luxury {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: var(--white);
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            border: none;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .btn-luxury:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            color: white;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-pending {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .status-paid {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h1 class="display-6 fw-bold text-primary">Pembayaran Booking</h1>
                    <p class="text-muted">Invoice #{{ $payment->getInvoiceNumber() }}</p>
                </div>

                <!-- Payment Card -->
                <div class="payment-card p-4 mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3">Detail Booking</h5>
                            <p><strong>Hotel:</strong> {{ $booking->kamar->hotel->nama_hotel }}</p>
                            <p><strong>Kamar:</strong> {{ $booking->kamar->nama_kamar }}</p>
                            <p><strong>Check-in:</strong> {{ $booking->check_in }}</p>
                            <p><strong>Check-out:</strong> {{ $booking->check_out }}</p>
                            <p><strong>Tamu:</strong> {{ $booking->guests }} orang</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3">Detail Pembayaran</h5>
                            <p><strong>Total:</strong> Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                            <p><strong>Status:</strong>
                                <span class="status-badge {{ $payment->status === 'paid' ? 'status-paid' : 'status-pending' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </p>
                            <p><strong>Metode:</strong> Transfer Bank</p>
                        </div>
                    </div>
                </div>

                @if($payment->status === 'pending')
                <!-- Pending Payment Notice -->
                <div class="payment-card p-4 mb-4 text-center">
                    <i class="bi bi-clock-history text-warning" style="font-size: 3rem;"></i>
                    <h4 class="text-warning mt-3">Menunggu Persetujuan Kasir</h4>
                    <p class="text-muted">Bukti pembayaran Anda sedang diverifikasi oleh kasir. Mohon tunggu konfirmasi.</p>
                </div>

                <!-- Bank Transfer Info -->
                <div class="payment-card p-4 mb-4">
                    <h5 class="fw-bold mb-3">Informasi Transfer Bank</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="border rounded p-3 mb-3">
                                <h6 class="fw-bold">Bank BCA</h6>
                                <p class="mb-1">No. Rekening: <strong>1234567890</strong></p>
                                <p class="mb-0">A.n: Crystal Hotel</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 mb-3">
                                <h6 class="fw-bold">Bank Mandiri</h6>
                                <p class="mb-1">No. Rekening: <strong>0987654321</strong></p>
                                <p class="mb-0">A.n: Crystal Hotel</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upload Payment Proof -->
                <div class="payment-card p-4 mb-4">
                    <h5 class="fw-bold mb-3">Upload Bukti Pembayaran</h5>
                    <form action="{{ route('payment.upload-proof', $payment->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="payment_proof" class="form-label">Bukti Transfer</label>
                            <input type="file" class="form-control" id="payment_proof" name="payment_proof" accept="image/*" required>
                            <div class="form-text">Upload screenshot atau foto bukti transfer (JPG, PNG, max 2MB)</div>
                        </div>
                        <button type="submit" class="btn btn-luxury">
                            <i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran
                        </button>

                        <div class="mt-3">
                            <a href="/simulasi-transfer/{{ $payment->id }}" class="btn btn-outline-info">
                                <i class="bi bi-phone me-2"></i>Simulasi Transfer Bank
                            </a>
                        </div>

                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Catatan:</strong> Setelah upload bukti pembayaran, kasir akan memverifikasi dan menyetujui pembayaran Anda.
                        </div>
                    </form>
                </div>
                @endif

                @if($payment->status === 'paid')
                <!-- Payment Success -->
                <div class="payment-card p-4 mb-4 text-center">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                    <h4 class="text-success mt-3">Pembayaran Berhasil!</h4>
                    <p class="text-muted">Terima kasih, pembayaran Anda telah dikonfirmasi.</p>

                    <div class="mt-4">
                        <a href="{{ route('payment.invoice', $payment->id) }}" class="btn btn-luxury me-2">
                            <i class="bi bi-download me-2"></i>Download Invoice
                        </a>
                        <a href="{{ route('payment.view-invoice', $payment->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-eye me-2"></i>Lihat Invoice
                        </a>
                    </div>
                </div>
                @endif

                <!-- Back Button -->
                <div class="text-center">
                    <a href="{{ route('riwayat') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
