# Sistem Informasi Perpustakaan

## Deskripsi Aplikasi
Aplikasi web **Sistem Informasi Perpustakaan** berbasis Laravel untuk mengelola data buku, anggota, dan transaksi peminjaman buku. Aplikasi ini dibangun sebagai tugas mata kuliah Penerapan teknologi internet.

## Fitur Utama
- **Login** — Autentikasi petugas perpustakaan
- **Dashboard** — Ringkasan data (total buku, stok, anggota, peminjaman aktif) dan 5 peminjaman terbaru
- **CRUD Buku** — Tambah, lihat, edit, hapus, dan cari data buku
- **CRUD Anggota** — Tambah, lihat, edit, dan hapus data anggota
- **CRUD Peminjaman** — Tambah peminjaman, kembalikan buku, edit, dan hapus data peminjaman
- **Manajemen Stok** — Stok buku otomatis berkurang saat dipinjam dan bertambah saat dikembalikan

## Teknologi yang Digunakan
- **PHP 8.x**
- **Laravel 13**
- **MySQL** (via Laragon)
- **Bootstrap 5.3** (CDN)
- **Blade Template Engine**

## Cara Menjalankan Aplikasi

1. **Clone repository:**
   ```bash
   git clone <url-repository> perpustakaan
   cd perpustakaan
   ```

2. **Install dependensi:**
   ```bash
   composer install
   ```

3. **Salin file environment:**
   ```bash
   cp .env.example .env
   ```

4. **Atur konfigurasi database di file `.env`:**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_perpus
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

6. **Jalankan migration (jika tabel belum dibuat):**
   ```bash
   php artisan migrate
   ```

7. **Jalankan seeder:**
   ```bash
   php artisan db:seed
   ```

8. **Jalankan server:**
   ```bash
   php artisan serve
   ```

9. **Akses aplikasi di browser:**
   ```
   http://localhost:8000
   ```

## Akun Login Default
| Email | Password |
|---|---|
| admin@perpustakaan.com | password123 |

## Anggota Kelompok
| No | Nama | NIM |
|---|---|---|
| 1 | *Galih Prastiyo* | *10124131* |
| 2 | *Jody Jersey I.S* | *10124147* |
