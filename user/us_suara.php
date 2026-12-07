<?php
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesan  = trim($_POST['pesan'] ?? '');
    $anonim = !empty($_POST['anonim']);
    $nama   = $anonim ? null : trim($_POST['nama'] ?? '');
    $nim    = $anonim ? null : trim($_POST['nim'] ?? '');
    $email  = $anonim ? null : trim($_POST['email'] ?? '');

    if (!csrf_valid()) {
        $galat = 'Sesi tidak valid. Muat ulang halaman.';
    } elseif ($pesan === '') {
        $galat = 'Tuliskan pesan atau aspirasi terlebih dahulu.';
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_suara_mahasiswa (nama, nim, email, pesan, anonim, status) VALUES (?, ?, ?, ?, ?, 'baru')");
        mysqli_stmt_bind_param($stmt, 'ssssi', $nama, $nim, $email, $pesan, $anonim);
        mysqli_stmt_execute($stmt);

        set_flash('Terima kasih! Aspirasi Anda sudah terkirim.', 'sukses');
        header('Location: index.php?page=suara');
        exit;
    }
}
?>
<div class="halaman">
    <h1>Suara Mahasiswa</h1>
    <p class="sub-halaman">Sampaikan aspirasi, kritik, atau saran untuk HMTI. Pesan dibaca oleh Admin dan PSDM.</p>

    <?php tampil_flash(); ?>
    <?php if ($galat): ?><div class="flash error"><?= e($galat); ?></div><?php endif; ?>

    <div class="kartu-besar form-suara">
        <form method="post">
            <?= csrf_field(); ?>

            <div class="form-group">
                <label for="pesan">Pesan / Aspirasi</label>
                <textarea name="pesan" id="pesan" rows="6" required placeholder="Tuliskan aspirasi Anda..."></textarea>
            </div>

            <label class="cek-anonim">
                <input type="checkbox" name="anonim" id="anonim" value="1">
                Kirim sebagai anonim
            </label>

            <div id="identitas">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama">Nama (opsional)</label>
                        <input type="text" name="nama" id="nama">
                    </div>
                    <div class="form-group">
                        <label for="nim">NIM (opsional)</label>
                        <input type="text" name="nim" id="nim" inputmode="numeric">
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email (opsional)</label>
                    <input type="email" name="email" id="email">
                </div>
            </div>

            <button type="submit" class="btn-form">Kirim Aspirasi</button>
            <p class="hint" style="text-align:center">
                Jika memilih anonim, nama, NIM, dan email tidak akan disimpan.
            </p>
        </form>
    </div>
</div>
