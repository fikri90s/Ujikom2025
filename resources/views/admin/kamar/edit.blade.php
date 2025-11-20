<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --luxury-gold: #D4AF37;
            --luxury-dark: #1a1a1a;
        }

        .luxury-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .card-header-luxury {
            background: linear-gradient(135deg, var(--luxury-dark), #2c3e50);
            color: white;
            padding: 20px;
            border-bottom: 2px solid var(--luxury-gold);
            border-radius: 15px 15px 0 0 !important;
        }

        .btn-luxury {
            background: linear-gradient(135deg, var(--luxury-gold), #b8941f);
            color: var(--luxury-dark);
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
        }

        .btn-luxury:hover {
            background: linear-gradient(135deg, #b8941f, var(--luxury-gold));
        }

        .form-control:focus {
            border-color: var(--luxury-gold);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .current-image {
            max-width: 200px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card luxury-card">
                    <div class="card-header-luxury">
                        <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Kamar</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kota_id" class="form-label">Kota <span class="text-danger">*</span></label>
                                    <select class="form-control @error('kota_id') is-invalid @enderror" id="kota_id" name="kota_id" required>
                                        <option value="">Pilih Kota</option>
                                        @foreach($kotas as $kota)
                                            <option value="{{ $kota->id }}" {{ old('kota_id', $kamar->hotel->kota_id ?? '') == $kota->id ? 'selected' : '' }}>
                                                {{ $kota->nama_kota }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kota_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="hotel_id" class="form-label">Hotel <span class="text-danger">*</span></label>
                                    <select class="form-control @error('hotel_id') is-invalid @enderror" id="hotel_id" name="hotel_id" required>
                                        <option value="">Pilih Hotel</option>
                                        @foreach($hotels as $hotel)
                                            <option value="{{ $hotel->id }}" {{ old('hotel_id', $kamar->hotel_id) == $hotel->id ? 'selected' : '' }}>
                                                {{ $hotel->nama_hotel }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('hotel_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="nama_kamar" class="form-label">Nama Kamar <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_kamar') is-invalid @enderror"
                                       id="nama_kamar" name="nama_kamar" value="{{ old('nama_kamar', $kamar->nama_kamar) }}"
                                       placeholder="Masukkan nama kamar" required>
                                @error('nama_kamar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tipe_kamar" class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
                                    <select class="form-control @error('tipe_kamar') is-invalid @enderror" id="tipe_kamar" name="tipe_kamar" required>
                                        <option value="">Pilih Tipe Kamar</option>
                                        <option value="Standard" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Standard' ? 'selected' : '' }}>Standard</option>
                                        <option value="Deluxe" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                                        <option value="Superior" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Superior' ? 'selected' : '' }}>Superior</option>
                                        <option value="Suite" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Suite' ? 'selected' : '' }}>Suite</option>
                                        <option value="Executive" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Executive' ? 'selected' : '' }}>Executive</option>
                                        <option value="Presidential" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Presidential' ? 'selected' : '' }}>Presidential</option>
                                        <option value="Villa" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Villa' ? 'selected' : '' }}>Villa</option>
                                    </select>
                                    @error('tipe_kamar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="kapasitas" class="form-label">Kapasitas <span class="text-danger">*</span></label>
                                    <select class="form-control @error('kapasitas') is-invalid @enderror" id="kapasitas" name="kapasitas" required>
                                        <option value="">Pilih Kapasitas</option>
                                        <option value="1" {{ old('kapasitas', $kamar->kapasitas) == '1' ? 'selected' : '' }}>1 Orang</option>
                                        <option value="2" {{ old('kapasitas', $kamar->kapasitas) == '2' ? 'selected' : '' }}>2 Orang</option>
                                        <option value="3" {{ old('kapasitas', $kamar->kapasitas) == '3' ? 'selected' : '' }}>3 Orang</option>
                                        <option value="4" {{ old('kapasitas', $kamar->kapasitas) == '4' ? 'selected' : '' }}>4 Orang</option>
                                        <option value="5" {{ old('kapasitas', $kamar->kapasitas) == '5' ? 'selected' : '' }}>5+ Orang</option>
                                    </select>
                                    @error('kapasitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="harga_per_malam" class="form-label">Harga per Malam <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('harga_per_malam') is-invalid @enderror"
                                           id="harga_per_malam" name="harga_per_malam" value="{{ old('harga_per_malam', $kamar->harga_per_malam) }}"
                                           placeholder="Masukkan harga" min="0" required>
                                    @error('harga_per_malam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="jumlah_kamar_tersedia" class="form-label">Jumlah Kamar Tersedia <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('jumlah_kamar_tersedia') is-invalid @enderror"
                                           id="jumlah_kamar_tersedia" name="jumlah_kamar_tersedia" value="{{ old('jumlah_kamar_tersedia', $kamar->jumlah_kamar_tersedia) }}"
                                           placeholder="Jumlah kamar" min="0" required>
                                    @error('jumlah_kamar_tersedia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="fasilitas" class="form-label">Fasilitas <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('fasilitas') is-invalid @enderror"
                                          id="fasilitas" name="fasilitas" rows="3"
                                          placeholder="Masukkan fasilitas kamar (pisahkan dengan koma)" required>{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                                @error('fasilitas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                          id="deskripsi" name="deskripsi" rows="4"
                                          placeholder="Masukkan deskripsi kamar" required>{{ old('deskripsi', $kamar->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="gambar" class="form-label">Gambar Kamar</label>
                                <input type="file" class="form-control @error('gambar') is-invalid @enderror"
                                       id="gambar" name="gambar" accept="image/*">
                                @error('gambar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB</div>

                                @if($kamar->gambar)
                                    <div class="mt-2">
                                        <p class="mb-1">Gambar saat ini:</p>
                                        <img src="{{ asset('storage/' . $kamar->gambar) }}" class="current-image" alt="Current Image">
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('admin.kamar.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-luxury">
                                    <i class="bi bi-save me-2"></i>Update Kamar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dynamic hotel selection based on kota
        document.getElementById('kota_id').addEventListener('change', function() {
            const kotaId = this.value;
            const hotelSelect = document.getElementById('hotel_id');

            if (kotaId) {
                fetch(`/admin/get-hotels/${kotaId}`)
                    .then(response => response.json())
                    .then(data => {
                        hotelSelect.innerHTML = '<option value="">Pilih Hotel</option>';
                        data.forEach(hotel => {
                            const selected = hotel.id == {{ $kamar->hotel_id }} ? 'selected' : '';
                            hotelSelect.innerHTML += `<option value="${hotel.id}" ${selected}>${hotel.nama_hotel}</option>`;
                        });
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }
        });

        // Trigger change on page load if kota is selected
        document.addEventListener('DOMContentLoaded', function() {
            const kotaSelect = document.getElementById('kota_id');
            if (kotaSelect.value) {
                kotaSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>
</html>
