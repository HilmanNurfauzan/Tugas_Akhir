@extends('layouts.app')

@section('title', 'Data Pasien - Klinik Mitra Sejahtera')

@section('nav-links')
    <li class="nav-item">
        <a class="nav-link px-3" href="{{ route('home') }}">
            <i class="bi bi-house-door-fill me-1"></i>Home
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active px-3" aria-current="page" href="{{ route('pasien.index') }}">
            <i class="bi bi-clipboard-data-fill me-1"></i>Data Pasien
        </a>
    </li>
@endsection

@section('content')

    <!-- ===================== PAGE HEADER ===================== -->
    <section class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" class="text-white-50">Home</a>
                            </li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Data Pasien</li>
                        </ol>
                    </nav>
                    <h1 class="fw-bold text-white mb-1">
                        <i class="bi bi-people-fill me-2"></i>Data Pasien
                    </h1>
                    <p class="text-white-50 mb-0">Kelola dan pantau seluruh data pasien klinik</p>
                </div>
                <div class="col-auto d-none d-md-block">
                    <a href="{{ route('home') }}#form-pasien"
                        class="btn btn-light btn-lg rounded-pill px-4 fw-semibold">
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
                                <h4 class="fw-bold mb-0">{{ $stats['total'] }}</h4>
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
                                <h4 class="fw-bold mb-0">{{ $stats['sudahDiperiksa'] }}</h4>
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
                                <h4 class="fw-bold mb-0">{{ $stats['menunggu'] }}</h4>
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
                                <h4 class="fw-bold mb-0">{{ $stats['dalamPemeriksaan'] }}</h4>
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
                                <i class="bi bi-list-ul me-1"></i>{{ $stats['total'] }} Data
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
                            @forelse ($pasienList as $index => $pasien)
                                @php
                                    $inisial = collect(explode(' ', $pasien->nama))
                                                ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                                ->take(2)
                                                ->implode('');
                                    $colors = ['primary','danger','info','success','warning','secondary'];
                                    $color  = $colors[$index % count($colors)];
                                @endphp
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-{{ $color }} bg-opacity-10 text-{{ $color }} me-2">
                                                {{ $inisial }}
                                            </div>
                                            <div>
                                                <span class="fw-semibold">{{ $pasien->nama }}</span>
                                                <small class="d-block text-muted">ID: PSN-{{ str_pad($pasien->id, 3, '0', STR_PAD_LEFT) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $pasien->umur }} th</td>
                                    <td>
                                        @if ($pasien->jenis_kelamin === 'Laki-laki')
                                            <i class="bi bi-gender-male text-primary me-1"></i>Laki-laki
                                        @else
                                            <i class="bi bi-gender-female text-danger me-1"></i>Perempuan
                                        @endif
                                    </td>
                                    <td>{{ $pasien->keluhan }}</td>
                                    <td>{{ $pasien->no_telepon }}</td>
                                    <td class="text-muted small">
                                        {{ \Carbon\Carbon::parse($pasien->created_at)->translatedFormat('d M Y') }}
                                    </td>
                                    <td>
                                        @if ($pasien->status === 'Sudah Diperiksa')
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                                <i class="bi bi-check-circle-fill me-1"></i>Sudah Diperiksa
                                            </span>
                                        @elseif ($pasien->status === 'Menunggu')
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">
                                                <i class="bi bi-hourglass-split me-1"></i>Menunggu
                                            </span>
                                        @else
                                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                                                <i class="bi bi-activity me-1"></i>Dalam Pemeriksaan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data pasien.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <p class="text-muted small mb-0">Menampilkan {{ $stats['total'] }} data pasien</p>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link rounded-start-3" href="#">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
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

@endsection
