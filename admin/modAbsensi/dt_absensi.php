<?php
$q = mysqli_query($koneksi, "SELECT s.id, s.judul, s.tanggal,
    (SELECT COUNT(*) FROM tbl_absensi_kehadiran h WHERE h.sesi_id = s.id AND h.status = 'hadir') AS hadir,
    (SELECT COUNT(*) FROM tbl_user u WHERE u.role = 'pengurus' AND u.status = 'aktif') AS total
    FROM tbl_absensi_sesi s
    ORDER BY s.tanggal DESC, s.id DESC");
?>
<h1>Absensi Kehadiran</h1>
<p class="ket">Buat sesi absensi, lalu isi kehadiran pengurus.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=tambahabsensi" class="btn tambah">+ Buat Sesi Absensi</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th>Nama Sesi</th>
                    <th style="width:150px">Tanggal</th>
                    <th style="width:180px">Kehadiran</th>
                    <th style="width:330px;min-width:330px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($s = mysqli_fetch_assoc($q)): ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td><strong><?= e($s['judul']); ?></strong></td>
                        <td><?= tgl_indo($s['tanggal']); ?></td>
                        <td><span class="badge terlaksana"><?= (int)$s['hadir']; ?></span> / <?= (int)$s['total']; ?> pengurus</td>
                        <td>
                            <div class="baris-aksi">
                                <a href="ad_index.php?page=isiabsensi&amp;id=<?= (int)$s['id']; ?>" class="btn tambah">Isi Kehadiran</a>
                                <a href="ad_index.php?page=ubahabsensi&amp;id=<?= (int)$s['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="ad_index.php?page=hapusabsensi"
                                      onsubmit="return confirm('Yakin ingin menghapus sesi absensi ini?');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$s['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($no === 1): ?>
                    <tr class="kosong-baris"><td colspan="5">Belum ada sesi absensi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
