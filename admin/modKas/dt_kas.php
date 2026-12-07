<?php
require_once __DIR__ . '/../../config/kas.php';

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
$saldoAkhir = (float)$total['pemasukan'] - (float)$total['pengeluaran'];

$saldoBerjalan = [];
$berjalan = 0.0;
foreach (array_reverse($laporan) as $row) {
    $berjalan += kas_saldo_laporan($row);
    $saldoBerjalan[(int)$row['id']] = $berjalan;
}
?>
<h1>Laporan Keuangan Kas</h1>
<p class="ket">Satu laporan per bulan. Pengurus dapat melihat ringkasan dan dokumen bukti setelah laporan disimpan.</p>

<div class="stat-grid kas-ringkasan">
    <div class="stat"><span class="stat-nilai"><?= rupiah($total['pemasukan']); ?></span><small>Total pemasukan</small></div>
    <div class="stat"><span class="stat-nilai"><?= rupiah($total['pengeluaran']); ?></span><small>Total pengeluaran</small></div>
    <div class="stat kas-saldo-stat"><span class="stat-nilai"><?= rupiah($saldoAkhir); ?></span><small>Saldo kas kumulatif</small></div>
    <div class="stat"><span class="stat-nilai"><?= (int)$total['periode']; ?></span><small>Laporan bulanan</small></div>
</div>

<div class="kas-toolbar">
    <div>
        <h2>Laporan per Bulan</h2>
        <p>Saldo kas dihitung dari akumulasi seluruh laporan sampai periode tersebut.</p>
    </div>
    <a href="ad_index.php?page=tambahkas" class="btn tambah">+ Tambah Laporan</a>
</div>

<?php if ($laporan): ?>
    <div class="kas-laporan-list">
        <?php foreach ($laporan as $row): $saldoBulan = kas_saldo_laporan($row); ?>
            <article class="kas-laporan">
                <header class="kas-laporan-head">
                    <div><span class="kas-periode-label">Laporan bulanan</span><h3><?= e(kas_periode_label($row['periode'])); ?></h3></div>
                    <span class="kas-dokumen-jumlah"><?= (int)$row['jumlah_dokumen']; ?> dokumen</span>
                </header>
                <div class="kas-laporan-angka">
                    <div><small>Pemasukan</small><strong><?= rupiah($row['total_pemasukan']); ?></strong></div>
                    <div><small>Pengeluaran</small><strong><?= rupiah($row['total_pengeluaran']); ?></strong></div>
                    <div><small>Saldo bulan</small><strong class="<?= $saldoBulan < 0 ? 'negatif' : ''; ?>"><?= rupiah($saldoBulan); ?></strong></div>
                    <div><small>Saldo berjalan</small><strong class="saldo-berjalan <?= ($saldoBerjalan[(int)$row['id']] ?? 0) < 0 ? 'negatif' : ''; ?>"><?= rupiah($saldoBerjalan[(int)$row['id']] ?? 0); ?></strong></div>
                </div>
                <?php if (!empty($row['catatan'])): ?><p class="kas-catatan-ringkas"><?= e($row['catatan']); ?></p><?php endif; ?>
                <footer class="kas-laporan-footer">
                    <span>Diperbarui <?= e(date('d/m/Y', strtotime($row['diubah']))); ?></span>
                    <div class="kas-aksi">
                        <a href="ad_index.php?page=ubahkas&amp;id=<?= (int)$row['id']; ?>" class="btn edit">Edit Laporan</a>
                        <form method="post" action="ad_index.php?page=hapuskas" class="inline" onsubmit="return confirm('Hapus laporan <?= e(kas_periode_label($row['periode'])); ?> beserta dokumen buktinya?');">
                            <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
                            <button class="btn hapus">Hapus</button>
                        </form>
                    </div>
                </footer>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="kas-kosong"><strong>Belum ada laporan kas</strong><p>Buat laporan bulanan pertama untuk mulai mencatat keuangan organisasi.</p></div>
<?php endif; ?>
