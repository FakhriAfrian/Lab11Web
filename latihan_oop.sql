-- Praktikum 11 - Fakhri Afrian (312410074). Impor lewat phpMyAdmin > Import.
-- PERHATIAN: impor ulang menghapus dan membuat ulang tabel.
-- Sudah punya data Praktikum 10? Pakai migration_p11.sql, bukan file ini.
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;
DROP TABLE IF EXISTS artikel;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE buku (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  judul      VARCHAR(150) NOT NULL,
  penulis    VARCHAR(100) NOT NULL,
  kategori   VARCHAR(30)  NOT NULL,
  harga      INT UNSIGNED NOT NULL DEFAULT 0,
  stok       INT UNSIGNED NOT NULL DEFAULT 0,
  cover      VARCHAR(60)  NOT NULL DEFAULT 'cover-default.png',
  deskripsi  VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(60) NOT NULL UNIQUE,
  keterangan VARCHAR(200) NOT NULL DEFAULT ''
);
CREATE TABLE artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  kategori_id INT NOT NULL,
  status ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
  tag VARCHAR(100) NOT NULL DEFAULT '',
  isi TEXT NOT NULL,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

INSERT INTO buku (judul, penulis, kategori, harga, stok, cover, deskripsi) VALUES
('Pengantar Ilmu Komunikasi', 'Tim Penyusun UT', 'Buku Ajar', 180000, 548, 'pengantar_komunikasi.jpg',
 'Membahas konsep dasar komunikasi, unsur-unsur proses komunikasi, serta bentuk komunikasi antarpribadi, kelompok, dan massa.'),
('Manajemen Keuangan', 'Tim Penyusun UT', 'Buku Ajar', 220000, 392, 'manajemen_keuangan.jpg',
 'Pengantar pengelolaan keuangan perusahaan: analisis laporan keuangan, nilai waktu uang, dan keputusan investasi.'),
('Kepemimpinan', 'Tim Penyusun UT', 'Buku Ajar', 150000, 278, 'kepemimpinan.jpg',
 'Teori dan praktik kepemimpinan dalam organisasi, meliputi gaya kepemimpinan, motivasi, dan pengambilan keputusan.'),
('Mikrobiologi Dasar', 'Tim Penyusun UT', 'Buku Ajar', 200000, 165, 'mikrobiologi.jpg',
 'Dasar-dasar mikrobiologi: struktur dan fisiologi mikroorganisme serta peranannya bagi kehidupan.'),
('Perkembangan Anak Usia Dini', 'Tim Penyusun UT', 'Buku Ajar', 250000, 204, 'paud_perkembangan.jpg',
 'Tahap perkembangan fisik, kognitif, bahasa, dan sosial-emosional anak usia dini beserta implikasinya bagi pendidikan.'),
('Pemrograman Web dengan PHP', 'Agung Nugroho', 'Modul', 95000, 15, 'cover-default.png',
 'Modul praktikum PHP dasar hingga modular: template, function, routing, dan koneksi database MySQL.');

INSERT INTO kategori (nama, keterangan) VALUES
('Pemrograman', 'Materi bahasa pemrograman'),
('Kampus', 'Kegiatan dan informasi kampus');
INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('Mengenal OOP di PHP', 1, 'terbit', 'PHP, OOP', 'Class adalah cetakan, object adalah hasil cetakannya.');
