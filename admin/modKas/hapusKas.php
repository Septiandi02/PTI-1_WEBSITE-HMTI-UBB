<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id = (int)($_POST['id'] ?? 0);

    $stmt = mysqli_prepare($koneksi, "SELECT file FROM tbl_kas_dokumen WHERE laporan_id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $dokumen = mysqli_stmt_get_result($stmt);
    $files = [];
    while ($row = mysqli_fetch_assoc($dokumen)) $files[] = $row['file'];

    $stmt = mysqli_prepare($koneksi, "DELETE FROM tbl_kas_laporan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    foreach ($files as $file) {
        $path = dirname(__DIR__, 2) . '/uploads/kas/' . basename($file);
        if (is_file($path)) unlink($path);
    }
    set_flash('Laporan kas dan dokumen buktinya berhasil dihapus.', 'sukses');
}
header('Location: ad_index.php?page=kas');
exit;
