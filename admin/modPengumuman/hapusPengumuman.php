<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id = (int)($_POST['id'] ?? 0);

    $s = mysqli_prepare($koneksi, "SELECT gambar FROM tbl_pengumuman WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

    if ($baris) {
        $d = mysqli_prepare($koneksi, "DELETE FROM tbl_pengumuman WHERE id = ?");
        mysqli_stmt_bind_param($d, 'i', $id);
        mysqli_stmt_execute($d);
        if ($baris['gambar']) @unlink('../uploads/pengumuman/' . basename($baris['gambar']));
        set_flash('Pengumuman berhasil dihapus.', 'sukses');
    }
}
header('Location: ad_index.php?page=pengumuman');
exit;
