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

---

### 1. **index.php**

Di bagian atas file, terdapat pemanggilan `session_start()` untuk menginisialisasi session PHP, kemudian variabel `$is_logged_in` digunakan untuk mengecek apakah pengguna sudah memiliki session aktif atau belum. Variabel ini dimanfaatkan pada bagian navbar untuk menentukan apakah yang ditampilkan adalah tombol **Login** (jika belum login) atau informasi **username** beserta tombol **Logout** (jika sudah login). Pengecekan dilakukan menggunakan `isset($_SESSION['logged_in'])` dan membandingkan nilainya dengan `true`.

### 2. **login.php**

Halaman login dengan menampilkan form autentikasi untuk mengakses fitur-fitur terproteksi pada sistem. Pada bagian PHP di awal file, dilakukan pengecekan session terlebih dahulu: jika pengguna sudah login (`$_SESSION['logged_in'] === true`), maka akan langsung di-redirect ke `index.php` menggunakan `header('Location: index.php')` agar tidak perlu login ulang. Pesan error login diambil dari `$_SESSION['login_error']` yang dikirimkan oleh controller `proses_login.php`. Setelah pesan error diambil, variabel session tersebut langsung dihapus menggunakan `unset()` agar pesan tidak muncul berulang kali saat halaman di-refresh.

Fitur **Remember Me** diimplementasikan dengan membaca cookie `remember_user` menggunakan `$_COOKIE['remember_user']`. Jika cookie tersebut ada, maka field username pada form akan otomatis terisi dengan nilai yang tersimpan di cookie, dan checkbox Remember Me akan otomatis tercentang. Nilai cookie di-escape menggunakan `htmlspecialchars()` dengan parameter `ENT_QUOTES` dan `UTF-8` untuk mencegah serangan XSS.

Form login mengirimkan data ke `controller/proses_login.php` menggunakan method `POST`. Pesan error ditampilkan menggunakan komponen **Bootstrap Alert** (`alert-danger`) yang dilengkapi tombol dismiss.

### 3. **data-pasien.php**

Pada bagian awal file, terdapat pengecekan session menggunakan `$_SESSION['logged_in']`. Jika pengguna belum login, maka akan langsung di-redirect ke halaman `login.php` menggunakan `header('Location: login.php')` diikuti `exit` untuk menghentikan eksekusi script.Pada navbar, ditampilkan username pengguna yang sedang login beserta tombol Logout yang mengarah ke `controller/logout.php`.

### 4. **controller/proses_login.php**

File controller untuk memproses logika autentikasi login secara terpisah dari halaman tampilan. Pertama, file ini memvalidasi bahwa request yang masuk menggunakan method `POST` melalui pengecekan `$_SERVER['REQUEST_METHOD']`. Jika bukan POST (misalnya pengguna mengakses URL controller secara langsung di browser), maka akan di-redirect kembali ke halaman login.

Kredensial divalidasi secara **hardcode** dengan mencocokkan nilai `$_POST['username']` dan `$_POST['password']` terhadap variabel `$valid_username` (`admin`) dan `$valid_password` (`admin123`). Jika login **berhasil**, maka session diinisialisasi dengan menyimpan `$_SESSION['logged_in'] = true` dan `$_SESSION['username']` berisi username pengguna. Selanjutnya, jika checkbox Remember Me dicentang (`$_POST['remember']`), maka cookie `remember_user` akan dibuat menggunakan `setcookie()` dengan masa berlaku 30 hari (`time() + 86400 * 30`).

Jika login **gagal**, pesan error disimpan ke dalam `$_SESSION['login_error']` lalu pengguna di-redirect kembali ke `login.php`.

### 5. **controller/logout.php**

File controller yang bertugas menangani proses logout pengguna dari sistem. Proses logout dilakukan dalam beberapa tahap: pertama, semua data session dikosongkan dengan `$_SESSION = array()`. Kemudian, cookie session dihapus menggunakan `setcookie()` dengan mengambil parameter cookie dari `session_get_cookie_params()` dan mengeset waktu expired ke masa lalu. Terakhir, session dihancurkan sepenuhnya menggunakan `session_destroy()`. Setelah proses logout selesai, pengguna di-redirect ke halaman login (`login.php`) menggunakan `header('Location: ../login.php')`.
