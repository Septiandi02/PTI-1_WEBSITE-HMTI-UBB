<?php
require_once __DIR__ . '/../config/kas.php';

$laporan = [];
$q = mysqli_query($koneksi, "SELECT l.*,
    (SELECT COUNT(*) FROM tbl_kas_dokumen d WHERE d.laporan_id = l.id) AS jumlah_dokumen
    FROM tbl_kas_laporan l ORDER BY l.periode DESC");
while ($row = mysqli_fetch_assoc($q)) $laporan[] = $row;

$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
    COALESCE(SUM(total_pemasukan),0) AS pemasukan,
    COALESCE(SUM(total_pengeluaran),0) AS pengeluaran,
    COUNT(*) AS periode
    FROM tbl_kas_laporan"));
$saldoKas = (float)$total['pemasukan'] - (float)$total['pengeluaran'];

$saldoBerjalan = [];
$berjalan = 0.0;
foreach (array_reverse($laporan) as $row) {
    $berjalan += kas_saldo_laporan($row);
    $saldoBerjalan[(int)$row['id']] = $berjalan;
}
?>
<h1>Laporan Keuangan HMTI</h1>
<p class="ket">Rekap kas organisasi yang diperbarui admin setiap bulan.</p>

<div class="stat-grid kas-ringkasan">
    <div class="stat"><span class="stat-nilai"><?= rupiah($total['pemasukan']); ?></span><small>Total pemasukan</small></div>
    <div class="stat"><span class="stat-nilai"><?= rupiah($total['pengeluaran']); ?></span><small>Total pengeluaran</small></div>
    <div class="stat kas-saldo-stat"><span class="stat-nilai"><?= rupiah($saldoKas); ?></span><small>Saldo kas kumulatif</small></div>
    <div class="stat"><span class="stat-nilai"><?= (int)$total['periode']; ?></span><small>Laporan bulanan</small></div>
</div>

<div class="kas-toolbar">
    <div>
        <h2>Arsip Laporan Bulanan</h2>
        <p>Pilih periode untuk melihat pemasukan, pengeluaran, saldo, dan dokumen rincian.</p>
    </div>
</div>

<?php if ($laporan): ?>
    <div class="kas-laporan-list">
        <?php foreach ($laporan as $row):
            $saldoBulan = kas_saldo_laporan($row);
            $dokumen = kas_dokumen_laporan($koneksi, (int)$row['id']); ?>
            <article class="kas-laporan">
                <header class="kas-laporan-head">
                    <div><span class="kas-periode-label">Periode laporan</span><h3><?= e(kas_periode_label($row['periode'])); ?></h3></div>
                    <span class="kas-dokumen-jumlah"><?= (int)$row['jumlah_dokumen']; ?> dokumen</span>
                </header>
                <div class="kas-laporan-angka">
                    <div><small>Pemasukan</small><strong><?= rupiah($row['total_pemasukan']); ?></strong></div>
                    <div><small>Pengeluaran</small><strong><?= rupiah($row['total_pengeluaran']); ?></strong></div>
                    <div><small>Saldo bulan</small><strong class="<?= $saldoBulan < 0 ? 'negatif' : ''; ?>"><?= rupiah($saldoBulan); ?></strong></div>
                    <div><small>Saldo berjalan</small><strong class="saldo-berjalan <?= ($saldoBerjalan[(int)$row['id']] ?? 0) < 0 ? 'negatif' : ''; ?>"><?= rupiah($saldoBerjalan[(int)$row['id']] ?? 0); ?></strong></div>
                </div>
                <?php if (!empty($row['catatan'])): ?><p class="kas-catatan-ringkas"><?= e($row['catatan']); ?></p><?php endif; ?>
                <?php if (mysqli_num_rows($dokumen) > 0): ?>
                    <div class="kas-dokumen-list">
                        <strong class="kas-dokumen-judul">Dokumen rincian</strong>
                        <?php while ($doc = mysqli_fetch_assoc($dokumen)): ?>
                            <div class="kas-dokumen-item">
                                <div><strong><?= e($doc['nama_asli']); ?></strong><small><?= e(kas_ukuran_file($doc['ukuran'])); ?> · diunggah <?= e(date('d/m/Y', strtotime($doc['diunggah']))); ?></small></div>
                                <div class="kas-aksi">
                                    <a class="btn lihat" href="../keuangan_dokumen.php?id=<?= (int)$doc['id']; ?>" target="_blank" rel="noopener">Lihat</a>
                                    <a class="btn lihat kas-unduh" href="../keuangan_dokumen.php?id=<?= (int)$doc['id']; ?>&amp;unduh=1">Unduh</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="kas-belum-dokumen">Belum ada dokumen rincian untuk periode ini.</p>
                <?php endif; ?>
                <footer class="kas-laporan-footer"><span>Diperbarui <?= e(date('d/m/Y', strtotime($row['diubah']))); ?></span></footer>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="kas-kosong"><strong>Belum ada laporan keuangan</strong><p>Laporan bulanan akan muncul di sini setelah admin menerbitkannya.</p></div>
<?php endif; ?>
