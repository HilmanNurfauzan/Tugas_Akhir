<?php
session_start();
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Klinik Mitra Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="javascript/script.js" defer></script>
</head>

<body>
    <!-- ==== NAVBAR ==== -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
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
                    <li class="nav-item">
                        <a class="nav-link active px-3" aria-current="page" href="#home">
                            <i class="bi bi-house-door-fill me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#layanan">
                            <i class="bi bi-heart-pulse me-1"></i>Layanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#form-pasien">
                            <i class="bi bi-pencil-square me-1"></i>Form Pasien
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="data-pasien.php">
                            <i class="bi bi-clipboard-data-fill me-1"></i>Data Pasien
                        </a>
                    </li>
                    <!-- Tombol Antrian Saya dengan Badge -->
                    <li class="nav-item">
                        <button class="btn btn-outline-light btn-sm rounded-pill px-3 position-relative" type="button" data-bs-toggle="modal" data-bs-target="#modalAntrian">
                            <i class="bi bi-clipboard2-pulse me-1"></i>Antrian Saya
                            <span id="badgeAntrian" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
                        </button>
                    </li>
                    <!-- Tombol Dark Mode / Light Mode -->
                    <li class="nav-item ms-2">
                        <button class="btn btn-outline-light btn-sm rounded-pill px-3" type="button" id="btnTheme" title="Ganti Tema">
                            <i id="themeIcon" class="bi bi-moon-fill"></i>
                        </button>
                    </li>
                    <!-- User Info & Logout / Login -->
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item ms-2 d-flex align-items-center">
                            <span class="text-white-50 small me-2 d-none d-lg-inline">
                                <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                            <a href="controller/logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-2">
                            <a href="login.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ==== HERO SECTION ==== -->
    <section id="home" class="hero-section d-flex align-items-center">
        <div class="hero-overlay"></div>
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-2 order-lg-1">
                    <span class="badge hero-badge px-3 py-2 mb-3 rounded-pill">
                        <i class="bi bi-plus-circle-fill me-1"></i>Sistem Manajemen Klinik
                    </span>
                    <h1 class="hero-title fw-bold mb-3">
                        Sistem Manajemen Klinik
                        <span class="d-block text-highlight mt-1">Mitra Sejahtera</span>
                    </h1>
                    <p class="hero-desc mb-4">
                        Sistem pengelolaan data pasien dan layanan klinik secara terintegrasi dan efisien.
                        Kelola data pasien, jadwal dokter, dan rekam medis dalam satu platform terpadu.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#layanan" class="btn btn-cta-primary btn-lg px-4 rounded-pill">
                            <i class="bi bi-heart-pulse me-2"></i>Lihat Layanan
                        </a>
                        <a href="#form-pasien" class="btn btn-cta-outline btn-lg px-4 rounded-pill">
                            <i class="bi bi-person-plus-fill me-2"></i>Tambah Pasien
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 text-center">
                    <div class="hero-img-wrapper">
                        <img src="assets/Lobby.jpg"
                            alt="Klinik Mitra Sejahtera" class="img-fluid hero-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==== STATISTIK STRIP  ==== -->
    <section id="statistik" class="py-4">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="card mini-stat-card border-0 rounded-4 h-100">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <div class="mini-stat-icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <p class="mb-0 small text-muted fw-medium">Total Pasien</p>
                                <h4 class="fw-bold mb-0">1.248</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card mini-stat-card border-0 rounded-4 h-100">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <div class="mini-stat-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div>
                                <p class="mb-0 small text-muted fw-medium">Dokter Aktif</p>
                                <h4 class="fw-bold mb-0">15</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card mini-stat-card border-0 rounded-4 h-100">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <div class="mini-stat-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>
                            <div>
                                <p class="mb-0 small text-muted fw-medium">Jadwal Hari Ini</p>
                                <h4 class="fw-bold mb-0">32</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card mini-stat-card border-0 rounded-4 h-100">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <div class="mini-stat-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                            <div>
                                <p class="mb-0 small text-muted fw-medium">Layanan Tersedia</p>
                                <h4 class="fw-bold mb-0">6</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==== LAYANAN KLINIK ==== -->
    <section id="layanan" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2 rounded-pill mb-2">
                    <i class="bi bi-heart-pulse me-1"></i>Layanan
                </span>
                <h2 class="fw-bold section-title mt-2">Layanan Klinik</h2>
                <p class="text-muted mx-auto" style="max-width: 480px;">Pilih layanan dan daftar langsung secara online</p>
            </div>
            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 layanan-card">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="layanan-icon-wrapper bg-primary bg-opacity-10 mx-auto mb-3">
                                <i class="bi bi-clipboard2-pulse text-primary"></i>
                            </div>
                            <h5 class="fw-bold layanan-nama">Pemeriksaan Umum</h5>
                            <p class="text-muted small">Pemeriksaan kesehatan dasar oleh dokter umum</p>
                            <p class="fw-semibold text-primary mb-1">Biaya: Rp 150.000</p>
                            <p class="mb-3">Kuota Hari Ini: <span class="badge bg-primary rounded-pill kuota-value">10</span></p>
                            <div class="mt-auto d-flex gap-2 justify-content-center">
                                <button class="btn btn-primary rounded-pill px-3 btn-daftar">
                                    <i class="bi bi-person-plus-fill me-1"></i>Daftar
                                </button>
                                <button class="btn btn-danger rounded-pill px-3 btn-antrian">
                                    <i class="bi bi-heart-fill me-1"></i>Antrian
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 layanan-card">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="layanan-icon-wrapper bg-success bg-opacity-10 mx-auto mb-3">
                                <i class="bi bi-person-badge text-success"></i>
                            </div>
                            <h5 class="fw-bold layanan-nama">Konsultasi Spesialis</h5>
                            <p class="text-muted small">Konsultasi mendalam dengan dokter spesialis</p>
                            <p class="fw-semibold text-success mb-1">Biaya: Rp 350.000</p>
                            <p class="mb-3">Kuota Hari Ini: <span class="badge bg-success rounded-pill kuota-value">5</span></p>
                            <div class="mt-auto d-flex gap-2 justify-content-center">
                                <button class="btn btn-primary rounded-pill px-3 btn-daftar">
                                    <i class="bi bi-person-plus-fill me-1"></i>Daftar
                                </button>
                                <button class="btn btn-danger rounded-pill px-3 btn-antrian">
                                    <i class="bi bi-heart-fill me-1"></i>Antrian
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 layanan-card">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="layanan-icon-wrapper bg-info bg-opacity-10 mx-auto mb-3">
                                <i class="bi bi-droplet-half text-info"></i>
                            </div>
                            <h5 class="fw-bold layanan-nama">Laboratorium</h5>
                            <p class="text-muted small">Tes darah, urine, dan pemeriksaan lab lainnya</p>
                            <p class="fw-semibold text-info mb-1">Biaya: Rp 200.000</p>
                            <p class="mb-3">Kuota Hari Ini: <span class="badge bg-info rounded-pill kuota-value">8</span></p>
                            <div class="mt-auto d-flex gap-2 justify-content-center">
                                <button class="btn btn-primary rounded-pill px-3 btn-daftar">
                                    <i class="bi bi-person-plus-fill me-1"></i>Daftar
                                </button>
                                <button class="btn btn-danger rounded-pill px-3 btn-antrian">
                                    <i class="bi bi-heart-fill me-1"></i>Antrian
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 layanan-card">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="layanan-icon-wrapper bg-warning bg-opacity-10 mx-auto mb-3">
                                <i class="bi bi-emoji-smile text-warning"></i>
                            </div>
                            <h5 class="fw-bold layanan-nama">Gigi & Mulut</h5>
                            <p class="text-muted small">Perawatan gigi, pembersihan karang, dan cabut gigi</p>
                            <p class="fw-semibold text-warning mb-1">Biaya: Rp 250.000</p>
                            <p class="mb-3">Kuota Hari Ini: <span class="badge bg-warning rounded-pill kuota-value">6</span></p>
                            <div class="mt-auto d-flex gap-2 justify-content-center">
                                <button class="btn btn-primary rounded-pill px-3 btn-daftar">
                                    <i class="bi bi-person-plus-fill me-1"></i>Daftar
                                </button>
                                <button class="btn btn-danger rounded-pill px-3 btn-antrian">
                                    <i class="bi bi-heart-fill me-1"></i>Antrian
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 layanan-card">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="layanan-icon-wrapper bg-danger bg-opacity-10 mx-auto mb-3">
                                <i class="bi bi-bandaid text-danger"></i>
                            </div>
                            <h5 class="fw-bold layanan-nama">Fisioterapi</h5>
                            <p class="text-muted small">Terapi fisik untuk pemulihan otot dan sendi</p>
                            <p class="fw-semibold text-danger mb-1">Biaya: Rp 300.000</p>
                            <p class="mb-3">Kuota Hari Ini: <span class="badge bg-danger rounded-pill kuota-value">4</span></p>
                            <div class="mt-auto d-flex gap-2 justify-content-center">
                                <button class="btn btn-primary rounded-pill px-3 btn-daftar">
                                    <i class="bi bi-person-plus-fill me-1"></i>Daftar
                                </button>
                                <button class="btn btn-danger rounded-pill px-3 btn-antrian">
                                    <i class="bi bi-heart-fill me-1"></i>Antrian
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 layanan-card">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="layanan-icon-wrapper bg-secondary bg-opacity-10 mx-auto mb-3">
                                <i class="bi bi-shield-plus text-secondary"></i>
                            </div>
                            <h5 class="fw-bold layanan-nama">Vaksinasi</h5>
                            <p class="text-muted small">Vaksin flu, hepatitis, dan imunisasi lainnya</p>
                            <p class="fw-semibold text-secondary mb-1">Biaya: Rp 175.000</p>
                            <p class="mb-3">Kuota Hari Ini: <span class="badge bg-secondary rounded-pill kuota-value">12</span></p>
                            <div class="mt-auto d-flex gap-2 justify-content-center">
                                <button class="btn btn-primary rounded-pill px-3 btn-daftar">
                                    <i class="bi bi-person-plus-fill me-1"></i>Daftar
                                </button>
                                <button class="btn btn-danger rounded-pill px-3 btn-antrian">
                                    <i class="bi bi-heart-fill me-1"></i>Antrian
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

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
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-danger rounded-pill" id="btnKosongkan">
                        <i class="bi bi-trash me-1"></i>Kosongkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==== FORM INPUT ==== -->
    <section id="form-pasien" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2 rounded-pill mb-2">
                    <i class="bi bi-pencil-square me-1"></i>Input Data
                </span>
                <h2 class="fw-bold section-title mt-2">Tambah Data Pasien</h2>
                <p class="text-muted mx-auto" style="max-width: 480px;">Masukkan data pasien baru ke dalam sistem</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="card border-0 shadow rounded-4 form-card">
                        <div class="card-body p-4 p-lg-5">
                            <form id="formPasien">
                                <div class="row g-4">

                                    <!-- Nama Pasien -->
                                    <div class="col-md-6">
                                        <label for="namaPasien" class="form-label fw-semibold">
                                            <i class="bi bi-person-fill me-1 text-primary"></i>Nama Pasien
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="namaPasien"
                                            placeholder="Masukkan nama lengkap" required>
                                        <div class="invalid-feedback">Nama pasien wajib diisi.</div>
                                    </div>

                                    <!-- Umur -->
                                    <div class="col-md-6">
                                        <label for="umurPasien" class="form-label fw-semibold">
                                            <i class="bi bi-calendar3-fill me-1 text-primary"></i>Umur
                                        </label>
                                        <input type="number" class="form-control form-control-lg" id="umurPasien"
                                            placeholder="Masukkan umur" min="0" max="150" required>
                                        <div class="invalid-feedback">Umur wajib diisi (0-150).</div>
                                    </div>

                                    <!-- Jenis Kelamin -->
                                    <div class="col-md-6">
                                        <label for="jenisKelamin" class="form-label fw-semibold">
                                            <i class="bi bi-gender-ambiguous me-1 text-primary"></i>Jenis Kelamin
                                        </label>
                                        <select class="form-select form-select-lg" id="jenisKelamin" required>
                                            <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                        <div class="invalid-feedback">Jenis kelamin wajib dipilih.</div>
                                    </div>

                                    <!-- Nomor Telepon -->
                                    <div class="col-md-6">
                                        <label for="noTelepon" class="form-label fw-semibold">
                                            <i class="bi bi-telephone-fill me-1 text-primary"></i>Nomor Telepon
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="noTelepon"
                                            placeholder="Contoh: 0812-3456-7890" required>
                                        <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
                                    </div>

                                    <!-- Keluhan -->
                                    <div class="col-12">
                                        <label for="keluhan" class="form-label fw-semibold">
                                            <i class="bi bi-chat-left-text-fill me-1 text-primary"></i>Keluhan
                                        </label>
                                        <textarea class="form-control form-control-lg" id="keluhan" rows="4"
                                            placeholder="Deskripsikan keluhan pasien secara singkat..."
                                            required></textarea>
                                        <div class="invalid-feedback">Keluhan wajib diisi.</div>
                                    </div>

                                    <!-- Tombol Submit -->
                                    <div class="col-12 d-flex justify-content-center gap-3 mt-4 pt-2">
                                        <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
                                            <i class="bi bi-save-fill me-2"></i>Simpan Data
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">
                                            <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

</body>

</html>