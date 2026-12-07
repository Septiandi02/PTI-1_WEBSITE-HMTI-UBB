<?php
$id   = (int)($_GET['id'] ?? 0);
$data = [
    'judul'    => '',
    'kategori' => 'Umum',
    'isi'      => '',
    'gambar'   => '',
    'tanggal'  => date('Y-m-d'),
    'status'   => 'published',
];

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_pengumuman WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Pengumuman tidak ditemukan.');
        header('Location: ad_index.php?page=pengumuman');
        exit;
    }
    $data = $baris;
}
$gambarLama = $data['gambar'];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['judul']    = trim($_POST['judul'] ?? '');
    $data['kategori'] = trim($_POST['kategori'] ?? 'Umum');
    $data['isi']      = trim($_POST['isi'] ?? '');
    $data['tanggal']  = trim($_POST['tanggal'] ?? '');
    $data['status']   = in_array($_POST['status'] ?? '', ['draft', 'published'], true)
        ? $_POST['status'] : 'draft';

    $tglValid = DateTime::createFromFormat('Y-m-d', $data['tanggal']);

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['judul'] === '' || $data['isi'] === '' || $data['kategori'] === '' || !$tglValid) {
        $galat = 'Judul, kategori, tanggal, dan isi pengumuman wajib diisi.';
    } else {
        [$gambarBaru, $err] = upload_foto($_FILES['gambar'] ?? null, '../uploads/pengumuman');
        if ($err) {
            $galat = $err;
        } else {
            if ($id) {
                if ($gambarBaru) {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_pengumuman SET judul=?, kategori=?, isi=?, tanggal=?, status=?, gambar=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'ssssssi', $data['judul'], $data['kategori'], $data['isi'], $data['tanggal'], $data['status'], $gambarBaru, $id);
                    if ($gambarLama) @unlink('../uploads/pengumuman/' . basename($gambarLama));
                } else {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_pengumuman SET judul=?, kategori=?, isi=?, tanggal=?, status=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'sssssi', $data['judul'], $data['kategori'], $data['isi'], $data['tanggal'], $data['status'], $id);
                }
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_pengumuman (judul, kategori, isi, gambar, penulis, tanggal, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'sssssss', $data['judul'], $data['kategori'], $data['isi'], $gambarBaru, $_SESSION['nama'], $data['tanggal'], $data['status']);
            }
            mysqli_stmt_execute($stmt);

            set_flash($id ? 'Pengumuman berhasil diubah.' : 'Pengumuman berhasil disimpan.', 'sukses');
            header('Location: ad_index.php?page=pengumuman');
            exit;
        }
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Tulis'; ?> Pengumuman</h1>
<p class="ket">Pengumuman tampil di halaman Pengumuman pada website.</p>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="form-admin lebar">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="judul">Judul Pengumuman</label>
            <input type="text" name="judul" id="judul" value="<?= e($data['judul']); ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <input type="text" name="kategori" id="kategori" list="daftarKategori"
                       value="<?= e($data['kategori']); ?>" required>
                <datalist id="daftarKategori">
                    <option value="Umum"></option>
                    <option value="Open Recruitment"></option>
                    <option value="Lomba"></option>
                    <option value="Akademik"></option>
                    <option value="Kegiatan"></option>
                </datalist>
            </div>
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="<?= e($data['tanggal']); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="published" <?= $data['status'] === 'published' ? 'selected' : ''; ?>>Published &mdash; tampil di website</option>
                    <option value="draft" <?= $data['status'] === 'draft' ? 'selected' : ''; ?>>Draft &mdash; belum tampil</option>
                </select>
            </div>
            <div class="form-group">
                <label for="gambar">Gambar (opsional)</label>
                <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/webp">
                <small class="hint">JPG, PNG, atau WebP, maksimal 5 MB. <?= $id ? 'Kosongkan jika tidak ingin mengganti.' : ''; ?></small>
            </div>
        </div>

        <?php if ($gambarLama && file_exists('../uploads/pengumuman/' . $gambarLama)): ?>
            <div class="form-group">
                <img class="thumb lebar besar" src="../uploads/pengumuman/<?= e($gambarLama); ?>" alt="">
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="isi">Isi Pengumuman</label>
            <textarea name="isi" id="isi" rows="8" required><?= e($data['isi']); ?></textarea>
            <small class="hint">Tekan Enter dua kali untuk membuat paragraf baru.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Pengumuman' : 'Simpan Pengumuman'; ?></button>
            <a href="ad_index.php?page=pengumuman" class="btn netral">Batal</a>
        </div>
    </form>
</div>
