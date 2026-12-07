<?php
require_once dirname(__DIR__, 2) . '/config/surat.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id      = (int)($_POST['id'] ?? 0);
    $aksi    = $_POST['aksi'] ?? '';
    $catatan = trim($_POST['catatan_admin'] ?? '');
    $tautan  = trim($_POST['tautan_drive'] ?? '');

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tbl_pengajuan_surat WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $surat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$surat) {
        set_flash('Pengajuan surat tidak ditemukan.', 'error');
    } elseif ($aksi === 'hapusdokumen') {
        surat_hapus_pdf($koneksi, $id);

        // Bila surat sudah selesai tetapi PDF dihapus tanpa tautan Drive,
        // kembalikan progres ke tahap Diproses agar tidak menyesatkan pengurus.
        if ($surat['status'] === 'selesai' && empty($surat['tautan_drive'])) {
            $kembali = mysqli_prepare($koneksi, "UPDATE tbl_pengajuan_surat
                SET status = 'diproses', tanggal_selesai = NULL WHERE id = ?");
            mysqli_stmt_bind_param($kembali, 'i', $id);
            mysqli_stmt_execute($kembali);
            set_flash('Dokumen PDF dihapus. Progres surat dikembalikan ke tahap Diproses.', 'sukses');
        } else {
            set_flash('Dokumen PDF surat dihapus.', 'sukses');
        }
    } elseif ($aksi === 'tolak') {
        $stmt = mysqli_prepare($koneksi, "UPDATE tbl_pengajuan_surat
            SET status = 'ditolak', catatan_admin = ?, tanggal_selesai = NULL
            WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'si', $catatan, $id);
        mysqli_stmt_execute($stmt);
        set_flash('Pengajuan surat ditolak. Pengurus dapat melihat catatan Anda.', 'sukses');
    } elseif ($aksi === 'buka') {
        $stmt = mysqli_prepare($koneksi, "UPDATE tbl_pengajuan_surat
            SET status = 'diverifikasi', catatan_admin = NULL, tanggal_selesai = NULL
            WHERE id = ? AND status = 'ditolak'");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        set_flash('Pengajuan surat dibuka kembali pada tahap Diverifikasi.', 'sukses');
    } elseif ($aksi === 'perbarui') {
        $status  = $_POST['status'] ?? '';
        $tahapan = surat_tahapan();

        if (!isset($tahapan[$status])) {
            set_flash('Tahap progres tidak dikenal.', 'error');
            header('Location: ad_index.php?page=surat');
            exit;
        }

        $tautanBersih = surat_tautan_valid($tautan);
        if ($tautanBersih === false) {
            set_flash('Tautan Drive tidak valid. Gunakan alamat lengkap berawalan https://', 'error');
            header('Location: ad_index.php?page=surat');
            exit;
        }

        $adaFile = isset($_FILES['dokumen'])
            && (int)($_FILES['dokumen']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if ($status === 'selesai' && !$adaFile && empty($surat['dokumen']) && $tautanBersih === null) {
            set_flash('Lampirkan PDF surat atau tautan Drive sebelum menandai progres Selesai.', 'error');
            header('Location: ad_index.php?page=surat');
            exit;
        }

        [$tersimpan, $galat] = surat_simpan_pdf($koneksi, $_FILES['dokumen'] ?? null, $id);
        if ($galat !== null) {
            set_flash($galat, 'error');
            header('Location: ad_index.php?page=surat');
            exit;
        }

        $tanggalSelesai = $status === 'selesai' ? 'NOW()' : 'NULL';
        $sql = "UPDATE tbl_pengajuan_surat
                SET status = ?, catatan_admin = ?, tautan_drive = ?, tanggal_selesai = $tanggalSelesai
                WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, 'sssi', $status, $catatan, $tautanBersih, $id);
        mysqli_stmt_execute($stmt);

        set_flash('Progres surat diperbarui ke tahap ' . surat_label_status($status) . '.', 'sukses');
    }
}

header('Location: ad_index.php?page=surat');
exit;
