CREATE DATABASE IF NOT EXISTS `sika4_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sika4_db`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `role` ENUM('admin','dosen','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
    `foto` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `mahasiswa` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nim` VARCHAR(20) NOT NULL UNIQUE,
    `nama` VARCHAR(100) NOT NULL,
    `prodi` ENUM('Teknik Informatika','Sistem Informasi') NOT NULL DEFAULT 'Sistem Informasi',
    `angkatan` YEAR NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `no_hp` VARCHAR(25) DEFAULT NULL,
    `alamat` VARCHAR(255) DEFAULT NULL,
    `foto` VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS `dosen` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nidn` VARCHAR(20) NOT NULL UNIQUE,
    `nama` VARCHAR(100) NOT NULL,
    `bidang` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `no_hp` VARCHAR(25) DEFAULT NULL,
    `alamat` VARCHAR(255) DEFAULT NULL,
    `foto` VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS `matakuliah` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode` VARCHAR(20) NOT NULL UNIQUE,
    `nama_mk` VARCHAR(120) NOT NULL,
    `sks` TINYINT NOT NULL DEFAULT 3,
    `semester` TINYINT NOT NULL DEFAULT 1,
    `dosen_id` INT DEFAULT NULL,
    FOREIGN KEY (`dosen_id`) REFERENCES `dosen`(`id`) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS `krs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `mahasiswa_id` INT NOT NULL,
    `matakuliah_id` INT NOT NULL,
    `tahun_ajaran` VARCHAR(20) NOT NULL DEFAULT '2026/2027 Ganjil',
    `nilai_huruf` ENUM('A','B','C','D','E','-') DEFAULT '-',
    `status_validasi` ENUM('Draft','Menunggu Validasi','Disetujui','Ditolak') NOT NULL DEFAULT 'Draft',
    `catatan_dosen` VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`matakuliah_id`) REFERENCES `matakuliah`(`id`) ON DELETE CASCADE
);

INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES
('admin', 'admin123', 'Administrator SIKA', 'admin'),
('dosen1', 'dosen123', 'Dr. Budi Santoso, M.Kom.', 'dosen'),
('mhs1', 'mhs123', 'I Made Arya Putra', 'mahasiswa')
ON DUPLICATE KEY UPDATE nama_lengkap = VALUES(nama_lengkap);

INSERT INTO `dosen` (`nidn`, `nama`, `bidang`, `email`, `no_hp`, `alamat`) VALUES
('0812018501', 'Dr. Budi Santoso, M.Kom.', 'Rekayasa Perangkat Lunak', 'budi@kampus.ac.id', '081234567890', 'Denpasar, Bali'),
('0815038802', 'Ni Putu Sari, S.T., M.Cs.', 'Basis Data & Web', 'sari@kampus.ac.id', '081298765432', 'Badung, Bali')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

INSERT INTO `mahasiswa` (`nim`, `nama`, `prodi`, `angkatan`, `email`, `no_hp`, `alamat`) VALUES
('230010001', 'I Made Arya Putra', 'Sistem Informasi', 2023, 'arya@mhs.kampus.ac.id', '085123456789', 'Denpasar, Bali'),
('230010002', 'Ni Luh Dewi Lestari', 'Teknik Informatika', 2023, 'dewi@mhs.kampus.ac.id', '085987654321', 'Gianyar, Bali')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

INSERT INTO `matakuliah` (`kode`, `nama_mk`, `sks`, `semester`, `dosen_id`) VALUES
('SI101', 'Aplikasi Berbasis Platform', 3, 4, 1),
('SI102', 'Basis Data Lanjut', 3, 4, 2),
('SI103', 'Pemrograman Web MVC', 3, 4, 2)
ON DUPLICATE KEY UPDATE nama_mk = VALUES(nama_mk);

INSERT INTO `krs` (`mahasiswa_id`, `matakuliah_id`, `tahun_ajaran`, `nilai_huruf`, `status_validasi`) VALUES
(1, 1, '2026/2027 Ganjil', 'A', 'Disetujui'),
(1, 2, '2026/2027 Ganjil', 'B', 'Menunggu Validasi'),
(2, 1, '2026/2027 Ganjil', 'A', 'Disetujui');
