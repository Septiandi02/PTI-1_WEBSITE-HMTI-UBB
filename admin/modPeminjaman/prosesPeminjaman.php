<?php
require_once dirname(__DIR__, 2) . '/config/peminjaman.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id      = (int)($_POST['id'] ?? 0);
    $aksi    = $_POST['aksi'] ?? '';
    $catatan = trim($_POST['catatan_admin'] ?? '');

    $hasil = null;
    switch ($aksi) {
        case 'setujui':
            $hasil = peminjaman_setujui($koneksi, $id, $catatan);
            break;
        case 'tolak':
            $hasil = peminjaman_tolak($koneksi, $id, $catatan);
            break;
        case 'kembalikan':
            $hasil = peminjaman_kembalikan($koneksi, $id);
            break;
        case 'batal_kembali':
            $hasil = peminjaman_batalkan_kembali($koneksi, $id);
            break;
    }

    if ($hasil !== null) {
        set_flash($hasil[1], $hasil[0] ? 'sukses' : 'error');
    }
}

header('Location: ad_index.php?page=peminjaman');
exit;
