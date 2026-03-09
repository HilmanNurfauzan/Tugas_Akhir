<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - Klinik Mitra Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="javascript/script.js" defer></script>
</head>

<body>

    <!-- ===================== NAVBAR ===================== -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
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
                        <a class="nav-link px-3" href="index.php">
                            <i class="bi bi-house-door-fill me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active px-3" aria-current="page" href="data-pasien.php">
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
                    <!-- User Info & Logout -->
                    <li class="nav-item ms-2 d-flex align-items-center">
                        <span class="text-white-50 small me-2 d-none d-lg-inline">
                            <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <a href="controller/logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===================== PAGE HEADER ===================== -->
    <section class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Data Pasien</li>
                        </ol>
                    </nav>
                    <h1 class="fw-bold text-white mb-1">
                        <i class="bi bi-people-fill me-2"></i>Data Pasien
                    </h1>
                    <p class="text-white-50 mb-0">Kelola dan pantau seluruh data pasien klinik</p>
                </div>
                <div class="col-auto d-none d-md-block">
                    <a href="index.php#form-pasien" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold">
                        <i class="bi bi-person-plus-fill me-2"></i>Tambah Pasien Baru
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== STATISTIK MINI ===================== -->
    <section class="py-4">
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
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div>
                                <p class="mb-0 small text-muted fw-medium">Sudah Diperiksa</p>
                                <h4 class="fw-bold mb-0">892</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card mini-stat-card border-0 rounded-4 h-100">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <div class="mini-stat-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div>
                                <p class="mb-0 small text-muted fw-medium">Menunggu</p>
                                <h4 class="fw-bold mb-0">234</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card mini-stat-card border-0 rounded-4 h-100">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <div class="mini-stat-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-activity"></i>
                            </div>
                            <div>
                                <p class="mb-0 small text-muted fw-medium">Dalam Pemeriksaan</p>
                                <h4 class="fw-bold mb-0">122</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== TABEL DATA PASIEN ===================== -->
    <section class="pb-5">
        <div class="container">
            <!-- Search & Filter Bar -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 ps-0"
                                    placeholder="Cari nama pasien, keluhan...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option selected>Semua Status</option>
                                <option>Sudah Diperiksa</option>
                                <option>Menunggu</option>
                                <option>Dalam Pemeriksaan</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select">
                                <option selected>Semua Gender</option>
                                <option>Laki-laki</option>
                                <option>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-2 text-end">
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                <i class="bi bi-list-ul me-1"></i>8 Data
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="table-header">
                                <th class="ps-4 py-3">No</th>
                                <th class="py-3">Nama Pasien</th>
                                <th class="py-3">Umur</th>
                                <th class="py-3">Jenis Kelamin</th>
                                <th class="py-3">Keluhan</th>
                                <th class="py-3">No. Telepon</th>
                                <th class="py-3">Tanggal</th>
                                <th class="py-3 pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4 fw-semibold">1</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-primary bg-opacity-10 text-primary me-2">AF</div>
                                        <div>
                                            <span class="fw-semibold">Ahmad Fauzi</span>
                                            <small class="d-block text-muted">ID: PSN-001</small>
                                        </div>
                                    </div>
                                </td>
                                <td>34 th</td>
                                <td><i class="bi bi-gender-male text-primary me-1"></i>Laki-laki</td>
                                <td>Demam tinggi dan batuk</td>
                                <td>0812-3456-7890</td>
                                <td class="text-muted small">24 Feb 2026</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle-fill me-1"></i>Sudah Diperiksa</span></td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">2</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-danger bg-opacity-10 text-danger me-2">SN</div>
                                        <div>
                                            <span class="fw-semibold">Siti Nurhaliza</span>
                                            <small class="d-block text-muted">ID: PSN-002</small>
                                        </div>
                                    </div>
                                </td>
                                <td>28 th</td>
                                <td><i class="bi bi-gender-female text-danger me-1"></i>Perempuan</td>
                                <td>Sakit kepala berulang</td>
                                <td>0856-1234-5678</td>
                                <td class="text-muted small">24 Feb 2026</td>
                                <td><span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">
                                        <i class="bi bi-hourglass-split me-1"></i>Menunggu</span></td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">3</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-info bg-opacity-10 text-info me-2">BS</div>
                                        <div>
                                            <span class="fw-semibold">Budi Santoso</span>
                                            <small class="d-block text-muted">ID: PSN-003</small>
                                        </div>
                                    </div>
                                </td>
                                <td>45 th</td>
                                <td><i class="bi bi-gender-male text-primary me-1"></i>Laki-laki</td>
                                <td>Nyeri sendi lutut</td>
                                <td>0878-9012-3456</td>
                                <td class="text-muted small">23 Feb 2026</td>
                                <td><span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                                        <i class="bi bi-activity me-1"></i>Dalam Pemeriksaan</span></td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">4</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-success bg-opacity-10 text-success me-2">DA</div>
                                        <div>
                                            <span class="fw-semibold">Dewi Anggraini</span>
                                            <small class="d-block text-muted">ID: PSN-004</small>
                                        </div>
                                    </div>
                                </td>
                                <td>22 th</td>
                                <td><i class="bi bi-gender-female text-danger me-1"></i>Perempuan</td>
                                <td>Alergi kulit</td>
                                <td>0813-5678-9012</td>
                                <td class="text-muted small">23 Feb 2026</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle-fill me-1"></i>Sudah Diperiksa</span></td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">5</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-warning bg-opacity-10 text-warning me-2">RS</div>
                                        <div>
                                            <span class="fw-semibold">Rina Susanti</span>
                                            <small class="d-block text-muted">ID: PSN-005</small>
                                        </div>
                                    </div>
                                </td>
                                <td>31 th</td>
                                <td><i class="bi bi-gender-female text-danger me-1"></i>Perempuan</td>
                                <td>Gangguan pencernaan</td>
                                <td>0821-4567-8901</td>
                                <td class="text-muted small">22 Feb 2026</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle-fill me-1"></i>Sudah Diperiksa</span></td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">6</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-primary bg-opacity-10 text-primary me-2">HW</div>
                                        <div>
                                            <span class="fw-semibold">Hendra Wijaya</span>
                                            <small class="d-block text-muted">ID: PSN-006</small>
                                        </div>
                                    </div>
                                </td>
                                <td>52 th</td>
                                <td><i class="bi bi-gender-male text-primary me-1"></i>Laki-laki</td>
                                <td>Tekanan darah tinggi</td>
                                <td>0857-6789-0123</td>
                                <td class="text-muted small">22 Feb 2026</td>
                                <td><span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">
                                        <i class="bi bi-hourglass-split me-1"></i>Menunggu</span></td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">7</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-info bg-opacity-10 text-info me-2">MP</div>
                                        <div>
                                            <span class="fw-semibold">Maya Putri</span>
                                            <small class="d-block text-muted">ID: PSN-007</small>
                                        </div>
                                    </div>
                                </td>
                                <td>19 th</td>
                                <td><i class="bi bi-gender-female text-danger me-1"></i>Perempuan</td>
                                <td>Flu dan radang tenggorokan</td>
                                <td>0838-9012-3456</td>
                                <td class="text-muted small">21 Feb 2026</td>
                                <td><span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                                        <i class="bi bi-activity me-1"></i>Dalam Pemeriksaan</span></td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-semibold">8</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-success bg-opacity-10 text-success me-2">AP</div>
                                        <div>
                                            <span class="fw-semibold">Andi Prasetyo</span>
                                            <small class="d-block text-muted">ID: PSN-008</small>
                                        </div>
                                    </div>
                                </td>
                                <td>40 th</td>
                                <td><i class="bi bi-gender-male text-primary me-1"></i>Laki-laki</td>
                                <td>Kontrol rutin diabetes</td>
                                <td>0819-0123-4567</td>
                                <td class="text-muted small">21 Feb 2026</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle-fill me-1"></i>Sudah Diperiksa</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <p class="text-muted small mb-0">Menampilkan 1 - 8 dari 1.248 data pasien</p>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link rounded-start-3" href="#">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">...</a></li>
                        <li class="page-item"><a class="page-link" href="#">156</a></li>
                        <li class="page-item">
                            <a class="page-link rounded-end-3" href="#">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <!-- ==== MODAL ANTRIAN SAYA ==== -->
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

    <!-- ===================== FOOTER ===================== -->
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