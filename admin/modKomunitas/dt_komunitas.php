<?php
$q = mysqli_query($koneksi, "SELECT id, nama, deskripsi, gambar, tautan, urutan FROM tbl_komunitas ORDER BY urutan, id");
?>
<h1>Data Komunitas</h1>
<p class="ket">Komunitas tampil di halaman Komunitas HMTI. Urutan kecil tampil lebih dulu.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=tambahkomunitas" class="btn tambah">+ Tambah Komunitas</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:96px">Gambar</th>
                    <th style="width:180px">Nama</th>
                    <th>Deskripsi</th>
                    <th style="width:96px">Tautan</th>
                    <th style="width:84px">Urutan</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($k = mysqli_fetch_assoc($q)):
                    $ada = $k['gambar'] != '' && file_exists('../uploads/komunitas/' . $k['gambar']); ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <?php if ($ada): ?>
                                <img class="thumb" src="../uploads/komunitas/<?= e($k['gambar']); ?>" alt="">
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td><strong><?= e($k['nama']); ?></strong></td>
                        <td><?= e(mb_strimwidth($k['deskripsi'], 0, 80, '…')); ?></td>
                        <td class="tengah">
                            <?php if ($k['tautan']): ?>
                                <a class="tautan" href="<?= e($k['tautan']); ?>" target="_blank" rel="noopener">Buka</a>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td class="tengah angka"><?= (int)$k['urutan']; ?></td>
                        <td>
                            <div class="baris-aksi">
                                <a href="ad_index.php?page=ubahkomunitas&amp;id=<?= (int)$k['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="ad_index.php?page=hapuskomunitas"
                                      onsubmit="return confirm('Yakin ingin menghapus komunitas ini?');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$k['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if ($no === 1): ?>
                    <tr class="kosong-baris"><td colspan="7">Belum ada komunitas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
