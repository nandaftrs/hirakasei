<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM vocabularies WHERE id = ?");
$stmt->execute([$id]);
$vocab = $stmt->fetch();

if (!$vocab) {
    header("Location: index.php");
    exit;
}

$page_title = 'Edit Kosakata';
include '../../includes/header.php';
?>

<div class="space-y-6 max-w-3xl mx-auto">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Kosakata (Kanji)</h2>
        <a href="index.php" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['error'] ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="glass p-6 md:p-8 rounded-3xl shadow-sm">
        <form action="update.php" method="POST" class="space-y-6">
            <input type="hidden" name="id" value="<?= $vocab['id'] ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kanji</label>
                    <input type="text" name="kanji" value="<?= htmlspecialchars($vocab['kanji']) ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-2xl">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Onyomi</label>
                    <input type="text" name="onyomi" value="<?= htmlspecialchars($vocab['onyomi']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kunyomi</label>
                    <input type="text" name="kunyomi" value="<?= htmlspecialchars($vocab['kunyomi']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Hiragana (Cara Baca Utama)</label>
                    <input type="text" name="hiragana" value="<?= htmlspecialchars($vocab['hiragana']) ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Romaji</label>
                    <input type="text" name="romaji" value="<?= htmlspecialchars($vocab['romaji']) ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Arti (Bahasa Indonesia)</label>
                    <input type="text" name="meaning" value="<?= htmlspecialchars($vocab['meaning']) ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Contoh Kalimat (Opsional)</label>
                <textarea name="example_sentence" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white"><?= htmlspecialchars($vocab['example_sentence']) ?></textarea>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100 dark:border-gray-700">
                <button type="submit" class="px-8 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30">
                    <i class="fas fa-save mr-2"></i> Perbarui Kosakata
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
