# Aplikasi Buku Tamu Digital - MPP Kabupaten Banyuasin

Aplikasi web berbasis PHP Native dan MySQL untuk pencatatan tamu serta pengolahan rekap data tamu di Mal Pelayanan Publik (MPP) Kabupaten Banyuasin.

## Fitur Utama
- **Form Tamu Publik:** Pengisian data tamu secara mandiri oleh pengunjung.
- **Daftar Loket Sesuai MPP Banyuasin:** Pilihan loket/layanan terintegrasi.
- **Login Admin & Security Session:** Proteksi halaman rekap data khusus petugas/admin.
- **Filter Tanggal & Export Excel:** Penyaringan laporan data tamu berdasarkan rentang tanggal dan unduh format Excel (.xls).
- **Manajemen Admin:** Fitur untuk menambah akun petugas/admin baru.

## Spesifikasi & Requirements
- **PHP Version:** 7.4 / 8.0+
- **Database:** MySQL / MariaDB
- **Framework CSS:** Bootstrap 5 (via CDN)

## Cara Instalasi / Deployment di Server
1. Clone / download repositori ini ke folder server (contoh: `public_html` atau `htdocs`).
2. Buat database baru di MySQL server (contoh: `db_buku_tamu`).
3. Import file database `db_buku_tamu.sql` yang tersedia di dalam repositori ini.
4. Sesuaikan konfigurasi database pada file `koneksi.php`:
   ```php
   $host = "localhost";
   $user = "USERNAME_DATABASE_HOSTING";
   $pass = "PASSWORD_DATABASE_HOSTING";
   $db   = "NAMA_DATABASE_HOSTING";