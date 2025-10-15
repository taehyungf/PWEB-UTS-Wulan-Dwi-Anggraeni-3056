CREATE DATABASE IF NOT EXISTS `rekrutmen_ormawa`
USE `rekrutmen_ormawa`;


DROP TABLE IF EXISTS `divisi`;
CREATE TABLE IF NOT EXISTS `divisi` (
  `id_divisi` int NOT NULL AUTO_INCREMENT,
  `nama_divisi` varchar(100) NOT NULL,
  `deskripsi` text,
  `kuota` int NOT NULL DEFAULT '5',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_divisi`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


INSERT INTO `divisi` (`id_divisi`, `nama_divisi`, `deskripsi`, `kuota`, `created_at`, `updated_at`) VALUES
	(1, 'Media dan Teknologi', 'Mengelola media sosial dan publikasi organisasi', 10, '2025-10-15 05:19:22', '2025-10-15 05:52:28'),
	(2, 'Acara', 'Bertanggung jawab atas perencanaan dan pelaksanaan event', 8, '2025-10-15 05:19:22', '2025-10-15 05:49:19'),
	(3, 'Keuangan', 'Mengelola administrasi dan keuangan organisasi', 5, '2025-10-15 05:19:22', '2025-10-15 05:49:09'),
	(4, 'Hubungan Masyarakat', 'Menjalin kerjasama dengan pihak eksternal', 7, '2025-10-15 05:19:22', '2025-10-15 05:48:58');


DROP TABLE IF EXISTS `jadwal_wawancara`;
CREATE TABLE IF NOT EXISTS `jadwal_wawancara` (
  `id_jadwal` int NOT NULL AUTO_INCREMENT,
  `id_pendaftar` int NOT NULL,
  `tanggal_wawancara` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `lokasi` varchar(200) NOT NULL,
  `pewawancara` varchar(100) DEFAULT NULL,
  `catatan` text,
  `status_wawancara` varchar(20) DEFAULT 'Terjadwal',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jadwal`),
  KEY `id_pendaftar` (`id_pendaftar`),
  CONSTRAINT `jadwal_wawancara_ibfk_1` FOREIGN KEY (`id_pendaftar`) REFERENCES `pendaftar` (`id_pendaftar`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


INSERT INTO `jadwal_wawancara` (`id_jadwal`, `id_pendaftar`, `tanggal_wawancara`, `waktu_mulai`, `waktu_selesai`, `lokasi`, `pewawancara`, `catatan`, `status_wawancara`, `created_at`, `updated_at`) VALUES
	(1, 1, '2025-10-18', '11:00:00', '11:30:00', 'Ruang Kuliah B1', 'Ivana', '', 'Terjadwal', '2025-10-15 05:19:22', '2025-10-15 06:53:14'),
	(2, 2, '2025-10-20', '10:00:00', '10:30:00', 'Ruang Kuliah B1', 'Ivana', '', 'Terjadwal', '2025-10-15 05:19:22', '2025-10-15 06:52:22'),
	(3, 3, '2025-10-18', '13:00:00', '13:30:00', 'Ruang Kuliah B1', 'Bintang', '', 'Terjadwal', '2025-10-15 05:19:22', '2025-10-15 06:54:35'),
	(4, 4, '2025-10-18', '14:00:00', '14:30:00', 'Ruang Kuliah B1', 'Bintang', '', 'Terjadwal', '2025-10-15 06:55:20', '2025-10-15 06:55:20');


DROP TABLE IF EXISTS `pendaftar`;
CREATE TABLE IF NOT EXISTS `pendaftar` (
  `id_pendaftar` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telepon` varchar(15) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `id_divisi` int DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pendaftar`),
  UNIQUE KEY `nim` (`nim`),
  KEY `id_divisi` (`id_divisi`),
  CONSTRAINT `pendaftar_ibfk_1` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id_divisi`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


INSERT INTO `pendaftar` (`id_pendaftar`, `nim`, `nama_lengkap`, `email`, `no_telepon`, `jurusan`, `semester`, `id_divisi`, `status`, `created_at`, `updated_at`) VALUES
	(1, '242410103020', 'Davina Rosal', 'r.davvvvvv@email.com', '081234567890', 'Informatika', 3, 1, 'Menunggu', '2025-10-15 05:19:22', '2025-10-15 06:35:23'),
	(2, '242410102026', 'Varenti Aye', 'ayeeeee@email.com', '081234567891', 'Teknologi Informasi', 3, 2, 'Menunggu', '2025-10-15 05:19:22', '2025-10-15 06:03:43'),
	(3, '242410103014', 'Nafifis Salsabila', 'nafffff29@email.com', '081234567892', 'Informatika', 5, 3, 'Menunggu', '2025-10-15 05:19:22', '2025-10-15 06:02:08'),
	(4, '242410103002', 'Novia Nurra', 'nurra54321@email.com', '081234567893', 'Informatika', 3, 3, 'Menunggu', '2025-10-15 05:19:22', '2025-10-15 06:00:17'),
	(5, '242410101008', 'Ryan Alviansyah', 'ryaaan.alv16@email.com', '081237849323', 'Sistem Informasi', 3, 2, 'Menunggu', '2025-10-15 13:16:12', '2025-10-15 13:16:12');

