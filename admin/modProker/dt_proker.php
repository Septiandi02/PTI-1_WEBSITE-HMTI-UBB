<?php
$q = mysqli_query($koneksi, "SELECT p.id, p.nama, p.deskripsi, p.tanggal, p.status, d.nama AS departemen
    FROM tbl_proker p
    JOIN tbl_departemen d ON d.id = p.departemen_id
    ORDER BY d.urutan, p.tanggal DESC");
?>
<h1>Data Program Kerja</h1>
<p class="ket">Program kerja tampil di halaman Proker pada website.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=tambahproker" class="btn tambah">+ Tambah Proker</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:170px">Departemen</th>
                    <th>Program Kerja</th>
                    <th style="width:130px">Tanggal</th>
                    <th style="width:120px">Status</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($p = mysqli_fetch_assoc($q)): ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td><?= e($p['departemen']); ?></td>
                        <td>
                            <strong><?= e($p['nama']); ?></strong>
                            <small><?= e(mb_strimwidth($p['deskripsi'], 0, 70, '…')); ?></small>
                        </td>
                        <td><?= tgl_indo($p['tanggal']); ?></td>
                        <td>
                            <span class="badge <?= $p['status'] === 'terlaksana' ? 'terlaksana' : 'belum'; ?>">
                                <?= $p['status'] === 'terlaksana' ? 'Terlaksana' : 'Belum'; ?>
                            </span>
                        </td>
                        <td>
                            <div class="baris-aksi">
                                <a href="ad_index.php?page=ubahproker&amp;id=<?= (int)$p['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="ad_index.php?page=hapusproker"
                                      onsubmit="return confirm('Yakin ingin menghapus program kerja ini?');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($no === 1): ?>
                    <tr class="kosong-baris"><td colspan="6">Belum ada program kerja.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
