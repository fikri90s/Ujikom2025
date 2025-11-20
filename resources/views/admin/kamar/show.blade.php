<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kamar - Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Detail Kamar</h1>
            <a href="{{ route('admin.kamar.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Informasi Kamar</h4>
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama Kamar</th>
                                <td>{{ $kamar->nama_kamar }}</td>
                            </tr>
                            <tr>
                                <th>Tipe Kamar</th>
                                <td>{{ $kamar->tipe_kamar }}</td>
                            </tr>
                            <tr>
                                <th>Harga per Malam</th>
                                <td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Kapasitas</th>
                                <td>{{ $kamar->kapasitas }} Orang</td>
                            </tr>
                            <tr>
                                <th>Kamar Tersedia</th>
                                <td>
                                    <span class="badge {{ $kamar->jumlah_kamar_tersedia > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $kamar->jumlah_kamar_tersedia }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4>Informasi Hotel</h4>
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Hotel</th>
                                <td>{{ $kamar->hotel->nama_hotel ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Kota</th>
                                <td>{{ $kamar->hotel->kota->nama_kota ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Bintang</th>
                                <td>{{ $kamar->hotel->bintang ?? 'N/A' }} ⭐</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $kamar->hotel->alamat ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <h4>Fasilitas</h4>
                        <div class="card">
                            <div class="card-body">
                                <p>{{ $kamar->fasilitas }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <h4>Deskripsi</h4>
                        <div class="card">
                            <div class="card-body">
                                <p>{{ $kamar->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($kamar->gambar)
                <div class="row mt-4">
                    <div class="col-12">
                        <h4>Gambar Kamar</h4>
                        <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="{{ $kamar->nama_kamar }}" class="img-fluid rounded" style="max-height: 400px;">
                    </div>
                </div>
                @endif

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.kamar.edit', $kamar->id) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i>Edit
                            </a>
                            <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" method="POST" onsubmit="return confirm('Hapus kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash me-2"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
