<?php
/**
 * Bootstrap bersama: konfigurasi domain, penanganan galat, dan sesi.
 * Wajib di-require paling awal oleh setiap titik masuk aplikasi.
 */

require_once __DIR__ . '/konfigurasi.php';

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
} else {
    ini_set('display_errors', '1');
}

error_reporting(E_ALL);

mulai_sesi();
