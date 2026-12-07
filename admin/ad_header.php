<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul); ?> | Admin HMTI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style-admin.css?v=20261117b">
</head>
<body class="dashboard">
    <header class="ad-header">
        <button type="button" class="ad-menu-btn" id="adMenuBtn" aria-label="Buka menu" aria-expanded="false" aria-controls="adSidebar">
            <?= ikon_dashboard('menu'); ?>
        </button>
        <a href="ad_index.php" class="brand">
            <img src="../gambar/logo-hmti.webp" alt="Logo HMTI" width="34" height="34">
            <span class="brand-teks">
                <strong>HMTI</strong>
                <small>Admin</small>
            </span>
        </a>
        <div class="ad-user">
            <span class="ad-user-teks">
                <strong><?= e($_SESSION['nama']); ?></strong>
                <small><?= ($_SESSION['role'] ?? '') === 'superadmin' ? 'Super Admin' : 'Admin'; ?></small>
            </span>
            <span class="ad-avatar"><?= e(inisial($_SESSION['nama'])); ?></span>
        </div>
    </header>
    <div class="dashboard-bd">
