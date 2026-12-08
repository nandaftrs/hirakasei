<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
require_once '../../functions/quiz_rules.php';

requireAdmin();

$id = $_GET['id'] ?? 0;
$quiz_id = $_GET['quiz_id'] ?? 0;

if (!$id || !$quiz_id) {
    header("Location: ../quizzes/index.php");
    exit;
}

$stmt = $db->prepare("SELECT * FROM questions WHERE id = ? AND quiz_id = ?");
$stmt->execute([$id, $quiz_id]);
$question = $stmt->fetch();

if (!$question) {
    header("Location: create.php?quiz_id=" . $quiz_id);
    exit;
}

$orderingText = implode("\n", hirakaseiQuizOrderingTokens($question));
$page_title = 'Edit Soal';
include '../../includes/header.php';
?>

<div class="space-y-6 max-w-3xl mx-auto">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Soal</h2>
        <a href="create.php?quiz_id=<?= $quiz_id ?>" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= h52Escape($_SESSION['error']) ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="glass p-6 rounded-2xl">
        <form action="update.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= h52Escape(hirakaseiCsrfToken()) ?>">
            <input type="hidden" name="id" value="<?= $question['id'] ?>">
            <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Tipe Soal</label>
                <select name="type" id="question_type" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="multiple_choice" <?= $question['type'] === 'multiple_choice' ? 'selected' : '' ?>>Pilihan Ganda</option>
                    <option value="drag_drop" <?= $question['type'] === 'drag_drop' ? 'selected' : '' ?>>Drag & Drop</option>
                </select>
            </div>

            <div id="question_mode_container" class="hidden">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Variasi Drag-and-Drop</label>
                <select name="drag_drop_mode" id="drag_drop_mode" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    <option value="matching" <?= hirakaseiQuizDragMode($question) === 'matching' ? 'selected' : '' ?>>Matching — Cocokkan Pasangan (a|a)</option>
                    <option value="ordering" <?= hirakaseiQuizDragMode($question) === 'ordering' ? 'selected' : '' ?>>Susun Kalimat — Urutkan Kata</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Pertanyaan / Instruksi</label>
                <textarea name="question_text" rows="5" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400"><?= h52Escape($question['question_text']) ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Gambar Soal (Opsional)</label>
                <?php if(!empty($question['image_path'])): ?>
                    <div class="mb-3">
                        <img src="<?= APP_URL ?>/assets/images/questions/<?= htmlspecialchars($question['image_path']) ?>" alt="Gambar Saat Ini" class="w-32 h-32 object-cover rounded-lg border border-gray-200 dark:border-gray-700">
                        <label class="inline-flex items-center mt-2 text-sm text-red-500 cursor-pointer hover:text-red-600">
                            <input type="checkbox" name="remove_image" value="1" class="mr-2 rounded text-red-500 focus:ring-red-400"> Hapus gambar saat ini
                        </label>
                    </div>
                <?php endif; ?>
                <input type="file" name="question_image" accept="image/*" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 text-sm">
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
            </div>

            <!-- Input Fields -->
            <div id="options_container" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 opt-label">Opsi A</label>
                    <input type="text" name="option_a" value="<?= htmlspecialchars($question['option_a']) ?>" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 opt-input">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 opt-label">Opsi B</label>
                    <input type="text" name="option_b" value="<?= htmlspecialchars($question['option_b']) ?>" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 opt-input">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 opt-label">Opsi C</label>
                    <input type="text" name="option_c" value="<?= htmlspecialchars($question['option_c']) ?>" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 opt-input">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 opt-label">Opsi D</label>
                    <input type="text" name="option_d" value="<?= htmlspecialchars($question['option_d']) ?>" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 opt-input">
                </div>
            </div>

            <div id="ordering_container" class="hidden bg-purple-50/70 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-xl p-4 space-y-2">
                <label for="ordering_text" class="block text-sm font-semibold text-purple-700 dark:text-purple-200">Potongan kata dalam urutan yang benar</label>
                <textarea name="ordering_text" id="ordering_text" rows="7" class="w-full px-3 py-2 rounded-lg border border-purple-200 dark:border-purple-700 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-sakura-400" placeholder="わたし&#10;は&#10;がくせい&#10;です"><?= h52Escape($orderingText) ?></textarea>
                <p class="text-xs text-gray-600 dark:text-gray-300">Satu kata/frasa per baris, 2–12 potongan. Urutkan sesuai kalimat yang BENAR. Sistem akan mengacaknya saat kuis ditampilkan. Contoh: わたし / は / がくせい / です</p>
            </div>

            <div id="correct_answer_container">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Jawaban Benar</label>
                <select name="correct_answer" id="correct_answer" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="a" <?= $question['correct_answer'] === 'a' ? 'selected' : '' ?>>A</option>
                    <option value="b" <?= $question['correct_answer'] === 'b' ? 'selected' : '' ?>>B</option>
                    <option value="c" <?= $question['correct_answer'] === 'c' ? 'selected' : '' ?>>C</option>
                    <option value="d" <?= $question['correct_answer'] === 'd' ? 'selected' : '' ?>>D</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Penjelasan (Opsional)</label>
                <textarea name="explanation" rows="4" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400"><?= h52Escape($question['explanation']) ?></textarea>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-lg transition shadow-lg shadow-blue-300/30">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="<?= APP_URL ?>/assets/js/question-variants.js" defer></script>

<?php include '../../includes/footer.php'; ?>
