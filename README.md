# Sistem Peminjaman Peralatan Laboratorium (Laravel 12)

Proyek Ujian Akhir Semester (UAS) Gasal TA 2025/2026 — **Pemrograman Web Lanjut**  
Fakultas Teknologi Informasi, Program Studi Informatika, Universitas Kristen Duta Wacana.

- **Nama:** Alphantius Vincent
- **NIM:** 71230967
- **Nama Basis Data:** `db_uas_71230967`
- **Laporan Dokumentasi UAS (PDF):** [`Laporan_UAS_PWL_71230967_Alphantius_Vincent.pdf`](./Laporan_UAS_PWL_71230967_Alphantius_Vincent.pdf)
- **Berkas Ekspor Basis Data (SQL):** [`database/db_uas_71230967.sql`](./database/db_uas_71230967.sql)

## Fitur Utama
1. **Otentikasi (Laravel Breeze — Blade with Alpine):** Login, registrasi anggota baru, manajemen profil, logout, serta redirect otomatis berdasarkan peran (`admin` / `anggota`).
2. **Otorisasi Berbasis Peran & Kepemilikan Data:** `RoleMiddleware` (`role:admin` & `role:admin,anggota`), tampilan navigasi & tombol aksi kondisional, serta pembatasan akses data milik sendiri (`HTTP 403` saat mengakses data anggota lain atau rute khusus admin).
3. **CRUD & Integritas Stok Antar Tabel (`users`, `peralatan`, `transaksi_peminjaman`):** Validasi kecukupan stok, pengurangan stok otomatis saat peminjaman, pemulihan stok otomatis saat pengembalian/penghapusan transaksi aktif menggunakan `DB::transaction()` dan `lockForUpdate()`, serta pencarian dan filter status/kondisi.
4. **Laporan PDF (`barryvdh/laravel-dompdf`):** Ekspor laporan rekapitulasi peminjaman format A4 Landscape sesuai hak akses peran pengguna.

## Cara Menjalankan Proyek
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
*(Berkas ekspor basis data juga tersedia langsung pada `database/db_uas_71230967.sql`).*

## Akun Uji
| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@lab.test` | `password123` |
| **Anggota 1** | `vincent@lab.test` | `password123` |
| **Anggota 2** | `nadia@lab.test` | `password123` |
