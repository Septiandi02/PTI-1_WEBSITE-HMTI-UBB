<?php
$q = mysqli_query($koneksi, "SELECT id, gambar, caption FROM tbl_galeri ORDER BY id DESC");
?>
<h1>Data Galeri</h1>
<p class="ket">Foto tampil di halaman Galeri, yang terbaru di depan.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=tambahgaleri" class="btn tambah">+ Tambah Foto</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:110px">Foto</th>
                    <th>Caption</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($g = mysqli_fetch_assoc($q)):
                    $ada = file_exists('../uploads/galeri/' . $g['gambar']); ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <?php if ($ada): ?>
                                <img class="thumb lebar" src="../uploads/galeri/<?= e($g['gambar']); ?>" alt="">
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td><?= e($g['caption']); ?></td>
                        <td>
                            <div class="baris-aksi">
                                <a href="ad_index.php?page=ubahgaleri&amp;id=<?= (int)$g['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="ad_index.php?page=hapusgaleri"
                                      onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$g['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if ($no === 1): ?>
                    <tr class="kosong-baris"><td colspan="4">Belum ada foto galeri.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>