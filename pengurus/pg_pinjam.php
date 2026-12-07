<?php
require_once __DIR__ . '/../config/peminjaman.php';

$uid = (int)$_SESSION['user_id'];
$galat = '';
$isPsdm = !empty($_SESSION['is_psdm']);
$aksi = $_POST['aksi'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($aksi, ['psdm_kembalikan', 'psdm_batal_kembali'], true)) {
    if (!$isPsdm || !csrf_valid()) {
        set_flash('Tindakan tidak diizinkan.', 'error');
    } else {
        $pinjamId = (int)($_POST['id'] ?? 0);
        [$ok, $pesan] = $aksi === 'psdm_kembalikan'
            ? peminjaman_kembalikan($koneksi, $pinjamId)
            : peminjaman_batalkan_kembali($koneksi, $pinjamId);
        set_flash($pesan, $ok ? 'sukses' : 'error');
    }
    header('Location: pg_index.php?page=pinjam');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inventaris_id = (int)($_POST['inventaris_id'] ?? 0);
    $jumlah        = max(1, (int)($_POST['jumlah'] ?? 1));
    $tgl_pinjam    = trim($_POST['tanggal_pinjam'] ?? '');
    $tgl_kembali   = trim($_POST['tanggal_kembali'] ?? '');
    $keperluan     = trim($_POST['keperluan'] ?? '');
    $hari_ini      = date('Y-m-d');
    $validPinjam   = DateTime::createFromFormat('Y-m-d', $tgl_pinjam);
    $validKembali  = $tgl_kembali === '' || DateTime::createFromFormat('Y-m-d', $tgl_kembali);

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($inventaris_id < 1 || !$validPinjam || !$validKembali || $keperluan === '') {
        $galat = 'Barang, tanggal, dan keperluan wajib diisi dengan benar.';
    } elseif ($tgl_pinjam < $hari_ini) {
        $galat = 'Tanggal pinjam tidak boleh tanggal yang sudah lewat.';
    } elseif ($tgl_kembali !== '' && $tgl_kembali < $tgl_pinjam) {
        $galat = 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.';
    } else {
        [$sukses, $pesan] = peminjaman_ajukan($koneksi, $uid, $inventaris_id, $jumlah, $tgl_pinjam, $tgl_kembali, $keperluan);
        if ($sukses) {
            set_flash('Peminjaman berhasil dicatat. Barang langsung berstatus dipinjam dan stok berkurang.', 'sukses');
            header('Location: pg_index.php?page=pinjam');
            exit;
        }
        $galat = $pesan ?? 'Pengajuan gagal disimpan. Silakan coba lagi.';
    }
}

$q_barang = mysqli_query($koneksi, "SELECT id, nama, tersedia
    FROM tbl_inventaris ORDER BY nama");

$q = mysqli_prepare($koneksi, "SELECT p.*, i.nama AS barang
    FROM tbl_peminjaman p JOIN tbl_inventaris i ON i.id = p.inventaris_id
    WHERE p.user_id = ? ORDER BY p.tanggal_pinjam DESC, p.id DESC");
mysqli_stmt_bind_param($q, 'i', $uid);
mysqli_stmt_execute($q);
$data = mysqli_stmt_get_result($q);

$q_semua = null;
if ($isPsdm) {
    $q_semua = mysqli_query($koneksi, "SELECT p.*, u.nama AS peminjam, i.nama AS barang
        FROM tbl_peminjaman p
        JOIN tbl_user u ON u.id = p.user_id
        JOIN tbl_inventaris i ON i.id = p.inventaris_id
        ORDER BY FIELD(p.status, 'menunggu', 'disetujui', 'dikembalikan', 'ditolak'),
                 p.tanggal_pinjam DESC, p.id DESC");
}
?>
<h1>Pinjam Barang</h1>
<p class="ket">Pilih barang, isi jumlah, lalu simpan. Barang langsung dipinjam dan stok berkurang.</p>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" class="form-admin" id="formPinjam">
        <?= csrf_field(); ?>
        <input type="hidden" name="aksi" value="ajukan">

        <div class="form-group">
            <label>Barang</label>
            <div class="pilih-barang">
                <?php $adaBarang = false; while ($b = mysqli_fetch_assoc($q_barang)):
                    $tersedia = max(0, (int)$b['tersedia']);
                    $habis = $tersedia <= 0;
                    if (!$habis) $adaBarang = true; ?>
                    <div class="pilih-item <?= $habis ? 'habis' : ''; ?>">
                        <input type="radio" name="inventaris_id" id="brg<?= (int)$b['id']; ?>" value="<?= (int)$b['id']; ?>"
                               data-stok="<?= $tersedia; ?>" data-nama="<?= e($b['nama']); ?>"
                               <?= $habis ? 'disabled' : 'required'; ?>>
                        <label for="brg<?= (int)$b['id']; ?>">
                            <?= ikon_dashboard('inventaris'); ?>
                            <strong><?= e($b['nama']); ?></strong>
                            <span class="stok">
                                <?= $habis ? 'Stok habis' : 'Tersedia <b>' . $tersedia . '</b> unit'; ?>
                            </span>
                        </label>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php if (!$adaBarang): ?>
                <p class="kosong" style="margin-top:10px">Belum ada barang dengan stok tersedia. Hubungi admin.</p>
            <?php endif; ?>
        </div>

        <div class="pinjam-info">
            <?= ikon_dashboard('info'); ?>
            <span id="stokInfo">Pilih salah satu barang untuk melihat stok tersedia.</span>
        </div>

        <div class="form-row" style="margin-top:14px">
            <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" min="1" value="1" required>
            </div>
            <div class="form-group">
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                       value="<?= date('Y-m-d'); ?>" min="<?= date('Y-m-d'); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="tanggal_kembali">Rencana Tanggal Kembali (opsional)</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali" min="<?= date('Y-m-d'); ?>">
        </div>

        <div class="form-group">
            <label for="keperluan">Keperluan</label>
            <textarea name="keperluan" id="keperluan" rows="3" required></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn tambah" <?= $adaBarang ? '' : 'disabled'; ?>>Kirim Pengajuan</button>
        </div>
    </form>
</div>

<?php if ($isPsdm): ?>
    <div class="das-bagian">
        <h2>Kelola Peminjaman</h2>
        <a href="pg_index.php?page=pinjam">Muat ulang<?= ikon_dashboard('panah'); ?></a>
    </div>
    <div class="kartu-tabel">
        <div class="tabel-wrap">
            <table class="tabel-data">
                <thead>
                    <tr>
                        <th style="width:56px">No</th>
                        <th style="width:140px">Peminjam</th>
                        <th>Barang</th>
                        <th style="width:80px">Jumlah</th>
                        <th style="width:150px">Tanggal</th>
                        <th style="width:120px">Status</th>
                        <th style="width:190px">Pengembalian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $adaSemua = false; $no = 1; while ($s = mysqli_fetch_assoc($q_semua)): $adaSemua = true; ?>
                        <tr>
                            <td class="tengah"><?= $no++; ?></td>
                            <td><?= e($s['peminjam']); ?></td>
                            <td><?= e($s['barang']); ?></td>
                            <td class="tengah angka"><?= (int)$s['jumlah']; ?></td>
                            <td>
                                <?= tgl_indo($s['tanggal_pinjam']); ?>
                                <small><?= $s['tanggal_kembali'] ? 'Kembali: ' . tgl_indo($s['tanggal_kembali']) : 'Tanpa rencana kembali'; ?></small>
                            </td>
                            <td><span class="badge <?= e($s['status']); ?>"><?= e(peminjaman_label_status($s['status'])); ?></span></td>
                            <td>
                                <?php if ($s['status'] === 'disetujui'): ?>
                                    <form method="post" onsubmit="return confirm('Tandai barang ini sudah dikembalikan? Stok akan bertambah.');">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= (int)$s['id']; ?>">
                                        <button name="aksi" value="psdm_kembalikan" class="btn tambah">Tandai Dikembalikan</button>
                                    </form>
                                <?php elseif ($s['status'] === 'dikembalikan'): ?>
                                    <form method="post" onsubmit="return confirm('Batalkan pengembalian? Barang akan dianggap dipinjam kembali.');">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= (int)$s['id']; ?>">
                                        <button name="aksi" value="psdm_batal_kembali" class="btn edit">Batalkan Pengembalian</button>
                                    </form>
                                <?php else: ?>
                                    <span class="sel-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (!$adaSemua): ?>
                        <tr class="kosong-baris"><td colspan="7">Belum ada peminjaman.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<div class="das-bagian">
    <h2>Riwayat Peminjaman</h2>
</div>
<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th>Barang</th>
                    <th style="width:80px">Jumlah</th>
                    <th style="width:180px">Tanggal</th>
                    <th>Keperluan</th>
                    <th style="width:120px">Status</th>
                    <th>Catatan Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php $adaRiwayat = false; $no = 1; while ($p = mysqli_fetch_assoc($data)): $adaRiwayat = true; ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td><strong><?= e($p['barang']); ?></strong></td>
                        <td class="tengah angka"><?= (int)$p['jumlah']; ?></td>
                        <td>
                            <?= tgl_indo($p['tanggal_pinjam']); ?>
                            <small><?= $p['tanggal_kembali'] ? 'Kembali: ' . tgl_indo($p['tanggal_kembali']) : 'Tanpa rencana kembali'; ?></small>
                        </td>
                        <td><?= e($p['keperluan']); ?></td>
                        <td><span class="badge <?= e($p['status']); ?>"><?= e(peminjaman_label_status($p['status'])); ?></span></td>
                        <td><?= $p['catatan_admin'] ? e($p['catatan_admin']) : '-'; ?></td>
                    </tr>
                <?php endwhile; ?>
                <?php if (!$adaRiwayat): ?>
                    <tr class="kosong-baris"><td colspan="7">Belum ada peminjaman.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../js/pinjam.js?v=20261108a"></script>

