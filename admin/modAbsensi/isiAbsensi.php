<?php
$id = (int)($_GET['id'] ?? 0);
$s = mysqli_prepare($koneksi, "SELECT * FROM tbl_absensi_sesi WHERE id = ?");
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);
$sesi = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

if (!$sesi) {
    set_flash('Sesi absensi tidak ditemukan.');
    header('Location: ad_index.php?page=absensi');
    exit;
}

$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } else {
        $statusArr = $_POST['status'] ?? [];
        $diizinkan = ['hadir', 'izin', 'sakit', 'alfa'];

        $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_absensi_kehadiran (sesi_id, user_id, status)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE status = VALUES(status)");
        $q_user = mysqli_query($koneksi, "SELECT id FROM tbl_user WHERE role='pengurus' AND status='aktif'");
        while ($u = mysqli_fetch_assoc($q_user)) {
            $uid = (int)$u['id'];
            $st  = $statusArr[$uid] ?? 'alfa';
            if (!in_array($st, $diizinkan, true)) $st = 'alfa';
            mysqli_stmt_bind_param($stmt, 'iis', $id, $uid, $st);
            mysqli_stmt_execute($stmt);
        }
        set_flash('Kehadiran berhasil disimpan.', 'sukses');
        header('Location: ad_index.php?page=absensi');
        exit;
    }
}

$q = mysqli_prepare($koneksi, "SELECT u.id, u.nama, h.status
    FROM tbl_user u
    LEFT JOIN tbl_absensi_kehadiran h ON h.user_id = u.id AND h.sesi_id = ?
    WHERE u.role = 'pengurus' AND u.status = 'aktif'
    ORDER BY u.nama");
mysqli_stmt_bind_param($q, 'i', $id);
mysqli_stmt_execute($q);
$q_orang = mysqli_stmt_get_result($q);
?>
<h1>Isi Kehadiran</h1>
<p class="ket"><?= e($sesi['judul']); ?> &middot; <?= tgl_indo($sesi['tanggal']); ?></p>

<div class="absensi-panel">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" class="form-absensi">
        <?= csrf_field(); ?>
        <div class="absensi-list">
            <?php $jumlahOrang = 0; while ($o = mysqli_fetch_assoc($q_orang)):
                $jumlahOrang++;
                $st = $o['status'] ?: 'alfa'; ?>
                <fieldset class="absensi-orang">
                    <legend class="sr-only">Status <?= e($o['nama']); ?></legend>
                    <div class="absensi-identitas">
                        <span class="absensi-inisial"><?= e(inisial($o['nama'])); ?></span>
                        <strong><?= e($o['nama']); ?></strong>
                    </div>
                    <div class="absensi-status" role="radiogroup" aria-label="Status <?= e($o['nama']); ?>">
                        <?php foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alfa' => 'Alfa'] as $val => $label):
                            $radioId = 'status-' . (int)$o['id'] . '-' . $val; ?>
                            <input type="radio" id="<?= $radioId; ?>" name="status[<?= (int)$o['id']; ?>]"
                                   value="<?= $val; ?>" <?= $st === $val ? 'checked' : ''; ?>>
                            <label class="status-<?= $val; ?>" for="<?= $radioId; ?>"><?= $label; ?></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            <?php endwhile; ?>
        </div>

        <?php if ($jumlahOrang === 0): ?>
            <div class="das-kosong"><?= ikon_dashboard('akun'); ?>Belum ada akun pengurus aktif untuk diabsen.</div>
        <?php else: ?>
            <div class="absensi-actions">
                <span><?= $jumlahOrang; ?> pengurus dalam sesi ini</span>
                <div class="form-actions">
                    <button type="submit" class="btn tambah">Simpan Kehadiran</button>
                    <a href="ad_index.php?page=absensi" class="btn netral">Batal</a>
                </div>
            </div>
        <?php endif; ?>
    </form>
</div>
