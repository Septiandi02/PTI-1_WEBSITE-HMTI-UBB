<?php
ob_start();
require_once __DIR__ . '/config/awal.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/fungsi.php';


// Daftar halaman yang diizinkan: 'kode' => ['file', 'judul']
$halaman = [
    'beranda'    => ['user/us_index.php',      'Beranda'],
    'profil'     => ['user/us_profil.php',     'Profil & Sejarah'],
    'visimisi'   => ['user/us_visimisi.php',   'Visi & Misi'],
    'struktur'   => ['user/us_struktur.php',   'Struktur Organisasi'],
    'kegiatan'   => ['user/us_kegiatan.php',   'Kegiatan'],
    'galeri'     => ['user/us_galeri.php',     'Galeri'],
    'kontak'     => ['user/us_kontak.php',     'Informasi & Sekretariat'],
    'medpar'     => ['user/us_medpar.php',     'Media Partnership & Kerja Sama'],
    'suara'      => ['user/us_suara.php',      'Suara Mahasiswa'],
    'pengumuman' => ['user/us_pengumuman.php', 'Pengumuman'],
    'pengumuman_detail' => ['user/us_pengumuman_detail.php', 'Detail Pengumuman'],
    'komunitas'  => ['user/us_komunitas.php',  'Komunitas HMTI'],
    'login'      => ['user/us_login.php',      'Login'],
    'daftar'     => ['user/us_daftar.php',     'Daftar'],
    'proker'     => ['user/us_proker.php',     'Program Kerja'],
    'kegiatan_detail' => ['user/us_kegiatan_detail.php', 'Detail Kegiatan'],
];

$page = $_GET['page'] ?? 'beranda';

if (isset($halaman[$page]) && file_exists($halaman[$page][0])) {
    $file  = $halaman[$page][0];
    $judul = $halaman[$page][1];
} else {
    http_response_code(404);
    $page  = '404';
    $file  = 'user/us_404.php';
    $judul = 'Halaman tidak ditemukan';
}

require 'user/us_header.php';
require 'user/us_menubar.php';
require $file;
require 'user/us_footer.php';