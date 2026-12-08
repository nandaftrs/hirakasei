<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/quiz_rules.php';

requireLogin();

$result_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$result_id = $result_id ? (int) $result_id : 0;
$xp_earned = 0;
$lvlup = 0;

if (!$result_id) {
    header("Location: index.php");
    exit;
}

// Fetch result
$stmt = $db->prepare("
    SELECT r.*, q.title, q.passing_score, q.deadline 
    FROM user_quiz_results r 
    JOIN quizzes q ON r.quiz_id = q.id 
    WHERE r.id = ? AND r.user_id = ?
");
$stmt->execute([$result_id, $_SESSION['user_id']]);
$result = $stmt->fetch();

if (!$result) {
    header("Location: index.php");
    exit;
}

// Hanya notifikasi sekali pakai dari hasil yang baru selesai diproses.
$awardNotice = $_SESSION['quiz_award_notice'][(int) $result_id] ?? null;
unset($_SESSION['quiz_award_notice'][(int) $result_id]);
if (is_array($awardNotice)) {
    $xp_earned = max(0, (int) ($awardNotice['xp'] ?? 0));
    $lvlup = max(0, (int) ($awardNotice['level'] ?? 0));
}

$reviewStmt = $db->prepare('SELECT review_json FROM quiz_attempt_reviews WHERE result_id = ?');
$reviewStmt->execute([(int) $result_id]);
$reviewItems = hirakaseiQuizDecodeReview($reviewStmt->fetchColumn() ?: null);
$review_data = null;
if ($reviewItems) {
    $snapshotQuestions = [];
    $snapshotAnswers = [];
    foreach ($reviewItems as $item) {
        $qId = (int) ($item['id'] ?? 0);
        if ($qId <= 0) continue;
        $snapshotQuestions[$qId] = $item;
        $snapshotAnswers[$qId] = $item['user_answer'] ?? null;
    }
    $review_data = ['questions' => $snapshotQuestions, 'user_answers' => $snapshotAnswers];
}

// Hitung total percobaan kuis ini
$stmtCount = $db->prepare("SELECT COUNT(*) FROM user_quiz_results WHERE user_id = ? AND quiz_id = ?");
$stmtCount->execute([$_SESSION['user_id'], $result['quiz_id']]);
$attempts_count = $stmtCount->fetchColumn();
$has_attempts_remaining = (int) $attempts_count < HIRAKASEI_MAX_QUIZ_ATTEMPTS
    && (empty($result['deadline']) || strtotime((string) $result['deadline']) >= time());

$page_title = 'Hasil Kuis';
include '../../includes/header.php';
?>

<div class="min-h-[70vh] flex flex-col items-center py-10 px-4 space-y-10">
    <!-- Result Card -->
    <div class="glass p-8 md:p-12 rounded-3xl w-full max-w-2xl text-center relative overflow-hidden shadow-xl">
        
        <?php if($result['is_passed']): ?>
            <!-- Success Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-green-100/50 to-emerald-100/50 dark:from-green-900/20 dark:to-emerald-900/20 -z-10"></div>
            
            <div class="w-24 h-24 mx-auto bg-green-500 rounded-full flex items-center justify-center text-white text-5xl mb-6 shadow-lg shadow-green-500/40 animate-bounce">
                <i class="fas fa-check"></i>
            </div>
            
            <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">Luar Biasa! 🎉</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-8">Anda berhasil lulus kuis <strong><?= htmlspecialchars($result['title']) ?></strong></p>
            
        <?php else: ?>
            <!-- Failed Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-red-100/50 to-orange-100/50 dark:from-red-900/20 dark:to-orange-900/20 -z-10"></div>
            
            <div class="w-24 h-24 mx-auto bg-red-500 rounded-full flex items-center justify-center text-white text-5xl mb-6 shadow-lg shadow-red-500/40">
                <i class="fas fa-times"></i>
            </div>
            
            <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">Jangan Menyerah! 💪</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-8">Nilai Anda belum mencapai KKM untuk <strong><?= htmlspecialchars($result['title']) ?></strong></p>
        <?php endif; ?>

        <div class="bg-white/60 dark:bg-gray-800/60 backdrop-blur-md rounded-2xl p-6 mb-8 inline-block min-w-[250px] shadow-sm border border-white/50 dark:border-gray-700/50">
            <p class="text-sm font-bold text-gray-500 dark:text-gray-400 mb-2">Skor Akhir</p>
            <div class="text-6xl font-black <?= $result['is_passed'] ? 'text-green-500' : 'text-red-500' ?>">
                <?= $result['score'] ?>
            </div>
            <p class="text-xs text-gray-400 mt-2">KKM: <?= $result['passing_score'] ?></p>
        </div>

        <?php if($xp_earned > 0): ?>
            <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 rounded-xl p-4 mb-8 text-yellow-700 dark:text-yellow-400 font-bold animate-pulse">
                <i class="fas fa-star mr-2"></i> +<?= $xp_earned ?> XP Didapatkan!
                <?php if($lvlup > 0): ?>
                    <br><span class="text-xl mt-2 block">LEVEL UP! 🚀 Level <?= $lvlup ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <?php if(!$result['is_passed'] && $has_attempts_remaining): ?>
                <a href="start.php?id=<?= $result['quiz_id'] ?>" class="px-6 py-3 bg-white text-gray-700 dark:text-gray-200 dark:bg-gray-800 font-bold rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-750 transition shadow-sm">
                    <i class="fas fa-redo mr-2 text-sakura-500"></i> Coba Lagi
                </a>
            <?php endif; ?>
            <a href="review.php?result_id=<?= (int) $result['id'] ?>" class="px-6 py-3 bg-purple-500 text-white font-bold rounded-xl hover:bg-purple-600 transition shadow-lg shadow-purple-300/30">
                <i class="fas fa-book-open mr-2"></i> Lihat Pembahasan Soal
            </a>
            <a href="index.php" class="px-6 py-3 bg-sakura-500 text-white font-bold rounded-xl hover:bg-sakura-600 transition shadow-lg shadow-pink-300/30">
                Kembali ke Daftar Kuis
            </a>
        </div>
    </div>

    <!-- Review Section -->
    <?php if (!$review_data): ?>
    <div class="w-full max-w-4xl glass rounded-2xl p-5 text-sm text-gray-500 dark:text-gray-400">Rincian jawaban untuk percobaan lama belum tersimpan. Nilai kuis Anda tetap tersedia.</div>
    <?php endif; ?>
    <?php if ($review_data): ?>
    <div class="w-full max-w-4xl glass p-8 md:p-10 rounded-3xl text-left">
        <div class="flex items-center justify-between mb-8 border-b border-gray-200 dark:border-gray-700 pb-4">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                <i class="fas fa-clipboard-check text-sakura-500 mr-2"></i> Review Jawaban
            </h3>
            <span class="text-sm text-gray-500 dark:text-gray-400">Total: <?= count($review_data['questions']) ?> Soal</span>
        </div>
        
        <div class="space-y-6">
            <?php 
            $no = 1;
            foreach ($review_data['questions'] as $q_id => $q): 
                $ans = $review_data['user_answers'][$q_id] ?? null;
                $isCorrect = false;

                if (!isset($q['type']) || $q['type'] === 'multiple_choice') {
                    $isCorrect = (is_string($ans) && $q['correct_answer'] === $ans);
                } else if ($q['type'] === 'drag_drop') {
                    $isCorrect = hirakaseiQuizIsCorrect($q, $ans);
                    $validPairs = [];
                    if (hirakaseiQuizDragMode($q) !== 'ordering') foreach (['option_a', 'option_b', 'option_c', 'option_d'] as $opt) {
                        if ($q[$opt]) {
                            $p = explode('|', $q[$opt]);
                            if (count($p) == 2) $validPairs[trim($p[0])] = trim($p[1]);
                        }
                    }
                    if (is_array($ans)) {
                        foreach ($validPairs as $left => $right) {
                            if (!isset($ans[$left]) || $ans[$left] !== $right) {
                                $isCorrect = false;
                                break;
                            }
                        }
                    } else {
                        $isCorrect = false;
                    }
                }
            ?>
                <div class="p-6 rounded-2xl border-2 <?= $isCorrect ? 'bg-green-50/50 border-green-200 dark:bg-green-900/10 dark:border-green-800' : 'bg-red-50/50 border-red-200 dark:bg-red-900/10 dark:border-red-800' ?> transition hover:shadow-md">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4 mt-1">
                            <?php if ($isCorrect): ?>
                                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center shadow-md shadow-green-500/30"><i class="fas fa-check"></i></div>
                            <?php else: ?>
                                <div class="w-8 h-8 rounded-full bg-red-500 text-white flex items-center justify-center shadow-md shadow-red-500/30"><i class="fas fa-times"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 w-full overflow-hidden">
                            <div class="font-bold text-gray-800 dark:text-white mb-4 text-lg flex">
                                <span class="mr-2"><?= $no++ ?>.</span>
                                <div><?= hirakaseiQuizSafeHtml((string) $q['question_text']) ?></div>
                            </div>
                            
                            <?php if (!isset($q['type']) || $q['type'] === 'multiple_choice'): ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                                    <div>
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Jawaban Anda</span>
                                        <span class="font-semibold text-lg <?= $isCorrect ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' ?>">
                                            <?= $ans ? htmlspecialchars($ans) : '<i class="text-gray-400 font-normal">Tidak dijawab</i>' ?>
                                        </span>
                                    </div>
                                    <?php if (!$isCorrect): ?>
                                        <div class="sm:border-l border-t sm:border-t-0 border-gray-200 dark:border-gray-700 pt-3 sm:pt-0 sm:pl-4">
                                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Jawaban Benar</span>
                                            <span class="font-semibold text-lg text-green-600 dark:text-green-400"><?= htmlspecialchars($q['correct_answer']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php elseif (($q['type'] ?? '') === 'drag_drop' && hirakaseiQuizDragMode($q) === 'ordering'): ?>
                                <?php $orderAnswer = hirakaseiQuizOrderingAnswerTokens($q, $ans); $orderCorrect = hirakaseiQuizOrderingTokens($q); ?>
                                <div class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-purple-100 dark:border-purple-800 space-y-3">
                                    <div>
                                        <span class="text-xs font-bold text-gray-500 dark:text-gray-400">Susunan Anda</span>
                                        <p class="font-semibold <?= $isCorrect ? 'text-green-600 dark:text-green-400' : 'text-red-500' ?>"><?= htmlspecialchars($orderAnswer ? implode(' ', $orderAnswer) : 'Belum dijawab', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-gray-500 dark:text-gray-400">Susunan Benar</span>
                                        <p class="text-green-700 dark:text-green-400 font-semibold"><?= htmlspecialchars(implode(' ', $orderCorrect), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Drag drop review -->
                                <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-3">Pencocokan Anda</span>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <?php 
                                            $validPairs = [];
                                            foreach (['option_a', 'option_b', 'option_c', 'option_d'] as $opt) {
                                                if ($q[$opt]) {
                                                    $p = explode('|', $q[$opt]);
                                                    if (count($p) == 2) $validPairs[trim($p[0])] = trim($p[1]);
                                                }
                                            }
                                        ?>
                                        <?php foreach($validPairs as $left => $right): ?>
                                            <?php 
                                                $user_right = $ans[$left] ?? '-'; 
                                                $pairCorrect = ($user_right === $right);
                                            ?>
                                            <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-700/50 border <?= $pairCorrect ? 'border-green-200 dark:border-green-800' : 'border-red-200 dark:border-red-800' ?>">
                                                <div class="font-semibold text-gray-700 dark:text-gray-300 text-sm mb-1"><?= htmlspecialchars($left) ?></div>
                                                <div class="flex items-center justify-between text-sm">
                                                    <span class="font-medium <?= $pairCorrect ? 'text-green-600 dark:text-green-400' : 'text-red-500 dark:text-red-400' ?>">
                                                        <?= htmlspecialchars($user_right) ?>
                                                    </span>
                                                    <?php if(!$pairCorrect): ?>
                                                        <span class="text-gray-400 mx-2"><i class="fas fa-arrow-right"></i></span>
                                                        <span class="text-green-600 dark:text-green-400 font-bold"><?= htmlspecialchars($right) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
