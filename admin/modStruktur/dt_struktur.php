<?php
$q = mysqli_query($koneksi, "SELECT p.id, p.nama, p.jabatan, p.foto, p.urutan, d.nama AS departemen
    FROM tbl_pengurus p
    JOIN tbl_departemen d ON d.id = p.departemen_id
    ORDER BY d.urutan, p.urutan");
?>
<h1>Data Pengurus</h1>
<p class="ket">Data ini tampil di halaman Struktur Organisasi. Urutan kecil tampil lebih dulu dalam departemennya.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=tambahstruktur" class="btn tambah">+ Tambah Pengurus</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:80px">Foto</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th style="width:84px">Urutan</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($p = mysqli_fetch_assoc($q)):
                    $ada = $p['foto'] != '' && file_exists('../uploads/pengurus/' . $p['foto']); ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <?php if ($ada): ?>
                                <img class="thumb" src="../uploads/pengurus/<?= e($p['foto']); ?>" alt="">
                            <?php else: ?>
                                <span class="thumb kosong-foto"><?= e(inisial($p['nama'])); ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($p['nama']); ?></td>
                        <td><?= e($p['jabatan']); ?></td>
                        <td><?= e($p['departemen']); ?></td>
                        <td class="tengah angka"><?= (int)$p['urutan']; ?></td>
                        <td>
                            <div class="baris-aksi">
                                <a href="ad_index.php?page=ubahstruktur&amp;id=<?= (int)$p['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="ad_index.php?page=hapusstruktur"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if ($no === 1): ?>
                    <tr class="kosong-baris"><td colspan="7">Belum ada data pengurus.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>