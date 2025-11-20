<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User - Admin Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .bg-primary { background-color: #1e40af !important; }
        .btn-primary { background-color: #1e40af; border-color: #1e40af; }
        .btn-primary:hover { background-color: #1e3a8a; border-color: #1e3a8a; }
        .card-header { background-color: #1e40af; color: white; }
        .info-box { border-left: 4px solid #1e40af; }
        .badge-admin { background-color: #dc2626; }
        .badge-owner { background-color: #d97706; }
        .badge-user { background-color: #1e40af; }
        .profile-circle {
            width: 180px;
            height: 180px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
        }
        .stats-card { border-top: 4px solid #1e40af; }
    </style>
</head>
<body class="bg-light">
    <!-- Header -->
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hotel me-2"></i>
                Admin Panel
            </a>
            <div class="d-flex">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-users"></i> Users
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Manajemen User</a></li>
                        <li class="breadcrumb-item active">Detail User</li>
                    </ol>
                </nav>

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0 text-primary">
                        <i class="fas fa-user-circle me-2"></i>Detail User
                    </h2>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Main User Card -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header py-3">
                        <h4 class="mb-0"><i class="fas fa-id-card me-2"></i>Informasi User</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <!-- Profile Picture -->
                            <div class="col-md-4 text-center">
                                <div class="mb-4">
                                    @if($user->foto_profil)
                                        <img src="{{ Storage::url($user->foto_profil) }}" alt="Foto Profil"
                                             class="img-fluid rounded-circle shadow border"
                                             style="width: 180px; height: 180px; object-fit: cover;">
                                    @else
                                        <div class="profile-circle rounded-circle d-inline-flex align-items-center justify-content-center shadow">
                                            <i class="fas fa-user text-white" style="font-size: 4rem;"></i>
                                        </div>
                                    @endif
                                </div>
                                <h5 class="text-primary">{{ $user->name }}</h5>
                                <span class="badge badge-{{ $user->role == 'admin' ? 'admin' : ($user->role == 'owner' ? 'owner' : 'user') }} px-3 py-2">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </div>

                            <!-- User Details -->
                            <div class="col-md-8">
                                <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <td class="fw-bold text-primary" width="35%">Nama Lengkap</td>
                                                <td>{{ $user->name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-primary">Alamat Email</td>
                                                <td>
                                                    <i class="fas fa-envelope text-muted me-2"></i>
                                                    {{ $user->email }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-primary">No. Telepon</td>
                                                <td>
                                                    <i class="fas fa-phone text-muted me-2"></i>
                                                    {{ $user->no_telp ?? '- Belum diatur -' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-primary">Status Akun</td>
                                                <td>
                                                    <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }} px-3 py-2">
                                                        <i class="fas fa-{{ $user->is_active ? 'check-circle' : 'times-circle' }} me-1"></i>
                                                        {{ $user->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-primary">Tanggal Bergabung</td>
                                                <td>
                                                    <i class="fas fa-calendar text-muted me-2"></i>
                                                    {{ $user->created_at->format('d F Y H:i') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-primary">Terakhir Diupdate</td>
                                                <td>
                                                    <i class="fas fa-clock text-muted me-2"></i>
                                                    {{ $user->updated_at->format('d F Y H:i') }}
                                                </td>
                                            </tr>

                                            @if($user->role == 'owner' && $user->hotel_name)
                                            <tr>
                                                <td colspan="2" class="pt-3">
                                                    <h6 class="text-primary mb-3"><i class="fas fa-hotel me-2"></i>Informasi Hotel</h6>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-primary">Nama Hotel</td>
                                                <td>{{ $user->hotel_name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold text-primary">Alamat Hotel</td>
                                                <td>{{ $user->hotel_address }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer with Actions -->
                    <div class="card-footer bg-transparent border-top-0 pt-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning px-4">
                                    <i class="fas fa-edit me-1"></i> Edit User
                                </a>
                                <a href="mailto:{{ $user->email }}" class="btn btn-info px-4">
                                    <i class="fas fa-envelope me-1"></i> Kirim Email
                                </a>
                            </div>

                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger px-4"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                                    <i class="fas fa-trash me-1"></i> Hapus User
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Quick Stats -->
                <div class="card shadow-sm border-0 stats-card mb-4">
                    <div class="card-header py-3">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistik Cepat</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-box bg-light rounded p-3 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded p-2 me-3">
                                    <i class="fas fa-user-check text-white"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Status Akun</div>
                                    <div class="fw-bold text-primary">{{ $user->is_active ? 'AKTIF' : 'NONAKTIF' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="info-box bg-light rounded p-3 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded p-2 me-3">
                                    <i class="fas fa-user-tag text-white"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Role User</div>
                                    <div class="fw-bold text-primary text-capitalize">{{ $user->role }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="info-box bg-light rounded p-3 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-info rounded p-2 me-3">
                                    <i class="fas fa-calendar-alt text-white"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Bergabung Sejak</div>
                                    <div class="fw-bold text-primary">{{ $user->created_at->format('M Y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow-sm border-0">
                    <div class="card-header py-3">
                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
                    </div>
                    <div class="card-body">
                        @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="mb-3">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-{{ $user->is_active ? 'warning' : 'success' }} w-100 py-2 mb-2">
                                <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }} me-1"></i>
                                {{ $user->is_active ? 'Nonaktifkan User' : 'Aktifkan User' }}
                            </button>
                        </form>
                        @endif

                        <a href="{{ route('admin.users.edit', $user->id) }}?tab=password" class="btn btn-outline-primary w-100 py-2 mb-2">
                            <i class="fas fa-key me-1"></i> Reset Password
                        </a>

                        <a href="tel:{{ $user->no_telp }}" class="btn btn-outline-info w-100 py-2 mb-2"
                           {{ !$user->no_telp ? 'disabled' : '' }}>
                            <i class="fas fa-phone me-1"></i> Telepon User
                        </a>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                User ID: {{ $user->id }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sweet confirmation for delete
        function confirmDelete() {
            return confirm('Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.');
        }
    </script>
</body>
</html>
