<?php
/** Hirakasei Tahap 3 — Review jawaban untuk satu percobaan kuis. */
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/quiz_rules.php';
requireLogin();
$userId = (int) $_SESSION['user_id'];
$resultId = filter_input(INPUT_GET, 'result_id', FILTER_VALIDATE_INT);
$resultId = $resultId ? (int) $resultId : 0;
$quizId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$quizId = $quizId ? (int) $quizId : 0;

if ($resultId > 0) {
    $stmt = $db->prepare('SELECT r.*, q.title, q.passing_score FROM user_quiz_results r JOIN quizzes q ON q.id = r.quiz_id WHERE r.id = ? AND r.user_id = ?');
    $stmt->execute([$resultId, $userId]);
} elseif ($quizId > 0) { // Kompatibel dengan tautan review.php?id=ID_KUIS lama.
    $stmt = $db->prepare('SELECT r.*, q.title, q.passing_score FROM user_quiz_results r JOIN quizzes q ON q.id = r.quiz_id WHERE r.quiz_id = ? AND r.user_id = ? ORDER BY r.completed_at DESC, r.id DESC LIMIT 1');
    $stmt->execute([$quizId, $userId]);
} else {
    header('Location: index.php');
    exit;
}
$result = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$result) {
    $_SESSION['error'] = 'Hasil kuis tidak ditemukan atau bukan milik akun Anda.';
    header('Location: index.php');
    exit;
}

$stmtReview = $db->prepare('SELECT review_json FROM quiz_attempt_reviews WHERE result_id = ?');
$stmtReview->execute([(int) $result['id']]);
$items = hirakaseiQuizDecodeReview($stmtReview->fetchColumn() ?: null);
$page_title = 'Pembahasan: ' . $result['title'];
include '../../includes/header.php';
?>
<div class="max-w-4xl mx-auto space-y-6 pb-16">
    <div class="flex flex-wrap gap-3 justify-between items-center">
        <a href="index.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 font-bold hover:text-sakura-500"><i class="fas fa-arrow-left"></i> Daftar Kuis</a>
        <a href="result.php?id=<?= (int) $result['id'] ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sakura-500 text-white font-bold hover:bg-sakura-600"><i class="fas fa-chart-bar"></i> Lihat Hasil</a>
    </div>
    <div class="glass rounded-3xl p-6 sm:p-8 border border-sakura-100 dark:border-gray-700">
        <span class="inline-block rounded-full bg-sakura-100 text-sakura-600 text-xs font-extrabold px-3 py-1 mb-3">Riwayat Evaluasi</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-800 dark:text-white"><?= htmlspecialchars((string) $result['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="mt-3 text-gray-500 dark:text-gray-400">Percobaan pada <?= htmlspecialchars(date('d/m/Y H:i', strtotime((string) $result['completed_at'])), ENT_QUOTES, 'UTF-8') ?> · Skor <strong class="text-sakura-500"><?= (int) $result['score'] ?>/100</strong> · <?= (int) $result['is_passed'] ? 'Lulus' : 'Belum lulus' ?></p>
    </div>
    <?php if (!$items): ?>
        <div class="glass rounded-3xl p-8 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300">
            <h2 class="font-bold text-lg mb-2">Rincian jawaban belum tersedia</h2>
            <p>Hasil kuis ini mungkin berasal dari sebelum Tahap 3 dipasang. Skor dan status kelulusan tetap tersimpan, tetapi jawaban lama memang belum direkam per soal sehingga tidak dapat ditampilkan ulang secara akurat.</p>
        </div>
    <?php else: ?>
        <p class="text-sm text-gray-500 dark:text-gray-400">Rincian berikut merupakan salinan soal dan jawaban pada saat percobaan diselesaikan, sehingga tetap sesuai meskipun soal diubah kemudian.</p>
        <?php foreach ($items as $idx => $item):
            if (!is_array($item)) continue;
            $correct = !empty($item['is_correct']);
            $type = $item['type'] ?? 'multiple_choice';
            $answer = $item['user_answer'] ?? null;
        ?>
        <section class="glass p-6 sm:p-8 rounded-3xl border <?= $correct ? 'border-green-200 dark:border-green-800' : 'border-red-200 dark:border-red-800' ?> shadow-sm">
            <div class="flex gap-3 items-start mb-5">
                <span class="flex-shrink-0 w-10 h-10 flex items-center justify-center bg-gradient-to-br from-sakura-400 to-sakura-500 text-white font-extrabold rounded-xl"><?= $idx + 1 ?></span>
                <div class="flex-1">
                    <p class="font-extrabold text-lg text-gray-800 dark:text-white"><?= hirakaseiQuizSafeHtml((string) ($item['question_text'] ?? '')) ?></p>
                    <?php if (!empty($item['image_path']) && is_string($item['image_path']) && preg_match('/^[A-Za-z0-9_.-]+$/D', $item['image_path'])): ?>
                        <img src="<?= htmlspecialchars(APP_URL . '/assets/images/questions/' . $item['image_path'], ENT_QUOTES, 'UTF-8') ?>" class="mt-4 max-w-full max-h-64 object-contain rounded-xl" alt="Gambar pendukung soal">
                    <?php endif; ?>
                    <span class="inline-flex items-center mt-2 text-xs font-bold <?= $correct ? 'text-green-600' : 'text-red-500' ?>"><i class="fas <?= $correct ? 'fa-check-circle' : 'fa-times-circle' ?> mr-1"></i><?= $correct ? 'Benar' : 'Belum tepat' ?></span>
                </div>
            </div>
            <?php if ($type === 'drag_drop' && hirakaseiQuizDragMode($item) === 'ordering'):
                $keyTokens = hirakaseiQuizOrderingTokens($item);
                $yourTokens = hirakaseiQuizOrderingAnswerTokens($item, $answer);
            ?>
                <div class="space-y-3 p-4 rounded-xl bg-white dark:bg-gray-800 border border-purple-100 dark:border-purple-800">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase">Susunan Anda</span>
                        <p class="mt-1 font-semibold <?= $correct ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' ?>"><?= htmlspecialchars($yourTokens ? implode(' ', $yourTokens) : 'Belum dijawab', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase">Susunan Benar</span>
                        <p class="mt-1 font-semibold text-green-700 dark:text-green-400"><?= htmlspecialchars(implode(' ', $keyTokens), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                    </div>
                </div>
            <?php elseif ($type === 'drag_drop'):
                $pairs = hirakaseiQuizPairs($item);
                foreach ($pairs as $left => $right):
                    $given = is_array($answer) && is_string($answer[$left] ?? null) ? $answer[$left] : 'Belum dijawab';
                    $pairCorrect = $given === $right;
            ?>
            <div class="flex flex-wrap gap-2 justify-between items-center py-3 px-4 mb-2 bg-gray-50 dark:bg-gray-800 rounded-xl text-sm">
                <strong class="text-gray-700 dark:text-gray-200"><?= htmlspecialchars($left, ENT_QUOTES, 'UTF-8') ?></strong>
                <span class="<?= $pairCorrect ? 'text-green-600' : 'text-red-500' ?>">Jawaban: <?= htmlspecialchars($given, ENT_QUOTES, 'UTF-8') ?></span>
                <?php if (!$pairCorrect): ?><span class="text-green-600">Benar: <?= htmlspecialchars($right, ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php else:
                $opts = ['a' => 'option_a', 'b' => 'option_b', 'c' => 'option_c', 'd' => 'option_d'];
                $given = is_string($answer) ? $answer : '';
                $key = is_string($item['correct_answer'] ?? null) ? $item['correct_answer'] : '';
            ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <?php foreach ($opts as $letter => $column):
                    $selected = $given === $letter;
                    $right = $key === $letter;
                    $class = $right ? 'border-green-300 bg-green-50 dark:bg-green-900/20' : ($selected ? 'border-red-300 bg-red-50 dark:bg-red-900/20' : 'border-gray-200 dark:border-gray-700');
                ?>
                    <div class="rounded-xl border-2 p-3 <?= $class ?> text-gray-700 dark:text-gray-200 text-sm">
                        <strong><?= strtoupper($letter) ?>.</strong> <?= htmlspecialchars((string) ($item[$column] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        <?php if ($right): ?><span class="text-green-600 font-bold text-xs ml-2">Kunci</span><?php endif; ?>
                        <?php if ($selected): ?><span class="text-sakura-500 font-bold text-xs ml-2">Pilihan Anda</span><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if (trim((string) ($item['explanation'] ?? '')) !== ''): ?>
                <div class="mt-5 bg-blue-50 dark:bg-blue-900/20 text-blue-800 dark:text-blue-200 p-4 rounded-xl border-l-4 border-blue-500">
                    <strong><i class="fas fa-info-circle mr-1"></i> Pembahasan:</strong>
                    <?= nl2br(htmlspecialchars((string) $item['explanation'], ENT_QUOTES, 'UTF-8')) ?>
                </div>
            <?php endif; ?>
        </section>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include '../../includes/footer.php'; ?>
