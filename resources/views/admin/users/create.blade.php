<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Crystal Hotel</title>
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
            padding: 10px 26px;
            font-weight: 600;
            transition: all 0.4s ease;
        }

        .btn-outline-luxury:hover {
            background: var(--accent-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        }

        /* Form Styles */
        .form-control-luxury {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: var(--white);
        }

        .form-control-luxury:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: var(--white);
        }

        .form-label-luxury {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .required-star {
            color: #ef4444;
            margin-left: 4px;
        }

        /* Hotel Fields Styling */
        #hotelFields {
            transition: all 0.5s ease;
            border: 2px dashed var(--accent-blue) !important;
            background: var(--light-blue) !important;
        }

        #hotelFields.show {
            display: block !important;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Image Upload Styles */
        .image-upload-container {
            border: 2px dashed #e2e8f0;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            background: var(--light-gray);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .image-upload-container:hover {
            border-color: var(--accent-blue);
            background: var(--light-blue);
        }

        .image-upload-container.has-image {
            border-style: solid;
            border-color: var(--accent-blue);
            background: var(--white);
            padding: 20px;
        }

        .upload-icon {
            font-size: 3rem;
            color: var(--accent-blue);
            margin-bottom: 15px;
            opacity: 0.7;
        }

        .image-preview {
            max-width: 100%;
            max-height: 200px;
            border-radius: 12px;
            display: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .upload-text {
            color: var(--text-light);
            margin-bottom: 10px;
        }

        .upload-hint {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        .remove-image {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
        }

        .remove-image:hover {
            background: #ef4444;
        }

        /* Gallery Upload Styles */
        .gallery-upload-container {
            border: 2px dashed #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            background: var(--light-gray);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            max-width: 100%;
        }

        .gallery-item {
            aspect-ratio: 1;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            background: var(--white);
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .gallery-item.add-more {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--accent-blue);
            border-style: dashed;
        }

        .gallery-item.add-more:hover {
            border-color: var(--accent-blue);
            background: var(--light-blue);
        }

        .gallery-item.add-more i {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .gallery-item.add-more span {
            font-size: 0.8rem;
            font-weight: 500;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-item .remove-gallery {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .gallery-item .remove-gallery:hover {
            background: #ef4444;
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
            <a href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.kamar.index') }}">
                <i class="bi bi-door-open"></i>
                <span>Kelola Kamar</span>
            </a>
            <a href="{{ route('admin.kota.index') }}">
                <i class="bi bi-geo-alt"></i>
                <span>Kelola Kota</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="active">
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
                <h1 class="page-title">Tambah User Baru</h1>
                <p class="page-subtitle">Tambahkan user baru ke sistem Crystal Hotel</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-luxury">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar
            </a>
        </div>

        <!-- Form Card -->
        <div class="luxury-card">
            <div class="card-body p-5">
                <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- Foto Profil -->
                        <div class="col-12 mb-4">
                            <label class="form-label-luxury">Foto Profil</label>
                            <div class="image-upload-container" id="imageUploadContainer">
                                <button type="button" class="remove-image" id="removeImage">
                                    <i class="bi bi-x"></i>
                                </button>

                                <div class="upload-content" id="uploadContent">
                                    <i class="bi bi-cloud-upload upload-icon"></i>
                                    <h5 class="upload-text">Upload Foto Profil</h5>
                                    <p class="upload-hint mb-3">Drag & drop atau klik untuk memilih file</p>
                                    <button type="button" class="btn btn-luxury btn-sm">
                                        <i class="bi bi-folder2-open me-2"></i>Pilih File
                                    </button>
                                </div>

                                <img id="imagePreview" src="#" alt="Preview foto profil" class="image-preview">

                                <input type="file" class="d-none" id="foto" name="foto"
                                       accept="image/*">
                            </div>

                            @error('foto')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Format: Semua format gambar. Maksimal ukuran file: 2MB
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Nama Lengkap -->
                        <div class="col-md-6 mb-4">
                            <label for="name" class="form-label-luxury">
                                Nama Lengkap <span class="required-star">*</span>
                            </label>
                            <input type="text" class="form-control form-control-luxury @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}"
                                   placeholder="Masukkan nama lengkap" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-4">
                            <label for="email" class="form-label-luxury">
                                Email <span class="required-star">*</span>
                            </label>
                            <input type="email" class="form-control form-control-luxury @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email') }}"
                                   placeholder="contoh: user@crystalhotel.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Password -->
                        <div class="col-md-6 mb-4">
                            <label for="password" class="form-label-luxury">
                                Password <span class="required-star">*</span>
                            </label>
                            <input type="password" class="form-control form-control-luxury @error('password') is-invalid @enderror"
                                   id="password" name="password"
                                   placeholder="Minimal 8 karakter" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="col-md-6 mb-4">
                            <label for="password_confirmation" class="form-label-luxury">
                                Konfirmasi Password <span class="required-star">*</span>
                            </label>
                            <input type="password" class="form-control form-control-luxury"
                                   id="password_confirmation" name="password_confirmation"
                                   placeholder="Ketik ulang password" required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Role -->
                        <div class="col-md-6 mb-4">
                            <label for="role" class="form-label-luxury">
                                Role <span class="required-star">*</span>
                            </label>
                            <select class="form-control form-control-luxury @error('role') is-invalid @enderror"
                                    id="role" name="role" required onchange="showHotelFields()">
                                <option value="">Pilih Role</option>
                                <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Owner Hotel</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin Sistem</option>
                                <option value="cashier" {{ old('role') == 'cashier' ? 'selected' : '' }}>Kasir</option>
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User Biasa</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- No. Telepon -->
                        <div class="col-md-6 mb-4">
                            <label for="no_telp" class="form-label-luxury">No. Telepon</label>
                            <input type="text" class="form-control form-control-luxury @error('no_telp') is-invalid @enderror"
                                   id="no_telp" name="no_telp" value="{{ old('no_telp') }}"
                                   placeholder="Contoh: 081234567890">
                            @error('no_telp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Hotel Selection untuk Cashier -->
                    <div id="cashierFields" style="display: none; background: #f0f9ff; padding: 25px; border-radius: 15px; border: 2px solid #0ea5e9; margin-bottom: 20px;">
                        <h5 class="text-info mb-3"><i class="bi bi-person-badge me-2"></i>Pilih Hotel untuk Kasir</h5>
                        <p class="text-muted mb-4">Kasir akan ditugaskan untuk mengelola hotel yang dipilih</p>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="hotel_id" class="form-label-luxury">
                                    Hotel <span class="required-star">*</span>
                                </label>
                                <select class="form-control form-control-luxury @error('hotel_id') is-invalid @enderror"
                                        id="hotel_id" name="hotel_id">
                                    <option value="">Pilih Hotel</option>
                                    @if(isset($hotels) && $hotels->count() > 0)
                                        @foreach($hotels as $hotel)
                                            <option value="{{ $hotel->id }}" {{ old('hotel_id') == $hotel->id ? 'selected' : '' }}>
                                                {{ $hotel->nama_hotel }} - {{ $hotel->kota->nama_kota ?? 'Kota' }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled>Belum ada hotel tersedia</option>
                                    @endif
                                </select>
                                @error('hotel_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Hotel Info untuk Owner -->
                    <div id="hotelFields" style="display: none; background: #e6f0ff; padding: 25px; border-radius: 15px; border: 2px solid #3b82f6; margin-bottom: 20px;">
                        <h5 class="text-primary mb-3"><i class="bi bi-building me-2"></i>Informasi Hotel Owner</h5>
                        <p class="text-muted mb-4">Hotel akan otomatis dibuat untuk owner ini</p>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_hotel" class="form-label-luxury">
                                    Nama Hotel <span class="required-star">*</span>
                                </label>
                                <input type="text" class="form-control form-control-luxury @error('nama_hotel') is-invalid @enderror"
                                       id="nama_hotel" name="nama_hotel" value="{{ old('nama_hotel') }}"
                                       placeholder="Contoh: Grand Crystal Hotel">
                                @error('nama_hotel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kota_id" class="form-label-luxury">
                                    Kota Hotel <span class="required-star">*</span>
                                </label>
                                <select class="form-control form-control-luxury @error('kota_id') is-invalid @enderror"
                                        id="kota_id" name="kota_id">
                                    <option value="">Pilih Kota</option>
                                    @if(isset($kotas) && $kotas->count() > 0)
                                        @foreach($kotas as $kota)
                                            <option value="{{ $kota->id }}" {{ old('kota_id') == $kota->id ? 'selected' : '' }}>
                                                {{ $kota->nama_kota }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled>Belum ada kota tersedia</option>
                                    @endif
                                </select>
                                @error('kota_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="alamat_hotel" class="form-label-luxury">
                                    Alamat Lengkap Hotel <span class="required-star">*</span>
                                </label>
                                <textarea class="form-control form-control-luxury @error('alamat_hotel') is-invalid @enderror"
                                          id="alamat_hotel" name="alamat_hotel" rows="2"
                                          placeholder="Contoh: Jl. Sudirman No. 123, Jakarta Pusat 10110">{{ old('alamat_hotel') }}</textarea>
                                @error('alamat_hotel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="deskripsi_hotel" class="form-label-luxury">
                                    Deskripsi Hotel <span class="required-star">*</span>
                                </label>
                                <textarea class="form-control form-control-luxury @error('deskripsi_hotel') is-invalid @enderror"
                                          id="deskripsi_hotel" name="deskripsi_hotel" rows="3"
                                          placeholder="Deskripsikan hotel Anda, fasilitas utama, dan keunggulan yang ditawarkan...">{{ old('deskripsi_hotel') }}</textarea>
                                @error('deskripsi_hotel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label-luxury">
                                    Fasilitas Hotel <span class="required-star">*</span>
                                </label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="WiFi Gratis" id="wifi">
                                            <label class="form-check-label" for="wifi">WiFi Gratis</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Kolam Renang" id="pool">
                                            <label class="form-check-label" for="pool">Kolam Renang</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Spa & Wellness" id="spa">
                                            <label class="form-check-label" for="spa">Spa & Wellness</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Restaurant" id="restaurant">
                                            <label class="form-check-label" for="restaurant">Restaurant</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Fitness Center" id="gym">
                                            <label class="form-check-label" for="gym">Fitness Center</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Parking Area" id="parking">
                                            <label class="form-check-label" for="parking">Parking Area</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Room Service" id="roomservice">
                                            <label class="form-check-label" for="roomservice">Room Service</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="AC" id="ac">
                                            <label class="form-check-label" for="ac">AC</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Laundry Service" id="laundry">
                                            <label class="form-check-label" for="laundry">Laundry Service</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Meeting Room" id="meeting">
                                            <label class="form-check-label" for="meeting">Meeting Room</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="Bar & Lounge" id="bar">
                                            <label class="form-check-label" for="bar">Bar & Lounge</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="fasilitas_hotel[]" value="24/7 Front Desk" id="frontdesk">
                                            <label class="form-check-label" for="frontdesk">24/7 Front Desk</label>
                                        </div>
                                    </div>
                                </div>
                                @error('fasilitas_hotel')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label-luxury">Foto Utama Hotel</label>
                                <div class="image-upload-container" id="hotelImageUploadContainer">
                                    <button type="button" class="remove-image" id="removeHotelImage">
                                        <i class="bi bi-x"></i>
                                    </button>

                                    <div class="upload-content" id="hotelUploadContent">
                                        <i class="bi bi-image upload-icon"></i>
                                        <h6 class="upload-text">Upload Foto Utama Hotel</h6>
                                        <p class="upload-hint mb-3">Drag & drop atau klik untuk memilih file</p>
                                        <button type="button" class="btn btn-luxury btn-sm">
                                            <i class="bi bi-folder2-open me-2"></i>Pilih File
                                        </button>
                                    </div>

                                    <img id="hotelImagePreview" src="#" alt="Preview foto hotel" class="image-preview">

                                    <input type="file" class="d-none" id="gambar_hotel" name="gambar_hotel"
                                           accept="image/*">
                                </div>

                                @error('gambar_hotel')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-muted mt-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Format: Semua format gambar. Maksimal ukuran file: 2MB
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label-luxury">Galeri Hotel (Maksimal 5 foto)</label>
                                <div class="gallery-upload-container">
                                    <div class="gallery-grid" id="galleryGrid">
                                        <div class="gallery-item add-more" id="addGalleryItem">
                                            <i class="bi bi-plus-circle"></i>
                                            <span>Tambah Foto</span>
                                        </div>
                                    </div>
                                    <input type="file" class="d-none" id="galleryInput" name="galeri_hotel[]" multiple
                                           accept="image/*">
                                </div>
                                @error('galeri_hotel')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-muted mt-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Pilih maksimal 5 foto untuk galeri hotel. Format: Semua format gambar. Maksimal 2MB per file.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Akun -->
                    <div class="mb-4">
                        <label class="form-label-luxury">Status Akun</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                   value="1" {{ old('is_active', true) ? 'checked' : '' }} style="width: 3em; height: 1.5em;">
                            <label class="form-check-label" for="is_active">
                                Akun Aktif
                            </label>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            User dapat login jika akun aktif
                        </small>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" class="btn btn-luxury">
                            <i class="bi bi-save me-2"></i> Simpan User
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-luxury">
                            <i class="bi bi-x-circle me-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Image Upload Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const imageInput = document.getElementById('foto');
            const imagePreview = document.getElementById('imagePreview');
            const uploadContainer = document.getElementById('imageUploadContainer');
            const uploadContent = document.getElementById('uploadContent');
            const removeButton = document.getElementById('removeImage');

            // Click to select file
            uploadContainer.addEventListener('click', function(e) {
                if (e.target !== removeButton && !removeButton.contains(e.target)) {
                    imageInput.click();
                }
            });

            // File selection handler
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        alert('Format file tidak didukung. Harap pilih file gambar.');
                        return;
                    }

                    // Validate file size (2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar. Maksimal 2MB.');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.style.display = 'block';
                        uploadContent.style.display = 'none';
                        removeButton.style.display = 'flex';
                        uploadContainer.classList.add('has-image');
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Remove image
            removeButton.addEventListener('click', function(e) {
                e.stopPropagation();
                imageInput.value = '';
                imagePreview.style.display = 'none';
                uploadContent.style.display = 'block';
                removeButton.style.display = 'none';
                uploadContainer.classList.remove('has-image');
            });

            // Drag and drop functionality
            uploadContainer.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.style.borderColor = 'var(--accent-blue)';
                this.style.background = 'var(--light-blue)';
            });

            uploadContainer.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.style.borderColor = '';
                this.style.background = '';
            });

            uploadContainer.addEventListener('drop', function(e) {
                e.preventDefault();
                this.style.borderColor = '';
                this.style.background = '';

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    imageInput.files = files;
                    imageInput.dispatchEvent(new Event('change'));
                }
            });

            // Simple function to show/hide hotel fields
            window.showHotelFields = function() {
                const roleSelect = document.getElementById('role');
                const hotelFields = document.getElementById('hotelFields');
                const kotaSelect = document.getElementById('kota_id');
                const namaHotelInput = document.getElementById('nama_hotel');
                const alamatHotelInput = document.getElementById('alamat_hotel');
                const deskripsiHotelInput = document.getElementById('deskripsi_hotel');
                const fasilitasHotelCheckboxes = document.querySelectorAll('input[name="fasilitas_hotel[]"]');
                
                const cashierFields = document.getElementById('cashierFields');
                const hotelSelect = document.getElementById('hotel_id');
                
                if (roleSelect.value === 'owner') {
                    hotelFields.style.display = 'block';
                    cashierFields.style.display = 'none';
                    kotaSelect.required = true;
                    namaHotelInput.required = true;
                    alamatHotelInput.required = true;
                    deskripsiHotelInput.required = true;
                    hotelSelect.required = false;
                } else if (roleSelect.value === 'cashier') {
                    hotelFields.style.display = 'none';
                    cashierFields.style.display = 'block';
                    kotaSelect.required = false;
                    namaHotelInput.required = false;
                    alamatHotelInput.required = false;
                    deskripsiHotelInput.required = false;
                    hotelSelect.required = true;
                    // Reset owner fields
                    kotaSelect.value = '';
                    namaHotelInput.value = '';
                    alamatHotelInput.value = '';
                    deskripsiHotelInput.value = '';
                    fasilitasHotelCheckboxes.forEach(cb => cb.checked = false);
                } else {
                    hotelFields.style.display = 'none';
                    cashierFields.style.display = 'none';
                    kotaSelect.required = false;
                    namaHotelInput.required = false;
                    alamatHotelInput.required = false;
                    deskripsiHotelInput.required = false;
                    hotelSelect.required = false;
                    // Reset all fields
                    kotaSelect.value = '';
                    namaHotelInput.value = '';
                    alamatHotelInput.value = '';
                    deskripsiHotelInput.value = '';
                    hotelSelect.value = '';
                    fasilitasHotelCheckboxes.forEach(cb => cb.checked = false);
                }
            };
            
            // Check on page load if role is already selected
            if (document.getElementById('role').value) {
                showHotelFields();
            }

            // Hotel Image Upload Functionality
            const hotelImageInput = document.getElementById('gambar_hotel');
            const hotelImagePreview = document.getElementById('hotelImagePreview');
            const hotelUploadContainer = document.getElementById('hotelImageUploadContainer');
            const hotelUploadContent = document.getElementById('hotelUploadContent');
            const hotelRemoveButton = document.getElementById('removeHotelImage');

            // Click to select hotel image file
            hotelUploadContainer.addEventListener('click', function(e) {
                if (e.target !== hotelRemoveButton && !hotelRemoveButton.contains(e.target)) {
                    hotelImageInput.click();
                }
            });

            // Hotel image file selection handler
            hotelImageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (!file.type.startsWith('image/')) {
                        alert('Format file tidak didukung. Harap pilih file gambar.');
                        return;
                    }
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar. Maksimal 2MB.');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        hotelImagePreview.src = e.target.result;
                        hotelImagePreview.style.display = 'block';
                        hotelUploadContent.style.display = 'none';
                        hotelRemoveButton.style.display = 'flex';
                        hotelUploadContainer.classList.add('has-image');
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Remove hotel image
            hotelRemoveButton.addEventListener('click', function(e) {
                e.stopPropagation();
                hotelImageInput.value = '';
                hotelImagePreview.style.display = 'none';
                hotelUploadContent.style.display = 'block';
                hotelRemoveButton.style.display = 'none';
                hotelUploadContainer.classList.remove('has-image');
            });

            // Gallery Upload Functionality
            const galleryInput = document.getElementById('galleryInput');
            const galleryGrid = document.getElementById('galleryGrid');
            const addGalleryItem = document.getElementById('addGalleryItem');
            let galleryFiles = [];

            addGalleryItem.addEventListener('click', function() {
                galleryInput.click();
            });

            galleryInput.addEventListener('change', function(e) {
                const files = Array.from(e.target.files);
                
                files.forEach(file => {
                    if (galleryFiles.length >= 5) {
                        alert('Maksimal 5 foto untuk galeri!');
                        return;
                    }
                    
                    if (!file.type.startsWith('image/')) {
                        alert('Format file tidak didukung: ' + file.name);
                        return;
                    }
                    
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File terlalu besar: ' + file.name);
                        return;
                    }
                    
                    galleryFiles.push(file);
                    addGalleryPreview(file, galleryFiles.length - 1);
                });
                
                updateGalleryInput();
                updateAddButton();
            });

            function addGalleryPreview(file, index) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const galleryItem = document.createElement('div');
                    galleryItem.className = 'gallery-item';
                    galleryItem.innerHTML = `
                        <img src="${e.target.result}" alt="Gallery ${index + 1}">
                        <button type="button" class="remove-gallery" onclick="removeGalleryItem(${index})">
                            <i class="bi bi-x"></i>
                        </button>
                    `;
                    
                    galleryGrid.insertBefore(galleryItem, addGalleryItem);
                };
                reader.readAsDataURL(file);
            }

            window.removeGalleryItem = function(index) {
                galleryFiles.splice(index, 1);
                updateGalleryDisplay();
                updateGalleryInput();
                updateAddButton();
            };

            function updateGalleryDisplay() {
                // Remove all gallery items except add button
                const items = galleryGrid.querySelectorAll('.gallery-item:not(.add-more)');
                items.forEach(item => item.remove());
                
                // Re-add all files
                galleryFiles.forEach((file, index) => {
                    addGalleryPreview(file, index);
                });
            }

            function updateGalleryInput() {
                const dt = new DataTransfer();
                galleryFiles.forEach(file => dt.items.add(file));
                galleryInput.files = dt.files;
            }

            function updateAddButton() {
                if (galleryFiles.length >= 5) {
                    addGalleryItem.style.display = 'none';
                } else {
                    addGalleryItem.style.display = 'flex';
                }
            }

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const password = document.getElementById('password');
                const confirmPassword = document.getElementById('password_confirmation');

                if (password.value !== confirmPassword.value) {
                    e.preventDefault();
                    alert('Password dan konfirmasi password tidak cocok!');
                    confirmPassword.focus();
                    return;
                }

                if (password.value.length < 8) {
                    e.preventDefault();
                    alert('Password harus minimal 8 karakter!');
                    password.focus();
                    return;
                }

                const role = document.getElementById('role').value;
                if (!role) {
                    e.preventDefault();
                    alert('Role harus dipilih!');
                    document.getElementById('role').focus();
                    return;
                }

                if (role === 'owner') {
                    const namaHotelInput = document.getElementById('nama_hotel');
                    const kotaSelect = document.getElementById('kota_id');
                    const alamatHotelInput = document.getElementById('alamat_hotel');
                    const deskripsiHotelInput = document.getElementById('deskripsi_hotel');
                    const fasilitasHotelCheckboxes = document.querySelectorAll('input[name="fasilitas_hotel[]"]:checked');
                    
                    if (!namaHotelInput.value.trim()) {
                        e.preventDefault();
                        alert('Nama hotel harus diisi untuk Owner!');
                        namaHotelInput.focus();
                        return;
                    }
                    if (!kotaSelect.value) {
                        e.preventDefault();
                        alert('Kota harus dipilih untuk Owner!');
                        kotaSelect.focus();
                        return;
                    }
                    if (!alamatHotelInput.value.trim()) {
                        e.preventDefault();
                        alert('Alamat hotel harus diisi untuk Owner!');
                        alamatHotelInput.focus();
                        return;
                    }
                    if (!deskripsiHotelInput.value.trim()) {
                        e.preventDefault();
                        alert('Deskripsi hotel harus diisi untuk Owner!');
                        deskripsiHotelInput.focus();
                        return;
                    }
                    if (fasilitasHotelCheckboxes.length === 0) {
                        e.preventDefault();
                        alert('Minimal pilih satu fasilitas hotel untuk Owner!');
                        return;
                    }
                }
                
                if (role === 'cashier') {
                    const hotelSelect = document.getElementById('hotel_id');
                    if (!hotelSelect.value) {
                        e.preventDefault();
                        alert('Hotel harus dipilih untuk Kasir!');
                        hotelSelect.focus();
                        return;
                    }
                }
            });
        });
    </script>
</body>
</html>
