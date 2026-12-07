<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id = (int)($_POST['id'] ?? 0);

    $s = mysqli_prepare($koneksi, "SELECT gambar FROM tbl_komunitas WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

    if ($baris) {
        $d = mysqli_prepare($koneksi, "DELETE FROM tbl_komunitas WHERE id = ?");
        mysqli_stmt_bind_param($d, 'i', $id);
        mysqli_stmt_execute($d);
        if ($baris['gambar']) @unlink('../uploads/komunitas/' . basename($baris['gambar']));
        set_flash('Komunitas berhasil dihapus.', 'sukses');
    }
}
header('Location: ad_index.php?page=komunitas');
exit;
