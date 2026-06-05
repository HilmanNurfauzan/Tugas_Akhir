@extends('layouts.main')

@section('title', 'Login – Klinik Mitra Sejahtera')

@section('content')
<section class="py-5 d-flex align-items-center" style="background-color: var(--product-section-bg, #f4f7f6); min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
                        <i class="bi bi-hospital fs-1"></i>
                        <h4 class="fw-bold mt-2 mb-1">Klinik Mitra Sejahtera</h4>
                        <p class="mb-0 text-white-50 text-xs">Silakan masuk ke akun Anda</p>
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

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email Address -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input id="email" type="email" name="email" class="form-control rounded-end-3" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@example.com">
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input id="password" type="password" name="password" class="form-control rounded-end-3" required autocomplete="current-password" placeholder="••••••••">
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="form-check mb-4 text-start">
                                <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                                <label for="remember_me" class="form-check-label text-muted small">Ingat saya di perangkat ini</label>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary rounded-pill py-2.5 fw-semibold shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                                </button>
                            </div>

                            <div class="text-center my-3">
                                <span class="text-muted small">atau masuk menggunakan</span>
                            </div>

                            <div class="d-grid mb-3">
                                <a href="{{ route('auth.google') }}" class="btn btn-outline-danger rounded-pill py-2.5 fw-semibold shadow-sm">
                                    <i class="bi bi-google me-1"></i> Masuk dengan Google
                                </a>
                            </div>
                            
                            <div class="text-center mt-4 border-top pt-3">
                                <p class="text-muted small mb-0">Belum punya akun? 
                                    <a href="{{ route('register') }}" class="text-primary fw-semibold">Daftar Sekarang</a>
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
