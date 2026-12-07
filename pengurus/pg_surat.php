<?php
require_once __DIR__ . '/../config/surat.php';

$uid = (int)$_SESSION['user_id'];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis       = trim($_POST['jenis_surat'] ?? '');
    $ditunjukkan = trim($_POST['ditunjukkan'] ?? '');
    $keperluan   = trim($_POST['keperluan'] ?? '');
    $tanggal     = date('Y-m-d');
    $berkas      = null;

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($jenis === '' || $keperluan === '' || $ditunjukkan === '') {
        $galat = 'Jenis surat, keperluan, dan tujuan surat (Yth.) wajib diisi.';
    } else {
        [$berkas, $galat_berkas] = surat_simpan_lampiran($_FILES['lampiran'] ?? null);
        if ($galat_berkas !== null) {
            $galat = $galat_berkas;
        }
    }

    if ($galat === '') {
        $lampiranFile   = $berkas['lampiran'] ?? null;
        $lampiranNama   = $berkas['lampiran_nama'] ?? null;
        $lampiranMime   = $berkas['lampiran_mime'] ?? null;
        $lampiranUkuran = (int)($berkas['lampiran_ukuran'] ?? 0);

        $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_pengajuan_surat
            (user_id, jenis_surat, keperluan, ditunjukkan, lampiran, lampiran_nama, lampiran_mime, lampiran_ukuran, tanggal_pengajuan, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'menunggu')");
        mysqli_stmt_bind_param(
            $stmt,
            'issssssis',
            $uid,
            $jenis,
            $keperluan,
            $ditunjukkan,
            $lampiranFile,
            $lampiranNama,
            $lampiranMime,
            $lampiranUkuran,
            $tanggal
        );

        try {
            mysqli_stmt_execute($stmt);
            set_flash('Pengajuan surat berhasil dikirim.', 'sukses');
            header('Location: pg_index.php?page=surat');
            exit;
        } catch (Throwable $ex) {
            if (!empty($lampiranFile)) {
                $path = surat_folder_lampiran() . basename($lampiranFile);
                if (is_file($path)) unlink($path);
            }
            $galat = 'Pengajuan gagal disimpan. Silakan coba lagi.';
        }
    }
}

$q = mysqli_prepare($koneksi, "SELECT * FROM tbl_pengajuan_surat WHERE user_id = ? ORDER BY tanggal_pengajuan DESC, id DESC");
mysqli_stmt_bind_param($q, 'i', $uid);
mysqli_stmt_execute($q);
$hasil = mysqli_stmt_get_result($q);

$daftar = [];
$aktif = 0;
$selesai = 0;
while ($row = mysqli_fetch_assoc($hasil)) {
    $daftar[] = $row;
    if (in_array($row['status'], ['menunggu', 'diverifikasi', 'diproses'], true)) $aktif++;
    if ($row['status'] === 'selesai') $selesai++;
}
?>
<h1>Pengajuan Surat</h1>
<p class="ket">Ajukan surat HMTI dan pantau progresnya sampai surat selesai diunduh.</p>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" class="form-admin" enctype="multipart/form-data">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="jenis_surat">Jenis Surat</label>
            <input type="text" name="jenis_surat" id="jenis_surat" placeholder="Contoh: Surat Peminjaman Ruang" required>
        </div>

        <div class="form-group">
            <label for="ditunjukkan">Ditunjukkan Kepada (Yth.)</label>
            <input type="text" name="ditunjukkan" id="ditunjukkan"
                   placeholder="Contoh: Ketua BEM Universitas Bangka Belitung" required>
        </div>

        <div class="form-group">
            <label for="lampiran">Lampiran (opsional)</label>
            <input type="file" name="lampiran" id="lampiran"
                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp,.zip">
            <p class="hint">Maksimal 5 MB. Format: PDF, Word, Excel, PowerPoint, gambar, atau ZIP (mis. rundown/proposal).</p>
        </div>

        <div class="form-group">
            <label for="keperluan">Keperluan</label>
            <textarea name="keperluan" id="keperluan" rows="3" required></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn tambah">Kirim Pengajuan</button>
        </div>
    </form>
</div>

<div class="surat-riwayat-kepala">
    <div>
        <h2>Riwayat Pengajuan</h2>
        <p><?= $aktif; ?> surat sedang diproses &middot; <?= $selesai; ?> surat selesai</p>
    </div>
    <a href="pg_index.php?page=surat" class="surat-refresh">Muat ulang progres</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th>Jenis Surat &amp; Keperluan</th>
                    <th style="width:132px">Tanggal</th>
                    <th style="width:150px">Progres</th>
                    <th>Catatan Admin</th>
                    <th style="width:130px">Dokumen</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($daftar as $s): ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <strong><?= e($s['jenis_surat']); ?></strong>
                            <small>Yth. <?= e($s['ditunjukkan'] ?: '-'); ?></small>
                            <small><?= e($s['keperluan']); ?></small>
                            <?php if (!empty($s['lampiran']) && !empty($s['lampiran_nama'])): ?>
                                <a class="tautan" href="../surat_lampiran.php?id=<?= (int)$s['id']; ?>&amp;unduh=1">
                                    Lampiran: <?= e($s['lampiran_nama']); ?>
                                </a>
                                <small><?= e(surat_ukuran_file($s['lampiran_ukuran'])); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= tgl_indo($s['tanggal_pengajuan']); ?></td>
                        <td>
                            <div class="progres-sel">
                                <span class="badge <?= e(surat_kelas_badge($s['status'])); ?>"><?= e(surat_label_status($s['status'])); ?></span>
                                <?= surat_mini_progres_html($s['status']); ?>
                                <?php if ($s['status'] !== 'ditolak'): ?>
                                    <small>Tahap <?= surat_tahap_ke($s['status']); ?> dari 4</small>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><?= $s['catatan_admin'] ? e($s['catatan_admin']) : '-'; ?></td>
                        <td>
                            <?php if ($s['status'] === 'selesai'): ?>
                                <div class="dokumen-tabel">
                                    <?php if ($s['dokumen']): ?>
                                        <a class="tautan" href="../surat_dokumen.php?id=<?= (int)$s['id']; ?>&amp;unduh=1">Unduh PDF</a>
                                        <small><?= e(surat_ukuran_file($s['dokumen_ukuran'])); ?></small>
                                    <?php endif; ?>
                                    <?php if ($s['tautan_drive']): ?>
                                        <a class="tautan" href="<?= e($s['tautan_drive']); ?>" target="_blank" rel="noopener">Buka Drive</a>
                                    <?php endif; ?>
                                    <?php if (!$s['dokumen'] && !$s['tautan_drive']): ?>
                                        <span class="sel-muted">Belum tersedia</span>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="sel-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$daftar): ?>
                    <tr class="kosong-baris"><td colspan="6">Belum ada pengajuan surat. Kirim pengajuan pertama Anda lewat formulir di atas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
