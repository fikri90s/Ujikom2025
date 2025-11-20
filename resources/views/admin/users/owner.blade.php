<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Owner - Admin Dashboard | Crystal Hotel</title>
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

        .btn-success-luxury {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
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

        .status-active {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border: 1px solid rgba(5, 150, 105, 0.2);
        }

        .status-inactive {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border: 1px solid rgba(220, 38, 38, 0.2);
        }

        /* Hotel Image */
        .hotel-image {
            width: 60px;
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
            .action-buttons {
                flex-direction: column;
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
            <a href="/admin/dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="/admin/hotel">
                <i class="bi bi-building"></i>
                <span>Kelola Hotel</span>
            </a>
            <a href="/admin/kamar">
                <i class="bi bi-door-open"></i>
                <span>Kelola Kamar</span>
            </a>
            <a href="/admin/owners" class="active">
                <i class="bi bi-person-badge"></i>
                <span>Kelola Owner</span>
            </a>
            <a href="/admin/users">
                <i class="bi bi-people"></i>
                <span>Kelola User</span>
            </a>
            <a href="/admin/kota">
                <i class="bi bi-geo-alt"></i>
                <span>Kelola Kota</span>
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
        <!-- Page Header -->
        <div class="luxury-card page-header">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-6 fw-bold mb-3">Kelola Owner</h1>
                        <p class="text-light mb-0 fs-5">Kelola semua data owner hotel beserta hotel mereka</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <i class="bi bi-person-badge display-1 text-white opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="luxury-card action-bar">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Cari owner berdasarkan nama, email, atau hotel...">
                        <i class="bi bi-search search-icon"></i>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('admin.owners.create') }}" class="btn btn-luxury">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Owner Baru
                    </a>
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

        <!-- Owners Table -->
        <div class="luxury-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-luxury table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Foto Hotel</th>
                                <th>Nama Owner</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Nama Hotel</th>
                                <th>Alamat Hotel</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="ownersTableBody">
                            @forelse($owners as $owner)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ $owner->hotel && $owner->hotel->foto ? asset('storage/' . $owner->hotel->foto) : 'https://via.placeholder.com/60x60/64748b/ffffff?text=No+Image' }}"
                                         alt="{{ $owner->hotel->nama_hotel ?? 'Hotel' }}" class="hotel-image">
                                </td>
                                <td>
                                    <strong>{{ $owner->name }}</strong>
                                </td>
                                <td>{{ $owner->email }}</td>
                                <td>{{ $owner->phone ?? '-' }}</td>
                                <td>
                                    <span class="fw-semibold">{{ $owner->hotel->nama_hotel ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $owner->hotel->alamat ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    @if($owner->is_active)
                                        <span class="status-badge status-active">Aktif</span>
                                    @else
                                        <span class="status-badge status-inactive">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.owners.show', $owner->id) }}" class="btn btn-luxury btn-luxury-sm" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.owners.edit', $owner->id) }}" class="btn btn-luxury btn-warning-luxury btn-luxury-sm" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.owners.toggle-status', $owner->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-luxury btn-secondary btn-luxury-sm" title="{{ $owner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="bi bi-power"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.owners.destroy', $owner->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-luxury btn-danger-luxury btn-luxury-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus owner {{ $owner->name }}? Hotel yang terkait juga akan dihapus.')"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-person-x display-4 text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada data owner</p>
                                    <a href="{{ route('admin.owners.create') }}" class="btn btn-luxury">
                                        <i class="bi bi-plus-circle me-2"></i>Tambah Owner Pertama
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Info Stats -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="luxury-card text-center p-4">
                    <i class="bi bi-people display-4 text-primary mb-3"></i>
                    <h3 class="fw-bold">{{ $owners->count() }}</h3>
                    <p class="text-muted mb-0">Total Owner</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="luxury-card text-center p-4">
                    <i class="bi bi-check-circle display-4 text-success mb-3"></i>
                    <h3 class="fw-bold">{{ $owners->where('is_active', true)->count() }}</h3>
                    <p class="text-muted mb-0">Owner Aktif</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="luxury-card text-center p-4">
                    <i class="bi bi-x-circle display-4 text-danger mb-3"></i>
                    <h3 class="fw-bold">{{ $owners->where('is_active', false)->count() }}</h3>
                    <p class="text-muted mb-0">Owner Nonaktif</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="luxury-card text-center p-4">
                    <i class="bi bi-building display-4 text-warning mb-3"></i>
                    <h3 class="fw-bold">{{ $owners->where('hotel', '!=', null)->count() }}</h3>
                    <p class="text-muted mb-0">Hotel Terdaftar</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Fungsi untuk mencari owner
        function searchOwners() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('ownersTableBody');
            const rows = table.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;

                for (let j = 0; j < cells.length; j++) {
                    const cell = cells[j];
                    if (cell.textContent.toLowerCase().includes(filter)) {
                        found = true;
                        break;
                    }
                }

                rows[i].style.display = found ? '' : 'none';
            }
        }

        // Event listener untuk pencarian
        document.getElementById('searchInput').addEventListener('input', searchOwners);

        // Auto close alert setelah 5 detik
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });

        // Konfirmasi sebelum nonaktifkan/aktifkan
        document.querySelectorAll('form[action*="toggle-status"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('button');
                const ownerName = this.closest('tr').querySelector('td:nth-child(3) strong').textContent;
                const isActive = this.closest('tr').querySelector('.status-badge').classList.contains('status-active');

                if (isActive) {
                    if (!confirm(`Nonaktifkan owner ${ownerName}?`)) {
                        e.preventDefault();
                    }
                } else {
                    if (!confirm(`Aktifkan owner ${ownerName}?`)) {
                        e.preventDefault();
                    }
                }
            });
        });
    </script>
</body>
</html>
