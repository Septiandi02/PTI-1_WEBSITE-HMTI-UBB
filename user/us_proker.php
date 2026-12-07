<?php
// Ambil departemen berdasarkan kode di URL (prepared statement)
$kode = strtoupper($_GET['dept'] ?? '');
$stmt = mysqli_prepare($koneksi, "SELECT id, kode, nama FROM tbl_departemen WHERE kode = ? AND kode <> 'PEJABAT'");
mysqli_stmt_bind_param($stmt, 's', $kode);
mysqli_stmt_execute($stmt);
$dept = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Daftar semua departemen untuk tombol pindah
$q_semua = mysqli_query($koneksi, "SELECT kode FROM tbl_departemen WHERE kode <> 'PEJABAT' ORDER BY urutan");

$belum = [];
$selesai = [];
if ($dept) {
    $stmt2 = mysqli_prepare($koneksi, "SELECT nama, deskripsi, tanggal, status
        FROM tbl_proker WHERE departemen_id = ? ORDER BY tanggal ASC");
    mysqli_stmt_bind_param($stmt2, 'i', $dept['id']);
    mysqli_stmt_execute($stmt2);
    $hasil = mysqli_stmt_get_result($stmt2);
    while ($p = mysqli_fetch_assoc($hasil)) {
        if ($p['status'] == 'terlaksana') $selesai[] = $p; else $belum[] = $p;
    }
    $selesai = array_reverse($selesai); // yang terbaru di atas
}
?>
<div class="halaman">
    <a href="index.php#proker" class="link-kembali">&larr; Kembali ke Beranda</a>

    <div class="chips">
        <?php while ($s = mysqli_fetch_assoc($q_semua)): ?>
            <a href="index.php?page=proker&amp;dept=<?= urlencode($s['kode']); ?>"
               class="chip-dept <?= $dept && $s['kode'] == $dept['kode'] ? 'aktif' : ''; ?>">
                <?= e($s['kode']); ?>
            </a>
        <?php endwhile; ?>
    </div>

    <?php if (!$dept): ?>
        <h1>Departemen tidak ditemukan</h1>
        <p class="sub-halaman">Pilih salah satu departemen di atas.</p>
    <?php else: ?>
        <h1>Program Kerja <?= e($dept['kode']); ?></h1>
        <p class="sub-halaman"><?= e($dept['nama']); ?></p>

        <h2 class="judul-status">Belum Terlaksana</h2>
        <?php if (!$belum): ?>
            <p class="kosong">Tidak ada program kerja yang akan datang.</p>
        <?php else: ?>
            <div class="grid-kartu">
                <?php foreach ($belum as $p): ?>
                    <article class="kartu">
                        <span class="tanggal"><?= tgl_indo($p['tanggal']); ?></span>
                        <h3><?= e($p['nama']); ?></h3>
                        <p><?= e($p['deskripsi']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h2 class="judul-status">Terlaksana</h2>
        <?php if (!$selesai): ?>
            <p class="kosong">Belum ada program kerja yang terlaksana.</p>
        <?php else: ?>
            <div class="grid-kartu">
                <?php foreach ($selesai as $p): ?>
                    <article class="kartu">
                        <span class="tanggal"><?= tgl_indo($p['tanggal']); ?></span>
                        <h3><?= e($p['nama']); ?></h3>
                        <p><?= e($p['deskripsi']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>