<?php
if (empty($_SESSION['is_psdm'])) {
    set_flash('Halaman ini hanya untuk akun PSDM.');
    header('Location: pg_index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id   = (int)($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';
    if (in_array($aksi, ['dibaca', 'selesai'], true)) {
        $stmt = mysqli_prepare($koneksi, "UPDATE tbl_suara_mahasiswa SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'si', $aksi, $id);
        mysqli_stmt_execute($stmt);
        set_flash('Status pesan diperbarui.', 'sukses');
    }
    header('Location: pg_index.php?page=suara');
    exit;
}

$q = mysqli_query($koneksi, "SELECT * FROM tbl_suara_mahasiswa ORDER BY status = 'baru' DESC, dibuat DESC");
?>
<h1>Suara Mahasiswa</h1>
<p class="ket">Kotak aspirasi khusus akun PSDM. Identitas pengirim anonim tidak disimpan.</p>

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
                    <th style="width:200px">Aksi</th>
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
                        <td class="pg-pesan"><?= e($s['pesan']); ?></td>
                        <td><span class="badge <?= e($s['status']); ?>"><?= ucfirst($s['status']); ?></span></td>
                        <td><?= date('d M Y, H:i', strtotime($s['dibuat'])); ?></td>
                        <td>
                            <div class="baris-aksi">
                                <form method="post">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$s['id']; ?>">
                                    <?php if ($s['status'] === 'baru'): ?>
                                        <button name="aksi" value="dibaca" class="btn edit">Dibaca</button>
                                    <?php endif; ?>
                                    <?php if ($s['status'] !== 'selesai'): ?>
                                        <button name="aksi" value="selesai" class="btn tambah">Selesai</button>
                                    <?php endif; ?>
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
