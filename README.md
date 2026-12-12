# LibraryHub - UAS Rekayasa Web (Universitas Pamulang)

Aplikasi web **Data Buku Perpustakaan** (NIM berakhiran **1**) memakai **Laravel** (PHP 8.3+), MySQL, Bootstrap 5, JavaScript, dan DataTables.

| | |
|---|---|
| Nama | Virizky Putra Zharidho |
| NIM | 251011700201 |
| Kelas | 03SIFM003 |
| Nama project | `crud_uas_251011700201` |
| Nama database | `db_uas_251011700201` |

## Cara menjalankan (Laragon / XAMPP)

1. Pastikan **PHP 8.3+**, **Composer**, dan **MySQL** aktif.
2. Buka terminal di folder project, lalu:

```bash
composer install              # lewati jika folder vendor sudah ada
```

3. Buat database kosong **`db_uas_251011700201`** (phpMyAdmin, collation `utf8mb4_unicode_ci`).
   Pengaturan koneksi sudah ada di file `.env` (user `root`, password kosong). Jika tidak ada `.env`, salin dari `.env.example` lalu jalankan `php artisan key:generate`.
4. Jalankan:

```bash
php artisan migrate --seed    # membuat tabel + akun admin + 12 buku contoh
php artisan storage:link      # WAJIB, agar gambar hasil upload tampil
php artisan serve
```

5. Buka:
   - Website publik : http://localhost:8000
   - Login admin    : http://localhost:8000/login

**Akun admin (dari seeder, password disimpan dalam bentuk hash):**

| Username | Password |
|---|---|
| `admin` | `admin123` |

Menjalankan tes otomatis: `php artisan test` (16 tes: CRUD, validasi, login/logout, export PDF).

## Kesesuaian dengan ketentuan soal

| Ketentuan dosen | Implementasi |
|---|---|
| Laravel 12 ke atas, PHP 8.3+ | Laravel 13 (sama dengan project tempe), PHP ^8.3 |
| Tanpa Filament/Livewire/Jetstream/Breeze/Nova/Voyager | Tidak dipakai. Login dibuat manual (`LoginController` + middleware bawaan `auth`) |
| Frontend publik tanpa login, informatif, Bootstrap, responsif | `resources/views/publik/*`, satu halaman dengan menu Pintu Masuk, Rak Buku, Ruang Baca, Tentang Kami, Hubungi, plus halaman detail buku |
| Backend setelah login, CRUD lengkap | `BukuController` (`index, create, show, store, edit, update, destroy`), route `admin/*` dilindungi middleware `auth` |
| Kolom wajib: ID Buku, Gambar, Judul Buku, Penulis, Penerbit, Tahun Terbit | Tabel `books`: `id_buku`, `gambar`, `judul_buku`, `penulis`, `penerbit`, `tahun_terbit` |
| Kolom tambahan (opsional) | `kategori`, `status`, `stok`, `sinopsis`, `is_populer` |
| Validasi input di Controller + redirect | `BukuController::aturan()` / `pesan()` / `atribut()`, redirect ke daftar buku dengan notifikasi |
| Export PDF laporan | DomPDF: `admin/laporan/cetak` (buka di tab baru) dan `admin/laporan/unduh` (unduh) |
| Login memakai tabel `users` (username + password) | Migration `users`: `name`, `username`, `password` (hash bcrypt) |
| DataTables pada daftar data | `public/DataTables` (lokal), cari, pagination, jumlah data per halaman, filter kategori |
| Nama project / database | `crud_uas_251011700201` / `db_uas_251011700201` |

## Struktur penting

| Bagian | File |
|---|---|
| Route | `routes/web.php` |
| Controller | `app/Http/Controllers/` (`BerandaController`, `LoginController`, `DashboardController`, `BukuController`, `LaporanController`) |
| Model | `app/Models/Buku.php` (tabel `books`), `User.php` |
| Pembantu upload gambar | `app/Support/BerkasGambar.php` |
| Migration | `database/migrations/` (`users`, `books`) |
| Seeder | `database/seeders/` (`UserSeeder`, `BukuSeeder`) |
| View publik / admin | `resources/views/publik`, `resources/views/admin`, `resources/views/auth` |
| Template PDF | `resources/views/admin/laporan/pdf-buku.blade.php` |
| Teks identitas (alamat, kontak, tentang) | `config/libraryhub.php` |
| CSS / JS | `public/css`, `public/js` (Bootstrap dan DataTables sudah lokal, tidak butuh npm) |

## Catatan

- Upload gambar: JPG/JPEG/PNG/WEBP, maksimal 2 MB, disimpan di `storage/app/public/buku`. File lama otomatis terhapus saat gambar diganti atau data dihapus.
- Sampul 12 buku contoh dibuat sendiri (ilustrasi tipografi), bukan sampul asli. Data penulis/penerbit/tahun hanya contoh, silakan ubah dari halaman admin.
- Foto ruang baca di `public/images/perpustakaan.jpg`. Ganti file itu untuk mengubah gambar hero.
- Font memakai Google Fonts (butuh internet); jika offline otomatis memakai font cadangan.
- Untuk membuat file `.sql`: phpMyAdmin -> pilih database -> Export -> SQL.
