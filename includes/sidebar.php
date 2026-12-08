<?php
// includes/sidebar.php
$uri = $_SERVER['REQUEST_URI'];
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$base_url = APP_URL . ($is_admin ? '/admin' : '/user');

function isActive($path) {
    global $uri;
    // Check if the path is in the URI. For dashboard, make sure it's an exact match or ends with it
    if ($path === '/dashboard.php') {
        return strpos($uri, '/dashboard.php') !== false;
    }
    return strpos($uri, $path) !== false;
}

$activeClass = 'bg-sakura-50 text-sakura-500 dark:bg-sakura-500/20 dark:text-sakura-300 font-bold shadow-sm border border-sakura-100 dark:border-sakura-500/30';
$inactiveClass = 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 border border-transparent';
?>
<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-40 md:hidden opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out"></div>

<aside id="sidebar" class="fixed md:relative top-0 left-0 w-64 h-full glass shadow-xl flex flex-col z-50 transform -translate-x-full md:translate-x-0 transition-all duration-300 ease-in-out dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700">
    <div class="h-20 flex items-center justify-between border-b border-gray-200 dark:border-gray-700 px-6">
        <a href="<?= APP_URL ?>" class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-sakura-400 to-sakura-600 dark:from-sakura-300 dark:to-sakura-500 hover:scale-105 transition transform block">
            🌸 Hirakasei
        </a>
        <button id="close-sidebar-btn" class="md:hidden text-gray-400 hover:text-sakura-500 transition focus:outline-none">
            <i class="fas fa-times text-2xl"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
        <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Menu Utama</p>
        
        <a href="<?= $base_url ?>/dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/dashboard.php') ? $activeClass : $inactiveClass ?>">
            <i class="fas fa-home w-5 text-center"></i>
            <span>Dashboard</span>
        </a>

        <?php if($is_admin): ?>
            <!-- Admin Menu -->
            <a href="<?= $base_url ?>/users/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/users/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-users w-5 text-center"></i>
                <span>Kelola Pengguna</span>
            </a>
            
            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-2">Pembelajaran</p>
            <a href="<?= $base_url ?>/quizzes/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/quizzes/index.php') || isActive('/quizzes/edit.php') || isActive('/quizzes/create.php') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-question-circle w-5 text-center"></i>
                <span>Kuis & Soal</span>
            </a>
            <a href="<?= $base_url ?>/quizzes/results.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/quizzes/results.php') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-poll w-5 text-center"></i>
                <span>Hasil Kuis Pembelajar</span>
            </a>
            <a href="<?= $base_url ?>/flashcards/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/flashcards/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-clone w-5 text-center"></i>
                <span>Kelola Flashcard</span>
            </a>
            <a href="<?= $base_url ?>/vocabulary/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/vocabulary/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-spell-check w-5 text-center"></i>
                <span>Kelola Kosakata</span>
            </a>
            <a href="<?= $base_url ?>/materials/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/materials/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-book w-5 text-center"></i>
                <span>Kelola Materi</span>
            </a>
            
            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-2">Interaksi & Gamifikasi</p>
            <a href="<?= $base_url ?>/forums/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/forums/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-comments w-5 text-center"></i>
                <span>Moderasi Forum</span>
            </a>
            <a href="<?= $base_url ?>/badges/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/badges/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-medal w-5 text-center"></i>
                <span>Badges & Achievement</span>
            </a>
            <a href="<?= $base_url ?>/notifications.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/notifications.php') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-bell w-5 text-center"></i>
                <span>Notifikasi Global</span>
            </a>

            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-2">Sistem</p>
            <a href="<?= $base_url ?>/reports.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/reports.php') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-chart-line w-5 text-center"></i>
                <span>Laporan (Reports)</span>
            </a>
            <a href="<?= $base_url ?>/settings.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/settings.php') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-cog w-5 text-center"></i>
                <span>Pengaturan Sistem</span>
            </a>

        <?php else: ?>
            <!-- User Menu -->
            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-2">Belajar</p>
            <a href="<?= $base_url ?>/materials/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/materials/index.php') || isActive('/materials/detail.php') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-book-open w-5 text-center"></i>
                <span>Materi Bab</span>
            </a>
            <a href="<?= $base_url ?>/materials/hiragana.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/materials/hiragana.php') ? $activeClass : $inactiveClass ?>">
                <span class="font-black w-5 text-center">あ</span>
                <span>Hiragana</span>
            </a>
            <a href="<?= $base_url ?>/materials/katakana.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/materials/katakana.php') ? $activeClass : $inactiveClass ?>">
                <span class="font-black w-5 text-center">ア</span>
                <span>Katakana</span>
            </a>
            <a href="<?= $base_url ?>/materials/kanji.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/materials/kanji.php') ? $activeClass : $inactiveClass ?>">
                <span class="font-black w-5 text-center">漢</span>
                <span>Kanji (N5)</span>
            </a>

            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-2">Aktivitas</p>
            <a href="<?= $base_url ?>/flashcards/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/flashcards/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-clone w-5 text-center"></i>
                <span>Flashcards</span>
            </a>
            <a href="<?= $base_url ?>/quiz/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/quiz/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-gamepad w-5 text-center"></i>
                <span>Kuis & Tantangan</span>
            </a>
            <a href="<?= $base_url ?>/forum/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/forum/') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-comments w-5 text-center"></i>
                <span>Forum Diskusi</span>
            </a>
            <a href="<?= $base_url ?>/leaderboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?= isActive('/leaderboard.php') ? $activeClass : $inactiveClass ?>">
                <i class="fas fa-trophy w-5 text-center"></i>
                <span>Papan Peringkat</span>
            </a>
        <?php endif; ?>
    </div>
    
    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
        <a href="<?= APP_URL ?>/auth/logout.php" class="flex items-center space-x-3 px-4 py-3 text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-xl transition font-semibold">
            <i class="fas fa-sign-out-alt w-5 text-center"></i>
            <span>Keluar</span>
        </a>
    </div>
</aside>
