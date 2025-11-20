<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kota - Bookingwe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f5f7;
            margin: 0;
            display: flex;
        }
        .sidebar {
            width: 240px;
            height: 100vh;
            background: #1e293b;
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 0;
        }
        .sidebar .brand {
            font-size: 1.3rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
        }
        .sidebar a {
            color: #e2e8f0;
            text-decoration: none;
            padding: 12px 25px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #334155;
            color: #fff;
            border-left: 4px solid #3b82f6;
        }
        .main-content {
            margin-left: 240px;
            padding: 30px;
            flex-grow: 1;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }
        .hotel-img {
            height: 120px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">🏨 Bookingwe</div>
        <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a href="{{ route('admin.hotel.index') }}"><i class="bi bi-building me-2"></i>Kelola Hotel</a>
        <a href="{{ route('admin.kamar.index') }}"><i class="bi bi-door-open me-2"></i>Kelola Kamar</a>
        <a href="{{ route('admin.kota.index') }}" class="active"><i class="bi bi-geo-alt me-2"></i>Kelola Kota</a>
        <a href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2"></i>Kelola User</a>
        <hr class="text-secondary mx-3">
        <form action="{{ route('logout') }}" method="POST" class="px-3 mt-auto">
            @csrf
            <button class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
        </form>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4>🏙️ Detail Kota</h4>
                <p class="text-muted mb-0">Informasi lengkap tentang {{ $kota->nama_kota }}</p>
            </div>
            <a href="{{ route('admin.kota.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Kota</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Nama Kota</strong></td>
                                <td>{{ $kota->nama_kota }}</td>
                            </tr>
                            <tr>
                                <td><strong>Provinsi</strong></td>
                                <td>{{ $kota->provinsi }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Hotel</strong></td>
                                <td>
                                    <span class="badge bg-primary">{{ $kota->hotels->count() }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat</strong></td>
                                <td>{{ $kota->created_at->format('d F Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Diupdate</strong></td>
                                <td>{{ $kota->updated_at->format('d F Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Aksi</h5>
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.kota.edit', $kota->id) }}" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Edit Kota
                            </a>
                            <form action="{{ route('admin.kota.destroy', $kota->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kota {{ $kota->nama_kota }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-trash"></i> Hapus Kota
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($kota->hotels->count() > 0)
        <div class="card mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Hotel di {{ $kota->nama_kota }}</h5>
                    <span class="badge bg-primary">{{ $kota->hotels->count() }} Hotel</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Hotel</th>
                                <th>Alamat</th>
                                <th>Harga</th>
                                <th>Rating</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kota->hotels as $hotel)
                            <tr>
                                <td>
                                    @if($hotel->gambar)
                                        <img src="{{ asset('storage/'.$hotel->gambar) }}" alt="{{ $hotel->nama_hotel }}" class="hotel-img">
                                    @else
                                        <div class="hotel-img bg-light d-flex align-items-center justify-content-center">
                                            <i class="bi bi-building text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $hotel->nama_hotel }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($hotel->alamat, 50) }}</small>
                                </td>
                                <td>
                                    <strong>Rp {{ number_format($hotel->harga_per_malam, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if($hotel->rating)
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-star-fill"></i> {{ $hotel->rating }}/5
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">Belum ada rating</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.hotel.edit', $hotel->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="card mt-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-building display-4 text-muted"></i>
                <h5 class="text-muted mt-3">Belum ada hotel di {{ $kota->nama_kota }}</h5>
                <p class="text-muted">Tambahkan hotel pertama di kota ini</p>
                <a href="{{ route('admin.hotel.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Hotel
                </a>
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
