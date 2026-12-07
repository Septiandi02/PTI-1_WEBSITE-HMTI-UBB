<?php
$per       = 6;
$total     = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tbl_kegiatan WHERE status = 'published'"))[0];
$halTotal  = max(1, (int)ceil($total / $per));
$hal       = min(max(1, (int)($_GET['hal'] ?? 1)), $halTotal);
$offset    = ($hal - 1) * $per;

$q = mysqli_query($koneksi, "SELECT id, judul, isi, gambar, penulis, tanggal
    FROM tbl_kegiatan WHERE status = 'published'
    ORDER BY tanggal DESC, id DESC LIMIT $per OFFSET $offset");
?>
<div class="halaman">
    <h1>Kegiatan</h1>
    <p class="sub-halaman">Berita dan dokumentasi kegiatan HMTI.</p>

    <?php if ($total == 0): ?>
        <p class="kosong" style="margin-top:20px">Belum ada kegiatan yang dipublikasikan.</p>
    <?php else: ?>
        <div class="grid-berita">
            <?php while ($k = mysqli_fetch_assoc($q)):
                $ada = $k['gambar'] != '' && file_exists('uploads/kegiatan/' . $k['gambar']); ?>
                <a class="kartu-berita" href="index.php?page=kegiatan_detail&amp;id=<?= (int)$k['id']; ?>">
                    <?php if ($ada): ?>
                        <img src="uploads/kegiatan/<?= e($k['gambar']); ?>" alt="" loading="lazy">
                    <?php else: ?>
                        <div class="gambar-kosong">HMTI</div>
                    <?php endif; ?>
                    <div class="isi-kartu">
                        <small><?= tgl_indo($k['tanggal']); ?> &middot; <?= e($k['penulis']); ?></small>
                        <h3><?= e($k['judul']); ?></h3>
                        <p><?= e(mb_strimwidth(strip_tags($k['isi']), 0, 140, '…')); ?></p>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>

        <?php if ($halTotal > 1): ?>
            <nav class="paging" aria-label="Halaman">
                <?php if ($hal > 1): ?>
                    <a href="index.php?page=kegiatan&amp;hal=<?= $hal - 1; ?>" aria-label="Halaman sebelumnya">&larr;</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $halTotal; $i++): ?>
                    <a href="index.php?page=kegiatan&amp;hal=<?= $i; ?>" class="<?= $i == $hal ? 'aktif' : ''; ?>"><?= $i; ?></a>
                <?php endfor; ?>

                <?php if ($hal < $halTotal): ?>
                    <a href="index.php?page=kegiatan&amp;hal=<?= $hal + 1; ?>" aria-label="Halaman berikutnya">&rarr;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

        <p class="paging-info">
            Menampilkan <?= $offset + 1; ?>&ndash;<?= min($offset + $per, $total); ?> dari <?= $total; ?> artikel
        </p>
    <?php endif; ?>
</div>