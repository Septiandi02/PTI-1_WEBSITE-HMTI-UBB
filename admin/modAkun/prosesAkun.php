<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id   = (int)($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';

    // Hanya akun berperan "pengurus" yang bisa diubah dari sini
    $aturan = [
        'setuju'   => ["UPDATE tbl_user SET status='aktif'   WHERE id=? AND role='pengurus' AND status='pending'", 'Akun disetujui.'],
        'tolak'    => ["UPDATE tbl_user SET status='ditolak' WHERE id=? AND role='pengurus' AND status='pending'", 'Pendaftaran ditolak.'],
        'psdm_on'  => ["UPDATE tbl_user SET is_psdm=1 WHERE id=? AND role='pengurus' AND status='aktif'", 'Akun ditandai sebagai PSDM.'],
        'psdm_off' => ["UPDATE tbl_user SET is_psdm=0 WHERE id=? AND role='pengurus' AND status='aktif'", 'Tanda PSDM dicabut.'],
    ];

    if (isset($aturan[$aksi])) {
        $stmt = mysqli_prepare($koneksi, $aturan[$aksi][0]);
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        set_flash($aturan[$aksi][1], 'sukses');
    }
}
header('Location: ad_index.php?page=akun');
exit;