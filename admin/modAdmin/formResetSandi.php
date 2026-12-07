<?php
if (($_SESSION['role'] ?? '') !== 'superadmin') {
    set_flash('Halaman ini hanya untuk Super Admin.');
    header('Location: ad_index.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT id, nama, nim, email, role FROM tbl_user
    WHERE id = ? AND role IN ('admin','superadmin','pengurus')");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$akun = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$akun) {
    set_flash('Akun tidak ditemukan.');
    header('Location: ad_index.php?page=admin');
    exit;
}

$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw  = $_POST['pw'] ?? '';
    $pw2 = $_POST['pw2'] ?? '';

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif (strlen($pw) < 8) {
        $galat = 'Kata sandi baru minimal 8 karakter.';
    } elseif ($pw !== $pw2) {
        $galat = 'Konfirmasi kata sandi tidak sama.';
    } else {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $ubah = mysqli_prepare($koneksi, "UPDATE tbl_user SET pw = ? WHERE id = ?");
        mysqli_stmt_bind_param($ubah, 'si', $hash, $id);
        mysqli_stmt_execute($ubah);

        set_flash('Kata sandi ' . $akun['nama'] . ' berhasil direset. Sampaikan sandi baru kepada pemilik akun.', 'sukses');
        header('Location: ad_index.php?page=admin&peran=' . ($akun['role'] === 'pengurus' ? 'pengurus' : 'admin'));
        exit;
    }
}
?>
<h1>Reset Sandi</h1>

<div class="kartu-admin">
    <p class="ket">Akun <strong><?= e($akun['nama']); ?></strong>
       (<?= e($akun['nim']); ?> &middot; <?= e($akun['email']); ?>)</p>

    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <form method="post" class="form-admin">
        <?= csrf_field(); ?>

        <div class="form-row">
            <div class="form-group">
                <label for="pw">Kata Sandi Baru</label>
                <div class="pw-wrap">
                    <input type="password" name="pw" id="pw" minlength="8" required autocomplete="new-password" aria-describedby="pw-hint">
                    <button type="button" class="toggle-pw" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="ikon-lihat" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="ikon-sembunyi" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.1A9.7 9.7 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/></svg>
                    </button>
                </div>
                <small id="pw-hint" class="hint">Minimal 8 karakter. Kombinasi huruf besar, huruf kecil, dan angka disarankan, tetapi tidak wajib.</small>
            </div>
            <div class="form-group">
                <label for="pw2">Ulangi Kata Sandi Baru</label>
                <div class="pw-wrap">
                    <input type="password" name="pw2" id="pw2" minlength="8" required autocomplete="new-password" aria-describedby="pw2-hint">
                    <button type="button" class="toggle-pw" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="ikon-lihat" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="ikon-sembunyi" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.1A9.7 9.7 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/></svg>
                    </button>
                </div>
                <small id="pw2-hint" class="hint">Ketik ulang kata sandi yang sama.</small>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn edit">Simpan Sandi Baru</button>
            <a href="ad_index.php?page=admin&amp;peran=<?= $akun['role'] === 'pengurus' ? 'pengurus' : 'admin'; ?>" class="btn netral">Batal</a>
        </div>
    </form>
</div>
