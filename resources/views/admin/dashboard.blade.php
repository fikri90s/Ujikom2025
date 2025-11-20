@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-6 fw-bold text-primary mb-2">Dashboard Admin</h1>
            <p class="text-muted">Selamat datang di panel admin Crystal Hotel</p>
        </div>
    </div>

    <!-- Simple Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card luxury-card text-center">
                <div class="card-body">
                    <div class="icon-circle bg-primary mx-auto mb-3">
                        <i class="bi bi-people text-white"></i>
                    </div>
                    <h4 class="fw-bold">{{ $totalUsers }}</h4>
                    <p class="text-muted mb-0">Total Users</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card luxury-card text-center">
                <div class="card-body">
                    <div class="icon-circle bg-success mx-auto mb-3">
                        <i class="bi bi-building text-white"></i>
                    </div>
                    <h4 class="fw-bold">{{ $totalHotel }}</h4>
                    <p class="text-muted mb-0">Total Hotel</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card luxury-card text-center">
                <div class="card-body">
                    <div class="icon-circle bg-info mx-auto mb-3">
                        <i class="bi bi-door-open text-white"></i>
                    </div>
                    <h4 class="fw-bold">{{ $totalKamar }}</h4>
                    <p class="text-muted mb-0">Total Kamar</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card luxury-card text-center">
                <div class="card-body">
                    <div class="icon-circle bg-secondary mx-auto mb-3">
                        <i class="bi bi-geo-alt text-white"></i>
                    </div>
                    <h4 class="fw-bold">{{ $totalKota }}</h4>
                    <p class="text-muted mb-0">Total Kota</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="row">
        <div class="col-12">
            <div class="card luxury-card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-shield-check text-primary display-4 mb-3"></i>
                    <h3 class="fw-bold mb-3">Selamat Datang, Administrator!</h3>
                    <p class="text-muted mb-4">Gunakan menu di sidebar untuk mengelola sistem Crystal Hotel</p>
                    <div class="row text-center">
                        <div class="col-md-3">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary mb-2">
                                <i class="bi bi-people me-2"></i>Kelola User
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-info mb-2">
                                <i class="bi bi-door-open me-2"></i>Kelola Kamar
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.kota.index') }}" class="btn btn-outline-secondary mb-2">
                                <i class="bi bi-geo-alt me-2"></i>Kelola Kota
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --primary-blue: #0f1a30;
    --secondary-blue: #1e2f4d;
    --accent-blue: #3b82f6;
    --light-blue: #e6f0ff;
    --gold: #d4af37;
    --white: #ffffff;
    --light-gray: #f8fafc;
    --text-dark: #1e293b;
    --text-light: #64748b;
}

.luxury-card {
    background: var(--white);
    border-radius: 20px;
    box-shadow: 0 8px 40px rgba(15, 26, 48, 0.08);
    border: 1px solid rgba(226, 232, 240, 0.8);
    transition: all 0.3s ease;
}

.luxury-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 50px rgba(15, 26, 48, 0.12);
}

.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}
</style>
@endsection