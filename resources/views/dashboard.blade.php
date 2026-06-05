@extends('layouts.main')

@section('title', 'Dashboard – Klinik Mitra Sejahtera')

@push('styles')
    <style>
        .dashboard-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            background: #fff;
            transition: transform 0.2s;
        }
        .dashboard-card:hover {
            transform: translateY(-2px);
        }
        .profile-avatar-dashboard {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #0d6efd;
        }
    </style>
@endpush

@section('content')
<section class="py-5" style="background-color: var(--product-section-bg, #f4f7f6); min-height: 80vh;">
    <div class="container">
        
        <!-- Welcome Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="p-4 rounded-4 shadow-sm text-white d-flex align-items-center justify-content-between flex-wrap gap-3" 
                     style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                    <div>
                        <h2 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h2>
                        <p class="mb-0 text-white-50">Anda masuk sebagai <strong>{{ ucfirst(Auth::user()->role) }}</strong> di Sistem Manajemen Klinik Mitra Sejahtera.</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-light rounded-pill px-3 fw-semibold text-primary">
                        <i class="bi bi-person-gear me-1"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Profile Info Card -->
            <div class="col-lg-5">
                <div class="card dashboard-card p-4 h-100">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-person-badge text-primary me-2"></i>Informasi Akun
                    </h5>
                    
                    <div class="d-flex align-items-center gap-3 mb-4">
                        @if(Auth::user()->profile_image)
                            <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Foto Profil" class="profile-avatar-dashboard">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center border" style="width: 90px; height: 90px; border-radius: 50%;">
                                <i class="bi bi-person fs-1 text-muted"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="fw-bold text-dark mb-0">{{ Auth::user()->name }}</h4>
                            <span class="badge bg-primary rounded-pill px-3 py-1.5 mt-1">{{ ucfirst(Auth::user()->role) }}</span>
                        </div>
                    </div>

                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-2.5">
                            <span class="text-muted"><i class="bi bi-person me-2"></i>Username</span>
                            <span class="fw-semibold text-dark">{{ Auth::user()->username }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-2.5">
                            <span class="text-muted"><i class="bi bi-envelope me-2"></i>Email</span>
                            <span class="fw-semibold text-dark">{{ Auth::user()->email }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-2.5">
                            <span class="text-muted"><i class="bi bi-calendar-check me-2"></i>Terdaftar Sejak</span>
                            <span class="fw-semibold text-dark">{{ Auth::user()->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats & Quick Actions Card -->
            <div class="col-lg-7">
                <div class="card dashboard-card p-4 h-100">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-graph-up text-primary me-2"></i>Ikhtisar Sistem
                    </h5>
                    
                    <!-- Stats Grid -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 bg-light border d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                                    <i class="bi bi-capsule fs-3"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Total Produk Obat</div>
                                    <div class="fw-bold fs-3 text-dark">{{ \App\Models\Product::count() }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 bg-light border d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                                    <i class="bi bi-people fs-3"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Total Data Pasien</div>
                                    <div class="fw-bold fs-3 text-dark">{{ \App\Models\Pasien::count() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-compass me-2 text-primary"></i>Navigasi Cepat</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('product.index') }}" class="btn btn-outline-primary rounded-pill px-4 py-2">
                            <i class="bi bi-capsule me-1"></i> Data Produk Obat
                        </a>
                        <a href="{{ route('pasien.index') }}" class="btn btn-outline-success rounded-pill px-4 py-2">
                            <i class="bi bi-people me-1"></i> Data Pasien
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                            <i class="bi bi-house me-1"></i> Halaman Utama
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
