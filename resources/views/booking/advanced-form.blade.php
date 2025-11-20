<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking {{ $kamar->nama_kamar }} - Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        .booking-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .booking-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .booking-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            padding: 30px;
            text-align: center;
        }

        .booking-header h1 {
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

        .step.active .step-number {
            background: var(--accent-blue);
            color: var(--white);
        }

        .step.completed .step-number {
            background: var(--gold);
            color: var(--white);
        }

        .form-section {
            padding: 30px;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .form-section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--primary-blue);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: var(--gold);
        }

        .form-control-luxury {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: var(--white);
        }

        .form-control-luxury:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        .payment-method {
            border: 2px solid rgba(226, 232, 240, 0.8);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-method:hover {
            border-color: var(--accent-blue);
            background: rgba(59, 130, 246, 0.05);
        }

        .payment-method.selected {
            border-color: var(--accent-blue);
            background: rgba(59, 130, 246, 0.1);
        }

        .payment-method-header {
            display: flex;
            align-items: center;
            justify-content: between;
        }

        .payment-method-info {
            flex: 1;
        }

        .payment-method-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .payment-method-details {
            font-size: 14px;
            color: var(--text-light);
        }

        .payment-method-fee {
            font-size: 12px;
            color: var(--gold);
            font-weight: 500;
        }

        .pricing-summary {
            background: linear-gradient(135deg, var(--light-blue) 0%, rgba(59, 130, 246, 0.1) 100%);
            border-radius: 16px;
            padding: 25px;
            margin-top: 20px;
        }

        .pricing-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
        }

        .pricing-row.total {
            border-top: 2px solid var(--accent-blue);
            padding-top: 15px;
            margin-top: 15px;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-blue);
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

        .availability-check {
            background: var(--light-gold);
            border: 1px solid var(--gold);
            border-radius: 12px;
            padding: 15px;
            margin: 20px 0;
        }

        .availability-check.available {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }

        .availability-check.unavailable {
            background: #fee2e2;
            border-color: #ef4444;
            color: #991b1b;
        }

        .discount-section {
            background: var(--light-gold);
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }

        .room-info {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .room-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 768px) {
            .booking-container {
                padding: 10px;
            }
            
            .form-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="booking-container">
        <!-- Header -->
        <div class="booking-card">
            <div class="booking-header">
                <h1>Booking Kamar</h1>
                <p>{{ $kamar->nama_kamar }} - {{ $kamar->hotel->nama_hotel }}</p>
            </div>

            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step active">
                    <div class="step-number">1</div>
                    <span>Detail Booking</span>
                </div>
                <div class="step">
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
            <!-- Room Info -->
            <div class="col-lg-4">
                <div class="room-info">
                    <img src="{{ $kamar->gambar ? asset('storage/' . $kamar->gambar) : 'https://via.placeholder.com/400x200' }}" 
                         alt="{{ $kamar->nama_kamar }}" class="room-image">
                    <h4>{{ $kamar->nama_kamar }}</h4>
                    <p class="text-muted">{{ $kamar->hotel->nama_hotel }}</p>
                    <div class="room-details">
                        <p><i class="bi bi-people"></i> Kapasitas: {{ $kamar->kapasitas }} orang</p>
                        <p><i class="bi bi-geo-alt"></i> {{ $kamar->hotel->alamat }}</p>
                        <p><i class="bi bi-currency-dollar"></i> Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}/malam</p>
                    </div>
                    @if($kamar->fasilitas)
                    <div class="facilities">
                        <h6>Fasilitas:</h6>
                        <p class="small">{{ $kamar->fasilitas }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Booking Form -->
            <div class="col-lg-8">
                <form id="bookingForm" action="{{ route('booking.advanced.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kamar_id" value="{{ $kamar->id }}">

                    <div class="booking-card">
                        <!-- Date Selection -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="bi bi-calendar-check"></i>
                                Pilih Tanggal
                            </h3>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Check-in</label>
                                    <input type="date" class="form-control form-control-luxury" name="check_in" 
                                           id="check_in" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Check-out</label>
                                    <input type="date" class="form-control form-control-luxury" name="check_out" 
                                           id="check_out" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Jumlah Tamu</label>
                                <select class="form-control form-control-luxury" name="guests" required>
                                    @for($i = 1; $i <= $kamar->kapasitas; $i++)
                                        <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'Orang' : 'Orang' }}</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Availability Check -->
                            <div id="availabilityResult" class="availability-check" style="display: none;">
                                <div class="loading-spinner">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p>Mengecek ketersediaan...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Guest Information -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="bi bi-person-fill"></i>
                                Informasi Tamu
                            </h3>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" class="form-control form-control-luxury" name="guest_name" 
                                           value="{{ auth()->user()->name }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control form-control-luxury" name="guest_email" 
                                           value="{{ auth()->user()->email }}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Nomor Telepon</label>
                                    <input type="tel" class="form-control form-control-luxury" name="guest_phone" 
                                           value="{{ auth()->user()->phone }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Nomor Identitas (KTP/Passport)</label>
                                    <input type="text" class="form-control form-control-luxury" name="guest_id_number">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea class="form-control form-control-luxury" name="guest_address" rows="3"></textarea>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="bi bi-credit-card-fill"></i>
                                Metode Pembayaran
                            </h3>
                            
                            <!-- Payment Type -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Tipe Pembayaran</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="payment-method" data-payment-type="full_payment">
                                            <input type="radio" name="payment_type" value="full_payment" id="full_payment" checked>
                                            <label for="full_payment" class="payment-method-header">
                                                <div class="payment-method-info">
                                                    <div class="payment-method-name">Bayar Penuh</div>
                                                    <div class="payment-method-details">Bayar seluruh tagihan sekarang</div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="payment-method" data-payment-type="down_payment">
                                            <input type="radio" name="payment_type" value="down_payment" id="down_payment">
                                            <label for="down_payment" class="payment-method-header">
                                                <div class="payment-method-info">
                                                    <div class="payment-method-name">Uang Muka (30%)</div>
                                                    <div class="payment-method-details">Bayar 30% sekarang, sisanya saat check-in</div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Methods -->
                            @foreach($paymentMethods as $type => $methods)
                            <div class="payment-type-section mb-4">
                                <h5 class="mb-3">
                                    @switch($type)
                                        @case('bank_transfer')
                                            <i class="bi bi-bank"></i> Transfer Bank
                                            @break
                                        @case('ewallet')
                                            <i class="bi bi-phone"></i> E-Wallet
                                            @break
                                        @case('credit_card')
                                            <i class="bi bi-credit-card"></i> Kartu Kredit/Debit
                                            @break
                                        @case('cash')
                                            <i class="bi bi-cash"></i> Tunai
                                            @break
                                    @endswitch
                                </h5>
                                
                                @foreach($methods as $method)
                                <div class="payment-method" data-method-id="{{ $method->id }}">
                                    <input type="radio" name="payment_method_id" value="{{ $method->id }}" 
                                           id="method_{{ $method->id }}" required>
                                    <label for="method_{{ $method->id }}" class="payment-method-header">
                                        <div class="payment-method-info">
                                            <div class="payment-method-name">{{ $method->name }}</div>
                                            <div class="payment-method-details">
                                                @if($method->account_number)
                                                    {{ $method->provider }} - {{ $method->account_number }}
                                                @endif
                                            </div>
                                            @if($method->admin_fee > 0 || $method->admin_fee_percentage > 0)
                                            <div class="payment-method-fee">
                                                Biaya admin: 
                                                @if($method->admin_fee > 0)
                                                    Rp {{ number_format($method->admin_fee, 0, ',', '.') }}
                                                @endif
                                                @if($method->admin_fee_percentage > 0)
                                                    {{ $method->admin_fee_percentage }}%
                                                @endif
                                            </div>
                                            @endif
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>

                        <!-- Pricing Summary -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="bi bi-calculator-fill"></i>
                                Ringkasan Harga
                            </h3>
                            <div id="pricingSummary" class="pricing-summary">
                                <div class="text-center text-muted">
                                    <p>Pilih tanggal untuk melihat detail harga</p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-section text-center">
                            <button type="submit" class="btn btn-luxury btn-lg" id="submitBooking" disabled>
                                <i class="bi bi-check-circle me-2"></i>
                                Lanjutkan ke Pembayaran
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentPricing = null;

        // Date change handlers
        document.getElementById('check_in').addEventListener('change', checkAvailability);
        document.getElementById('check_out').addEventListener('change', checkAvailability);

        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                if (radio) {
                    radio.checked = true;
                    updatePaymentMethodSelection();
                }
            });
        });

        function updatePaymentMethodSelection() {
            document.querySelectorAll('.payment-method').forEach(method => {
                method.classList.remove('selected');
            });
            
            const selectedRadio = document.querySelector('input[name="payment_method_id"]:checked');
            if (selectedRadio) {
                selectedRadio.closest('.payment-method').classList.add('selected');
            }
        }

        function checkAvailability() {
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out').value;
            const kamarId = document.querySelector('input[name="kamar_id"]').value;
            
            if (!checkIn || !checkOut) return;
            
            // Validate dates
            if (new Date(checkOut) <= new Date(checkIn)) {
                alert('Tanggal check-out harus setelah check-in');
                return;
            }
            
            const resultDiv = document.getElementById('availabilityResult');
            
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = '<div class="loading-spinner"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p>Mengecek ketersediaan...</p></div>';
            
            // Simulate availability check (replace with actual AJAX call)
            setTimeout(() => {
                resultDiv.className = 'availability-check available';
                resultDiv.innerHTML = '<i class="bi bi-check-circle me-2"></i>Kamar tersedia untuk tanggal yang dipilih!';
                
                // Calculate nights
                const nights = Math.ceil((new Date(checkOut) - new Date(checkIn)) / (1000 * 60 * 60 * 24));
                const baseRate = {{ $kamar->harga_per_malam }};
                const roomRate = baseRate * nights;
                const serviceCharge = roomRate * 0.10;
                const tax = (roomRate + serviceCharge) * 0.11;
                const adminFee = 5000;
                const totalPrice = roomRate + serviceCharge + tax + adminFee;
                
                currentPricing = {
                    nights: nights,
                    room_rate: roomRate,
                    service_charge: serviceCharge,
                    tax_amount: tax,
                    admin_fee: adminFee,
                    total_price: totalPrice
                };
                
                updatePricingSummary();
                document.getElementById('submitBooking').disabled = false;
            }, 1500);
        }

        function updatePricingSummary() {
            if (!currentPricing) return;
            
            const summaryHtml = `
                <div class="pricing-row">
                    <span>Tarif Kamar (${currentPricing.nights} malam)</span>
                    <span>Rp ${formatNumber(currentPricing.room_rate)}</span>
                </div>
                <div class="pricing-row">
                    <span>Biaya Layanan (10%)</span>
                    <span>Rp ${formatNumber(currentPricing.service_charge)}</span>
                </div>
                <div class="pricing-row">
                    <span>Pajak (11%)</span>
                    <span>Rp ${formatNumber(currentPricing.tax_amount)}</span>
                </div>
                <div class="pricing-row">
                    <span>Biaya Admin</span>
                    <span>Rp ${formatNumber(currentPricing.admin_fee)}</span>
                </div>
                <div class="pricing-row total">
                    <span>Total Pembayaran</span>
                    <span>Rp ${formatNumber(currentPricing.total_price)}</span>
                </div>
            `;
            
            document.getElementById('pricingSummary').innerHTML = summaryHtml;
        }

        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }

        // Initialize
        updatePaymentMethodSelection();
    </script>
</body>
</html>