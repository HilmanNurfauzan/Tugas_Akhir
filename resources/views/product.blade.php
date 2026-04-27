@extends('layouts.app')

@section('title', 'Data Produk Obat – Klinik Mitra Sejahtera')

@section('nav-links')
    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}">
            <i class="bi bi-house-door me-1"></i>Beranda
        </a>
    </li>
    @auth
        <li class="nav-item">
            <a class="nav-link" href="{{ route('pasien.index') }}">
                <i class="bi bi-people me-1"></i>Data Pasien
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('product.index') }}">
                <i class="bi bi-capsule me-1"></i>Data Produk
            </a>
        </li>
    @endauth
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endpush

@section('content')

{{-- ===== HERO BANNER ===== --}}
<section class="product-hero">
    <div class="container position-relative">
        <div class="d-flex align-items-center gap-3 mb-2">
            <div style="width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                <i class="bi bi-capsule text-white"></i>
            </div>
            <div>
                <h1 class="product-hero-title mb-0">Data Produk Obat</h1>
                <p class="product-hero-subtitle mb-0">Manajemen stok obat & produk kesehatan — Klinik Mitra Sejahtera</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== CONTENT ===== --}}
<section class="product-section">
    <div class="container">

        {{-- ===== STAT CARDS ===== --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="stat-label">Total Produk</div>
                        <div class="stat-value">{{ $stats['totalProduk'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon teal"><i class="bi bi-tags"></i></div>
                    <div>
                        <div class="stat-label">Kategori</div>
                        <div class="stat-value">{{ $stats['totalKategori'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="bi bi-building"></i></div>
                    <div>
                        <div class="stat-label">Merek</div>
                        <div class="stat-value">{{ $stats['totalBrand'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></div>
                    <div>
                        <div class="stat-label">Stok Minim</div>
                        <div class="stat-value">{{ $stats['stokMinim'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== FILTER BAR ===== --}}
        <div class="filter-card mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold mb-1" for="searchProduk">
                        <i class="bi bi-search me-1"></i>Cari Produk
                    </label>
                    <input type="text" id="searchProduk" class="form-control"
                           placeholder="Nama produk atau deskripsi...">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold mb-1" for="filterKategori">
                        <i class="bi bi-tags me-1"></i>Kategori
                    </label>
                    <select id="filterKategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->nama_category }}">{{ $cat->nama_category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold mb-1" for="filterBrand">
                        <i class="bi bi-building me-1"></i>Merek
                    </label>
                    <select id="filterBrand" class="form-select">
                        <option value="">Semua Merek</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->nama_brand }}">{{ $brand->nama_brand }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button class="btn btn-outline-secondary w-100 rounded-3" id="btnResetFilter" type="button">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>

        {{-- ===== TABEL PRODUK ===== --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="table mb-0" id="tabelProduk">
                    <thead>
                        <tr>
                            <th style="width:50px;">#</th>
                            <th>Produk / Obat</th>
                            <th>Kategori</th>
                            <th>Merek</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                        </tr>
                    </thead>
                    <tbody id="bodyProduk">
                        @forelse ($products as $index => $product)
                        <tr data-kategori="{{ $product->category->nama_category ?? '' }}"
                            data-brand="{{ $product->brand->nama_brand ?? '' }}">
                            <td class="text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-start gap-2">
                                    <div class="product-icon-wrap mt-1">
                                        <i class="bi bi-capsule-pill"></i>
                                    </div>
                                    <div>
                                        <div class="product-name">{{ $product->nama_product }}</div>
                                        <div class="product-desc">{{ $product->deskripsi }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-category">
                                    <i class="bi bi-tag me-1"></i>{{ $product->category->nama_category ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-brand">
                                    <i class="bi bi-building me-1"></i>{{ $product->brand->nama_brand ?? '-' }}
                                </span>
                            </td>
                            <td class="harga-text">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($product->stok > 50)
                                    <span class="badge-stok-ok">
                                        <i class="bi bi-check-circle me-1"></i>{{ $product->stok }}
                                    </span>
                                @else
                                    <span class="badge-stok-minim">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $product->stok }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $product->satuan }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-inbox d-block"></i>
                                    <p class="mb-0 fw-semibold">Belum ada data produk</p>
                                    <small>Data produk/obat akan muncul di sini setelah ditambahkan.</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer tabel ---- --}}
            <div class="px-4 py-3 border-top" style="border-color:var(--product-border)!important;background:var(--product-card-bg);">
                <small class="text-muted">
                    Menampilkan <span id="jumlahTampil" class="fw-bold text-primary">{{ $products->count() }}</span>
                    dari <span class="fw-bold">{{ $products->count() }}</span> produk
                </small>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/product.js') }}" defer></script>
@endpush
