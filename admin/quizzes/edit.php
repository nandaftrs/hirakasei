<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';

requireAdmin();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    header("Location: index.php");
    exit;
}

$availableMaterials=$db->query('SELECT id,title,chapter_number FROM materials ORDER BY (chapter_number IS NULL),chapter_number ASC,title ASC')->fetchAll(PDO::FETCH_ASSOC);
$page_title = 'Edit Kuis';
include '../../includes/header.php';

// Format datetime for input
$deadline_val = '';
if($quiz['deadline']) {
    $deadline_val = date('Y-m-d\TH:i', strtotime($quiz['deadline']));
}
?>

<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Kuis</h2>
        <a href="index.php" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition">
            Kembali
        </a>
    </div>

    <div class="glass p-6 md:p-8 rounded-3xl shadow-sm">
        <form action="update.php" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= h52Escape(hirakaseiCsrfToken()) ?>">
            <input type="hidden" name="id" value="<?= $quiz['id'] ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Judul Kuis</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($quiz['title']) ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-lg font-bold">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kategori</label>
                    <select name="category" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="general" <?= $quiz['category'] == 'general' ? 'selected' : '' ?>>General (Campuran)</option>
                        <option value="hiragana" <?= $quiz['category'] == 'hiragana' ? 'selected' : '' ?>>Hiragana</option>
                        <option value="katakana" <?= $quiz['category'] == 'katakana' ? 'selected' : '' ?>>Katakana</option>
                        <option value="kanji" <?= $quiz['category'] == 'kanji' ? 'selected' : '' ?>>Kanji</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Batas Waktu (Deadline)</label>
                    <input type="datetime-local" name="deadline" value="<?= $deadline_val ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">XP Reward (Poin)</label>
                    <input type="number" name="xp_reward" value="<?= $quiz['xp_reward'] ?>" min="10" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Passing Score (%)</label>
                    <input type="number" name="passing_score" value="<?= $quiz['passing_score'] ?>" min="1" max="100" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
            </div>


            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Terhubung dengan Materi (Opsional)</label>
                <select name="material_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    <option value="">— Kuis Umum / Tidak terkait materi tertentu —</option>
                    <?php foreach ($availableMaterials as $m): ?>
                    <option value="<?= (int)$m['id'] ?>" <?= (int)($quiz['material_id']??0)===(int)$m['id'] ? 'selected' : '' ?>><?= h52Escape((($m['chapter_number']??null) ? 'Bab '.str_pad((string)$m['chapter_number'],2,'0',STR_PAD_LEFT).' — ' : '').$m['title']) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-500 mt-1">Pilih materi Bab 01 agar kuis langsung muncul pada halaman materi tersebut.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Deskripsi Kuis</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white"><?= htmlspecialchars($quiz['description']) ?></textarea>
            </div>

            <button type="submit" class="w-full py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-blue-300/30">
                Update Kuis
            </button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
