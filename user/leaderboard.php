<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireLogin();

$page_title = 'Papan Peringkat';
include '../includes/header.php';

// Fetch top 50 users ordered by XP then Level
$stmt = $db->query("
    SELECT id, username, avatar, xp, level 
    FROM users 
    WHERE role = 'user' 
    ORDER BY xp DESC, level DESC 
    LIMIT 50
");
$leaderboard = $stmt->fetchAll();

// Find current user's rank
$current_user_rank = 0;
foreach ($leaderboard as $index => $user) {
    if ($user['id'] == $_SESSION['user_id']) {
        $current_user_rank = $index + 1;
        break;
    }
}
?>

<div class="max-w-4xl mx-auto space-y-8">
    <div class="text-center mb-10">
        <h2 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 mb-4 tracking-tight">
            Hall of Fame 🏆
        </h2>
        <p class="text-gray-600 dark:text-gray-300">Peringkat 50 besar siswa dengan XP tertinggi. Terus belajar dan raih puncak klasemen!</p>
    </div>

    <!-- Leaderboard List -->
    <div class="glass rounded-3xl overflow-hidden shadow-sm">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex justify-between items-center">
            <h3 class="font-bold text-gray-800 dark:text-white">Klasemen Siswa</h3>
            <?php if($current_user_rank > 0): ?>
                <span class="text-sm font-semibold bg-sakura-100 text-sakura-600 dark:bg-sakura-900/30 dark:text-sakura-400 px-3 py-1 rounded-full">
                    Peringkat Anda: #<?= $current_user_rank ?>
                </span>
            <?php endif; ?>
        </div>
        
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            <?php foreach($leaderboard as $index => $user): 
                $is_current = $user['id'] == $_SESSION['user_id'];
                
                // Determine medal for top 3
                $medal_icon = '';
                $rank_style = 'text-gray-400 dark:text-gray-500';
                if ($index === 0) {
                    $medal_icon = '<i class="fas fa-medal text-yellow-400 text-2xl drop-shadow-md"></i>';
                    $rank_style = 'text-yellow-500 font-black';
                } elseif ($index === 1) {
                    $medal_icon = '<i class="fas fa-medal text-gray-400 text-2xl drop-shadow-md"></i>';
                    $rank_style = 'text-gray-500 font-black';
                } elseif ($index === 2) {
                    $medal_icon = '<i class="fas fa-medal text-orange-400 text-2xl drop-shadow-md"></i>';
                    $rank_style = 'text-orange-500 font-black';
                }
            ?>
                <div class="flex items-center justify-between p-4 md:p-6 transition hover:bg-gray-50 dark:hover:bg-gray-800/50 <?= $is_current ? 'bg-sakura-50/50 dark:bg-sakura-900/10' : '' ?>">
                    <div class="flex items-center space-x-4 md:space-x-6">
                        <div class="w-10 text-center flex flex-col justify-center items-center">
                            <?php if ($medal_icon): ?>
                                <?= $medal_icon ?>
                            <?php else: ?>
                                <span class="text-lg font-bold <?= $rank_style ?>"><?= $index + 1 ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="relative">
                            <img src="<?= APP_URL ?>/assets/images/avatars/<?= htmlspecialchars($user['avatar']) ?>" class="w-12 h-12 rounded-full object-cover border-2 <?= $index === 0 ? 'border-yellow-400' : ($index === 1 ? 'border-gray-400' : ($index === 2 ? 'border-orange-400' : 'border-gray-200 dark:border-gray-600')) ?>">
                        </div>
                        <div>
                            <div class="flex items-center">
                                <h4 class="font-bold text-gray-800 dark:text-white text-lg <?= $is_current ? 'text-sakura-600 dark:text-sakura-400' : '' ?>">
                                    <?= htmlspecialchars($user['username']) ?>
                                </h4>
                                <?php if($is_current): ?>
                                    <span class="ml-2 text-[10px] uppercase font-bold tracking-wider bg-sakura-500 text-white px-2 py-0.5 rounded-full shadow-sm">Anda</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 font-semibold">Level <?= $user['level'] ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="font-black text-gray-700 dark:text-gray-200 text-xl <?= $index === 0 ? 'text-yellow-600 dark:text-yellow-400' : '' ?>"><?= number_format($user['xp']) ?></span>
                        <span class="text-xs text-gray-400 font-bold ml-1 uppercase">XP</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
