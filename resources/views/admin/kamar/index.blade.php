<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kamar - Crystal Hotel</title>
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
                radial-gradient(circle at 85% 80%, rgba(15, 26, 48, 0.03) 0%, transparent 40%);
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
            padding: 30px 25px;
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
            padding: 20px 0;
            flex: 1;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 16px 25px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all 0.4s ease;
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
            padding: 20px 25px;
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

        /* Luxury Card Design */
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
            transform: translateY(-5px);
            box-shadow:
                0 20px 50px rgba(15, 26, 48, 0.12),
                0 8px 20px rgba(15, 26, 48, 0.06);
            border-color: var(--accent-blue);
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

        .btn-outline-luxury {
            background: transparent;
            color: var(--accent-blue);
            border: 2px solid var(--accent-blue);
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.4s ease;
        }

        .btn-outline-luxury:hover {
            background: var(--accent-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        }

        /* Table Styles */
        .table-luxury {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            background: var(--white);
        }

        .table-luxury thead th {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border: none;
            padding: 20px 16px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-luxury tbody td {
            padding: 20px 16px;
            vertical-align: middle;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            background: var(--white);
            transition: all 0.3s ease;
        }

        .table-luxury tbody tr:last-child td {
            border-bottom: none;
        }

        .table-luxury tbody tr:hover td {
            background: var(--light-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* Kamar Image */
        .kamar-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.8);
        }

        .kamar-img:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Action Buttons */
        .btn-action {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-edit {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Typography */
        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--primary-blue);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 0;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Alert Luxury */
        .alert-luxury {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
            border-left: 4px solid;
        }

        .alert-luxury.alert-success {
            border-left-color: #10b981;
        }

        .alert-luxury.alert-danger {
            border-left-color: #ef4444;
        }

        /* Empty State */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--accent-blue);
            opacity: 0.5;
            margin-bottom: 20px;
        }

        /* Stats Badge */
        .stats-badge {
            background: linear-gradient(135deg, var(--accent-blue), var(--secondary-blue));
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        /* Status Badge */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-available {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .status-unavailable {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }



        /* Type Badge */
        .type-badge {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            color: white;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.7rem;
            font-weight: 500;
        }

        /* Enhanced Price Badge */
        .price-badge {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.3);
        }

        /* Room Card Hover Effect */
        .table-luxury tbody tr {
            transition: all 0.3s ease;
        }

        .table-luxury tbody tr:hover {
            background: linear-gradient(135deg, var(--light-blue) 0%, rgba(59, 130, 246, 0.05) 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        /* Status Badge Improvements */
        .status-available {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        .status-unavailable {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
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

            .table-luxury {
                font-size: 0.85rem;
            }

            .btn-action {
                padding: 6px 12px;
                font-size: 0.8rem;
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
            <a href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.kamar.index') }}" class="active">
                <i class="bi bi-door-open"></i>
                <span>Kelola Kamar</span>
            </a>
            <a href="{{ route('admin.kota.index') }}">
                <i class="bi bi-geo-alt"></i>
                <span>Kelola Kota</span>
            </a>
            <a href="{{ route('admin.users.index') }}">
                <i class="bi bi-people"></i>
                <span>Kelola User</span>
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
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="page-title">Kelola Kamar</h1>
                <p class="page-subtitle">Manajemen data kamar hotel untuk sistem Crystal Hotel</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="stats-badge">
                    <i class="bi bi-door-closed me-2"></i>{{ $kamars->count() }} Kamar
                </span>
                <a href="{{ route('admin.kamar.create') }}" class="btn btn-luxury">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Kamar
                </a>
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

        <!-- Table Card -->
        <div class="luxury-card">
            <div class="card-body p-4">
                @if($kamars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-luxury table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th style="width: 100px;">Gambar</th>
                                    <th>Nama Kamar</th>
                                    <th>Hotel & Kota</th>
                                    <th>Harga</th>
                                    <th>Kapasitas & Ketersediaan</th>
                                    <th style="width: 120px;">Dibuat</th>
                                    <th style="width: 150px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kamars as $item)
                                    <tr>
                                        <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
                                        <td>
                                            @if($item->gambar)
                                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                                     alt="{{ $item->nama_kamar }}"
                                                     class="kamar-img"
                                                     onerror="this.src='https://via.placeholder.com/80x80/3b82f6/ffffff?text=🛏️'">
                                            @else
                                                <img src="https://via.placeholder.com/80x80/3b82f6/ffffff?text=🛏️"
                                                     alt="No Image"
                                                     class="kamar-img">
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark mb-1">{{ $item->nama_kamar }}</div>
                                            <span class="type-badge">{{ $item->tipe_kamar }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-primary mb-1">{{ $item->hotel->nama_hotel ?? 'N/A' }}</div>
                                            <small class="text-muted d-flex align-items-center">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $item->hotel->kota->nama_kota ?? 'N/A' }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="price-badge d-inline-block mb-2">
                                                <i class="bi bi-currency-dollar me-1"></i>Rp {{ number_format($item->harga_per_malam, 0, ',', '.') }}
                                            </div>
                                            <div class="small text-muted">per malam</div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge bg-light text-dark border">
                                                        <i class="bi bi-people me-1"></i>{{ $item->kapasitas }} Orang
                                                    </span>
                                                    <span class="badge bg-info text-white">
                                                        <i class="bi bi-door-closed me-1"></i>{{ $item->jumlah_kamar_tersedia }} Tersedia
                                                    </span>
                                                </div>
                                                <span class="status-badge {{ $item->jumlah_kamar_tersedia > 0 ? 'status-available' : 'status-unavailable' }}">
                                                    <i class="bi bi-{{ $item->jumlah_kamar_tersedia > 0 ? 'check-circle' : 'x-circle' }} me-1"></i>
                                                    {{ $item->jumlah_kamar_tersedia > 0 ? 'Tersedia' : 'Habis' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $item->created_at->format('d M Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="{{ route('admin.kamar.edit', $item->id) }}"
                                                   class="btn btn-action btn-edit"
                                                   data-bs-toggle="tooltip"
                                                   data-bs-title="Edit Kamar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.kamar.destroy', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar {{ $item->nama_kamar }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-action btn-delete"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-title="Hapus Kamar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="bi bi-door-closed"></i>
                        <h4 class="text-muted mb-3">Belum Ada Data Kamar</h4>
                        <p class="text-muted mb-4">Mulai dengan menambahkan kamar pertama ke sistem Crystal Hotel</p>
                        <a href="{{ route('admin.kamar.create') }}" class="btn btn-luxury">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Kamar Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Add animation to table rows
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('.table-luxury tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';

                setTimeout(() => {
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, index * 100);
            });
        });

        // Enhanced hover effects for table
        const table = document.querySelector('.table-luxury');
        if (table) {
            table.addEventListener('mouseover', function(e) {
                if (e.target.tagName === 'TD') {
                    const row = e.target.parentElement;
                    row.style.transform = 'translateY(-2px)';
                    row.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.05)';
                }
            });

            table.addEventListener('mouseout', function(e) {
                if (e.target.tagName === 'TD') {
                    const row = e.target.parentElement;
                    row.style.transform = 'translateY(0)';
                    row.style.boxShadow = 'none';
                }
            });
        }
    </script>
</body>
</html>
