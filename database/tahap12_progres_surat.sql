-- ==========================================================
-- TAHAP 12 — Progres pengajuan surat (pelacakan bertahap)
-- Jalankan sekali pada database db_himti setelah tbl_pengajuan_surat tersedia.
--
-- Alur status baru (setara tahapan progres):
--   menunggu -> diverifikasi -> diproses -> selesai
--   ditolak  (status akhir bila pengajuan tidak dapat diproses)
-- Kolom 'disetujui' dipertahankan agar data lama tetap valid,
-- lalu seluruh baris 'disetujui' dimigrasikan menjadi 'diverifikasi'.
-- ==========================================================

ALTER TABLE tbl_pengajuan_surat
  MODIFY COLUMN status ENUM('menunggu', 'diverifikasi', 'diproses', 'selesai', 'ditolak', 'disetujui')
    NOT NULL DEFAULT 'menunggu',
  ADD COLUMN dokumen VARCHAR(255) NULL AFTER catatan_admin,
  ADD COLUMN dokumen_nama VARCHAR(255) NULL AFTER dokumen,
  ADD COLUMN dokumen_mime VARCHAR(100) NULL AFTER dokumen_nama,
  ADD COLUMN dokumen_ukuran INT(11) NOT NULL DEFAULT 0 AFTER dokumen_mime,
  ADD COLUMN tautan_drive VARCHAR(500) NULL AFTER dokumen_ukuran,
  ADD COLUMN tanggal_selesai DATETIME NULL AFTER tautan_drive,
  ADD COLUMN diubah TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP AFTER dibuat;

UPDATE tbl_pengajuan_surat
   SET status = 'diverifikasi'
 WHERE status = 'disetujui';
