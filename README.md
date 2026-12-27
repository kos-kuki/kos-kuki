# Kos Kuki

**Sistem Informasi Manajemen Rumah Kos Berbasis Web**

Kos Kuki merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan rumah kos, mulai dari pengelolaan kamar, data penghuni, pemesanan kamar, hingga pencatatan tagihan dan pembayaran.

## Teknologi yang Digunakan

- Laravel 13
- PHP
- MySQL
- Blade Template
- Bootstrap 5
- Laravel Breeze
- Vite

## Hak Akses Pengguna

Aplikasi dirancang dengan empat jenis peran pengguna:

- **Pemilik:** mengelola data dan mengakses fitur khusus pemilik.
- **Penjaga:** membantu pengelolaan operasional rumah kos.
- **Penghuni:** pengguna yang telah menjadi penghuni kos.
- **Calon Penghuni:** pengguna yang dapat mengajukan pemesanan kamar.

## Fitur yang Telah Dikembangkan

- Autentikasi dan login pengguna.
- Pengaturan peran dan hak akses pengguna.
- Dashboard pengelolaan rumah kos.
- Pengelolaan data kamar.
- Pengelolaan data penghuni.
- Pengelolaan akun pengguna.
- Pengajuan pemesanan kamar.
- Struktur data pembayaran pemesanan dan halaman verifikasi pembayaran.
- Pembuatan tagihan bulanan.
- Halaman daftar pembayaran bulanan.

**Catatan:** Beberapa fitur masih dalam tahap pengembangan dan belum seluruh alur operasionalnya diuji secara menyeluruh.

## Struktur Proyek

Proyek ini dikembangkan menggunakan struktur standar Laravel, dengan direktori utama:

- `app/` — model, controller, dan logika aplikasi.
- `database/` — migration, seeder, dan factory.
- `resources/` — tampilan Blade dan aset frontend.
- `routes/` — pengaturan rute aplikasi.
- `public/` — file publik aplikasi.
- `tests/` — berkas pengujian.

## Cara Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone [URL_REPOSITORY]
   ```

2. Masuk ke direktori proyek:

   ```bash
   cd KosFazrina
   ```

3. Instal dependensi:

   ```bash
   composer install
   npm install
   ```

4. Salin file konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Atur koneksi database MySQL pada file `.env`.

7. Jalankan migration:

   ```bash
Sebelum menjalankan seeder, atur OWNER_EMAIL dan OWNER_PASSWORD pada file .env untuk membuat akun pemilik.
   php artisan migrate --seed
   ```

8. Jalankan aplikasi:

   ```bash
   npm run build
   php artisan serve
   ```

9. Buka alamat berikut pada browser:

   ```text
   http://127.0.0.1:8000
   ```

## Pengembang

Proyek ini dikembangkan sebagai bagian dari tugas akademik Program Studi Sistem Informasi, Universitas Islam Negeri Sumatera Utara.

## Status Proyek

Proyek ini merupakan pengembangan sistem informasi manajemen rumah kos berbasis web. Dokumentasi dan pengembangan selanjutnya dapat disesuaikan dengan kebutuhan sistem.