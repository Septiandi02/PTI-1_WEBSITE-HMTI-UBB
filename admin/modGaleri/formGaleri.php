<?php
$id   = (int)($_GET['id'] ?? 0);
$data = ['gambar' => '', 'caption' => ''];

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_galeri WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Foto tidak ditemukan.');
        header('Location: ad_index.php?page=galeri');
        exit;
    }
    $data = $baris;
}
$gambarLama = $data['gambar'];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['caption'] = trim($_POST['caption'] ?? '');

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['caption'] === '') {
        $galat = 'Caption wajib diisi.';
    } else {
        [$gambarBaru, $err] = upload_foto($_FILES['gambar'] ?? null, '../uploads/galeri');
        if ($err) {
            $galat = $err;
        } elseif (!$id && !$gambarBaru) {
            $galat = 'Foto wajib diunggah.';
        } else {
            if ($id) {
                if ($gambarBaru) {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_galeri SET caption=?, gambar=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'ssi', $data['caption'], $gambarBaru, $id);
                    if ($gambarLama) @unlink('../uploads/galeri/' . basename($gambarLama));
                } else {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_galeri SET caption=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'si', $data['caption'], $id);
                }
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_galeri (gambar, caption) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, 'ss', $gambarBaru, $data['caption']);
            }
            mysqli_stmt_execute($stmt);

            set_flash($id ? 'Foto berhasil diubah.' : 'Foto berhasil ditambahkan.', 'sukses');
            header('Location: ad_index.php?page=galeri');
            exit;
        }
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Tambah'; ?> Foto Galeri</h1>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="form-admin">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="gambar">Foto</label>
            <?php if ($gambarLama && file_exists('../uploads/galeri/' . $gambarLama)): ?>
                <img class="thumb lebar besar" src="../uploads/galeri/<?= e($gambarLama); ?>" alt="">
            <?php endif; ?>
            <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/webp" <?= $id ? '' : 'required'; ?>>
            <small class="hint">JPG, PNG, atau WebP, maksimal 5 MB. <?= $id ? 'Kosongkan jika tidak ingin mengganti foto.' : ''; ?></small>
        </div>

        <div class="form-group">
            <label for="caption">Caption</label>
            <input type="text" name="caption" id="caption" maxlength="200" value="<?= e($data['caption']); ?>"
                   placeholder="contoh: Malam Keakraban HMTI 2026" required>
        </div>

        <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Foto' : 'Simpan Foto'; ?></button>
        <a href="ad_index.php?page=galeri" class="btn netral">Batal</a>
    </form>
</div>