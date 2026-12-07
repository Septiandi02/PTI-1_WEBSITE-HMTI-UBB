<?php
function hitung($koneksi, $sql)
{
    return (int)mysqli_fetch_row(mysqli_query($koneksi, $sql))[0];
}
$aktif      = hitung($koneksi, "SELECT COUNT(*) FROM tbl_user WHERE status='aktif' AND role='pengurus'");
$pengurus   = hitung($koneksi, "SELECT COUNT(*) FROM tbl_pengurus");
$kegiatan   = hitung($koneksi, "SELECT COUNT(*) FROM tbl_kegiatan");
$pengumuman = hitung($koneksi, "SELECT COUNT(*) FROM tbl_pengumuman");
$komunitas  = hitung($koneksi, "SELECT COUNT(*) FROM tbl_komunitas");
$proker     = hitung($koneksi, "SELECT COUNT(*) FROM tbl_proker");
$surat      = hitung($koneksi, "SELECT COUNT(*) FROM tbl_pengajuan_surat WHERE status IN ('menunggu','diverifikasi','diproses')");
$kas = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
    COALESCE(SUM(total_pemasukan),0) AS pemasukan,
    COALESCE(SUM(total_pengeluaran),0) AS pengeluaran
    FROM tbl_kas_laporan"));
$saldoKas = (float)$kas['pemasukan'] - (float)$kas['pengeluaran'];

// Stok inventaris: tersedia disimpan dan berkurang saat peminjaman diajukan.
$stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
    COALESCE(SUM(jumlah),0) AS total,
    COALESCE(SUM(tersedia),0) AS tersedia,
    COUNT(*) AS jenis
    FROM tbl_inventaris"));
$totalStok = (int)$stok['total'];
$stokTersedia = (int)$stok['tersedia'];

$dipinjam = (int)mysqli_fetch_row(mysqli_query($koneksi, "SELECT COALESCE(SUM(jumlah),0)
    FROM tbl_peminjaman WHERE status IN ('menunggu','disetujui')"))[0];
?>
<div class="das-sapa">
    <span class="das-sapa-label">Dashboard Admin</span>
    <h1>Halo, <?= e($_SESSION['nama']); ?></h1>
</div>

<div class="das-bagian">
    <h2>Ringkasan Data</h2>
</div>
<?php
$ringkasan = [
    ['Pengurus di struktur', (string)$pengurus, 'ad_index.php?page=struktur', 'struktur', false],
    ['Akun pengurus aktif', (string)$aktif, null, 'akun', false],
    ['Artikel kegiatan', (string)$kegiatan, 'ad_index.php?page=kegiatan', 'kegiatan', false],
    ['Pengumuman', (string)$pengumuman, 'ad_index.php?page=pengumuman', 'pengumuman', false],
    ['Komunitas', (string)$komunitas, 'ad_index.php?page=komunitas', 'komunitas', false],
    ['Program kerja', (string)$proker, 'ad_index.php?page=proker', 'proker', false],
    ['Saldo kas HMTI', rupiah($saldoKas), 'ad_index.php?page=kas', 'kas', false],
    ['Stok tersedia', $stokTersedia . ' unit', 'ad_index.php?page=inventaris', 'inventaris', false],
    ['Barang sedang dipinjam', (string)$dipinjam, 'ad_index.php?page=peminjaman', 'peminjaman', false],
    ['Surat perlu diproses', (string)$surat, 'ad_index.php?page=surat', 'surat', $surat > 0],
];
?>
<div class="stat-grid">
    <?php foreach ($ringkasan as $r): ?>
        <?php
        $isi = '<span class="stat-ikon">' . ikon_dashboard($r[3]) . '</span>'
            . '<span class="stat-nilai">' . e($r[1]) . '</span>'
            . '<small>' . e($r[0]) . '</small>';
        $kelas = 'stat' . (!empty($r[4]) ? ' sorot' : '');
        ?>
        <?php if ($r[2]): ?>
            <a class="<?= $kelas; ?>" href="<?= e($r[2]); ?>"><?= $isi; ?></a>
        <?php else: ?>
            <div class="<?= $kelas; ?>"><?= $isi; ?></div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
