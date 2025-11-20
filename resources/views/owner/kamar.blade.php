<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kamar - Owner Dashboard | Crystal Hotel</title>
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
            transform: translateY(-8px);
            box-shadow:
                0 25px 60px rgba(15, 26, 48, 0.12),
                0 8px 20px rgba(15, 26, 48, 0.06);
            border-color: var(--accent-blue);
        }

        /* Header Section */
        .page-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            border-radius: 25px;
            position: relative;
            overflow: hidden;
            border: none;
            margin-bottom: 30px;
        }

        .page-header::before {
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

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--white);
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Action Bar */
        .action-bar {
            background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .search-box {
            position: relative;
            max-width: 400px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px 12px 20px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 12px;
            font-size: 14px;
            background: var(--white);
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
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

        .btn-luxury-sm {
            padding: 8px 16px;
            font-size: 14px;
        }

        .btn-warning-luxury {
            background: linear-gradient(135deg, #d97706, #b45309);
            box-shadow: 0 4px 15px rgba(217, 119, 6, 0.3);
        }

        .btn-danger-luxury {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }

        /* Table Styles */
        .table-luxury {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .table-luxury thead th {
            background: linear-gradient(135deg, var(--light-gray), #f1f5f9);
            color: var(--primary-blue);
            font-weight: 600;
            padding: 20px;
            border-bottom: 2px solid rgba(59, 130, 246, 0.1);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-luxury tbody td {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(226, 232, 240, 0.5);
            color: var(--text-dark);
            vertical-align: middle;
        }

        .table-luxury tbody tr {
            transition: all 0.3s ease;
        }

        .table-luxury tbody tr:hover {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.03), rgba(59, 130, 246, 0.01));
            transform: translateX(5px);
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-available {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border: 1px solid rgba(5, 150, 105, 0.2);
        }

        .status-occupied {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border: 1px solid rgba(220, 38, 38, 0.2);
        }

        .status-maintenance {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #92400e;
            border: 1px solid rgba(217, 119, 6, 0.2);
        }

        /* Price Styling */
        .price {
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 15px;
        }

        /* Hotel Room Name */
        .hotel-room-name {
            font-weight: 800;
            font-size: 16px;
            color: var(--primary-blue);
            background: linear-gradient(135deg, var(--light-blue), rgba(59, 130, 246, 0.1));
            padding: 8px 12px;
            border-radius: 8px;
            display: inline-block;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        /* Room Image */
        .room-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid rgba(59, 130, 246, 0.2);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .empty-state h4 {
            color: var(--text-dark);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .empty-state p {
            color: var(--text-light);
            margin-bottom: 30px;
        }

        /* Modal Luxury */
        .modal-luxury .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 25px 60px rgba(15, 26, 48, 0.15);
            background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
        }

        .modal-luxury .modal-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px 20px 0 0;
            padding: 25px;
        }

        .modal-luxury .modal-header h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--white);
        }

        .modal-luxury .modal-body {
            padding: 30px;
        }

        .modal-luxury .modal-footer {
            border-top: 1px solid rgba(226, 232, 240, 0.8);
            padding: 20px 30px;
            border-radius: 0 0 20px 20px;
        }

        /* Form Controls Luxury */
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

        /* File Upload Custom */
        .file-upload-luxury {
            border: 2px dashed rgba(59, 130, 246, 0.3);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            background: rgba(59, 130, 246, 0.05);
            cursor: pointer;
        }

        .file-upload-luxury:hover {
            border-color: var(--accent-blue);
            background: rgba(59, 130, 246, 0.1);
        }

        .file-upload-luxury i {
            font-size: 2rem;
            color: var(--accent-blue);
            margin-bottom: 10px;
        }

        /* Debug Info */
        .debug-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 12px;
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
            <a href="/owner/dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="/owner/kamar" class="active">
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
        <!-- Cek jika hotel belum dibuat -->
        @if(!isset($hotel))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Perhatian:</strong> Anda harus membuat hotel terlebih dahulu sebelum dapat menambah kamar.
            <a href="{{ route('owner.profile-hotel') }}" class="alert-link">Buat Hotel Sekarang</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Page Header -->
        <div class="luxury-card page-header">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-6 fw-bold mb-3">Manajemen Kamar</h1>
                        <p class="text-light mb-0 fs-5">Kelola semua data kamar hotel dengan mudah dan efisien</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <i class="bi bi-door-open display-1 text-white opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="luxury-card action-bar">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Cari kamar berdasarkan nama, nomor, atau tipe..." onkeyup="searchRooms()"
                               {{ !isset($hotel) ? 'disabled' : '' }}>
                        <i class="bi bi-search search-icon"></i>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-luxury" data-bs-toggle="modal" data-bs-target="#addRoomModal"
                            {{ !isset($hotel) ? 'disabled' : '' }}>
                        <i class="bi bi-plus-circle me-2"></i>Tambah Kamar Baru
                    </button>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Rooms Table -->
        <div class="luxury-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-luxury table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama Kamar</th>
                                <th>Tipe Kamar</th>
                                <th>Harga/Malam</th>
                                <th>Kapasitas</th>
                                <th>Status</th>
                                <th>Fasilitas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="roomsTableBody">
                            @forelse($rooms as $index => $room)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <img src="{{ $room->gambar ? asset('storage/' . $room->gambar) : 'https://via.placeholder.com/80x60/64748b/ffffff?text=No+Image' }}"
                                         alt="{{ $room->nama_kamar }}" class="room-image">
                                </td>
                                <td>
                                    <span class="hotel-room-name">{{ $room->nama_kamar }}</span>
                                </td>
                                <td>
                                    @if(strtolower($room->tipe_kamar) == 'suite')
                                        <span class="badge bg-warning">Suite Room</span>
                                    @elseif(strtolower($room->tipe_kamar) == 'deluxe')
                                        <span class="badge bg-info">Deluxe Room</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $room->tipe_kamar }}</span>
                                    @endif
                                </td>
                                <td class="price">Rp {{ number_format($room->harga_per_malam, 0, ',', '.') }}</td>
                                <td><strong>{{ $room->kapasitas }} Orang</strong></td>
                                <td>
                                    @if($room->status == 'tersedia')
                                        <span class="status-badge status-available">Tersedia</span>
                                    @elseif($room->status == 'tidak_tersedia')
                                        <span class="status-badge status-occupied">Tidak Tersedia</span>
                                    @else
                                        <span class="status-badge status-maintenance">Maintenance</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ Str::limit($room->fasilitas ?: 'Tidak ada fasilitas', 50) }}</small>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-luxury btn-warning-luxury btn-luxury-sm" onclick="editRoom({{ $room->id }})">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </button>
                                        <form action="{{ route('owner.kamar.delete', $room->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-luxury btn-danger-luxury btn-luxury-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kamar ini?')">
                                                <i class="bi bi-trash me-1"></i>Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <i class="bi bi-door-closed"></i>
                                        <h4>Belum ada data kamar</h4>
                                        <p>Mulai dengan menambahkan kamar pertama Anda</p>
                                        @if(!isset($hotel))
                                        <a href="{{ route('owner.profile-hotel') }}" class="btn btn-luxury">
                                            <i class="bi bi-plus-circle me-2"></i>Buat Hotel Terlebih Dahulu
                                        </a>
                                        @else
                                        <button class="btn btn-luxury" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                                            <i class="bi bi-plus-circle me-2"></i>Tambah Kamar Pertama
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Room Modal -->
    <div class="modal fade modal-luxury" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRoomModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Kamar Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('owner.kamar.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Tambahkan hidden input untuk hotel_id -->
                    @if(isset($hotel))
                    <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">
                    @endif

                    <div class="modal-body">
                        @if(!isset($hotel))
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Hotel tidak ditemukan. Silahkan buat profile hotel terlebih dahulu.
                        </div>
                        @endif

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Kamar</label>
                                <input type="text" class="form-control form-control-luxury" name="nama_kamar"
                                       value="{{ old('nama_kamar') }}" placeholder="Contoh: Suite Room 101" required
                                       {{ !isset($hotel) ? 'disabled' : '' }}>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kapasitas</label>
                                <input type="number" class="form-control form-control-luxury" name="kapasitas"
                                       value="{{ old('kapasitas') }}" placeholder="Contoh: 2" required min="1"
                                       {{ !isset($hotel) ? 'disabled' : '' }}>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tipe Kamar</label>
                                <input type="text" class="form-control form-control-luxury" name="tipe_kamar"
                                       value="{{ old('tipe_kamar') }}" placeholder="Contoh: Deluxe, Suite, Standard" required
                                       {{ !isset($hotel) ? 'disabled' : '' }}>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Harga per Malam</label>
                                <input type="number" class="form-control form-control-luxury" name="harga_per_malam"
                                       value="{{ old('harga_per_malam') }}" placeholder="Contoh: 300000" required
                                       {{ !isset($hotel) ? 'disabled' : '' }}>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Status Kamar</label>
                                <select class="form-control form-control-luxury" name="status" required
                                        {{ !isset($hotel) ? 'disabled' : '' }}>
                                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="tidak_tersedia" {{ old('status') == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                                    <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi Kamar</label>
                            <textarea class="form-control form-control-luxury" name="deskripsi" rows="3"
                                      placeholder="Deskripsi singkat tentang kamar..."
                                      {{ !isset($hotel) ? 'disabled' : '' }}>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Foto Kamar</label>
                            <div class="file-upload-luxury" onclick="document.getElementById('gambar').click()"
                                 style="{{ !isset($hotel) ? 'opacity: 0.6; pointer-events: none;' : '' }}">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <p class="mb-2 fw-semibold">Klik untuk mengunggah foto</p>
                                <small class="text-muted">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
                                <input type="file" id="gambar" name="gambar" accept="image/*" style="display: none;" onchange="previewImage(this)"
                                       {{ !isset($hotel) ? 'disabled' : '' }}>
                            </div>
                            <div id="imagePreview" class="mt-2 text-center" style="display: none;">
                                <img id="preview" class="img-thumbnail" style="max-height: 200px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fasilitas</label>
                            <textarea class="form-control form-control-luxury" name="fasilitas" rows="4"
                                      placeholder="Masukkan fasilitas kamar..."
                                      {{ !isset($hotel) ? 'disabled' : '' }}>{{ old('fasilitas') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-luxury" {{ !isset($hotel) ? 'disabled' : '' }}>
                            <i class="bi bi-check-circle me-2"></i>Simpan Kamar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Room Modal -->
    <div class="modal fade modal-luxury" id="editRoomModal" tabindex="-1" aria-labelledby="editRoomModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRoomModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Kamar
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editRoomForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_room_id" name="room_id">

                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Kamar</label>
                                <input type="text" class="form-control form-control-luxury" id="edit_nama_kamar" name="nama_kamar" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kapasitas</label>
                                <input type="number" class="form-control form-control-luxury" id="edit_kapasitas" name="kapasitas" required min="1">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tipe Kamar</label>
                                <input type="text" class="form-control form-control-luxury" id="edit_tipe_kamar" name="tipe_kamar" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Harga per Malam</label>
                                <input type="number" class="form-control form-control-luxury" id="edit_harga_per_malam" name="harga_per_malam" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Status Kamar</label>
                                <select class="form-control form-control-luxury" id="edit_status" name="status" required>
                                    <option value="tersedia">Tersedia</option>
                                    <option value="tidak_tersedia">Tidak Tersedia</option>
                                    <option value="maintenance">Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi Kamar</label>
                            <textarea class="form-control form-control-luxury" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>

                        <div id="currentImage"></div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Foto Kamar Baru (Opsional)</label>
                            <div class="file-upload-luxury" onclick="document.getElementById('edit_gambar').click()">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <p class="mb-2 fw-semibold">Klik untuk mengunggah foto baru</p>
                                <small class="text-muted">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
                                <input type="file" id="edit_gambar" name="gambar" accept="image/*" style="display: none;" onchange="previewEditImage(this)">
                            </div>
                            <div id="editImagePreview" class="mt-2 text-center" style="display: none;">
                                <img id="editPreview" class="img-thumbnail" style="max-height: 200px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fasilitas</label>
                            <textarea class="form-control form-control-luxury" id="edit_fasilitas" name="fasilitas" rows="4"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-luxury">
                            <i class="bi bi-check-circle me-2"></i>Update Kamar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/room-management.js') }}"></script>
</body>
</html>
