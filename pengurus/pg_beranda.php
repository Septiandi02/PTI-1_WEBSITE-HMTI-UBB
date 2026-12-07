<?php
require_once __DIR__ . '/../config/peminjaman.php';

$uid = (int)$_SESSION['user_id'];

$pinjamAktif = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tbl_peminjaman WHERE user_id = $uid AND status IN ('menunggu','disetujui')"))[0];
$suratAktif = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tbl_pengajuan_surat WHERE user_id = $uid AND status IN ('menunggu','diverifikasi','diproses')"))[0];
$stokSiap = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*)
    FROM tbl_inventaris WHERE tersedia > 0"))[0];
$isPsdm = !empty($_SESSION['is_psdm']);
?>
<div class="das-sapa">
    <span class="das-sapa-label">Dashboard Pengurus</span>
    <h1>Halo, <?= e($_SESSION['nama']); ?></h1>
</div>

<div class="aksi-fungsi">
    <a class="aksi-kotak" href="pg_index.php?page=pinjam">
        <span class="aksi-ikon"><?= ikon_dashboard('peminjaman'); ?></span>
        <span class="aksi-isi">
            <strong>Pinjam Barang</strong>
            <small><?= $pinjamAktif; ?> peminjaman aktif &middot; <?= $stokSiap; ?> barang tersedia</small>
        </span>
        <span class="aksi-panah"><?= ikon_dashboard('panah'); ?></span>
    </a>
    <a class="aksi-kotak" href="pg_index.php?page=surat">
        <span class="aksi-ikon"><?= ikon_dashboard('surat'); ?></span>
        <span class="aksi-isi">
            <strong>Ajukan Surat</strong>
            <small><?= $suratAktif; ?> surat sedang diproses</small>
        </span>
        <span class="aksi-panah"><?= ikon_dashboard('panah'); ?></span>
    </a>
    <?php if ($isPsdm): ?>
        <a class="aksi-kotak" href="pg_index.php?page=inventaris">
            <span class="aksi-ikon"><?= ikon_dashboard('inventaris'); ?></span>
            <span class="aksi-isi">
                <strong>Kelola Inventaris</strong>
                <small>Tambah, ubah, dan hapus barang HMTI</small>
            </span>
            <span class="aksi-panah"><?= ikon_dashboard('panah'); ?></span>
        </a>
    <?php endif; ?>
</div>

