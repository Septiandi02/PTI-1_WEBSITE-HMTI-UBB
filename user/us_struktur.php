<?php
$q_dept = mysqli_query($koneksi, "SELECT id, nama, deskripsi FROM tbl_departemen ORDER BY urutan");
$ada_pengurus = false;
?>
<div class="halaman">
    <h1>Struktur Organisasi</h1>
    <p class="sub-halaman">Geser kartu untuk melihat seluruh pengurus.</p>

    <?php while ($d = mysqli_fetch_assoc($q_dept)):
        $q_orang = mysqli_query($koneksi, "SELECT nama, jabatan, foto FROM tbl_pengurus
            WHERE departemen_id = " . (int)$d['id'] . " ORDER BY urutan");
        if (mysqli_num_rows($q_orang) == 0) continue;
        $ada_pengurus = true; ?>

        <section class="blok-struktur">
            <h2><?= e($d['nama']); ?></h2>
            <p><?= e($d['deskripsi']); ?></p>

            <div class="carousel">
                <button class="panah prev" type="button" aria-label="Sebelumnya">&#10094;</button>
                <div class="stage">
                    <?php while ($o = mysqli_fetch_assoc($q_orang)):
                        $ada_foto = $o['foto'] != '' && file_exists('uploads/pengurus/' . $o['foto']); ?>
                        <article class="kartu-orang">
                            <?php if ($ada_foto): ?>
                                <img class="foto-orang" src="uploads/pengurus/<?= e($o['foto']); ?>" alt="<?= e($o['nama']); ?>" loading="lazy">
                            <?php else: ?>
                                <div class="inisial"><?= e(inisial($o['nama'])); ?></div>
                            <?php endif; ?>
                            <div class="info-orang">
                                <strong><?= e($o['nama']); ?></strong>
                                <small><?= e($o['jabatan']); ?></small>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <button class="panah next" type="button" aria-label="Berikutnya">&#10095;</button>
            </div>
        </section>
    <?php endwhile; ?>

    <?php if (!$ada_pengurus): ?>
        <p class="kosong">Belum ada data pengurus.</p>
    <?php endif; ?>
</div>