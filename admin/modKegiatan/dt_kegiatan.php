<?php
$per  = 10;
$hal  = max(1, (int)($_GET['hal'] ?? 1));

$total    = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tbl_kegiatan"))[0];
$totalHal = max(1, (int)ceil($total / $per));
$hal      = min($hal, $totalHal);
$offset   = ($hal - 1) * $per;

$q = mysqli_query($koneksi, "SELECT id, judul, gambar, penulis, tanggal, status
        FROM tbl_kegiatan
        ORDER BY tanggal DESC, id DESC
        LIMIT $per OFFSET $offset");
?>
<h1>Data Kegiatan</h1>
<p class="ket">Kelola artikel berita HMTI. Artikel berstatus draft tidak tampil di website.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=tambahkegiatan" class="btn tambah">+ Tulis Kegiatan</a>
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
                    <th style="width:130px">Penulis</th>
                    <th style="width:130px">Tanggal</th>
                    <th style="width:230px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; while ($k = mysqli_fetch_assoc($q)):
                    $ada = $k['gambar'] != '' && file_exists('../uploads/kegiatan/' . $k['gambar']); ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <?php if ($ada): ?>
                                <img class="thumb lebar" src="../uploads/kegiatan/<?= e($k['gambar']); ?>" alt="">
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td><strong><?= e($k['judul']); ?></strong></td>
                        <td>
                            <span class="badge <?= $k['status'] === 'published' ? 'terlaksana' : 'belum'; ?>">
                                <?= $k['status'] === 'published' ? 'Published' : 'Draft'; ?>
                            </span>
                        </td>
                        <td><?= e($k['penulis']); ?></td>
                        <td><?= tgl_indo($k['tanggal']); ?></td>
                        <td>
                            <div class="baris-aksi">
                                <a href="../index.php?page=kegiatan_detail&amp;id=<?= (int)$k['id']; ?>"
                                   target="_blank" rel="noopener" class="btn lihat">
                                    <?= $k['status'] === 'published' ? 'Lihat' : 'Pratinjau'; ?>
                                </a>
                                <a href="ad_index.php?page=ubahkegiatan&amp;id=<?= (int)$k['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="ad_index.php?page=hapuskegiatan"
                                      onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$k['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if ($total === 0): ?>
                    <tr class="kosong-baris"><td colspan="7">Belum ada kegiatan. Silakan tulis artikel baru.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

    <?php if ($totalHal > 1): ?>
        <div class="pagination-admin">
            <?php if ($hal > 1): ?>
                <a href="ad_index.php?page=kegiatan&amp;hal=<?= $hal - 1; ?>">&larr;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalHal; $i++): ?>
                <a href="ad_index.php?page=kegiatan&amp;hal=<?= $i; ?>"
                   class="<?= $i === $hal ? 'aktif' : ''; ?>"><?= $i; ?></a>
            <?php endfor; ?>

            <?php if ($hal < $totalHal): ?>
                <a href="ad_index.php?page=kegiatan&amp;hal=<?= $hal + 1; ?>">&rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
