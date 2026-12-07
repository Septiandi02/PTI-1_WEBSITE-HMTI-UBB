<?php
require_once __DIR__ . '/config/awal.php';
require __DIR__ . '/config/koneksi.php';

$peran = $_SESSION['role'] ?? '';
if (empty($_SESSION['is_login']) || !in_array($peran, ['superadmin', 'admin', 'pengurus'], true)) {
    header('Location: index.php?page=login');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT user_id, lampiran, lampiran_nama, lampiran_mime
    FROM tbl_pengajuan_surat WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$lamp = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($peran === 'pengurus' && (!$lamp || (int)$lamp['user_id'] !== (int)($_SESSION['user_id'] ?? 0))) {
    http_response_code(403);
    exit('Anda tidak berhak mengunduh lampiran ini.');
}

if (!$lamp || empty($lamp['lampiran'])) {
    http_response_code(404);
    exit('Lampiran tidak ditemukan.');
}

$path = __DIR__ . '/uploads/lampiran/' . basename((string)$lamp['lampiran']);
if (!is_file($path)) {
    http_response_code(404);
    exit('File lampiran tidak ditemukan.');
}

$mime = (string)($lamp['lampiran_mime'] ?: 'application/octet-stream');
$download = isset($_GET['unduh']);
$nama = preg_replace('/[^A-Za-z0-9._-]/', '_', basename((string)($lamp['lampiran_nama'] ?: 'lampiran')));

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: ' . ($download ? 'attachment' : 'inline') . '; filename="' . $nama . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
