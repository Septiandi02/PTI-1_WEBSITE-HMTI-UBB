<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('Permintaan tidak valid.');
    header('Location: ad_index.php?page=aktivitas');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if (!$id) {
    set_flash('ID tidak valid.');
    header('Location: ad_index.php?page=aktivitas');
    exit;
}

$s = mysqli_prepare($koneksi, "SELECT gambar FROM tbl_aktivitas WHERE id = ?");
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);
$baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

if (!$baris) {
    set_flash('Aktivitas tidak ditemukan.');
    header('Location: ad_index.php?page=aktivitas');
    exit;
}

// Hapus gambar jika ada
if ($baris['gambar']) {
    $path = '../uploads/aktivitas/' . basename($baris['gambar']);
    if (file_exists($path)) @unlink($path);
}

$del = mysqli_prepare($koneksi, "DELETE FROM tbl_aktivitas WHERE id = ?");
mysqli_stmt_bind_param($del, 'i', $id);
mysqli_stmt_execute($del);

set_flash('Aktivitas berhasil dihapus.', 'sukses');
header('Location: ad_index.php?page=aktivitas');
exit;
