<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Transfer - Crystal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0f1a30;
            --accent-blue: #3b82f6;
            --gold: #d4af37;
        }
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .payment-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .bank-card { border-left: 4px solid var(--accent-blue); }
        .btn-luxury { background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue)); color: white; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="payment-card p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Instruksi Pembayaran Transfer</h2>
                        <p class="text-muted">Lakukan transfer sesuai dengan instruksi di bawah ini</p>
                    </div>

                    <!-- Booking Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Detail Booking</h5>
                                    <p><strong>Kode Booking:</strong> <span class="text-primary">{{ $booking->booking_code }}</span></p>
                                    <p><strong>Hotel:</strong> {{ $booking->hotel->nama_hotel }}</p>
                                    <p><strong>Check-in:</strong> {{ $booking->check_in->format('d M Y') }}</p>
                                    <p><strong>Check-out:</strong> {{ $booking->check_out->format('d M Y') }}</p>
                                    <p><strong>Total:</strong> <span class="fw-bold text-success">{{ $booking->formatted_total_harga }}</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Status</h5>
                                    <p><strong>Status:</strong>
                                        <span class="badge bg-info">Menunggu Pembayaran</span>
                                    </p>
                                    <p><strong>Batas Waktu:</strong>
                                        <span class="text-danger">
                                            {{ \Carbon\Carbon::now()->addHours(24)->format('d M Y H:i') }}
                                        </span>
                                    </p>
                                    <p class="text-muted small">* Transfer harus dilakukan dalam 24 jam</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Instructions -->
                    <div class="mb-5">
                        <h4 class="mb-4">Pilih Bank Tujuan</h4>
                        <div class="row">
                            @foreach($bankOptions as $key => $bank)
                            <div class="col-md-6 mb-3">
                                <div class="card bank-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ explode(' - ', $bank)[0] }}</h5>
                                        <p class="card-text">{{ explode(' - ', $bank)[1] }}</p>
                                        <p class="card-text"><strong>Atas Nama:</strong> Crystal Hotel</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Upload Proof Form -->
                    <div class="bg-light p-4 rounded">
                        <h4 class="mb-4">Upload Bukti Transfer</h4>
                        <form action="{{ route('booking.upload.proof', $booking->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Bank Pengirim</label>
                                    <select name="bank_name" class="form-select" required>
                                        <option value="">Pilih Bank</option>
                                        <option value="bca">BCA</option>
                                        <option value="bni">BNI</option>
                                        <option value="bri">BRI</option>
                                        <option value="mandiri">Mandiri</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor Rekening Pengirim</label>
                                    <input type="text" name="account_number" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Pemilik Rekening</label>
                                    <input type="text" name="account_name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Transfer</label>
                                    <input type="date" name="payment_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Bukti Transfer (Foto/Screenshot)</label>
                                <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                                <div class="form-text">Format: JPG, PNG, GIF (Maks. 2MB)</div>
                            </div>
                            <button type="submit" class="btn btn-luxury btn-lg w-100">
                                <i class="fas fa-upload me-2"></i>Upload Bukti Transfer
                            </button>
                        </form>
                    </div>

                    <!-- Important Notes -->
                    <div class="alert alert-warning mt-4">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Penting!</h6>
                        <ul class="mb-0">
                            <li>Pastikan nominal transfer sesuai dengan total pembayaran</li>
                            <li>Upload bukti transfer setelah melakukan pembayaran</li>
                            <li>Booking akan otomatis dibatalkan jika tidak melakukan pembayaran dalam 24 jam</li>
                            <li>Status booking akan berubah setelah admin memverifikasi pembayaran</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
