<?php
// ==========================================================
// HELPER PENGAJUAN SURAT
// Tahapan progres, unggah PDF, tautan Drive, dan tampilan stepper.
// ==========================================================

// Urutan tahapan progres surat. Kunci = nilai kolom status.
function surat_tahapan()
{
    return [
        'menunggu'     => ['Diajukan',    'Pengajuan masuk dan menunggu ditinjau admin.'],
        'diverifikasi' => ['Diverifikasi', 'Admin sudah memeriksa kelengkapan pengajuan.'],
        'diproses'     => ['Diproses',    'Surat sedang disiapkan dan ditandatangani.'],
        'selesai'      => ['Selesai',     'Surat selesai. PDF atau tautan Drive sudah tersedia.'],
    ];
}

// Normalisasi status lama/asing menjadi tahapan yang dikenal.
function surat_tahap_status($status)
{
    $status = (string)$status;
    if ($status === 'disetujui') return 'diverifikasi'; // status versi lama

    $tahapan = surat_tahapan();
    return isset($tahapan[$status]) ? $status : 'menunggu';
}

// Posisi tahap (1-4). Status ditolak = 0 karena tidak berada di alur.
function surat_tahap_ke($status)
{
    if ($status === 'ditolak') return 0;

    $urutan = array_keys(surat_tahapan());
    $posisi = array_search(surat_tahap_status($status), $urutan, true);
    return $posisi === false ? 1 : $posisi + 1;
}

function surat_label_status($status)
{
    if ($status === 'ditolak') return 'Ditolak';

    $tahapan = surat_tahapan();
    return $tahapan[surat_tahap_status($status)][0];
}

function surat_kelas_badge($status)
{
    return $status === 'ditolak' ? 'ditolak' : surat_tahap_status($status);
}

function surat_batas_ukuran()
{
    return 5 * 1024 * 1024; // 5 MB
}

function surat_ukuran_file($bytes)
{
    $bytes = (int)$bytes;
    return $bytes >= 1024 * 1024
        ? number_format($bytes / (1024 * 1024), 1) . ' MB'
        : max(1, (int)ceil($bytes / 1024)) . ' KB';
}

// Validasi tautan Drive. Kembalian: null (kosong), false (tidak valid), atau URL bersih.
function surat_tautan_valid($url)
{
    $url = trim((string)$url);
    if ($url === '') return null;
    if (mb_strlen($url) > 500) return false;
    if (!filter_var($url, FILTER_VALIDATE_URL)) return false;

    $skema = strtolower((string)parse_url($url, PHP_URL_SCHEME));
    $host  = strtolower((string)parse_url($url, PHP_URL_HOST));
    if (!in_array($skema, ['http', 'https'], true) || $host === '') return false;

    return $url;
}

function surat_folder_unggah()
{
    return dirname(__DIR__) . '/uploads/surat/';
}

function surat_folder_lampiran()
{
    return dirname(__DIR__) . '/uploads/lampiran/';
}

// Tipe lampiran yang diizinkan: mime => ekstensi simpan
function surat_tipe_lampiran()
{
    return [
        'application/pdf'  => 'pdf',
        'image/jpeg'       => 'jpg',
        'image/png'        => 'png',
        'image/webp'       => 'webp',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'application/vnd.ms-powerpoint' => 'ppt',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        'application/zip' => 'zip',
        'application/x-zip-compressed' => 'zip',
    ];
}

function surat_batas_lampiran()
{
    return 5 * 1024 * 1024; // 5 MB
}

/**
 * Simpan berkas lampiran pengajuan surat (opsional).
 * Kembalian: [array|null $berkas, string|null $galat]
 * $berkas = ['lampiran' => namaSimpan, 'lampiran_nama' => namaAsli,
 *            'lampiran_mime' => mime, 'lampiran_ukuran' => ukuran]
 */
function surat_simpan_lampiran($file)
{
    if (!is_array($file) || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ((int)$file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Lampiran gagal diunggah. Coba lagi.'];
    }

    $size = (int)($file['size'] ?? 0);
    if ($size < 1 || $size > surat_batas_lampiran()) {
        return [null, 'Ukuran lampiran maksimal 5 MB.'];
    }

    $tmp = (string)($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return [null, 'Berkas lampiran tidak valid.'];
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $ext  = surat_tipe_lampiran()[$mime] ?? null;
    if ($ext === null) {
        return [null, 'Format lampiran harus PDF, dokumen Office, gambar, atau ZIP.'];
    }

    $folder = surat_folder_lampiran();
    if (!is_dir($folder) && !mkdir($folder, 0750, true) && !is_dir($folder)) {
        return [null, 'Folder penyimpanan lampiran tidak dapat dibuat.'];
    }

    $namaSimpan = bin2hex(random_bytes(20)) . '.' . $ext;
    if (!move_uploaded_file($tmp, $folder . $namaSimpan)) {
        return [null, 'Lampiran gagal disimpan ke server.'];
    }

    $namaAsli = mb_substr(basename((string)($file['name'] ?? 'lampiran.' . $ext)), 0, 255);

    return [[
        'lampiran'        => $namaSimpan,
        'lampiran_nama'   => $namaAsli,
        'lampiran_mime'   => $mime,
        'lampiran_ukuran' => $size,
    ], null];
}

/**
 * Simpan PDF surat (opsional).
 * Kembalian: [bool $disimpan, string|null $galat]
 */
function surat_simpan_pdf($koneksi, $file, $id)
{
    if (!is_array($file) || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [false, null];
    }
    if ((int)$file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'Berkas PDF gagal diunggah. Coba lagi.'];
    }

    $size = (int)($file['size'] ?? 0);
    if ($size < 1 || $size > surat_batas_ukuran()) {
        return [false, 'Ukuran PDF maksimal 5 MB.'];
    }

    $tmp = (string)($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return [false, 'Berkas PDF tidak valid.'];
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $tanda = file_get_contents($tmp, false, null, 0, 5);
    if ($mime !== 'application/pdf' || $tanda !== '%PDF-') {
        return [false, 'Berkas harus berupa PDF yang valid.'];
    }

    $folder = surat_folder_unggah();
    if (!is_dir($folder) && !mkdir($folder, 0750, true) && !is_dir($folder)) {
        return [false, 'Folder penyimpanan surat tidak dapat dibuat.'];
    }

    $namaSimpan = bin2hex(random_bytes(20)) . '.pdf';
    $path = $folder . $namaSimpan;
    if (!move_uploaded_file($tmp, $path)) {
        return [false, 'PDF gagal disimpan ke server.'];
    }

    $lama = mysqli_prepare($koneksi, "SELECT dokumen FROM tbl_pengajuan_surat WHERE id = ?");
    mysqli_stmt_bind_param($lama, 'i', $id);
    mysqli_stmt_execute($lama);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($lama));

    $namaAsli = mb_substr(basename((string)($file['name'] ?? 'surat.pdf')), 0, 255);
    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_pengajuan_surat
        SET dokumen = ?, dokumen_nama = ?, dokumen_mime = ?, dokumen_ukuran = ?
        WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'sssii', $namaSimpan, $namaAsli, $mime, $size, $id);

    try {
        mysqli_stmt_execute($stmt);
    } catch (Throwable $e) {
        if (is_file($path)) unlink($path);
        return [false, 'Data PDF gagal disimpan.'];
    }

    // Hapus berkas lama setelah PDF baru tersimpan.
    if (!empty($baris['dokumen'])) {
        $fileLama = $folder . basename((string)$baris['dokumen']);
        if (is_file($fileLama)) unlink($fileLama);
    }

    return [true, null];
}

function surat_hapus_pdf($koneksi, $id)
{
    $stmt = mysqli_prepare($koneksi, "SELECT dokumen FROM tbl_pengajuan_surat WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$row) return;

    if (!empty($row['dokumen'])) {
        $path = surat_folder_unggah() . basename((string)$row['dokumen']);
        if (is_file($path)) unlink($path);
    }

    $hapus = mysqli_prepare($koneksi, "UPDATE tbl_pengajuan_surat
        SET dokumen = NULL, dokumen_nama = NULL, dokumen_mime = NULL, dokumen_ukuran = 0
        WHERE id = ?");
    mysqli_stmt_bind_param($hapus, 'i', $id);
    mysqli_stmt_execute($hapus);
}

// HTML stepper progres (dipakai panel admin dan pengurus).
function surat_stepper_html($status)
{
    $tahapan = surat_tahapan();
    $posisi  = surat_tahap_ke($status);
    $ditolak = $status === 'ditolak';

    $html = '<ol class="surat-stepper" aria-label="Progres surat">';
    $nomor = 1;
    foreach ($tahapan as $info) {
        $kelas = 'surat-step';
        if ($ditolak) {
            $kelas .= ' batal';
        } elseif ($nomor < $posisi) {
            $kelas .= ' lewat';
        } elseif ($nomor === $posisi) {
            $kelas .= ' aktif';
        }

        $tanda = $nomor < $posisi ? '&#10003;' : (string)$nomor;
        $html .= '<li class="' . $kelas . '">'
            . '<span class="surat-step-titik" aria-hidden="true">' . $tanda . '</span>'
            . '<span class="surat-step-label">' . e($info[0]) . '</span>'
            . '</li>';
        $nomor++;
    }

    return $html . '</ol>';
}

// Indikator progres ringkas untuk baris tabel (4 segmen).
function surat_mini_progres_html($status)
{
    $ditolak = $status === 'ditolak';
    $posisi  = surat_tahap_ke($status);

    $html = '<span class="mini-progres' . ($ditolak ? ' batal' : '') . '" aria-hidden="true">';
    for ($i = 1; $i <= 4; $i++) {
        $html .= '<span' . (!$ditolak && $i <= $posisi ? ' class="isi"' : '') . '></span>';
    }
    return $html . '</span>';
}
