<?php
$id   = (int)($_GET['id'] ?? 0);
$data = ['nama' => '', 'jumlah' => 1, 'keterangan' => ''];

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_inventaris WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Barang tidak ditemukan.');
        header('Location: ad_index.php?page=inventaris');
        exit;
    }
    $data = $baris;
}
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama']       = trim($_POST['nama'] ?? '');
    $data['jumlah']     = max(1, (int)($_POST['jumlah'] ?? 1));
    $data['keterangan'] = trim($_POST['keterangan'] ?? '');

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['nama'] === '') {
        $galat = 'Nama barang wajib diisi.';
    } else {
        if ($id) {
            // Total stok tidak boleh lebih kecil dari unit yang sedang dipinjam.
            $sAktif = mysqli_prepare($koneksi, "SELECT COALESCE(SUM(jumlah),0) FROM tbl_peminjaman
                WHERE inventaris_id = ? AND status IN ('menunggu','disetujui')");
            mysqli_stmt_bind_param($sAktif, 'i', $id);
            mysqli_stmt_execute($sAktif);
            $dipinjamAktif = (int)mysqli_fetch_row(mysqli_stmt_get_result($sAktif))[0];

            if ($data['jumlah'] < $dipinjamAktif) {
                $galat = 'Total stok tidak boleh lebih kecil dari ' . $dipinjamAktif . ' unit yang sedang dipinjam.';
            }
        }

        if ($galat === '') {
            if ($id) {
                $selisih = $data['jumlah'] - (int)$baris['jumlah'];
                $stmt = mysqli_prepare($koneksi, "UPDATE tbl_inventaris
                    SET nama = ?, jumlah = ?, tersedia = GREATEST(0, tersedia + ?), keterangan = ?
                    WHERE id = ?");
                mysqli_stmt_bind_param($stmt, 'siisi', $data['nama'], $data['jumlah'], $selisih, $data['keterangan'], $id);
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_inventaris (nama, jumlah, tersedia, keterangan)
                    VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'siis', $data['nama'], $data['jumlah'], $data['jumlah'], $data['keterangan']);
            }
            mysqli_stmt_execute($stmt);
            set_flash($id ? 'Barang berhasil diubah.' : 'Barang berhasil ditambahkan.', 'sukses');
            header('Location: ad_index.php?page=inventaris');
            exit;
        }
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Tambah'; ?> Barang Inventaris</h1>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" class="form-admin">
        <?= csrf_field(); ?>
        <div class="form-group">
            <label for="nama">Nama Barang</label>
            <input type="text" name="nama" id="nama" value="<?= e($data['nama']); ?>" required>
        </div>
        <div class="form-group">
            <label for="jumlah">Total Stok</label>
            <input type="number" name="jumlah" id="jumlah" min="1" value="<?= (int)$data['jumlah']; ?>" required>
            <span class="hint">Jumlah unit yang dimiliki HMTI. Stok tersedia berkurang otomatis saat pengurus mengajukan peminjaman.</span>
        </div>
        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="3"><?= e($data['keterangan']); ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Barang' : 'Simpan Barang'; ?></button>
            <a href="ad_index.php?page=inventaris" class="btn netral">Batal</a>
        </div>
    </form>
</div>
