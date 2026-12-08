<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();

$page_title = 'Kelola Kosakata (Kanji N5)';
include '../../includes/header.php';

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$totalStmt = $db->query("SELECT COUNT(*) FROM vocabularies");
$total_rows = $totalStmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);

$stmt = $db->prepare("SELECT * FROM vocabularies ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$vocabularies = $stmt->fetchAll();
?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Daftar Kamus Kosakata</h2>
        <a href="create.php" class="px-6 py-2.5 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30 flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah Kosakata
        </a>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['success'] ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="glass rounded-3xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-gray-800/50 border-b border-gray-100 dark:border-gray-700">
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">Kanji</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">Hiragana</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">Romaji</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300">Arti (ID)</th>
                        <th class="p-4 font-bold text-gray-600 dark:text-gray-300 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php if(empty($vocabularies)): ?>
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">Belum ada kosakata yang ditambahkan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($vocabularies as $v): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                                <td class="p-4 font-black text-2xl text-gray-800 dark:text-white"><?= htmlspecialchars($v['kanji']) ?></td>
                                <td class="p-4 text-sakura-500 font-bold"><?= htmlspecialchars($v['hiragana']) ?></td>
                                <td class="p-4 text-gray-600 dark:text-gray-300"><?= htmlspecialchars($v['romaji']) ?></td>
                                <td class="p-4 text-gray-800 dark:text-gray-200 font-medium"><?= htmlspecialchars($v['meaning']) ?></td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="edit.php?id=<?= $v['id'] ?>" class="w-8 h-8 rounded-full bg-blue-100 text-blue-500 flex items-center justify-center hover:bg-blue-200 transition" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete.php?id=<?= $v['id'] ?>" onclick="return confirm('Hapus kosakata ini?')" class="w-8 h-8 rounded-full bg-red-100 text-red-500 flex items-center justify-center hover:bg-red-200 transition" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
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
                    <a href="?page=<?= $page - 1 ?>" class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-900/30 transition">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php 
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                
                for ($i = $start_page; $i <= $end_page; $i++): 
                ?>
                    <a href="?page=<?= $i ?>" class="px-4 py-2 border rounded-lg transition <?= $i === $page ? 'bg-sakura-500 text-white border-sakura-500 font-bold' : 'border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-900/30' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <!-- Next Button -->
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?>" class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-sakura-50 dark:hover:bg-sakura-900/30 transition">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
