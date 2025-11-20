@extends('cashier.layout')

@section('title', 'Detail Booking - ' . $booking->booking_code)

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- Booking Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Informasi Booking</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Kode Booking:</strong><br>{{ $booking->booking_code }}</p>
                        <p><strong>Nama Pemesan:</strong><br>{{ $booking->nama_pemesan }}</p>
                        <p><strong>Email:</strong><br>{{ $booking->email }}</p>
                        <p><strong>Telepon:</strong><br>{{ $booking->no_telepon }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Hotel:</strong><br>{{ $booking->hotel->nama_hotel }}</p>
                        <p><strong>Check-in:</strong><br>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</p>
                        <p><strong>Check-out:</strong><br>{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</p>
                        <p><strong>Durasi:</strong><br>{{ $booking->duration }} malam</p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <p><strong>Detail Kamar:</strong></p>
                        <p>Jumlah Kamar: {{ $booking->jumlah_kamar }}<br>
                           Jumlah Tamu: {{ $booking->jumlah_tamu }}<br>
                           Metode Bayar: {{ $booking->payment_method == 'cash' ? 'Cash di Hotel' : 'Transfer Bank' }}</p>
                    </div>
                </div>

                @if($booking->catatan_khusus)
                <div class="row mt-3">
                    <div class="col-12">
                        <p><strong>Catatan Khusus:</strong><br>{{ $booking->catatan_khusus }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Payment Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Informasi Pembayaran</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Total Harga:</strong><br>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                        <p><strong>Metode Pembayaran:</strong><br>{{ $booking->payment_method == 'cash' ? 'Cash di Hotel' : 'Transfer Bank' }}</p>
                    </div>
                    <div class="col-md-6">
                        @if($booking->payment_method == 'transfer' && $booking->payment_proof)
                        <p><strong>Bukti Pembayaran:</strong></p>
                        <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="btn btn-sm btn-info">
                            <i class="fas fa-eye me-1"></i>Lihat Bukti
                        </a>
                        @endif

                        @if($booking->bank_name)
                        <p><strong>Bank Pengirim:</strong><br>{{ strtoupper($booking->bank_name) }}</p>
                        <p><strong>Rekening:</strong><br>{{ $booking->account_number }} - {{ $booking->account_name }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                @if($booking->status == \App\Models\Booking::STATUS_WAITING_APPROVAL)
                    @if($booking->payment_method == 'transfer')
                    <form action="{{ route('cashier.bookings.approve', $booking->id) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check me-1"></i>Approve Booking
                        </button>
                    </form>
                    @endif

                    <button type="button" class="btn btn-danger w-100 mb-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="fas fa-times me-1"></i>Tolak Booking
                    </button>
                @endif

                @if($booking->status == \App\Models\Booking::STATUS_CONFIRMED)
                    <form action="{{ route('cashier.bookings.complete', $booking->id) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-info w-100">
                            <i class="fas fa-check-double me-1"></i>Complete (Check-out)
                        </button>
                    </form>
                @endif

                @if(in_array($booking->status, [\App\Models\Booking::STATUS_PENDING, \App\Models\Booking::STATUS_WAITING_PAYMENT, \App\Models\Booking::STATUS_WAITING_APPROVAL, \App\Models\Booking::STATUS_CONFIRMED]))
                    <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#cancelModal">
                        <i class="fas fa-ban me-1"></i>Cancel Booking
                    </button>
                @endif

                <a href="{{ route('cashier.bookings') }}" class="btn btn-secondary w-100 mt-2">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Status Information -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Status Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Status Saat Ini:</strong><br>
                    <span class="badge {{ $booking->status_badge_class }}">{{ $booking->status_text }}</span>
                </p>

                @if($booking->approved_by)
                <p><strong>Disetujui Oleh:</strong><br>{{ $booking->approvedBy->name ?? 'N/A' }}</p>
                <p><strong>Tanggal Disetujui:</strong><br>{{ $booking->approved_at ? \Carbon\Carbon::parse($booking->approved_at)->format('d M Y H:i') : 'N/A' }}</p>
                @endif

                <p><strong>Dibuat Pada:</strong><br>{{ $booking->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('cashier.bookings.reject', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan</label>
                        <textarea name="rejection_reason" class="form-control" rows="4" required placeholder="Masukkan alasan penolakan booking..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('cashier.bookings.cancel', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Batalkan Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Pembatalan</label>
                        <textarea name="cancellation_reason" class="form-control" rows="4" required placeholder="Masukkan alasan pembatalan booking..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Batalkan Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
