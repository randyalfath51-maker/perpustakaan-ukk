-- =============================================
-- DATABASE PERPUSTAKAAN - CodeIgniter 3
-- =============================================

CREATE DATABASE IF NOT EXISTS `perpustakaan` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `perpustakaan`;

-- =============================================
-- TABLE: users
-- =============================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: anggota (member profile linked to user)
-- =============================================
CREATE TABLE `anggota` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `no_anggota` varchar(20) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_anggota` (`no_anggota`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_anggota_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: kategori
-- =============================================
CREATE TABLE `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: buku
-- =============================================
CREATE TABLE `buku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kategori_id` int(11) DEFAULT NULL,
  `kode_buku` varchar(30) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(150) NOT NULL,
  `penerbit` varchar(150) NOT NULL,
  `tahun_terbit` year DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_tersedia` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `rak` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_buku` (`kode_buku`),
  KEY `fk_buku_kategori` (`kategori_id`),
  CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- TABLE: transaksi (peminjaman)
-- =============================================
CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_transaksi` varchar(30) NOT NULL,
  `anggota_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali_rencana` date NOT NULL,
  `tgl_kembali_aktual` date DEFAULT NULL,
  `status` enum('menunggu','dipinjam','dikembalikan','ditolak') NOT NULL DEFAULT 'menunggu',
  `denda` int(11) NOT NULL DEFAULT 0,
  `status_denda` enum('tidak_ada','belum_bayar','sudah_bayar') NOT NULL DEFAULT 'tidak_ada',
  `catatan` text DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  KEY `fk_transaksi_anggota` (`anggota_id`),
  KEY `fk_transaksi_buku` (`buku_id`),
  KEY `fk_transaksi_admin` (`admin_id`),
  CONSTRAINT `fk_transaksi_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`),
  CONSTRAINT `fk_transaksi_buku` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`),
  CONSTRAINT `fk_transaksi_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- SEED DATA
-- =============================================

-- Admin default: admin@perpus.com / admin123
INSERT INTO `users` (`email`, `password`, `role`, `status`) VALUES
('admin@perpus.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');
-- Password: password (bcrypt)

INSERT INTO `users` (`email`, `password`, `role`, `status`) VALUES
('admin2@perpus.com', '$2y$10$TKh8H1.PyfvsI1kTTVsQOuBiM5Hmf/hLCAtXi4rVbLJPdU.5Np.Ci', 'admin', 'active');
-- Password: admin123

-- Update admin1 with correct hash for 'admin123'
UPDATE `users` SET `password` = '$2y$10$TKh8H1.PyfvsI1kTTVsQOuBiM5Hmf/hLCAtXi4rVbLJPdU.5Np.Ci' WHERE id = 1;
DELETE FROM `users` WHERE id = 2;

INSERT INTO `anggota` (`user_id`,`no_anggota`,`nama_lengkap`,`kelas`,`no_hp`,`alamat`) VALUES
(1, 'ADM-001', 'Administrator', '-', '0000000000', 'Kantor Perpustakaan');

-- Kategori buku
INSERT INTO `kategori` (`nama_kategori`, `deskripsi`) VALUES
('Fiksi', 'Buku-buku fiksi dan novel'),
('Non-Fiksi', 'Buku pengetahuan umum'),
('Sains & Teknologi', 'Buku ilmu pengetahuan dan teknologi'),
('Sejarah', 'Buku-buku sejarah'),
('Pendidikan', 'Buku-buku pelajaran dan pendidikan'),
('Agama', 'Buku-buku keagamaan'),
('Bahasa', 'Buku-buku bahasa dan sastra'),
('Ekonomi', 'Buku-buku ekonomi dan bisnis');

-- Sample buku
INSERT INTO `buku` (`kategori_id`,`kode_buku`,`judul`,`pengarang`,`penerbit`,`tahun_terbit`,`isbn`,`stok`,`stok_tersedia`,`deskripsi`,`rak`) VALUES
(1,'BK-001','Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005,'978-979-1227-52-3',5,5,'Novel inspiratif tentang anak-anak Belitung yang berjuang untuk mendapatkan pendidikan.','A1'),
(1,'BK-002','Bumi Manusia','Pramoedya Ananta Toer','Hasta Mitra',1980,'978-979-407-058-3',3,3,'Kisah cinta Minke di zaman kolonial Belanda.','A2'),
(2,'BK-003','Sapiens: Riwayat Singkat Umat Manusia','Yuval Noah Harari','KPG',2017,'978-602-424-741-4',4,4,'Perjalanan umat manusia dari zaman prasejarah hingga modern.','B1'),
(3,'BK-004','Clean Code','Robert C. Martin','Prentice Hall',2008,'978-0-13-235088-4',2,2,'Panduan menulis kode yang bersih dan mudah dipelihara.','C1'),
(5,'BK-005','Matematika SMA Kelas X','Tim Penyusun','Erlangga',2020,'978-602-298-900-1',10,10,'Buku pelajaran matematika untuk SMA kelas X.','D1'),
(4,'BK-006','Sejarah Indonesia Modern','M.C. Ricklefs','Gadjah Mada University Press',2010,'978-979-420-225-2',3,3,'Sejarah Indonesia dari abad ke-15 hingga saat ini.','E1'),
(2,'BK-007','Atomic Habits','James Clear','Gramedia',2019,'978-602-06-3929-4',5,5,'Panduan membangun kebiasaan baik dan menghilangkan kebiasaan buruk.','B2'),
(7,'BK-008','Kamus Besar Bahasa Indonesia','Tim Penyusun','Balai Pustaka',2016,'978-979-407-000-2',2,2,'Kamus resmi bahasa Indonesia edisi terbaru.','F1');
