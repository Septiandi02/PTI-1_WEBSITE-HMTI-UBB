<?php
if (($_SESSION['role'] ?? '') !== 'superadmin') {
    set_flash('Halaman ini hanya untuk Super Admin.');
    header('Location: ad_index.php');
    exit;
}

$peran = $_GET['peran'] ?? 'semua';
if (!in_array($peran, ['semua', 'admin', 'pengurus'], true)) {
    $peran = 'semua';
}

$saringan = [
    'semua'    => "role IN ('admin','superadmin','pengurus')",
    'admin'    => "role IN ('admin','superadmin')",
    'pengurus' => "role = 'pengurus'",
];

$q = mysqli_query($koneksi, "SELECT id, nama, nim, email, role, status
    FROM tbl_user WHERE {$saringan[$peran]} ORDER BY role, nama");

$jumlah = ['semua' => 0, 'admin' => 0, 'pengurus' => 0];
$q_hitung = mysqli_query($koneksi, "SELECT role, COUNT(*) AS n FROM tbl_user
    WHERE role IN ('admin','superadmin','pengurus') GROUP BY role");
while ($r = mysqli_fetch_assoc($q_hitung)) {
    $jumlah['semua'] += (int)$r['n'];
    if ($r['role'] === 'pengurus') {
        $jumlah['pengurus'] += (int)$r['n'];
    } else {
        $jumlah['admin'] += (int)$r['n'];
    }
}

$labelPeran  = ['admin' => 'Admin', 'superadmin' => 'Super Admin', 'pengurus' => 'Pengurus'];
$labelStatus = ['aktif' => 'Aktif', 'pending' => 'Menunggu', 'ditolak' => 'Nonaktif'];
$badgeStatus = ['aktif' => 'terlaksana', 'pending' => 'menunggu', 'ditolak' => 'ditolak'];
?>
<h1>Kelola Akun</h1>
<p class="ket">Super Admin mengelola akun Admin dan Pengurus. Bila pengurus lupa kata sandi,
   gunakan <strong>Reset Sandi</strong> agar data kas, absensi, dan surat tetap aman.</p>

<div class="toolbar-admin">
    <div class="filter-peran">
        <?php foreach (['semua' => 'Semua', 'admin' => 'Admin', 'pengurus' => 'Pengurus'] as $kunci => $teks): ?>
            <a href="ad_index.php?page=admin&amp;peran=<?= e($kunci); ?>"
               class="btn netral <?= $peran === $kunci ? 'aktif' : ''; ?>">
                <?= e($teks); ?> <small>(<?= (int)$jumlah[$kunci]; ?>)</small>
            </a>
        <?php endforeach; ?>
    </div>
    <a href="ad_index.php?page=tambahadmin" class="btn tambah">+ Tambah Admin</a>
</div>

<div class="kartu-tabel">
    <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th style="width:56px">No</th>
                    <th>Nama</th>
                    <th style="width:130px">NIM</th>
                    <th>Email</th>
                    <th style="width:120px">Peran</th>
                    <th style="width:110px">Status</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($u = mysqli_fetch_assoc($q)): ?>
                    <?php $adalahPengurus = $u['role'] === 'pengurus'; ?>
                    <tr>
                        <td class="tengah"><?= $no++; ?></td>
                        <td>
                            <strong><?= e($u['nama']); ?></strong>
                            <?php if ((int)$u['id'] === (int)$_SESSION['user_id']): ?>
                                <small>Akun Anda</small>
                            <?php endif; ?>
                        </td>
                        <td><?= e($u['nim']); ?></td>
                        <td><?= e($u['email']); ?></td>
                        <td><span class="badge <?= $adalahPengurus ? 'diproses' : 'dibaca'; ?>"><?= e($labelPeran[$u['role']] ?? ucfirst($u['role'])); ?></span></td>
                        <td><span class="badge <?= $badgeStatus[$u['status']] ?? 'diproses'; ?>"><?= e($labelStatus[$u['status']] ?? ucfirst($u['status'])); ?></span></td>
                        <td>
                            <div class="baris-aksi">
                                <?php if ($adalahPengurus): ?>
                                    <a href="ad_index.php?page=resetsandi&amp;id=<?= (int)$u['id']; ?>" class="btn edit">Reset Sandi</a>
                                <?php else: ?>
                                    <a href="ad_index.php?page=ubahadmin&amp;id=<?= (int)$u['id']; ?>" class="btn edit">Edit</a>
                                    <?php if ($u['role'] === 'admin' && (int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                                        <form method="post" action="ad_index.php?page=hapusadmin"
                                              onsubmit="return confirm('Yakin ingin menghapus akun admin ini?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= (int)$u['id']; ?>">
                                            <button class="btn hapus">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if ($no === 1): ?>
                    <tr class="kosong-baris"><td colspan="7">Belum ada akun pada kategori ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
