<?php
$q = mysqli_query($koneksi, "SELECT gambar, caption FROM tbl_galeri ORDER BY id DESC");

$foto = [];
while ($g = mysqli_fetch_assoc($q)) {
    if (file_exists('uploads/galeri/' . $g['gambar'])) {
        $foto[] = $g;
    }
}
?>
<div class="halaman">
    <h1>Galeri</h1>

    <?php if ($foto): ?>
        <p class="sub-halaman">Klik foto untuk memperbesar.</p>

        <div class="galeri-grid">
            <?php foreach ($foto as $g): ?>
                <button type="button" class="galeri-item"
                        data-src="uploads/galeri/<?= e($g['gambar']); ?>"
                        data-caption="<?= e($g['caption']); ?>">
                    <img src="uploads/galeri/<?= e($g['gambar']); ?>" alt="<?= e($g['caption']); ?>" loading="lazy">
                    <span class="cap"><?= e($g['caption']); ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="kosong">Belum ada foto di galeri.</p>
    <?php endif; ?>
</div>