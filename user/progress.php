<?php
require_once '../config/app.php';
require_once '../functions/auth.php';
requireLogin();
if (isAdmin()) {
    header('Location: ../admin/dashboard.php');
    exit;
}
$userId = (int) $_SESSION['user_id'];

// Count material completion by type, with zero-count categories preserved.
$stmt = $db->prepare("SELECT m.type, COUNT(*) AS total,
    SUM(CASE WHEN up.status = 'completed' THEN 1 ELSE 0 END) AS completed
    FROM materials m LEFT JOIN user_progress up ON up.material_id = m.id AND up.user_id = ?
    GROUP BY m.type ORDER BY FIELD(m.type, 'hiragana', 'katakana', 'vocabulary', 'grammar', 'kanji')");
$stmt->execute([$userId]);
$byType = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = 0;
$completed = 0;
foreach ($byType as $row) {
    $total += (int) $row['total'];
    $completed += (int) $row['completed'];
}
$percent = $total > 0 ? (int) round(100 * $completed / $total) : 0;
$types = ['hiragana' => 'Hiragana', 'katakana' => 'Katakana', 'vocabulary' => 'Kosakata', 'grammar' => 'Tata Bahasa', 'kanji' => 'Kanji'];

// Most recent lesson activity. user_progress has no started_at column; ID is the insertion order.
$recentMat = $db->prepare("SELECT m.title, m.slug, up.status, up.completed_at
    FROM user_progress up JOIN materials m ON m.id = up.material_id
    WHERE up.user_id = ? ORDER BY COALESCE(up.completed_at, '1000-01-01') DESC, up.id DESC LIMIT 8");
$recentMat->execute([$userId]);
$recentMaterials = $recentMat->fetchAll(PDO::FETCH_ASSOC);

// Real quiz results with no fabricated activity.
$recentQuiz = $db->prepare("SELECT r.id AS result_id, q.title, q.passing_score, r.score, r.is_passed, r.completed_at
    FROM user_quiz_results r JOIN quizzes q ON q.id = r.quiz_id
    WHERE r.user_id = ? ORDER BY r.completed_at DESC, r.id DESC LIMIT 8");
$recentQuiz->execute([$userId]);
$quizHistory = $recentQuiz->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Progres Belajar';
include '../includes/header.php';
?>
<div class="max-w-6xl mx-auto space-y-6 pb-10">
    <div class="glass p-6 md:p-8 rounded-3xl relative overflow-hidden border border-sakura-100 dark:border-gray-700">
        <div class="absolute -top-12 -right-10 w-40 h-40 rounded-full bg-sakura-200/60 dark:bg-sakura-900/20 blur-2xl"></div>
        <div class="relative z-10">
            <a href="dashboard.php" class="inline-flex items-center text-sm font-bold text-sakura-600 mb-5 hover:underline"><i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard</a>
            <h1 class="text-3xl font-extrabold text-gray-800 dark:text-white">Progres Belajar <span class="text-sakura-500">🌸</span></h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Pantau materi yang telah dipelajari dan hasil evaluasi Anda secara mandiri.</p>
            <div class="flex items-end gap-3 mt-6"><span class="text-4xl font-black text-sakura-500"><?= $percent ?>%</span><span class="mb-1 text-sm text-gray-500 dark:text-gray-400"><?= $completed ?> dari <?= $total ?> materi selesai</span></div>
            <div class="w-full h-4 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden mt-3" role="progressbar" aria-label="Kemajuan materi" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-gradient-to-r from-sakura-400 to-sakura-500" style="width: <?= $percent ?>%"></div>
            </div>
            <p class="text-xs text-gray-400 mt-3">Persentase dihitung dari materi yang tersedia, bukan dari jumlah XP atau kelulusan JLPT.</p>
        </div>
    </div>

    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($byType as $item):
            $t = (int) $item['total']; $c = (int) $item['completed']; $p = $t > 0 ? (int) round(100 * $c / $t) : 0;
        ?>
        <div class="glass p-5 rounded-2xl border border-gray-100 dark:border-gray-700">
            <h2 class="font-extrabold text-gray-800 dark:text-white"><?= htmlspecialchars($types[$item['type']] ?? ucfirst((string) $item['type']), ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= $c ?> / <?= $t ?> materi</p>
            <div class="h-2.5 mt-3 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-sakura-500 rounded-full" style="width: <?= $p ?>%"></div></div>
        </div>
        <?php endforeach; ?>
        <?php if (!$byType): ?>
            <div class="glass rounded-2xl p-8 text-center text-gray-500 md:col-span-3">Belum ada materi dalam sistem.</div>
        <?php endif; ?>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="glass rounded-3xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between mb-5 gap-2"><h2 class="text-xl font-extrabold text-gray-800 dark:text-white"><i class="fas fa-book-open text-sakura-500 mr-2"></i>Aktivitas Materi</h2><a href="materials/index.php" class="text-sm font-bold text-sakura-500 hover:underline">Lihat Materi</a></div>
            <?php if ($recentMaterials): ?>
                <div class="space-y-3">
                    <?php foreach ($recentMaterials as $m): ?>
                    <a href="materials/detail.php?slug=<?= rawurlencode((string) $m['slug']) ?>" class="block p-4 rounded-xl bg-gray-50 dark:bg-gray-800/60 hover:bg-sakura-50 dark:hover:bg-gray-700 transition">
                        <div class="flex justify-between gap-4 items-center"><span class="font-bold text-gray-800 dark:text-white"><?= htmlspecialchars((string) $m['title'], ENT_QUOTES, 'UTF-8') ?></span><span class="text-xs font-bold <?= $m['status'] === 'completed' ? 'text-emerald-600' : 'text-sakura-500' ?>"><?= $m['status'] === 'completed' ? 'Selesai' : 'Diproses' ?></span></div>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?><p class="text-sm text-gray-500 dark:text-gray-400">Belum ada materi yang dibuka. Mulai dari daftar materi untuk mencatat perkembangan belajar.</p><?php endif; ?>
        </section>
        <section class="glass rounded-3xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between mb-5 gap-2"><h2 class="text-xl font-extrabold text-gray-800 dark:text-white"><i class="fas fa-clipboard-check text-purple-500 mr-2"></i>Riwayat Kuis</h2><a href="quiz/index.php" class="text-sm font-bold text-sakura-500 hover:underline">Lihat Kuis</a></div>
            <?php if ($quizHistory): ?>
                <div class="space-y-3">
                    <?php foreach ($quizHistory as $q): ?>
                    <a href="quiz/result.php?id=<?= (int) $q['result_id'] ?>" class="block p-4 rounded-xl bg-gray-50 dark:bg-gray-800/60 hover:bg-sakura-50 dark:hover:bg-gray-700 transition">
                        <div class="flex justify-between gap-4 items-center"><span class="font-bold text-gray-800 dark:text-white"><?= htmlspecialchars((string) $q['title'], ENT_QUOTES, 'UTF-8') ?></span><span class="font-black <?= (int) $q['is_passed'] ? 'text-emerald-600' : 'text-red-500' ?>"><?= (int) $q['score'] ?></span></div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400"><?= (int) $q['is_passed'] ? 'Lulus' : 'Belum lulus' ?> · <?= htmlspecialchars(date('d/m/Y H:i', strtotime((string) $q['completed_at'])), ENT_QUOTES, 'UTF-8') ?> · Lihat hasil dan pembahasan <i class="fas fa-arrow-right ml-1"></i></p>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?><p class="text-sm text-gray-500 dark:text-gray-400">Belum ada hasil kuis. Anda bisa mulai kuis setelah mempelajari materi.</p><?php endif; ?>
        </section>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
