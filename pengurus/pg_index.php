<?php
ob_start();
require_once __DIR__ . '/cek_sesi.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/fungsi.php';

// 'kode' => ['file', 'judul']
$halaman = [
    'beranda' => ['pg_beranda.php', 'Beranda'],
    'kas'     => ['pg_kas.php',     'Laporan Kas HMTI'],
    'absensi' => ['pg_absensi.php', 'Absensi'],
    'pinjam'  => ['pg_pinjam.php',  'Pinjam Barang'],
    'surat'   => ['pg_surat.php',   'Pengajuan Surat'],
    'suara'   => ['pg_suara.php',   'Suara Mahasiswa'],
    'inventaris'       => ['pg_inventaris.php',      'Inventaris'],
    'tambahinventaris' => ['pg_inventaris_form.php', 'Tambah Barang'],
    'ubahinventaris'   => ['pg_inventaris_form.php', 'Ubah Barang'],
    'hapusinventaris'  => ['pg_inventaris_hapus.php', 'Hapus Barang'],
];

// Halaman khusus PSDM: suara mahasiswa + kelola inventaris.
$halamanPsdm = ['suara', 'inventaris', 'tambahinventaris', 'ubahinventaris', 'hapusinventaris'];

$page = $_GET['page'] ?? 'beranda';
if (!isset($halaman[$page]) || !file_exists(__DIR__ . '/' . $halaman[$page][0])) {
    $page = 'beranda';
}

if (in_array($page, $halamanPsdm, true) && empty($_SESSION['is_psdm'])) {
    $page = 'beranda';
}

$file  = $halaman[$page][0];
$judul = $halaman[$page][1];

require __DIR__ . '/pg_header.php';
require __DIR__ . '/pg_sidebar.php';
require __DIR__ . '/' . $file;
require __DIR__ . '/pg_footer.php';