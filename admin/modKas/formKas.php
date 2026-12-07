<?php
require_once __DIR__ . '/../../config/kas.php';

$id = (int)($_GET['id'] ?? 0);
$data = ['periode' => date('Y-m'), 'total_pemasukan' => '0', 'total_pengeluaran' => '0', 'catatan' => ''];

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tbl_kas_laporan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$row) {
        set_flash('Laporan kas tidak ditemukan.');
        header('Location: ad_index.php?page=kas');
        exit;
    }
    $data = $row;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['periode'] = trim($_POST['periode'] ?? '');
    $data['total_pemasukan'] = trim($_POST['total_pemasukan'] ?? '');
    $data['total_pengeluaran'] = trim($_POST['total_pengeluaran'] ?? '');
    $data['catatan'] = trim($_POST['catatan'] ?? '');
    $pemasukan = is_numeric($data['total_pemasukan']) ? (float)$data['total_pemasukan'] : -1;
    $pengeluaran = is_numeric($data['total_pengeluaran']) ? (float)$data['total_pengeluaran'] : -1;

    if (!csrf_valid()) {
        $errors[] = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif (!kas_periode_valid($data['periode'])) {
        $errors[] = 'Pilih periode bulan dan tahun yang valid.';
    } elseif ($pemasukan < 0 || $pengeluaran < 0) {
        $errors[] = 'Nominal pemasukan dan pengeluaran harus bernilai nol atau lebih.';
    } else {
        $check = mysqli_prepare($koneksi, "SELECT id FROM tbl_kas_laporan WHERE periode = ? AND id <> ? LIMIT 1");
        mysqli_stmt_bind_param($check, 'si', $data['periode'], $id);
        mysqli_stmt_execute($check);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
            $errors[] = 'Laporan untuk bulan tersebut sudah ada. Buka laporan yang ada untuk mengubahnya.';
        }
    }

    if (!$errors) {
        try {
            if ($id > 0) {
                $stmt = mysqli_prepare($koneksi, "UPDATE tbl_kas_laporan SET periode=?, total_pemasukan=?, total_pengeluaran=?, catatan=NULLIF(?, '') WHERE id=?");
                mysqli_stmt_bind_param($stmt, 'sddsi', $data['periode'], $pemasukan, $pengeluaran, $data['catatan'], $id);
                mysqli_stmt_execute($stmt);
                $laporanId = $id;
            } else {
                $userId = (int)$_SESSION['user_id'];
                $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_kas_laporan (periode, total_pemasukan, total_pengeluaran, catatan, dibuat_oleh) VALUES (?, ?, ?, NULLIF(?, ''), ?)");
                mysqli_stmt_bind_param($stmt, 'sddsi', $data['periode'], $pemasukan, $pengeluaran, $data['catatan'], $userId);
                mysqli_stmt_execute($stmt);
                $laporanId = (int)mysqli_insert_id($koneksi);
            }

            $uploadErrors = kas_unggah_dokumen($koneksi, $_FILES['dokumen'] ?? [], $laporanId);
            if ($uploadErrors) {
                set_flash('Laporan tersimpan, tetapi sebagian dokumen bermasalah: ' . implode(' ', $uploadErrors));
                header('Location: ad_index.php?page=ubahkas&id=' . $laporanId);
                exit;
            }
            set_flash($id > 0 ? 'Laporan bulanan berhasil diperbarui.' : 'Laporan bulanan berhasil disimpan dan dapat dilihat pengurus.', 'sukses');
            header('Location: ad_index.php?page=kas');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = 'Laporan gagal disimpan. Periksa periode dan coba lagi.';
        }
    }
}

$dokumen = $id > 0 ? kas_dokumen_laporan($koneksi, $id) : null;
?>
<h1><?= $id > 0 ? 'Edit' : 'Tambah'; ?> Laporan Kas Bulanan</h1>
<p class="ket">Isi rekap bulan berjalan. Saldo bulan dan saldo kumulatif dihitung otomatis.</p>

<div class="kas-form-panel">
    <?php foreach ($errors as $error): ?><div class="flash error"><?= e($error); ?></div><?php endforeach; ?>
    <form method="post" enctype="multipart/form-data" class="form-admin lebar kas-form">
        <?= csrf_field(); ?>
        <div class="form-row">
            <div class="form-group">
                <label for="periode">Bulan Laporan</label>
                <input type="month" name="periode" id="periode" value="<?= e($data['periode']); ?>" required>
                <span class="hint">Satu laporan untuk setiap bulan.</span>
            </div>
            <div class="form-group">
                <label for="catatan">Catatan Periode</label>
                <input type="text" name="catatan" id="catatan" maxlength="1000" value="<?= e($data['catatan']); ?>" placeholder="Contoh: kegiatan dan kebutuhan bulan ini">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="total_pemasukan">Total Pemasukan (Rp)</label>
                <input type="number" name="total_pemasukan" id="total_pemasukan" min="0" step="1" value="<?= e($data['total_pemasukan']); ?>" required>
            </div>
            <div class="form-group">
                <label for="total_pengeluaran">Total Pengeluaran (Rp)</label>
                <input type="number" name="total_pengeluaran" id="total_pengeluaran" min="0" step="1" value="<?= e($data['total_pengeluaran']); ?>" required>
            </div>
        </div>
        <div class="kas-saldo-preview">
            <span>Saldo periode ini</span>
            <strong id="saldoPeriode">Rp 0</strong>
            <small>otomatis dihitung dari pemasukan dikurangi pengeluaran</small>
        </div>
        <div class="form-group">
            <label for="dokumen">Dokumen Rincian Kas</label>
            <input type="file" name="dokumen[]" id="dokumen" accept="application/pdf,image/jpeg,image/png,image/webp" multiple>
            <span class="hint">Boleh beberapa file. Format PDF, JPG, PNG, WebP; Maksimal 5 MB per file.</span>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn <?= $id > 0 ? 'edit' : 'tambah'; ?>"><?= $id > 0 ? 'Simpan Perubahan' : 'Simpan Laporan'; ?></button>
            <a href="ad_index.php?page=kas" class="btn netral">Batal</a>
        </div>
    </form>
</div>

<?php if ($dokumen && mysqli_num_rows($dokumen) > 0): ?>
    <div class="kas-form-panel kas-dokumen-admin">
        <h2>Dokumen yang Sudah Diunggah</h2>
        <?php while ($doc = mysqli_fetch_assoc($dokumen)): ?>
            <div class="kas-dokumen-item">
                <div><strong><?= e($doc['nama_asli']); ?></strong><small><?= e(kas_ukuran_file($doc['ukuran'])); ?> Â· <?= e(date('d/m/Y', strtotime($doc['diunggah']))); ?></small></div>
                <div class="kas-aksi">
                    <a class="btn lihat" href="../keuangan_dokumen.php?id=<?= (int)$doc['id']; ?>" target="_blank" rel="noopener">Lihat</a>
                    <form method="post" action="ad_index.php?page=hapusdokumenkas" class="inline" onsubmit="return confirm('Hapus dokumen ini?');">
                        <?= csrf_field(); ?>
                        <input type="hidden" name="id" value="<?= (int)$doc['id']; ?>">
                        <input type="hidden" name="laporan_id" value="<?= $id; ?>">
                        <button class="btn hapus">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>
<script src="../js/kas.js"></script>
