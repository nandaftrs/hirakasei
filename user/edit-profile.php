<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireLogin();

$page_title = 'Edit Profil';
include '../includes/header.php';

$stmt = $db->prepare("SELECT username, email, avatar FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<div class="max-w-2xl mx-auto space-y-6 pb-10">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Pengaturan Akun</h2>
        <a href="profile.php" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 transition">
            Kembali
        </a>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['error'] ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="glass p-8 rounded-3xl">
        <form action="update-profile.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            
            <!-- Avatar Upload -->
            <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-2xl bg-gray-50/50 dark:bg-gray-800/50">
                <div class="relative w-24 h-24 mb-4">
                    <img id="avatar-preview" src="<?= APP_URL ?>/assets/images/avatars/<?= htmlspecialchars($user['avatar']) ?>" class="w-full h-full rounded-full object-cover border-4 border-white dark:border-gray-700 shadow-md">
                </div>
                
                <label class="cursor-pointer px-4 py-2 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-sm font-semibold rounded-lg shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                    <i class="fas fa-upload mr-2"></i> Ganti Foto Profil
                    <input type="file" name="avatar" class="hidden" accept="image/jpeg, image/png, image/jpg" onchange="previewImage(this)">
                </label>
                <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG. Maks: 2MB.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required minlength="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition">
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Ubah Password <span class="text-sm font-normal text-gray-500">(Kosongkan jika tidak ingin mengubah)</span></h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Password Baru</label>
                        <input type="password" name="new_password" minlength="6" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition" placeholder="Minimal 6 karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" minlength="6" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-8 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include '../includes/footer.php'; ?>
