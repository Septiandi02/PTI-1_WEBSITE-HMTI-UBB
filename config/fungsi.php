<?php
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function tgl_indo($tanggal)
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function inisial($nama)
{
    $kata = preg_split('/\s+/', trim($nama));
    $hasil = mb_substr($kata[0], 0, 1);
    if (isset($kata[1])) $hasil .= mb_substr($kata[1], 0, 1);
    return mb_strtoupper($hasil);
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_valid()
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function set_flash($teks, $tipe = 'error')
{
    $_SESSION['flash'] = [$teks, $tipe];
}
function tampil_flash()
{
    if (!empty($_SESSION['flash'])) {
        [$teks, $tipe] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="flash ' . e($tipe) . '">' . e($teks) . '</div>';
    }
}

// Upload foto: kembalian [namaFile|null, pesanGalat|null]
function upload_foto($f, $folder)
{
    if (!isset($f) || $f['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    if ($f['error'] !== UPLOAD_ERR_OK) return [null, 'Upload gagal. Coba lagi.'];
    if ($f['size'] > 5 * 1024 * 1024) return [null, 'Ukuran foto maksimal 5 MB.'];

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) return [null, 'Format foto harus JPG, PNG, atau WebP.'];

    if (!is_dir($folder)) mkdir($folder, 0777, true);
    $nama = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $folder . '/' . $nama)) {
        return [null, 'Foto gagal disimpan.'];
    }
    return [$nama, null];
}

// Sanitasi HTML kaya dari editor artikel (whitelist tag aman)
function bersihkan_html($html)
{
    if ($html === null || $html === '') return '';

    $diizinkan = '<p><br><b><strong><i><em><u><s><h1><h2><h3><h4><h5><h6>'
        . '<ul><ol><li><a><img><blockquote><code><pre><hr>'
        . '<table><thead><tbody><tr><td><th><span><div><figure><figcaption>';
    $html = strip_tags($html, $diizinkan);

    // Hapus atribut event (onclick, onerror, ...)
    $html = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;

    // Netralkan URL javascript:
    $html = preg_replace('/href\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*/i', 'href="#"', $html) ?? $html;
    $html = preg_replace('/src\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*/i', 'src=""', $html) ?? $html;
    $html = preg_replace('/src\s*=\s*(["\']?)\s*data:image\/svg[^"\'>\s]*/i', 'src=""', $html) ?? $html;

    // Buang tag berbahaya yang lolos strip_tags
    $html = preg_replace('/<\s*(script|iframe|object|embed|form|meta|link|style)[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $html) ?? $html;
    $html = preg_replace('/<\s*(script|iframe|object|embed|form|meta|link|style)[^>]*>/i', '', $html) ?? $html;

    return $html;
}

// Format angka menjadi rupiah sederhana
function rupiah($angka)
{
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

// Ikon SVG inline untuk menu dan kartu dashboard.
// Dipakai bersama oleh panel admin dan pengurus.
function ikon_dashboard($kunci)
{
    $ikon = [
        'beranda'    => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/>',
        'akun'       => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="m16.5 13 2 2 3-3"/>',
        'struktur'   => '<circle cx="9" cy="8" r="3.2"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17.5" cy="9.5" r="2.4"/><path d="M15.5 20a4.8 4.8 0 0 1 5.5-4"/>',
        'proker'     => '<rect x="4" y="4" width="16" height="17" rx="3"/><path d="M9 4V3h6v1"/><path d="M8 10h8M8 14h5"/>',
        'kegiatan'   => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/><path d="M8 14h3"/>',
        'aktivitas'  => '<path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01z"/>',
        'galeri'     => '<rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="8.5" cy="9" r="1.6"/><path d="m4 17 5-5 4 4 3-3 3 3"/>',
        'pengumuman' => '<path d="M4 10v4a2 2 0 0 0 2 2h1l7 4V4L7 8H6a2 2 0 0 0-2 2z"/><path d="M18 9a4 4 0 0 1 0 6"/>',
        'komunitas'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18z"/>',
        'kas'        => '<rect x="3" y="6" width="18" height="13" rx="3"/><path d="M3 10h18"/><circle cx="17" cy="15" r="1.2"/>',
        'absensi'    => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/><path d="m9 15 2 2 4-4"/>',
        'inventaris' => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>',
        'peminjaman' => '<path d="M4 7h13l-3-3M20 17H7l3 3"/><path d="M4 7v6M20 17v-6"/>',
        'surat'      => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/>',
        'suara'      => '<path d="M21 12a8 8 0 0 1-8 8H7l-4 3V12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8z"/><path d="M8 11h8M8 15h5"/>',
        'admin'      => '<path d="M12 3 4 6v6c0 5 3.5 7.7 8 9 4.5-1.3 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'website'    => '<path d="M14 4h6v6"/><path d="M20 4 11 13"/><path d="M19 14v4a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3h4"/>',
        'keluar'     => '<path d="M9 21H6a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3h3"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
        'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'tutup'      => '<path d="m6 6 12 12M18 6 6 18"/>',
        'tambah'     => '<path d="M12 5v14M5 12h14"/>',
        'unduh'      => '<path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M4 21h16"/>',
        'panah'      => '<path d="m9 6 6 6-6 6"/>',
        'ceklis'     => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-4.5"/>',
        'jam'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'info'       => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'kotak'      => '<rect x="3" y="7" width="18" height="13" rx="3"/><path d="M3 11h18M8 7V4h8v3"/>',
    ];
    $isi = $ikon[$kunci] ?? $ikon['info'];
    return '<svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
        . ' stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"'
        . ' aria-hidden="true" focusable="false">' . $isi . '</svg>';
}