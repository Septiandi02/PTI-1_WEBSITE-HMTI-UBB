<?php
require_once __DIR__ . '/config/awal.php';
require __DIR__ . '/config/koneksi.php';

$peran = $_SESSION['role'] ?? '';
if (empty($_SESSION['is_login']) || !in_array($peran, ['superadmin', 'admin', 'pengurus'], true)) {
    header('Location: index.php?page=login');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT user_id, dokumen, dokumen_nama, dokumen_mime
    FROM tbl_pengajuan_surat WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$doc = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($peran === 'pengurus' && (!$doc || (int)$doc['user_id'] !== (int)($_SESSION['user_id'] ?? 0))) {
    http_response_code(403);
    exit('Anda tidak berhak mengunduh dokumen ini.');
}

if (!$doc || empty($doc['dokumen']) || $doc['dokumen_mime'] !== 'application/pdf') {
    http_response_code(404);
    exit('Dokumen tidak ditemukan.');
}

$path = __DIR__ . '/uploads/surat/' . basename((string)$doc['dokumen']);
if (!is_file($path)) {
    http_response_code(404);
    exit('File tidak ditemukan.');
}

$download = isset($_GET['unduh']);
$filename = preg_replace('/[^A-Za-z0-9._-]/', '_', basename((string)($doc['dokumen_nama'] ?: 'surat.pdf')));
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($path));
header('Content-Disposition: ' . ($download ? 'attachment' : 'inline') . '; filename="' . $filename . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
