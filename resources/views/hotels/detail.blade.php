<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $hotel->nama_hotel }} - Crystal Hotel</title>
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

        .hotel-header {
            background: linear-gradient(135deg, rgba(15, 26, 48, 0.9) 0%, rgba(30, 47, 77, 0.85) 100%);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .hotel-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        .hotel-location {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .hotel-rating {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }

        .stars {
            color: var(--gold);
        }

        .luxury-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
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

        .room-info-overlay {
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

        .room-type-badge {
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
        }

        .luxury-card-body {
            padding: 25px;
        }

        .luxury-card-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 15px;
        }

        .room-features {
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

        .room-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .view-details-btn {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.4s ease;
            display: inline-block;
            width: 100%;
            text-align: center;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .view-details-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }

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

        /* Tiket.com Style Layout */
        .hotel-title-main {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--primary-blue);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .hotel-location-main {
            color: var(--text-light);
            font-size: 1rem;
            margin-bottom: 10px;
        }

        .hotel-rating-main {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        /* Photo Gallery Grid */
        .photo-gallery-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            gap: 8px;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }

        .main-photo {
            grid-row: 1 / 3;
            position: relative;
        }

        .gallery-photo {
            position: relative;
            overflow: hidden;
        }

        .photo-gallery-grid img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .photo-gallery-grid img:hover {
            transform: scale(1.05);
        }

        .more-photos-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .more-photos-overlay:hover {
            background: rgba(0,0,0,0.8);
        }

        .hotel-description {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .hotel-description h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
            font-weight: 600;
        }

        /* Rooms List - Horizontal Cards */
        .rooms-title {
            font-size: 1.8rem;
            color: var(--primary-blue);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .rooms-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .room-card-horizontal {
            display: flex;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }

        .room-card-horizontal:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .room-image {
            width: 280px;
            height: 200px;
            position: relative;
            flex-shrink: 0;
        }

        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .room-type-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--gold);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .room-details {
            flex: 1;
            display: flex;
            padding: 20px;
        }

        .room-info {
            flex: 1;
            padding-right: 20px;
        }

        .room-name {
            font-size: 1.4rem;
            color: var(--primary-blue);
            margin-bottom: 12px;
            font-weight: 600;
        }

        .room-features {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 12px;
        }

        .room-features span {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .room-features .available {
            color: #059669;
        }

        .room-features .unavailable {
            color: #dc2626;
        }

        .room-description {
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .room-facilities {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        .room-booking {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
            min-width: 180px;
        }

        .room-price {
            text-align: right;
            margin-bottom: 15px;
        }

        .price-amount {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-blue);
            display: block;
        }

        .price-unit {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .book-room-btn {
            background: var(--accent-blue);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-align: center;
            min-width: 140px;
        }

        .book-room-btn:hover {
            background: var(--secondary-blue);
            transform: translateY(-1px);
            color: white;
            text-decoration: none;
        }

        .unavailable-btn {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .unavailable-btn:hover {
            background: #9ca3af;
            transform: none;
        }

        /* Footer - Same as Welcome Page */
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
        @media (max-width: 768px) {
            .footer-payment {
                text-align: left !important;
                margin-top: 15px;
            }
            .photo-gallery-grid {
                grid-template-columns: 1fr;
                grid-template-rows: 250px 100px 100px 100px 100px;
                height: auto;
            }

            .main-photo {
                grid-row: 1;
            }

            .room-card-horizontal {
                flex-direction: column;
            }

            .room-image {
                width: 100%;
                height: 180px;
            }

            .room-details {
                flex-direction: column;
                padding: 15px;
            }

            .room-info {
                padding-right: 0;
                margin-bottom: 15px;
            }

            .room-booking {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                min-width: auto;
            }

            .room-price {
                text-align: left;
                margin-bottom: 0;
            }

            .luxury-footer {
                text-align: center;
            }

            .luxury-footer .text-end {
                text-align: center !important;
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
                        <a class="nav-link nav-link-crystal {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                       <a class="nav-link nav-link-crystal {{ request()->is('rooms*') || request()->is('hotel*') ? 'active' : '' }}" href="{{ route('hotels.index') }}">
                           Hotel
                       </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-crystal {{ request()->is('riwayat*') ? 'active' : '' }}" href="{{ route('riwayat') }}">
                            Riwayat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-crystal {{ request()->is('profile*') ? 'active' : '' }}" href="{{ route('profile') }}">
                            Profile
                        </a>
                    </li>
                    <li class="nav-item ms-3">
                        @auth
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-luxury">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-luxury">
                                Login
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hotel Gallery Section - Tiket.com Style -->
    <section class="py-4">
        <div class="container">
            <!-- Hotel Info -->
            <div class="mb-4">
                <h1 class="hotel-title-main">{{ $hotel->nama_hotel }}</h1>
                <div class="hotel-location-main">
                    <i class="fas fa-map-marker-alt me-2"></i>
                    {{ $hotel->alamat ?? 'Alamat akan diupdate' }}
                    @if($hotel->kota)
                        , {{ $hotel->kota->nama_kota }}
                    @endif
                </div>
                <div class="hotel-rating-main">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span>5.0 (Excellent)</span>
                </div>
            </div>

            <!-- Photo Gallery Grid -->
            <div class="photo-gallery-grid">
                <!-- Main Photo -->
                <div class="main-photo">
                    @if($hotel->gambar)
                        <img src="{{ asset('storage/' . $hotel->gambar) }}" alt="{{ $hotel->nama_hotel }}" onclick="openImageModal('{{ asset('storage/' . $hotel->gambar) }}')">
                    @else
                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&h=600&q=80" alt="{{ $hotel->nama_hotel }}">
                    @endif
                </div>

                <!-- Gallery Photos -->
                @if($hotel->galeri && json_decode($hotel->galeri))
                    @php $galleryImages = json_decode($hotel->galeri); @endphp
                    @foreach($galleryImages as $index => $image)
                        @if($index < 4)
                        <div class="gallery-photo gallery-photo-{{ $index + 1 }}">
                            <img src="{{ asset('storage/' . $image) }}" alt="Galeri {{ $index + 1 }}" onclick="openImageModal('{{ asset('storage/' . $image) }}')">
                            @if($index == 3 && count($galleryImages) > 4)
                                <div class="more-photos-overlay" onclick="showAllPhotos()">
                                    <span>+{{ count($galleryImages) - 4 }} foto lainnya</span>
                                </div>
                            @endif
                        </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <!-- Hotel Description -->
            @if($hotel->deskripsi)
            <div class="hotel-description mt-4">
                <h3>Tentang {{ $hotel->nama_hotel }}</h3>
                <p>{{ $hotel->deskripsi }}</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Rooms Section - Tiket.com Style -->
    <section class="py-4">
        <div class="container">
            <h2 class="rooms-title">Pilih Kamar</h2>
            
            @if($hotel->kamars && $hotel->kamars->count() > 0)
                <div class="rooms-list">
                    @foreach($hotel->kamars as $kamar)
                    <div class="room-card-horizontal">
                        <div class="room-image">
                            @if($kamar->gambar)
                                <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="{{ $kamar->nama_kamar }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=300&h=200&q=80" alt="{{ $kamar->nama_kamar }}">
                            @endif
                            <div class="room-type-badge">{{ $kamar->tipe_kamar }}</div>
                        </div>
                        
                        <div class="room-details">
                            <div class="room-info">
                                <h3 class="room-name">{{ $kamar->nama_kamar }}</h3>
                                <div class="room-features">
                                    <span><i class="fas fa-users"></i> {{ $kamar->kapasitas }} Tamu</span>
                                    <span><i class="fas fa-bed"></i> {{ $kamar->tipe_kamar }}</span>
                                    @if($kamar->jumlah_kamar_tersedia > 0)
                                        <span class="available"><i class="fas fa-check-circle"></i> {{ $kamar->jumlah_kamar_tersedia }} Tersedia</span>
                                    @else
                                        <span class="unavailable"><i class="fas fa-times-circle"></i> Penuh</span>
                                    @endif
                                </div>
                                @if($kamar->deskripsi)
                                <p class="room-description">{{ Str::limit($kamar->deskripsi, 120) }}</p>
                                @endif
                                @if($kamar->fasilitas)
                                <div class="room-facilities">
                                    <small><i class="fas fa-star"></i> {{ $kamar->fasilitas }}</small>
                                </div>
                                @endif
                            </div>
                            
                            <div class="room-booking">
                                <div class="room-price">
                                    <span class="price-amount">Rp{{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</span>
                                    <span class="price-unit">/malam</span>
                                </div>
                                @if($kamar->jumlah_kamar_tersedia > 0)
                                    <a href="{{ route('rooms.detail', $kamar->id) }}" class="book-room-btn">
                                        Pilih Kamar
                                    </a>
                                @else
                                    <button class="book-room-btn unavailable-btn" disabled>
                                        Tidak Tersedia
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-bed"></i>
                    <h4>Belum Ada Kamar Tersedia</h4>
                    <p>Hotel ini belum menambahkan kamar. Silakan cek kembali nanti atau pilih hotel lain.</p>
                    <a href="{{ route('rooms.index') }}" class="btn btn-luxury">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Hotel
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Footer - Same as Welcome Page -->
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

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Galeri {{ $hotel->nama_hotel }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <img id="modalImage" src="" alt="Gallery Image" class="img-fluid w-100">
                </div>
            </div>
        </div>
    </div>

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

        function openImageModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            new bootstrap.Modal(document.getElementById('imageModal')).show();
        }

        function showAllPhotos() {
            alert('Fitur lihat semua foto akan segera tersedia!');
        }
    </script>
</body>
</html>