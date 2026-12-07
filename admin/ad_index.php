<?php
ob_start();
require_once __DIR__ . '/cek_sesi.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/fungsi.php';

// 'kode' => ['file', 'judul']
$halaman = [
    'beranda'        => ['ad_beranda.php',                'Beranda'],
    'akun'           => ['modAkun/dt_akun.php',           'Persetujuan Akun'],
    'prosesakun'     => ['modAkun/prosesAkun.php',        'Proses Akun'],
    'struktur'       => ['modStruktur/dt_struktur.php',   'Data Pengurus'],
    'tambahstruktur' => ['modStruktur/formStruktur.php',  'Tambah Pengurus'],
    'ubahstruktur'   => ['modStruktur/formStruktur.php',  'Ubah Pengurus'],
    'hapusstruktur'  => ['modStruktur/hapusStruktur.php', 'Hapus Pengurus'],
    'kegiatan'       => ['modKegiatan/dt_kegiatan.php',   'Data Kegiatan'],
    'tambahkegiatan' => ['modKegiatan/formKegiatan.php',  'Tambah Kegiatan'],
    'ubahkegiatan'   => ['modKegiatan/formKegiatan.php',  'Ubah Kegiatan'],
    'hapuskegiatan'  => ['modKegiatan/hapusKegiatan.php', 'Hapus Kegiatan'],
    'aktivitas'       => ['modAktivitas/dt_aktivitas.php',   'Aktivitas Terbaru'],
    'tambahaktivitas' => ['modAktivitas/formAktivitas.php',  'Tambah Aktivitas'],
    'ubahaktivitas'   => ['modAktivitas/formAktivitas.php',  'Ubah Aktivitas'],
    'hapusaktivitas'  => ['modAktivitas/hapusAktivitas.php', 'Hapus Aktivitas'],
    'galeri'         => ['modGaleri/dt_galeri.php',       'Data Galeri'],
    'tambahgaleri'   => ['modGaleri/formGaleri.php',      'Tambah Foto'],
    'ubahgaleri'     => ['modGaleri/formGaleri.php',      'Ubah Foto'],
    'hapusgaleri'    => ['modGaleri/hapusGaleri.php',     'Hapus Foto'],
    'pengumuman'     => ['modPengumuman/dt_pengumuman.php',          'Data Pengumuman'],
    'tambahpengumuman' => ['modPengumuman/formPengumuman.php',       'Tambah Pengumuman'],
    'ubahpengumuman' => ['modPengumuman/formPengumuman.php',         'Ubah Pengumuman'],
    'hapuspengumuman' => ['modPengumuman/hapusPengumuman.php',       'Hapus Pengumuman'],
    'komunitas'      => ['modKomunitas/dt_komunitas.php',            'Data Komunitas'],
    'tambahkomunitas' => ['modKomunitas/formKomunitas.php',          'Tambah Komunitas'],
    'ubahkomunitas'  => ['modKomunitas/formKomunitas.php',           'Ubah Komunitas'],
    'hapuskomunitas' => ['modKomunitas/hapusKomunitas.php',          'Hapus Komunitas'],
    'proker'         => ['modProker/dt_proker.php',                 'Data Proker'],
    'tambahproker'   => ['modProker/formProker.php',                'Tambah Proker'],
    'ubahproker'     => ['modProker/formProker.php',                'Ubah Proker'],
    'hapusproker'    => ['modProker/hapusProker.php',               'Hapus Proker'],
    'kas'            => ['modKas/dt_kas.php',                       'Laporan Keuangan'],
    'tambahkas'      => ['modKas/formKas.php',                      'Tambah Laporan Kas'],
    'ubahkas'        => ['modKas/formKas.php',                      'Edit Laporan Kas'],
    'hapuskas'       => ['modKas/hapusKas.php',                     'Hapus Laporan Kas'],
    'hapusdokumenkas' => ['modKas/hapusDokumenKas.php',              'Hapus Dokumen Kas'],
    'absensi'        => ['modAbsensi/dt_absensi.php',               'Absensi'],
    'tambahabsensi'  => ['modAbsensi/formAbsensi.php',              'Buat Sesi Absensi'],
    'ubahabsensi'    => ['modAbsensi/formAbsensi.php',              'Ubah Sesi Absensi'],
    'isiabsensi'     => ['modAbsensi/isiAbsensi.php',               'Isi Kehadiran'],
    'hapusabsensi'   => ['modAbsensi/hapusAbsensi.php',             'Hapus Absensi'],
    'inventaris'     => ['modInventaris/dt_inventaris.php',         'Inventaris'],
    'tambahinventaris' => ['modInventaris/formInventaris.php',      'Tambah Barang'],
    'ubahinventaris' => ['modInventaris/formInventaris.php',        'Ubah Barang'],
    'hapusinventaris' => ['modInventaris/hapusInventaris.php',      'Hapus Barang'],
    'peminjaman'     => ['modPeminjaman/dt_peminjaman.php',         'Peminjaman'],
    'prosespeminjaman' => ['modPeminjaman/prosesPeminjaman.php',    'Proses Peminjaman'],
    'surat'          => ['modSurat/dt_surat.php',                   'Pengajuan Surat'],
    'ubahsurat'      => ['modSurat/formSurat.php',                  'Ubah Progres Surat'],
    'prosessurat'    => ['modSurat/prosesSurat.php',                'Proses Surat'],
    'suara'          => ['modSuara/dt_suara.php',                   'Suara Mahasiswa'],
    'prosessuara'    => ['modSuara/prosesSuara.php',                'Proses Suara'],
    'admin'          => ['modAdmin/dt_admin.php',                   'Kelola Akun'],
    'tambahadmin'    => ['modAdmin/formAdmin.php',                  'Tambah Admin'],
    'ubahadmin'      => ['modAdmin/formAdmin.php',                  'Ubah Admin'],
    'hapusadmin'     => ['modAdmin/hapusAdmin.php',                 'Hapus Admin'],
    'resetsandi'     => ['modAdmin/formResetSandi.php',             'Reset Sandi'],
];

$page = $_GET['page'] ?? 'beranda';
if (!isset($halaman[$page]) || !file_exists(__DIR__ . '/' . $halaman[$page][0])) {
    $page = 'beranda';
}
$file  = $halaman[$page][0];
$judul = $halaman[$page][1];

require __DIR__ . '/ad_header.php';
require __DIR__ . '/ad_sidebar.php';
require __DIR__ . '/' . $file;
require __DIR__ . '/ad_footer.php';