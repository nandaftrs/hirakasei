<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireAdmin();

$page_title = 'Pengaturan Sistem';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['success'] = "Pengaturan berhasil disimpan! (Demo Mode)";
}
?>

<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Pengaturan Global</h2>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['success'] ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="glass p-8 rounded-3xl">
        <form action="" method="POST" class="space-y-6">
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2">Umum</h3>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nama Aplikasi</label>
                    <input type="text" name="app_name" value="<?= APP_NAME ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-gray-500" readonly>
                    <p class="text-xs text-gray-500 mt-1">Ubah di file config/constants.php</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">URL Sistem</label>
                    <input type="text" value="<?= APP_URL ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-gray-500" readonly>
                </div>
            </div>

            <div class="space-y-4 pt-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2">Gamifikasi & Leveling</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">XP per Materi Selesai</label>
                        <input type="number" name="xp_material" value="<?= XP_PER_MATERIAL ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-gray-500" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">XP per Post Forum</label>
                        <input type="number" name="xp_forum" value="<?= XP_PER_FORUM_POST ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-gray-500" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Level Multiplier</label>
                        <input type="number" name="lvl_mult" value="<?= LEVEL_MULTIPLIER ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-gray-500" readonly>
                        <p class="text-xs text-gray-500 mt-1">XP dibutuhkan untuk naik level = Level Saat Ini x Multiplier</p>
                    </div>
                </div>
            </div>

            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 p-4 rounded-xl text-sm text-yellow-700 dark:text-yellow-400">
                <i class="fas fa-info-circle mr-2"></i> Pengaturan saat ini dikunci pada level <i>hardcode</i> di file <code>config/constants.php</code>. Fitur dinamis database akan segera hadir.
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-8 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30">
                    Simpan (Demo)
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
