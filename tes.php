<?php
// Berkas uji koneksi basis data.
// Hanya untuk lingkungan pengembangan; tidak pernah ditampilkan di produksi.
require_once __DIR__ . '/config/konfigurasi.php';

if (APP_ENV === 'production') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/config/koneksi.php';
echo 'Berhasil terhubung ke database';