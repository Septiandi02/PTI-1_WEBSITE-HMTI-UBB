<?php
$per  = 10;
$hal  = max(1, (int)($_GET['hal'] ?? 1));

$total    = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tbl_pengumuman"))[0];
$totalHal = max(1, (int)ceil($total / $per));
$hal      = min($hal, $totalHal);
$offset   = ($hal - 1) * $per;

$q = mysqli_query($koneksi, "SELECT id, judul, kategori, gambar, penulis, tanggal, status
        FROM tbl_pengumuman
        ORDER BY tanggal DESC, id DESC
        LIMIT $per OFFSET $offset");
?>
<h1>Data Pengumuman</h1>
<p class="ket">Pengumuman berstatus draft tidak tampil di website.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=tambahpengumuman" class="btn tambah">+ Tulis Pengumuman</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:110px">Gambar</th>
                    <th>Judul</th>
                    <th style="width:130px">Kategori</th>
                    <th style="width:120px">Status</th>
                    <th style="width:130px">Tanggal</th>
                    <th style="width:230px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; while ($p = mysqli_fetch_assoc($q)):
                    $ada = $p['gambar'] != '' && file_exists('../uploads/pengumuman/' . $p['gambar']); ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <?php if ($ada): ?>
                                <img class="thumb lebar" src="../uploads/pengumuman/<?= e($p['gambar']); ?>" alt="">
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td><strong><?= e($p['judul']); ?></strong></td>
                        <td><?= e($p['kategori']); ?></td>
                        <td>
                            <span class="badge <?= $p['status'] === 'published' ? 'terlaksana' : 'belum'; ?>">
                                <?= $p['status'] === 'published' ? 'Published' : 'Draft'; ?>
                            </span>
                        </td>
                        <td><?= tgl_indo($p['tanggal']); ?></td>
                        <td>
                            <div class="baris-aksi">
                                <a href="../index.php?page=pengumuman_detail&amp;id=<?= (int)$p['id']; ?>"
                                   target="_blank" rel="noopener" class="btn lihat">
                                    <?= $p['status'] === 'published' ? 'Lihat' : 'Pratinjau'; ?>
                                </a>
                                <a href="ad_index.php?page=ubahpengumuman&amp;id=<?= (int)$p['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="ad_index.php?page=hapuspengumuman"
                                      onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if ($total === 0): ?>
                    <tr class="kosong-baris"><td colspan="7">Belum ada pengumuman.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

    <?php if ($totalHal > 1): ?>
        <div class="pagination-admin">
            <?php if ($hal > 1): ?>
                <a href="ad_index.php?page=pengumuman&amp;hal=<?= $hal - 1; ?>">&larr;</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalHal; $i++): ?>
                <a href="ad_index.php?page=pengumuman&amp;hal=<?= $i; ?>"
                   class="<?= $i === $hal ? 'aktif' : ''; ?>"><?= $i; ?></a>
            <?php endfor; ?>
            <?php if ($hal < $totalHal): ?>
                <a href="ad_index.php?page=pengumuman&amp;hal=<?= $hal + 1; ?>">&rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
