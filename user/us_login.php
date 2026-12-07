<?php
if (!empty($_SESSION['is_login'])) { header('Location: index.php'); exit; }

$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pw    = $_POST['pw'] ?? '';

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id, nama, pw, role, is_psdm, status FROM tbl_user WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$u || !password_verify($pw, $u['pw'])) {
            $galat = 'Email atau kata sandi salah.';
        } elseif ($u['status'] === 'pending') {
            $galat = 'Akun Anda masih menunggu persetujuan Admin.';
        } elseif ($u['status'] === 'ditolak') {
            $galat = 'Pendaftaran akun Anda ditolak.';
        } else {
            session_regenerate_id(true);
            $_SESSION['is_login'] = true;
            $_SESSION['user_id']  = $u['id'];
            $_SESSION['nama']     = $u['nama'];
            $_SESSION['role']     = $u['role'];
            $_SESSION['is_psdm']  = (int)$u['is_psdm'];

            $tujuan = in_array($u['role'], ['admin', 'superadmin'], true)
                ? 'admin/ad_index.php'
                : 'pengurus/pg_index.php';
            header('Location: ' . $tujuan);
            exit;
        }
    }
}
?>
<div class="halaman">
    <div class="auth-card">
        <h1>Masuk</h1>
        <?php tampil_flash(); ?>
        <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

        <form method="post">
            <?= csrf_field(); ?>
            <label>Email
                <input type="email" name="email" required autofocus>
            </label>
             <div class="field">
                <label for="pw">Kata Sandi</label>
                <div class="pw-wrap">
                    <input type="password" id="pw" name="pw" required>
                    <button type="button" class="toggle-pw" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="ikon-lihat" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="ikon-sembunyi" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.1A9.7 9.7 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/></svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-form">Masuk</button>
        </form>
        <p class="auth-link">Belum punya akun? <a href="index.php?page=daftar">Daftar</a></p>
    </div>
</div>