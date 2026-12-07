<?php
$id   = (int)($_GET['id'] ?? 0);
$data = ['departemen_id' => '', 'nama' => '', 'deskripsi' => '', 'gambar' => '', 'tanggal' => date('Y-m-d'), 'status' => 'belum'];
$folderGambar = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'proker';
$urlFolderGambar = '../uploads/proker/';


if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_proker WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Program kerja tidak ditemukan.');
        header('Location: ad_index.php?page=proker');
        exit;
    }
    $data = $baris;
}
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['departemen_id'] = (int)($_POST['departemen_id'] ?? 0);
    $data['nama']          = trim($_POST['nama'] ?? '');
    $data['deskripsi']     = trim($_POST['deskripsi'] ?? '');
    $data['tanggal']       = trim($_POST['tanggal'] ?? '');
    $data['status']        = ($_POST['status'] ?? '') === 'terlaksana' ? 'terlaksana' : 'belum';
    $tglValid = DateTime::createFromFormat('!Y-m-d', $data['tanggal']);
    $hasilTanggal = DateTime::getLastErrors();
    if (
        !$tglValid
        || ($hasilTanggal !== false && ($hasilTanggal['warning_count'] > 0 || $hasilTanggal['error_count'] > 0))
        || $tglValid->format('Y-m-d') !== $data['tanggal']
    ) {
        $tglValid = false;
    }

    // Proses upload gambar
    $gambar_baru = $data['gambar'] ?? '';
    if (!empty($_FILES['gambar']['name'])) {
        $ext_ok  = ['jpg','jpeg','png','webp','gif'];
        $ekstensi = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (!in_array($ekstensi, $ext_ok) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            $galat = 'Gambar tidak valid. Gunakan JPG, PNG, WebP, atau GIF.';
        } elseif ((int)$_FILES['gambar']['size'] > 5 * 1024 * 1024) {
            $galat = 'Ukuran gambar maksimal 5 MB.';
        } else {
            if (
                !is_dir($folderGambar)
                && !@mkdir($folderGambar, 0755, true)
                && !is_dir($folderGambar)
            ) {
                $galat = 'Folder penyimpanan gambar tidak dapat dibuat. Periksa konfigurasi folder uploads.';
                error_log('Tidak dapat membuat folder upload program kerja: ' . $folderGambar);
            } elseif (!is_writable($folderGambar)) {
                $galat = 'Folder penyimpanan gambar tidak dapat ditulisi. Periksa izin folder uploads/proker.';
                error_log('Folder upload program kerja tidak dapat ditulisi: ' . $folderGambar);
            } else {
                $nama_file = bin2hex(random_bytes(8)) . '.' . $ekstensi;
                $tujuan    = $folderGambar . DIRECTORY_SEPARATOR . $nama_file;
                if (@move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                    // Hapus gambar lama jika ada
                    $gambarLama = basename((string)$data['gambar']);
                    if ($gambarLama !== '' && is_file($folderGambar . DIRECTORY_SEPARATOR . $gambarLama)) {
                        @unlink($folderGambar . DIRECTORY_SEPARATOR . $gambarLama);
                    }
                    $gambar_baru = $nama_file;
                } else {
                    $galat = 'Gagal menyimpan gambar. Periksa izin folder uploads/proker.';
                    error_log('Gagal memindahkan gambar program kerja ke: ' . $tujuan);
                }
            }
        }
    }

    if (!$galat) {
        if (!csrf_valid()) {
            $galat = 'Sesi tidak valid. Muat ulang halaman.';
        } elseif ($data['departemen_id'] < 1 || $data['nama'] === '' || !$tglValid) {
            $galat = 'Departemen, nama program, dan tanggal wajib diisi.';
        } else {
            if ($id) {
                $stmt = mysqli_prepare($koneksi, "UPDATE tbl_proker SET departemen_id=?, nama=?, deskripsi=?, gambar=?, tanggal=?, status=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, 'isssssi', $data['departemen_id'], $data['nama'], $data['deskripsi'], $gambar_baru, $data['tanggal'], $data['status'], $id);
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_proker (departemen_id, nama, deskripsi, gambar, tanggal, status) VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'isssss', $data['departemen_id'], $data['nama'], $data['deskripsi'], $gambar_baru, $data['tanggal'], $data['status']);
            }
            mysqli_stmt_execute($stmt);
            set_flash($id ? 'Program kerja berhasil diubah.' : 'Program kerja berhasil ditambahkan.', 'sukses');
            header('Location: ad_index.php?page=proker');
            exit;
        }
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Tambah'; ?> Program Kerja</h1>
<p class="ket">Data ini tampil di halaman Program Kerja departemen.</p>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="form-admin">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="departemen_id">Departemen</label>
            <select name="departemen_id" id="departemen_id" required>
                <option value="">&mdash; Pilih departemen &mdash;</option>
                <?php $q_dept = mysqli_query($koneksi, "SELECT id, nama FROM tbl_departemen WHERE kode <> 'PEJABAT' ORDER BY urutan");
                while ($d = mysqli_fetch_assoc($q_dept)): ?>
                    <option value="<?= (int)$d['id']; ?>" <?= (int)$data['departemen_id'] === (int)$d['id'] ? 'selected' : ''; ?>>
                        <?= e($d['nama']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nama">Nama Program Kerja</label>
            <input type="text" name="nama" id="nama" value="<?= e($data['nama']); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4"><?= e($data['deskripsi']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar <small style="font-weight:400;color:#7a8591">(opsional, JPG/PNG/WebP/GIF, maks 5 MB)</small></label>
            <?php $gambarSaatIni = basename((string)$data['gambar']); ?>
            <?php if ($gambarSaatIni !== '' && is_file($folderGambar . DIRECTORY_SEPARATOR . $gambarSaatIni)): ?>
                <div style="margin-bottom:8px">
                    <img src="<?= e($urlFolderGambar . rawurlencode($gambarSaatIni)); ?>" alt="Gambar saat ini" style="max-height:120px;border-radius:8px;border:1px solid #e3e8ed">
                </div>
            <?php endif; ?>
            <input type="file" name="gambar" id="gambar" accept="image/*">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="<?= e($data['tanggal']); ?>" required>
                <small class="hint">Tanggal masa lalu boleh dipilih jika program kerja baru dicatat setelah kegiatan berlangsung.</small>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="belum" <?= $data['status'] === 'belum' ? 'selected' : ''; ?>>Belum terlaksana</option>
                    <option value="terlaksana" <?= $data['status'] === 'terlaksana' ? 'selected' : ''; ?>>Terlaksana</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Proker' : 'Simpan Proker'; ?></button>
            <a href="ad_index.php?page=proker" class="btn netral">Batal</a>
        </div>
    </form>
</div>
