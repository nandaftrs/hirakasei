<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

$page_title = 'Kamus Kanji & Kosakata';
include '../../includes/header.php';

// Fetch all vocabularies
$stmt = $db->query("SELECT * FROM vocabularies ORDER BY created_at ASC");
$vocabularies = $stmt->fetchAll();
?>

<div class="space-y-8 max-w-5xl mx-auto">
    <div class="flex justify-start">
        <a href="<?= APP_URL ?>/user/dashboard.php" class="px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-sakura-50 dark:hover:bg-gray-700 transition shadow-sm border border-gray-100 dark:border-gray-700 font-bold flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Header Card -->
    <div class="glass p-8 rounded-3xl relative overflow-hidden bg-gradient-to-br from-sakura-100 to-white dark:from-sakura-900/40 dark:to-gray-800 shadow-sm border border-sakura-200 dark:border-gray-700">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 text-[200px] font-black text-sakura-200/50 dark:text-sakura-800/30 select-none z-0">
            漢
        </div>
        <div class="relative z-10 flex flex-col md:flex-row gap-8 items-center">
            <div class="w-32 h-32 bg-white dark:bg-gray-800 rounded-full shadow-lg flex items-center justify-center flex-shrink-0 border-4 border-sakura-300">
                <span class="text-6xl font-black text-sakura-500">漢</span>
            </div>
            <div>
                <h1 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">Kanji & Kosakata Dasar (N5)</h1>
                <p class="text-gray-600 dark:text-gray-300 max-w-xl">
                    Kumpulan Kanji dan kosakata dasar level JLPT N5. Pelajari cara baca, arti, dan penggunaannya dalam kalimat.
                </p>
            </div>
        </div>
    </div>

    <!-- Search/Filter Bar -->
    <div class="relative max-w-xl mx-auto">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <i class="fas fa-search text-gray-400"></i>
        </div>
        <input type="text" id="searchInput" placeholder="Cari kanji, romaji, atau arti..." class="w-full pl-12 pr-4 py-4 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-sakura-500 outline-none transition dark:bg-gray-800 dark:text-white">
    </div>

    <!-- Vocabularies Grid -->
    <?php if(empty($vocabularies)): ?>
        <div class="glass p-12 rounded-3xl text-center">
            <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 dark:text-gray-200">Kamus Masih Kosong</h3>
            <p class="text-gray-500 mt-2">Admin belum menambahkan kosakata ke dalam kamus.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="vocabGrid">
            <?php foreach($vocabularies as $v): ?>
                <div class="vocab-card glass p-6 rounded-2xl hover:-translate-y-1 transition duration-300 relative border border-transparent hover:border-sakura-300 shadow-sm flex flex-col h-full">
                    
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <span class="block text-sm font-bold text-sakura-500 vocab-hiragana"><?= htmlspecialchars($v['hiragana']) ?></span>
                            <span class="block text-4xl font-black text-gray-800 dark:text-white mt-1 vocab-kanji"><?= htmlspecialchars($v['kanji']) ?></span>
                        </div>
                        <button onclick="playVocabAudio('<?= htmlspecialchars($v['kanji']) ?>', '<?= htmlspecialchars($v['hiragana']) ?>')" class="w-10 h-10 rounded-full bg-sakura-50 text-sakura-500 flex items-center justify-center hover:bg-sakura-100 transition shadow-sm" title="Dengarkan">
                            <i class="fas fa-volume-up"></i>
                        </button>
                    </div>

                    <div class="flex-grow">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1 vocab-romaji"><?= htmlspecialchars($v['romaji']) ?></p>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 vocab-meaning capitalize"><?= htmlspecialchars($v['meaning']) ?></h3>
                        
                        <div class="grid grid-cols-2 gap-2 mb-4 text-sm border-t border-gray-100 dark:border-gray-700 pt-3">
                            <div>
                                <span class="text-xs text-sakura-400 font-bold uppercase block">Onyomi</span>
                                <span class="text-gray-700 dark:text-gray-300"><?= !empty($v['onyomi']) ? htmlspecialchars($v['onyomi']) : '-' ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-sakura-400 font-bold uppercase block">Kunyomi</span>
                                <span class="text-gray-700 dark:text-gray-300"><?= !empty($v['kunyomi']) ? htmlspecialchars($v['kunyomi']) : '-' ?></span>
                            </div>
                        </div>

                        <?php if(!empty($v['example_sentence'])): ?>
                            <div class="p-3 bg-gray-50 dark:bg-gray-800/50 rounded-xl border border-gray-100 dark:border-gray-700">
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Contoh</p>
                                <p class="text-sm text-gray-700 dark:text-gray-300"><?= htmlspecialchars($v['example_sentence']) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    // Live Search Functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let cards = document.querySelectorAll('.vocab-card');
        
        cards.forEach(card => {
            let kanji = card.querySelector('.vocab-kanji').innerText.toLowerCase();
            let hiragana = card.querySelector('.vocab-hiragana').innerText.toLowerCase();
            let romaji = card.querySelector('.vocab-romaji').innerText.toLowerCase();
            let meaning = card.querySelector('.vocab-meaning').innerText.toLowerCase();
            
            if(kanji.includes(filter) || hiragana.includes(filter) || romaji.includes(filter) || meaning.includes(filter)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });



    // Audio Pronunciation
    function playVocabAudio(kanji, hiragana) {
        const msg = new SpeechSynthesisUtterance();
        // Selalu prioritaskan hiragana agar cara baca khusus (contoh: 1日 -> tsuitachi) tidak salah dilafalkan
        msg.text = hiragana ? hiragana : kanji;
        msg.lang = 'ja-JP';
        msg.rate = 0.8;
        
        const voices = window.speechSynthesis.getVoices();
        const jaVoice = voices.find(v => v.lang === 'ja-JP' || v.lang.includes('ja'));
        if (jaVoice) {
            msg.voice = jaVoice;
        }
        
        window.speechSynthesis.speak(msg);
    }
</script>

<?php include '../../includes/footer.php'; ?>
