<?php
require_once __DIR__ . '/../config/awal.php';

if (empty($_SESSION['is_login'])) {
    header('Location: ' . url('index.php?page=login'));
    exit;
}

// Area pengurus hanya untuk akun berperan pengurus.
// Admin dan superadmin diarahkan ke panel masing-masing.
if (($_SESSION['role'] ?? '') !== 'pengurus') {
    header('Location: ' . url('admin/ad_index.php'));
    exit;
}