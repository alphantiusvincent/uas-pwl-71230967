-- ===================================================================
-- Ekspor Basis Data UAS Pemrograman Web Lanjut
-- Nama      : Alphantius Vincent
-- NIM       : 71230967
-- Database  : db_uas_71230967
-- Waktu     : 2026-12-14 02:37:42
-- ===================================================================

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `db_uas_71230967` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_uas_71230967`;

-- --------------------------------------------------------
-- Struktur dari tabel `cache`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur dari tabel `cache_locks`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur dari tabel `failed_jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur dari tabel `job_batches`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur dari tabel `jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur dari tabel `migrations`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `migrations`

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_14_080001_add_peran_to_users_table', 1),
(5, '2026_12_14_080002_create_peralatan_table', 1),
(6, '2026_12_14_080003_create_transaksi_peminjaman_table', 1);

-- --------------------------------------------------------
-- Struktur dari tabel `password_reset_tokens`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Struktur dari tabel `peralatan`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `peralatan`;
CREATE TABLE `peralatan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_alat` varchar(30) NOT NULL,
  `nama_alat` varchar(120) NOT NULL,
  `kategori` varchar(60) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `kondisi` varchar(20) NOT NULL DEFAULT 'baik',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peralatan_kode_alat_unique` (`kode_alat`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `peralatan`

INSERT INTO `peralatan` (`id`, `kode_alat`, `nama_alat`, `kategori`, `stok`, `kondisi`, `created_at`, `updated_at`) VALUES
(1, 'LAB-001', 'Mikrokontroler Arduino Uno R4 WiFi Kit', 'IoT & Embedded', 12, 'baik', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(2, 'LAB-002', 'Router MikroTik hAP ac2 Dual-Band', 'Jaringan Komputer', 8, 'baik', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(3, 'LAB-003', 'Proyektor Epson EB-X51 XGA', 'Multimedia', 4, 'baik', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(4, 'LAB-004', 'Oscilloscope Digital Rigol DS1054Z', 'Elektronika', 3, 'rusak_ringan', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(5, 'LAB-005', 'Raspberry Pi 5 8GB Starter Pack', 'IoT & Embedded', 6, 'baik', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(6, 'LAB-006', 'Logic Analyzer Saleae 8-Channel USB', 'Robotika & Sensor', 5, 'baik', '2026-12-14 08:36:18', '2026-12-14 08:36:37');

-- --------------------------------------------------------
-- Struktur dari tabel `sessions`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `sessions`

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('TlF6PakGEkdAnL1rh55LgZxS6UZlujeiKsfnA03S', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZlcyT0FJYzQ4S3VVV1VKRURHdnRlZ1ZPRDZTV3JVRmp0V01FdGxHSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZXJhbGF0YW4vY3JlYXRlIjtzOjU6InJvdXRlIjtzOjE2OiJwZXJhbGF0YW4uY3JlYXRlIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNGQwMTAzZGViOWZiMDdiN2EzMWRmNWNjYTg3NzBkYjA0NGZmMTc1ZjI1N2IzYjcyOTZjZjFlNDYwMTcxOGM5YiI7fQ==', 1797212201);

-- --------------------------------------------------------
-- Struktur dari tabel `transaksi_peminjaman`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `transaksi_peminjaman`;
CREATE TABLE `transaksi_peminjaman` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `peralatan_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'dipinjam',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaksi_peminjaman_user_id_foreign` (`user_id`),
  KEY `transaksi_peminjaman_peralatan_id_foreign` (`peralatan_id`),
  CONSTRAINT `transaksi_peminjaman_peralatan_id_foreign` FOREIGN KEY (`peralatan_id`) REFERENCES `peralatan` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `transaksi_peminjaman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `transaksi_peminjaman`

INSERT INTO `transaksi_peminjaman` (`id`, `user_id`, `peralatan_id`, `jumlah`, `tanggal_pinjam`, `tanggal_kembali`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 2, '2026-12-12', NULL, 'dipinjam', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(2, 2, 3, 1, '2026-12-10', '2026-12-11', 'dikembalikan', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(3, 3, 2, 2, '2026-12-13', NULL, 'dipinjam', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(4, 3, 5, 1, '2026-12-09', '2026-12-11', 'dikembalikan', '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(5, 2, 6, 2, '2026-12-14', '2026-12-14', 'dikembalikan', '2026-12-14 08:36:31', '2026-12-14 08:36:37');

-- --------------------------------------------------------
-- Struktur dari tabel `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `peran` varchar(20) NOT NULL DEFAULT 'anggota',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data untuk tabel `users`

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `peran`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Laboratorium', 'admin@lab.test', NULL, '$2y$12$uus96e08xnQ6RbtwBrhYKOekapkYTwjN/ELevo7c4i7yjt3HDY8b2', 'admin', NULL, '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(2, 'Alphantius Vincent', 'vincent@lab.test', NULL, '$2y$12$/.0jVHIRYB8olDbAgr0kEe3sbhKolCt5DMZ1YUTEm75DaFJ7kGNk2', 'anggota', NULL, '2026-12-14 08:34:31', '2026-12-14 08:34:31'),
(3, 'Nadia Kusuma', 'nadia@lab.test', NULL, '$2y$12$qn0aEhOA.F7nNf9xGqUsUOA.bjDKiVtAvBO/LBb5yKB/e5vaiXLuK', 'anggota', NULL, '2026-12-14 08:34:31', '2026-12-14 08:34:31');

SET FOREIGN_KEY_CHECKS=1;
COMMIT;
