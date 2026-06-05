@extends('layouts.main')

@section('title', 'Register – Klinik Mitra Sejahtera')

@section('content')
<section class="py-5 d-flex align-items-center" style="background-color: var(--product-section-bg, #f4f7f6); min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                        <i class="bi bi-person-plus fs-1"></i>
                        <h4 class="fw-bold mt-2 mb-1">Daftar Akun Baru</h4>
                        <p class="mb-0 text-white-50 text-xs">Buat akun untuk mengakses sistem manajemen klinik</p>
                    </div>
                    <div class="card-body p-4 p-md-5 bg-white">
                        
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 mb-4" role="alert">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input id="username" type="text" name="username" class="form-control rounded-end-3" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Contoh: hilman123">
                                </div>
                            </div>

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                    <input id="name" type="text" name="name" class="form-control rounded-end-3" value="{{ old('name') }}" required autocomplete="name" placeholder="Contoh: Hilman Nurfauzan">
                                </div>
                            </div>

                            <!-- Email Address -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input id="email" type="email" name="email" class="form-control rounded-end-3" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <!-- Password -->
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input id="password" type="password" name="password" class="form-control rounded-end-3" required autocomplete="new-password" placeholder="••••••••">
                                    </div>
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Sandi</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control rounded-end-3" required autocomplete="new-password" placeholder="••••••••">
                                    </div>
                                </div>
                            </div>

                            <!-- reCAPTCHA Widget -->
                            <div class="mb-4 d-flex justify-content-center">
                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary rounded-pill py-2.5 fw-semibold shadow-sm">
                                    <i class="bi bi-person-plus-fill me-1"></i> Daftar Akun
                                </button>
                            </div>

                            <div class="text-center my-3">
                                <span class="text-muted small">atau daftar menggunakan</span>
                            </div>

                            <div class="d-grid mb-3">
                                <a href="{{ route('auth.google') }}" class="btn btn-outline-danger rounded-pill py-2.5 fw-semibold shadow-sm">
                                    <i class="bi bi-google me-1"></i> Daftar dengan Google
                                </a>
                            </div>
                            
                            <div class="text-center mt-4 border-top pt-3">
                                <p class="text-muted small mb-0">Sudah memiliki akun? 
                                    <a href="{{ route('login') }}" class="text-primary fw-semibold">Masuk di sini</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush
