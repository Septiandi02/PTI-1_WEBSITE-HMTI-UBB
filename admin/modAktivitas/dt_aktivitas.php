<?php
$per  = 10;
$hal  = max(1, (int)($_GET['hal'] ?? 1));

$total    = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tbl_aktivitas"))[0];
$totalHal = max(1, (int)ceil($total / $per));
$hal      = min($hal, $totalHal);
$offset   = ($hal - 1) * $per;

$q = mysqli_query($koneksi, "SELECT id, judul, gambar, tanggal, status
        FROM tbl_aktivitas
        ORDER BY tanggal DESC, id DESC
        LIMIT $per OFFSET $offset");
?>
<h1>Aktivitas Terbaru</h1>
<p class="ket">Kelola aktivitas yang tampil di halaman beranda website HMTI.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=tambahaktivitas" class="btn tambah">+ Tambah Aktivitas</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:110px">Gambar</th>
                    <th>Judul</th>
                    <th style="width:120px">Status</th>
                    <th style="width:130px">Tanggal</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; while ($k = mysqli_fetch_assoc($q)):
                    $ada = $k['gambar'] != '' && file_exists('../uploads/aktivitas/' . $k['gambar']); ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <?php if ($ada): ?>
                                <img class="thumb lebar" src="../uploads/aktivitas/<?= e($k['gambar']); ?>" alt="">
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td><strong><?= e($k['judul']); ?></strong></td>
                        <td>
                            <span class="badge <?= $k['status'] === 'selesai' ? 'terlaksana' : 'belum'; ?>">
                                <?= $k['status'] === 'selesai' ? 'Selesai' : 'Akan Datang'; ?>
                            </span>
                        </td>
                        <td><?= tgl_indo($k['tanggal']); ?></td>
                        <td>
                            <div class="baris-aksi">
                                <a href="ad_index.php?page=ubahaktivitas&amp;id=<?= (int)$k['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="ad_index.php?page=hapusaktivitas"
                                      onsubmit="return confirm('Yakin ingin menghapus aktivitas ini?');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$k['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if ($total === 0): ?>
                    <tr class="kosong-baris"><td colspan="6">Belum ada aktivitas. Silakan tambahkan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

    <?php if ($totalHal > 1): ?>
        <div class="pagination-admin">
            <?php if ($hal > 1): ?>
                <a href="ad_index.php?page=aktivitas&amp;hal=<?= $hal - 1; ?>">&larr;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalHal; $i++): ?>
                <a href="ad_index.php?page=aktivitas&amp;hal=<?= $i; ?>"
                   class="<?= $i === $hal ? 'aktif' : ''; ?>"><?= $i; ?></a>
            <?php endfor; ?>

            <?php if ($hal < $totalHal): ?>
                <a href="ad_index.php?page=aktivitas&amp;hal=<?= $hal + 1; ?>">&rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
