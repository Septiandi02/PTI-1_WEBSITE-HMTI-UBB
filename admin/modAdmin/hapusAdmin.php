<?php
if (($_SESSION['role'] ?? '') !== 'superadmin') {
    set_flash('Halaman ini hanya untuk Super Admin.');
    header('Location: ad_index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id = (int)($_POST['id'] ?? 0);

    if ($id === (int)$_SESSION['user_id']) {
        set_flash('Akun sendiri tidak dapat dihapus.');
    } else {
        // Hanya akun berperan admin yang boleh dihapus dari halaman ini
        $stmt = mysqli_prepare($koneksi, "DELETE FROM tbl_user WHERE id = ? AND role = 'admin'");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        set_flash('Akun admin berhasil dihapus.', 'sukses');
    }
}
header('Location: ad_index.php?page=admin');
exit;
