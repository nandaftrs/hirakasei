<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/public-pages.php';
$publicMaterials = [];
$catalogError = false;
try {
    $stmt = $db->query("SELECT m.title, m.slug, m.type, m.content, c.name AS category_name
        FROM materials m INNER JOIN categories c ON m.category_id = c.id
        WHERE m.public_preview = 1 ORDER BY c.name ASC, m.title ASC");
    $publicMaterials = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Public material catalog query failed: ' . $e->getCode());
    $catalogError = true;
}
publicPageStart('Materi Bahasa Jepang Gratis', 'materi');
?>
<section class="relative overflow-hidden mb-16" aria-labelledby="intro-title">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sakura-100 text-sakura-500 font-bold text-sm mb-6"><i class="fas fa-book-open" aria-hidden="true"></i> Materi Publik</span>
        <h1 id="intro-title" class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-6">Belajar Bahasa Jepang <span class="text-transparent bg-clip-text sakura-gradient">Mulai dari Dasarnya</span></h1>
        <p class="text-lg md:text-xl leading-relaxed text-gray-600 max-w-3xl mx-auto">Coba materi pengenalan dan pelajaran yang dibuka untuk umum. Tidak perlu login untuk membaca; buat akun untuk menyimpan progres, mengerjakan kuis lengkap, dan mendapatkan XP.</p>
        <div class="flex flex-wrap gap-4 justify-center mt-8">
            <a href="#katalog" class="px-7 py-3 rounded-full sakura-gradient text-white font-bold shadow-lg shadow-pink-300/40 hover:shadow-xl transition">Jelajahi Materi <i class="fas fa-arrow-down ml-2" aria-hidden="true"></i></a>
            <a href="<?= publicEscape(APP_URL) ?>/auth/register.php" class="px-7 py-3 rounded-full bg-white text-sakura-500 border-2 border-sakura-300 font-bold hover:bg-sakura-50 transition">Daftar Gratis</a>
        </div>
    </div>
    <div class="absolute top-8 right-0 -z-10 w-72 h-72 rounded-full bg-gradient-to-br from-sakura-200/40 to-lavender-100/40 blur-3xl"></div>
</section>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20" aria-labelledby="demo-title">
    <div class="text-center mb-10">
        <h2 id="demo-title" class="text-3xl font-bold text-gray-900 mb-4">Kenali Vokal Hiragana</h2>
        <div class="w-24 h-1 sakura-gradient mx-auto rounded-full"></div>
        <p class="mt-5 text-gray-600 max-w-3xl mx-auto">Contoh latihan pengenalan lima karakter Hiragana dasar. Latihan ini hanya demonstrasi dan tidak menyimpan nilai atau XP.</p>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 md:gap-6">
        <?php foreach ([['あ','a'],['い','i'],['う','u'],['え','e'],['お','o']] as [$character,$reading]): ?>
            <div class="glass p-5 md:p-7 rounded-3xl text-center shadow-sm hover:-translate-y-1 hover:shadow-xl transition">
                <div class="text-5xl font-bold text-gray-900" lang="ja"><?= publicEscape($character) ?></div>
                <p class="font-extrabold text-sakura-500 mt-4 text-xl"><?= publicEscape($reading) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="glass p-6 md:p-8 rounded-3xl shadow-sm mt-8 max-w-3xl mx-auto">
        <div class="w-12 h-12 rounded-2xl bg-lavender-100 text-lavender-500 flex items-center justify-center text-xl mb-4"><i class="fas fa-pen-to-square" aria-hidden="true"></i></div>
        <h3 class="text-xl font-extrabold mb-3">Coba latihan singkat</h3>
        <p class="text-gray-600 mb-5">Huruf manakah yang dibaca <strong>i</strong>?</p>
        <div class="flex gap-3 flex-wrap" id="demo-options" role="group" aria-label="Pilihan latihan Hiragana">
            <button type="button" data-correct="0" class="demo-option border-2 border-sakura-200 rounded-2xl bg-white hover:bg-sakura-100 text-2xl font-bold px-7 py-3 transition" lang="ja">あ</button>
            <button type="button" data-correct="1" class="demo-option border-2 border-sakura-200 rounded-2xl bg-white hover:bg-sakura-100 text-2xl font-bold px-7 py-3 transition" lang="ja">い</button>
            <button type="button" data-correct="0" class="demo-option border-2 border-sakura-200 rounded-2xl bg-white hover:bg-sakura-100 text-2xl font-bold px-7 py-3 transition" lang="ja">え</button>
        </div>
        <p class="mt-4 text-sm font-semibold min-h-[1.5rem]" id="demo-feedback" role="status" aria-live="polite"></p>
    </div>
</section>
<section id="katalog" class="bg-white/50 backdrop-blur-sm py-16 border-y border-white/50" aria-labelledby="katalog-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 id="katalog-title" class="text-3xl font-bold text-gray-900 mb-4">Katalog Materi untuk Umum</h2>
            <div class="w-24 h-1 sakura-gradient mx-auto rounded-full"></div>
        </div>
        <?php if ($catalogError): ?>
            <div class="glass rounded-3xl p-8 text-center text-gray-700" role="status">Katalog belum dapat dimuat. Periksa konfigurasi dan migrasi database pada lingkungan pengembangan. Contoh latihan di atas tetap dapat dicoba.</div>
        <?php elseif (!$publicMaterials): ?>
            <div class="glass rounded-3xl p-8 text-center max-w-3xl mx-auto text-gray-600">Belum ada pelajaran yang dibuka untuk umum. Administrator dapat memilih materi yang sesuai melalui menu Kelola Materi.</div>
        <?php else: ?>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($publicMaterials as $material): ?>
                    <article class="glass p-7 rounded-3xl shadow-sm hover:-translate-y-1 hover:shadow-xl transition duration-300 flex flex-col">
                        <div class="w-14 h-14 rounded-2xl bg-sakura-100 text-sakura-500 flex items-center justify-center text-2xl mb-5"><i class="fas fa-book" aria-hidden="true"></i></div>
                        <p class="font-extrabold text-xs uppercase tracking-wide text-sakura-500 mb-2"><?= publicEscape($material['category_name']) ?></p>
                        <h3 class="text-xl font-bold text-gray-800 mb-3"><?= publicEscape($material['title']) ?></h3>
                        <p class="text-gray-600 leading-relaxed text-sm flex-1 mb-6"><?= publicEscape(publicExcerpt($material['content'], 150)) ?></p>
                        <a href="<?= publicEscape(APP_URL) ?>/materi-detail.php?slug=<?= rawurlencode($material['slug']) ?>" class="font-bold text-sakura-500 hover:text-lavender-500 transition">Baca Materi <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<script>
document.querySelectorAll('.demo-option').forEach(function(button) {
    button.addEventListener('click', function() {
        const correct = button.dataset.correct === '1';
        const feedback = document.getElementById('demo-feedback');
        feedback.textContent = correct ? 'Benar! Karakter い dibaca i.' : 'Belum tepat. Coba lagi, huruf い dibaca i.';
        feedback.className = 'mt-4 text-sm font-semibold min-h-[1.5rem] ' + (correct ? 'text-green-700' : 'text-amber-700');
    });
});
</script>
<?php publicPageEnd(); ?>
