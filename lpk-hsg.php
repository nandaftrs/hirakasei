<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/public-pages.php';
// publicPageStart('Informasi LPK HSG Cirebon', 'lpk');
?>
<section class="relative overflow-hidden pb-12" aria-labelledby="lpk-title">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-lavender-100 text-lavender-500 font-bold text-sm mb-6"><i class="fas fa-school" aria-hidden="true"></i> Informasi Lembaga</span>
        <!-- <h1 id="lpk-title" class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Mengenal <span class="text-transparent bg-clip-text sakura-gradient">LPK HSG Cirebon</span></h1> -->
        <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto">Informasi mengenai lembaga yang menjadi salah satu sumber kebutuhan pembelajaran bahasa Jepang dalam penelitian pengembangan Hirakasei.</p>
    </div>
    <div class="absolute top-0 right-0 -z-10 w-72 h-72 rounded-full bg-gradient-to-br from-sakura-200/40 to-lavender-100/40 blur-3xl"></div>
</section>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" aria-labelledby="hubungan-title">
    <div class="grid md:grid-cols-2 gap-8">
        <article class="glass p-8 md:p-10 rounded-3xl shadow-sm hover:shadow-xl transition">
            <div class="w-16 h-16 rounded-2xl bg-sakura-100 text-sakura-500 flex items-center justify-center text-2xl mb-6"><i class="fas fa-handshake" aria-hidden="true"></i></div>
            <h2 id="hubungan-title" class="text-2xl font-bold text-gray-900 mb-4">Keterkaitan dengan Hirakasei</h2>
            <!-- <p class="text-gray-600 leading-8">Pengalaman pengajar di LPK HSG Cirebon menjadi salah satu masukan dalam identifikasi kebutuhan pembelajaran bahasa Jepang tingkat pemula. Hirakasei dikembangkan sebagai media pendukung pembelajaran mandiri dan tetap dapat digunakan oleh pembelajar umum.</p> -->
        </article>
        <article class="glass p-8 md:p-10 rounded-3xl shadow-sm hover:shadow-xl transition">
            <div class="w-16 h-16 rounded-2xl bg-lavender-100 text-lavender-500 flex items-center justify-center text-2xl mb-6"><i class="fas fa-book-reader" aria-hidden="true"></i></div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Pembelajaran Bahasa Jepang</h2>
            <!-- <p class="text-gray-600 leading-8">Hirakasei menyediakan materi bahasa Jepang dasar, flashcard, latihan, kuis, dan pencapaian belajar. Pengunjung tidak harus menjadi peserta LPK HSG Cirebon untuk mengakses pratinjau materi publik.</p> -->
        </article>
    </div>
</section>
<section class="py-16 bg-white/50 backdrop-blur-sm border-y border-white/50 mt-8" aria-labelledby="info-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 id="info-title" class="text-3xl font-bold text-gray-900 mb-4">Informasi Resmi Lembaga</h2>
            <div class="w-24 h-1 sakura-gradient rounded-full mx-auto"></div>
            <p class="text-gray-600 mt-5 max-w-3xl mx-auto">Profil, program, alamat, logo, serta kontak resmi akan ditampilkan setelah informasinya diverifikasi dan memperoleh izin publikasi dari pihak lembaga.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ([['fa-building','Profil Lembaga'],['fa-graduation-cap','Program Pembelajaran'],['fa-location-dot','Alamat dan Lokasi'],['fa-address-book','Kontak Resmi']] as [$icon,$label]): ?>
            <div class="glass rounded-3xl p-7 shadow-sm">
                <div class="w-14 h-14 bg-sakura-100 text-sakura-500 rounded-2xl flex items-center justify-center text-xl mb-5"><i class="fas <?= publicEscape($icon) ?>" aria-hidden="true"></i></div>
                <h3 class="font-bold text-gray-900 mb-2"><?= publicEscape($label) ?></h3>
                <p class="text-gray-500 text-sm">Menunggu informasi terverifikasi.</p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="sakura-gradient rounded-3xl p-8 md:p-12 text-white flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-xl shadow-pink-300/20">
        <div>
            <h2 class="text-2xl md:text-3xl font-extrabold mb-3">Mulai Belajar Bahasa Jepang</h2>
            <p class="text-white/90 max-w-2xl">Jelajahi materi pengenalan yang dapat diakses tanpa login dan lanjutkan pembelajaran melalui akun Hirakasei.</p>
        </div>
        <a href="<?= publicEscape(APP_URL) ?>/materi.php" class="shrink-0 px-7 py-3 bg-white text-sakura-500 text-center rounded-full font-bold hover:bg-sakura-100 transition">Jelajahi Materi <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i></a>
    </div>
</section>
<?php publicPageEnd(); ?>
