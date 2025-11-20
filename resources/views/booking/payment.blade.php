<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Crystal Hotel</title>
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

        .payment-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        .payment-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .payment-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            padding: 30px;
            text-align: center;
        }

        .payment-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            margin: 30px 0;
        }

        .step {
            display: flex;
            align-items: center;
            margin: 0 15px;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light-gray);
            color: var(--text-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 10px;
        }

        .step.completed .step-number {
            background: var(--gold);
            color: var(--white);
        }

        .step.active .step-number {
            background: var(--accent-blue);
            color: var(--white);
        }

        .payment-section {
            padding: 30px;
        }

        .booking-summary {
            background: var(--light-blue);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
        }

        .summary-row.total {
            border-top: 2px solid var(--accent-blue);
            padding-top: 15px;
            margin-top: 15px;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-blue);
        }

        .payment-method-info {
            background: var(--light-gold);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .countdown-timer {
            background: #fee2e2;
            border: 1px solid #ef4444;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
            color: #991b1b;
        }

        .countdown-timer.warning {
            background: #fef3c7;
            border-color: #f59e0b;
            color: #92400e;
        }

        .upload-area {
            border: 2px dashed var(--accent-blue);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            background: rgba(59, 130, 246, 0.05);
            margin: 20px 0;
        }

        .upload-area:hover {
            background: rgba(59, 130, 246, 0.1);
        }

        .btn-luxury {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: var(--white);
            border-radius: 12px;
            padding: 15px 30px;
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

        .form-control-luxury {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control-luxury:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        .account-info {
            background: var(--white);
            border: 1px solid var(--accent-blue);
            border-radius: 12px;
            padding: 20px;
            margin: 15px 0;
        }

        .copy-button {
            background: var(--gold);
            color: var(--white);
            border: none;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 12px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .payment-container {
                padding: 10px;
            }
            
            .payment-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <!-- Header -->
        <div class="payment-card">
            <div class="payment-header">
                <h1>Pembayaran</h1>
                <p>{{ $booking->booking_code ?? 'CRYSTAL-' . date('Ymd') . '-' . $booking->id }}</p>
            </div>

            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step completed">
                    <div class="step-number">1</div>
                    <span>Detail Booking</span>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <span>Pembayaran</span>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <span>Konfirmasi</span>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Booking Summary -->
            <div class="col-lg-5">
                <div class="payment-card">
                    <div class="payment-section">
                        <h4 class="mb-4">Ringkasan Booking</h4>
                        
                        <div class="booking-summary">
                            <h5>{{ $booking->kamar->nama_kamar }}</h5>
                            <p class="text-muted">{{ $booking->kamar->hotel->nama_hotel }}</p>
                            
                            <div class="summary-row">
                                <span>Check-in</span>
                                <span>{{ $booking->check_in->format('d M Y') }}</span>
                            </div>
                            <div class="summary-row">
                                <span>Check-out</span>
                                <span>{{ $booking->check_out->format('d M Y') }}</span>
                            </div>
                            <div class="summary-row">
                                <span>Durasi</span>
                                <span>{{ $booking->check_in->diffInDays($booking->check_out) }} malam</span>
                            </div>
                            <div class="summary-row">
                                <span>Tamu</span>
                                <span>{{ $booking->guests }} orang</span>
                            </div>
                            
                            <div class="summary-row">
                                <span>Tarif Kamar</span>
                                <span>Rp {{ number_format($booking->subtotal ?? $booking->total_price, 0, ',', '.') }}</span>
                            </div>
                            @if($booking->tax_amount > 0)
                            <div class="summary-row">
                                <span>Pajak</span>
                                <span>Rp {{ number_format($booking->tax_amount, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            @if($booking->admin_fee > 0)
                            <div class="summary-row">
                                <span>Biaya Admin</span>
                                <span>Rp {{ number_format($booking->admin_fee, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            
                            <div class="summary-row total">
                                <span>Total Pembayaran</span>
                                <span>Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Instructions -->
            <div class="col-lg-7">
                <div class="payment-card">
                    <div class="payment-section">
                        <!-- Countdown Timer -->
                        <div id="countdownTimer" class="countdown-timer">
                            <h6><i class="bi bi-clock"></i> Batas Waktu Pembayaran</h6>
                            <div id="countdown" class="h4 mb-0">{{ $payment->remaining_time }}</div>
                        </div>

                        <!-- Payment Method Info -->
                        <div class="payment-method-info">
                            <h5><i class="bi bi-credit-card"></i> {{ $payment->paymentMethod->name }}</h5>
                            <p>{{ $payment->paymentMethod->instructions }}</p>
                            
                            @if($payment->paymentMethod->account_number)
                            <div class="account-info">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $payment->paymentMethod->provider }}</strong><br>
                                        <span class="h5">{{ $payment->paymentMethod->account_number }}</span><br>
                                        <small>a.n {{ $payment->paymentMethod->account_name }}</small>
                                    </div>
                                    <button class="copy-button" onclick="copyToClipboard('{{ $payment->paymentMethod->account_number }}')">
                                        <i class="bi bi-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            @endif

                            <div class="mt-3">
                                <strong>Jumlah Transfer: Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</strong>
                                <button class="copy-button ms-2" onclick="copyToClipboard('{{ $payment->total_amount }}')">
                                    <i class="bi bi-copy"></i> Copy
                                </button>
                            </div>
                        </div>

                        <!-- Upload Payment Proof -->
                        <form action="{{ route('booking.payment.upload', $payment->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <h5 class="mb-3">Upload Bukti Pembayaran</h5>
                            
                            <div class="upload-area" onclick="document.getElementById('payment_proof').click()">
                                <i class="bi bi-cloud-upload display-4 text-primary mb-3"></i>
                                <h6>Klik untuk upload bukti transfer</h6>
                                <p class="text-muted">Format: JPG, PNG, JPEG (Max. 2MB)</p>
                                <input type="file" id="payment_proof" name="payment_proof" accept="image/*" style="display: none;" required onchange="previewImage(this)">
                            </div>
                            
                            <div id="imagePreview" class="text-center mt-3" style="display: none;">
                                <img id="preview" class="img-thumbnail" style="max-height: 200px;">
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Referensi Bank (Opsional)</label>
                                    <input type="text" class="form-control form-control-luxury" name="bank_reference" placeholder="Nomor referensi transfer">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kode Pembayaran</label>
                                    <input type="text" class="form-control form-control-luxury" value="{{ $payment->payment_code }}" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Catatan (Opsional)</label>
                                <textarea class="form-control form-control-luxury" name="notes" rows="3" placeholder="Catatan tambahan..."></textarea>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-luxury btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Konfirmasi Pembayaran
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <a href="{{ route('booking.history') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>
                                Kembali ke Riwayat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Countdown timer
        function updateCountdown() {
            const deadline = new Date('{{ $payment->payment_deadline->format('Y-m-d H:i:s') }}').getTime();
            const now = new Date().getTime();
            const distance = deadline - now;

            if (distance < 0) {
                document.getElementById('countdown').innerHTML = 'EXPIRED';
                document.getElementById('countdownTimer').className = 'countdown-timer';
                return;
            }

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('countdown').innerHTML = 
                String(hours).padStart(2, '0') + ':' + 
                String(minutes).padStart(2, '0') + ':' + 
                String(seconds).padStart(2, '0');

            // Change color when less than 1 hour
            if (distance < 3600000) {
                document.getElementById('countdownTimer').className = 'countdown-timer';
            } else {
                document.getElementById('countdownTimer').className = 'countdown-timer warning';
            }
        }

        // Update countdown every second
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // Preview uploaded image
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            const file = input.files[0];

            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB!');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }

        // Copy to clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Show success message
                const toast = document.createElement('div');
                toast.className = 'alert alert-success position-fixed top-0 end-0 m-3';
                toast.style.zIndex = '9999';
                toast.innerHTML = '<i class="bi bi-check-circle me-2"></i>Berhasil disalin!';
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 2000);
            });
        }
    </script>
</body>
</html>