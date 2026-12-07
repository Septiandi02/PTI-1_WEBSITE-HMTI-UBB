        <nav class="menubar" id="menubar">
            <ul class="menu">
                <li><a href="index.php" class="<?= $page == 'beranda' ? 'aktif' : ''; ?>">Beranda</a></li>

                <li class="punya-sub">
                    <a href="#" class="toggle-sub">Tentang Kami &#9662;</a>
                    <ul class="sub">
                        <li><a href="index.php?page=profil">Profil &amp; Sejarah</a></li>
                        <li><a href="index.php?page=visimisi">Visi &amp; Misi</a></li>
                        <li><a href="index.php?page=struktur">Struktur Organisasi</a></li>
                    </ul>
                </li>

                <li><a href="index.php?page=kegiatan">Kegiatan</a></li>
                <li><a href="index.php?page=galeri">Galeri</a></li>

                <li class="punya-sub">
                    <a href="#" class="toggle-sub">Kontak &#9662;</a>
                    <ul class="sub">
                        <li><a href="index.php?page=kontak">Informasi &amp; Sekretariat</a></li>
                        <li><a href="index.php?page=medpar">Media Partnership &amp; Kerja Sama</a></li>
                        <li><a href="index.php?page=suara">Suara Mahasiswa</a></li>
                    </ul>
                </li>

                <li><a href="index.php?page=pengumuman">Pengumuman</a></li>
                <li><a href="index.php?page=komunitas">Komunitas HMTI</a></li>

                <li class="menu-auth">
                    <?php if (!empty($_SESSION['is_login'])):
                        $tujuan = in_array($_SESSION['role'], ['admin', 'superadmin'], true)
                            ? 'admin/ad_index.php' : 'pengurus/pg_index.php'; ?>
                        <a href="<?= $tujuan; ?>" class="btn-login">Dashboard</a>
                        <a href="logout.php" class="btn-daftar">Keluar</a>
                    <?php else: ?>
                        <a href="index.php?page=login" class="btn-login">Login</a>
                        <a href="index.php?page=daftar" class="btn-daftar">Daftar</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>
    </header>
    <main>