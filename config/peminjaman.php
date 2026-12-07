<?php
// ==========================================================
// HELPER PEMINJAMAN
// Stok tersedia berkurang saat pengajuan dibuat dan kembali
// saat pengajuan ditolak / barang dikembalikan.
// ==========================================================

function peminjaman_label_status($status)
{
    return [
        'menunggu'     => 'Menunggu',
        'disetujui'    => 'Dipinjam',
        'dikembalikan' => 'Dikembalikan',
        'ditolak'      => 'Ditolak',
    ][$status] ?? ucfirst((string)$status);
}

function peminjaman_baris($koneksi, $id, $kunci = true)
{
    $sql = "SELECT * FROM tbl_peminjaman WHERE id = ?" . ($kunci ? " FOR UPDATE" : "");
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function peminjaman_stok($koneksi, $inventarisId, $selisih)
{
    $stmt = mysqli_prepare($koneksi, "UPDATE tbl_inventaris
        SET tersedia = tersedia + ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $selisih, $inventarisId);
    mysqli_stmt_execute($stmt);
}

/**
 * Buat pengajuan peminjaman baru dan langsung kurangi stok tersedia.
 * Kembalian: [bool $berhasil, string|null $pesan]
 */
function peminjaman_ajukan($koneksi, $userId, $inventarisId, $jumlah, $tanggalPinjam, $tanggalKembali, $keperluan)
{
    // Tolak tanggal lampau / urutan tanggal yang tidak masuk akal.
    $hariIni = date('Y-m-d');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$tanggalPinjam) || $tanggalPinjam < $hariIni) {
        return [false, 'Tanggal pinjam tidak boleh tanggal yang sudah lewat.'];
    }
    if ($tanggalKembali !== '' && $tanggalKembali !== null) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$tanggalKembali)) {
            return [false, 'Format tanggal kembali tidak valid.'];
        }
        if ($tanggalKembali < $tanggalPinjam) {
            return [false, 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.'];
        }
    }

    mysqli_begin_transaction($koneksi);
    try {
        $s = mysqli_prepare($koneksi, "SELECT nama, tersedia FROM tbl_inventaris WHERE id = ? FOR UPDATE");
        mysqli_stmt_bind_param($s, 'i', $inventarisId);
        mysqli_stmt_execute($s);
        $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

        if (!$barang) {
            throw new RuntimeException('Barang tidak ditemukan.');
        }

        $tersedia = (int)$barang['tersedia'];
        if ($jumlah > $tersedia) {
            throw new RuntimeException('Stok tersedia hanya ' . $tersedia . ' unit.');
        }

        $ins = mysqli_prepare($koneksi, "INSERT INTO tbl_peminjaman
            (user_id, inventaris_id, jumlah, tanggal_pinjam, tanggal_kembali, keperluan, status)
            VALUES (?, ?, ?, ?, NULLIF(?, ''), ?, 'disetujui')");
        mysqli_stmt_bind_param($ins, 'iiisss', $userId, $inventarisId, $jumlah, $tanggalPinjam, $tanggalKembali, $keperluan);
        mysqli_stmt_execute($ins);

        peminjaman_stok($koneksi, $inventarisId, -$jumlah);

        mysqli_commit($koneksi);
        return [true, null];
    } catch (mysqli_sql_exception $ex) {
        mysqli_rollback($koneksi);
        return [false, 'Pengajuan gagal disimpan. Silakan coba lagi.'];
    } catch (RuntimeException $ex) {
        mysqli_rollback($koneksi);
        return [false, $ex->getMessage()];
    } catch (Throwable $ex) {
        mysqli_rollback($koneksi);
        return [false, 'Pengajuan gagal disimpan. Silakan coba lagi.'];
    }
}

function peminjaman_setujui($koneksi, $id, $catatan)
{
    mysqli_begin_transaction($koneksi);
    try {
        $p = peminjaman_baris($koneksi, $id);
        if (!$p || $p['status'] !== 'menunggu') {
            mysqli_rollback($koneksi);
            return [false, 'Pengajuan tidak ditemukan atau sudah diproses.'];
        }

        $stmt = mysqli_prepare($koneksi, "UPDATE tbl_peminjaman
            SET status = 'disetujui', catatan_admin = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'si', $catatan, $id);
        mysqli_stmt_execute($stmt);

        mysqli_commit($koneksi);
        return [true, 'Peminjaman disetujui.'];
    } catch (Throwable $ex) {
        mysqli_rollback($koneksi);
        return [false, 'Peminjaman gagal diproses.'];
    }
}

function peminjaman_tolak($koneksi, $id, $catatan)
{
    mysqli_begin_transaction($koneksi);
    try {
        $p = peminjaman_baris($koneksi, $id);
        if (!$p || $p['status'] !== 'menunggu') {
            mysqli_rollback($koneksi);
            return [false, 'Pengajuan tidak ditemukan atau sudah diproses.'];
        }

        $stmt = mysqli_prepare($koneksi, "UPDATE tbl_peminjaman
            SET status = 'ditolak', catatan_admin = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'si', $catatan, $id);
        mysqli_stmt_execute($stmt);

        peminjaman_stok($koneksi, (int)$p['inventaris_id'], (int)$p['jumlah']);

        mysqli_commit($koneksi);
        return [true, 'Peminjaman ditolak. Stok barang dikembalikan.'];
    } catch (Throwable $ex) {
        mysqli_rollback($koneksi);
        return [false, 'Peminjaman gagal ditolak.'];
    }
}

function peminjaman_kembalikan($koneksi, $id)
{
    mysqli_begin_transaction($koneksi);
    try {
        $p = peminjaman_baris($koneksi, $id);
        if (!$p || $p['status'] !== 'disetujui') {
            mysqli_rollback($koneksi);
            return [false, 'Peminjaman tidak ditemukan atau belum disetujui.'];
        }

        $stmt = mysqli_prepare($koneksi, "UPDATE tbl_peminjaman
            SET status = 'dikembalikan' WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        peminjaman_stok($koneksi, (int)$p['inventaris_id'], (int)$p['jumlah']);

        mysqli_commit($koneksi);
        return [true, 'Barang ditandai sudah dikembalikan. Stok bertambah kembali.'];
    } catch (Throwable $ex) {
        mysqli_rollback($koneksi);
        return [false, 'Status pengembalian gagal diubah.'];
    }
}

function peminjaman_batalkan_kembali($koneksi, $id)
{
    mysqli_begin_transaction($koneksi);
    try {
        $p = peminjaman_baris($koneksi, $id);
        if (!$p || $p['status'] !== 'dikembalikan') {
            mysqli_rollback($koneksi);
            return [false, 'Peminjaman tidak ditemukan atau belum dikembalikan.'];
        }

        $s = mysqli_prepare($koneksi, "SELECT tersedia FROM tbl_inventaris WHERE id = ? FOR UPDATE");
        mysqli_stmt_bind_param($s, 'i', $p['inventaris_id']);
        mysqli_stmt_execute($s);
        $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
        if (!$barang || (int)$barang['tersedia'] < (int)$p['jumlah']) {
            mysqli_rollback($koneksi);
            return [false, 'Stok tersedia tidak mencukupi untuk membatalkan pengembalian.'];
        }

        $stmt = mysqli_prepare($koneksi, "UPDATE tbl_peminjaman
            SET status = 'disetujui' WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        peminjaman_stok($koneksi, (int)$p['inventaris_id'], -(int)$p['jumlah']);

        mysqli_commit($koneksi);
        return [true, 'Pengembalian dibatalkan. Barang berstatus dipinjam kembali.'];
    } catch (Throwable $ex) {
        mysqli_rollback($koneksi);
        return [false, 'Status pengembalian gagal diubah.'];
    }
}
