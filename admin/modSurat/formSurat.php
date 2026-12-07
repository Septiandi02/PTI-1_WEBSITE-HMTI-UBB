<?php
require_once dirname(__DIR__, 2) . '/config/surat.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT s.*, u.nama AS pengaju
    FROM tbl_pengajuan_surat s
    JOIN tbl_user u ON u.id = s.user_id
    WHERE s.id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$surat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<?php if (!$surat): ?>
    <h1>Ubah Progres Surat</h1>
    <div class="flash error">Pengajuan surat tidak ditemukan.</div>
    <a class="btn netral" href="ad_index.php?page=surat">&larr; Kembali ke daftar</a>
<?php else: ?>
    <h1>Ubah Progres Surat</h1>
    <p class="ket">Perbarui tahap, unggah PDF, atau tempel tautan Google Drive. Perubahan langsung terlihat oleh pengurus.</p>

    <div class="toolbar-admin">
        <a class="btn netral" href="ad_index.php?page=surat">&larr; Kembali ke daftar</a>
    </div>

    <div class="kartu-tabel" style="margin-bottom:18px">
        <div class="tabel-wrap">
            <table class="tabel-data">
                <thead>
                    <tr><th style="width:200px">Data Pengajuan</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    <tr><td>Pengaju</td><td><?= e($surat['pengaju']); ?></td></tr>
                    <tr><td>Jenis surat</td><td><?= e($surat['jenis_surat']); ?></td></tr>
                    <tr><td>Ditunjukkan kepada</td><td><?= e($surat['ditunjukkan'] ?: '-'); ?></td></tr>
                    <tr><td>Tanggal pengajuan</td><td><?= tgl_indo($surat['tanggal_pengajuan']); ?></td></tr>
                    <tr><td>Keperluan</td><td><?= e($surat['keperluan']); ?></td></tr>
                    <tr>
                        <td>Lampiran</td>
                        <td>
                            <?php if (!empty($surat['lampiran']) && !empty($surat['lampiran_nama'])): ?>
                                <a class="tautan" href="../surat_lampiran.php?id=<?= (int)$surat['id']; ?>" target="_blank" rel="noopener">
                                    <?= e($surat['lampiran_nama']); ?>
                                </a>
                                <small><?= e(surat_ukuran_file($surat['lampiran_ukuran'])); ?></small>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Progres saat ini</td>
                        <td>
                            <div class="progres-sel">
                                <span class="badge <?= e(surat_kelas_badge($surat['status'])); ?>"><?= e(surat_label_status($surat['status'])); ?></span>
                                <?= surat_mini_progres_html($surat['status']); ?>
                                <?php if ($surat['status'] !== 'ditolak'): ?>
                                    <small>Tahap <?= surat_tahap_ke($surat['status']); ?> dari 4</small>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <tr><td>Terakhir diubah</td><td><?= $surat['diubah'] ? e(date('d/m/Y H:i', strtotime($surat['diubah']))) : '-'; ?></td></tr>
                    <tr><td>Selesai pada</td><td><?= $surat['tanggal_selesai'] ? e(date('d/m/Y H:i', strtotime($surat['tanggal_selesai']))) : '-'; ?></td></tr>
                    <?php if ($surat['catatan_admin']): ?>
                        <tr><td>Catatan admin</td><td><?= e($surat['catatan_admin']); ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="kartu-admin">
        <h2>Dokumen Surat</h2>
        <?php if ($surat['dokumen'] || $surat['tautan_drive']): ?>
            <div class="surat-dokumen">
                <?= ikon_dashboard('unduh'); ?>
                <div class="surat-dokumen-isi">
                    <?php if ($surat['dokumen']): ?>
                        <strong><?= e($surat['dokumen_nama'] ?: 'surat.pdf'); ?></strong>
                        <small>PDF &middot; <?= e(surat_ukuran_file($surat['dokumen_ukuran'])); ?></small>
                    <?php endif; ?>
                    <?php if ($surat['tautan_drive']): ?>
                        <strong><?= $surat['dokumen'] ? 'Tautan Google Drive' : 'Surat via Google Drive'; ?></strong>
                        <small class="surat-tautan"><?= e($surat['tautan_drive']); ?></small>
                    <?php endif; ?>
                </div>
                <div class="surat-dokumen-aksi">
                    <?php if ($surat['dokumen']): ?>
                        <a class="btn lihat" href="../surat_dokumen.php?id=<?= (int)$surat['id']; ?>" target="_blank" rel="noopener">Lihat</a>
                        <a class="btn lihat" href="../surat_dokumen.php?id=<?= (int)$surat['id']; ?>&amp;unduh=1">Unduh</a>
                        <form method="post" action="ad_index.php?page=prosessurat"
                              onsubmit="return confirm('Hapus dokumen PDF surat ini?');">
                            <?= csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= (int)$surat['id']; ?>">
                            <button name="aksi" value="hapusdokumen" class="btn hapus">Hapus PDF</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($surat['tautan_drive']): ?>
                        <a class="btn lihat" href="<?= e($surat['tautan_drive']); ?>" target="_blank" rel="noopener">Buka Drive</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <p class="sel-muted">Belum ada PDF atau tautan Drive untuk pengajuan ini.</p>
        <?php endif; ?>
    </div>

    <div class="kartu-admin">
        <h2>Perbarui Progres</h2>
        <?php if ($surat['status'] === 'ditolak'): ?>
            <p class="ket" style="margin-bottom:12px">Pengajuan ini sudah ditolak. Buka kembali untuk melanjutkan proses.</p>
            <form method="post" action="ad_index.php?page=prosessurat">
                <?= csrf_field(); ?>
                <input type="hidden" name="id" value="<?= (int)$surat['id']; ?>">
                <button type="submit" name="aksi" value="buka" class="btn edit">Buka Kembali Pengajuan</button>
            </form>
        <?php else: ?>
            <form method="post" action="ad_index.php?page=prosessurat" enctype="multipart/form-data" class="surat-form">
                <?= csrf_field(); ?>
                <input type="hidden" name="id" value="<?= (int)$surat['id']; ?>">

                <div class="surat-form-grid">
                    <div class="surat-field">
                        <label for="status">Progres surat</label>
                        <select name="status" id="status">
                            <?php foreach (surat_tahapan() as $kunci => $info): ?>
                                <option value="<?= e($kunci); ?>" <?= $surat['status'] === $kunci ? 'selected' : ''; ?>><?= e($info[0]); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="surat-field">
                        <label for="dokumen">Unggah PDF surat (maks 5 MB)</label>
                        <input type="file" name="dokumen" id="dokumen" accept="application/pdf">
                    </div>
                    <div class="surat-field">
                        <label for="tautan_drive">Tautan Google Drive</label>
                        <input type="url" name="tautan_drive" id="tautan_drive"
                               value="<?= e($surat['tautan_drive']); ?>" placeholder="https://drive.google.com/...">
                    </div>
                </div>

                <div class="surat-field">
                    <label for="catatan_admin">Catatan untuk pengurus (opsional)</label>
                    <textarea name="catatan_admin" id="catatan_admin" rows="3"><?= e($surat['catatan_admin']); ?></textarea>
                </div>

                <div class="surat-form-aksi">
                    <button type="submit" name="aksi" value="perbarui" class="btn edit">Simpan Progres</button>
                    <button type="submit" name="aksi" value="tolak" class="btn hapus" formnovalidate
                            onclick="return confirm('Tolak pengajuan surat ini? Pengurus akan melihat catatan Anda.');">Tolak Pengajuan</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
<?php endif; ?>
