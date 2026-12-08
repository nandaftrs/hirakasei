<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireLogin();

$page_title = 'Profil Pengguna';
include '../includes/header.php';

// Fetch full user data
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Fetch recent activity
$stmtAct = $db->prepare("
    (SELECT 'material' as type, m.title as name, up.completed_at as date 
     FROM user_progress up JOIN materials m ON up.material_id = m.id 
     WHERE up.user_id = ? AND up.status = 'completed')
    UNION ALL
    (SELECT 'quiz' as type, q.title as name, uq.completed_at as date 
     FROM user_quiz_results uq JOIN quizzes q ON uq.quiz_id = q.id 
     WHERE uq.user_id = ? AND uq.is_passed = 1)
    ORDER BY date DESC LIMIT 5
");
$stmtAct->execute([$user['id'], $user['id']]);
$activities = $stmtAct->fetchAll();

// Fetch Badges
$stmtBadges = $db->prepare("
    SELECT b.name, b.icon_path, ub.earned_at 
    FROM user_badges ub 
    JOIN badges b ON ub.badge_id = b.id 
    WHERE ub.user_id = ? 
    ORDER BY ub.earned_at DESC LIMIT 6
");
$stmtBadges->execute([$user['id']]);
$user_badges = $stmtBadges->fetchAll();
?>

<div class="max-w-4xl mx-auto space-y-6">
    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['success'] ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="glass p-8 rounded-3xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-full h-32 bg-gradient-to-r from-sakura-300 to-sakura-500 z-0"></div>
        
        <div class="relative z-10 pt-16 flex flex-col md:flex-row items-center md:items-start gap-8">
            <!-- Avatar -->
            <div class="relative group">
                <div class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 shadow-xl overflow-hidden bg-white">
                    <img src="<?= APP_URL ?>/assets/images/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="w-full h-full object-cover">
                </div>
                <a href="edit-profile.php" class="absolute bottom-0 right-0 w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center border-2 border-white dark:border-gray-800 hover:bg-blue-600 transition shadow-lg" title="Edit Profil">
                    <i class="fas fa-camera"></i>
                </a>
            </div>

            <!-- User Info -->
            <div class="flex-1 text-center md:text-left mt-8 md:mt-10">
                <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white"><?= htmlspecialchars($user['username']) ?></h2>
                <p class="text-gray-500 dark:text-gray-400 mb-4"><?= htmlspecialchars($user['email']) ?></p>
                
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    <div class="px-4 py-2 bg-sakura-50 dark:bg-sakura-900/30 rounded-xl border border-sakura-100 dark:border-sakura-800">
                        <p class="text-xs text-sakura-600 dark:text-sakura-400 font-bold uppercase">Level</p>
                        <p class="text-xl font-black text-sakura-500"><?= $user['level'] ?></p>
                    </div>
                    <div class="px-4 py-2 bg-yellow-50 dark:bg-yellow-900/30 rounded-xl border border-yellow-100 dark:border-yellow-800">
                        <p class="text-xs text-yellow-600 dark:text-yellow-400 font-bold uppercase">XP</p>
                        <p class="text-xl font-black text-yellow-500"><?= number_format($user['xp']) ?></p>
                    </div>
                    <div class="px-4 py-2 bg-orange-50 dark:bg-orange-900/30 rounded-xl border border-orange-100 dark:border-orange-800">
                        <p class="text-xs text-orange-600 dark:text-orange-400 font-bold uppercase">Streak</p>
                        <p class="text-xl font-black text-orange-500"><?= $user['streak'] ?> <i class="fas fa-fire text-sm"></i></p>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 md:mt-0">
                <a href="edit-profile.php" class="px-6 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-bold rounded-xl transition inline-flex items-center">
                    <i class="fas fa-cog mr-2"></i> Pengaturan
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Recent Activity -->
        <div class="glass p-6 rounded-2xl">
            <h3 class="font-bold text-gray-800 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-700 pb-2">Aktivitas Terakhir</h3>
            <div class="space-y-4">
                <?php foreach($activities as $act): ?>
                    <div class="flex items-start">
                        <div class="w-10 h-10 rounded-full <?= $act['type'] === 'material' ? 'bg-blue-100 text-blue-500' : 'bg-green-100 text-green-500' ?> flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas <?= $act['type'] === 'material' ? 'fa-book-reader' : 'fa-check-double' ?>"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-800 dark:text-gray-200">
                                <?= $act['type'] === 'material' ? 'Menyelesaikan materi' : 'Lulus kuis' ?> 
                                <span class="font-bold">"<?= htmlspecialchars($act['name']) ?>"</span>
                            </p>
                            <p class="text-xs text-gray-500"><?= date('d M Y, H:i', strtotime($act['date'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if(empty($activities)): ?>
                    <p class="text-gray-500 text-sm text-center py-4">Belum ada aktivitas.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Badges -->
        <div class="glass p-6 rounded-2xl">
            <h3 class="font-bold text-gray-800 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-700 pb-2 flex items-center justify-between">
                <span>Koleksi Badge</span>
                <a href="badges/index.php" class="text-xs text-sakura-500 hover:underline">Lihat Semua</a>
            </h3>
            
            <?php if(!empty($user_badges)): ?>
                <div class="grid grid-cols-3 gap-4 text-center">
                    <?php foreach($user_badges as $badge): ?>
                        <div>
                            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-yellow-100 to-yellow-200 dark:from-yellow-900/40 dark:to-orange-900/40 rounded-full flex items-center justify-center text-3xl mb-2 shadow-inner text-yellow-600 dark:text-yellow-400">
                                <?php if (strpos($badge['icon_path'], 'fa-') !== false): ?>
                                    <i class="<?= htmlspecialchars($badge['icon_path']) ?>"></i>
                                <?php else: ?>
                                    <img src="<?= APP_URL ?>/assets/images/badges/<?= htmlspecialchars($badge['icon_path']) ?>" alt="icon" class="w-8 h-8 object-contain">
                                <?php endif; ?>
                            </div>
                            <p class="text-[10px] font-bold text-gray-700 dark:text-gray-300 leading-tight"><?= htmlspecialchars($badge['name']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-6">
                    <div class="w-16 h-16 mx-auto bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center text-2xl text-gray-400 mb-2 shadow-inner">
                        <i class="fas fa-lock"></i>
                    </div>
                    <p class="text-sm text-gray-500">Belum ada badge.</p>
                    <p class="text-xs text-gray-400 mt-1">Terus belajar untuk membuka badge perdanamu!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
