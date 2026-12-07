<?php
// Utilitas reset kata sandi Super Admin.
// Hanya boleh dijalankan dari baris perintah, tidak pernah lewat browser.
require_once __DIR__ . '/config/konfigurasi.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/config/koneksi.php';

$pw_baru = 'superadmin123';   // ganti

$hash = password_hash($pw_baru, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($koneksi, "UPDATE tbl_user SET pw = ?, status = 'aktif' WHERE role = 'superadmin'");
mysqli_stmt_bind_param($stmt, 's', $hash);
mysqli_stmt_execute($stmt);

echo 'Selesai. Baris diubah: ' . mysqli_stmt_affected_rows($stmt) . PHP_EOL;