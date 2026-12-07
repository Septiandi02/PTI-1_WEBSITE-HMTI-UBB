<?php
// Aktivitas Terbaru dari tbl_aktivitas (mandiri)
$q_akan_datang = mysqli_query($koneksi,
    "SELECT id, judul, deskripsi, gambar, tanggal
     FROM tbl_aktivitas
     WHERE status = 'akan_datang'
     ORDER BY tanggal ASC
     LIMIT 6");

$q_selesai = mysqli_query($koneksi,
    "SELECT id, judul, deskripsi, gambar, tanggal
     FROM tbl_aktivitas
     WHERE status = 'selesai'
     ORDER BY tanggal DESC
     LIMIT 6");


$q_dept = mysqli_query($koneksi, "
    SELECT d.kode, d.nama
    FROM tbl_departemen d
    WHERE d.kode <> 'PEJABAT'
    ORDER BY d.urutan");

// Departemen
$ikon_dept = [
    'HLDO'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    'RISTEK'  => '<path d="M10 4H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8"/><path d="M2 20h20"/><path d="m9 8 2 2-2 2"/><path d="m15 8-2 2 2 2"/>',
    'KOMINFO' => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
    'PSDM'    => '<path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
    'MIKAT'   => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
    'default' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
];
?>

<section class="hero">
    <h1 class="hero-judul">HMTI</h1>
    <p class="hero-sub">Himpunan Mahasiswa Teknologi Informasi</p>
    <p class="hero-desc">
        Selamat datang di website resmi HMTI Universitas Bangka Belitung &mdash; wadah
        mahasiswa Teknologi Informasi untuk mengembangkan minat, bakat, dan potensi
        melalui kegiatan akademik, program kerja departemen, serta kolaborasi yang membangun.
    </p>
    <div class="hero-aksi">
        <a href="index.php?page=kegiatan" class="btn-hero">
            Kegiatan Kami
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="index.php?page=profil" class="btn-hero-kedua">Tentang Kami</a>
    </div>
    <p class="hero-catatan">Kabinet Nawasena &middot; Periode 2026</p>
</section>

<section class="bagian bagian-aktivitas">
    <h2 class="judul-bagian">Aktivitas Terbaru</h2>
    <div class="filter-aktivitas">
        <button class="btn-filter aktif" id="btn-akan-datang" onclick="filterAktivitas('akan-datang')">Akan Datang</button>
        <button class="btn-filter" id="btn-selesai" onclick="filterAktivitas('selesai')">Selesai</button>
    </div>

    <!-- Panel: Akan Datang -->
    <div class="panel-aktivitas" id="panel-akan-datang">
        <?php if (mysqli_num_rows($q_akan_datang) == 0): ?>
            <p class="kosong">Belum ada aktivitas yang akan datang.</p>
        <?php else: ?>
            <div class="grid-aktivitas">
                <?php while ($k = mysqli_fetch_assoc($q_akan_datang)):
                    $ada = !empty($k['gambar']) && file_exists('uploads/aktivitas/' . $k['gambar']);
                ?>
                    <article class="kartu-aktivitas">
                        <?php if ($ada): ?>
                            <div class="kartu-aktivitas-img">
                                <img src="uploads/aktivitas/<?= e($k['gambar']); ?>" alt="<?= e($k['judul']); ?>" loading="lazy">
                            </div>
                        <?php else: ?>
                            <div class="kartu-aktivitas-img kartu-aktivitas-placeholder">
                                <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01z"/></svg>
                            </div>
                        <?php endif; ?>
                        <div class="kartu-aktivitas-body">
                            <span class="badge-status badge-akan">Akan Datang</span>
                            <h3><?= e($k['judul']); ?></h3>
                            <p><?= e(mb_strimwidth($k['deskripsi'] ?? '', 0, 110, '…')); ?></p>
                            <div class="kartu-aktivitas-meta">
                                <span class="meta-tgl">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                    <?= tgl_indo($k['tanggal']); ?>
                                </span>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Panel: Selesai -->
    <div class="panel-aktivitas" id="panel-selesai" style="display:none">
        <?php if (mysqli_num_rows($q_selesai) == 0): ?>
            <p class="kosong">Belum ada aktivitas yang selesai.</p>
        <?php else: ?>
            <div class="grid-aktivitas">
                <?php while ($k = mysqli_fetch_assoc($q_selesai)):
                    $ada = !empty($k['gambar']) && file_exists('uploads/aktivitas/' . $k['gambar']);
                ?>
                    <article class="kartu-aktivitas">
                        <?php if ($ada): ?>
                            <div class="kartu-aktivitas-img">
                                <img src="uploads/aktivitas/<?= e($k['gambar']); ?>" alt="<?= e($k['judul']); ?>" loading="lazy">
                            </div>
                        <?php else: ?>
                            <div class="kartu-aktivitas-img kartu-aktivitas-placeholder">
                                <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01z"/></svg>
                            </div>
                        <?php endif; ?>
                        <div class="kartu-aktivitas-body">
                            <span class="badge-status badge-selesai">Selesai</span>
                            <h3><?= e($k['judul']); ?></h3>
                            <p><?= e(mb_strimwidth($k['deskripsi'] ?? '', 0, 110, '…')); ?></p>
                            <div class="kartu-aktivitas-meta">
                                <span class="meta-tgl">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                    <?= tgl_indo($k['tanggal']); ?>
                                </span>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
    function filterAktivitas(tab) {
        document.getElementById('panel-akan-datang').style.display = (tab === 'akan-datang') ? '' : 'none';
        document.getElementById('panel-selesai').style.display     = (tab === 'selesai')     ? '' : 'none';
        document.getElementById('btn-akan-datang').classList.toggle('aktif', tab === 'akan-datang');
        document.getElementById('btn-selesai').classList.toggle('aktif',     tab === 'selesai');
    }
    </script>
</section>

<section class="bagian bagian-abu" id="proker">
    <h2 class="judul-bagian">Program Kerja Departemen</h2>
    <p class="sub-halaman">Pilih departemen untuk melihat program kerja yang sudah terlaksana dan yang akan datang.</p>

    <div class="grid-dept">
        <?php while ($d = mysqli_fetch_assoc($q_dept)):
            $kode_dept = strtoupper(trim($d['kode']));
            $ikon = $ikon_dept[$kode_dept] ?? $ikon_dept['default']; ?>
            <a href="index.php?page=proker&amp;dept=<?= urlencode($d['kode']); ?>" class="tombol-dept">
                <svg class="ikon-dept" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $ikon; ?></svg>
                <strong><?= e($d['kode']); ?></strong>
            </a>
        <?php endwhile; ?>
    </div>
</section>