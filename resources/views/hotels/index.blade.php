<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Hotel - Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            background: linear-gradient(135deg, var(--light-gray) 0%, #ffffff 100%);
            color: var(--text-dark);
            padding-top: 80px;
        }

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
        }

        .btn-luxury:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
            color: white;
        }

        /* Hero Section - Same as Welcome */
        .header-hero {
            background: linear-gradient(135deg, rgba(15, 26, 48, 0.9) 0%, rgba(30, 47, 77, 0.85) 100%),
                        url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&h=600&q=80') center/cover no-repeat;
            height: 500px;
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
            font-size: 3.5rem;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
        }

        .header-hero p {
            font-size: 1.2rem;
            margin-top: 20px;
            max-width: 600px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            padding: 30px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 50px;
        }

        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.8);
        }

        .filter-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 20px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
        }

        .btn-filter {
            background: var(--accent-blue);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-filter:hover {
            background: var(--secondary-blue);
            transform: translateY(-2px);
            color: white;
        }

        .btn-reset {
            background: transparent;
            color: var(--text-light);
            border: 2px solid #e2e8f0;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            border-color: var(--accent-blue);
            color: var(--accent-blue);
        }

        /* Luxury Card Design - Same as Welcome */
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

        /* Hotel grid layout */
        .hotels-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--accent-blue);
            opacity: 0.5;
            margin-bottom: 20px;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--light-gray);
            padding: 100px 0 40px;
            margin-top: 80px;
        }

        footer h5 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-weight: 700;
            margin-bottom: 25px;
        }

        footer a {
            color: #cbd5e1;
            text-decoration: none;
            margin-bottom: 12px;
            display: block;
            transition: all 0.3s ease;
        }

        footer a:hover {
            color: var(--gold);
            padding-left: 10px;
        }

        .footer-bottom {
            text-align: center;
            color: #94a3b8;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.15);
            margin-top: 60px;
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
                       <a class="nav-link nav-link-crystal active" href="{{ route('hotels.index') }}">Hotel</a>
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

    <!-- Hero Section -->
    <section class="header-hero mb-4">
        <div>
            <h1>Temukan Hotel Impian Anda</h1>
            <p>Jelajahi koleksi hotel mewah terbaik dengan fasilitas premium dan pelayanan berkelas dunia untuk pengalaman menginap yang tak terlupakan.</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-card">
                <h3 class="filter-title">Filter & Pencarian Hotel</h3>
                <form method="GET" action="{{ route('hotels.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Kota</label>
                            <select name="kota" class="form-select">
                                <option value="">Semua Kota</option>
                                @foreach($kotas ?? [] as $kota)
                                    <option value="{{ $kota->id }}" {{ request('kota') == $kota->id ? 'selected' : '' }}>
                                        {{ $kota->nama_kota }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Harga Minimum</label>
                            <input type="number" name="min_price" class="form-control" placeholder="Rp 0" value="{{ request('min_price') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Harga Maksimum</label>
                            <input type="number" name="max_price" class="form-control" placeholder="Rp 10,000,000" value="{{ request('max_price') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-filter flex-fill">
                                    <i class="fas fa-search me-2"></i>Cari
                                </button>
                                <a href="{{ route('hotels.index') }}" class="btn btn-reset">
                                    <i class="fas fa-redo me-2"></i>Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Hotels List -->
    <section class="py-5">
        <div class="container">
            @if($hotels->count() > 0)
                <div class="hotels-grid">
                    @foreach($hotels as $hotel)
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
                                @if($hotel->kamars->count() > 0)
                                    <span class="current-price">Mulai Rp{{ number_format($hotel->kamars->min('harga_per_malam'), 0, ',', '.') }}/malam</span>
                                @else
                                    <span class="current-price">{{ $hotel->kamars->count() }} Kamar Tersedia</span>
                                @endif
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
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-hotel"></i>
                    <h4>Tidak Ada Hotel Ditemukan</h4>
                    <p>Tidak ada hotel yang sesuai dengan filter pencarian Anda. Coba ubah kriteria pencarian.</p>
                    <a href="{{ route('hotels.index') }}" class="btn btn-luxury">
                        <i class="fas fa-redo me-2"></i>Reset Filter
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center text-md-start">
            <div class="row">
                <div class="col-lg-4 mb-5">
                    <h5>Crystal Hotel</h5>
                    <p class="mt-3">Destinasi mewah di mana kemewahan bertemu kenyamanan. Setiap detail dirancang untuk memberikan pengalaman tak terlupakan bagi tamu kami.</p>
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
                </div>
            </div>
            <div class="footer-bottom">
                © 2024 Crystal Hotel. Semua hak dilindungi.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect - same as welcome page
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-crystal');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Wishlist button functionality - same as welcome page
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