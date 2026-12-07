<div class="ad-scrim" id="adScrim" aria-hidden="true"></div>

<nav class="ad-sidebar" id="adSidebar" aria-label="Menu pengurus">
    <div class="ad-sidebar-kepala">
        <a href="pg_index.php" class="ad-sidebar-brand">
            <img src="../gambar/logo-hmti.webp" alt="Logo HMTI" width="30" height="30">
            <strong>HMTI Pengurus</strong>
        </a>
        <button type="button" class="ad-sidebar-tutup" id="adSidebarTutup" aria-label="Tutup menu">&times;</button>
    </div>

    <ul class="ad-menu">
        <li><a href="pg_index.php" class="<?= $page === 'beranda' ? 'aktif' : ''; ?>"><?= ikon_dashboard('beranda'); ?><span>Beranda</span></a></li>
        <li><a href="pg_index.php?page=kas" class="<?= $page === 'kas' ? 'aktif' : ''; ?>"><?= ikon_dashboard('kas'); ?><span>Laporan Kas</span></a></li>
        <li><a href="pg_index.php?page=absensi" class="<?= $page === 'absensi' ? 'aktif' : ''; ?>"><?= ikon_dashboard('absensi'); ?><span>Absensi</span></a></li>
        <li><a href="pg_index.php?page=pinjam" class="<?= $page === 'pinjam' ? 'aktif' : ''; ?>"><?= ikon_dashboard('peminjaman'); ?><span>Pinjam Barang</span></a></li>
        <li><a href="pg_index.php?page=surat" class="<?= $page === 'surat' ? 'aktif' : ''; ?>"><?= ikon_dashboard('surat'); ?><span>Pengajuan Surat</span></a></li>
        <?php if (!empty($_SESSION['is_psdm'])): ?>
            <li><a href="pg_index.php?page=inventaris" class="<?= in_array($page, ['inventaris', 'tambahinventaris', 'ubahinventaris', 'hapusinventaris'], true) ? 'aktif' : ''; ?>"><?= ikon_dashboard('inventaris'); ?><span>Inventaris</span></a></li>
            <li><a href="pg_index.php?page=suara" class="<?= $page === 'suara' ? 'aktif' : ''; ?>"><?= ikon_dashboard('suara'); ?><span>Suara Mahasiswa</span></a></li>
        <?php endif; ?>
        <li class="ad-menu-pisah"><a href="../index.php" target="_blank" rel="noopener"><?= ikon_dashboard('website'); ?><span>Lihat Website</span></a></li>
        <li><a href="../logout.php"><?= ikon_dashboard('keluar'); ?><span>Keluar</span></a></li>
    </ul>
</nav>

<nav class="ad-bottomnav" aria-label="Navigasi cepat">
    <a href="pg_index.php" class="<?= $page === 'beranda' ? 'aktif' : ''; ?>"><?= ikon_dashboard('beranda'); ?><span>Beranda</span></a>
    <a href="pg_index.php?page=kas" class="<?= $page === 'kas' ? 'aktif' : ''; ?>"><?= ikon_dashboard('kas'); ?><span>Kas</span></a>
    <a href="pg_index.php?page=pinjam" class="<?= $page === 'pinjam' ? 'aktif' : ''; ?>"><?= ikon_dashboard('peminjaman'); ?><span>Pinjam</span></a>
    <a href="pg_index.php?page=surat" class="<?= $page === 'surat' ? 'aktif' : ''; ?>"><?= ikon_dashboard('surat'); ?><span>Surat</span></a>
    <button type="button" id="adBottomMenu" aria-label="Buka semua menu"><?= ikon_dashboard('menu'); ?><span>Menu</span></button>
</nav>

<section class="ad-konten">
    <?php tampil_flash(); ?>

