<?php
$visi = 'Mewujudkan HMTI sebagai wadah mahasiswa yang aktif, adaptif, dan inklusif
         dengan menjunjung tinggi nilai kekeluargaan, solidaritas, dan profesionalisme.';

$misi = [
    'Menjadi wadah bagi mahasiswa dalam mengembangkan minat, bakat, dan potensi di bidang akademik maupun non-akademik.',
    'Meningkatkan komunikasi dan koordinasi, baik internal maupun eksternal, guna menyelaraskan kegiatan kemahasiswaan.',
    'Mempererat hubungan kekeluargaan dan kolaborasi di antara seluruh elemen Program Studi Teknologi Informasi.',
    'Menumbuhkan etos kerja yang profesional, bertanggung jawab, dan adaptif.',
];

$ada_foto_ketua = file_exists('gambar/ketua.jpg');
?>
<div class="halaman halaman-visimisi">
    <p class="label-kecil">Tentang Kami</p>
    <h1>Visi &amp; Misi</h1>
    <p class="sub-halaman">Arah gerak dan komitmen Himpunan Mahasiswa Teknologi Informasi Universitas Bangka Belitung.</p>

    <div class="visimisi <?= $ada_foto_ketua ? 'dengan-foto' : ''; ?>">
        <?php if ($ada_foto_ketua): ?>
            <figure class="kartu-ketua">
                <img class="foto-ketua" src="gambar/ketua.jpg" alt="Ketua HMTI">
                <figcaption>
                    <span class="label-kecil">Ketua Himpunan</span>
                    <strong>Kabinet Nawasena</strong>
                </figcaption>
            </figure>
        <?php endif; ?>

        <div class="visimisi-kartu">
            <section class="kartu-besar kartu-visi">
                <h2>Visi</h2>
                <p class="teks-visi"><?= e($visi); ?></p>
            </section>

            <section class="kartu-besar kartu-misi">
                <h2>Misi</h2>
                <ol class="misi-list">
                    <?php foreach ($misi as $m): ?>
                        <li><?= e($m); ?></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        </div>
    </div>
</div>