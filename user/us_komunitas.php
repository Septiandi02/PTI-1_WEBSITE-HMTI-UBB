<?php
$q = mysqli_query($koneksi, "SELECT nama, deskripsi, gambar, tautan FROM tbl_komunitas ORDER BY urutan, id");
?>
<div class="halaman">
    <h1>Komunitas HMTI</h1>
    <p class="sub-halaman">Ruang berkumpul dan berkembang bersama komunitas di bawah naungan HMTI.</p>

    <?php if (mysqli_num_rows($q) == 0): ?>
        <p class="kosong">Belum ada komunitas yang terdaftar.</p>
    <?php else: ?>
        <div class="grid-komunitas">
            <?php while ($k = mysqli_fetch_assoc($q)):
                $ada = $k['gambar'] != '' && file_exists('uploads/komunitas/' . $k['gambar']);
                $punya_tautan = $k['tautan'] !== '' && $k['tautan'] !== '#'; ?>
                <article class="kartu-komunitas">
                    <?php if ($ada): ?>
                        <img class="komunitas-gambar" src="uploads/komunitas/<?= e($k['gambar']); ?>" alt="<?= e($k['nama']); ?>" loading="lazy">
                    <?php else: ?>
                        <div class="komunitas-inisial"><?= e(inisial($k['nama'])); ?></div>
                    <?php endif; ?>

                    <div class="komunitas-isi">
                        <h3><?= e($k['nama']); ?></h3>
                        <p><?= e($k['deskripsi']); ?></p>
                        <?php if ($punya_tautan): ?>
                            <a class="komunitas-tautan" href="<?= e($k['tautan']); ?>" target="_blank" rel="noopener">
                                Kunjungi Komunitas
                            </a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
