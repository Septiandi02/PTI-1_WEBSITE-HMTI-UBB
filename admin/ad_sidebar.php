<div class="ad-scrim" id="adScrim" aria-hidden="true"></div>

<nav class="ad-sidebar" id="adSidebar" aria-label="Menu admin">
    <div class="ad-sidebar-kepala">
        <a href="ad_index.php" class="ad-sidebar-brand">
            <img src="../gambar/logo-hmti.webp" alt="Logo HMTI" width="30" height="30">
            <strong>HMTI Admin</strong>
        </a>
        <button type="button" class="ad-sidebar-tutup" id="adSidebarTutup" aria-label="Tutup menu">&times;</button>
    </div>

    <ul class="ad-menu">
        <li><a href="ad_index.php" class="<?= $page === 'beranda' ? 'aktif' : ''; ?>"><?= ikon_dashboard('beranda'); ?><span>Beranda</span></a></li>
        <li><a href="ad_index.php?page=akun" class="<?= in_array($page, ['akun', 'prosesakun']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('akun'); ?><span>Persetujuan Akun</span></a></li>
        <li><a href="ad_index.php?page=struktur" class="<?= in_array($page, ['struktur', 'tambahstruktur', 'ubahstruktur']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('struktur'); ?><span>Data Pengurus</span></a></li>
        <li><a href="ad_index.php?page=proker" class="<?= in_array($page, ['proker', 'tambahproker', 'ubahproker']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('proker'); ?><span>Program Kerja</span></a></li>
        <li><a href="ad_index.php?page=kegiatan" class="<?= in_array($page, ['kegiatan', 'tambahkegiatan', 'ubahkegiatan']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('kegiatan'); ?><span>Kegiatan</span></a></li>
        <li><a href="ad_index.php?page=aktivitas" class="<?= in_array($page, ['aktivitas', 'tambahaktivitas', 'ubahaktivitas']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('aktivitas'); ?><span>Aktivitas Terbaru</span></a></li>
        <li><a href="ad_index.php?page=galeri" class="<?= in_array($page, ['galeri', 'tambahgaleri', 'ubahgaleri']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('galeri'); ?><span>Galeri</span></a></li>
        <li><a href="ad_index.php?page=pengumuman" class="<?= in_array($page, ['pengumuman', 'tambahpengumuman', 'ubahpengumuman']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('pengumuman'); ?><span>Pengumuman</span></a></li>
        <li><a href="ad_index.php?page=komunitas" class="<?= in_array($page, ['komunitas', 'tambahkomunitas', 'ubahkomunitas']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('komunitas'); ?><span>Komunitas</span></a></li>
        <li><a href="ad_index.php?page=kas" class="<?= in_array($page, ['kas', 'tambahkas', 'ubahkas', 'hapusdokumenkas']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('kas'); ?><span>Laporan Keuangan</span></a></li>
        <li><a href="ad_index.php?page=absensi" class="<?= in_array($page, ['absensi', 'tambahabsensi', 'ubahabsensi', 'isiabsensi']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('absensi'); ?><span>Absensi</span></a></li>
        <?php $grupBarangAktif = in_array($page, ['inventaris', 'tambahinventaris', 'ubahinventaris', 'peminjaman'], true); ?>
        <li class="ad-menu-grup">
            <details <?= $grupBarangAktif ? 'open' : ''; ?>>
                <summary class="<?= $grupBarangAktif ? 'aktif' : ''; ?>">
                    <?= ikon_dashboard('inventaris'); ?><span>Barang</span>
                </summary>
                <ul class="ad-submenu">
                    <li><a href="ad_index.php?page=inventaris" class="<?= in_array($page, ['inventaris', 'tambahinventaris', 'ubahinventaris']) ? 'aktif' : ''; ?>">Inventaris</a></li>
                    <li><a href="ad_index.php?page=peminjaman" class="<?= $page === 'peminjaman' ? 'aktif' : ''; ?>">Peminjaman</a></li>
                </ul>
            </details>
        </li>
        <li><a href="ad_index.php?page=surat" class="<?= in_array($page, ['surat', 'ubahsurat']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('surat'); ?><span>Pengajuan Surat</span></a></li>
        <li><a href="ad_index.php?page=suara" class="<?= $page === 'suara' ? 'aktif' : ''; ?>"><?= ikon_dashboard('suara'); ?><span>Suara Mahasiswa</span></a></li>
        <?php if (($_SESSION['role'] ?? '') === 'superadmin'): ?>
            <li><a href="ad_index.php?page=admin" class="<?= in_array($page, ['admin', 'tambahadmin', 'ubahadmin', 'resetsandi']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('akun'); ?><span>Kelola Akun</span></a></li>
        <?php endif; ?>
        <li class="ad-menu-pisah"><a href="../index.php" target="_blank" rel="noopener"><?= ikon_dashboard('website'); ?><span>Lihat Website</span></a></li>
        <li><a href="../logout.php"><?= ikon_dashboard('keluar'); ?><span>Keluar</span></a></li>
    </ul>
</nav>

<nav class="ad-bottomnav" aria-label="Navigasi cepat">
    <a href="ad_index.php" class="<?= $page === 'beranda' ? 'aktif' : ''; ?>"><?= ikon_dashboard('beranda'); ?><span>Beranda</span></a>
    <a href="ad_index.php?page=akun" class="<?= in_array($page, ['akun', 'prosesakun']) ? 'aktif' : ''; ?>"><?= ikon_dashboard('akun'); ?><span>Akun</span></a>
    <a href="ad_index.php?page=peminjaman" class="<?= $page === 'peminjaman' ? 'aktif' : ''; ?>"><?= ikon_dashboard('peminjaman'); ?><span>Pinjam</span></a>
    <a href="ad_index.php?page=suara" class="<?= $page === 'suara' ? 'aktif' : ''; ?>"><?= ikon_dashboard('suara'); ?><span>Suara</span></a>
    <button type="button" id="adBottomMenu" aria-label="Buka semua menu"><?= ikon_dashboard('menu'); ?><span>Menu</span></button>
</nav>

<section class="ad-konten">
    <?php tampil_flash(); ?>
