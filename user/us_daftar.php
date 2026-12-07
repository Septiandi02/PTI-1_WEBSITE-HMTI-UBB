<?php
if (!empty($_SESSION['is_login'])) { header('Location: index.php'); exit; }

$nama = $nim = $email = '';
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $nim   = trim($_POST['nim'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pw    = $_POST['pw'] ?? '';
    $pw2   = $_POST['pw2'] ?? '';

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($nama === '' || !preg_match('/^[0-9]{6,20}$/', $nim) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $galat = 'Periksa kembali nama, NIM (hanya angka), dan email.';
    } elseif (strlen($pw) < 8 || $pw !== $pw2) {
        $galat = 'Kata sandi minimal 8 karakter dan harus sama dengan konfirmasi.';
    } else {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM tbl_user WHERE email = ? OR nim = ?");
        mysqli_stmt_bind_param($cek, 'ss', $email, $nim);
        mysqli_stmt_execute($cek);
        $ada = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($ada) > 0) {
            $galat = 'Email atau NIM sudah terdaftar.';
        } else {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            $ins = mysqli_prepare($koneksi, "INSERT INTO tbl_user (nama, nim, email, pw) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, 'ssss', $nama, $nim, $email, $hash);
            mysqli_stmt_execute($ins);

            set_flash('Pendaftaran berhasil. Tunggu persetujuan Admin sebelum login.', 'sukses');
            header('Location: index.php?page=login');
            exit;
        }
    }
}
?>
<div class="halaman">
    <div class="auth-card">
        <h1>Daftar Akun Pengurus</h1>
        <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

        <form method="post" autocomplete="off">
            <?= csrf_field(); ?>
            <label>Nama Lengkap
                <input type="text" name="nama" value="<?= e($nama); ?>" required>
            </label>
            <label>NIM
                <input type="text" name="nim" inputmode="numeric" value="<?= e($nim); ?>" required>
            </label>
            <label>Email
                <input type="email" name="email" value="<?= e($email); ?>" required>
            </label>
            <div class="field">
                <label for="pw">Kata Sandi</label>
                <div class="pw-wrap">
                    <input type="password" id="pw" name="pw" minlength="8" required aria-describedby="pw-hint">
                    <button type="button" class="toggle-pw" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="ikon-lihat" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="ikon-sembunyi" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.1A9.7 9.7 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/></svg>
                    </button>
                </div>
                <small id="pw-hint" class="hint">Minimal 8 karakter. Kombinasi huruf besar, huruf kecil, dan angka disarankan untuk keamanan, tetapi tidak wajib.</small>
            </div>

            <div class="field">
                <label for="pw2">Ulangi Kata Sandi</label>
                <div class="pw-wrap">
                    <input type="password" id="pw2" name="pw2" minlength="8" required aria-describedby="pw2-hint">
                    <button type="button" class="toggle-pw" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="ikon-lihat" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="ikon-sembunyi" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.1A9.7 9.7 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/></svg>
                    </button>
                </div>
                <small id="pw2-hint" class="hint">Ketik ulang kata sandi yang sama.</small>
            </div>
            <button type="submit" class="btn-form">Daftar</button>
        </form>
        <p class="auth-link">Sudah punya akun? <a href="index.php?page=login">Masuk</a></p>
    </div>
</div>