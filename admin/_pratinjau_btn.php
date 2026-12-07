<?php
// Berkas sementara untuk pratinjau tampilan tombol. Hapus setelah verifikasi.
// Jangan pernah aktif di produksi: berkas ini membuat sesi login tanpa kredensial.
require_once __DIR__ . '/../config/konfigurasi.php';
if (APP_ENV === 'production') {
    http_response_code(404);
    exit;
}

session_start();
$_SESSION['is_login'] = true;
$_SESSION['user_id']  = 1;
$_SESSION['nama']     = 'Pratinjau Tombol';
$_SESSION['role']     = 'superadmin';
$_SESSION['is_psdm']  = 1;

unset($_SESSION['flash']);

$_GET['page'] = $_GET['p'] ?? 'kegiatan';
require __DIR__ . '/ad_index.php';
