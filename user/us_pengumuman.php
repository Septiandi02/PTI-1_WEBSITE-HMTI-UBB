<?php
$per      = 6;
$total    = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tbl_pengumuman WHERE status = 'published'"))[0];
$halTotal = max(1, (int)ceil($total / $per));
$hal      = min(max(1, (int)($_GET['hal'] ?? 1)), $halTotal);
$offset   = ($hal - 1) * $per;

$q = mysqli_query($koneksi, "SELECT id, judul, kategori, isi, gambar, penulis, tanggal
    FROM tbl_pengumuman WHERE status = 'published'
    ORDER BY tanggal DESC, id DESC LIMIT $per OFFSET $offset");
?>
<div class="halaman">
    <h1>Pengumuman</h1>
    <p class="sub-halaman">Informasi resmi dan pengumuman terbaru dari HMTI.</p>

    <?php if ($total == 0): ?>
        <p class="kosong">Belum ada pengumuman yang dipublikasikan.</p>
    <?php else: ?>
        <div class="grid-berita">
            <?php while ($p = mysqli_fetch_assoc($q)):
                $ada = $p['gambar'] != '' && file_exists('uploads/pengumuman/' . $p['gambar']); ?>
                <a class="kartu-berita" href="index.php?page=pengumuman_detail&amp;id=<?= (int)$p['id']; ?>">
                    <?php if ($ada): ?>
                        <img src="uploads/pengumuman/<?= e($p['gambar']); ?>" alt="<?= e($p['judul']); ?>" loading="lazy">
                    <?php else: ?>
                        <div class="gambar-kosong">HMTI</div>
                    <?php endif; ?>
                    <div class="isi-kartu">
                        <span class="badge-kategori"><?= e($p['kategori']); ?></span>
                        <small><?= tgl_indo($p['tanggal']); ?> &middot; <?= e($p['penulis']); ?></small>
                        <h3><?= e($p['judul']); ?></h3>
                        <p><?= e(mb_strimwidth(strip_tags($p['isi']), 0, 140, '…')); ?></p>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>

        <?php if ($halTotal > 1): ?>
            <nav class="paging" aria-label="Halaman">
                <?php if ($hal > 1): ?>
                    <a href="index.php?page=pengumuman&amp;hal=<?= $hal - 1; ?>" aria-label="Halaman sebelumnya">&larr;</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $halTotal; $i++): ?>
                    <a href="index.php?page=pengumuman&amp;hal=<?= $i; ?>" class="<?= $i == $hal ? 'aktif' : ''; ?>"><?= $i; ?></a>
                <?php endfor; ?>
                <?php if ($hal < $halTotal): ?>
                    <a href="index.php?page=pengumuman&amp;hal=<?= $hal + 1; ?>" aria-label="Halaman berikutnya">&rarr;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

        <p class="paging-info">
            Menampilkan <?= $offset + 1; ?>&ndash;<?= min($offset + $per, $total); ?> dari <?= $total; ?> pengumuman
        </p>
    <?php endif; ?>
</div>
