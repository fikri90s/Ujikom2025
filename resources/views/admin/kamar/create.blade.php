<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar - Crystal Hotel</title>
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

        /* Image Preview */
        .image-preview-container {
            border: 2px dashed #e2e8f0;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            background: var(--light-gray);
            transition: all 0.3s ease;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .image-preview-container:hover {
            border-color: var(--accent-blue);
            background: var(--light-blue);
        }

        .image-preview-container.has-image {
            border-style: solid;
            border-color: var(--accent-blue);
            background: var(--white);
        }

        .image-preview {
            max-width: 100%;
            max-height: 180px;
            border-radius: 12px;
            display: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .upload-icon {
            font-size: 3rem;
            color: var(--accent-blue);
            margin-bottom: 15px;
            opacity: 0.7;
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

        .alert-luxury.alert-danger {
            border-left-color: #ef4444;
        }

        /* Fasilitas Tags */
        .fasilitas-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .fasilitas-tag {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid var(--accent-blue);
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 0.9rem;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .fasilitas-tag:hover {
            background: rgba(59, 130, 246, 0.2);
            transform: translateY(-2px);
        }

        .fasilitas-tag i {
            margin-right: 6px;
            color: var(--accent-blue);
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
                <h1 class="page-title">Tambah Kamar Baru</h1>
                <p class="page-subtitle">Tambahkan kamar baru ke sistem Crystal Hotel</p>
            </div>
            <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-luxury">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar
            </a>
        </div>

        <!-- Notifications -->
        @if($errors->any())
            <div class="alert alert-danger alert-luxury alert-dismissible fade show mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
                    <div class="flex-grow-1">
                        <strong class="d-block mb-2">Terjadi kesalahan:</strong>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Form Card -->
        <div class="luxury-card">
            <div class="card-body p-5">
                <form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Informasi Umum -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-4">
                            <label for="kota_id" class="form-label-luxury">
                                Kota <span class="required-star">*</span>
                            </label>
                            <select class="form-control form-control-luxury @error('kota_id') is-invalid @enderror"
                                    id="kota_id" name="kota_id" required>
                                <option value="">Pilih Kota</option>
                                @foreach($kotas as $kota)
                                    <option value="{{ $kota->id }}" {{ old('kota_id') == $kota->id ? 'selected' : '' }}>
                                        {{ $kota->nama_kota }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kota_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="hotel_id" class="form-label-luxury">
                                Hotel <span class="required-star">*</span>
                            </label>
                            <select class="form-control form-control-luxury @error('hotel_id') is-invalid @enderror"
                                    id="hotel_id" name="hotel_id" required>
                                <option value="">Pilih Hotel</option>
                                @foreach($hotels as $hotel)
                                    <option value="{{ $hotel->id }}" {{ old('hotel_id') == $hotel->id ? 'selected' : '' }}>
                                        {{ $hotel->nama_hotel }}
                                    </option>
                                @endforeach
                            </select>
                            @error('hotel_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-4">
                            <label for="nama_kamar" class="form-label-luxury">
                                Nama Kamar <span class="required-star">*</span>
                            </label>
                            <input type="text" class="form-control form-control-luxury @error('nama_kamar') is-invalid @enderror"
                                   id="nama_kamar" name="nama_kamar" value="{{ old('nama_kamar') }}"
                                   placeholder="Masukkan nama kamar" required>
                            @error('nama_kamar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Spesifikasi Kamar -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-4">
                            <label for="tipe_kamar" class="form-label-luxury">
                                Tipe Kamar <span class="required-star">*</span>
                            </label>
                            <select class="form-control form-control-luxury @error('tipe_kamar') is-invalid @enderror"
                                    id="tipe_kamar" name="tipe_kamar" required>
                                <option value="">Pilih Tipe Kamar</option>
                                <option value="Standard" {{ old('tipe_kamar') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                <option value="Deluxe" {{ old('tipe_kamar') == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                                <option value="Superior" {{ old('tipe_kamar') == 'Superior' ? 'selected' : '' }}>Superior</option>
                                <option value="Suite" {{ old('tipe_kamar') == 'Suite' ? 'selected' : '' }}>Suite</option>
                                <option value="Executive" {{ old('tipe_kamar') == 'Executive' ? 'selected' : '' }}>Executive</option>
                                <option value="Presidential" {{ old('tipe_kamar') == 'Presidential' ? 'selected' : '' }}>Presidential</option>
                                <option value="Villa" {{ old('tipe_kamar') == 'Villa' ? 'selected' : '' }}>Villa</option>
                            </select>
                            @error('tipe_kamar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="kapasitas" class="form-label-luxury">
                                Kapasitas <span class="required-star">*</span>
                            </label>
                            <select class="form-control form-control-luxury @error('kapasitas') is-invalid @enderror"
                                    id="kapasitas" name="kapasitas" required>
                                <option value="">Pilih Kapasitas</option>
                                <option value="1" {{ old('kapasitas') == '1' ? 'selected' : '' }}>1 Orang</option>
                                <option value="2" {{ old('kapasitas') == '2' ? 'selected' : '' }}>2 Orang</option>
                                <option value="3" {{ old('kapasitas') == '3' ? 'selected' : '' }}>3 Orang</option>
                                <option value="4" {{ old('kapasitas') == '4' ? 'selected' : '' }}>4 Orang</option>
                                <option value="5" {{ old('kapasitas') == '5' ? 'selected' : '' }}>5+ Orang</option>
                            </select>
                            @error('kapasitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="harga_per_malam" class="form-label-luxury">
                                Harga per Malam <span class="required-star">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">Rp</span>
                                <input type="number" class="form-control form-control-luxury @error('harga_per_malam') is-invalid @enderror"
                                       id="harga_per_malam" name="harga_per_malam" value="{{ old('harga_per_malam') }}"
                                       placeholder="Masukkan harga" min="0" required>
                            </div>
                            @error('harga_per_malam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="jumlah_kamar_tersedia" class="form-label-luxury">
                                Jumlah Kamar Tersedia <span class="required-star">*</span>
                            </label>
                            <input type="number" class="form-control form-control-luxury @error('jumlah_kamar_tersedia') is-invalid @enderror"
                                   id="jumlah_kamar_tersedia" name="jumlah_kamar_tersedia" value="{{ old('jumlah_kamar_tersedia', 1) }}"
                                   placeholder="Jumlah kamar" min="0" required>
                            @error('jumlah_kamar_tersedia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    <div class="mb-4">
                        <label for="fasilitas" class="form-label-luxury">
                            Fasilitas <span class="required-star">*</span>
                        </label>
                        <textarea class="form-control form-control-luxury @error('fasilitas') is-invalid @enderror"
                                  id="fasilitas" name="fasilitas" rows="3"
                                  placeholder="Masukkan fasilitas kamar (pisahkan dengan koma)" required>{{ old('fasilitas', 'AC, TV, WiFi, Kamar Mandi, Breakfast') }}</textarea>
                        @error('fasilitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror>
                        <div class="form-text text-muted mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Contoh: AC, TV, WiFi, Kamar Mandi, Breakfast, Kolam Renang
                        </div>

                        <div class="fasilitas-tags">
                            <div class="fasilitas-tag">
                                <i class="bi bi-snow"></i> AC
                            </div>
                            <div class="fasilitas-tag">
                                <i class="bi bi-tv"></i> TV
                            </div>
                            <div class="fasilitas-tag">
                                <i class="bi bi-wifi"></i> WiFi
                            </div>
                            <div class="fasilitas-tag">
                                <i class="bi bi-droplet"></i> Kamar Mandi
                            </div>
                            <div class="fasilitas-tag">
                                <i class="bi bi-cup-hot"></i> Breakfast
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label for="deskripsi" class="form-label-luxury">
                            Deskripsi <span class="required-star">*</span>
                        </label>
                        <textarea class="form-control form-control-luxury @error('deskripsi') is-invalid @enderror"
                                  id="deskripsi" name="deskripsi" rows="5"
                                  placeholder="Jelaskan fasilitas dan keunggulan kamar ini...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Deskripsi akan membantu tamu memahami fasilitas dan keunggulan kamar.
                        </div>
                    </div>

                    <!-- Gambar Kamar -->
                    <div class="mb-4">
                        <label class="form-label-luxury">Gambar Kamar</label>

                        <div class="image-preview-container" id="imagePreviewContainer">
                            <i class="bi bi-cloud-upload upload-icon"></i>
                            <h5 class="text-muted mb-2">Upload Gambar Kamar</h5>
                            <p class="text-muted small mb-3">Drag & drop atau klik untuk memilih file</p>
                            <input type="file" class="form-control form-control-luxury @error('gambar') is-invalid @enderror"
                                   id="gambar" name="gambar" accept="image/jpeg,image/png,image/jpg"
                                   style="display: none;">
                            <button type="button" class="btn btn-luxury btn-sm" onclick="document.getElementById('gambar').click()">
                                <i class="bi bi-folder2-open me-2"></i>Pilih File
                            </button>

                            <!-- Image Preview -->
                            <img id="imagePreview" src="#" alt="Preview gambar" class="image-preview mt-3">
                        </div>

                        @error('gambar')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted mt-2">
                            <i class="bi bi-image me-1"></i>
                            Format: JPG, JPEG, PNG. Maksimal ukuran file: 2MB
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" class="btn btn-luxury">
                            <i class="bi bi-save me-2"></i> Simpan Kamar
                        </button>
                        <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-luxury">
                            <i class="bi bi-x-circle me-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Enhanced image preview functionality
        const imageInput = document.getElementById('gambar');
        const imagePreview = document.getElementById('imagePreview');
        const previewContainer = document.getElementById('imagePreviewContainer');

        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    previewContainer.classList.add('has-image');

                    // Hide upload text when image is shown
                    const uploadText = previewContainer.querySelector('h5, p, .upload-icon, .btn');
                    if (uploadText) {
                        uploadText.style.display = 'none';
                    }
                }

                reader.readAsDataURL(file);
            } else {
                imagePreview.style.display = 'none';
                previewContainer.classList.remove('has-image');

                // Show upload text when no image
                const uploadText = previewContainer.querySelector('h5, p, .upload-icon, .btn');
                if (uploadText) {
                    uploadText.style.display = 'block';
                }
            }
        });

        // Drag and drop functionality
        previewContainer.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = 'var(--accent-blue)';
            this.style.background = 'var(--light-blue)';
        });

        previewContainer.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '';
            this.style.background = '';
        });

        previewContainer.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '';
            this.style.background = '';

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                imageInput.files = files;
                imageInput.dispatchEvent(new Event('change'));
            }
        });

        // Click container to trigger file input
        previewContainer.addEventListener('click', function(e) {
            if (e.target !== imagePreview) {
                imageInput.click();
            }
        });

        // Dynamic hotel selection based on kota
        document.getElementById('kota_id').addEventListener('change', function() {
            const kotaId = this.value;
            const hotelSelect = document.getElementById('hotel_id');

            // Reset hotel dropdown
            hotelSelect.innerHTML = '<option value="">Loading...</option>';

            if (kotaId) {
                fetch(`/admin/get-hotels/${kotaId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        hotelSelect.innerHTML = '<option value="">Pilih Hotel</option>';
                        if (data.length > 0) {
                            data.forEach(hotel => {
                                hotelSelect.innerHTML += `<option value="${hotel.id}">${hotel.nama_hotel}</option>`;
                            });
                        } else {
                            hotelSelect.innerHTML += '<option value="" disabled>Tidak ada hotel di kota ini</option>';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        hotelSelect.innerHTML = '<option value="" disabled>Error loading hotels</option>';
                    });
            } else {
                // Show all hotels when no kota selected
                hotelSelect.innerHTML = '<option value="">Pilih Hotel</option>';
                @foreach($hotels as $hotel)
                    hotelSelect.innerHTML += `<option value="{{ $hotel->id }}">{{ $hotel->nama_hotel }}</option>`;
                @endforeach
            }
        });

        // Add animation to form elements
        document.addEventListener('DOMContentLoaded', function() {
            const formElements = document.querySelectorAll('.form-control-luxury');
            formElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    element.style.transition = 'all 0.5s ease';
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
