<?php
$q = mysqli_query($koneksi, "SELECT i.*,
    (SELECT COALESCE(SUM(p.jumlah),0) FROM tbl_peminjaman p
     WHERE p.inventaris_id = i.id AND p.status IN ('menunggu','disetujui')) AS dipinjam
    FROM tbl_inventaris i ORDER BY i.nama");

$daftar = [];
$totalStok = 0;
$totalDipinjam = 0;
$totalTersedia = 0;
$totalHabis = 0;
while ($i = mysqli_fetch_assoc($q)) {
    $i['tersedia'] = max(0, (int)$i['tersedia']);
    $totalStok += (int)$i['jumlah'];
    $totalDipinjam += (int)$i['dipinjam'];
    $totalTersedia += $i['tersedia'];
    if ($i['tersedia'] === 0) $totalHabis++;
    $daftar[] = $i;
}
?>
<h1>Inventaris</h1>
<p class="ket">Kelola barang HMTI. Barang yang ditambahkan di sini langsung bisa dipinjam lewat menu Pinjam Barang.</p>

<div class="das-bagian">
    <h2>Ringkasan Stok</h2>
</div>
<div class="stat-grid">
    <div class="stat">
        <span class="stat-ikon"><?= ikon_dashboard('inventaris'); ?></span>
        <span class="stat-nilai"><?= count($daftar); ?></span>
        <small>Jenis barang</small>
    </div>
    <div class="stat">
        <span class="stat-ikon"><?= ikon_dashboard('kotak'); ?></span>
        <span class="stat-nilai"><?= $totalStok; ?></span>
        <small>Total stok fisik</small>
    </div>
    <div class="stat <?= $totalDipinjam > 0 ? 'sorot' : ''; ?>">
        <span class="stat-ikon"><?= ikon_dashboard('peminjaman'); ?></span>
        <span class="stat-nilai"><?= $totalDipinjam; ?></span>
        <small>Sedang dipinjam</small>
    </div>
    <div class="stat <?= $totalHabis > 0 ? 'sorot' : ''; ?>">
        <span class="stat-ikon"><?= ikon_dashboard('info'); ?></span>
        <span class="stat-nilai"><?= $totalTersedia; ?></span>
        <small>Stok tersedia</small>
    </div>
</div>

<div class="toolbar-admin" style="margin-top:18px">
    <a href="pg_index.php?page=tambahinventaris" class="btn tambah">+ Tambah Barang</a>
    <a href="pg_index.php?page=pinjam" class="btn lihat">Lihat Peminjaman</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th>Nama Barang</th>
                    <th>Keterangan</th>
                    <th style="width:84px">Total</th>
                    <th style="width:96px">Dipinjam</th>
                    <th style="width:96px">Tersedia</th>
                    <th style="width:116px">Status</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($daftar as $i):
                    $kelas = $i['tersedia'] === 0 ? 'habis' : ($i['tersedia'] <= 1 ? 'menipis' : 'aman');
                    $label = $i['tersedia'] === 0 ? 'Stok habis' : ($i['tersedia'] <= 1 ? 'Stok menipis' : 'Tersedia'); ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td><strong><?= e($i['nama']); ?></strong></td>
                        <td><?= $i['keterangan'] ? e($i['keterangan']) : '-'; ?></td>
                        <td class="tengah angka"><?= (int)$i['jumlah']; ?></td>
                        <td class="tengah angka"><?= (int)$i['dipinjam']; ?></td>
                        <td class="tengah angka"><?= (int)$i['tersedia']; ?></td>
                        <td><span class="chip <?= $kelas; ?>"><?= $label; ?></span></td>
                        <td>
                            <div class="baris-aksi">
                                <a href="pg_index.php?page=ubahinventaris&amp;id=<?= (int)$i['id']; ?>" class="btn edit">Edit</a>
                                <form method="post" action="pg_index.php?page=hapusinventaris"
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini? Riwayat peminjaman terkait juga akan hilang.');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$i['id']; ?>">
                                    <button class="btn hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$daftar): ?>
                    <tr class="kosong-baris"><td colspan="8">Belum ada barang inventaris. Tambahkan barang agar bisa dipinjam.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
