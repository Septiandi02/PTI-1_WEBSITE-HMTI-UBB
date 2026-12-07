-- ==========================================================
-- TAHAP 13 — Stok tersedia untuk peminjaman
-- Jalankan sekali pada database db_himti.
--
-- Model stok:
--   tbl_inventaris.jumlah    = total unit yang dimiliki HMTI
--   tbl_inventaris.tersedia  = unit yang ada di tempat (berkurang saat dipinjam)
-- Peminjaman aktif yang sudah ada ikut dikurangkan dari stok tersedia.
-- ==========================================================

ALTER TABLE tbl_inventaris
  ADD COLUMN tersedia INT(11) NOT NULL DEFAULT 0 AFTER jumlah;

UPDATE tbl_inventaris i
LEFT JOIN (
  SELECT inventaris_id, SUM(jumlah) AS dipinjam
  FROM tbl_peminjaman
  WHERE status IN ('menunggu', 'disetujui')
  GROUP BY inventaris_id
) p ON p.inventaris_id = i.id
SET i.tersedia = GREATEST(0, i.jumlah - COALESCE(p.dipinjam, 0));
