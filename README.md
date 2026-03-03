## Deskripsi File

1. **index.html**
   - Halaman utama website Klinik Mitra Sejahtera.
   - Berisi navbar (dengan tombol Dark Mode & Antrian Saya), hero section, statistik, **card layanan klinik** (dengan tombol Daftar & Antrian), form input pasien, modal antrian, dan footer.

2. **data-pasien.html**
   - Halaman khusus untuk menampilkan dan mengelola data pasien.
   - Terdapat header, mini statistik, search/filter bar, tabel pasien, pagination, modal antrian, dan footer.

3. **css/style.css**
   - File CSS eksternal untuk styling custom seluruh halaman.
   - Mengatur warna, layout, responsif, tampilan premium, serta **dark mode theme**.

4. **javascript/script.js**
   - File JavaScript eksternal berisi seluruh logika interaktivitas website.
   - Penjelasan fungsi-fungsi di bawah.

5. **assets/**
   - Folder untuk file gambar atau aset tambahan.

## Fungsi-fungsi JavaScript

### 1. Dark Mode / Light Mode (`localStorage`)

- **`applyTheme(theme)`** — Menerima parameter `"dark"` atau `"light"`, lalu mengubah atribut `data-theme` pada `<html>` dan mengganti ikon tombol (bulan ↔ matahari).
- **Event listener `btnTheme`** — Saat tombol diklik, membaca tema saat ini, membaliknya, menyimpan ke `localStorage`, dan menerapkan tema baru.

### 2. Pengelolaan Kuota Layanan (Event & Logic)

- **`tombolDaftar.forEach(...)`** — Menggunakan event listener `click` pada setiap tombol Daftar di card layanan. Saat diklik, mengambil elemen kuota dari card induk menggunakan `closest()`, mengurangi angka kuota 1 secara real-time, menampilkan `alert()` konfirmasi, dan menonaktifkan tombol jika kuota habis.

### 3. Antrian Saya / Wishlist

- **`getAntrian()`** — Mengambil data antrian dari `sessionStorage` dan mengembalikan array JavaScript menggunakan `JSON.parse()`. Jika belum ada, return `[]`.
- **`saveAntrian(arr)`** — Menyimpan array antrian ke `sessionStorage` dalam format JSON.
- **`updateBadge()`** — Memperbarui angka badge pada tombol Antrian Saya di navbar. Jika kosong, badge disembunyikan.
- **`renderAntrian()`** — Merender ulang daftar item di dalam modal menggunakan `createElement()` dan `appendChild()`. Setiap item memiliki tombol hapus individu.
- **`removeFromAntrian(index)`** — Menghapus satu item dari antrian berdasarkan index menggunakan `splice()`, lalu memperbarui sessionStorage, badge, dan tampilan modal. (Fitur Bonus)
- **Event listener `.btn-antrian`** — Saat diklik, mengecek duplikasi lalu menambahkan nama layanan ke `sessionStorage` dan mengupdate badge.
- **Event listener `btnKosongkan`** — Menghapus seluruh antrian dari `sessionStorage` dan mereset tampilan.
- **Event listener `show.bs.modal`** — Merender ulang daftar antrian setiap kali modal dibuka agar data selalu sinkron.
