<?php
$q = mysqli_query($koneksi, "SELECT * FROM tbl_suara_mahasiswa ORDER BY status='baru' DESC, dibuat DESC");
?>
<h1>Suara Mahasiswa</h1>
<p class="ket">Aspirasi yang dikirim pengunjung. Pesan anonim tidak menyimpan identitas.</p>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:200px">Pengirim</th>
                    <th>Pesan</th>
                    <th style="width:110px">Status</th>
                    <th style="width:150px">Waktu</th>
                    <th style="width:190px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($s = mysqli_fetch_assoc($q)): ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <?php if ($s['anonim']): ?>
                                <span class="badge belum">Anonim</span>
                            <?php else: ?>
                                <strong><?= e($s['nama'] ?: '-'); ?></strong>
                                <small><?= e($s['nim'] ?: '-'); ?> &middot; <?= e($s['email'] ?: '-'); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= nl2br(e($s['pesan'])); ?></td>
                        <td><span class="badge <?= e($s['status']); ?>"><?= ucfirst($s['status']); ?></span></td>
                        <td><?= date('d M Y, H:i', strtotime($s['dibuat'])); ?></td>
                        <td>
                            <div class="baris-aksi">
                                <form method="post" action="ad_index.php?page=prosessuara">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$s['id']; ?>">
                                    <?php if ($s['status'] !== 'selesai'): ?>
                                        <button name="aksi" value="selesai" class="btn tambah">Selesai</button>
                                    <?php endif; ?>
                                    <button name="aksi" value="hapus" class="btn hapus"
                                            onclick="return confirm('Yakin ingin menghapus pesan ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($no === 1): ?>
                    <tr class="kosong-baris"><td colspan="6">Belum ada aspirasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
