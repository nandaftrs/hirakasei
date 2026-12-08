<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
require_once '../../functions/quiz_rules.php';

requireAdmin();

$quiz_id = $_GET['quiz_id'] ?? 0;

if (!$quiz_id) {
    header("Location: ../quizzes/index.php");
    exit;
}

// Fetch quiz info
$stmt = $db->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    header("Location: ../quizzes/index.php");
    exit;
}

// Fetch existing questions
$stmtQ = $db->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY created_at ASC, id ASC");
$stmtQ->execute([$quiz_id]);
$questions = $stmtQ->fetchAll();

$page_title = 'Kelola Soal: ' . htmlspecialchars($quiz['title']);
include '../../includes/header.php';
?>

<div class="space-y-6 max-w-5xl mx-auto">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Kelola Soal Kuis</h2>
        <a href="../quizzes/index.php" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition">
            Selesai & Kembali
        </a>
    </div>

    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 p-4 rounded-xl flex items-center justify-between">
        <div>
            <h3 class="font-bold text-blue-800 dark:text-blue-300"><?= htmlspecialchars($quiz['title']) ?></h3>
            <p class="text-sm text-blue-600 dark:text-blue-400">Total: <?= count($questions) ?> Soal</p>
        </div>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded" role="alert"><?= h52Escape($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= h52Escape($_SESSION['success']) ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Form Tambah Soal -->
        <div class="lg:col-span-1">
            <div class="glass p-6 rounded-2xl sticky top-24">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Tambah Soal Baru</h3>
                <form action="store.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= h52Escape(hirakaseiCsrfToken()) ?>">
                    <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Tipe Soal</label>
                        <select name="type" id="question_type" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="multiple_choice">Pilihan Ganda</option>
                            <option value="drag_drop">Drag & Drop</option>
                        </select>
                    </div>

            <div id="question_mode_container" class="hidden">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Variasi Drag-and-Drop</label>
                        <select name="drag_drop_mode" id="drag_drop_mode" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                            <option value="matching">Matching — Cocokkan Pasangan (a|a)</option>
                            <option value="ordering">Susun Kalimat — Urutkan Kata</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Pertanyaan / Instruksi</label>
                        <textarea name="question_text" rows="5" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Misal: Cocokkan romaji berikut dengan hurufnya!"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Gambar Soal (Opsional)</label>
                        <input type="file" name="question_image" accept="image/*" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 text-sm">
                        <p class="text-xs text-gray-500 mt-1">Hanya file gambar (JPG, PNG, GIF). Maks. 2MB.</p>
                    </div>

                    <!-- Input Fields -->
                    <div id="options_container" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 opt-label">Opsi A</label>
                            <input type="text" name="option_a" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 opt-input" placeholder="">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 opt-label">Opsi B</label>
                            <input type="text" name="option_b" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 opt-input" placeholder="">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 opt-label">Opsi C</label>
                            <input type="text" name="option_c" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 opt-input" placeholder="">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1 opt-label">Opsi D</label>
                            <input type="text" name="option_d" required class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400 opt-input" placeholder="">
                        </div>
                    </div>

                    <div id="ordering_container" class="hidden bg-purple-50/70 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-xl p-4 space-y-2">
                <label for="ordering_text" class="block text-sm font-semibold text-purple-700 dark:text-purple-200">Potongan kata dalam urutan yang benar</label>
                <textarea name="ordering_text" id="ordering_text" rows="7" class="w-full px-3 py-2 rounded-lg border border-purple-200 dark:border-purple-700 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-sakura-400" placeholder="わたし&#10;は&#10;がくせい&#10;です"></textarea>
                <p class="text-xs text-gray-600 dark:text-gray-300">Satu kata/frasa per baris, 2–12 potongan. Urutkan sesuai kalimat yang BENAR. Sistem akan mengacaknya saat kuis ditampilkan. Contoh: わたし / は / がくせい / です</p>
            </div>

            <div id="correct_answer_container">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Jawaban Benar</label>
                        <select name="correct_answer" id="correct_answer" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-400">
                            <option value="a">A</option>
                            <option value="b">B</option>
                            <option value="c">C</option>
                            <option value="d">D</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Penjelasan (Opsional)</label>
                        <textarea name="explanation" rows="4" class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Penjelasan jawaban benar..."></textarea>
                    </div>

                    <button type="submit" class="w-full py-2 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-lg transition">
                        Tambah Soal
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Soal -->
        <div class="lg:col-span-2 space-y-4">
            <?php foreach($questions as $index => $q): ?>
                <div class="glass p-5 rounded-2xl relative border-l-4 <?= $q['type'] === 'drag_drop' ? 'border-l-purple-400' : 'border-l-blue-400' ?>">
                    <div class="absolute top-4 right-4 flex gap-2">
                        <a href="edit.php?id=<?= $q['id'] ?>&quiz_id=<?= $quiz_id ?>" class="text-blue-400 hover:text-blue-600 transition" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="delete.php" method="POST" class="inline" onsubmit="return confirm('Hapus soal ini?');">
                            <input type="hidden" name="csrf_token" value="<?= h52Escape(hirakaseiCsrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
                            <input type="hidden" name="quiz_id" value="<?= (int)$quiz_id ?>">
                            <button type="submit" class="text-red-400 hover:text-red-600 transition" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                    
                    <div class="flex items-start mb-3 mt-1">
                        <span class="w-8 h-8 rounded-full <?= $q['type'] === 'drag_drop' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' ?> flex items-center justify-center font-bold mr-3 flex-shrink-0"><?= $index + 1 ?></span>
                        <div>
                            <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded <?= $q['type'] === 'drag_drop' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' ?> mb-1 inline-block"><?= $q['type'] === 'drag_drop' ? (hirakaseiQuizDragMode($q)==='ordering' ? 'Susun Kalimat' : 'Matching') : 'Pilihan Ganda' ?></span>
                            <p class="font-bold text-gray-800 dark:text-white mt-1"><?= nl2br(htmlspecialchars($q['question_text'])) ?></p>
                            <?php if(!empty($q['image_path'])): ?>
                                <img src="../../assets/images/questions/<?= htmlspecialchars($q['image_path']) ?>" alt="Gambar Soal" class="w-24 h-24 object-cover mt-2 rounded-lg border border-gray-200">
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if($q['type'] === 'multiple_choice'): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 ml-11">
                            <div class="p-2 rounded border <?= $q['correct_answer'] === 'a' ? 'bg-green-50 border-green-300 dark:bg-green-900/30 font-bold text-green-700 dark:text-green-300' : 'border-gray-100 dark:border-gray-700 text-gray-600 dark:text-gray-400' ?>">
                                A. <?= htmlspecialchars($q['option_a']) ?>
                                <?php if($q['correct_answer'] === 'a') echo '<i class="fas fa-check float-right mt-1"></i>'; ?>
                            </div>
                            <div class="p-2 rounded border <?= $q['correct_answer'] === 'b' ? 'bg-green-50 border-green-300 dark:bg-green-900/30 font-bold text-green-700 dark:text-green-300' : 'border-gray-100 dark:border-gray-700 text-gray-600 dark:text-gray-400' ?>">
                                B. <?= htmlspecialchars($q['option_b']) ?>
                                <?php if($q['correct_answer'] === 'b') echo '<i class="fas fa-check float-right mt-1"></i>'; ?>
                            </div>
                            <div class="p-2 rounded border <?= $q['correct_answer'] === 'c' ? 'bg-green-50 border-green-300 dark:bg-green-900/30 font-bold text-green-700 dark:text-green-300' : 'border-gray-100 dark:border-gray-700 text-gray-600 dark:text-gray-400' ?>">
                                C. <?= htmlspecialchars($q['option_c']) ?>
                                <?php if($q['correct_answer'] === 'c') echo '<i class="fas fa-check float-right mt-1"></i>'; ?>
                            </div>
                            <div class="p-2 rounded border <?= $q['correct_answer'] === 'd' ? 'bg-green-50 border-green-300 dark:bg-green-900/30 font-bold text-green-700 dark:text-green-300' : 'border-gray-100 dark:border-gray-700 text-gray-600 dark:text-gray-400' ?>">
                                D. <?= htmlspecialchars($q['option_d']) ?>
                                <?php if($q['correct_answer'] === 'd') echo '<i class="fas fa-check float-right mt-1"></i>'; ?>
                            </div>
                        </div>
                    <?php elseif (hirakaseiQuizDragMode($q)==='ordering'): ?>
                        <div class="ml-11 p-3 rounded-xl bg-purple-50/70 dark:bg-purple-900/20 text-sm text-gray-700 dark:text-gray-200">
                            <span class="font-semibold text-purple-600 dark:text-purple-300">Urutan benar:</span>
                            <?= h52Escape(implode(' → ',hirakaseiQuizOrderingTokens($q))) ?>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 ml-11">
                            <div class="p-2 rounded border border-purple-200 dark:border-purple-800 bg-purple-50/50 dark:bg-purple-900/20 text-sm">
                                <b>Pasangan 1:</b> <?= htmlspecialchars($q['option_a']) ?>
                            </div>
                            <div class="p-2 rounded border border-purple-200 dark:border-purple-800 bg-purple-50/50 dark:bg-purple-900/20 text-sm">
                                <b>Pasangan 2:</b> <?= htmlspecialchars($q['option_b']) ?>
                            </div>
                            <div class="p-2 rounded border border-purple-200 dark:border-purple-800 bg-purple-50/50 dark:bg-purple-900/20 text-sm">
                                <b>Pasangan 3:</b> <?= htmlspecialchars($q['option_c']) ?>
                            </div>
                            <div class="p-2 rounded border border-purple-200 dark:border-purple-800 bg-purple-50/50 dark:bg-purple-900/20 text-sm">
                                <b>Pasangan 4:</b> <?= htmlspecialchars($q['option_d']) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php if(empty($questions)): ?>
                <div class="glass p-12 rounded-3xl text-center">
                    <i class="fas fa-clipboard-question text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Belum ada soal untuk kuis ini. Silakan tambah melalui form di samping.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="<?= APP_URL ?>/assets/js/question-variants.js" defer></script>

<?php include '../../includes/footer.php'; ?>
