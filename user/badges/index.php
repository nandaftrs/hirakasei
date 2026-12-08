<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

if ($_SESSION['role'] === 'admin') {
    header("Location: ../../admin/dashboard.php");
    exit;
}

$page_title = 'Pencapaian & Badge';
include '../../includes/header.php';
require_once '../../functions/gamification.php';

$user_id = $_SESSION['user_id'];

// Cek dan berikan badge otomatis
checkAndGrantBadges($user_id, $db);

// Fetch all badges and whether the user has them
$stmt = $db->prepare("
    SELECT b.*, ub.earned_at 
    FROM badges b 
    LEFT JOIN user_badges ub ON b.id = ub.badge_id AND ub.user_id = ?
    ORDER BY b.requirement_value ASC, b.id ASC
");
$stmt->execute([$user_id]);
$all_badges = $stmt->fetchAll();

// Group badges
$earned_badges = [];
$locked_badges = [];

foreach($all_badges as $b) {
    if($b['earned_at']) {
        $earned_badges[] = $b;
    } else {
        $locked_badges[] = $b;
    }
}
?>

<div class="max-w-5xl mx-auto space-y-8 pb-10">
    <div class="glass p-8 rounded-3xl relative overflow-hidden text-center">
        <div class="absolute top-0 left-0 -mt-10 -ml-10 w-40 h-40 bg-yellow-200 rounded-full mix-blend-multiply filter blur-2xl opacity-50"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">Pencapaian Kamu 🏆</h2>
            <p class="text-gray-500 dark:text-gray-400 mb-6">Kumpulkan semua badge dengan menyelesaikan berbagai misi di Hirakasei!</p>
            
            <div class="inline-flex items-center space-x-6 bg-white/60 dark:bg-gray-800/60 backdrop-blur-md px-6 py-3 rounded-2xl border border-white/50 dark:border-gray-700">
                <div class="text-center">
                    <span class="block text-2xl font-black text-yellow-500"><?= count($earned_badges) ?></span>
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Terkumpul</span>
                </div>
                <div class="w-px h-8 bg-gray-300 dark:bg-gray-600"></div>
                <div class="text-center">
                    <span class="block text-2xl font-black text-gray-400"><?= count($locked_badges) ?></span>
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Terkunci</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Earned Badges -->
    <div>
        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
            <i class="fas fa-medal text-yellow-500 mr-2"></i> Badge Milikmu
        </h3>
        
        <?php if(!empty($earned_badges)): ?>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach($earned_badges as $badge): ?>
                    <div class="glass p-6 rounded-2xl text-center border-t-4 border-t-yellow-400 relative overflow-hidden group hover:-translate-y-1 transition duration-300">
                        <div class="absolute -right-4 -bottom-4 text-6xl opacity-5 group-hover:scale-110 transition duration-500">
                            <?php if (strpos($badge['icon_path'], 'fa-') !== false): ?>
                                <i class="<?= htmlspecialchars($badge['icon_path']) ?>"></i>
                            <?php else: ?>
                                <img src="<?= APP_URL ?>/assets/images/badges/<?= htmlspecialchars($badge['icon_path']) ?>" alt="" class="w-full h-full object-contain">
                            <?php endif; ?>
                        </div>
                        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-yellow-100 to-yellow-200 dark:from-yellow-900/40 dark:to-orange-900/40 rounded-full flex items-center justify-center text-3xl mb-3 shadow-inner text-yellow-600 dark:text-yellow-400">
                            <?php if (strpos($badge['icon_path'], 'fa-') !== false): ?>
                                <i class="<?= htmlspecialchars($badge['icon_path']) ?>"></i>
                            <?php else: ?>
                                <img src="<?= APP_URL ?>/assets/images/badges/<?= htmlspecialchars($badge['icon_path']) ?>" alt="icon" class="w-8 h-8 object-contain">
                            <?php endif; ?>
                        </div>
                        <h4 class="font-bold text-gray-800 dark:text-white mb-1 leading-tight"><?= htmlspecialchars($badge['name']) ?></h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2"><?= htmlspecialchars($badge['description']) ?></p>
                        <span class="inline-block px-2 py-1 bg-yellow-50 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 text-[10px] font-bold rounded-lg uppercase">
                            Diperoleh: <?= date('d M Y', strtotime($badge['earned_at'])) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="glass p-8 rounded-2xl text-center border border-dashed border-gray-300 dark:border-gray-700">
                <i class="fas fa-box-open text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                <p class="text-gray-500 font-medium">Kamu belum mengumpulkan badge apapun.</p>
                <p class="text-sm text-gray-400 mt-1">Ayo kerjakan materi dan kuis untuk mendapatkannya!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Locked Badges -->
    <?php if(!empty($locked_badges)): ?>
    <div class="pt-6 border-t border-gray-200 dark:border-gray-800">
        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center opacity-80">
            <i class="fas fa-lock text-gray-400 mr-2"></i> Misi yang Belum Selesai
        </h3>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php foreach($locked_badges as $badge): ?>
                <div class="glass p-6 rounded-2xl text-center opacity-60 hover:opacity-100 transition duration-300 grayscale hover:grayscale-0">
                    <div class="w-14 h-14 mx-auto bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center text-2xl mb-3 border border-gray-200 dark:border-gray-700 text-gray-400">
                        <?php if (strpos($badge['icon_path'], 'fa-') !== false): ?>
                            <i class="<?= htmlspecialchars($badge['icon_path']) ?>"></i>
                        <?php else: ?>
                            <img src="<?= APP_URL ?>/assets/images/badges/<?= htmlspecialchars($badge['icon_path']) ?>" alt="icon" class="w-8 h-8 object-contain">
                        <?php endif; ?>
                    </div>
                    <h4 class="font-bold text-gray-700 dark:text-gray-300 mb-1 leading-tight"><?= htmlspecialchars($badge['name']) ?></h4>
                    <p class="text-xs text-gray-500 mb-2"><?= htmlspecialchars($badge['description']) ?></p>
                    
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        Syarat: <?= strtoupper($badge['requirement_type']) ?> <?= $badge['requirement_value'] ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php include '../../includes/footer.php'; ?>
