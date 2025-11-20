@extends('layouts.cashier')

@section('title', 'Profil Kasir')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="bi bi-person-circle me-3"></i>Profil Kasir</h1>
                <p>Kelola informasi profil dan pengaturan akun Anda</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Profile Information -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="card-header">
                    <h5><i class="bi bi-person-gear me-2"></i>Informasi Profil</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('cashier.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr class="my-4">
                                <h6 class="text-muted mb-3">
                                    <i class="bi bi-shield-lock me-2"></i>Ubah Password (Opsional)
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password">
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Profile Summary -->
        <div class="col-lg-4">
            <div class="content-card">
                <div class="card-header">
                    <h5><i class="bi bi-info-circle me-2"></i>Informasi Akun</h5>
                </div>
                <div class="card-body">
                    <div class="profile-avatar">
                        <div class="avatar-circle">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="profile-info">
                            <h5>{{ $user->name }}</h5>
                            <p class="text-muted">{{ $user->email }}</p>
                            <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="account-details">
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="bi bi-calendar-plus"></i>
                            </div>
                            <div class="detail-content">
                                <small class="text-muted">Bergabung Sejak</small>
                                <strong>{{ $user->created_at->format('d M Y') }}</strong>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="detail-content">
                                <small class="text-muted">Terakhir Update</small>
                                <strong>{{ $user->updated_at->diffForHumans() }}</strong>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div class="detail-content">
                                <small class="text-muted">Status Akun</small>
                                <strong class="text-success">Aktif</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="content-card mt-4">
                <div class="card-header">
                    <h5><i class="bi bi-graph-up me-2"></i>Statistik Hari Ini</h5>
                </div>
                <div class="card-body">
                    <div class="stat-item">
                        <div class="stat-icon bg-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <h4>0</h4>
                            <p>Pembayaran Disetujui</p>
                        </div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon bg-warning">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="stat-content">
                            <h4>0</h4>
                            <p>Menunggu Persetujuan</p>
                        </div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon bg-info">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <div class="stat-content">
                            <h4>Rp 0</h4>
                            <p>Total Diproses</p>
                        </div>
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
}

.card-header h5 {
    margin: 0;
    font-weight: 600;
    color: var(--text-dark);
}

.card-body {
    padding: 1.5rem;
}

.input-group-text {
    background: var(--light-blue);
    border-color: rgba(226, 232, 240, 0.8);
    color: var(--accent-blue);
}

.form-control {
    border-color: rgba(226, 232, 240, 0.8);
}

.form-control:focus {
    border-color: var(--accent-blue);
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
}

.profile-avatar {
    text-align: center;
    margin-bottom: 1.5rem;
}

.avatar-circle {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 2rem;
    color: white;
}

.profile-info h5 {
    margin: 0 0 0.5rem 0;
    font-weight: 600;
    color: var(--text-dark);
}

.profile-info p {
    margin: 0 0 0.5rem 0;
    color: var(--text-light);
}

.account-details {
    space-y: 1rem;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
}

.detail-item:last-child {
    border-bottom: none;
}

.detail-icon {
    width: 35px;
    height: 35px;
    background: var(--light-blue);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent-blue);
    font-size: 0.9rem;
}

.detail-content {
    flex: 1;
}

.detail-content small {
    display: block;
    color: var(--text-light);
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
}

.detail-content strong {
    color: var(--text-dark);
    font-size: 0.9rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
}

.stat-item:last-child {
    border-bottom: none;
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1rem;
}

.stat-content h4 {
    margin: 0 0 0.25rem 0;
    font-weight: 700;
    color: var(--text-dark);
    font-size: 1.2rem;
}

.stat-content p {
    margin: 0;
    color: var(--text-light);
    font-size: 0.85rem;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 500;
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue));
    transform: translateY(-2px);
}

.btn-outline-secondary {
    border-color: rgba(226, 232, 240, 0.8);
    color: var(--text-light);
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 500;
}

.btn-outline-secondary:hover {
    background: var(--light-gray);
    border-color: var(--text-light);
    color: var(--text-dark);
}

@media (max-width: 768px) {
    .profile-avatar {
        margin-bottom: 1rem;
    }
    
    .avatar-circle {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
    }
    
    .d-flex.gap-2 .btn {
        width: 100%;
    }
}
</style>
@endsection