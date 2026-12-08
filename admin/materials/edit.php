<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();
require_once '../../functions/csrf.php';
require_once '../../functions/material_admin.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Fetch the material
$stmt = $db->prepare("SELECT * FROM materials WHERE id = ?");
$stmt->execute([$id]);
$material = $stmt->fetch();

if (!$material) {
    $_SESSION['error'] = "Materi bab tidak ditemukan.";
    header("Location: index.php");
    exit;
}

// Fetch categories for the select dropdown
$categories = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$page_title = 'Edit Materi Pembelajaran';
include '../../includes/header.php';
?>

<div class="space-y-6 max-w-4xl mx-auto">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Materi Pembelajaran</h2>
        <a href="index.php" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= hkEscape($_SESSION['error']) ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="glass p-6 md:p-8 rounded-3xl shadow-sm">
        <form action="update.php" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(hirakaseiCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id" value="<?= $material['id'] ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Judul Materi</label>
                    <input type="text" name="title" id="title" required value="<?= hkEscape($material['title']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="contoh: Partikel Dasar (Wa, Ga, O)">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Slug (URL)</label>
                    <input type="text" name="slug" id="slug" required value="<?= hkEscape($material['slug']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="contoh: partikel-dasar-wa-ga-o">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kategori</label>
                    <select name="category_id" id="category_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $material['category_id'] ? 'selected' : '' ?>><?= hkEscape($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Tipe Konten</label>
                    <select name="type" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="grammar" <?= $material['type'] === 'grammar' ? 'selected' : '' ?>>Grammar (Tata Bahasa)</option>
                        <option value="vocabulary" <?= $material['type'] === 'vocabulary' ? 'selected' : '' ?>>Vocabulary (Kosakata)</option>
                        <option value="hiragana" <?= $material['type'] === 'hiragana' ? 'selected' : '' ?>>Hiragana</option>
                        <option value="katakana" <?= $material['type'] === 'katakana' ? 'selected' : '' ?>>Katakana</option>
                        <option value="kanji" <?= $material['type'] === 'kanji' ? 'selected' : '' ?>>Kanji</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">XP Reward</label>
                    <input type="number" name="xp_reward" required min="10" max="500" value="<?= (int)$material['xp_reward'] ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="contoh: 50">
                </div>
            </div>

            <div class="rounded-2xl bg-purple-50 dark:bg-purple-900/20 border border-purple-100 dark:border-purple-800 p-5 space-y-3">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <label for="chapter_number" class="block text-sm font-bold text-gray-800 dark:text-gray-200">Nomor Bab (opsional)</label>
                    <a href="../categories/index.php" class="text-sm font-bold text-sakura-600 dark:text-sakura-400 hover:underline"><i class="fas fa-folder mr-1"></i> Kelola Kategori</a>
                </div>
                <input type="number" min="1" max="25" name="chapter_number" id="chapter_number" value="<?= isset($material['chapter_number']) && $material['chapter_number'] !== null ? (int)$material['chapter_number'] : '' ?>" class="w-full md:w-48 px-4 py-3 rounded-xl border border-purple-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="Contoh: 1">
                <p class="text-xs text-gray-600 dark:text-gray-300">Isi 1–25 hanya saat kategori <strong>Materi Per Bab — Minna no Nihongo I</strong> dipilih. Untuk kategori lain, nomor bab dikosongkan otomatis saat menyimpan. Nomor bab digunakan untuk urutan pelajaran, bukan jenis konten.</p>
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">Kategori mengelompokkan materi pada katalog; tipe konten adalah metadata untuk kompatibilitas sistem lama. Gunakan tipe <strong>Grammar</strong> untuk penjelasan pola kalimat dan <strong>Vocabulary</strong> untuk daftar kosakata. Materi alfabet Jepang dapat menggunakan tipe sesuai tulisannya.</p>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Isi Materi (HTML diperbolehkan)</label>
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-xl text-xs text-blue-700 dark:text-blue-300 mb-2">
                    <p class="font-bold mb-1"><i class="fas fa-info-circle mr-1"></i> Tip Format Penulisan:</p>
                    <p>• Gunakan tag HTML seperti <code>&lt;h2&gt;Judul Sub&lt;/h2&gt;</code>, <code>&lt;p&gt;paragraf&lt;/p&gt;</code>, <code>&lt;strong&gt;tebal&lt;/strong&gt;</code>.</p>
                    <p>• Untuk menampilkan karakter Jepang berukuran besar, gunakan: <code>&lt;span class="jap-char"&gt;食べる&lt;/span&gt;</code>.</p>
                    <p>• Untuk tabel tata bahasa, gunakan tag tabel HTML standar <code>&lt;table&gt;&lt;tr&gt;&lt;th&gt;...&lt;/th&gt;&lt;/tr&gt;...&lt;/table&gt;</code>.</p>
                </div>
                <textarea name="content" rows="12" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white font-mono text-sm" placeholder="Masukkan konten materi di sini..."><?= hkEscape($material['content']) ?></textarea>
            </div>

            <div class="rounded-2xl border border-pink-200 dark:border-pink-800 bg-pink-50 dark:bg-pink-950/20 p-4">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="public_preview" value="1" class="mt-1 h-5 w-5 accent-pink-500" <?= !empty($material['public_preview']) ? 'checked' : '' ?>>
                    <span><strong class="block text-gray-800 dark:text-white">Izinkan akses pratinjau publik (tanpa login)</strong>
                    <span class="block text-sm text-gray-600 dark:text-gray-300">Hanya centang setelah isi materi ditinjau dan layak dipublikasikan. Pratinjau publik berupa teks aman; tidak menyimpan nilai, progres, atau XP.</span></span>
                </label>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100 dark:border-gray-700">
                <button type="submit" class="px-8 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
