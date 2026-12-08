<?php
/**
 * Hirakasei — Revisi Tahap 2.1
 * Halaman: Daftar Materi Pembelajaran
 * Perubahan: seluruh kategori yang memiliki materi ditampilkan, termasuk kategori
 *            Hiragana, tanpa membuat duplikat materi / mengubah progres / XP.
 * Letak: lmshirakasei/lms-japanese/user/materials/index.php
 */
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

// Semua materi diambil dari tabel asli. Kategori hanya tampil bila punya materi.
// Pengecualian kategori 'hiragana' sebelumnya membuat empat materi tidak terlihat.
$stmt = $db->prepare("
    SELECT
        c.id AS category_id,
        c.slug AS category_slug,
        c.name AS category_name,
        c.description AS category_description,
        m.id AS material_id,
        m.title,
        m.slug,
        m.xp_reward,
        m.chapter_number,
        up.status AS progress_status
    FROM materials AS m
    INNER JOIN categories AS c ON c.id = m.category_id
    LEFT JOIN user_progress AS up
        ON up.material_id = m.id AND up.user_id = ?
    ORDER BY
        CASE c.slug
            WHEN 'materi-pengantar' THEN 1
            WHEN 'minna-no-nihongo-i' THEN 2
            WHEN 'tata-bahasa-tambahan' THEN 3
            WHEN 'kosakata-percakapan' THEN 4
            ELSE 5
        END,
        c.name ASC,
        CASE WHEN c.slug = 'minna-no-nihongo-i' THEN COALESCE(m.chapter_number, 255) ELSE 0 END ASC,
        m.id ASC
");
$stmt->execute([$_SESSION['user_id']]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$groups = [];
$totalMaterials = 0;
$totalCompleted = 0;
foreach ($rows as $row) {
    $categoryId = (int) $row['category_id'];
    if (!isset($groups[$categoryId])) {
        $groups[$categoryId] = [
            'name' => $row['category_name'],
            'description' => $row['category_description'],
            'materials' => [],
        ];
    }
    $groups[$categoryId]['materials'][] = $row;
    $totalMaterials++;
    if (($row['progress_status'] ?? '') === 'completed') {
        $totalCompleted++;
    }
}

// Menampilkan teks dari database sebagai teks, bukan HTML mentah.
$escape = static function ($text): string {
    return htmlspecialchars((string) ($text ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$page_title = 'Daftar Materi Pembelajaran';
include '../../includes/header.php';
?>

<div class="max-w-5xl mx-auto space-y-8 pb-10">
    <div class="flex justify-start">
        <a href="<?= APP_URL ?>/user/dashboard.php" class="px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-sakura-50 dark:hover:bg-gray-700 transition shadow-sm border border-gray-100 dark:border-gray-700 font-bold flex items-center">
            <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="glass p-8 rounded-3xl relative overflow-hidden bg-gradient-to-br from-sakura-100 to-white dark:from-sakura-900/40 dark:to-gray-800 shadow-sm border border-sakura-200 dark:border-gray-700">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 text-[200px] font-black text-sakura-200/50 dark:text-sakura-800/30 select-none z-0" aria-hidden="true">書</div>
        <div class="relative z-10">
            <h1 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">Materi Pembelajaran 📖</h1>
            <p class="text-gray-600 dark:text-gray-300">Pilih materi yang ingin dipelajari, selesaikan membaca, dan pantau progres serta XP-mu.</p>
            <div class="flex flex-wrap gap-2 mt-5">
                <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/80 dark:bg-gray-700/70 text-gray-700 dark:text-gray-200 text-sm font-bold border border-white/70 dark:border-gray-600">
                    <i class="fas fa-book-open mr-2 text-sakura-500" aria-hidden="true"></i><?= $totalMaterials ?> Materi
                </span>
                <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/80 dark:bg-gray-700/70 text-green-700 dark:text-green-300 text-sm font-bold border border-white/70 dark:border-gray-600">
                    <i class="fas fa-check-circle mr-2" aria-hidden="true"></i><?= $totalCompleted ?> Selesai
                </span>
            </div>
        </div>
    </div>

    <?php if (empty($groups)): ?>
        <div class="glass p-12 rounded-3xl text-center border border-gray-100 dark:border-gray-700">
            <i class="fas fa-book-open text-6xl text-sakura-300 mb-4" aria-hidden="true"></i>
            <h2 class="text-xl font-bold text-gray-700 dark:text-gray-200">Belum Ada Materi Pembelajaran</h2>
            <p class="text-gray-500 dark:text-gray-400 mt-2 max-w-xl mx-auto text-sm leading-relaxed">Materi akan muncul di sini setelah ditambahkan oleh administrator.</p>
        </div>
    <?php else: ?>
        <nav class="flex flex-wrap gap-2" aria-label="Pilih kelompok materi">
            <?php foreach ($groups as $id => $group): ?>
                <a href="#kategori-<?= (int) $id ?>" class="inline-flex items-center px-4 py-2 rounded-full bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:text-sakura-600 dark:hover:text-sakura-400 border border-gray-100 dark:border-gray-700 hover:border-sakura-300 transition text-sm font-bold shadow-sm">
                    <?= $escape($group['name']) ?>
                    <span class="ml-2 text-xs text-sakura-500"><?= count($group['materials']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php foreach ($groups as $categoryId => $group): ?>
            <section id="kategori-<?= (int) $categoryId ?>" class="space-y-4 scroll-mt-24">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white border-b-2 border-sakura-300 pb-2 inline-block"><?= $escape($group['name']) ?></h2>
                    <?php if (!empty($group['description'])): ?>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2"><?= $escape($group['description']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($group['materials'] as $mat): ?>
                        <a href="detail.php?slug=<?= rawurlencode((string) $mat['slug']) ?>" class="glass p-6 rounded-2xl flex items-center justify-between gap-4 hover:-translate-y-1 transition duration-300 border border-transparent hover:border-sakura-300 shadow-sm">
                            <div class="min-w-0">
                                <?php if ($mat['chapter_number'] !== null): ?>
                                <span class="inline-block text-xs font-bold text-purple-600 dark:text-purple-300 mb-1">Bab <?= str_pad((string)(int)$mat['chapter_number'], 2, '0', STR_PAD_LEFT) ?></span>
                                <?php endif; ?>
                                <h3 class="font-bold text-gray-800 dark:text-white mb-1"><?= $escape($mat['title']) ?></h3>
                                <span class="text-xs text-yellow-500 font-bold"><i class="fas fa-star mr-1" aria-hidden="true"></i><?= (int) $mat['xp_reward'] ?> XP</span>
                            </div>
                            <div class="shrink-0">
                                <?php if (($mat['progress_status'] ?? '') === 'completed'): ?>
                                    <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 text-xs font-bold rounded-lg inline-flex items-center">
                                        <i class="fas fa-check-circle mr-1" aria-hidden="true"></i>Selesai
                                    </span>
                                <?php elseif (($mat['progress_status'] ?? '') === 'started'): ?>
                                    <span class="px-3 py-1 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 text-xs font-bold rounded-lg inline-flex items-center">
                                        Lanjut <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i>
                                    </span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-sakura-50 dark:bg-sakura-900/30 text-sakura-600 dark:text-sakura-400 text-xs font-bold rounded-lg inline-flex items-center">
                                        Mulai <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
