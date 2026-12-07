<?php
require_once dirname(__DIR__, 2) . '/config/surat.php';

$q = mysqli_query($koneksi, "SELECT s.*, u.nama AS pengaju
    FROM tbl_pengajuan_surat s
    JOIN tbl_user u ON u.id = s.user_id
    ORDER BY FIELD(s.status, 'menunggu', 'diverifikasi', 'diproses', 'selesai', 'ditolak'),
             s.tanggal_pengajuan DESC, s.id DESC");

$daftar = [];
$ringkas = ['menunggu' => 0, 'diverifikasi' => 0, 'diproses' => 0, 'selesai' => 0, 'ditolak' => 0];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
    if (isset($ringkas[$row['status']])) {
        $ringkas[$row['status']]++;
    }
}
$aktif = $ringkas['menunggu'] + $ringkas['diverifikasi'] + $ringkas['diproses'];
?>
<h1>Pengajuan Surat</h1>
<p class="ket"><?= $aktif; ?> pengajuan aktif &middot; <?= $ringkas['selesai']; ?> selesai. Klik Ubah untuk memperbarui progres, PDF, atau tautan Drive.</p>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:150px">Pengaju</th>
                    <th>Jenis Surat &amp; Keperluan</th>
                    <th style="width:132px">Tanggal</th>
                    <th style="width:150px">Progres</th>
                    <th>Catatan Admin</th>
                    <th style="width:82px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($daftar as $s): ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td><?= e($s['pengaju']); ?></td>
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
                                <?php if ($s['dokumen']): ?><span class="chip aman">PDF</span><?php endif; ?>
                                <?php if ($s['tautan_drive']): ?><span class="chip dipakai">Drive</span><?php endif; ?>
                            </div>
                        </td>
                        <td><?= $s['catatan_admin'] ? e($s['catatan_admin']) : '-'; ?></td>
                        <td><a class="btn edit" href="ad_index.php?page=ubahsurat&amp;id=<?= (int)$s['id']; ?>">Ubah</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$daftar): ?>
                    <tr class="kosong-baris"><td colspan="7">Belum ada pengajuan surat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
