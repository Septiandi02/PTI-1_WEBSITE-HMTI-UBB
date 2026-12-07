<?php
/**
 * Konfigurasi domain dan lingkungan.
 *
 * Produksi : https://hmti.ti.ubb.ac.id  (DocumentRoot menunjuk ke akar proyek)
 * Lokal    : http://localhost/himti     (Laragon)
 *
 * BASE_URL dideteksi otomatis sehingga berkas yang sama dipakai di kedua
 * lingkungan tanpa perlu diubah manual saat deploy.
 */

const DOMAIN_PRODUKSI = 'hmti.ti.ubb.ac.id';
const SKEMA_PRODUKSI  = 'https';
const ZONA_WAKTU      = 'Asia/Jakarta';

date_default_timezone_set(ZONA_WAKTU);

/** Nama host tanpa port, huruf kecil. */
function konfigurasi_host(): string
{
    $host = (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
    $host = preg_replace('/:\d+$/', '', $host) ?? $host;
    return strtolower(trim($host));
}

/** Skema URL yang sedang dipakai klien. */
function konfigurasi_skema(): string
{
    $host = konfigurasi_host();
    if ($host === DOMAIN_PRODUKSI || $host === 'www.' . DOMAIN_PRODUKSI) {
        return SKEMA_PRODUKSI;
    }

    $https = $_SERVER['HTTPS'] ?? '';
    if ($https !== '' && strtolower((string)$https) !== 'off') {
        return 'https';
    }
    if (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https') {
        return 'https';
    }
    return 'http';
}

/**
 * Subdirektori aplikasi terhadap DocumentRoot.
 * '' pada produksi, '/himti' pada Laragon.
 */
function konfigurasi_base_path(): string
{
    $akar = str_replace('\\', '/', dirname(__DIR__));
    $doc  = str_replace('\\', '/', rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/'));

    if ($doc !== '' && $doc !== '/' && str_starts_with($akar, $doc)) {
        return rtrim(substr($akar, strlen($doc)), '/');
    }
    return '';
}

define('APP_ENV', in_array(konfigurasi_host(), [DOMAIN_PRODUKSI, 'www.' . DOMAIN_PRODUKSI], true)
    ? 'production'
    : 'local');

define('BASE_PATH', konfigurasi_base_path());

// Pada produksi BASE_URL dikunci ke domain resmi agar tidak dapat dibelokkan
// lewat header Host.
define(
    'BASE_URL',
    APP_ENV === 'production'
        ? SKEMA_PRODUKSI . '://' . DOMAIN_PRODUKSI
        : konfigurasi_skema() . '://' . konfigurasi_host() . BASE_PATH
);

/** URL absolut terhadap BASE_URL. */
function url(string $jalur = ''): string
{
    $jalur = ltrim($jalur, '/');
    return BASE_URL . ($jalur === '' ? '/' : '/' . $jalur);
}

/**
 * URL kanonik halaman publik aktif.
 * index.php?page=kegiatan&hal=2 -> https://domain/index.php?page=kegiatan&hal=2
 *
 * Bentuk query dipakai karena seluruh tautan dan aset aplikasi relatif,
 * sehingga alamat tanpa index.php akan memutus navigasi.
 */
function url_kanonik(): string
{
    $page  = (string)($_GET['page'] ?? 'beranda');
    $param = $_GET;
    $param['page'] = $page;

    if ($page === 'beranda') {
        return BASE_URL . '/';
    }
    return url('index.php') . '?' . http_build_query($param);
}

/** Mulai sesi dengan atribut cookie yang aman. Idempoten. */
function mulai_sesi(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // Setelan sesi hanya dapat diubah sebelum ada keluaran.
    if (!headers_sent()) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.gc_maxlifetime', '7200');
        ini_set('session.sid_length', '48');
        ini_set('session.sid_bits_per_character', '5');

        session_name('HMTISESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => BASE_PATH === '' ? '/' : BASE_PATH,
            'domain'   => '',
            'secure'   => konfigurasi_skema() === 'https',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    session_start();
}
