<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - Crystal Hotel</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .navbar-crystal.scrolled {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand-crystal {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue) !important;
            position: relative;
        }

        .navbar-brand-crystal:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 30px;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .navbar-brand-crystal:hover:after {
            width: 100%;
        }

        .nav-link-crystal {
            color: var(--text-dark) !important;
            margin: 0 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            padding: 8px 0 !important;
        }

        .nav-link-crystal:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background: linear-gradient(90deg, var(--accent-blue), var(--gold));
            transition: width 0.4s ease;
        }

        .nav-link-crystal:hover:after, .nav-link-crystal.active:after {
            width: 100%;
        }

        .nav-link-crystal:hover, .nav-link-crystal.active {
            color: var(--accent-blue) !important;
        }

        .btn-luxury {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: white;
            border-radius: 30px;
            padding: 12px 32px;
            font-weight: 600;
            border: none;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-luxury:before {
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

        .btn-luxury:hover:before {
            left: 0;
        }

        .btn-luxury:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
            color: white;
        }

        /* Header Section */
        .page-header {
            background: linear-gradient(135deg, rgba(15, 26, 48, 0.9) 0%, rgba(30, 47, 77, 0.85) 100%),
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&h=400&q=80') center/cover no-repeat;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-top: -80px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
        }

        .page-header p {
            font-size: 1.3rem;
            margin-top: 20px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        /* Section Title */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--primary-blue);
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-blue), var(--gold));
        }

        /* Booking Card Design */
        .booking-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.8);
            margin-bottom: 30px;
        }

        .booking-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .booking-header {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: white;
            padding: 25px 30px;
            position: relative;
            overflow: hidden;
        }

        .booking-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, transparent 50%, rgba(255,255,255,0.1) 50%);
            border-radius: 0 0 0 100%;
        }

        .booking-body {
            padding: 30px;
        }

        .booking-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-item {
            text-align: center;
            padding: 15px;
            background: var(--light-gray);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .info-item:hover {
            background: var(--light-blue);
            transform: translateY(-2px);
        }

        .info-label {
            font-size: 0.85rem;
            color: var(--text-light);
            font-weight: 500;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .status-confirmed {
            background: linear-gradient(135deg, #d1edff, #a8e6ff);
            color: #0c5460;
            border: 1px solid #a8e6ff;
        }
        .status-completed {
            background: linear-gradient(135deg, #d4edda, #c8e6c9);
            color: #155724;
            border: 1px solid #c8e6c9;
        }
        .status-cancelled {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .view-details-btn {
            background: transparent;
            color: var(--accent-blue);
            border: 2px solid var(--accent-blue);
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .view-details-btn:hover {
            background: var(--accent-blue);
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--accent-blue);
            margin-bottom: 20px;
            opacity: 0.7;
        }

        .empty-state h4 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-blue);
            margin-bottom: 15px;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--light-gray);
            padding: 80px 0 30px;
            font-family: 'Inter', sans-serif;
            position: relative;
            margin-top: auto;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--accent-blue), var(--gold));
        }

        footer h5 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-weight: 700;
            margin-bottom: 25px;
            font-size: 1.3rem;
        }

        footer a {
            color: #cbd5e1;
            text-decoration: none;
            margin-bottom: 12px;
            display: block;
            transition: all 0.3s ease;
            position: relative;
            padding-left: 0;
        }

        footer a:before {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 0;
            height: 1px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        footer a:hover {
            color: var(--gold);
            padding-left: 10px;
        }

        footer a:hover:before {
            width: 100%;
        }

        .footer-bottom {
            text-align: center;
            color: #94a3b8;
            font-size: 0.9rem;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.15);
            margin-top: 60px;
        }

        .social-icons a {
            color: #cbd5e1;
            margin-right: 20px;
            font-size: 1.4rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .social-icons a:hover {
            color: var(--gold);
            transform: translateY(-5px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.5rem;
            }

            .page-header p {
                font-size: 1.1rem;
            }

            .booking-info-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-crystal">
        <div class="container">
            <a class="navbar-brand navbar-brand-crystal" href="{{ url('/') }}">Crystal Hotel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <a class="nav-link nav-link-crystal" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                       <a class="nav-link nav-link-crystal" href="{{ route('rooms.index') }}">Hotel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-crystal active" href="{{ route('riwayat') }}">Riwayat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-crystal" href="{{ route('profile') }}">Profile</a>
                    </li>
                    <li class="nav-item ms-3">
                        @auth
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-luxury">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-luxury">Login</a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header mb-4">
        <div>
            <h1>Riwayat Booking</h1>
            <p>Lihat semua riwayat pemesanan hotel Anda</p>
        </div>
    </section>

    <!-- Content -->
    <section class="container py-5">
        <h2 class="section-title">Riwayat Pemesanan</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(isset($bookings) && $bookings->count() > 0)
            <div class="row">
                @foreach($bookings as $booking)
                <div class="col-lg-8 mx-auto">
                    <div class="booking-card">
                        <div class="booking-header">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4 class="mb-2"><i class="fas fa-hotel me-2"></i>{{ $booking->hotel->nama_hotel ?? 'Hotel Crystal' }}</h4>
                                    <p class="mb-0 opacity-75"><i class="fas fa-calendar me-2"></i>Dibooking pada {{ $booking->created_at ? $booking->created_at->format('d M Y H:i') : '-' }}</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <span class="status-badge status-{{ $booking->status ?? 'pending' }}">
                                        <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                        {{ ucfirst($booking->status ?? 'Pending') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="booking-body">
                            <div class="booking-info-grid">
                                <div class="info-item">
                                    <div class="info-label">Check-in</div>
                                    <div class="info-value">{{ $booking->check_in ? $booking->check_in->format('d M Y') : '-' }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Check-out</div>
                                    <div class="info-value">{{ $booking->check_out ? $booking->check_out->format('d M Y') : '-' }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Jumlah Tamu</div>
                                    <div class="info-value">{{ $booking->guests ?? 2 }} Orang</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Total Harga</div>
                                    <div class="info-value text-success">Rp{{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                @if($booking->status === 'pending' || $booking->status === 'waiting_payment')
                                    <a href="{{ route('payment.show', $booking->id) }}" class="btn btn-luxury me-3">
                                        <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                                    </a>
                                @endif
                                @if($booking->status === 'confirmed' || $booking->status === 'completed' || $booking->status === 'waiting_approval')
                                    <a href="{{ route('payment.show', $booking->id) }}" class="btn btn-outline-success me-3">
                                        <i class="fas fa-receipt me-2"></i>Lihat Payment & Invoice
                                    </a>
                                @endif
                                @if($booking->kamar_id)
                                    <a href="{{ route('rooms.detail', $booking->kamar_id) }}" class="view-details-btn">
                                        <i class="fas fa-eye"></i> Lihat Detail Kamar
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-history"></i>
                <h4>Belum Ada Riwayat Booking</h4>
                <p class="mb-4">Anda belum memiliki riwayat pemesanan hotel.</p>
                <a href="{{ route('rooms.index') }}" class="btn btn-luxury">
                    <i class="fas fa-hotel me-2"></i>Booking Hotel Sekarang
                </a>
            </div>
        @endif
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center text-md-start">
            <div class="row">
                <div class="col-lg-4 mb-5">
                    <h5>Crystal Hotel</h5>
                    <p class="mt-3">Destinasi mewah di mana kemewahan bertemu kenyamanan. Setiap detail dirancang untuk memberikan pengalaman tak terlupakan bagi tamu kami.</p>
                    <div class="mt-4 social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-5">
                    <h5>Perusahaan</h5>
                    <a href="#">Tentang Kami</a>
                    <a href="#">Karir</a>
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                </div>
                <div class="col-lg-3 col-md-6 mb-5">
                    <h5>Layanan</h5>
                    <a href="#">Kamar & Suite</a>
                    <a href="#">Restoran & Bar</a>
                    <a href="#">Spa & Wellness</a>
                    <a href="#">Meeting & Event</a>
                </div>
                <div class="col-lg-3 mb-5">
                    <h5>Kontak Kami</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Jl. Kemewahan No.88, Jakarta</p>
                    <p><i class="fas fa-phone me-2"></i> (021) 8888-7777</p>
                    <p><i class="fas fa-envelope me-2"></i> info@crystalhotel.com</p>
                    <p><i class="fas fa-clock me-2"></i> 24/7 Customer Service</p>
                </div>
            </div>
            <div class="footer-bottom">
                © 2024 Crystal Hotel. Semua hak dilindungi. | Luxury Experience Redefined
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-crystal');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
