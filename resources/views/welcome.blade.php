<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crystal Hotel - Luxury Experience</title>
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

        /* NAVBAR FIXED - SIMPLE DAN PASTI BERFUNGSI */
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

        /* Hero Section */
        .header-hero {
            background: linear-gradient(135deg, rgba(15, 26, 48, 0.9) 0%, rgba(30, 47, 77, 0.85) 100%),
                        url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&h=600&q=80') center/cover no-repeat;
            height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-top: -80px;
        }

        .header-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
        }

        .header-hero p {
            font-size: 1.3rem;
            margin-top: 20px;
            max-width: 600px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        /* Section Title */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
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

        /* Luxury Card Design */
        .luxury-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            height: 100%;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .luxury-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .card-image-container {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .luxury-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .luxury-card:hover img {
            transform: scale(1.05);
        }

        /* Hotel Info Overlay */
        .hotel-info-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), transparent);
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            font-size: 0.85rem;
        }

        .hotel-name {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .hotel-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 4px 10px;
            border-radius: 15px;
        }

        .hotel-rating .stars {
            color: var(--gold);
        }

        /* Rating Badge */
        .rating-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, var(--gold), #b8941f);
            color: white;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 2;
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .luxury-card-body {
            padding: 20px;
        }

        .luxury-card-title {
            font-family: 'Inter', sans-serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .luxury-card-price {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 12px;
        }

        .current-price {
            color: var(--text-dark);
            font-weight: 700;
            font-size: 1.3rem;
        }

        .original-price {
            color: var(--text-light);
            font-size: 1rem;
            text-decoration: line-through;
        }

        .discount-percent {
            color: #e74c3c;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .luxury-card-features {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .feature-tag {
            background: var(--light-blue);
            color: var(--accent-blue);
            padding: 4px 10px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .luxury-card p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--light-gray);
        }

        .view-details-btn {
            background: transparent;
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .view-details-btn:hover {
            background: var(--accent-blue);
            color: white;
            text-decoration: none;
        }

        .wishlist-btn {
            background: transparent;
            border: none;
            color: var(--text-light);
            font-size: 1.2rem;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .wishlist-btn:hover {
            color: #e74c3c;
        }

        /* Room grid layout */
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        /* Kota grid layout */
        .kota-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .kota-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .kota-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .kota-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .kota-card-body {
            padding: 20px;
        }

        .kota-card-title {
            font-family: 'Inter', sans-serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }

        /* Facilities Section */
        .facilities-section {
            background: var(--white);
            padding: 100px 0;
            margin-top: 80px;
            position: relative;
        }

        .luxury-facility-item {
            text-align: center;
            padding: 50px 30px;
            border-radius: 20px;
            transition: all 0.4s ease;
            background: var(--light-gray);
            position: relative;
            z-index: 2;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .luxury-facility-item:hover {
            transform: translateY(-10px);
            background: var(--white);
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }

        .luxury-facility-icon {
            font-size: 3.5rem;
            color: var(--accent-blue);
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }

        .luxury-facility-item:hover .luxury-facility-icon {
            transform: scale(1.1);
            color: var(--secondary-blue);
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--light-gray);
            padding: 100px 0 40px;
            font-family: 'Inter', sans-serif;
            position: relative;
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
        @media(max-width:1200px) {
            .header-hero h1 { font-size: 3.5rem; }
            .section-title { font-size: 2.5rem; }
            .rooms-grid, .kota-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }

        @media(max-width:992px) {
            .header-hero h1 { font-size: 3rem; }
            .section-title { font-size: 2.2rem; }
            .rooms-grid, .kota-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }

        @media(max-width:768px) {
            .header-hero h1 { font-size: 2.5rem; }
            .header-hero p { font-size: 1.1rem; }
            .section-title { font-size: 2rem; }
            .rooms-grid, .kota-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar - SIMPLE VERSION -->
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
                       <a class="nav-link nav-link-crystal" href="{{ route('hotels.index') }}">Hotel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-crystal" href="{{ route('riwayat') }}">Riwayat</a>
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

    <!-- Hero -->
    <section class="header-hero mb-4">
        <div>
            <h1>Experience Luxury Redefined</h1>
            <p>Selamat datang di Crystal Hotel, destinasi mewah di mana setiap momen dirancang untuk memberikan pengalaman tak tertupakan dengan sentuhan keanggunan dan kenyamanan tertinggi.</p>
            <div class="mt-4">
                <a href="#kota" class="btn btn-luxury me-3">Pilih Kota</a>
                <a href="{{ route('hotels.index') }}" class="btn btn-outline-light">Lihat Semua Hotel</a>
            </div>
        </div>
    </section>

    <!-- Featured Hotels -->
    <section class="container py-5 mt-5">
        <h2 class="section-title">Hotel Unggulan</h2>
        <div class="rooms-grid" id="hotelsContainer">
            @forelse($hotels ?? [] as $hotel)
            <div class="luxury-card">
                <div class="card-image-container">
                    @if($hotel->gambar)
                        <img src="{{ asset('storage/' . $hotel->gambar) }}" alt="{{ $hotel->nama_hotel }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&h=600&q=80" alt="{{ $hotel->nama_hotel }}">
                    @endif

                    <div class="hotel-info-overlay">
                        <div class="hotel-name">
                            <i class="fas fa-building"></i>
                            <span>{{ $hotel->nama_hotel }}</span>
                        </div>
                        <div class="hotel-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <span>4.8</span>
                            </div>
                        </div>
                    </div>

                    <div class="rating-badge">
                        <i class="fas fa-star"></i>
                        <span>Hotel</span>
                    </div>
                </div>

                <div class="luxury-card-body">
                    <h3 class="luxury-card-title">{{ $hotel->nama_hotel }}</h3>
                    <p class="text-muted mb-2">
                        <i class="fas fa-map-marker-alt me-1"></i>{{ $hotel->kota->nama_kota ?? 'Kota' }}
                    </p>

                    <div class="luxury-card-price">
                        <span class="current-price">{{ $hotel->kamars->count() }} Kamar Tersedia</span>
                    </div>

                    <div class="luxury-card-features">
                        @if($hotel->kamars->count() > 0)
                            <span class="feature-tag">{{ $hotel->kamars->count() }} Kamar</span>
                        @else
                            <span class="feature-tag">Belum ada kamar</span>
                        @endif
                        <span class="feature-tag">{{ $hotel->kota->nama_kota ?? 'Kota' }}</span>
                    </div>

                    <p>{{ $hotel->deskripsi ? Str::limit($hotel->deskripsi, 120) : 'Hotel mewah dengan fasilitas lengkap untuk pengalaman menginap yang tak terlupakan.' }}</p>

                    <div class="card-footer">
                        <a href="{{ route('hotels.show', $hotel->id) }}" class="view-details-btn">
                            <i class="fas fa-eye"></i> Lihat Hotel & Kamar
                        </a>
                        <button class="wishlist-btn">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada hotel tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('hotels.index') }}" class="view-details-btn" style="width: auto; display: inline-block; padding: 15px 40px;">
                Lihat Semua Hotel <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </section>





    <!-- Kota Section -->
    <section id="kota" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">Pilih Kota Tujuan</h2>
            <div class="kota-grid">
                @forelse($kotas as $kota)
                <div class="kota-card">
                    <div class="card-image-container">
                        @if($kota->gambar)
                            <img src="{{ asset('storage/' . $kota->gambar) }}" alt="{{ $kota->nama_kota }}" class="kota-image">
                        @else
                            <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=800&h=400&q=80" alt="{{ $kota->nama_kota }}" class="kota-image">
                        @endif
                    </div>
                    <div class="kota-card-body">
                        <h3 class="kota-card-title">{{ $kota->nama_kota }}</h3>
                        @if($kota->deskripsi)
                        <p class="mb-4">{{ Str::limit($kota->deskripsi, 100) }}</p>
                        @else
                        <p class="mb-4">Jelajahi keindahan dan pesona {{ $kota->nama_kota }} dengan berbagai pilihan hotel terbaik.</p>
                        @endif
                        <a href="{{ route('hotels.index') }}?kota={{ $kota->id }}" class="view-details-btn w-100 text-center">
                            <i class="fas fa-hotel me-2"></i>Lihat Hotel di {{ $kota->nama_kota }}
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada kota tersedia</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section class="facilities-section">
        <div class="container">
            <h2 class="section-title">Fasilitas Premium</h2>
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="luxury-facility-item">
                        <div class="luxury-facility-icon">
                            <i class="fas fa-infinity"></i>
                        </div>
                        <h5>Infinity Pool</h5>
                        <p>Kolam renang infinity dengan pemandangan kota dan bar kolam renang eksklusif</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="luxury-facility-item">
                        <div class="luxury-facility-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h5>Fine Dining</h5>
                        <p>Restoran bintang lima dengan chef internasional dan menu gourmet terbaik</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="luxury-facility-item">
                        <div class="luxury-facility-icon">
                            <i class="fas fa-spa"></i>
                        </div>
                        <h5>Luxury Spa</h5>
                        <p>Spa premium dengan perawatan tradisional dan modern oleh terapis ahli</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="luxury-facility-item">
                        <div class="luxury-facility-icon">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                        <h5>24/7 Concierge</h5>
                        <p>Layanan concierge 24 jam untuk memenuhi semua kebutuhan dan permintaan khusus</p>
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

        // Wishlist button functionality
        document.addEventListener('DOMContentLoaded', function() {
            const wishlistButtons = document.querySelectorAll('.wishlist-btn');
            wishlistButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (icon.classList.contains('far')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        this.style.color = '#e74c3c';
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        this.style.color = 'var(--text-light)';
                    }
                });
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
