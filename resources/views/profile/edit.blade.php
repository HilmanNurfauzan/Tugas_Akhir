@extends('layouts.main')

@section('title', 'Edit Profil – Klinik Mitra Sejahtera')

@push('styles')
    <style>
        .profile-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            background: #fff;
        }
        .profile-avatar-large {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--product-card-bg, #f8f9fa);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
    </style>
@endpush

@section('content')
<section class="py-5" style="background-color: var(--product-section-bg, #f4f7f6); min-height: 80vh;">
    <div class="container">
        
        <div class="row mb-4">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Profil</li>
                    </ol>
                </nav>
                <h2 class="fw-bold text-dark mb-0"><i class="bi bi-person-gear me-2 text-primary"></i> Pengaturan Profil</h2>
                <p class="text-muted mb-0">Kelola informasi akun dan kata sandi Anda</p>
            </div>
        </div>

        @if(session('status') === 'profile-updated')
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> Profil Anda berhasil diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('status') === 'password-updated')
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> Kata sandi Anda berhasil diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Kesalahan Pengisian:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            {{-- Form Informasi Profil --}}
            <div class="col-lg-7">
                <div class="card profile-card p-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-person-card-text text-primary me-2"></i>Informasi Profil
                    </h5>
                    
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('patch')

                        <div class="d-flex align-items-center gap-4 mb-4 flex-wrap">
                            <div>
                                @if($user->profile_image)
                                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Foto Profil" class="profile-avatar-large">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center border" style="width: 120px; height: 120px; border-radius: 50%;">
                                        <i class="bi bi-person fs-1 text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <label for="profile_image" class="form-label fw-semibold">Ubah Foto Profil</label>
                                <input type="file" class="form-control form-control-sm rounded-3" id="profile_image" name="profile_image" accept="image/*">
                                <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG, atau GIF. Maksimal 2MB.</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <input type="text" class="form-control rounded-3" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control rounded-3" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control rounded-3" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="border-top pt-3 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Form Ubah Password --}}
            <div class="col-lg-5">
                <div class="card profile-card p-4">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">
                        <i class="bi bi-shield-lock text-primary me-2"></i>Ubah Kata Sandi
                    </h5>
                    
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="update_password_current_password" class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                            <input type="password" class="form-control rounded-3" id="update_password_current_password" name="current_password" required autocomplete="current-password">
                        </div>

                        <div class="mb-3">
                            <label for="update_password_password" class="form-label fw-semibold">Kata Sandi Baru</label>
                            <input type="password" class="form-control rounded-3" id="update_password_password" name="password" required autocomplete="new-password">
                        </div>

                        <div class="mb-4">
                            <label for="update_password_password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" class="form-control rounded-3" id="update_password_password_confirmation" name="password_confirmation" required autocomplete="new-password">
                        </div>

                        <div class="border-top pt-3 d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning text-dark rounded-pill px-4">
                                <i class="bi bi-key me-1"></i> Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
