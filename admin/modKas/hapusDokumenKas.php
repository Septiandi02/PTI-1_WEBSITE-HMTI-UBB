<?php
require_once __DIR__ . '/../../config/kas.php';

$id = (int)($_POST['id'] ?? 0);
$laporanId = (int)($_POST['laporan_id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid() && $id > 0 && $laporanId > 0) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tbl_kas_dokumen WHERE id = ? AND laporan_id = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $id, $laporanId);
    mysqli_stmt_execute($stmt);
    $doc = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($doc) {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM tbl_kas_dokumen WHERE id = ? AND laporan_id = ?");
        mysqli_stmt_bind_param($stmt, 'ii', $id, $laporanId);
        mysqli_stmt_execute($stmt);
        kas_hapus_file_dokumen($doc);
        set_flash('Dokumen berhasil dihapus.', 'sukses');
    }
}
header('Location: ad_index.php?page=ubahkas&id=' . $laporanId);
exit;