<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

$page_title = 'Kuis & Tantangan';
include '../../includes/header.php';

// Batasan maksimal percobaan pengerjaan kuis
require_once '../../functions/quiz_rules.php';

$user_id = $_SESSION['user_id'];

// Pengambilan ringkasan menggunakan prepared statement.
$stmt = $db->prepare("SELECT q.*,
    (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) AS total_questions,
    (SELECT score FROM user_quiz_results WHERE user_id = ? AND quiz_id = q.id ORDER BY completed_at DESC, id DESC LIMIT 1) AS latest_score,
    (SELECT MAX(score) FROM user_quiz_results WHERE user_id = ? AND quiz_id = q.id) AS best_score,
    (SELECT COUNT(*) FROM user_quiz_results WHERE user_id = ? AND quiz_id = q.id) AS attempts_count,
    (SELECT COUNT(*) FROM user_quiz_results WHERE user_id = ? AND quiz_id = q.id AND is_passed = 1) AS passed_count
    FROM quizzes q
    ORDER BY CASE WHEN q.deadline IS NULL THEN 1 ELSE 0 END, q.deadline ASC, q.created_at DESC");
$stmt->execute([$user_id, $user_id, $user_id, $user_id]);
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="space-y-6 max-w-6xl mx-auto">
    <!-- Tampilkan Notifikasi Error jika ada bypass kuis -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="p-4 bg-red-100 dark:bg-red-950/40 text-red-700 dark:text-red-300 rounded-2xl font-bold border border-red-200 dark:border-red-900/50 flex items-center">
            <i class="fas fa-exclamation-circle mr-2 text-lg"></i>
            <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Daftar Kuis Tersedia</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($quizzes as $q): ?>
            <?php 
                $is_completed = $q['latest_score'] !== null;
                $is_passed = (int) $q['passed_count'] > 0;
                $attempts_left = HIRAKASEI_MAX_QUIZ_ATTEMPTS - $q['attempts_count'];
                $has_attempts_remaining = $attempts_left > 0;
                
                // Kategori styling
                $catColor = 'bg-gray-100 text-gray-600';
                if($q['category'] == 'hiragana') $catColor = 'bg-sakura-100 text-sakura-600';
                if($q['category'] == 'katakana') $catColor = 'bg-blue-100 text-blue-600';
                if($q['category'] == 'kanji') $catColor = 'bg-purple-100 text-purple-600';

                // Deadline check
                $is_past_deadline = false;
                if ($q['deadline']) {
                    $is_past_deadline = strtotime($q['deadline']) < time();
                }
            ?>
            <div class="glass p-6 rounded-3xl relative border <?= $is_passed ? 'border-green-300' : 'border-gray-200 dark:border-gray-700' ?> shadow-sm hover:shadow-lg transition flex flex-col h-full overflow-hidden">
                
                <?php if($is_passed): ?>
                <div class="absolute top-0 right-0 w-16 h-16 bg-green-500 rounded-bl-3xl flex items-center justify-center text-white shadow-md">
                    <i class="fas fa-check text-2xl"></i>
                </div>
                <?php endif; ?>

                <div class="mb-4">
                    <span class="inline-block px-3 py-1 text-xs font-bold rounded-full <?= $catColor ?> capitalize mb-2">
                        <?= htmlspecialchars($q['category']) ?>
                    </span>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white"><?= htmlspecialchars($q['title']) ?></h3>
                </div>
                
                <p class="text-sm text-gray-500 dark:text-gray-400 flex-1 line-clamp-3 mb-4">
                    <?= htmlspecialchars($q['description']) ?>
                </p>

                <div class="space-y-3 mt-auto">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400"><i class="fas fa-bullseye text-sakura-500 mr-1"></i> Passing Score:</span>
                        <span class="font-bold dark:text-white"><?= $q['passing_score'] ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400"><i class="fas fa-star text-yellow-500 mr-1"></i> XP Reward:</span>
                        <span class="font-bold text-yellow-500">+<?= $q['xp_reward'] ?></span>
                    </div>
                    <?php if($is_completed): ?>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400"><i class="fas fa-poll text-blue-500 mr-1"></i> Nilai Terakhir:</span>
                        <span class="font-bold <?= (int) $q['latest_score'] >= (int) $q['passing_score'] ? 'text-green-600 dark:text-green-400' : 'text-red-500 dark:text-red-400' ?>"><?= (int) $q['latest_score'] ?> / 100</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400"><i class="fas fa-chart-line text-green-500 mr-1"></i> Nilai Terbaik:</span>
                        <span class="font-bold dark:text-white"><?= (int) $q['best_score'] ?> / 100</span>
                    </div>
                    <?php endif; ?>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400"><i class="fas fa-redo text-purple-500 mr-1"></i> Sisa Percobaan:</span>
                        <span class="font-bold <?= $attempts_left <= 1 ? 'text-red-500' : 'text-purple-600 dark:text-purple-400' ?>"><?= max(0, $attempts_left) ?> / <?= HIRAKASEI_MAX_QUIZ_ATTEMPTS ?></span>
                    </div>
                    <?php if($q['deadline']): ?>
                    <div class="flex justify-between text-sm p-2 rounded-lg <?= $is_past_deadline ? 'bg-red-50 dark:bg-red-900/30 text-red-500' : 'bg-orange-50 dark:bg-orange-900/30 text-orange-500' ?>">
                        <span><i class="fas fa-clock mr-1"></i> Deadline:</span>
                        <span class="font-bold"><?= date('d M Y, H:i', strtotime($q['deadline'])) ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="mt-6 space-y-2">
                    <?php if($is_past_deadline): ?>
                        <button disabled class="w-full py-3 bg-gray-300 dark:bg-gray-700 text-gray-500 font-bold rounded-xl cursor-not-allowed">
                            Waktu Habis
                        </button>
                    <?php elseif((int) $q['total_questions'] === 0): ?>
                        <button disabled class="w-full py-3 bg-gray-200 text-gray-500 font-bold rounded-xl cursor-not-allowed">Belum Ada Soal</button>
                    <?php elseif(!$has_attempts_remaining): ?>
                        <button disabled class="w-full py-3 bg-red-100 dark:bg-red-950/30 text-red-500 dark:text-red-400 border border-red-200 dark:border-red-900/50 font-bold rounded-xl cursor-not-allowed">
                            Percobaan Habis
                        </button>
                    <?php else: ?>
                        <a href="start.php?id=<?= $q['id'] ?>" class="block text-center w-full py-3 <?= $is_completed ? 'bg-white border-2 border-sakura-500 text-sakura-500 hover:bg-sakura-50' : 'bg-sakura-500 text-white hover:bg-sakura-600 shadow-lg shadow-pink-300/30' ?> font-bold rounded-xl transition">
                            <?= $is_completed ? 'Ulangi Kuis' : 'Mulai Kuis' ?>
                        </a>
                    <?php endif; ?>

                    <?php if($is_completed): ?>
                        <a href="review.php?id=<?= $q['id'] ?>" class="block text-center w-full py-2.5 bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 border border-purple-200 dark:border-purple-800/50 font-bold rounded-xl hover:bg-purple-100 dark:hover:bg-purple-900/40 transition text-sm">
                            <i class="fas fa-book-open mr-1"></i> Lihat Pembahasan Soal
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if(empty($quizzes)): ?>
        <div class="glass p-12 rounded-3xl text-center">
            <i class="fas fa-clipboard-check text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 dark:text-gray-200">Belum ada Kuis</h3>
            <p class="text-gray-500 mt-2">Saat ini belum ada kuis yang tersedia untuk dikerjakan.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
