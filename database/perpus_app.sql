CREATE DATABASE IF NOT EXISTS perpus_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpus_app;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS denda; DROP TABLE IF EXISTS pengembalian; DROP TABLE IF EXISTS peminjaman; DROP TABLE IF EXISTS buku; DROP TABLE IF EXISTS users; DROP TABLE IF EXISTS anggota;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE anggota (
 id_anggota INT AUTO_INCREMENT PRIMARY KEY,
 nomor_anggota VARCHAR(30) NOT NULL UNIQUE,
 nama VARCHAR(120) NOT NULL,
 alamat TEXT,
 no_telepon VARCHAR(30),
 email VARCHAR(120) NOT NULL UNIQUE,
 status_keanggotaan ENUM('aktif','diblokir') NOT NULL DEFAULT 'aktif',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 email VARCHAR(120) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','anggota') NOT NULL,
 anggota_id INT NULL,
 aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_user_anggota FOREIGN KEY (anggota_id) REFERENCES anggota(id_anggota) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE buku (
 id_buku INT AUTO_INCREMENT PRIMARY KEY,
 id_admin INT NULL,
 judul VARCHAR(200) NOT NULL,
 pengarang VARCHAR(150) NOT NULL,
 penerbit VARCHAR(150),
 tahun_terbit SMALLINT,
 kategori VARCHAR(80),
 stok INT NOT NULL DEFAULT 0,
 lokasi_rak VARCHAR(30),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_buku_admin FOREIGN KEY (id_admin) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
 id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
 id_anggota INT NOT NULL,
 id_admin INT NULL,
 id_buku INT NOT NULL,
 tanggal_pinjam DATE NOT NULL,
 tanggal_jatuh_tempo DATE NOT NULL,
 tanggal_kembali DATE NULL,
 status ENUM('menunggu','dipinjam','dikembalikan','ditolak') NOT NULL DEFAULT 'dipinjam',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_pinjam_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota),
 CONSTRAINT fk_pinjam_admin FOREIGN KEY (id_admin) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT fk_pinjam_buku FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
) ENGINE=InnoDB;

CREATE TABLE pengembalian (
 id_pengembalian INT AUTO_INCREMENT PRIMARY KEY,
 id_admin INT NULL,
 id_peminjaman INT NOT NULL UNIQUE,
 tanggal_kembali DATE NOT NULL,
 keterlambatan_hari INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_kembali_admin FOREIGN KEY (id_admin) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT fk_kembali_pinjam FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id_peminjaman)
) ENGINE=InnoDB;

CREATE TABLE denda (
 id_denda INT AUTO_INCREMENT PRIMARY KEY,
 id_admin INT NULL,
 id_pengembalian INT NOT NULL UNIQUE,
 jumlah_denda DECIMAL(12,2) NOT NULL DEFAULT 0,
 status_bayar ENUM('belum_bayar','lunas') NOT NULL DEFAULT 'belum_bayar',
 tanggal_bayar DATE NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_denda_admin FOREIGN KEY (id_admin) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT fk_denda_kembali FOREIGN KEY (id_pengembalian) REFERENCES pengembalian(id_pengembalian)
) ENGINE=InnoDB;

INSERT INTO anggota(nomor_anggota,nama,alamat,no_telepon,email,status_keanggotaan) VALUES
('AGT001','Budi Santoso','Surabaya','081234567890','budi@example.com','aktif'),
('AGT002','Siti Rahma','Sidoarjo','081298765432','siti@example.com','aktif');

INSERT INTO users(nama,username,email,password,role,anggota_id,aktif) VALUES
('Administrator','admin','admin@perpus.local','$2y$12$M9ejQg2MAyEVNwBcexSmD.Xrx6urketDd0EMTEkTdtxRh5AtcGXpi','admin',NULL,1),
('Budi Santoso','anggota','budi@example.com','$2y$12$wvC3g5huCoDVq4v5Mx3MPufFCrtTZNCpfVzzkGRS1eBeKODRrem62','anggota',1,1);

INSERT INTO buku(id_admin,judul,pengarang,penerbit,tahun_terbit,kategori,stok,lokasi_rak) VALUES
(1,'Analisis dan Perancangan Sistem','Kendall & Kendall','Indeks',2019,'Sistem Informasi',4,'A-01'),
(1,'Pemrograman Web dengan PHP dan MySQL','Budi Raharjo','Informatika',2022,'Teknologi',5,'A-02'),
(1,'Basis Data','Abdul Kadir','Andi',2020,'Teknologi',3,'A-03'),
(1,'Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005,'Novel',6,'B-01'),
(1,'Bumi Manusia','Pramoedya Ananta Toer','Hasta Mitra',1980,'Novel',2,'B-02'),
(1,'Manajemen Perpustakaan Digital','Sutarno NS','Sagung Seto',2021,'Manajemen',4,'C-01');

INSERT INTO peminjaman(id_anggota,id_admin,id_buku,tanggal_pinjam,tanggal_jatuh_tempo,status) VALUES
(1,1,1,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 7 DAY),'dipinjam');
UPDATE buku SET stok=stok-1 WHERE id_buku=1;
