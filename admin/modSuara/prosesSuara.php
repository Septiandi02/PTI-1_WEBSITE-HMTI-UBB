<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id   = (int)($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'hapus') {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM tbl_suara_mahasiswa WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        set_flash('Pesan berhasil dihapus.', 'sukses');
    } elseif ($aksi === 'selesai') {
        $stmt = mysqli_prepare($koneksi, "UPDATE tbl_suara_mahasiswa SET status='selesai' WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        set_flash('Status pesan diperbarui.', 'sukses');
    }
}
header('Location: ad_index.php?page=suara');
exit;
