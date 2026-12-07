<?php
require_once __DIR__ . '/config/awal.php';
require __DIR__ . '/config/koneksi.php';

if (empty($_SESSION['is_login']) || !in_array($_SESSION['role'] ?? '', ['superadmin', 'admin', 'pengurus'], true)) {
    header('Location: index.php?page=login');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT file, nama_asli, mime FROM tbl_kas_dokumen WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$doc = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$doc || !in_array($doc['mime'], ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true)) {
    http_response_code(404);
    exit('Dokumen tidak ditemukan.');
}

$path = __DIR__ . '/uploads/kas/' . basename($doc['file']);
if (!is_file($path)) {
    http_response_code(404);
    exit('File tidak ditemukan.');
}

$download = isset($_GET['unduh']);
$filename = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($doc['nama_asli']));
header('Content-Type: ' . $doc['mime']);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: ' . ($download ? 'attachment' : 'inline') . '; filename="' . $filename . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);