<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();
require_once '../../functions/csrf.php';
require_once '../../functions/material_admin.php';

$page_title = 'Kelola Materi Pembelajaran';
include '../../includes/header.php';

$limit = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$categoryId = filter_var($_GET['category_id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
$allCategories = $db->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
$validIds = array_map('intval', array_column($allCategories, 'id'));
if ($categoryId && !in_array($categoryId, $validIds, true)) $categoryId = 0;
$where = $categoryId ? ' WHERE m.category_id = :category_id ' : '';
$countStmt = $db->prepare('SELECT COUNT(*) FROM materials m' . $where);
if ($categoryId) $countStmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
$countStmt->execute();
$total_rows = (int)$countStmt->fetchColumn();
$total_pages = max(1, (int)ceil($total_rows / $limit));
$page = min($page, $total_pages);
$offset = ($page - 1) * $limit;
$stmt = $db->prepare('SELECT m.*, c.name AS category_name FROM materials m
    INNER JOIN categories c ON m.category_id = c.id' . $where . '
    ORDER BY m.created_at DESC, m.id DESC LIMIT :limit OFFSET :offset');
if ($categoryId) $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
$categoryQS = $categoryId ? '&category_id=' . $categoryId : '';
?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Daftar Materi Pembelajaran</h2>
        <div class="flex items-center gap-2 flex-wrap">
        <a href="../categories/index.php" class="px-5 py-2.5 border border-sakura-300 dark:border-sakura-800 text-sakura-600 dark:text-sakura-400 bg-white dark:bg-gray-800 font-bold rounded-xl transition hover:bg-sakura-50"><i class="fas fa-folder-open mr-2"></i> Kelola Kategori</a>
        <a href="create.php" class="px-6 py-2.5 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30 flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah Materi
        </a></div>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= hkEscape($_SESSION['success']) ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= hkEscape($_SESSION['error']) ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form method="get" class="flex flex-wrap items-center gap-3 glass rounded-2xl p-4">
        <label for="category-filter" class="text-sm font-bold text-gray-700 dark:text-gray-200">Filter kategori</label>
        <select id="category-filter" name="category_id" class="px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
            <option value="">Semua kategori</option>
            <?php foreach ($allCategories as $category): ?>
                <option value="<?= (int)$category['id'] ?>" <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>><?= hkEscape($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="px-5 py-2 rounded-xl bg-sakura-500 text-white font-bold">Tampilkan</button>
        <span class="text-xs text-gray-500 dark:text-gray-400"><?= $total_rows ?> materi ditemukan</span>
    </form>

    <div class="glass rounded-3xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-gray-800/50 border-b border-gray-100 dark:border-gray-700">
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">Judul Materi</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">Kategori</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">Tipe Konten</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">XP Reward</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">Pratinjau Publik</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php if(empty($materials)): ?>
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">Belum ada materi bab yang ditambahkan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($materials as $m): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                                <td class="p-4 font-bold text-gray-800 dark:text-white">
                                    <a href="../../user/materials/detail.php?slug=<?= hkEscape($m['slug']) ?>" target="_blank" class="hover:text-sakura-500 transition">
                                        <?= hkEscape($m['title']) ?>
                                    </a>
                                    <?php if ($m['chapter_number'] !== null): ?>
                                        <span class="inline-block mt-1 mr-1 px-2 py-0.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-md text-xs font-bold">Bab <?= str_pad((string)(int)$m['chapter_number'], 2, '0', STR_PAD_LEFT) ?></span>
                                    <?php endif; ?>
                                    <span class="block text-xs text-gray-400 font-normal">slug: <?= hkEscape($m['slug']) ?></span>
                                </td>
                                <td class="p-4 text-gray-700 dark:text-gray-300 font-medium"><?= hkEscape($m['category_name']) ?></td>
                                <td class="p-4"><span class="px-2.5 py-1 text-xs font-bold uppercase rounded-md bg-sakura-50 text-sakura-600 dark:bg-sakura-900/30 dark:text-sakura-400"><?= hkEscape($m['type']) ?></span></td>
                                <td class="p-4 text-yellow-500 font-black"><i class="fas fa-star mr-1"></i><?= (int)$m['xp_reward'] ?> XP</td>
                                <td class="p-4"><span class="text-xs font-bold <?= !empty($m['public_preview']) ? 'text-green-600' : 'text-gray-400' ?>"><?= !empty($m['public_preview']) ? 'Publik' : 'Hanya login' ?></span></td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="edit.php?id=<?= $m['id'] ?>" class="w-8 h-8 rounded-full bg-blue-100 text-blue-500 flex items-center justify-center hover:bg-blue-200 transition" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="delete.php" onsubmit="return confirm('Hapus materi bab ini dan seluruh catatan progres terkait? Tindakan ini tidak dapat dibatalkan.')" class="inline-flex">
                                            <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(hirakaseiCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="w-8 h-8 rounded-full bg-red-100 text-red-500 flex items-center justify-center hover:bg-red-200 transition" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="flex justify-center mt-6">
            <nav class="flex space-x-2" aria-label="Pagination">
                <!-- Previous Button -->
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?><?= $categoryQS ?>" class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-900/30 transition">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php 
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                
                for ($i = $start_page; $i <= $end_page; $i++): 
                ?>
                    <a href="?page=<?= $i ?><?= $categoryQS ?>" class="px-4 py-2 border rounded-lg transition <?= $i === $page ? 'bg-sakura-500 text-white border-sakura-500 font-bold' : 'border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-900/30' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <!-- Next Button -->
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?><?= $categoryQS ?>" class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-900/30 transition">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
