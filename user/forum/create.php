<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

$page_title = 'Buat Diskusi Baru';
include '../../includes/header.php';
?>

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Mulai Diskusi</h2>
        <a href="index.php" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 transition">
            Batal
        </a>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['error'] ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="glass p-8 rounded-3xl">
        <form action="store.php" method="POST" class="space-y-6">
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Judul Topik</label>
                <input type="text" name="title" required minlength="5" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition" placeholder="Contoh: Bagaimana cara membedakan partikel wa dan ga?">
                <p class="text-xs text-gray-500 mt-1">Buat judul yang spesifik agar mudah dipahami.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Isi Pesan</label>
                <textarea name="content" rows="8" required minlength="10" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition" placeholder="Tuliskan pertanyaan atau informasi yang ingin kamu bagikan secara detail..."></textarea>
            </div>

            <div class="flex items-center justify-between pt-4">
                <div class="text-sm text-yellow-600 dark:text-yellow-400 font-bold flex items-center bg-yellow-50 dark:bg-yellow-900/30 px-4 py-2 rounded-lg">
                    <i class="fas fa-star mr-2"></i> +10 XP untuk setiap postingan
                </div>
                <button type="submit" class="px-8 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30">
                    Posting Diskusi
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
