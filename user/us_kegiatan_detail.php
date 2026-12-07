<?php
$id = (int)($_GET['id'] ?? 0);
$bolehPratinjau = !empty($_SESSION['is_login'])
    && in_array($_SESSION['role'] ?? '', ['admin', 'superadmin'], true);

$sql = "SELECT judul, isi, gambar, penulis, tanggal, status FROM tbl_kegiatan WHERE id = ?"
    . ($bolehPratinjau ? '' : " AND status = 'published'");
$s = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);
$k = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

if ($k) {
    $ada = $k['gambar'] != '' && file_exists('uploads/kegiatan/' . $k['gambar']);
    $isi = (string)$k['isi'];
    $isiHtml = preg_match('/<[a-z][\s\S]*>/i', $isi) ? bersihkan_html($isi) : nl2br(e($isi));
}
?>

<?php if (!$k): ?>
    <div class="halaman">
        <a href="index.php?page=kegiatan" class="link-kembali">&larr; Semua Kegiatan</a>
        <h1>Kegiatan tidak ditemukan</h1>
        <p class="sub-halaman">Artikel yang Anda cari mungkin sudah dihapus atau belum dipublikasikan.</p>
    </div>
<?php else: ?>
    <section class="artikel-hero<?= $ada ? '' : ' tanpa-gambar'; ?>"<?= $ada ? ' style="background-image: url(\'uploads/kegiatan/' . e($k['gambar']) . '\')"' : ''; ?>>
        <div class="artikel-hero-overlay">
            <div class="artikel-hero-isi">
                <nav class="remah" aria-label="Breadcrumb">
                    <a href="index.php">Beranda</a>
                    <span>/</span>
                    <a href="index.php?page=kegiatan">Kegiatan</a>
                    <span>/</span>
                    <span><?= e($k['judul']); ?></span>
                </nav>

                <?php if ($bolehPratinjau && $k['status'] === 'draft'): ?>
                    <span class="badge-draft">Pratinjau Draft</span>
                <?php endif; ?>

                <h1><?= e($k['judul']); ?></h1>
                <p class="artikel-meta">
                    <?= tgl_indo($k['tanggal']); ?> &middot; Penulis: <?= e($k['penulis']); ?>
                </p>
            </div>
        </div>
    </section>

    <div class="halaman">
        <article class="artikel">
            <div class="isi-artikel"><?= $isiHtml; ?></div>
            <a href="index.php?page=kegiatan" class="btn-kembali-artikel">&larr; Kembali ke Kegiatan</a>
        </article>
    </div>
<?php endif; ?>