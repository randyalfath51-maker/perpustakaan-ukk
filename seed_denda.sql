-- =============================================
-- SEED DATA UNTUK TES DENDA
-- =============================================

USE `perpustakaan`;

-- 1. Tambah User dan Anggota baru
-- Menghapus data lama jika ada (opsional, untuk memudahkan tes berulang)
DELETE FROM `transaksi` WHERE `kode_transaksi` LIKE 'TRX-202604-%';
DELETE FROM `anggota` WHERE `id` IN (2, 3, 4);
DELETE FROM `users` WHERE `id` IN (2, 3, 4);

-- Tambah User
INSERT INTO `users` (`id`, `email`, `password`, `role`, `status`) VALUES
(2, 'ali@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active'),
(3, 'budi@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active'),
(4, 'citra@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active');
-- Password: password (default hash bcrypt)

-- Tambah Anggota
INSERT INTO `anggota` (`id`, `user_id`, `no_anggota`, `nama_lengkap`, `kelas`, `no_hp`, `alamat`) VALUES
(2, 2, 'ANG-002', 'Ali Bin Abi', 'X-IPA-1', '081234567891', 'Jl. Merdeka No. 1'),
(3, 3, 'ANG-003', 'Budi Hartono', 'XI-IPS-2', '081234567892', 'Jl. Sudirman No. 10'),
(4, 4, 'ANG-004', 'Citra Kirana', 'XII-IPA-3', '081234567893', 'Jl. Gatot Subroto No. 5');

-- 2. Tambah Transaksi dengan Denda (Denda = 2000 per hari sesuai Transaksi_model)

-- Kasus 1: User Ali - Telat 1 Hari (Buku: Laskar Pelangi)
-- Pinjam: 2026-04-01 | Rencana: 2026-04-08 | Kembali: 2026-04-09 | Denda: 1 x 2000 = 2000
INSERT INTO `transaksi` (`kode_transaksi`, `anggota_id`, `buku_id`, `tgl_pinjam`, `tgl_kembali_rencana`, `tgl_kembali_aktual`, `status`, `denda`, `status_denda`, `admin_id`) VALUES
('TRX-202604-0001', 2, 1, '2026-04-01', '2026-04-08', '2026-04-09', 'dikembalikan', 2000, 'belum_bayar', 1);

-- Kasus 2: User Budi - Telat 4 Hari (Buku: Bumi Manusia)
-- Pinjam: 2026-04-01 | Rencana: 2026-04-08 | Kembali: 2026-04-12 | Denda: 4 x 2000 = 8000
INSERT INTO `transaksi` (`kode_transaksi`, `anggota_id`, `buku_id`, `tgl_pinjam`, `tgl_kembali_rencana`, `tgl_kembali_aktual`, `status`, `denda`, `status_denda`, `admin_id`) VALUES
('TRX-202604-0002', 3, 2, '2026-04-01', '2026-04-08', '2026-04-12', 'dikembalikan', 8000, 'belum_bayar', 1);

-- Kasus 3: User Citra - Denda di Beberapa Buku
-- Buku A (Sapiens): Telat 4 Hari
-- Pinjam: 2026-04-01 | Rencana: 2026-04-08 | Kembali: 2026-04-12 | Denda: 4 x 2000 = 8000
INSERT INTO `transaksi` (`kode_transaksi`, `anggota_id`, `buku_id`, `tgl_pinjam`, `tgl_kembali_rencana`, `tgl_kembali_aktual`, `status`, `denda`, `status_denda`, `admin_id`) VALUES
('TRX-202604-0003', 4, 3, '2026-04-01', '2026-04-08', '2026-04-12', 'dikembalikan', 8000, 'belum_bayar', 1);

-- Buku B (Clean Code): Telat 1 Hari (Status Masih Dipinjam)
-- Pinjam: 2026-04-05 | Rencana: 2026-04-12 | Kembali: NULL (Asumsi hari ini 2026-04-13) | Denda: 1 x 2000 = 2000
INSERT INTO `transaksi` (`kode_transaksi`, `anggota_id`, `buku_id`, `tgl_pinjam`, `tgl_kembali_rencana`, `tgl_kembali_aktual`, `status`, `denda`, `status_denda`, `admin_id`) VALUES
('TRX-202604-0004', 4, 4, '2026-04-05', '2026-04-12', NULL, 'dipinjam', 2000, 'belum_bayar', 1);

-- Kasus Tambahan: User Ali - Telat 1 Hari (Status Sudah Bayar)
INSERT INTO `transaksi` (`kode_transaksi`, `anggota_id`, `buku_id`, `tgl_pinjam`, `tgl_kembali_rencana`, `tgl_kembali_aktual`, `status`, `denda`, `status_denda`, `admin_id`) VALUES
('TRX-202604-0005', 2, 5, '2026-04-02', '2026-04-09', '2026-04-10', 'dikembalikan', 2000, 'sudah_bayar', 1);
