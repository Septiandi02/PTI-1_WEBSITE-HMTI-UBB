<?php
$uid = (int)$_SESSION['user_id'];

$rekap = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alfa' => 0];
$q_rekap = mysqli_query($koneksi, "SELECT status, COUNT(*) AS jumlah FROM tbl_absensi_kehadiran WHERE user_id = $uid GROUP BY status");
while ($r = mysqli_fetch_assoc($q_rekap)) {
    if (isset($rekap[$r['status']])) $rekap[$r['status']] = (int)$r['jumlah'];
}

$q = mysqli_prepare($koneksi, "SELECT s.judul, s.tanggal, h.status
    FROM tbl_absensi_sesi s
    LEFT JOIN tbl_absensi_kehadiran h ON h.sesi_id = s.id AND h.user_id = ?
    ORDER BY s.tanggal DESC, s.id DESC");
mysqli_stmt_bind_param($q, 'i', $uid);
mysqli_stmt_execute($q);
$data = mysqli_stmt_get_result($q);
?>
<h1>Absensi Saya</h1>
<p class="ket">Riwayat kehadiran Anda pada setiap sesi absensi HMTI.</p>

<div class="stat-grid" style="margin-bottom:18px">
    <div class="stat"><span><?= $rekap['hadir']; ?></span><small>Hadir</small></div>
    <div class="stat"><span><?= $rekap['izin']; ?></span><small>Izin</small></div>
    <div class="stat"><span><?= $rekap['sakit']; ?></span><small>Sakit</small></div>
    <div class="stat"><span><?= $rekap['alfa']; ?></span><small>Alfa</small></div>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th>Sesi</th>
                    <th style="width:150px">Tanggal</th>
                    <th style="width:110px">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($a = mysqli_fetch_assoc($data)):
                    $st = $a['status'] ?: 'alfa'; ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td><strong><?= e($a['judul']); ?></strong></td>
                        <td><?= tgl_indo($a['tanggal']); ?></td>
                        <td><span class="badge <?= e($st); ?>"><?= ucfirst($st); ?></span></td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($no === 1): ?>
                    <tr class="kosong-baris"><td colspan="4">Belum ada sesi absensi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
