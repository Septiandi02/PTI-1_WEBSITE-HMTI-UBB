<?php
$id   = (int)($_GET['id'] ?? 0);
$data = ['judul' => '', 'tanggal' => date('Y-m-d')];

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_absensi_sesi WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Sesi absensi tidak ditemukan.');
        header('Location: ad_index.php?page=absensi');
        exit;
    }
    $data = $baris;
}
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['judul']   = trim($_POST['judul'] ?? '');
    $data['tanggal'] = trim($_POST['tanggal'] ?? '');
    $tglValid = DateTime::createFromFormat('Y-m-d', $data['tanggal']);

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['judul'] === '' || !$tglValid) {
        $galat = 'Nama sesi dan tanggal wajib diisi.';
    } else {
        if ($id) {
            $stmt = mysqli_prepare($koneksi, "UPDATE tbl_absensi_sesi SET judul=?, tanggal=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'ssi', $data['judul'], $data['tanggal'], $id);
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_absensi_sesi (judul, tanggal) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, 'ss', $data['judul'], $data['tanggal']);
        }
        mysqli_stmt_execute($stmt);
        set_flash($id ? 'Sesi absensi berhasil diubah.' : 'Sesi absensi berhasil dibuat.', 'sukses');
        header('Location: ad_index.php?page=absensi');
        exit;
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Buat'; ?> Sesi Absensi</h1>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" class="form-admin">
        <?= csrf_field(); ?>
        <div class="form-group">
            <label for="judul">Nama Sesi</label>
            <input type="text" name="judul" id="judul" value="<?= e($data['judul']); ?>" required>
        </div>
        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" value="<?= e($data['tanggal']); ?>" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Sesi' : 'Simpan Sesi'; ?></button>
            <a href="ad_index.php?page=absensi" class="btn netral">Batal</a>
        </div>
    </form>
</div>
