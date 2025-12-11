-- ============================================
-- DATABASE SIG BUMIHARJO
-- File ini akan membuat database dan semua tabel dari awal
-- ============================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS sig_bumiharjo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sig_bumiharjo;

-- Hapus semua tabel jika ada (dalam urutan yang benar untuk menghindari foreign key constraint)
DROP TABLE IF EXISTS fasilitas;
DROP TABLE IF EXISTS infrastruktur;
DROP TABLE IF EXISTS penggunaan_lahan;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

-- ============================================
-- BUAT TABEL DARI AWAL
-- ============================================

-- Tabel kategori
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel fasilitas
CREATE TABLE fasilitas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  kategori_id INT,
  alamat VARCHAR(255),
  lat DECIMAL(10,7) NOT NULL,
  lng DECIMAL(10,7) NOT NULL,
  deskripsi TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX(lat, lng),
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  email VARCHAR(150) UNIQUE,
  password_hash VARCHAR(255),
  role ENUM('admin','viewer') DEFAULT 'viewer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel infrastruktur
CREATE TABLE infrastruktur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jenis ENUM('jalan', 'jembatan', 'irigasi', 'listrik', 'air', 'telekomunikasi', 'lainnya') NOT NULL,
  kondisi ENUM('baik', 'sedang', 'rusak', 'perlu_perbaikan') DEFAULT 'baik',
  alamat VARCHAR(255),
  geojson LONGTEXT,
  deskripsi TEXT,
  tahun_pembangunan YEAR,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX(jenis),
  INDEX(kondisi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel penggunaan lahan
CREATE TABLE penggunaan_lahan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jenis ENUM('permukiman', 'persawahan', 'perkebunan', 'hutan', 'tambak', 'lahan_kosong', 'lainnya') NOT NULL,
  luas_hektar DECIMAL(10,2),
  geojson LONGTEXT,
  deskripsi TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX(jenis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DATA AWAL
-- ============================================

-- Data kategori (termasuk Ibadah)
INSERT INTO kategori (nama) VALUES
('Kesehatan'),
('Pendidikan'),
('Pelayanan'),
('Ekonomi'),
('Ibadah');

-- Data fasilitas contoh (sesuaikan dengan data yang sudah ada)
INSERT INTO fasilitas (nama, kategori_id, alamat, lat, lng, deskripsi) VALUES
-- Fasilitas Ibadah
('Masjid Baitul Izzah', 5, 'Ngandoro, Bumiharjo, Kec. Keling, Kabupaten Jepara', -6.459324507565324, 110.8364959577895, 'Tempat ibadah'),
('Masjid Baitul Makmur', 5, 'Dusun Krajan, Desa Bumiharjo, Kec. Keling', -6.427561726551948, 110.83513477318485, 'Tempat ibadah'),
('Masjid Beringin Bumiharjo', 5, 'Sekelan, Bumiharjo, Kec. Keling, Kabupaten Jepara, Jawa Tengah 59454', -6.40898954647571, 110.83631591629232, 'Tempat ibadah'),
('GITJ Beji', 5, 'Beji, Bumiharjo, Kec. Keling, Kabupaten Jepara', -6.446053129168162, 110.81398383532229, 'Tempat ibadah'),
-- Fasilitas Pendidikan
('Mi Islamiyah Ngandong', 2, 'Ngandong, Rt. 03/07, Ngandoro, Bumiharjo, Kec. Keling, Kabupaten Jepara', -6.459557066153308, 110.83605133705738, 'Sekolah'),
('SD Negeri 1 Bumiharjo', 2, 'Gebyak, Bumiharjo, Keling, Sidodadi, Bumiharjo, Jepara, Kabupaten Jepara', -6.362205086788014, 110.8977713544042, 'Sekolah dasar'),
('SDN 1 Ngandong', 2, 'Ngandoro, Bumiharjo, Kec. Keling, Kabupaten Jepara', -6.463261021679626, 110.83354594185076, 'Sekolah dasar'),
-- Fasilitas Kesehatan
('Sunat Modern Alma Care', 1, 'Sidoharjo, Bumiharjo, Kec. Keling, Kabupaten Jepara', -6.462021331270145, 110.85480383888603, 'Faskes'),
('Praktek Mandiri Pak Hernadi', 1, 'RT 03 RW 01, Desa Bumiharjo', -6.464608759031368, 110.83687703386926, 'Praktek dokter'),
('Praktek Mandiri Bu Lis', 1, 'Dermayu, Bumiharjo, Kec. Keling, Kabupaten Jepara', -6.475833554866545, 110.83474632699695, 'Praktek dokter'),
-- Fasilitas Pelayanan
('Balai Desa Bumiharjo', 3, 'Jl. Balai Desa No. 1', -6.463604677459617, 110.85373005380617, 'Kantor desa'),
-- Fasilitas Ekonomi


-- ============================================
-- SELESAI
-- ============================================

