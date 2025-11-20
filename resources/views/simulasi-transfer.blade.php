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
            min-height: 100vh;
        }

        .bank-card {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        }

        .bank-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        }

        .virtual-account {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
        }

        .va-number {
            font-family: 'Courier New', monospace;
            font-size: 1.4rem;
            font-weight: bold;
            letter-spacing: 2px;
            background: rgba(255, 255, 255, 0.9);
            color: #1e3a8a;
            padding: 10px;
            border-radius: 8px;
            margin: 8px 0;
        }

        .payment-code {
            background: var(--white);
            color: var(--primary-blue);
            padding: 8px 12px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            display: inline-block;
        }

        .expiry-badge {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .btn-transfer {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 15px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            font-size: 1.1rem;
        }

        .btn-transfer:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
            color: white;
        }

        .transfer-steps {
            background: var(--white);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .bank-logo {
            background: white;
            padding: 8px 15px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
        }

        .amount-display {
            font-size: 1.5rem;
            font-weight: bold;
            color: #059669;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .loading-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--accent-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .security-badge {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .bank-option {
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid #e9ecef;
        }

        .bank-option:hover {
            border-color: var(--accent-blue) !important;
            background-color: var(--light-blue);
        }

        .bank-option.active {
            border-color: var(--accent-blue) !important;
            background-color: var(--light-blue);
        }

        .quick-action-btn {
            transition: all 0.3s ease;
            border: 2px solid #dee2e6;
            height: 100%;
        }

        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .info-box {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            height: 100%;
        }

        .copy-btn {
            transition: all 0.3s ease;
        }

        .process-timeline {
            position: relative;
        }

        .process-timeline::before {
            content: '';
            position: absolute;
            top: 40px;
            left: 20%;
            right: 20%;
            height: 3px;
            background: #e9ecef;
            z-index: 1;
        }

        .timeline-item {
            position: relative;
            z-index: 2;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h1 class="display-6 fw-bold text-primary">Pembayaran Transfer Bank</h1>
                    <p class="text-muted">Booking {{ $booking->kamar->hotel->nama_hotel }}</p>
                    <div class="security-badge">
                        <i class="bi bi-shield-check me-1"></i> Transaksi Aman & Terenkripsi
                    </div>
                </div>

                <!-- Booking Info -->
                <div class="transfer-steps">
                    <h5 class="fw-bold mb-3"><i class="bi bi-journal-text me-2"></i>Detail Booking</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Hotel:</strong> {{ $booking->kamar->hotel->nama_hotel }}</p>
                            <p><strong>Kamar:</strong> {{ $booking->kamar->nama_kamar }}</p>
                            <p><strong>Tipe:</strong> {{ $booking->kamar->tipe_kamar }}</p>
                            <p><strong>Check-in:</strong> {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Check-out:</strong> {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</p>
                            <p><strong>Durasi:</strong> {{ $booking->duration }} malam</p>
                            <p><strong>Jumlah Tamu:</strong> {{ $booking->guests }} orang</p>
                            <p><strong>Total:</strong> <span class="amount-display">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span></p>
                        </div>
                    </div>
                </div>

                <!-- Rincian Biaya -->
                <div class="transfer-steps">
                    <h5 class="fw-bold mb-3"><i class="bi bi-receipt me-2"></i>Rincian Pembayaran</h5>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                <span>Total Booking:</span>
                                <span>Rp {{ number_format($payment->amount - 6500, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                <span>Biaya Admin Transfer:</span>
                                <span>Rp 6.500</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold fs-5 mt-3">
                                <span>Total yang harus dibayar:</span>
                                <span class="text-success">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-info small h-100">
                                <i class="bi bi-info-circle me-1"></i>
                                Biaya admin transfer sudah termasuk dalam total
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pilihan Bank -->
                <div class="transfer-steps">
                    <h5 class="fw-bold mb-3"><i class="bi bi-bank me-2"></i>Pilih Metode Transfer</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="bank-option active p-3 border rounded">
                                <div class="d-flex align-items-center">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" height="25" class="me-3">
                                    <div>
                                        <strong>Bank BCA</strong>
                                        <div class="text-muted small">Transfer Manual</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="bank-option p-3 border rounded">
                                <div class="d-flex align-items-center">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" height="25" class="me-3">
                                    <div>
                                        <strong>BCA Virtual Account</strong>
                                        <div class="text-muted small">Pembayaran Otomatis</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bank Info - ENHANCED -->
                <div class="bank-card">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h5 class="fw-bold mb-2"><i class="bi bi-credit-card me-2"></i>Informasi Pembayaran</h5>
                            <p class="mb-0 opacity-75">No. Invoice: {{ $payment->getInvoiceNumber() }}</p>
                        </div>
                        <div class="text-end">
                            <div class="bank-logo">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" height="25">
                                <span class="fw-bold ms-2">BCA</span>
                            </div>
                            <div class="expiry-badge mt-2">
                                <i class="bi bi-clock me-1"></i>
                                Berlaku hingga: {{ \Carbon\Carbon::now()->addHours(24)->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <p class="mb-1"><strong>No. Rekening Tujuan</strong></p>
                                <div class="d-flex align-items-center gap-2">
                                    <h4 class="fw-bold mb-0">123 456 7890</h4>
                                    <button class="btn btn-outline-light btn-sm copy-btn" onclick="copyBankNumber()" id="copyBtn">
                                        <i class="bi bi-copy"></i> Salin
                                    </button>
                                </div>
                                <p class="mb-0 mt-1"><strong>Atas Nama:</strong> PT. Crystal Hotel Indonesia</p>
                            </div>

                            <div class="mb-3">
                                <p class="mb-1"><strong>Kode Referensi</strong></p>
                                <span class="payment-code">TRF{{ date('Ymd') }}{{ $payment->id }}</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="virtual-account">
                                <small class="text-white opacity-75">Virtual Account (Opsional)</small>
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <div class="va-number">88808 1234 5678 9012</div>
                                    <button class="btn btn-outline-light btn-sm copy-btn" onclick="copyVANumber()" id="copyVABtn">
                                        <i class="bi bi-copy"></i>
                                    </button>
                                </div>
                                <small class="text-white opacity-75">Gunakan VA untuk pembayaran otomatis</small>
                            </div>

                            <div class="mt-4">
                                <p class="mb-1"><strong>Jumlah Transfer</strong></p>
                                <h2 class="fw-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</h2>
                                <small class="opacity-75">Transfer sesuai nominal untuk proses cepat</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="transfer-steps">
                    <h5 class="fw-bold mb-3"><i class="bi bi-lightning me-2"></i>Transfer Cepat</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <button class="btn btn-outline-primary w-100 p-3 quick-action-btn" onclick="openBCAMobile()">
                                <i class="bi bi-phone me-2"></i>
                                Buka BCA Mobile
                            </button>
                        </div>
                        <div class="col-md-6 mb-3">
                            <button class="btn btn-outline-success w-100 p-3 quick-action-btn" onclick="openMBCA()">
                                <i class="bi bi-phone me-2"></i>
                                Buka M-BCA
                            </button>
                        </div>
                    </div>
                    <div class="text-center">
                        <small class="text-muted">Atau gunakan aplikasi banking lainnya</small>
                    </div>
                </div>

                <!-- Info Waktu Proses -->
                <div class="transfer-steps">
                    <h5 class="fw-bold mb-4"><i class="bi bi-clock me-2"></i>Estimasi Waktu Proses</h5>
                    <div class="process-timeline">
                        <div class="row text-center">
                            <div class="col-md-4 timeline-item">
                                <div class="info-box">
                                    <i class="bi bi-send-check text-primary fs-2"></i>
                                    <h6 class="mt-2">Proses Transfer</h6>
                                    <small class="text-muted">Instan - Real Time</small>
                                </div>
                            </div>
                            <div class="col-md-4 timeline-item">
                                <div class="info-box">
                                    <i class="bi bi-shield-check text-success fs-2"></i>
                                    <h6 class="mt-2">Verifikasi Sistem</h6>
                                    <small class="text-muted">1-5 Menit</small>
                                </div>
                            </div>
                            <div class="col-md-4 timeline-item">
                                <div class="info-box">
                                    <i class="bi bi-check-circle text-warning fs-2"></i>
                                    <h6 class="mt-2">Konfirmasi Booking</h6>
                                    <small class="text-muted">Langsung Aktif</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Penting:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Transfer <strong>tepat sesuai nominal</strong> yang tertera</li>
                        <li>Pembayaran akan diverifikasi <strong>otomatis dalam 1x24 jam</strong></li>
                        <li>Simpan bukti transfer untuk verifikasi jika diperlukan</li>
                        <li>Untuk bantuan: <strong>(021) 8888-7777</strong> (08:00-17:00)</li>
                    </ul>
                </div>

                <!-- Tombol Simulasi -->
                <div class="text-center">
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Mode Simulasi:</strong> Klik tombol di bawah untuk menyelesaikan pembayaran
                    </div>

                    <form action="{{ route('simulasi-transfer.process', $payment->id) }}" method="POST" id="transferForm">
                        @csrf
                        <button type="submit" class="btn-transfer" id="transferBtn">
                            <i class="bi bi-check-circle me-2"></i>Selesaikan Pembayaran
                        </button>
                    </form>

                    <div class="mt-4">
                        <a href="{{ route('payment.show', $booking->id) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Halaman Pembayaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="spinner"></div>
            <h5>Memproses Pembayaran...</h5>
            <p class="text-muted">Mohon tunggu, sistem sedang memverifikasi pembayaran Anda</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Copy bank number to clipboard
        function copyBankNumber() {
            const bankNumber = '1234567890';
            navigator.clipboard.writeText(bankNumber).then(() => {
                const copyBtn = document.getElementById('copyBtn');
                const originalText = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="bi bi-check"></i> Tersalin!';
                copyBtn.classList.add('btn-success');
                copyBtn.classList.remove('btn-outline-light');

                setTimeout(() => {
                    copyBtn.innerHTML = originalText;
                    copyBtn.classList.remove('btn-success');
                    copyBtn.classList.add('btn-outline-light');
                }, 2000);
            });
        }

        // Copy VA number to clipboard
        function copyVANumber() {
            const vaNumber = '88808123456789012';
            navigator.clipboard.writeText(vaNumber).then(() => {
                const copyBtn = document.getElementById('copyVABtn');
                const originalText = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="bi bi-check"></i>';
                copyBtn.classList.add('btn-success');
                copyBtn.classList.remove('btn-outline-light');

                setTimeout(() => {
                    copyBtn.innerHTML = originalText;
                    copyBtn.classList.remove('btn-success');
                    copyBtn.classList.add('btn-outline-light');
                }, 2000);
            });
        }

        // Bank selection
        document.querySelectorAll('.bank-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.bank-option').forEach(opt => {
                    opt.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        // Quick actions - Buka Bank Apps (simulasi)
        function openBCAMobile() {
            alert('Membuka BCA Mobile...\n\nNote: Ini hanya simulasi. Di aplikasi nyata, akan langsung terbuka aplikasi BCA Mobile.');
        }

        function openMBCA() {
            alert('Membuka M-BCA...\n\nNote: Ini hanya simulasi. Di aplikasi nyata, akan langsung terbuka aplikasi M-BCA.');
        }

        // Form submission dengan loading
        document.getElementById('transferForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Show loading overlay
            document.getElementById('loadingOverlay').style.display = 'flex';

            // Disable button
            const btn = document.getElementById('transferBtn');
            btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memproses...';
            btn.disabled = true;

            // Simulate processing time (3 seconds)
            setTimeout(() => {
                this.submit();
            }, 3000);
        });

        // Handle page refresh
        window.addEventListener('beforeunload', function() {
            const btn = document.getElementById('transferBtn');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Selesaikan Pembayaran';
            }
        });
    </script>
</body>
</html>
