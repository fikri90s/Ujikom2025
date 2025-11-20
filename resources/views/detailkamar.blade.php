<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kamar->nama_kamar }} - Crystal Hotel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            background: linear-gradient(135deg, var(--light-gray) 0%, #ffffff 100%);
            color: var(--text-dark);
            margin: 0;
            overflow-x: hidden;
            padding-top: 80px;
        }

        /* NAVBAR */
        .navbar-crystal {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            transition: all 0.4s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.8);
            position: fixed !important;
            top: 0;
            width: 100%;
            z-index: 1030;
        }

        .navbar-brand-crystal {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue) !important;
        }

        .nav-link-crystal {
            color: var(--text-dark) !important;
            margin: 0 12px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link-crystal:hover {
            color: var(--accent-blue) !important;
        }

        .btn-luxury {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: white;
            border-radius: 25px;
            padding: 15px 35px;
            font-weight: 600;
            border: none;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-luxury::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--secondary-blue), var(--primary-blue));
            transition: all 0.6s ease;
            z-index: -1;
        }

        .btn-luxury:hover::before {
            left: 0;
        }

        .btn-luxury:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            color: white;
        }

        /* Hero Section */
        .detail-hero {
            background: linear-gradient(135deg, rgba(15, 26, 48, 0.9) 0%, rgba(30, 47, 77, 0.85) 100%),
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&h=600&q=80') center/cover no-repeat;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-align: center;
            position: relative;
            margin-top: -80px;
        }

        .detail-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        /* Hotel Info */
        .hotel-image {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            height: 400px;
            object-fit: cover;
        }

        .price-badge {
            background: linear-gradient(135deg, var(--gold), #b8941f);
            color: white;
            padding: 15px 25px;
            border-radius: 15px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
        }

        .feature-tag {
            background: var(--light-blue);
            color: var(--accent-blue);
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .rating-stars {
            color: var(--gold);
        }

        .booking-card {
            background: linear-gradient(135deg, var(--white) 0%, #fafbfd 100%);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08), 0 2px 8px rgba(15, 26, 48, 0.03);
            border: 1px solid rgba(226, 232, 240, 0.8);
            position: relative;
        }

        .booking-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-blue), transparent);
            opacity: 0.3;
        }

        /* Facilities Grid */
        .facility-card {
            background: var(--white);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.8);
        }

        .facility-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .facility-icon {
            font-size: 2.5rem;
            color: var(--accent-blue);
            margin-bottom: 15px;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--light-gray);
            padding: 80px 0 30px;
            margin-top: 80px;
        }

        footer h5 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-weight: 700;
            margin-bottom: 25px;
        }

        /* Form Styling */
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: var(--white);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: var(--white);
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-crystal">
        <div class="container">
            <a class="navbar-brand navbar-brand-crystal" href="{{ url('/') }}">Crystal Hotel</a>
            <div class="navbar-nav ms-auto align-items-center">
                <a class="nav-link nav-link-crystal" href="{{ url('/') }}">Beranda</a>
                <a class="nav-link nav-link-crystal" href="{{ route('rooms.index') }}">Hotel</a>
                <a class="nav-link nav-link-crystal" href="{{ route('riwayat') }}">Riwayat</a>
                <a class="nav-link nav-link-crystal" href="{{ route('profile') }}">Profile</a>
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="d-inline ms-3">
                        @csrf
                        <button type="submit" class="btn btn-luxury btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-luxury btn-sm ms-3">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="detail-hero mb-5">
        <div class="container">
            <h1>{{ $kamar->nama_kamar }}</h1>
            <p class="lead mt-3">{{ $kamar->hotel->nama_hotel ?? 'Hotel Mewah' }}</p>
            <div class="rating-stars mt-3">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= 4)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
                <span class="ms-2">4.7/5 (1,234 Ulasan)</span>
            </div>
        </div>
    </section>

    <!-- Hotel Details -->
    <section class="container mb-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        @if($kamar->gambar)
                            <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="{{ $kamar->nama_kamar }}" class="hotel-image w-100">
                        @else
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&h=600&q=80"
                                 alt="{{ $kamar->nama_kamar }}" class="hotel-image w-100">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h2 class="mb-4">{{ $kamar->nama_kamar }}</h2>
                        <p class="text-muted mb-4">
                            {{ $kamar->deskripsi ?? 'Kamar nyaman dengan fasilitas lengkap untuk pengalaman menginap yang tak terlupakan.' }}
                        </p>

                        <div class="mb-4">
                            <h5>Fasilitas</h5>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                @if($kamar->fasilitas)
                                    @foreach(explode(',', $kamar->fasilitas) as $fasilitas)
                                        <span class="feature-tag">
                                            <i class="fas fa-check me-1"></i>{{ trim($fasilitas) }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="feature-tag"><i class="fas fa-wifi me-1"></i>WiFi</span>
                                    <span class="feature-tag"><i class="fas fa-swimming-pool me-1"></i>Pool</span>
                                    <span class="feature-tag"><i class="fas fa-utensils me-1"></i>Restaurant</span>
                                    <span class="feature-tag"><i class="fas fa-spa me-1"></i>Spa</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5>Lokasi</h5>
                            <p class="text-muted">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                {{ $kamar->hotel->lokasi ?? 'Jl. Kemerdekaan No. 123, Jakarta Pusat' }}
                            </p>
                        </div>

                        <div class="mb-4">
                            <h5>Detail Kamar</h5>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <strong>Tipe:</strong> {{ $kamar->tipe_kamar ?? 'Standard' }}
                                </div>
                                <div class="col-6">
                                    <strong>Kapasitas:</strong> {{ $kamar->kapasitas ?? 2 }} orang
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="booking-card position-sticky" style="top: 100px;">
                    <div class="price-badge text-center mb-4">
                        <div class="fs-6">Mulai dari</div>
                        <div class="fs-3 fw-bold">Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</div>
                        <div class="fs-6">per malam</div>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('rooms.booking') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="kamar_id" value="{{ $kamar->id }}">
                        <input type="hidden" name="hotel_id" value="{{ $kamar->hotel->id }}">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Check-in</label>
                            <input type="date" name="check_in" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Check-out</label>
                            <input type="date" name="check_out" class="form-control" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Dewasa</label>
                                <select name="guests" class="form-select">
                                    <option value="1">1</option>
                                    <option value="2" selected>2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Kamar</label>
                                <select name="rooms" class="form-select">
                                    <option value="1" selected>1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Pemesan</label>
                            <input type="text" name="nama_pemesan" class="form-control" required
                                   value="{{ Auth::user()->name ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" required
                                   value="{{ Auth::user()->email ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">No. Telepon</label>
                            <input type="tel" name="no_telepon" class="form-control" required
                                   value="{{ Auth::user()->phone ?? '' }}">
                        </div>



                        <div class="mb-4">
                            <label class="form-label fw-semibold">Catatan Khusus (Opsional)</label>
                            <textarea name="catatan_khusus" class="form-control" rows="3" placeholder="Contoh: Kamar lantai tinggi, tempat tidur king size..."></textarea>
                        </div>

                        @auth
                            <button type="submit" class="btn btn-luxury w-100" id="bookingBtn">
                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                            </button>
                            <small class="text-muted text-center d-block mt-2">Pembayaran via transfer bank</small>
                        @else
                            <div class="alert alert-warning text-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Silakan <a href="{{ route('login') }}" class="alert-link">login</a> untuk melakukan booking
                            </div>
                        @endauth
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Fasilitas Premium</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-wifi"></i>
                        </div>
                        <h5>WiFi Cepat</h5>
                        <p class="text-muted mb-0">Koneksi internet berkecepatan tinggi</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-swimming-pool"></i>
                        </div>
                        <h5>Kolam Renang</h5>
                        <p class="text-muted mb-0">Infinity pool dengan pemandangan kota</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-spa"></i>
                        </div>
                        <h5>Spa & Wellness</h5>
                        <p class="text-muted mb-0">Perawatan tubuh dan relaksasi</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h5>Fine Dining</h5>
                        <p class="text-muted mb-0">Restoran bintang lima</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center text-md-start">
            <div class="row">
                <div class="col-lg-4 mb-5">
                    <h5>Crystal Hotel</h5>
                    <p class="mt-3">Destinasi mewah di mana kemewahan bertemu kenyamanan.</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-5">
                    <h5>Perusahaan</h5>
                    <a href="#" class="d-block text-light mb-2 text-decoration-none">Tentang Kami</a>
                    <a href="#" class="d-block text-light mb-2 text-decoration-none">Karir</a>
                    <a href="#" class="d-block text-light mb-2 text-decoration-none">Kebijakan Privasi</a>
                </div>
                <div class="col-lg-3 col-md-6 mb-5">
                    <h5>Layanan</h5>
                    <a href="#" class="d-block text-light mb-2 text-decoration-none">Kamar & Suite</a>
                    <a href="#" class="d-block text-light mb-2 text-decoration-none">Restoran & Bar</a>
                    <a href="#" class="d-block text-light mb-2 text-decoration-none">Spa & Wellness</a>
                </div>
                <div class="col-lg-3 mb-5">
                    <h5>Kontak Kami</h5>
                    <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>Jl. Kemewahan No.88, Jakarta</p>
                    <p class="mb-2"><i class="fas fa-phone me-2"></i>(021) 8888-7777</p>
                    <p class="mb-0"><i class="fas fa-envelope me-2"></i>info@crystalhotel.com</p>
                </div>
            </div>
            <div class="text-center pt-4 border-top border-secondary">
                <p class="mb-0">&copy; 2024 Crystal Hotel. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set min date for check-out
        document.querySelector('input[name="check_in"]').addEventListener('change', function() {
            const checkOutInput = document.querySelector('input[name="check_out"]');
            checkOutInput.min = this.value;

            // If check-out is before new check-in, reset it
            if (checkOutInput.value && checkOutInput.value < this.value) {
                checkOutInput.value = '';
            }
        });

        // Calculate and display price on date change
        function calculatePrice() {
            const checkIn = document.querySelector('input[name="check_in"]').value;
            const checkOut = document.querySelector('input[name="check_out"]').value;
            const rooms = document.querySelector('select[name="rooms"]').value;

            if (checkIn && checkOut) {
                const checkInDate = new Date(checkIn);
                const checkOutDate = new Date(checkOut);
                const days = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));

                if (days > 0) {
                    const pricePerNight = {{ $kamar->harga_per_malam }};
                    const totalPrice = pricePerNight * days * rooms;

                    // Update price display
                    document.querySelector('.price-badge .fs-3').textContent =
                        'Rp ' + totalPrice.toLocaleString('id-ID');
                    document.querySelector('.price-badge .fs-6:last-child').textContent =
                        'untuk ' + days + ' malam, ' + rooms + ' kamar';
                }
            }
        }

        // Add event listeners for date and room changes
        document.querySelector('input[name="check_in"]').addEventListener('change', calculatePrice);
        document.querySelector('input[name="check_out"]').addEventListener('change', calculatePrice);
        document.querySelector('select[name="rooms"]').addEventListener('change', calculatePrice);

        // Simple form submission
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('bookingBtn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
            btn.disabled = true;
            
            // Debug: log form data
            const formData = new FormData(this);
            console.log('Submitting form with data:');
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + value);
            }
        });

        // Debug form submission
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            console.log('Form is being submitted...');
            console.log('Form action:', this.action);
            console.log('Form method:', this.method);
            
            // Show loading state
            const btn = document.getElementById('bookingBtn');
            if (btn) {
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                btn.disabled = true;
            }
        });

        // Debug: Log current auth status
        console.log('User authenticated:', {{ Auth::check() ? 'true' : 'false' }});
        console.log('Form action URL:', '{{ route('rooms.booking') }}');
    </script>
</body>
</html>
