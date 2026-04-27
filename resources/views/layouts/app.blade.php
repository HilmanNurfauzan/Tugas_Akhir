<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Manajemen Klinik Mitra Sejahtera')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>

<body>
    <!-- ==== NAVBAR ==== -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
                <i class="bi bi-hospital fs-4 me-2"></i>
                <span>Klinik Mitra Sejahtera</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-1 align-items-center">
                    <!-- Navigasi Utama (selalu tampil) -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pasien.index') ? 'active' : '' }}"
                               href="{{ route('pasien.index') }}">
                                <i class="bi bi-people me-1"></i>Data Pasien
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('product.index') ? 'active' : '' }}"
                               href="{{ route('product.index') }}">
                                <i class="bi bi-capsule me-1"></i>Data Produk
                            </a>
                        </li>
                    @endauth

                    <!-- Tombol Antrian Saya dengan Badge -->
                    <li class="nav-item">
                        <button class="btn btn-outline-light btn-sm rounded-pill px-3 position-relative" type="button"
                            data-bs-toggle="modal" data-bs-target="#modalAntrian">
                            <i class="bi bi-clipboard2-pulse me-1"></i>Antrian Saya
                            <span id="badgeAntrian"
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="display:none;">0</span>
                        </button>
                    </li>
                    <!-- Tombol Dark Mode / Light Mode -->
                    <li class="nav-item ms-2">
                        <button class="btn btn-outline-light btn-sm rounded-pill px-3" type="button" id="btnTheme"
                            title="Ganti Tema">
                            <i id="themeIcon" class="bi bi-moon-fill"></i>
                        </button>
                    </li>
                    <!-- User Info & Logout / Login -->
                    @auth
                        <li class="nav-item ms-2 d-flex align-items-center">
                            <span class="text-white-50 small me-2 d-none d-lg-inline">
                                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->username }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-2">
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- ==== CONTENT ==== -->
    @yield('content')

    <!-- ==== MODAL ANTRIAN ==== -->
    <div class="modal fade" id="modalAntrian" tabindex="-1" aria-labelledby="modalAntrianLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalAntrianLabel">
                        <i class="bi bi-clipboard2-pulse me-2"></i>Daftar Antrian Saya
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="listAntrian" class="list-group list-group-flush">
                    </ul>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                        data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-danger rounded-pill" id="btnKosongkan">
                        <i class="bi bi-trash me-1"></i>Kosongkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==== FOOTER ==== -->
    <footer class="footer-section">
        <div class="container">
            <div class="row g-4 py-5">
                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold text-white mb-3 d-flex align-items-center">
                        <i class="bi bi-hospital fs-4 me-2"></i>Klinik Mitra Sejahtera
                    </h5>
                    <p class="text-white-50 mb-0">
                        Sistem Manajemen Klinik modern untuk pengelolaan data pasien dan layanan klinik
                        secara terintegrasi.
                    </p>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Kontak Kami</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2">
                            <i class="bi bi-telephone-fill me-2 text-info"></i>(021) 1234-5678
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-envelope-fill me-2 text-info"></i>info@klinikmitrasejahtera.com
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-geo-alt-fill me-2 text-info"></i>Jl. Kesehatan No. 10, Jakarta
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h6 class="fw-bold text-white mb-3">Jam Operasional</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2">
                            <i class="bi bi-clock-fill me-2 text-info"></i>Senin - Jumat: 08.00 - 20.00
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-clock-fill me-2 text-info"></i>Sabtu: 08.00 - 15.00
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-clock-fill me-2 text-info"></i>Minggu &amp; Hari Libur: Tutup
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-0">
            <div class="py-3 text-center">
                <p class="mb-0 small text-white-50">
                    &copy; 2026 Klinik Mitra Sejahtera &mdash; Sistem Manajemen Klinik. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
