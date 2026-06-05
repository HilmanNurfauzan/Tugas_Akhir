@extends('layouts.main')

@section('title', 'Data Produk Obat – Klinik Mitra Sejahtera')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <style>
        .product-image-preview {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--product-border, #dee2e6);
        }
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .modal-header {
            background-color: var(--product-hero-bg, #0d6efd);
            color: white;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }
        .modal-header .btn-close {
            filter: invert(1) grayscale(1) brightness(2);
        }
    </style>
@endpush

@section('content')

{{-- ===== HERO BANNER ===== --}}
<section class="product-hero py-4">
    <div class="container position-relative">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                    <i class="bi bi-capsule text-white"></i>
                </div>
                <div>
                    <h1 class="product-hero-title mb-0 text-white fw-bold">Data Produk Obat</h1>
                    <p class="product-hero-subtitle mb-0 text-white-50">Manajemen stok obat & produk kesehatan — Klinik Mitra Sejahtera</p>
                </div>
            </div>
            @if(Auth::user()->role === 'admin')
                <button class="btn btn-light rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
                </button>
            @endif
        </div>
    </div>
</section>

{{-- ===== CONTENT ===== --}}
<section class="product-section py-4">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Pemberitahuan:</strong> Mohon periksa kembali form pengisian Anda.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ===== STAT CARDS ===== --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="stat-card p-3 rounded-4 shadow-sm bg-white border d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary p-3 rounded-3"><i class="bi bi-box-seam fs-3"></i></div>
                    <div>
                        <div class="stat-label text-muted small">Total Produk</div>
                        <div class="stat-value fw-bold fs-3">{{ $stats['totalProduk'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card p-3 rounded-4 shadow-sm bg-white border d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success p-3 rounded-3"><i class="bi bi-tags fs-3"></i></div>
                    <div>
                        <div class="stat-label text-muted small">Total Kategori</div>
                        <div class="stat-value fw-bold fs-3">{{ $stats['totalKategori'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card p-3 rounded-4 shadow-sm bg-white border d-flex align-items-center gap-3">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger p-3 rounded-3"><i class="bi bi-exclamation-triangle fs-3"></i></div>
                    <div>
                        <div class="stat-label text-muted small">Stok Minim (<= 50)</div>
                        <div class="stat-value fw-bold fs-3">{{ $stats['stokMinim'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== FILTER BAR ===== --}}
        <div class="filter-card mb-4 bg-white p-3 rounded-4 border shadow-sm">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold mb-1" for="searchProduk">
                        <i class="bi bi-search me-1 text-primary"></i>Cari Produk
                    </label>
                    <input type="text" id="searchProduk" class="form-control rounded-3"
                           placeholder="Nama produk atau kategori...">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold mb-1" for="filterKategori">
                        <i class="bi bi-tags me-1 text-primary"></i>Kategori
                    </label>
                    <select id="filterKategori" class="form-select rounded-3">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button class="btn btn-outline-secondary w-100 rounded-3 py-2" id="btnResetFilter" type="button">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>

        {{-- ===== TABEL PRODUK ===== --}}
        <div class="table-card bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table mb-0 align-middle" id="tabelProduk">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50px;" class="ps-4">#</th>
                            <th style="width:70px;">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            @if(Auth::user()->role === 'admin')
                                <th style="width:180px;" class="pe-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="bodyProduk">
                        @forelse ($products as $index => $product)
                        <tr data-kategori="{{ $product->kategori }}">
                            <td class="text-muted fw-semibold ps-4">{{ $index + 1 }}</td>
                            <td>
                                @if ($product->gambar)
                                    <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="product-image-preview">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded-3 text-muted" style="width:45px; height:45px;">
                                        <i class="bi bi-capsule-pill fs-5"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $product->nama_produk }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                                    <i class="bi bi-tag me-1"></i>{{ $product->kategori }}
                                </span>
                            </td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($product->stok > 50)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i>{{ $product->stok }} Pcs
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $product->stok }} Pcs (Minim)
                                    </span>
                                @endif
                            </td>
                            @if(Auth::user()->role === 'admin')
                                <td class="pe-4 text-center">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-edit"
                                            data-id="{{ $product->id }}"
                                            data-nama="{{ $product->nama_produk }}"
                                            data-kategori="{{ $product->kategori }}"
                                            data-harga="{{ $product->harga }}"
                                            data-stok="{{ $product->stok }}">
                                        <i class="bi bi-pencil-fill me-1"></i>Edit
                                    </button>
                                    <form action="{{ route('product.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="bi bi-trash-fill me-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role === 'admin' ? 7 : 6 }}">
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-muted"></i>
                                    <p class="mb-0 fw-semibold">Belum ada data produk</p>
                                    <small>Data produk/obat akan muncul di sini setelah ditambahkan.</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-top bg-light">
                <small class="text-muted">
                    Menampilkan <span id="jumlahTampil" class="fw-bold text-primary">{{ $products->count() }}</span>
                    dari <span class="fw-bold">{{ $products->count() }}</span> produk
                </small>
            </div>
        </div>

    </div>
</section>

@if(Auth::user()->role === 'admin')
{{-- ===== MODAL TAMBAH PRODUK ===== --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-plus-circle me-2"></i> Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="tambah_nama" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" class="form-control rounded-3" id="tambah_nama" name="nama_produk" required placeholder="Contoh: Amoxicillin 500mg">
                    </div>
                    <div class="mb-3">
                        <label for="tambah_kategori" class="form-label fw-semibold">Kategori</label>
                        <input type="text" class="form-control rounded-3" id="tambah_kategori" name="kategori" required placeholder="Contoh: Antibiotik">
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label for="tambah_harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" class="form-control rounded-3" id="tambah_harga" name="harga" required min="0" placeholder="0">
                        </div>
                        <div class="col">
                            <label for="tambah_stok" class="form-label fw-semibold">Stok</label>
                            <input type="number" class="form-control rounded-3" id="tambah_stok" name="stok" required min="0" placeholder="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="tambah_gambar" class="form-label fw-semibold">Gambar Produk</label>
                        <input type="file" class="form-control rounded-3" id="tambah_gambar" name="gambar" accept="image/*">
                        <small class="text-muted">Maks. 2MB (jpg, jpeg, png, gif)</small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===== MODAL EDIT PRODUK ===== --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="modalEditLabel"><i class="bi bi-pencil-square me-2"></i> Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: none;"></button>
            </div>
            <form id="formEdit" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_nama" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" class="form-control rounded-3" id="edit_nama" name="nama_produk" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_kategori" class="form-label fw-semibold">Kategori</label>
                        <input type="text" class="form-control rounded-3" id="edit_kategori" name="kategori" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label for="edit_harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" class="form-control rounded-3" id="edit_harga" name="harga" required min="0">
                        </div>
                        <div class="col">
                            <label for="edit_stok" class="form-label fw-semibold">Stok</label>
                            <input type="number" class="form-control rounded-3" id="edit_stok" name="stok" required min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_gambar" class="form-label fw-semibold">Gambar Baru (Opsional)</label>
                        <input type="file" class="form-control rounded-3" id="edit_gambar" name="gambar" accept="image/*">
                        <small class="text-muted">Maks. 2MB (jpg, jpeg, png, gif). Biarkan kosong jika tidak ingin diubah.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 text-dark"><i class="bi bi-save me-1"></i> Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
    <script src="{{ asset('js/product.js') }}" defer></script>
    @if(Auth::user()->role === 'admin')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const btnEdit = document.querySelectorAll('.btn-edit');
                const formEdit = document.getElementById('formEdit');
                const editNama = document.getElementById('edit_nama');
                const editKategori = document.getElementById('edit_kategori');
                const editHarga = document.getElementById('edit_harga');
                const editStok = document.getElementById('edit_stok');
                const modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));

                btnEdit.forEach(button => {
                    button.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        const nama = this.getAttribute('data-nama');
                        const kategori = this.getAttribute('data-kategori');
                        const harga = this.getAttribute('data-harga');
                        const stok = this.getAttribute('data-stok');

                        formEdit.action = `/data-produk/${id}/update`;
                        editNama.value = nama;
                        editKategori.value = kategori;
                        editHarga.value = Math.round(harga);
                        editStok.value = stok;

                        modalEdit.show();
                    });
                });
            });
        </script>
    @endif
@endpush
