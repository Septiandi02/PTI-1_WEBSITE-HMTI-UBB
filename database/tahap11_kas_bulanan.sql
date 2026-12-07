-- ==========================================================
-- TAHAP 11 — Laporan kas organisasi per bulan
-- Jalankan sekali pada database db_himti setelah tabel tbl_user tersedia.
-- ==========================================================

CREATE TABLE IF NOT EXISTS tbl_kas_laporan (
  id INT(11) NOT NULL AUTO_INCREMENT,
  periode CHAR(7) NOT NULL,
  total_pemasukan DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  total_pengeluaran DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  catatan TEXT NULL,
  dibuat_oleh INT(11) NULL,
  dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  diubah TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY unik_periode_kas (periode),
  KEY idx_kas_laporan_periode (periode),
  CONSTRAINT fk_kas_laporan_user FOREIGN KEY (dibuat_oleh)
    REFERENCES tbl_user (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tbl_kas_dokumen (
  id INT(11) NOT NULL AUTO_INCREMENT,
  laporan_id INT(11) NOT NULL,
  nama_asli VARCHAR(255) NOT NULL,
  file VARCHAR(255) NOT NULL,
  mime VARCHAR(100) NOT NULL,
  ukuran INT(11) NOT NULL DEFAULT 0,
  diunggah TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_kas_dokumen_laporan (laporan_id),
  CONSTRAINT fk_kas_dokumen_laporan FOREIGN KEY (laporan_id)
    REFERENCES tbl_kas_laporan (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Gabungkan histori tbl_kas versi lama menjadi ringkasan per bulan.
INSERT IGNORE INTO tbl_kas_laporan
  (periode, total_pemasukan, total_pengeluaran, catatan)
SELECT DATE_FORMAT(tanggal, '%Y-%m'),
       SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END),
       SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END),
       CONCAT('Ringkasan migrasi catatan lama: ', GROUP_CONCAT(DISTINCT keterangan SEPARATOR '; '))
FROM tbl_kas
GROUP BY DATE_FORMAT(tanggal, '%Y-%m');