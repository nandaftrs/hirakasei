<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireAdmin();
require_once '../functions/admin_charts.php';
$monthlyQuizActivity = hkAdminQuizMonthlyActivity($db, 6);
$maxQuizActivity = max(1, ...array_column($monthlyQuizActivity, 'attempts'));

$page_title = 'Dashboard Admin';
include '../includes/header.php';

// Get statistics
$stats = [
    'users' => $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
    'vocabularies' => $db->query("SELECT COUNT(*) FROM vocabularies")->fetchColumn(),
    'quizzes' => $db->query("SELECT COUNT(*) FROM quizzes")->fetchColumn(),
    'forums' => $db->query("SELECT COUNT(*) FROM forums")->fetchColumn(),
    'completed_materials' => $db->query("SELECT COUNT(*) FROM user_progress WHERE status='completed'")->fetchColumn(),
    'quiz_attempts' => $db->query("SELECT COUNT(*) FROM user_quiz_results")->fetchColumn(),
];

// Get recent users
$recent_users = $db->query("SELECT id, username, email, created_at FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Ringkasan Sistem</h2>
        <a href="reports.php" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition">
            <i class="fas fa-download mr-2"></i> Lihat Laporan
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass p-6 rounded-2xl border-l-4 border-sakura-400">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Total Pembelajar</p>
                    <p class="text-3xl font-black text-gray-800 dark:text-white mt-1"><?= $stats['users'] ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-sakura-100 text-sakura-500 flex items-center justify-center text-xl">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-2xl border-l-4 border-blue-400">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Total Kosakata</p>
                    <p class="text-3xl font-black text-gray-800 dark:text-white mt-1"><?= $stats['vocabularies'] ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-500 flex items-center justify-center text-xl">
                    <i class="fas fa-language"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-2xl border-l-4 border-purple-400">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Total Kuis</p>
                    <p class="text-3xl font-black text-gray-800 dark:text-white mt-1"><?= $stats['quizzes'] ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-purple-100 text-purple-500 flex items-center justify-center text-xl">
                    <i class="fas fa-question-circle"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-2xl border-l-4 border-green-400">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Diskusi Forum</p>
                    <p class="text-3xl font-black text-gray-800 dark:text-white mt-1"><?= $stats['forums'] ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-100 text-green-500 flex items-center justify-center text-xl">
                    <i class="fas fa-comments"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik jumlah percobaan kuis bulanan; dihitung langsung dari database. -->
    <section class="glass rounded-2xl p-5 md:p-6" aria-labelledby="activity-quiz-heading">
        <div class="flex flex-wrap justify-between gap-2 items-center mb-5">
            <div>
                <h3 id="activity-quiz-heading" class="font-extrabold text-gray-800 dark:text-white text-lg">Aktivitas Kuis per Bulan</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Jumlah percobaan kuis pembelajar selama enam bulan terakhir; termasuk pengulangan.</p>
            </div>
            <span class="text-xs font-bold rounded-full bg-sakura-50 dark:bg-sakura-500/20 text-sakura-600 dark:text-sakura-300 px-3 py-1.5">6 bulan terakhir</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 items-end">
            <?php foreach ($monthlyQuizActivity as $point): ?>
                <?php $barPct = $point['attempts'] > 0 ? max(8, round(100 * $point['attempts'] / $maxQuizActivity)) : 0; ?>
                <div class="flex flex-col items-center gap-2 min-w-0" aria-label="<?= htmlspecialchars($point['label'], ENT_QUOTES, 'UTF-8') ?>: <?= (int)$point['attempts'] ?> percobaan">
                    <span class="text-xs font-bold text-gray-700 dark:text-gray-200"><?= (int)$point['attempts'] ?></span>
                    <div class="w-full max-w-[84px] h-36 rounded-xl bg-sakura-50 dark:bg-gray-700/50 flex items-end overflow-hidden" aria-hidden="true">
                        <div class="w-full rounded-t-xl bg-gradient-to-t from-sakura-500 to-sakura-300" style="height: <?= (int)$barPct ?>%"></div>
                    </div>
                    <span class="text-center text-xs font-bold text-gray-500 dark:text-gray-400"><?= htmlspecialchars($point['label'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-4">Sumber: tabel user_quiz_results. Grafik menggambarkan aktivitas, bukan jumlah pembelajar unik atau peningkatan kemampuan bahasa.</p>
    </section>

    <!-- Ringkasan progres & evaluasi; data seluruh waktu -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="reports.php" class="glass p-5 rounded-2xl flex justify-between items-center group hover:border-sakura-200 transition">
            <div>
                <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Materi Diselesaikan (Seluruh Pembelajar)</p>
                <p class="text-2xl font-black text-gray-800 dark:text-white mt-1"><?= number_format((int)$stats['completed_materials'], 0, ',', '.') ?></p>
            </div>
            <i class="fas fa-book-reader text-2xl text-sakura-500"></i>
        </a>
        <a href="quizzes/results.php" class="glass p-5 rounded-2xl flex justify-between items-center group hover:border-sakura-200 transition">
            <div>
                <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Total Percobaan Kuis</p>
                <p class="text-2xl font-black text-gray-800 dark:text-white mt-1"><?= number_format((int)$stats['quiz_attempts'], 0, ',', '.') ?></p>
            </div>
            <i class="fas fa-poll text-2xl text-lavender-500"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users Table -->
        <div class="glass rounded-2xl overflow-hidden flex flex-col">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 dark:text-white">Pendaftar Terbaru</h3>
                <a href="users/index.php" class="text-sm text-sakura-500 hover:underline">Lihat Semua</a>
            </div>
            <div class="flex-1 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold">Username</th>
                            <th class="p-4 font-bold">Email</th>
                            <th class="p-4 font-bold">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <?php foreach($recent_users as $u): ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                            <td class="p-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-sakura-100 text-sakura-600 flex items-center justify-center font-bold text-xs mr-3">
                                        <?= strtoupper(substr($u['username'], 0, 1)) ?>
                                    </div>
                                    <span class="font-semibold text-gray-800 dark:text-gray-200"><?= htmlspecialchars($u['username']) ?></span>
                                </div>
                            </td>
                            <td class="p-4 text-sm text-gray-600 dark:text-gray-400"><?= htmlspecialchars($u['email']) ?></td>
                            <td class="p-4 text-sm text-gray-600 dark:text-gray-400"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($recent_users)): ?>
                        <tr>
                            <td colspan="3" class="p-4 text-center text-gray-500">Belum ada pengguna.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="glass p-6 rounded-2xl">
            <h3 class="font-bold text-gray-800 dark:text-white mb-6">Aksi Cepat</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="vocabulary/create.php" class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl flex flex-col items-center justify-center text-center hover:bg-sakura-50 dark:hover:bg-sakura-900/20 hover:border-sakura-300 transition group">
                    <i class="fas fa-language text-2xl text-gray-400 group-hover:text-sakura-500 mb-2 transition"></i>
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Tambah Kosakata</span>
                </a>
                <a href="quizzes/create.php" class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl flex flex-col items-center justify-center text-center hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:border-blue-300 transition group">
                    <i class="fas fa-puzzle-piece text-2xl text-gray-400 group-hover:text-blue-500 mb-2 transition"></i>
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Buat Kuis</span>
                </a>
                <a href="badges/create.php" class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl flex flex-col items-center justify-center text-center hover:bg-yellow-50 dark:hover:bg-yellow-900/20 hover:border-yellow-300 transition group">
                    <i class="fas fa-medal text-2xl text-gray-400 group-hover:text-yellow-500 mb-2 transition"></i>
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Tambah Badge</span>
                </a>
                <a href="users/index.php" class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl flex flex-col items-center justify-center text-center hover:bg-purple-50 dark:hover:bg-purple-900/20 hover:border-purple-300 transition group">
                    <i class="fas fa-user-cog text-2xl text-gray-400 group-hover:text-purple-500 mb-2 transition"></i>
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Kelola Pengguna</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
