-- ==========================================================
-- TAHAP 9–10 — Suara Mahasiswa, Kas, Absensi, Inventaris,
-- Peminjaman, dan Pengajuan Surat.
-- Jalankan sekali pada database db_himti.
-- ==========================================================

-- 1) Suara Mahasiswa
CREATE TABLE IF NOT EXISTS tbl_suara_mahasiswa (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NULL,
  nim VARCHAR(20) NULL,
  email VARCHAR(100) NULL,
  pesan TEXT NOT NULL,
  anonim TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('baru', 'dibaca', 'selesai') NOT NULL DEFAULT 'baru',
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2) Uang kas per pengurus
CREATE TABLE IF NOT EXISTS tbl_kas (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  user_id INT(11) NOT NULL,
  tanggal DATE NOT NULL,
  keterangan VARCHAR(200) NOT NULL,
  jenis ENUM('masuk', 'keluar') NOT NULL DEFAULT 'masuk',
  nominal DECIMAL(12,2) NOT NULL DEFAULT 0,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES tbl_user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3) Absensi
CREATE TABLE IF NOT EXISTS tbl_absensi_sesi (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  tanggal DATE NOT NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tbl_absensi_kehadiran (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  sesi_id INT(11) NOT NULL,
  user_id INT(11) NOT NULL,
  status ENUM('hadir', 'izin', 'sakit', 'alfa') NOT NULL DEFAULT 'alfa',
  keterangan VARCHAR(200) NULL,
  UNIQUE KEY unik_sesi_user (sesi_id, user_id),
  FOREIGN KEY (sesi_id) REFERENCES tbl_absensi_sesi(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES tbl_user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4) Inventaris
CREATE TABLE IF NOT EXISTS tbl_inventaris (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jumlah INT(11) NOT NULL DEFAULT 1,
  keterangan TEXT NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5) Peminjaman barang
CREATE TABLE IF NOT EXISTS tbl_peminjaman (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  user_id INT(11) NOT NULL,
  inventaris_id INT(11) NOT NULL,
  jumlah INT(11) NOT NULL DEFAULT 1,
  tanggal_pinjam DATE NOT NULL,
  tanggal_kembali DATE NULL,
  keperluan TEXT NOT NULL,
  status ENUM('menunggu', 'disetujui', 'ditolak', 'dikembalikan') NOT NULL DEFAULT 'menunggu',
  catatan_admin TEXT NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES tbl_user(id) ON DELETE CASCADE,
  FOREIGN KEY (inventaris_id) REFERENCES tbl_inventaris(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6) Pengajuan surat
CREATE TABLE IF NOT EXISTS tbl_pengajuan_surat (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  user_id INT(11) NOT NULL,
  jenis_surat VARCHAR(150) NOT NULL,
  keperluan TEXT NOT NULL,
  tanggal_pengajuan DATE NOT NULL,
  status ENUM('menunggu', 'disetujui', 'ditolak', 'selesai') NOT NULL DEFAULT 'menunggu',
  catatan_admin TEXT NULL,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES tbl_user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================================
-- DATA CONTOH (aman dijalankan berulang)
-- ==========================================================

INSERT INTO tbl_inventaris (nama, jumlah, keterangan)
SELECT * FROM (
  SELECT 'Proyektor' AS nama, 2 AS jumlah, 'Proyektor portabel untuk kegiatan HMTI.' AS keterangan
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tbl_inventaris WHERE nama = 'Proyektor');

INSERT INTO tbl_inventaris (nama, jumlah, keterangan)
SELECT * FROM (
  SELECT 'Kamera DSLR' AS nama, 1 AS jumlah, 'Kamera dokumentasi kegiatan.' AS keterangan
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tbl_inventaris WHERE nama = 'Kamera DSLR');

INSERT INTO tbl_inventaris (nama, jumlah, keterangan)
SELECT * FROM (
  SELECT 'Tenda Kegiatan' AS nama, 4 AS jumlah, 'Tenda untuk acara outdoor.' AS keterangan
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tbl_inventaris WHERE nama = 'Tenda Kegiatan');

INSERT INTO tbl_inventaris (nama, jumlah, keterangan)
SELECT * FROM (
  SELECT 'Sound System' AS nama, 1 AS jumlah, 'Speaker dan mixer untuk acara.' AS keterangan
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM tbl_inventaris WHERE nama = 'Sound System');

-- Contoh kas untuk pengurus pertama yang ada
INSERT INTO tbl_kas (user_id, tanggal, keterangan, jenis, nominal)
SELECT u.id, '2026-09-01', 'Iuran kas September', 'masuk', 50000
FROM tbl_user u
WHERE u.role = 'pengurus'
  AND NOT EXISTS (
    SELECT 1 FROM tbl_kas k WHERE k.user_id = u.id AND k.keterangan = 'Iuran kas September'
  )
LIMIT 1;

INSERT INTO tbl_kas (user_id, tanggal, keterangan, jenis, nominal)
SELECT u.id, '2026-10-01', 'Iuran kas Oktober', 'masuk', 50000
FROM tbl_user u
WHERE u.role = 'pengurus'
  AND NOT EXISTS (
    SELECT 1 FROM tbl_kas k WHERE k.user_id = u.id AND k.keterangan = 'Iuran kas Oktober'
  )
LIMIT 1;

INSERT INTO tbl_kas (user_id, tanggal, keterangan, jenis, nominal)
SELECT u.id, '2026-10-10', 'Konsumsi rapat kerja', 'keluar', 35000
FROM tbl_user u
WHERE u.role = 'pengurus'
  AND NOT EXISTS (
    SELECT 1 FROM tbl_kas k WHERE k.user_id = u.id AND k.keterangan = 'Konsumsi rapat kerja'
  )
LIMIT 1;

-- Contoh sesi absensi
INSERT INTO tbl_absensi_sesi (judul, tanggal)
SELECT 'Rapat Kerja HMTI', '2026-10-05'
WHERE NOT EXISTS (SELECT 1 FROM tbl_absensi_sesi WHERE judul = 'Rapat Kerja HMTI');

INSERT INTO tbl_absensi_kehadiran (sesi_id, user_id, status)
SELECT s.id, u.id, 'hadir'
FROM tbl_absensi_sesi s
JOIN tbl_user u ON u.role = 'pengurus'
WHERE s.judul = 'Rapat Kerja HMTI'
  AND NOT EXISTS (
    SELECT 1 FROM tbl_absensi_kehadiran h WHERE h.sesi_id = s.id AND h.user_id = u.id
  )
LIMIT 1;

-- Contoh Suara Mahasiswa (satu anonim, satu bernama)
INSERT INTO tbl_suara_mahasiswa (nama, nim, email, pesan, anonim, status)
SELECT * FROM (
  SELECT NULL AS nama, NULL AS nim, NULL AS email,
         'Mohon diadakan lagi workshop pengembangan web untuk anggota baru.' AS pesan,
         1 AS anonim, 'baru' AS status
) AS tmp
WHERE NOT EXISTS (
  SELECT 1 FROM tbl_suara_mahasiswa WHERE pesan LIKE 'Mohon diadakan lagi workshop%'
);

INSERT INTO tbl_suara_mahasiswa (nama, nim, email, pesan, anonim, status)
SELECT * FROM (
  SELECT 'Mahasiswa TI' AS nama, '20260001' AS nim, 'mahasiswa@ubb.ac.id' AS email,
         'Terima kasih atas program kerja yang sudah berjalan. Semoga semakin aktif.' AS pesan,
         0 AS anonim, 'baru' AS status
) AS tmp
WHERE NOT EXISTS (
  SELECT 1 FROM tbl_suara_mahasiswa WHERE pesan LIKE 'Terima kasih atas program kerja%'
);

-- Contoh peminjaman dan pengajuan surat untuk pengurus pertama
INSERT INTO tbl_peminjaman (user_id, inventaris_id, jumlah, tanggal_pinjam, tanggal_kembali, keperluan, status)
SELECT u.id, i.id, 1, '2026-10-20', '2026-10-22', 'Kebutuhan dokumentasi kegiatan.', 'menunggu'
FROM tbl_user u
JOIN tbl_inventaris i ON i.nama = 'Kamera DSLR'
WHERE u.role = 'pengurus'
  AND NOT EXISTS (
    SELECT 1 FROM tbl_peminjaman p WHERE p.user_id = u.id AND p.keperluan = 'Kebutuhan dokumentasi kegiatan.'
  )
LIMIT 1;

INSERT INTO tbl_pengajuan_surat (user_id, jenis_surat, keperluan, tanggal_pengajuan, status)
SELECT u.id, 'Surat Peminjaman Ruang', 'Meminjam ruang kelas untuk rapat departemen.', '2026-10-18', 'menunggu'
FROM tbl_user u
WHERE u.role = 'pengurus'
  AND NOT EXISTS (
    SELECT 1 FROM tbl_pengajuan_surat s WHERE s.user_id = u.id AND s.keperluan = 'Meminjam ruang kelas untuk rapat departemen.'
  )
LIMIT 1;
