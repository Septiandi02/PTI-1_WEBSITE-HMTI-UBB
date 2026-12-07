<?php
$id_video_mars = 'CHcalu0AX_M'; // ID video Mars HMTI
?>
<div class="halaman">
    <h1>Profil &amp; Sejarah</h1>
    <p class="sub-halaman">Mengenal lebih dekat HMTI &mdash; profil, sejarah, dan filosofi di balik logo.</p>

    <section class="kartu-besar">
        <h2>Profil</h2>
        <p>Himpunan Mahasiswa Teknologi Informasi (HMTI) adalah organisasi kemahasiswaan
           di lingkungan Program Studi Teknologi Informasi Universitas Bangka Belitung
           yang menjadi wadah pengembangan minat, bakat, dan potensi mahasiswa.</p>
    </section>

    <section class="kartu-besar">
        <h2>Sejarah</h2>
        <p>HMTI dibentuk atas inisiatif mahasiswa Program Studi Teknologi Informasi
           sebagai wadah aspirasi dan kolaborasi. Dari masa ke masa, HMTI terus
           berkembang melalui berbagai kegiatan akademik dan non-akademik.</p>
    </section>

    <section class="kartu-besar logo-filosofi">
        <h2>Logo dan Filosofi</h2>
        <img src="gambar/logo-hmti.webp" alt="Logo HMTI" width="160" height="160">
        <div class="filosofi-isi">
            <h3>Bentuk bulat</h3>
            <p>Melambangkan sifat melindungi, konsentrasi, dan fokus tinggi dalam mengembangkan
               teknologi yang efisien. HMTI akan terus ada seiring waktu sebagai wadah mahasiswa TI,
               serta melindungi mahasiswa agar dapat memperoleh hak dan menjalankan kewajiban tanpa
               paksaan atau tekanan dari pihak mana pun.</p>

            <h3>Gambar</h3>
            <ul>
                <li><strong>Sepasang pilar pena (logo UBB):</strong> anggota laki-laki dan perempuan
                    memiliki kesetaraan dalam hak dan kewajiban berorganisasi.</li>
                <li><strong>Lima strip:</strong> pengetahuan, regenerasi, dan progres kerja nyata.
                    Anggota terus mengembangkan pengetahuan teknologi, berprestasi lewat kerja nyata,
                    dan semangat ini diwariskan antargenerasi.</li>
                <li><strong>Otak dan komputer yang setengah menyatu:</strong> kecerdasan teknologi
                    tidak terlepas dari kecerdasan manusia sebagai penciptanya, dan keduanya akan
                    selalu berdampingan.</li>
                <li><strong>Lingkaran di layar komputer:</strong> kemajuan teknologi yang pesat dan
                    mendunia.</li>
                <li><strong>Enam garis yang terhubung ke komputer:</strong> persatuan, integritas,
                    ikatan kuat, dan arah yang jelas dalam mengembangkan teknologi serta menjalin
                    hubungan baik demi memajukan HMTI. Juga melambangkan harapan akan kelancaran dan
                    kemudahan bagi mahasiswa TI dalam menempuh pendidikan dan meraih prestasi.</li>
            </ul>

            <h3>Warna</h3>
            <ul>
                <li><strong>Emas:</strong> kemegahan, kejayaan, dan keagungan. Mahasiswa TI menjunjung
                    tinggi martabat dengan budi pekerti luhur.</li>
                <li><strong>Abu-abu:</strong> keseriusan, tanggung jawab, dan kemandirian, dengan kesan
                    nyaman dan menenangkan. Mahasiswa TI diharapkan serius mengemban tanggung jawab
                    sehingga terbentuk sifat mandiri.</li>
                <li><strong>Silver:</strong> canggih, harmonis, terhormat. Mahasiswa TI unggul dalam
                    perkembangan teknologi, memiliki keharmonisan mental, fisik, dan emosional, serta
                    mampu menghormati orang lain.</li>
                <li><strong>Hitam:</strong> kekuatan dalam menyeimbangkan hak dan kewajiban.</li>
            </ul>
        </div>
    </section>

    <section class="kartu-besar">
        <h2>Mars HMTI</h2>
        <?php if ($id_video_mars != ''): ?>
            <div class="video-wrap">
                <iframe src="https://www.youtube-nocookie.com/embed/<?= htmlspecialchars($id_video_mars, ENT_QUOTES, 'UTF-8'); ?>?rel=0"
                        title="Mars HMTI" allowfullscreen loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe> 
            </div>
        <?php else: ?>
            <p class="kosong">Video Mars HMTI akan segera ditampilkan.</p>
        <?php endif; ?>
    </section>
</div>