<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();

$page_title = 'Kelola Forum Diskusi';
include '../../includes/header.php';

// Fetch all forums
$forums = $db->query("
    SELECT f.*, u.username, u.email,
    (SELECT COUNT(*) FROM forum_comments WHERE forum_id = f.id) as comment_count 
    FROM forums f 
    JOIN users u ON f.user_id = u.id 
    ORDER BY f.created_at DESC
")->fetchAll();
?>

<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Moderasi Forum</h2>
            <p class="text-gray-500 text-sm mt-1">Pantau dan kelola diskusi pembelajar.</p>
        </div>
        <a href="../../user/forum/index.php" target="_blank" class="px-4 py-2 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30">
            <i class="fas fa-external-link-alt mr-2"></i> Kunjungi Forum
        </a>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['success'] ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="glass rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider">
                        <th class="p-4 font-bold border-b border-gray-100 dark:border-gray-700">Topik Diskusi</th>
                        <th class="p-4 font-bold border-b border-gray-100 dark:border-gray-700">Penulis</th>
                        <th class="p-4 font-bold border-b border-gray-100 dark:border-gray-700 text-center">Statistik</th>
                        <th class="p-4 font-bold border-b border-gray-100 dark:border-gray-700 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php foreach($forums as $f): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                        <td class="p-4">
                            <a href="../../user/forum/detail.php?id=<?= $f['id'] ?>" target="_blank" class="font-bold text-gray-800 dark:text-white hover:text-sakura-500 transition block mb-1">
                                <?= htmlspecialchars($f['title']) ?>
                            </a>
                            <p class="text-xs text-gray-500 line-clamp-2"><?= htmlspecialchars($f['content']) ?></p>
                            <p class="text-xs text-gray-400 mt-2"><i class="far fa-clock mr-1"></i> <?= date('d M Y, H:i', strtotime($f['created_at'])) ?></p>
                        </td>
                        <td class="p-4">
                            <span class="font-semibold text-gray-800 dark:text-gray-200 block"><?= htmlspecialchars($f['username']) ?></span>
                            <span class="text-xs text-gray-500"><?= htmlspecialchars($f['email']) ?></span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center space-x-3 text-sm text-gray-600 dark:text-gray-400">
                                <span title="Komentar"><i class="fas fa-comment text-blue-400 mr-1"></i> <?= $f['comment_count'] ?></span>
                                <span title="Dilihat"><i class="fas fa-eye text-green-400 mr-1"></i> <?= $f['views'] ?></span>
                            </div>
                        </td>
                        <td class="p-4 text-right">
                            <a href="delete.php?id=<?= $f['id'] ?>" onclick="return confirm('Hapus topik diskusi ini beserta seluruh komentarnya?')" class="inline-block p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition" title="Hapus Topik">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($forums)): ?>
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">Belum ada diskusi di forum.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
