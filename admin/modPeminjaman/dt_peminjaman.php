<?php
require_once dirname(__DIR__, 2) . '/config/peminjaman.php';

$q = mysqli_query($koneksi, "SELECT p.*, u.nama AS peminjam, i.nama AS barang
    FROM tbl_peminjaman p
    JOIN tbl_user u ON u.id = p.user_id
    JOIN tbl_inventaris i ON i.id = p.inventaris_id
    ORDER BY p.status = 'menunggu' DESC, p.tanggal_pinjam DESC, p.id DESC");
?>
<h1>Peminjaman Barang</h1>
<p class="ket">Barang langsung berstatus dipinjam saat pengurus mengisi form. Tandai dikembalikan setelah barang benar-benar kembali.</p>

<div class="toolbar-admin">
    <a href="ad_index.php?page=inventaris" class="btn netral">&larr; Kelola Inventaris</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th style="width:140px">Peminjam</th>
                    <th>Barang &amp; Keperluan</th>
                    <th style="width:80px">Jumlah</th>
                    <th style="width:150px">Tanggal</th>
                    <th style="width:120px">Status</th>
                    <th>Catatan Admin</th>
                    <th style="width:210px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $adaData = false; $no = 1; while ($p = mysqli_fetch_assoc($q)): $adaData = true; ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td><?= e($p['peminjam']); ?></td>
                        <td>
                            <strong><?= e($p['barang']); ?></strong>
                            <small><?= e($p['keperluan']); ?></small>
                        </td>
                        <td class="tengah angka"><?= (int)$p['jumlah']; ?></td>
                        <td>
                            <?= tgl_indo($p['tanggal_pinjam']); ?>
                            <small><?= $p['tanggal_kembali'] ? 'Kembali: ' . tgl_indo($p['tanggal_kembali']) : 'Tanpa rencana kembali'; ?></small>
                        </td>
                        <td><span class="badge <?= e($p['status']); ?>"><?= e(peminjaman_label_status($p['status'])); ?></span></td>
                        <td><?= $p['catatan_admin'] ? e($p['catatan_admin']) : '-'; ?></td>
                        <td>
                            <?php if ($p['status'] === 'menunggu'): ?>
                                <form method="post" action="ad_index.php?page=prosespeminjaman" class="aksi-form-tabel">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">
                                    <input type="text" name="catatan_admin" placeholder="Catatan untuk pengurus (opsional)">
                                    <div class="baris">
                                        <button name="aksi" value="setujui" class="btn tambah">Setujui</button>
                                        <button name="aksi" value="tolak" class="btn hapus">Tolak</button>
                                    </div>
                                </form>
                            <?php elseif ($p['status'] === 'disetujui'): ?>
                                <form method="post" action="ad_index.php?page=prosespeminjaman"
                                      onsubmit="return confirm('Tandai barang sudah dikembalikan? Stok akan bertambah kembali.');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">
                                    <button name="aksi" value="kembalikan" class="btn tambah">Tandai Dikembalikan</button>
                                </form>
                            <?php elseif ($p['status'] === 'dikembalikan'): ?>
                                <form method="post" action="ad_index.php?page=prosespeminjaman"
                                      onsubmit="return confirm('Batalkan pengembalian? Barang akan dianggap dipinjam kembali.');">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">
                                    <button name="aksi" value="batal_kembali" class="btn edit">Batalkan Pengembalian</button>
                                </form>
                            <?php else: ?>
                                <span class="sel-muted">Tidak ada tindakan</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if (!$adaData): ?>
                    <tr class="kosong-baris"><td colspan="8">Belum ada pengajuan peminjaman.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

