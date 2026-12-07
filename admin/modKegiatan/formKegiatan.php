<?php
$id   = (int)($_GET['id'] ?? 0);
$data = [
    'judul'   => '',
    'isi'     => '',
    'gambar'  => '',
    'tanggal' => date('Y-m-d'),
    'status'  => 'published',
];

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_kegiatan WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Kegiatan tidak ditemukan.');
        header('Location: ad_index.php?page=kegiatan');
        exit;
    }
    $data = $baris;
}
$gambarLama = $data['gambar'];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['judul']   = trim($_POST['judul'] ?? '');
    $data['isi']     = trim($_POST['isi'] ?? '');
    $data['tanggal'] = trim($_POST['tanggal'] ?? '');
    $data['status']  = in_array($_POST['status'] ?? '', ['draft', 'published'], true)
        ? $_POST['status'] : 'draft';

    $tglValid   = DateTime::createFromFormat('Y-m-d', $data['tanggal']);
    $isiBersih  = bersihkan_html($data['isi']);
    $teksIsi    = trim(html_entity_decode(strip_tags($isiBersih), ENT_QUOTES, 'UTF-8'));
    $isiKosong  = $teksIsi === '' && !preg_match('/<img\b/i', $isiBersih);

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['judul'] === '' || $isiKosong || !$tglValid) {
        $galat = 'Judul, tanggal, dan isi artikel wajib diisi.';
    } else {
        [$gambarBaru, $err] = upload_foto($_FILES['gambar'] ?? null, '../uploads/kegiatan');
        $gambarAkhir = $gambarBaru ?: $gambarLama;

        if ($err) {
            $galat = $err;
        } elseif ($data['status'] === 'published' && !$gambarAkhir) {
            $galat = 'Gambar sampul wajib diunggah untuk menerbitkan artikel.';
        } else {
            if ($id) {
                if ($gambarBaru) {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_kegiatan SET judul=?, isi=?, tanggal=?, status=?, gambar=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'sssssi', $data['judul'], $isiBersih, $data['tanggal'], $data['status'], $gambarBaru, $id);
                    if ($gambarLama) @unlink('../uploads/kegiatan/' . basename($gambarLama));
                } else {
                    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_kegiatan SET judul=?, isi=?, tanggal=?, status=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, 'ssssi', $data['judul'], $isiBersih, $data['tanggal'], $data['status'], $id);
                }
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_kegiatan (judul, isi, tanggal, status, gambar, penulis) VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'ssssss', $data['judul'], $isiBersih, $data['tanggal'], $data['status'], $gambarBaru, $_SESSION['nama']);
            }
            mysqli_stmt_execute($stmt);

            set_flash($id ? 'Artikel kegiatan berhasil diubah.' : 'Artikel kegiatan berhasil disimpan.', 'sukses');
            header('Location: ad_index.php?page=kegiatan');
            exit;
        }
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Tulis'; ?> Kegiatan</h1>
<p class="ket">Artikel ini tampil di halaman Kegiatan pada website.</p>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="form-admin lebar" id="formKegiatan">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="judul">Judul Artikel</label>
            <input type="text" name="judul" id="judul" value="<?= e($data['judul']); ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tanggal">Tanggal Publikasi</label>
                <input type="date" name="tanggal" id="tanggal" value="<?= e($data['tanggal']); ?>" required>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="published" <?= $data['status'] === 'published' ? 'selected' : ''; ?>>
                        Published &mdash; tampil di website
                    </option>
                    <option value="draft" <?= $data['status'] === 'draft' ? 'selected' : ''; ?>>
                        Draft &mdash; belum tampil
                    </option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar Sampul</label>
            <?php if ($gambarLama && file_exists('../uploads/kegiatan/' . $gambarLama)): ?>
                <img class="thumb lebar besar" src="../uploads/kegiatan/<?= e($gambarLama); ?>" alt="">
            <?php endif; ?>
            <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/webp">
            <small class="hint">
                JPG, PNG, atau WebP, maksimal 5 MB. Disarankan lanskap (16:9).
                Wajib untuk artikel berstatus Published. <?= $id ? 'Kosongkan jika tidak ingin mengganti.' : ''; ?>
            </small>
        </div>

        <div class="form-group">
            <label for="isi">Isi Artikel</label>
            <textarea name="isi" id="isi" rows="16"><?= e($data['isi']); ?></textarea>
            <small class="hint">Gunakan toolbar untuk memformat teks, menambah tautan, tabel, atau menyisipkan gambar di dalam artikel.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Artikel' : 'Simpan Artikel'; ?></button>
            <a href="ad_index.php?page=kegiatan" class="btn netral">Batal</a>
        </div>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js"></script>
<script>
tinymce.init({
    selector: '#isi',
    height: 420,
    menubar: false,
    plugins: 'lists link image preview code table',
    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image table | removeformat code',
    branding: false,
    automatic_uploads: true,
    paste_data_images: true,
    relative_urls: false,
    remove_script_host: false,
    convert_urls: false,
    content_style: 'body { font-family: Poppins, sans-serif; font-size: 15px; line-height: 1.8; color: #26292e; } img { max-width: 100%; height: auto; }',
    images_upload_handler: function (blobInfo, success, failure) {
        var fd = new FormData();
        fd.append('file', blobInfo.blob(), blobInfo.filename());
        var token = document.querySelector('input[name="csrf"]');
        if (token) fd.append('csrf', token.value);

        fetch('modKegiatan/upload_editor.php', {
            method: 'POST',
            body: fd,
            credentials: 'same-origin'
        })
            .then(function (r) { return r.json().catch(function () { return null; }); })
            .then(function (data) {
                if (data && data.location) success(data.location);
                else failure('Gagal upload gambar' + (data && data.error ? ': ' + data.error : ''));
            })
            .catch(function () { failure('Gagal upload gambar'); });
    },
    setup: function (editor) {
        editor.on('change', function () { editor.save(); });
    }
});

document.getElementById('formKegiatan').addEventListener('submit', function () {
    if (window.tinymce) tinymce.triggerSave();
});
</script>