<?php
// includes/navbar.php
$avatar = isset($_SESSION['avatar']) && !empty($_SESSION['avatar']) ? $_SESSION['avatar'] : 'default.png';
$username = $_SESSION['username'] ?? 'User';
$role = $_SESSION['role'] ?? 'user';
?>
<header class="h-20 glass z-10 flex items-center justify-between px-6 border-b border-gray-200 dark:border-gray-700 transition-colors duration-300 dark:bg-gray-800">
    <div class="flex items-center">
        <button id="mobile-menu-btn" class="md:hidden text-gray-500 hover:text-sakura-500 transition mr-4">
            <i class="fas fa-bars text-xl"></i>
        </button>
        <h1 class="text-xl font-bold text-gray-800 dark:text-white capitalize hidden sm:block">
            <?= isset($page_title) ? $page_title : 'Dashboard' ?>
        </h1>
    </div>

    <div class="flex items-center space-x-4">
        <!-- Dark Mode Toggle -->
        <button id="theme-toggle" class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-300 hover:text-sakura-500 transition">
            <i class="fas fa-moon dark:hidden"></i>
            <i class="fas fa-sun hidden dark:block text-yellow-400"></i>
        </button>

        <!-- User Dropdown (Simulated with hover for now) -->
        <div class="relative group cursor-pointer">
            <div class="flex items-center space-x-3">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold text-gray-800 dark:text-white"><?= htmlspecialchars($username) ?></p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 capitalize"><?= htmlspecialchars($role) ?></p>
                </div>
                <div class="w-10 h-10 rounded-full border-2 border-sakura-400 overflow-hidden">
                    <img src="<?= APP_URL ?>/assets/images/avatars/<?= htmlspecialchars($avatar) ?>" alt="Avatar" class="w-full h-full object-cover">
                </div>
            </div>
            
            <!-- Dropdown Menu -->
            <div class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <div class="p-2">
                    <?php if($role === 'user'): ?>
                        <a href="<?= APP_URL ?>/user/profile.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-500/20 hover:text-sakura-500 rounded-lg">
                            <i class="fas fa-user mr-2"></i> Profil
                        </a>
                        <a href="<?= APP_URL ?>/user/edit-profile.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-500/20 hover:text-sakura-500 rounded-lg">
                            <i class="fas fa-cog mr-2"></i> Pengaturan
                        </a>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/admin/settings.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-500/20 hover:text-sakura-500 rounded-lg">
                            <i class="fas fa-cog mr-2"></i> Pengaturan
                        </a>
                    <?php endif; ?>
                    <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                    <a href="<?= APP_URL ?>/auth/logout.php" class="block px-4 py-2 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
