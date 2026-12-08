<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireLogin();

if ($_SESSION['role'] === 'admin') {
    header("Location: ../admin/dashboard.php");
    exit;
}

$page_title = 'Dashboard Siswa';
include '../includes/header.php';
require_once '../functions/gamification.php';

// Cek dan berikan badge baru secara otomatis jika memenuhi syarat
checkAndGrantBadges($_SESSION['user_id'], $db);

// Fetch user data
$stmt = $db->prepare("SELECT xp, level, streak FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

$xp = $user_data['xp'];
$level = $user_data['level'];
$streak = $user_data['streak'];

$next_level_xp = $level * LEVEL_MULTIPLIER;
$progress_percent = min(100, ($xp / $next_level_xp) * 100);

// Fetch recent vocabularies
$stmt = $db->query("SELECT * FROM vocabularies ORDER BY created_at DESC LIMIT 3");
$recent_vocabularies = $stmt->fetchAll();

// Fetch upcoming quiz deadlines
$stmtQuizzes = $db->prepare("
    SELECT id, title, deadline 
    FROM quizzes 
    WHERE deadline IS NOT NULL AND deadline >= CURRENT_DATE 
    ORDER BY deadline ASC 
    LIMIT 5
");
$stmtQuizzes->execute();
$upcoming_quizzes = $stmtQuizzes->fetchAll();

// Actual learning progress: completed materials are separate from XP.
$learningStatsStmt = $db->prepare("SELECT COUNT(*) AS total, SUM(CASE WHEN up.status = 'completed' THEN 1 ELSE 0 END) AS finished
    FROM materials m LEFT JOIN user_progress up ON up.material_id = m.id AND up.user_id = ?");
$learningStatsStmt->execute([$_SESSION['user_id']]);
$learningStats = $learningStatsStmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'finished' => 0];
$totalLessons = (int) $learningStats['total'];
$completedLessons = (int) $learningStats['finished'];
$learningPercent = $totalLessons > 0 ? (int) round(($completedLessons / $totalLessons) * 100) : 0;

// Prioritize a material already started, otherwise suggest an uncompleted one.
$nextStmt = $db->prepare("SELECT m.title, m.slug, m.type, up.status
    FROM materials m LEFT JOIN user_progress up ON up.material_id = m.id AND up.user_id = ?
    WHERE up.status = 'started' OR up.status IS NULL
    ORDER BY CASE WHEN up.status = 'started' THEN 0 ELSE 1 END ASC,
             CASE WHEN up.status = 'started' THEN up.id ELSE 0 END DESC,
             m.id ASC LIMIT 1");
$nextStmt->execute([$_SESSION['user_id']]);
$nextMaterial = $nextStmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="glass p-6 md:p-8 rounded-3xl relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-sakura-300 rounded-full mix-blend-multiply filter blur-2xl opacity-50 dark:opacity-20"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between">
            <div class="mb-6 md:mb-0 text-center md:text-left">
                <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">Okaeri, <?= htmlspecialchars($_SESSION['username']) ?>! 🌸</h2>
                <p class="text-gray-600 dark:text-gray-300">Siap untuk melanjutkan petualangan belajarmu hari ini?</p>
            </div>
            
            <div class="flex space-x-4">
                <div class="bg-white/60 dark:bg-gray-800/60 backdrop-blur-md px-6 py-4 rounded-2xl text-center shadow-sm border border-white/50 dark:border-gray-700/50">
                    <p class="text-sm font-bold text-gray-500 dark:text-gray-400 mb-1">Level</p>
                    <p class="text-3xl font-black text-sakura-500"><?= $level ?></p>
                </div>
                <div class="bg-white/60 dark:bg-gray-800/60 backdrop-blur-md px-6 py-4 rounded-2xl text-center shadow-sm border border-white/50 dark:border-gray-700/50">
                    <p class="text-sm font-bold text-gray-500 dark:text-gray-400 mb-1">Streak 🔥</p>
                    <p class="text-3xl font-black text-orange-500"><?= $streak ?></p>
                </div>
            </div>
        </div>
        
        <!-- XP Progress -->
        <div class="mt-8 relative z-10">
            <div class="flex justify-between text-sm font-bold mb-2">
                <span class="text-sakura-600 dark:text-sakura-400"><?= $xp ?> XP</span>
                <span class="text-gray-500 dark:text-gray-400">Menuju Level <?= $level + 1 ?> (<?= $next_level_xp ?> XP)</span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 overflow-hidden">
                <div class="bg-gradient-to-r from-sakura-400 to-sakura-500 h-4 rounded-full transition-all duration-1000" style="width: <?= $progress_percent ?>%"></div>
            </div>
        </div>
    </div>

    <!-- Continue learning: original Sakura/Glass visual system -->
    <section class="glass p-6 rounded-3xl border border-sakura-100 dark:border-gray-700" aria-label="Kemajuan pembelajaran">
        <div class="flex flex-col sm:flex-row justify-between gap-4 sm:items-center">
            <div>
                <h3 class="text-lg font-extrabold text-gray-800 dark:text-white"><i class="fas fa-chart-line text-sakura-500 mr-2"></i>Perjalanan Belajar</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= $completedLessons ?> dari <?= $totalLessons ?> materi telah diselesaikan</p>
            </div>
            <a href="progress.php" class="inline-flex justify-center items-center px-4 py-2 rounded-xl bg-sakura-50 dark:bg-sakura-900/30 text-sakura-600 dark:text-sakura-300 font-bold text-sm hover:bg-sakura-100 transition">
                Lihat Progres <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        <div class="w-full bg-gray-100 dark:bg-gray-700 h-3 mt-4 rounded-full overflow-hidden" role="progressbar" aria-valuenow="<?= $learningPercent ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Progres penyelesaian materi">
            <div class="bg-gradient-to-r from-sakura-400 to-sakura-500 h-full rounded-full" style="width: <?= $learningPercent ?>%"></div>
        </div>
        <?php if ($nextMaterial): ?>
            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-2xl bg-sakura-50/60 dark:bg-gray-800/60 p-4">
                <div>
                    <p class="text-xs uppercase tracking-wide font-extrabold text-sakura-600 dark:text-sakura-300 mb-1"><?= $nextMaterial['status'] === 'started' ? 'Lanjutkan materi terakhir' : 'Rekomendasi materi berikutnya' ?></p>
                    <p class="font-bold text-gray-800 dark:text-white"><?= htmlspecialchars((string) $nextMaterial['title'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <a href="materials/detail.php?slug=<?= rawurlencode((string) $nextMaterial['slug']) ?>" class="shrink-0 inline-flex justify-center px-5 py-2.5 rounded-xl bg-sakura-500 hover:bg-sakura-600 text-white font-extrabold text-sm transition">Mulai Belajar</a>
            </div>
        <?php elseif ($totalLessons > 0): ?>
            <p class="mt-4 text-sm font-bold text-emerald-600">Seluruh materi saat ini telah diselesaikan. Anda bisa mengulang latihan atau mengerjakan kuis.</p>
        <?php endif; ?>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content: Materi Baru -->
        <div class="lg:col-span-2 space-y-6">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white flex items-center">
                <i class="fas fa-book-open text-sakura-500 mr-2"></i> Mulai Belajar
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="materials/index.php" class="glass p-6 rounded-2xl text-center hover:-translate-y-1 transition duration-300 group cursor-pointer border border-transparent hover:border-emerald-300">
                    <div class="w-16 h-16 mx-auto bg-emerald-100 dark:bg-emerald-900/30 text-emerald-500 rounded-2xl flex items-center justify-center text-3xl font-black mb-4 group-hover:scale-110 transition">
                        📖
                    </div>
                    <h4 class="font-bold text-gray-800 dark:text-white mb-1">Materi Bab</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Belajar terstruktur & XP</p>
                </a>

                <a href="materials/hiragana.php" class="glass p-6 rounded-2xl text-center hover:-translate-y-1 transition duration-300 group cursor-pointer border border-transparent hover:border-sakura-300">
                    <div class="w-16 h-16 mx-auto bg-sakura-100 dark:bg-sakura-900/30 text-sakura-500 rounded-2xl flex items-center justify-center text-3xl font-black mb-4 group-hover:scale-110 transition">
                        あ
                    </div>
                    <h4 class="font-bold text-gray-800 dark:text-white mb-1">Hiragana</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Huruf dasar Jepang</p>
                </a>
                
                <a href="materials/katakana.php" class="glass p-6 rounded-2xl text-center hover:-translate-y-1 transition duration-300 group cursor-pointer border border-transparent hover:border-blue-300">
                    <div class="w-16 h-16 mx-auto bg-blue-100 dark:bg-blue-900/30 text-blue-500 rounded-2xl flex items-center justify-center text-3xl font-black mb-4 group-hover:scale-110 transition">
                        ア
                    </div>
                    <h4 class="font-bold text-gray-800 dark:text-white mb-1">Katakana</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Huruf serapan</p>
                </a>

                <a href="materials/kanji.php" class="glass p-6 rounded-2xl text-center hover:-translate-y-1 transition duration-300 group cursor-pointer border border-transparent hover:border-purple-300">
                    <div class="w-16 h-16 mx-auto bg-purple-100 dark:bg-purple-900/30 text-purple-500 rounded-2xl flex items-center justify-center text-3xl font-black mb-4 group-hover:scale-110 transition">
                        漢
                    </div>
                    <h4 class="font-bold text-gray-800 dark:text-white mb-1">Kanji N5</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Karakter dasar</p>
                </a>
            </div>

            <h3 class="text-xl font-bold text-gray-800 dark:text-white mt-8 mb-4">Kosakata Terbaru (Kanji N5)</h3>
            <div class="space-y-4">
                <?php foreach($recent_vocabularies as $vocab): ?>
                <div class="glass p-4 rounded-xl flex items-center justify-between hover:bg-white/80 dark:hover:bg-gray-800 transition">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-2xl font-black text-sakura-500">
                            <?= htmlspecialchars($vocab['kanji']) ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 dark:text-white"><?= htmlspecialchars($vocab['hiragana']) ?></h4>
                            <p class="text-xs text-gray-500 font-semibold capitalize"><?= htmlspecialchars($vocab['meaning']) ?></p>
                        </div>
                    </div>
                    <a href="materials/kanji.php" class="px-4 py-2 text-sm font-bold text-white bg-sakura-500 hover:bg-sakura-600 rounded-lg transition">
                        Lihat Kamus
                    </a>
                </div>
                <?php endforeach; ?>
                <?php if(empty($recent_vocabularies)): ?>
                    <p class="text-gray-500 dark:text-gray-400 text-center py-4">Belum ada kosakata yang ditambahkan.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar Widgets -->
        <div class="space-y-6">
            <!-- Calendar Widget (Upcoming Quizzes) -->
            <div class="glass p-6 rounded-2xl">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center">
                        <i class="far fa-calendar-alt text-sakura-500 mr-2 text-xl"></i> Kalender Kuis
                    </h3>
                    <span class="text-xs font-bold bg-sakura-100 dark:bg-sakura-900/30 text-sakura-600 dark:text-sakura-400 px-2 py-1 rounded">Bulan Ini</span>
                </div>
                
                <div class="space-y-3">
                    <?php if(!empty($upcoming_quizzes)): ?>
                        <?php foreach($upcoming_quizzes as $quiz): 
                            $dateObj = new DateTime($quiz['deadline']);
                            $day = $dateObj->format('d');
                            $month = $dateObj->format('M');
                            $time = $dateObj->format('H:i');
                            
                            // Check if deadline is today
                            $is_today = $dateObj->format('Y-m-d') === date('Y-m-d');
                        ?>
                            <div class="flex items-center space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-transparent <?= $is_today ? 'border-red-300 dark:border-red-900/50 bg-red-50 dark:bg-red-900/10' : 'hover:border-sakura-200 dark:hover:border-gray-600 transition' ?>">
                                <div class="flex-shrink-0 w-12 text-center bg-white dark:bg-gray-700 rounded-lg shadow-sm border border-gray-100 dark:border-gray-600 overflow-hidden">
                                    <div class="text-[10px] uppercase font-bold bg-sakura-500 text-white py-0.5"><?= $month ?></div>
                                    <div class="text-lg font-black text-gray-800 dark:text-white py-1"><?= $day ?></div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-sm text-gray-800 dark:text-white truncate" title="<?= htmlspecialchars($quiz['title']) ?>"><?= htmlspecialchars($quiz['title']) ?></h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center mt-0.5">
                                        <i class="far fa-clock mr-1"></i> <?= $time ?> 
                                        <?php if($is_today): ?>
                                            <span class="ml-2 text-[10px] text-red-500 font-bold animate-pulse">HARI INI!</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-6">
                            <i class="far fa-calendar-check text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Belum ada jadwal kuis.</p>
                            <p class="text-xs text-gray-400 mt-1">Anda bisa bersantai atau baca materi.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php
            // Fetch recent badges
            $stmtBadges = $db->prepare("
                SELECT b.name, b.icon_path, ub.earned_at 
                FROM user_badges ub 
                JOIN badges b ON ub.badge_id = b.id 
                WHERE ub.user_id = ? 
                ORDER BY ub.earned_at DESC LIMIT 3
            ");
            $stmtBadges->execute([$_SESSION['user_id']]);
            $recent_badges = $stmtBadges->fetchAll();
            ?>
            <div class="glass p-6 rounded-2xl">
                <h3 class="font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-medal text-yellow-500 mr-2"></i> Pencapaian
                </h3>
                
                <?php if(!empty($recent_badges)): ?>
                    <div class="space-y-3 mb-4">
                        <?php foreach($recent_badges as $badge): ?>
                            <div class="flex items-center gap-3 p-3 bg-white/50 dark:bg-gray-800/50 rounded-xl border border-gray-100 dark:border-gray-700">
                                <div class="w-10 h-10 rounded-full bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center text-xl text-yellow-600 dark:text-yellow-400">
                                    <?php if (strpos($badge['icon_path'], 'fa-') !== false): ?>
                                        <i class="<?= htmlspecialchars($badge['icon_path']) ?>"></i>
                                    <?php else: ?>
                                        <img src="<?= APP_URL ?>/assets/images/badges/<?= htmlspecialchars($badge['icon_path']) ?>" alt="icon" class="w-6 h-6 object-contain">
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="font-bold text-sm text-gray-800 dark:text-white"><?= htmlspecialchars($badge['name']) ?></p>
                                    <p class="text-xs text-gray-500"><?= date('d M Y', strtotime($badge['earned_at'])) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-6 text-gray-500 dark:text-gray-400">
                        <i class="fas fa-lock text-3xl mb-2 opacity-50"></i>
                        <p class="text-sm">Belum ada badge.</p>
                    </div>
                <?php endif; ?>
                
                <div class="text-center">
                    <a href="badges/index.php" class="text-sakura-500 text-xs font-bold hover:underline inline-block">Lihat Semua Badge & Misi</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
