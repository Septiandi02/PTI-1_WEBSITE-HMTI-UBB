<?php
require_once __DIR__ . '/../config/awal.php';

if (empty($_SESSION['is_login']) || !in_array($_SESSION['role'], ['admin', 'superadmin'], true)) {
    // Redirect absolut ke halaman login, benar dari file mana pun di folder admin/
    header('Location: ' . url('index.php?page=login'));
    exit;
}