
<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireLogin();

// Token keamanan formulir
if (empty($_SESSION['profile_csrf'])) {
    $_SESSION['profile_csrf'] = bin2hex(random_bytes(32));
}

// Ambil data pengguna
$stmt = $db->prepare("
    SELECT username, email, avatar,
           leaderboard_alias, leaderboard_opt_in
    FROM users
    WHERE id = ?
");
$stmt->execute([(int) $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: ' . APP_URL . '/auth/logout.php');
    exit;
}

$isLearner = ($_SESSION['role'] ?? 'user') === 'user';

$page_title = 'Edit Profil';
include '../includes/header.php';
?>

<div class="max-w-2xl mx-auto space-y-6 pb-10">

    <!-- Header -->
    <div class="flex items-center justify-between gap-3">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            Pengaturan Akun
        </h2>

        <a
            href="profile.php"
            class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 transition"
        >
            Kembali
        </a>
    </div>

    <!-- Notifikasi error -->
    <?php if (isset($_SESSION['error'])): ?>
        <div
            class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl"
            role="alert"
        >
            <?= htmlspecialchars(
                (string) $_SESSION['error'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </div>

        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="glass p-5 sm:p-8 rounded-3xl">

        <form
            action="update-profile.php"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >

            <input
                type="hidden"
                name="profile_csrf"
                value="<?= htmlspecialchars(
                    $_SESSION['profile_csrf'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <!-- FOTO PROFIL -->
            <div
                class="flex flex-col items-center justify-center p-5 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-2xl bg-gray-50/50 dark:bg-gray-800/50"
            >

                <div class="relative w-24 h-24 mb-4">
                    <img
                        id="avatar-preview"
                        src="<?= htmlspecialchars(
                            rtrim(APP_URL, '/') .
                            '/assets/images/avatars/' .
                            rawurlencode(
                                basename(
                                    (string) (
                                        $user['avatar'] ?: 'default.png'
                                    )
                                )
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="Foto profil"
                        class="w-full h-full rounded-full object-cover border-4 border-white dark:border-gray-700 shadow-md"
                    >
                </div>

                <label
                    class="cursor-pointer px-4 py-2 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-sm font-semibold text-gray-700 dark:text-gray-200 rounded-lg shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 transition"
                >
                    <i class="fas fa-upload mr-2"></i>
                    Ganti Foto Profil

                    <input
                        type="file"
                        name="avatar"
                        class="hidden"
                        accept="image/jpeg,image/png"
                        onchange="previewImage(this)"
                    >
                </label>

                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                    Format JPG/PNG, maksimal 2 MB.
                </p>

            </div>

            <!-- INFORMASI AKUN -->
            <div class="space-y-4">

                <div>
                    <label
                        for="username"
                        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
                    >
                        Username
                    </label>

                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="<?= htmlspecialchars(
                            (string) $user['username'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        required
                        minlength="3"
                        maxlength="50"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition"
                    >
                </div>

                <div>
                    <label
                        for="email"
                        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
                    >
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars(
                            (string) $user['email'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        required
                        maxlength="100"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition"
                    >
                </div>

            </div>

            <!-- PENGATURAN PRIVASI LEADERBOARD -->
            <?php if ($isLearner): ?>

                <section
                    class="border-t border-gray-100 dark:border-gray-700 pt-6 space-y-4"
                    aria-labelledby="leaderboard-setting-title"
                >

                    <div>
                        <h3
                            id="leaderboard-setting-title"
                            class="text-lg font-bold text-gray-800 dark:text-white"
                        >
                            <i class="fas fa-user-shield text-sakura-500 mr-2"></i>
                            Privasi Papan Peringkat
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                            Keikutsertaan bersifat sukarela.
                            Secara bawaan akun Anda tidak ditampilkan
                            di papan peringkat.
                        </p>
                    </div>

                    <!-- Nama alias -->
                    <div>
                        <label
                            for="leaderboard_alias"
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
                        >
                            Nama Alias
                        </label>

                        <input
                            id="leaderboard_alias"
                            type="text"
                            name="leaderboard_alias"
                            maxlength="30"
                            minlength="3"
                            value="<?= htmlspecialchars(
                                (string) (
                                    $user['leaderboard_alias'] ?? ''
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            placeholder="Contoh: SakuraLearner"
                            autocomplete="off"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition"
                        >

                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">
                            Gunakan 3–30 karakter berupa huruf,
                            angka, spasi, garis bawah (_) atau
                            tanda hubung (-). Hindari nama asli,
                            email, dan nomor telepon.
                        </p>
                    </div>

                    <!-- Persetujuan opt-in -->
                    <label
                        class="flex items-start gap-3 p-4 rounded-2xl border border-sakura-100 dark:border-gray-700 bg-sakura-50/70 dark:bg-gray-800/60 cursor-pointer"
                    >

                        <input
                            type="checkbox"
                            name="leaderboard_opt_in"
                            value="1"
                            <?= (int) (
                                $user['leaderboard_opt_in'] ?? 0
                            ) === 1 ? 'checked' : '' ?>
                            class="w-5 h-5 mt-0.5 accent-pink-500 shrink-0"
                        >

                        <span class="text-sm text-gray-700 dark:text-gray-200 leading-6">

                            <strong class="block mb-1">
                                Saya bersedia tampil di papan peringkat
                            </strong>

                            Pengguna lain dapat melihat alias,
                            level, XP, dan peringkat saya.
                            Foto profil, username, dan email
                            tidak ditampilkan.

                            Saya dapat membatalkan persetujuan
                            kapan saja melalui pengaturan ini.

                        </span>

                    </label>

                </section>

            <?php endif; ?>


            <!-- PASSWORD -->
            <div class="pt-6 border-t border-gray-100 dark:border-gray-700">

                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">
                    Ubah Password

                    <span class="text-sm font-normal text-gray-500">
                        (Kosongkan jika tidak ingin mengubah)
                    </span>
                </h3>

                <div class="space-y-4">

                    <div>
                        <label
                            for="new_password"
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
                        >
                            Password Baru
                        </label>

                        <input
                            id="new_password"
                            type="password"
                            name="new_password"
                            minlength="6"
                            autocomplete="new-password"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition"
                            placeholder="Minimal 6 karakter"
                        >
                    </div>

                    <div>
                        <label
                            for="confirm_password"
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"
                        >
                            Konfirmasi Password Baru
                        </label>

                        <input
                            id="confirm_password"
                            type="password"
                            name="confirm_password"
                            minlength="6"
                            autocomplete="new-password"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition"
                            placeholder="Ulangi password baru"
                        >
                    </div>

                </div>

            </div>

            <!-- SIMPAN -->
            <div class="flex justify-end pt-4">

                <button
                    type="submit"
                    class="w-full sm:w-auto px-8 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30"
                >
                    <i class="fas fa-save mr-2"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            document.getElementById('avatar-preview').src =
                e.target.result;
        };

        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include '../includes/footer.php'; ?>
