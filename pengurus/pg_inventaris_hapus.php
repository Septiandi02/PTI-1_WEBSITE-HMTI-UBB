<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tbl_inventaris WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('Barang inventaris berhasil dihapus.', 'sukses');
}
header('Location: pg_index.php?page=inventaris');
exit;
