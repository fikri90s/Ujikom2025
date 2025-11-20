<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crystal Hotel - Daftar Hotel</title>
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
            border-radius: 30px;
            padding: 12px 32px;
            font-weight: 600;
            border: none;
            transition: all 0.4s ease;
        }

        .btn-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
            color: white;
        }

        /* Header Section */
        .page-header {
            background: linear-gradient(135deg, rgba(15, 26, 48, 0.9) 0%, rgba(30, 47, 77, 0.85) 100%),
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&h=600&q=80') center/cover no-repeat;
            color: white;
            padding: 120px 0 100px;
            text-align: center;
            margin-top: -80px;
            position: relative;
            overflow: hidden;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        /* Filter Section */
        .filter-section {
            background: linear-gradient(135deg, var(--white) 0%, #fafbfd 100%);
            padding: 50px 0;
            box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08), 0 2px 8px rgba(15, 26, 48, 0.03);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .form-select, .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: var(--white);
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: var(--white);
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
            margin-bottom: 30px;
        }

        .luxury-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .card-image-container {
            position: relative;
            overflow: hidden;
            height: 250px;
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
        }

        .rating-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, var(--gold), #b8941f);
            color: white;
            padding: 6px 12px;
            border-radius: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .luxury-card-body {
            padding: 25px;
        }

        .luxury-card-title {
            font-family: 'Inter', sans-serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 12px;
        }

        .luxury-card-price {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 15px;
        }

        .current-price {
            color: var(--text-dark);
            font-weight: 700;
            font-size: 1.4rem;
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

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--light-gray);
        }

        .view-details-btn {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            position: relative;
            overflow: hidden;
        }

        .view-details-btn::before {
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

        .view-details-btn:hover::before {
            left: 0;
        }

        .view-details-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }

        .wishlist-btn {
            background: transparent;
            border: 2px solid #e2e8f0;
            color: var(--text-light);
            padding: 12px;
            border-radius: 50%;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wishlist-btn:hover {
            border-color: #e74c3c;
            color: #e74c3c;
            transform: scale(1.1);
        }

        /* Rooms Grid */
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
            padding: 50px 0;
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
        }

        footer a:hover {
            color: var(--gold);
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
                       <a class="nav-link nav-link-crystal active" href="{{ route('rooms.index') }}">Hotel</a>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Hotel Eksklusif Pilihan</h1>
            <p class="lead">Temukan pengalaman menginap terbaik dengan koleksi hotel mewah kami</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark mb-2">Kota</label>
                    <select class="form-select" id="filterCity">
                        <option value="all" selected>Semua Kota</option>
                        @if(isset($kotas) && count($kotas) > 0)
                            @foreach($kotas as $kota)
                                <option value="{{ $kota->id }}">{{ $kota->nama_kota }}</option>
                            @endforeach
                        @else
                            <option value="1">Jakarta</option>
                            <option value="2">Bandung</option>
                            <option value="3">Surabaya</option>
                            <option value="4">Bali</option>
                        @endif
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark mb-2">Rating</label>
                    <select class="form-select" id="filterRating">
                        <option value="all" selected>Semua Rating</option>
                        <option value="5">5 Bintang</option>
                        <option value="4">4 Bintang ke atas</option>
                        <option value="3">3 Bintang ke atas</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark mb-2">Harga Minimum</label>
                    <input type="number" class="form-control" id="filterMinPrice" placeholder="Rp 0">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark mb-2">Harga Maksimum</label>
                    <input type="number" class="form-control" id="filterMaxPrice" placeholder="Rp 10.000.000">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12 text-end">
                    <button class="btn btn-outline-secondary me-2" id="resetFilters">
                        <i class="fas fa-redo me-2"></i>Reset Filter
                    </button>
                    <button class="btn btn-luxury" id="applyFilters">
                        <i class="fas fa-filter me-2"></i>Terapkan Filter
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Hotels Grid -->
    <section class="container">
        @if(isset($hotels) && count($hotels) > 0)
            <div class="rooms-grid" id="hotelsContainer">
                @foreach($hotels as $hotel)
                <div class="luxury-card"
                     data-hotel-id="{{ $hotel->id }}"
                     data-kota="{{ $hotel->kota_id ?? '' }}"
                     data-rating="4.8"
                     data-price="{{ $hotel->harga_per_malam }}"
                     data-type="luxury"
                     data-facilities="wifi,pool,spa,restaurant"
                     data-promo="{{ $hotel->harga_per_malam < 500000 ? 'yes' : 'no' }}">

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
                        </div>

                        <div class="rating-badge">
                            <i class="fas fa-star"></i>
                            <span>4.8</span>
                        </div>
                    </div>

                    <div class="luxury-card-body">
                        <h3 class="luxury-card-title">{{ $hotel->nama_hotel }}</h3>

                        <div class="luxury-card-price">
                            @if($hotel->kamars && $hotel->kamars->count() > 0)
                                <span class="current-price">Mulai dari Rp{{ number_format($hotel->kamars->min('harga_per_malam'), 0, ',', '.') }}/malam</span>
                            @else
                                <span class="current-price">Belum ada harga</span>
                            @endif
                        </div>

                        <div class="luxury-card-features">
                            @if($hotel->kamars && $hotel->kamars->count() > 0)
                                <span class="feature-tag">{{ $hotel->kamars->count() }} Kamar</span>
                            @else
                                <span class="feature-tag">Belum ada kamar</span>
                            @endif
                            <span class="feature-tag">{{ $hotel->kota->nama_kota ?? 'Kota' }}</span>
                        </div>

                        <p>{{ $hotel->deskripsi ? Str::limit($hotel->deskripsi, 120) : 'Hotel mewah dengan fasilitas lengkap dan pelayanan terbaik untuk pengalaman menginap yang tak terlupakan.' }}</p>

                        <div class="card-footer">
                            <a href="{{ route('hotels.show', $hotel->id) }}" class="view-details-btn">
                                <i class="fas fa-building me-2"></i>Lihat Hotel & Kamar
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
                <h3>Belum Ada Hotel Tersedia</h3>
                <p>Maaf, saat ini belum ada hotel yang dapat ditampilkan.</p>
                <a href="{{ url('/') }}" class="btn btn-luxury mt-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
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
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterCity = document.getElementById('filterCity');
            const filterRating = document.getElementById('filterRating');
            const filterMinPrice = document.getElementById('filterMinPrice');
            const filterMaxPrice = document.getElementById('filterMaxPrice');
            const applyFilters = document.getElementById('applyFilters');
            const resetFilters = document.getElementById('resetFilters');
            const hotelsContainer = document.getElementById('hotelsContainer');

            applyFilters.addEventListener('click', function() {
                // Implement filter logic here
                alert('Filter akan diterapkan!');
            });

            resetFilters.addEventListener('click', function() {
                filterCity.value = 'all';
                filterRating.value = 'all';
                filterMinPrice.value = '';
                filterMaxPrice.value = '';
            });

            // Wishlist functionality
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
                        this.style.color = '';
                    }
                });
            });
        });
    </script>
</body>
</html>
