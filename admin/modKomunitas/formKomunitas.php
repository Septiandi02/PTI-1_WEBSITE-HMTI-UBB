<?php
$id   = (int)($_GET['id'] ?? 0);
$data = [
    'nama'      => '',
    'deskripsi' => '',
    'gambar'    => '',
    'tautan'    => '',
    'urutan'    => 1,
];

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_komunitas WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Komunitas tidak ditemukan.');
        header('Location: ad_index.php?page=komunitas');
        exit;
    }
    $data = $baris;
}
$gambarLama = $data['gambar'];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama']      = trim($_POST['nama'] ?? '');
    $data['deskripsi'] = trim($_POST['deskripsi'] ?? '');
    $data['tautan']    = trim($_POST['tautan'] ?? '');
    $data['urutan']    = (int)($_POST['urutan'] ?? 0);

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['nama'] === '' || $data['deskripsi'] === '') {
        $galat = 'Nama dan deskripsi komunitas wajib diisi.';
    } else {
        [$gambarBaru, $err] = upload_foto($_FILES['gambar'] ?? null, '../uploads/komunitas');
        if ($err) {
            $galat = $err;
        } else {
            if ($id) {
                if ($gambarBaru) {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_komunitas SET nama=?, deskripsi=?, gambar=?, tautan=?, urutan=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'ssssii', $data['nama'], $data['deskripsi'], $gambarBaru, $data['tautan'], $data['urutan'], $id);
                    if ($gambarLama) @unlink('../uploads/komunitas/' . basename($gambarLama));
                } else {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_komunitas SET nama=?, deskripsi=?, tautan=?, urutan=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'sssii', $data['nama'], $data['deskripsi'], $data['tautan'], $data['urutan'], $id);
                }
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_komunitas (nama, deskripsi, gambar, tautan, urutan) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'ssssi', $data['nama'], $data['deskripsi'], $gambarBaru, $data['tautan'], $data['urutan']);
            }
            mysqli_stmt_execute($stmt);

            set_flash($id ? 'Komunitas berhasil diubah.' : 'Komunitas berhasil ditambahkan.', 'sukses');
            header('Location: ad_index.php?page=komunitas');
            exit;
        }
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Tambah'; ?> Komunitas</h1>
<p class="ket">Data ini tampil sebagai kartu di halaman Komunitas HMTI.</p>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="form-admin">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="nama">Nama Komunitas</label>
            <input type="text" name="nama" id="nama" value="<?= e($data['nama']); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="5" required><?= e($data['deskripsi']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar / Logo (opsional)</label>
            <?php if ($gambarLama && file_exists('../uploads/komunitas/' . $gambarLama)): ?>
                <img class="thumb lebar besar" src="../uploads/komunitas/<?= e($gambarLama); ?>" alt="">
            <?php endif; ?>
            <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/webp">
            <small class="hint">JPG, PNG, atau WebP, maksimal 5 MB. <?= $id ? 'Kosongkan jika tidak ingin mengganti.' : ''; ?></small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tautan">Tautan (opsional)</label>
                <input type="text" name="tautan" id="tautan" value="<?= e($data['tautan']); ?>" placeholder="https://instagram.com/...">
                <small class="hint">Link Instagram, WhatsApp, atau halaman komunitas.</small>
            </div>
            <div class="form-group">
                <label for="urutan">Urutan Tampil</label>
                <input type="number" name="urutan" id="urutan" value="<?= (int)$data['urutan']; ?>" min="0">
                <small class="hint">Angka kecil tampil lebih dulu.</small>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Komunitas' : 'Simpan Komunitas'; ?></button>
            <a href="ad_index.php?page=komunitas" class="btn netral">Batal</a>
        </div>
    </form>
</div>
