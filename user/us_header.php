<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul; ?> | HMTI UBB</title>
    <link rel="canonical" href="<?= e(url_kanonik()); ?>">
    <meta name="description" content="Website resmi Himpunan Mahasiswa Teknologi Informasi, Universitas Bangka Belitung.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="HMTI UBB">
    <meta property="og:title" content="<?= e($judul); ?> | HMTI UBB">
    <meta property="og:url" content="<?= e(url_kanonik()); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=20261117c">
</head>
<body>
    <header class="user-header">
        <a href="index.php" class="brand">
            <img src="gambar/logo-hmti.webp" alt="Logo HMTI" width="44" height="44">
            <span>HMTI</span>
        </a>
        <button class="hamburger" id="btnMenu" aria-label="Buka menu">&#9776;</button>
