<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner | Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            margin: 0;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Luxury Background Pattern */
        .luxury-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(15, 26, 48, 0.03) 0%, transparent 40%),
                linear-gradient(135deg, var(--light-gray) 0%, var(--white) 100%);
            z-index: -1;
        }

        /* Sidebar - Biru Mewah */
        .sidebar {
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            padding: 0;
            box-shadow:
                4px 0 30px rgba(15, 26, 48, 0.2),
                inset -1px 0 0 rgba(255, 255, 255, 0.1);
            z-index: 1000;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header {
            padding: 35px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar .brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar .brand i {
            font-size: 2rem;
            color: var(--gold);
        }

        .sidebar-nav {
            padding: 25px 0;
            flex: 1;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 16px 25px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border-left: 3px solid transparent;
            font-weight: 500;
            position: relative;
            margin: 4px 15px;
            border-radius: 12px;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(212, 175, 55, 0.1));
            border-radius: 12px;
            transition: all 0.4s ease;
            z-index: -1;
        }

        .sidebar a:hover::before,
        .sidebar a.active::before {
            width: 100%;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: var(--white);
            border-left-color: var(--gold);
            transform: translateX(5px);
        }

        .sidebar a i {
            font-size: 1.3rem;
            width: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .sidebar a:hover i,
        .sidebar a.active i {
            transform: scale(1.1);
            color: var(--gold);
        }

        .sidebar-footer {
            padding: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
        }

        .main-content {
            margin-left: 280px;
            padding: 35px;
            flex-grow: 1;
            min-height: 100vh;
            position: relative;
        }

        /* Luxury Card Design - Biru Putih */
        .luxury-card {
            background: linear-gradient(135deg, var(--white) 0%, #fafbfd 100%);
            border-radius: 20px;
            overflow: hidden;
            box-shadow:
                0 8px 40px rgba(15, 26, 48, 0.08),
                0 2px 8px rgba(15, 26, 48, 0.03);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .luxury-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-blue), transparent);
            opacity: 0.3;
        }

        .luxury-card:hover {
            transform: translateY(-8px);
            box-shadow:
                0 25px 60px rgba(15, 26, 48, 0.12),
                0 8px 20px rgba(15, 26, 48, 0.06);
            border-color: var(--accent-blue);
        }

        /* Stats Cards - Biru Elegant */
        .stats-card {
            color: var(--text-dark);
            border-radius: 20px;
            padding: 30px;
            position: relative;
            overflow: hidden;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, transparent 50%);
            opacity: 0;
            transition: all 0.4s ease;
        }

        .stats-card:hover::before {
            opacity: 1;
        }

        .stats-card .number {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: 'Inter', sans-serif;
            line-height: 1;
        }

        .stats-card .label {
            font-size: 0.9rem;
            color: var(--text-light);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stats-card .icon {
            position: absolute;
            bottom: 20px;
            right: 20px;
            font-size: 3.5rem;
            opacity: 0.1;
            color: var(--accent-blue);
            transition: all 0.4s ease;
        }

        .stats-card:hover .icon {
            transform: scale(1.2) translateY(-5px);
            opacity: 0.15;
        }

        /* Welcome Card - Biru Premium */
        .welcome-card {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            border-radius: 25px;
            position: relative;
            overflow: hidden;
            border: none;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 80% 20%, rgba(59, 130, 246, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.1) 0%, transparent 50%);
        }

        .welcome-card h1 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--white);
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .user-greeting {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            color: var(--light-gold);
            margin-bottom: 12px;
            font-weight: 500;
        }

        /* Action Cards */
        .action-card {
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid rgba(226, 232, 240, 0.8);
            background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
            height: 100%;
        }

        .action-card:hover {
            border-color: var(--accent-blue);
            transform: translateY(-10px);
            box-shadow:
                0 30px 60px rgba(15, 26, 48, 0.15),
                0 8px 20px rgba(15, 26, 48, 0.08);
        }

        .action-card .icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            background: linear-gradient(135deg, var(--light-blue), rgba(59, 130, 246, 0.1));
            color: var(--accent-blue);
            transition: all 0.4s ease;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .action-card:hover .icon-wrapper {
            transform: scale(1.1) rotate(5deg);
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: white;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        }

        /* Luxury Buttons */
        .btn-luxury {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: var(--white);
            border-radius: 12px;
            padding: 12px 28px;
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

        /* Activity Items */
        .activity-item {
            border: none;
            border-radius: 16px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
            border-left: 4px solid transparent;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .activity-item:hover {
            background: var(--white);
            transform: translateX(8px);
            box-shadow: 0 8px 25px rgba(15, 26, 48, 0.1);
            border-left-color: var(--accent-blue);
        }

        /* Typography */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--primary-blue);
            margin-bottom: 2rem;
            position: relative;
            font-weight: 700;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-blue), var(--gold));
            border-radius: 2px;
        }

        /* Quick Actions */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .quick-action-btn {
            background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            padding: 25px 20px;
            text-align: center;
            transition: all 0.4s ease;
            text-decoration: none;
            color: var(--text-dark);
        }

        .quick-action-btn:hover {
            border-color: var(--accent-blue);
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(15, 26, 48, 0.1);
            color: var(--text-dark);
            text-decoration: none;
            background: linear-gradient(135deg, var(--white) 0%, #fafbfd 100%);
        }

        .quick-action-btn i {
            font-size: 2.2rem;
            color: var(--accent-blue);
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }

        .quick-action-btn:hover i {
            transform: scale(1.1);
            color: var(--secondary-blue);
        }

        /* Notifications */
        .alert-luxury {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar {
                width: 250px;
            }
            .main-content {
                margin-left: 250px;
                padding: 25px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Luxury Background -->
    <div class="luxury-bg"></div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="brand">
                <i class="bi bi-gem"></i>
                <span>Crystal Hotel</span>
            </div>
        </div>

        <div class="sidebar-nav">
            <a href="/owner/dashboard" class="active">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="/owner/kamar">
                <i class="bi bi-door-open"></i>
                <span>Kelola Kamar</span>
            </a>
            <a href="/owner/riwayat">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat</span>
            </a>
            <a href="/owner/kelola-kasir">
                <i class="bi bi-people"></i>
                <span>Kelola Kasir</span>
            </a>
            <a href="/owner/profile-hotel">
                <i class="bi bi-building"></i>
                <span>Profile Hotel</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-luxury w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Welcome Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="luxury-card welcome-card">
                    <div class="card-body p-5">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="user-greeting">Halo, <strong>{{ Auth::user()->name }}</strong>! 👑</div>
                                <h1 class="display-6 fw-bold mb-3">Selamat Datang di Dashboard</h1>
                                <p class="text-light mb-0 fs-5">Kelola sistem booking hotel dengan mudah dan efisien melalui dashboard owner Crystal Hotel.</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <i class="bi bi-graph-up-arrow display-1 text-white opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="luxury-card stats-card">
                    <div class="number">{{ $totalRooms ?? 0 }}</div>
                    <div class="label">Total Kamar</div>
                    <i class="bi bi-door-open icon"></i>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="luxury-card stats-card">
                    <div class="number">{{ $occupiedRooms ?? 0 }}</div>
                    <div class="label">Kamar Terisi</div>
                    <i class="bi bi-check-circle icon"></i>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="luxury-card stats-card">
                    <div class="number">{{ $availableRooms ?? 0 }}</div>
                    <div class="label">Kamar Tersedia</div>
                    <i class="bi bi-door-closed icon"></i>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="luxury-card stats-card">
                    <div class="number">Rp {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}</div>
                    <div class="label">Pendapatan Bulan Ini</div>
                    <i class="bi bi-currency-dollar icon"></i>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        @if(session('success'))
            <div class="alert alert-success alert-luxury alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                <div class="flex-grow-1">
                    <strong>Sukses!</strong> {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-luxury alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
                <div class="flex-grow-1">
                    <strong>Error!</strong> {{ session('error') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Quick Actions -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="luxury-card">
                    <div class="card-body p-4">
                        <h3 class="section-title">Aksi Cepat</h3>
                        <div class="quick-actions-grid">
                            <a href="/owner/kamar" class="quick-action-btn">
                                <i class="bi bi-door-open"></i>
                                <div class="fw-semibold fs-6">Kelola Kamar</div>
                                <small class="text-muted">Lihat & edit kamar</small>
                            </a>
                            <a href="/owner/kelola-kasir" class="quick-action-btn">
                                <i class="bi bi-people"></i>
                                <div class="fw-semibold fs-6">Kelola Kasir</div>
                                <small class="text-muted">Manage staff kasir</small>
                            </a>
                            <a href="/owner/riwayat" class="quick-action-btn">
                                <i class="bi bi-clock-history"></i>
                                <div class="fw-semibold fs-6">Lihat Riwayat</div>
                                <small class="text-muted">Riwayat transaksi</small>
                            </a>
                            <a href="/owner/profile-hotel" class="quick-action-btn">
                                <i class="bi bi-building"></i>
                                <div class="fw-semibold fs-6">Profile Hotel</div>
                                <small class="text-muted">Edit info hotel</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Cards -->
        <div class="row mb-5">
            <div class="col-12">
                <h3 class="section-title">Manajemen Sistem</h3>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="luxury-card action-card">
                    <div class="card-body text-center p-5">
                        <div class="icon-wrapper">
                            <i class="bi bi-door-open"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3 text-gradient">Kelola Kamar</h4>
                        <p class="card-text text-muted mb-4">
                            Kelola semua data kamar hotel, termasuk penambahan, pengeditan, dan monitoring status kamar.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="/owner/kamar" class="btn btn-luxury">
                                <i class="bi bi-list-ul me-2"></i>Kelola Kamar
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="luxury-card action-card">
                    <div class="card-body text-center p-5">
                        <div class="icon-wrapper">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3 text-gradient">Kelola Kasir</h4>
                        <p class="card-text text-muted mb-4">
                            Kelola staff kasir, termasuk penambahan, pengeditan, dan monitoring performa kasir.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="/owner/kelola-kasir" class="btn btn-luxury">
                                <i class="bi bi-list-ul me-2"></i>Kelola Kasir
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="luxury-card action-card">
                    <div class="card-body text-center p-5">
                        <div class="icon-wrapper">
                            <i class="bi bi-building"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3 text-gradient">Profile Hotel</h4>
                        <p class="card-text text-muted mb-4">
                            Kelola informasi dan profile hotel, termasuk nama, alamat, telepon, dan informasi kontak.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="/owner/profile-hotel" class="btn btn-luxury">
                                <i class="bi bi-list-ul me-2"></i>Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-12">
                <div class="luxury-card">
                    <div class="card-body p-4">
                        <h3 class="section-title">Booking Terbaru</h3>
                        <div class="list-group list-group-flush">
                            @forelse($recentBookings ?? [] as $booking)
                            <div class="list-group-item activity-item d-flex justify-content-between align-items-center p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="bi bi-calendar-check text-primary fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-semibold">{{ $booking->kamar->nama_kamar ?? 'Kamar' }}</h6>
                                        <p class="mb-0 text-muted">Booking oleh {{ $booking->user->name ?? 'Guest' }} - Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <small class="text-muted">{{ $booking->created_at->diffForHumans() }}</small>
                            </div>
                            @empty
                            <div class="list-group-item activity-item d-flex justify-content-center align-items-center p-4">
                                <div class="text-center text-muted">
                                    <i class="bi bi-calendar-x fs-1 mb-2"></i>
                                    <p class="mb-0">Belum ada booking terbaru</p>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Enhanced animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add staggered animation to cards
            const cards = document.querySelectorAll('.luxury-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Enhanced hover effects
            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html>
