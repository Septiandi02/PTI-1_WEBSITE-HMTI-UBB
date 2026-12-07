<?php
$id = (int)($_GET['id'] ?? 0);
$bolehPratinjau = !empty($_SESSION['is_login'])
    && in_array($_SESSION['role'] ?? '', ['admin', 'superadmin'], true);

$sql = "SELECT judul, kategori, isi, gambar, penulis, tanggal, status FROM tbl_pengumuman WHERE id = ?"
    . ($bolehPratinjau ? '' : " AND status = 'published'");
$s = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

if ($p) {
    $ada = $p['gambar'] != '' && file_exists('uploads/pengumuman/' . $p['gambar']);
}
?>

<?php if (!$p): ?>
    <div class="halaman">
        <a href="index.php?page=pengumuman" class="link-kembali">&larr; Semua Pengumuman</a>
        <h1>Pengumuman tidak ditemukan</h1>
        <p class="sub-halaman">Pengumuman yang Anda cari mungkin sudah dihapus atau belum dipublikasikan.</p>
    </div>
<?php else: ?>
    <section class="artikel-hero<?= $ada ? '' : ' tanpa-gambar'; ?>"<?= $ada ? ' style="background-image: url(\'uploads/pengumuman/' . e($p['gambar']) . '\')"' : ''; ?>>
        <div class="artikel-hero-overlay">
            <div class="artikel-hero-isi">
                <nav class="remah" aria-label="Breadcrumb">
                    <a href="index.php">Beranda</a>
                    <span>/</span>
                    <a href="index.php?page=pengumuman">Pengumuman</a>
                    <span>/</span>
                    <span><?= e($p['judul']); ?></span>
                </nav>

                <span class="badge-kategori badge-kategori-terang"><?= e($p['kategori']); ?></span>
                <?php if ($bolehPratinjau && $p['status'] === 'draft'): ?>
                    <span class="badge-draft">Pratinjau Draft</span>
                <?php endif; ?>

                <h1><?= e($p['judul']); ?></h1>
                <p class="artikel-meta">
                    <?= tgl_indo($p['tanggal']); ?> &middot; Penulis: <?= e($p['penulis']); ?>
                </p>
            </div>
        </div>
    </section>

    <div class="halaman">
        <article class="artikel">
            <div class="isi-artikel isi-pengumuman"><?= nl2br(e($p['isi'])); ?></div>
            <a href="index.php?page=pengumuman" class="btn-kembali-artikel">&larr; Kembali ke Pengumuman</a>
        </article>
    </div>
<?php endif; ?>
