<?php
$id   = (int)($_GET['id'] ?? 0);
$data = [
    'judul'     => '',
    'deskripsi' => '',
    'gambar'    => '',
    'tanggal'   => date('Y-m-d'),
    'status'    => 'akan_datang',
];

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_aktivitas WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Aktivitas tidak ditemukan.');
        header('Location: ad_index.php?page=aktivitas');
        exit;
    }
    $data = $baris;
}
$gambarLama = $data['gambar'];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['judul']     = trim($_POST['judul'] ?? '');
    $data['deskripsi'] = trim($_POST['deskripsi'] ?? '');
    $data['tanggal']   = trim($_POST['tanggal'] ?? '');
    $data['status']    = in_array($_POST['status'] ?? '', ['akan_datang', 'selesai'], true)
        ? $_POST['status'] : 'akan_datang';
    $tglValid = DateTime::createFromFormat('Y-m-d', $data['tanggal']);

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['judul'] === '' || !$tglValid) {
        $galat = 'Judul dan tanggal wajib diisi.';
    } else {
        [$gambarBaru, $err] = upload_foto($_FILES['gambar'] ?? null, '../uploads/aktivitas');
        $gambarAkhir = $gambarBaru ?: $gambarLama;

        if ($err) {
            $galat = $err;
        } else {
            if ($id) {
                if ($gambarBaru) {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_aktivitas SET judul=?, deskripsi=?, gambar=?, tanggal=?, status=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'sssssi', $data['judul'], $data['deskripsi'], $gambarBaru, $data['tanggal'], $data['status'], $id);
                    if ($gambarLama) @unlink('../uploads/aktivitas/' . basename($gambarLama));
                } else {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_aktivitas SET judul=?, deskripsi=?, tanggal=?, status=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'ssssi', $data['judul'], $data['deskripsi'], $data['tanggal'], $data['status'], $id);
                }
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_aktivitas (judul, deskripsi, gambar, tanggal, status) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'sssss', $data['judul'], $data['deskripsi'], $gambarBaru, $data['tanggal'], $data['status']);
            }
            mysqli_stmt_execute($stmt);
            set_flash($id ? 'Aktivitas berhasil diubah.' : 'Aktivitas berhasil ditambahkan.', 'sukses');
            header('Location: ad_index.php?page=aktivitas');
            exit;
        }
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Tambah'; ?> Aktivitas</h1>
<p class="ket">Aktivitas ini akan tampil di bagian "Aktivitas Terbaru" pada halaman beranda.</p>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="form-admin">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="judul">Judul Aktivitas</label>
            <input type="text" name="judul" id="judul" value="<?= e($data['judul']); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi <small style="font-weight:400;color:#7a8591">(opsional)</small></label>
            <textarea name="deskripsi" id="deskripsi" rows="4"><?= e($data['deskripsi']); ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tanggal">Tanggal Kegiatan</label>
                <input type="date" name="tanggal" id="tanggal" value="<?= e($data['tanggal']); ?>" required>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="akan_datang" <?= $data['status'] === 'akan_datang' ? 'selected' : ''; ?>>Akan Datang</option>
                    <option value="selesai"     <?= $data['status'] === 'selesai'     ? 'selected' : ''; ?>>Selesai</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar Sampul <small style="font-weight:400;color:#7a8591">(opsional, JPG/PNG/WebP)</small></label>
            <?php if ($gambarLama && file_exists('../uploads/aktivitas/' . $gambarLama)): ?>
                <img class="thumb lebar besar" src="../uploads/aktivitas/<?= e($gambarLama); ?>" alt="">
            <?php endif; ?>
            <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/webp">
            <small class="hint">
                JPG, PNG, atau WebP, maksimal 5 MB. Disarankan lanskap (16:9).
                <?= $id ? 'Kosongkan jika tidak ingin mengganti.' : ''; ?>
            </small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Aktivitas' : 'Simpan Aktivitas'; ?></button>
            <a href="ad_index.php?page=aktivitas" class="btn netral">Batal</a>
        </div>
    </form>
</div>
