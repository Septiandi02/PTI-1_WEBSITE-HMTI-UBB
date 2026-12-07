<?php
if (($_SESSION['role'] ?? '') !== 'superadmin') {
    set_flash('Halaman ini hanya untuk Super Admin.');
    header('Location: ad_index.php');
    exit;
}

$id   = (int)($_GET['id'] ?? 0);
$data = ['nama' => '', 'nim' => '', 'email' => '', 'role' => 'admin', 'status' => 'aktif'];
$diriSendiri = false;

if ($id) {
    $s = mysqli_prepare($koneksi, "SELECT * FROM tbl_user WHERE id = ? AND role IN ('admin','superadmin')");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if (!$baris) {
        set_flash('Akun admin tidak ditemukan.');
        header('Location: ad_index.php?page=admin');
        exit;
    }
    $data = $baris;
    $diriSendiri = ((int)$id === (int)$_SESSION['user_id']);
}
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama']   = trim($_POST['nama'] ?? '');
    $data['nim']    = trim($_POST['nim'] ?? '');
    $data['email']  = trim($_POST['email'] ?? '');
    $pw             = $_POST['pw'] ?? '';
    $pw2            = $_POST['pw2'] ?? '';
    $data['role']   = $diriSendiri ? $data['role']
        : (($_POST['role'] ?? '') === 'superadmin' ? 'superadmin' : 'admin');
    $data['status'] = $diriSendiri ? $data['status']
        : (($_POST['status'] ?? '') === 'ditolak' ? 'ditolak' : 'aktif');

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($data['nama'] === '' || $data['nim'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $galat = 'Nama, NIM, dan email yang valid wajib diisi.';
    } elseif (!$id && strlen($pw) < 8) {
        $galat = 'Kata sandi minimal 8 karakter.';
    } elseif ($id && $pw !== '' && strlen($pw) < 8) {
        $galat = 'Kata sandi baru minimal 8 karakter.';
    } elseif (($pw !== '' || $pw2 !== '') && $pw !== $pw2) {
        $galat = 'Konfirmasi kata sandi tidak sama.';
    } else {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM tbl_user WHERE (email = ? OR nim = ?) AND id <> ?");
        mysqli_stmt_bind_param($cek, 'ssi', $data['email'], $data['nim'], $id);
        mysqli_stmt_execute($cek);
        if (mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) {
            $galat = 'Email atau NIM sudah digunakan.';
        }
    }

    if ($galat === '') {
        if ($id) {
            if ($pw !== '') {
                $hash = password_hash($pw, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($koneksi, "UPDATE tbl_user SET nama=?, nim=?, email=?, role=?, status=?, pw=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, 'ssssssi', $data['nama'], $data['nim'], $data['email'], $data['role'], $data['status'], $hash, $id);
            } else {
                $stmt = mysqli_prepare($koneksi, "UPDATE tbl_user SET nama=?, nim=?, email=?, role=?, status=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, 'sssssi', $data['nama'], $data['nim'], $data['email'], $data['role'], $data['status'], $id);
            }
        } else {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_user (nama, nim, email, pw, role, status) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssssss', $data['nama'], $data['nim'], $data['email'], $hash, $data['role'], $data['status']);
        }
        mysqli_stmt_execute($stmt);
        set_flash($id ? 'Akun admin berhasil diubah.' : 'Akun admin berhasil dibuat.', 'sukses');
        header('Location: ad_index.php?page=admin');
        exit;
    }
}
?>
<h1><?= $id ? 'Ubah' : 'Tambah'; ?> Akun Admin</h1>

<div class="kartu-admin">
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" class="form-admin">
        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" value="<?= e($data['nama']); ?>" required autocomplete="name" placeholder="Nama lengkap">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="nim">NIM / ID</label>
                <input type="text" name="nim" id="nim" value="<?= e($data['nim']); ?>" required autocomplete="off" inputmode="numeric" placeholder="Contoh: 1102411044">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?= e($data['email']); ?>" required autocomplete="email" placeholder="nama@contoh.com">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="role">Peran</label>
                <?php if ($diriSendiri): ?>
                    <input type="text" value="<?= e(ucfirst($data['role'])); ?>" disabled>
                <?php else: ?>
                    <select name="role" id="role">
                        <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="superadmin" <?= $data['role'] === 'superadmin' ? 'selected' : ''; ?>>Super Admin</option>
                    </select>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <?php if ($diriSendiri): ?>
                    <input type="text" value="<?= e(ucfirst($data['status'])); ?>" disabled>
                <?php else: ?>
                    <select name="status" id="status">
                        <option value="aktif" <?= $data['status'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="ditolak" <?= $data['status'] === 'ditolak' ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="pw">Kata Sandi <?= $id ? '(kosongkan jika tidak diganti)' : ''; ?></label>
            <div class="pw-wrap">
                <input type="password" name="pw" id="pw" minlength="8" <?= $id ? '' : 'required'; ?> autocomplete="new-password" aria-describedby="pw-hint">
                <button type="button" class="toggle-pw" aria-label="Tampilkan kata sandi" aria-pressed="false">
                    <svg class="ikon-lihat" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="ikon-sembunyi" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.1A9.7 9.7 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/></svg>
                </button>
            </div>
            <small id="pw-hint" class="hint">Minimal 8 karakter. Kombinasi huruf besar, huruf kecil, dan angka disarankan, tetapi tidak wajib.</small>
        </div>

        <div class="form-group">
            <label for="pw2">Ulangi Kata Sandi <?= $id ? '(kosongkan jika tidak diganti)' : ''; ?></label>
            <div class="pw-wrap">
                <input type="password" name="pw2" id="pw2" minlength="8" <?= $id ? '' : 'required'; ?> autocomplete="new-password" aria-describedby="pw2-hint">
                <button type="button" class="toggle-pw" aria-label="Tampilkan kata sandi" aria-pressed="false">
                    <svg class="ikon-lihat" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="ikon-sembunyi" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.1A9.7 9.7 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/></svg>
                </button>
            </div>
            <small id="pw2-hint" class="hint">Ketik ulang kata sandi yang sama.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn <?= $id ? 'edit' : 'tambah'; ?>"><?= $id ? 'Update Akun' : 'Buat Akun'; ?></button>
            <a href="ad_index.php?page=admin" class="btn netral">Batal</a>
        </div>
    </form>
</div>
