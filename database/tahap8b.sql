-- ==========================================================
-- TAHAP 8B — Kegiatan (status), Pengumuman, dan Komunitas
-- Jalankan sekali di database db_himti.
-- ==========================================================

-- 1) Status artikel kegiatan: draft / published
ALTER TABLE tbl_kegiatan
  ADD COLUMN status ENUM('draft', 'published') NOT NULL DEFAULT 'published' AFTER tanggal;

-- 2) Pengumuman
CREATE TABLE IF NOT EXISTS tbl_pengumuman (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  kategori VARCHAR(80) NOT NULL DEFAULT 'Umum',
  isi TEXT NOT NULL,
  gambar VARCHAR(150) NULL,
  penulis VARCHAR(100) NOT NULL,
  tanggal DATE NOT NULL,
  status ENUM('draft', 'published') NOT NULL DEFAULT 'published',
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3) Komunitas HMTI
CREATE TABLE IF NOT EXISTS tbl_komunitas (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  gambar VARCHAR(150) NULL,
  tautan VARCHAR(255) NULL,
  urutan TINYINT NOT NULL DEFAULT 0,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4) Data contoh pengumuman (hanya jika belum ada)
INSERT INTO tbl_pengumuman (judul, kategori, isi, penulis, tanggal, status)
SELECT * FROM (
  SELECT
    'Open Recruitment Pengurus HMTI 2026' AS judul,
    'Open Recruitment' AS kategori,
    'HMTI membuka pendaftaran pengurus baru untuk periode 2026. Pendaftaran terbuka bagi seluruh mahasiswa Program Studi Teknologi Informasi. Silakan lengkapi berkas dan ikuti tahapan seleksi sesuai jadwal yang akan diumumkan.' AS isi,
    'Admin HMTI' AS penulis,
    '2026-10-10' AS tanggal,
    'published' AS status
) AS tmp
WHERE NOT EXISTS (
  SELECT 1 FROM tbl_pengumuman WHERE judul = 'Open Recruitment Pengurus HMTI 2026'
);

INSERT INTO tbl_pengumuman (judul, kategori, isi, penulis, tanggal, status)
SELECT * FROM (
  SELECT
    'Pendaftaran Lomba Desain UI/UX Antar Mahasiswa' AS judul,
    'Lomba' AS kategori,
    'Dalam rangka mendorong kreativitas mahasiswa, HMTI mengadakan lomba desain UI/UX antar mahasiswa. Informasi lengkap mengenai tema, ketentuan, dan hadiah dapat dilihat pada poster resmi HMTI.' AS isi,
    'Departemen RISTEK' AS penulis,
    '2026-10-15' AS tanggal,
    'published' AS status
) AS tmp
WHERE NOT EXISTS (
  SELECT 1 FROM tbl_pengumuman WHERE judul = 'Pendaftaran Lomba Desain UI/UX Antar Mahasiswa'
);

-- 5) Data contoh komunitas (hanya jika belum ada)
INSERT INTO tbl_komunitas (nama, deskripsi, tautan, urutan)
SELECT * FROM (
  SELECT
    'Ultras HMTI' AS nama,
    'Komunitas pendukung yang menjaga semangat, kekompakan, dan kebersamaan seluruh anggota HMTI di setiap kegiatan.' AS deskripsi,
    '#' AS tautan,
    1 AS urutan
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tbl_komunitas WHERE nama = 'Ultras HMTI');

INSERT INTO tbl_komunitas (nama, deskripsi, tautan, urutan)
SELECT * FROM (
  SELECT
    'KOMUTI' AS nama,
    'Komunitas multimedia dan kreativitas Teknologi Informasi: tempat belajar desain, fotografi, videografi, dan produksi konten.' AS deskripsi,
    '#' AS tautan,
    2 AS urutan
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tbl_komunitas WHERE nama = 'KOMUTI');

INSERT INTO tbl_komunitas (nama, deskripsi, tautan, urutan)
SELECT * FROM (
  SELECT
    'HMTI Esports' AS nama,
    'Wadah bagi mahasiswa yang memiliki minat di bidang game dan esports untuk berlatih, berkompetisi, dan membangun tim.' AS deskripsi,
    '#' AS tautan,
    3 AS urutan
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tbl_komunitas WHERE nama = 'HMTI Esports');
