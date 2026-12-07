<?php
$id   = (int)($_GET['id'] ?? 0);
$data = ['departemen_id' => '', 'nama' => '', 'jabatan' => '', 'foto' => '', 'urutan' => 1];

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_pengurus WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Data tidak ditemukan.');
        header('Location: ad_index.php?page=struktur');
        exit;
    }
    $data = $baris;
}
$fotoLama = $data['foto'];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['departemen_id'] = (int)($_POST['departemen_id'] ?? 0);
    $data['nama']          = trim($_POST['nama'] ?? '');
    $data['jabatan']       = trim($_POST['jabatan'] ?? '');
    $data['urutan']        = (int)($_POST['urutan'] ?? 0);

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['departemen_id'] < 1 || $data['nama'] === '' || $data['jabatan'] === '') {
        $galat = 'Departemen, nama, dan jabatan wajib diisi.';
    } else {
        [$fotoBaru, $err] = upload_foto($_FILES['foto'] ?? null, '../uploads/pengurus');
        if ($err) {
            $galat = $err;
        } else {
            if ($id) {
                if ($fotoBaru) {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_pengurus SET departemen_id=?, nama=?, jabatan=?, urutan=?, foto=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'issisi', $data['departemen_id'], $data['nama'], $data['jabatan'], $data['urutan'], $fotoBaru, $id);
                    if ($fotoLama) @unlink('../uploads/pengurus/' . basename($fotoLama));
                } else {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_pengurus SET departemen_id=?, nama=?, jabatan=?, urutan=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'issii', $data['departemen_id'], $data['nama'], $data['jabatan'], $data['urutan'], $id);
                }
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_pengurus (departemen_id, nama, jabatan, foto, urutan) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'isssi', $data['departemen_id'], $data['nama'], $data['jabatan'], $fotoBaru, $data['urutan']);
            }
            mysqli_stmt_execute($stmt);

            set_flash($id ? 'Data berhasil diubah.' : 'Data berhasil ditambahkan.', 'sukses');
            header('Location: ad_index.php?page=struktur');
            exit;
        }
    }
}
$q_dept = mysqli_query($koneksi, "SELECT id, nama FROM tbl_departemen ORDER BY urutan");
?>
<h1><?= $id ? 'Ubah' : 'Tambah'; ?> Pengurus</h1>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="form-admin">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="departemen_id">Departemen</label>
            <select name="departemen_id" id="departemen_id" required>
                <option value="">-- Pilih Departemen --</option>
                <?php while ($d = mysqli_fetch_assoc($q_dept)): ?>
                    <option value="<?= (int)$d['id']; ?>" <?= $d['id'] == $data['departemen_id'] ? 'selected' : ''; ?>>
                        <?= e($d['nama']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="<?= e($data['nama']); ?>" required>
        </div>

        <div class="form-group">
            <label for="jabatan">Jabatan</label>
            <input type="text" name="jabatan" id="jabatan" value="<?= e($data['jabatan']); ?>" placeholder="contoh: Wakil Ketua Himpunan" required>
        </div>

        <div class="form-group">
            <label for="urutan">Urutan Tampil</label>
            <input type="number" name="urutan" id="urutan" min="0" value="<?= (int)$data['urutan']; ?>" required>
            <small class="hint">Angka kecil tampil lebih dulu (Ketua = 1, Wakil = 2, dst.).</small>
        </div>

        <div class="form-group">
            <label for="foto">Foto</label>
            <?php if ($fotoLama && file_exists('../uploads/pengurus/' . $fotoLama)): ?>
                <img class="thumb besar" src="../uploads/pengurus/<?= e($fotoLama); ?>" alt="">
            <?php endif; ?>
            <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp">
            <small class="hint">JPG, PNG, atau WebP, maksimal 5 MB. Disarankan rasio 3:4 (potret). <?= $id ? 'Kosongkan jika tidak ingin mengganti foto.' : 'Boleh dikosongkan, nanti tampil inisial nama.'; ?></small>
        </div>

        <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Data' : 'Simpan Data'; ?></button>
        <a href="ad_index.php?page=struktur" class="btn netral">Batal</a>
    </form>
</div>