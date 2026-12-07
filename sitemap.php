<?php
/**
 * Sitemap XML untuk mesin pencari.
 * Memuat halaman statis, artikel kegiatan, dan pengumuman berstatus published.
 */
require_once __DIR__ . '/config/awal.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/fungsi.php';

header('Content-Type: application/xml; charset=utf-8');

$halamanStatis = [
    ['beranda', '1.0', 'daily'],
    ['profil', '0.7', 'monthly'],
    ['visimisi', '0.7', 'monthly'],
    ['struktur', '0.7', 'monthly'],
    ['kegiatan', '0.9', 'weekly'],
    ['pengumuman', '0.9', 'weekly'],
    ['galeri', '0.6', 'monthly'],
    ['komunitas', '0.6', 'monthly'],
    ['proker', '0.6', 'monthly'],
    ['kontak', '0.5', 'yearly'],
    ['medpar', '0.5', 'yearly'],
    ['suara', '0.5', 'yearly'],
];

$entri = [];
foreach ($halamanStatis as [$halaman, $prioritas, $frekuensi]) {
    $entri[] = [
        'loc'        => $halaman === 'beranda'
            ? BASE_URL . '/'
            : url('index.php?page=' . $halaman),
        'changefreq' => $frekuensi,
        'priority'   => $prioritas,
        'lastmod'    => null,
    ];
}

$daftar = [
    ['tbl_kegiatan', 'kegiatan_detail', 'tanggal'],
    ['tbl_pengumuman', 'pengumuman_detail', 'tanggal'],
];

foreach ($daftar as [$tabel, $halaman, $kolomTanggal]) {
    $q = mysqli_query(
        $koneksi,
        "SELECT id, $kolomTanggal AS tanggal FROM $tabel WHERE status = 'published' ORDER BY id DESC LIMIT 500"
    );
    if (!$q) {
        continue;
    }
    while ($r = mysqli_fetch_assoc($q)) {
        $waktu = $r['tanggal'] ? strtotime($r['tanggal']) : false;
        $entri[] = [
            'loc'        => url('index.php?page=' . $halaman . '&id=' . (int)$r['id']),
            'changefreq' => 'monthly',
            'priority'   => '0.8',
            'lastmod'    => $waktu ? date('Y-m-d', $waktu) : null,
        ];
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($entri as $e): ?>
  <url>
    <loc><?= e($e['loc']); ?></loc>
<?php if ($e['lastmod']): ?>
    <lastmod><?= e($e['lastmod']); ?></lastmod>
<?php endif; ?>
    <changefreq><?= e($e['changefreq']); ?></changefreq>
    <priority><?= e($e['priority']); ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
