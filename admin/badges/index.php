<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();
require_once '../../functions/csrf.php';

$page_title = 'Kelola Badges';
include '../../includes/header.php';

// Fetch badges
$badges = $db->query("SELECT * FROM badges ORDER BY created_at DESC")->fetchAll();
?>

<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Badges & Achievements</h2>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl" role="alert">
            <?= htmlspecialchars((string) $_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= htmlspecialchars((string) $_SESSION['success'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Add Badge -->
        <div class="lg:col-span-1">
            <div class="glass p-6 rounded-2xl sticky top-24">
                <h3 class="font-bold text-gray-800 dark:text-white mb-4">Buat Badge Baru</h3>
                <form action="store.php" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(hirakaseiCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Badge</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Deskripsi</label>
                        <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Icon FontAwesome Class</label>
                        <input type="text" name="icon_path" required placeholder="fas fa-star" value="fas fa-medal" class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Tipe Syarat</label>
                            <select name="requirement_type" class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-sm">
                                <option value="xp">Mencapai XP</option>
                                <option value="quiz">Total Lulus Kuis</option>
                                <option value="material">Materi Selesai</option>
                                <option value="streak">Hari Streak</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Nilai Syarat</label>
                            <input type="number" name="requirement_value" required min="1" value="10" class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-bold rounded-xl transition shadow-lg shadow-yellow-300/30 mt-4">
                        Simpan Badge
                    </button>
                </form>
            </div>
        </div>

        <!-- List Badges -->
        <div class="lg:col-span-2">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach($badges as $b): ?>
                <div class="glass p-5 rounded-2xl flex items-start gap-4 relative">
                    <form action="delete.php" method="POST" class="absolute top-3 right-3" onsubmit="return confirm('Hapus badge ini?');">
                        <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(hirakaseiCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="text-red-400 hover:text-red-600 transition" aria-label="Hapus badge <?= htmlspecialchars((string) $b['name'], ENT_QUOTES, 'UTF-8') ?>"><i class="fas fa-times"></i></button>
                    </form>
                    
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-yellow-300 to-yellow-500 text-white flex items-center justify-center text-2xl shrink-0 shadow-lg shadow-yellow-300/40">
                        <i class="<?= htmlspecialchars($b['icon_path']) ?>"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800 dark:text-white"><?= htmlspecialchars($b['name']) ?></h4>
                        <p class="text-xs text-gray-500 mb-2"><?= htmlspecialchars($b['description']) ?></p>
                        <span class="text-[10px] font-bold uppercase tracking-wide bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2 py-1 rounded">
                            Syarat: <?= $b['requirement_value'] ?> <?= $b['requirement_type'] ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if(empty($badges)): ?>
                <div class="col-span-full glass p-12 text-center rounded-2xl">
                    <i class="fas fa-medal text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Belum ada badge yang dibuat.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
