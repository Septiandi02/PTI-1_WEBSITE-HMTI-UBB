<?php
// Endpoint upload gambar dari editor TinyMCE.
require '../cek_sesi.php';
require '../../config/koneksi.php';
require '../../config/fungsi.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    http_response_code(403);
    echo json_encode(['error' => 'Token keamanan tidak valid.']);
    exit;
}

[$nama, $err] = upload_foto($_FILES['file'] ?? null, '../../uploads/kegiatan');
if ($err || !$nama) {
    http_response_code(400);
    echo json_encode(['error' => $err ?: 'Tidak ada gambar yang diunggah.']);
    exit;
}

// Root proyek (contoh: /himti) supaya URL tetap benar di lokal maupun server.
$root = rtrim(str_replace('\\', '/', dirname(dirname(dirname($_SERVER['SCRIPT_NAME'])))), '/');

echo json_encode([
    'location' => $root . '/uploads/kegiatan/' . $nama,
    'url'      => $root . '/uploads/kegiatan/' . $nama,
]);
