@extends('layouts.cashier')

@section('title', 'Kelola Kamar')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="bi bi-building me-3"></i>Kelola Kamar</h1>
                <p>Lihat dan kelola semua kamar hotel</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="content-card">
                <div class="card-header">
                    <h5>Daftar Kamar</h5>
                    <div class="header-actions">
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari kamar..." id="searchRoom">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        @forelse($rooms as $room)
                        <div class="col-xl-4 col-lg-6 col-md-6">
                            <div class="room-card">
                                <div class="room-image">
                                    @if($room->gambar)
                                        <img src="{{ asset('storage/' . $room->gambar) }}" alt="{{ $room->nama_kamar }}">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=800&h=600&q=80" alt="{{ $room->nama_kamar }}">
                                    @endif
                                    <div class="room-status">
                                        @if(isset($room->status))
                                            @if($room->status == 'tersedia')
                                                <span class="badge bg-success">Tersedia</span>
                                            @elseif($room->status == 'maintenance')
                                                <span class="badge bg-warning">Maintenance</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Tersedia</span>
                                            @endif
                                        @else
                                            <span class="badge bg-success">Tersedia</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="room-content">
                                    <div class="room-header">
                                        <h5>{{ $room->nama_kamar }}</h5>
                                        <div class="room-price">
                                            <strong>Rp {{ number_format($room->harga, 0, ',', '.') }}</strong>
                                            <small>/malam</small>
                                        </div>
                                    </div>
                                    
                                    <div class="room-info">
                                        <div class="info-item">
                                            <i class="bi bi-building"></i>
                                            <span>{{ $room->hotel->nama_hotel ?? 'N/A' }}</span>
                                        </div>
                                        <div class="info-item">
                                            <i class="bi bi-geo-alt"></i>
                                            <span>{{ $room->hotel->kota->nama_kota ?? 'N/A' }}</span>
                                        </div>
                                        <div class="info-item">
                                            <i class="bi bi-people"></i>
                                            <span>{{ $room->kapasitas }} Orang</span>
                                        </div>
                                    </div>

                                    @if($room->deskripsi)
                                    <p class="room-description">{{ Str::limit($room->deskripsi, 100) }}</p>
                                    @endif

                                    <div class="room-facilities">
                                        @if($room->fasilitas)
                                            @php
                                                $facilities = explode(',', $room->fasilitas);
                                            @endphp
                                            @foreach(array_slice($facilities, 0, 3) as $facility)
                                                <span class="facility-tag">{{ trim($facility) }}</span>
                                            @endforeach
                                            @if(count($facilities) > 3)
                                                <span class="facility-tag">+{{ count($facilities) - 3 }} lainnya</span>
                                            @endif
                                        @endif
                                    </div>

                                    <div class="room-actions">
                                        <button class="btn btn-outline-primary btn-sm" onclick="viewRoom({{ $room->id }})">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-success btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-gear"></i> Status
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="updateStatus({{ $room->id }}, 'tersedia')">Tersedia</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="updateStatus({{ $room->id }}, 'tidak_tersedia')">Tidak Tersedia</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="updateStatus({{ $room->id }}, 'maintenance')">Maintenance</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="bi bi-building-x"></i>
                                <p>Belum ada kamar tersedia</p>
                            </div>
                        </div>
                        @endforelse
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        {{ $rooms->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
    color: white;
    padding: 2rem;
    border-radius: 20px;
    margin-bottom: 2rem;
}

.page-header h1 {
    margin: 0 0 0.5rem 0;
    font-weight: 700;
}

.page-header p {
    margin: 0;
    opacity: 0.9;
}

.content-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
    border: 1px solid rgba(226, 232, 240, 0.8);
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid rgba(226, 232, 240, 0.8);
    display: flex;
    justify-content: between;
    align-items: center;
}

.card-header h5 {
    margin: 0;
    font-weight: 600;
    color: var(--text-dark);
}

.header-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.search-box {
    position: relative;
    display: flex;
    align-items: center;
}

.search-box i {
    position: absolute;
    left: 12px;
    color: var(--text-light);
}

.search-box input {
    padding: 8px 12px 8px 35px;
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 10px;
    font-size: 0.9rem;
    width: 250px;
}

.search-box input:focus {
    outline: none;
    border-color: var(--accent-blue);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.room-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(15, 26, 48, 0.06);
    border: 1px solid rgba(226, 232, 240, 0.8);
    overflow: hidden;
    transition: all 0.3s ease;
}

.room-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(15, 26, 48, 0.1);
}

.room-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.room-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.room-card:hover .room-image img {
    transform: scale(1.05);
}

.room-status {
    position: absolute;
    top: 1rem;
    right: 1rem;
}

.room-content {
    padding: 1.5rem;
}

.room-header {
    display: flex;
    justify-content: between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.room-header h5 {
    margin: 0;
    font-weight: 600;
    color: var(--text-dark);
    flex: 1;
}

.room-price {
    text-align: right;
}

.room-price strong {
    color: var(--accent-blue);
    font-size: 1.1rem;
}

.room-price small {
    color: var(--text-light);
    display: block;
    font-size: 0.8rem;
}

.room-info {
    margin-bottom: 1rem;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    color: var(--text-light);
}

.info-item i {
    color: var(--accent-blue);
    width: 16px;
}

.room-description {
    color: var(--text-light);
    font-size: 0.9rem;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.room-facilities {
    margin-bottom: 1.5rem;
}

.facility-tag {
    display: inline-block;
    background: var(--light-blue);
    color: var(--accent-blue);
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.75rem;
    margin-right: 0.5rem;
    margin-bottom: 0.5rem;
}

.room-actions {
    display: flex;
    gap: 0.5rem;
}

.room-actions .btn {
    flex: 1;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-light);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    display: block;
}

@media (max-width: 768px) {
    .header-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box input {
        width: 100%;
    }
    
    .room-header {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .room-price {
        text-align: left;
    }
}
</style>

<script>
function viewRoom(id) {
    alert('View room detail for ID: ' + id);
}

function updateStatus(roomId, status) {
    if (confirm('Apakah Anda yakin ingin mengubah status kamar ini?')) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/cashier/rooms/${roomId}/status`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'PATCH';
        
        const statusField = document.createElement('input');
        statusField.type = 'hidden';
        statusField.name = 'status';
        statusField.value = status;
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        form.appendChild(statusField);
        
        document.body.appendChild(form);
        form.submit();
    }
}

document.getElementById('searchRoom').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.room-card');
    
    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        const col = card.closest('.col-xl-4');
        col.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>
@endsection