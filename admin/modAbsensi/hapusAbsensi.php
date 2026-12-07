<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tbl_absensi_sesi WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('Sesi absensi berhasil dihapus.', 'sukses');
}
header('Location: ad_index.php?page=absensi');
exit;
