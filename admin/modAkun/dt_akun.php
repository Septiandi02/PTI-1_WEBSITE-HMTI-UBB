<?php
$q_pending = mysqli_query($koneksi, "SELECT id, nama, nim, email, dibuat FROM tbl_user
    WHERE status='pending' ORDER BY dibuat");
$q_aktif = mysqli_query($koneksi, "SELECT id, nama, nim, email, is_psdm FROM tbl_user
    WHERE status='aktif' AND role='pengurus' ORDER BY nama");
?>
<h1>Persetujuan Akun</h1>
<p class="ket">Setujui pendaftaran baru, dan tandai akun yang bertugas di PSDM (dapat membaca Suara Mahasiswa).</p>

<div class="das-bagian">
    <h2>Menunggu Persetujuan</h2>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th style="width:150px">NIM</th>
                    <th>Email</th>
                    <th style="width:190px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $adaData = false; while ($u = mysqli_fetch_assoc($q_pending)): $adaData = true; ?>
                    <tr>
                        <td><strong><?= e($u['nama']); ?></strong></td>
                        <td><?= e($u['nim']); ?></td>
                        <td><?= e($u['email']); ?></td>
                        <td>
                            <div class="baris-aksi">
                                <form method="post" action="ad_index.php?page=prosesakun">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$u['id']; ?>">
                                    <button name="aksi" value="setuju" class="btn tambah">Setujui</button>
                                </form>
                                <form method="post" action="ad_index.php?page=prosesakun">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$u['id']; ?>">
                                    <button name="aksi" value="tolak" class="btn hapus">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if (!$adaData): ?>
                    <tr class="kosong-baris"><td colspan="4">Tidak ada pendaftaran baru.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="das-bagian">
    <h2>Pengurus Aktif</h2>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th style="width:150px">NIM</th>
                    <th>Email</th>
                    <th style="width:110px">PSDM</th>
                    <th style="width:190px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $adaData = false; while ($u = mysqli_fetch_assoc($q_aktif)): $adaData = true; ?>
                    <tr>
                        <td><strong><?= e($u['nama']); ?></strong></td>
                        <td><?= e($u['nim']); ?></td>
                        <td><?= e($u['email']); ?></td>
                        <td class="tengah"><?= $u['is_psdm'] ? '<span class="badge terlaksana">Ya</span>' : '-'; ?></td>
                        <td>
                            <div class="baris-aksi">
                                <form method="post" action="ad_index.php?page=prosesakun">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$u['id']; ?>">
                                    <?php if ($u['is_psdm']): ?>
                                        <button name="aksi" value="psdm_off" class="btn edit">Cabut PSDM</button>
                                    <?php else: ?>
                                        <button name="aksi" value="psdm_on" class="btn edit">Jadikan PSDM</button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if (!$adaData): ?>
                    <tr class="kosong-baris"><td colspan="5">Belum ada akun pengurus aktif.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>