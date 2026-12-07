<?php
function kas_periode_valid($periode)
{
    if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string)$periode)) {
        return false;
    }
    $tanggal = DateTime::createFromFormat('!Y-m', $periode);
    return $tanggal && $tanggal->format('Y-m') === $periode;
}

function kas_periode_label($periode)
{
    if (!kas_periode_valid($periode)) return (string)$periode;
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    [$tahun, $angkaBulan] = array_map('intval', explode('-', $periode));
    return $bulan[$angkaBulan] . ' ' . $tahun;
}

function kas_saldo_laporan($laporan)
{
    return (float)$laporan['total_pemasukan'] - (float)$laporan['total_pengeluaran'];
}

function kas_dokumen_laporan($koneksi, $laporanId)
{
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tbl_kas_dokumen WHERE laporan_id = ? ORDER BY diunggah, id");
    mysqli_stmt_bind_param($stmt, 'i', $laporanId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

function kas_unggah_dokumen($koneksi, $files, $laporanId)
{
    $errors = [];
    if (empty($files['name']) || !is_array($files['name'])) return $errors;

    $folder = dirname(__DIR__) . '/uploads/kas/';
    if (!is_dir($folder) && !mkdir($folder, 0750, true) && !is_dir($folder)) {
        return ['Folder penyimpanan bukti kas tidak dapat dibuat.'];
    }

    $allowed = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    foreach ($files['name'] as $index => $originalName) {
        $error = (int)($files['error'][$index] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) continue;
        if ($error !== UPLOAD_ERR_OK) {
            $errors[] = 'Salah satu dokumen gagal diunggah.';
            continue;
        }

        $size = (int)($files['size'][$index] ?? 0);
        $tmp = $files['tmp_name'][$index] ?? '';
        if ($size < 1 || $size > 5 * 1024 * 1024 || !is_uploaded_file($tmp)) {
            $errors[] = 'Ukuran setiap dokumen harus di bawah 5 MB.';
            continue;
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset($allowed[$mime])) {
            $errors[] = 'Dokumen hanya boleh berformat PDF, JPG, PNG, atau WebP.';
            continue;
        }
        if ($mime === 'application/pdf') {
            $signature = file_get_contents($tmp, false, null, 0, 5);
            if ($signature !== '%PDF-') {
                $errors[] = 'Salah satu file PDF tidak valid.';
                continue;
            }
        }

        $storedName = bin2hex(random_bytes(20)) . '.' . $allowed[$mime];
        $path = $folder . $storedName;
        if (!move_uploaded_file($tmp, $path)) {
            $errors[] = 'Dokumen gagal disimpan ke server.';
            continue;
        }

        try {
            $safeName = mb_substr(basename((string)$originalName), 0, 255);
            $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_kas_dokumen (laporan_id, nama_asli, file, mime, ukuran) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'isssi', $laporanId, $safeName, $storedName, $mime, $size);
            mysqli_stmt_execute($stmt);
        } catch (Throwable $e) {
            if (is_file($path)) unlink($path);
            $errors[] = 'Data dokumen gagal disimpan.';
        }
    }

    return array_values(array_unique($errors));
}

function kas_hapus_file_dokumen($row)
{
    $path = dirname(__DIR__) . '/uploads/kas/' . basename((string)$row['file']);
    if (is_file($path)) unlink($path);
}

function kas_ukuran_file($bytes)
{
    $bytes = (int)$bytes;
    return $bytes >= 1024 * 1024
        ? number_format($bytes / (1024 * 1024), 1) . ' MB'
        : max(1, (int)ceil($bytes / 1024)) . ' KB';
}