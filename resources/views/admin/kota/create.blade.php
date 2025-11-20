<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kota - Crystal Hotel</title>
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
            <a href="{{ route('admin.kota.index') }}" class="active">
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
                <h1 class="page-title">Tambah Kota Baru</h1>
                <p class="page-subtitle">Tambahkan destinasi kota baru ke sistem Crystal Hotel</p>
            </div>
            <a href="{{ route('admin.kota.index') }}" class="btn btn-outline-luxury">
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
                <form action="{{ route('admin.kota.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- Nama Kota -->
                        <div class="col-md-6 mb-4">
                            <label for="nama_kota" class="form-label-luxury">
                                Nama Kota <span class="required-star">*</span>
                            </label>
                            <input type="text" class="form-control form-control-luxury @error('nama_kota') is-invalid @enderror"
                                   id="nama_kota" name="nama_kota" value="{{ old('nama_kota') }}"
                                   placeholder="Masukkan nama kota" required>
                            @error('nama_kota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label for="deskripsi" class="form-label-luxury">Deskripsi Kota</label>
                        <textarea class="form-control form-control-luxury @error('deskripsi') is-invalid @enderror"
                                  id="deskripsi" name="deskripsi" rows="5"
                                  placeholder="Jelaskan keunikan dan daya tarik kota ini...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Deskripsi akan membantu tamu memahami karakteristik kota destinasi.
                        </div>
                    </div>

                    <!-- Gambar -->
                    <div class="mb-4">
                        <label class="form-label-luxury">Gambar Kota</label>

                        <div class="image-preview-container" id="imagePreviewContainer">
                            <i class="bi bi-cloud-upload upload-icon"></i>
                            <h5 class="text-muted mb-2">Upload Gambar Kota</h5>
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
                            <i class="bi bi-save me-2"></i> Simpan Kota
                        </button>
                        <a href="{{ route('admin.kota.index') }}" class="btn btn-outline-luxury">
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
