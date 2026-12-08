<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';

requireLogin();

$slug = $_GET['slug'] ?? '';
if (!is_string($slug) || !preg_match('/^[a-zA-Z0-9-]{1,255}$/D', $slug)) {
    header("Location: ../dashboard.php");
    exit;
}

// Fetch material
$stmt = $db->prepare("SELECT m.*, c.name as category_name FROM materials m JOIN categories c ON m.category_id = c.id WHERE m.slug = ?");
$stmt->execute([$slug]);
$material = $stmt->fetch();

if (!$material) {
    header("Location: ../dashboard.php");
    exit;
}

// Check progress
$stmtProgress = $db->prepare("SELECT * FROM user_progress WHERE user_id = ? AND material_id = ?");
$stmtProgress->execute([$_SESSION['user_id'], $material['id']]);
$progress = $stmtProgress->fetch();

if (!$progress) {
    // UNIQUE(user_id,material_id) protects against simultaneous first visits.
    $insertProgress = $db->prepare("INSERT IGNORE INTO user_progress (user_id, material_id, status) VALUES (?, ?, 'started')");
    $insertProgress->execute([$_SESSION['user_id'], $material['id']]);
    $stmtProgress->execute([$_SESSION['user_id'], $material['id']]);
    $progress = $stmtProgress->fetch();
}

// Prioritaskan latihan yang ditautkan admin ke materi tertentu (Tahap 5.2).
// Materi lama tetap memakai fallback kategori, bukan dipindah otomatis.
$learningCategory=in_array($material['type'],['hiragana','katakana','kanji'],true)?$material['type']:'general';
$flashStmt=$db->prepare('SELECT COUNT(*) FROM flashcards WHERE material_id=?');
$flashStmt->execute([(int)$material['id']]);
$hasSpecificFlashcards=(int)$flashStmt->fetchColumn()>0;
$hasFlashcards=$hasSpecificFlashcards;
if (!$hasFlashcards && $learningCategory!=='general') {
    $flashStmt=$db->prepare('SELECT COUNT(*) FROM flashcards WHERE category=? AND material_id IS NULL');
    $flashStmt->execute([$learningCategory]);
    $hasFlashcards=(int)$flashStmt->fetchColumn()>0;
}
$flashLink=$hasSpecificFlashcards
    ? '../flashcards/practice.php?material_id='.(int)$material['id']
    : ($hasFlashcards ? '../flashcards/practice.php?category='.rawurlencode($learningCategory) : '../flashcards/index.php');
$quizStmt=$db->prepare('SELECT q.id,q.title FROM quizzes q WHERE q.material_id=? AND EXISTS (SELECT 1 FROM questions WHERE quiz_id=q.id) ORDER BY q.id ASC LIMIT 1');
$quizStmt->execute([(int)$material['id']]);
$linkedQuiz=$quizStmt->fetch(PDO::FETCH_ASSOC);
if (!$linkedQuiz && $learningCategory!=='general') {
    $quizStmt=$db->prepare('SELECT q.id,q.title FROM quizzes q WHERE q.category=? AND q.material_id IS NULL AND EXISTS (SELECT 1 FROM questions WHERE quiz_id=q.id) ORDER BY q.id ASC LIMIT 1');
    $quizStmt->execute([$learningCategory]);$linkedQuiz=$quizStmt->fetch(PDO::FETCH_ASSOC);
}
$relatedQuizTitle=$linkedQuiz['title']??null;
$quizLink='../quiz/index.php';
if ($linkedQuiz) {
    $resultCount=$db->prepare('SELECT COUNT(*) FROM user_quiz_results WHERE quiz_id=? AND user_id=?');
    $resultCount->execute([(int)$linkedQuiz['id'], (int)$_SESSION['user_id']]);
    $attemptCount=(int)$resultCount->fetchColumn();
    $qDeadline=$db->prepare('SELECT deadline FROM quizzes WHERE id=?');
    $qDeadline->execute([(int)$linkedQuiz['id']]);
    $deadline=$qDeadline->fetchColumn();
    $isClosed=$deadline && strtotime((string)$deadline)<time();
    $quizLink=($attemptCount>=3 || $isClosed)
        ? ($attemptCount>0 ? '../quiz/review.php?id='.(int)$linkedQuiz['id'] : '../quiz/index.php')
        : '../quiz/start.php?id='.(int)$linkedQuiz['id'];
}

$page_title = $material['title'];
include '../../includes/header.php';
?>
<link rel="stylesheet" href="../../assets/css/material-dialog.css">

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Back Button -->
    <div class="flex items-center justify-between mb-6">
        <nav class="flex text-sm text-gray-500 dark:text-gray-400">
            <a href="../dashboard.php" class="hover:text-sakura-500 transition">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="index.php" class="capitalize hover:text-sakura-500 transition">Materi Bab</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800 dark:text-gray-200 font-semibold truncate max-w-[200px] sm:max-w-xs"><?= htmlspecialchars($material['title']) ?></span>
        </nav>
        <a href="index.php" class="text-sm font-bold text-sakura-500 hover:text-sakura-600 bg-sakura-50 hover:bg-sakura-100 dark:bg-sakura-500/10 dark:hover:bg-sakura-500/20 px-4 py-2 rounded-xl transition flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <!-- Material Header -->
    <div class="glass p-8 rounded-3xl relative overflow-hidden">
        <!-- Decorative blobs -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-sakura-200 rounded-full mix-blend-multiply filter blur-2xl opacity-50"></div>
        
        <div class="relative z-10">
            <div class="flex items-center space-x-3 mb-4">
                <span class="px-3 py-1 bg-sakura-100 dark:bg-sakura-900/30 text-sakura-600 dark:text-sakura-400 rounded-full text-xs font-bold uppercase tracking-wider">
                    <?= htmlspecialchars($material['category_name']) ?>
                </span>
                <span class="flex items-center text-yellow-500 text-sm font-bold">
                    <i class="fas fa-star mr-1"></i> <?= $material['xp_reward'] ?> XP
                </span>
            </div>
            
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mb-4">
                <?= htmlspecialchars($material['title']) ?>
            </h1>
        </div>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="glass p-4 rounded-2xl border border-emerald-200 text-emerald-700 dark:text-emerald-300 font-semibold" role="status">
            <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars((string) $_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="glass p-4 rounded-2xl border border-red-200 text-red-600 font-semibold" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars((string) $_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Material Content -->
    <div class="glass p-8 rounded-3xl prose prose-sakura prose-lg max-w-none dark:prose-invert">
        <!-- The content should be parsed from DB. We allow basic HTML. -->
        <?= $material['content'] ?>
    </div>

    <!-- Related learning: reuses existing flashcards and quizzes, no duplicate materials. -->
    <section class="glass p-6 rounded-3xl border border-sakura-100 dark:border-gray-700">
        <h2 class="text-xl font-extrabold text-gray-800 dark:text-white mb-2">
            <i class="fas fa-route text-sakura-500 mr-2"></i>Lanjutkan Latihan
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
            Setelah membaca materi, gunakan latihan yang tersedia untuk mengulang dan mengevaluasi pemahaman.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <a href="<?= htmlspecialchars($flashLink, ENT_QUOTES, 'UTF-8') ?>"
               class="rounded-2xl p-4 bg-sakura-50 dark:bg-sakura-900/20 hover:bg-sakura-100 dark:hover:bg-sakura-900/30 transition border border-sakura-100 dark:border-sakura-900/30">
                <span class="font-extrabold text-sakura-600 dark:text-sakura-300"><i class="fas fa-clone mr-2"></i>Flashcards</span>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400"><?= $hasFlashcards ? 'Ulangi kartu kategori materi ini.' : 'Jelajahi latihan kartu yang tersedia.' ?></p>
            </a>
            <a href="<?= htmlspecialchars($quizLink, ENT_QUOTES, 'UTF-8') ?>"
               class="rounded-2xl p-4 bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/30 transition border border-purple-100 dark:border-purple-900/30">
                <span class="font-extrabold text-purple-600 dark:text-purple-300"><i class="fas fa-clipboard-check mr-2"></i>Kuis & Evaluasi</span>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    <?= $relatedQuizTitle ? 'Kuis terkait: ' . htmlspecialchars((string) $relatedQuizTitle, ENT_QUOTES, 'UTF-8') : 'Lihat kuis yang tersedia saat ini.' ?>
                </p>
            </a>
        </div>
    </section>

    <!-- Action Bar -->
    <div class="glass p-6 rounded-3xl flex flex-col sm:flex-row items-center justify-between gap-4 sticky bottom-6 z-20 shadow-xl border border-sakura-200 dark:border-sakura-900/50">
        <div>
            <?php if($progress && $progress['status'] === 'completed'): ?>
                <div class="flex items-center text-green-500 font-bold">
                    <i class="fas fa-check-circle text-xl mr-2"></i>
                    Selesai Dipelajari
                </div>
            <?php else: ?>
                <div class="text-gray-500 dark:text-gray-400 font-medium">
                    Pelajari dengan seksama sebelum melanjutkan.
                </div>
            <?php endif; ?>
        </div>
        
        <div class="flex space-x-4 w-full sm:w-auto">
            <a href="<?= htmlspecialchars($flashLink, ENT_QUOTES, 'UTF-8') ?>" class="flex-1 sm:flex-none px-6 py-3 bg-white dark:bg-gray-800 text-sakura-500 border border-sakura-200 dark:border-gray-700 font-bold rounded-xl text-center hover:bg-sakura-50 dark:hover:bg-gray-700 transition">
                <i class="fas fa-clone mr-2"></i> Flashcards
            </a>
            
            <?php if(!$progress || $progress['status'] !== 'completed'): ?>
            <form action="complete.php" method="POST" class="flex-1 sm:flex-none">
                <input type="hidden" name="material_id" value="<?= (int) $material['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(hirakaseiCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="w-full px-8 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl text-center transition shadow-lg shadow-pink-300/30">
                    Selesai & Dapatkan XP <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>
            <?php else: ?>
            <a href="index.php" class="flex-1 sm:flex-none px-8 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl text-center transition shadow-lg shadow-pink-300/30">
                Kembali ke Daftar Materi
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Custom Prose Styles for Material Content */
    .prose-sakura h2 { color: #e64072; border-bottom: 2px dashed #ffb7b2; padding-bottom: 0.5rem; margin-top: 2rem; }
    .dark .prose-sakura h2 { color: #ff9aae; border-bottom-color: #e64072; }
    .prose-sakura h3 { color: #a855f7; }
    .prose-sakura p { line-height: 1.8; color: #475569; }
    .dark .prose-sakura p { color: #cbd5e1; }
    .prose-sakura table { width: 100%; border-collapse: collapse; margin: 2rem 0; }
    .prose-sakura th, .prose-sakura td { border: 1px solid #e2e8f0; padding: 1rem; text-align: center; }
    .dark .prose-sakura th, .dark .prose-sakura td { border-color: #334155; }
    .prose-sakura th { background-color: #f8fafc; font-weight: bold; }
    .dark .prose-sakura th { background-color: #1e293b; }
    .jap-char { font-size: 2.5rem; font-weight: 900; color: #ff5c8a; }
</style>

<script src="../../assets/js/material-dialog.js" defer></script>
<?php include '../../includes/footer.php'; ?>
