<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

$page_title = 'Forum Diskusi';
include '../../includes/header.php';

// Fetch forum threads
$stmt = $db->query("
    SELECT f.*, u.username, u.avatar, u.role, u.level,
    (SELECT COUNT(*) FROM forum_comments WHERE forum_id = f.id) as comment_count,
    (SELECT created_at FROM forum_comments WHERE forum_id = f.id ORDER BY created_at DESC LIMIT 1) as last_reply_at
    FROM forums f
    JOIN users u ON f.user_id = u.id
    ORDER BY COALESCE((SELECT created_at FROM forum_comments WHERE forum_id = f.id ORDER BY created_at DESC LIMIT 1), f.created_at) DESC
");
$forums = $stmt->fetchAll();
?>

<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">Forum Diskusi 💬</h2>
            <p class="text-gray-500 dark:text-gray-400">Tanya jawab, berbagi tips, dan berdiskusi dengan sesama pelajar.</p>
        </div>
        <a href="create.php" class="px-6 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30 flex items-center shrink-0">
            <i class="fas fa-plus-circle mr-2 text-xl"></i> Buat Diskusi Baru
        </a>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['success'] ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="space-y-4">
        <?php foreach($forums as $f): 
            $is_admin = $f['role'] === 'admin';
        ?>
            <a href="detail.php?id=<?= $f['id'] ?>" class="block glass p-6 rounded-2xl hover:border-sakura-300 hover:shadow-lg transition group border border-transparent">
                <div class="flex items-start gap-4">
                    <img src="<?= APP_URL ?>/assets/images/avatars/<?= htmlspecialchars($f['avatar']) ?>" class="w-12 h-12 rounded-full object-cover border-2 <?= $is_admin ? 'border-yellow-400' : 'border-gray-200 dark:border-gray-700' ?> shrink-0">
                    
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-2">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white group-hover:text-sakura-500 transition truncate">
                                <?= htmlspecialchars($f['title']) ?>
                            </h3>
                            <div class="flex items-center space-x-3 text-xs text-gray-500 shrink-0">
                                <span title="Komentar"><i class="fas fa-comment-dots mr-1"></i> <?= $f['comment_count'] ?></span>
                                <span title="Dilihat"><i class="fas fa-eye mr-1"></i> <?= $f['views'] ?></span>
                            </div>
                        </div>
                        
                        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-3">
                            <?= strip_tags($f['content']) ?>
                        </p>
                        
                        <div class="flex items-center text-xs text-gray-500">
                            <span class="font-semibold <?= $is_admin ? 'text-yellow-600 dark:text-yellow-400' : 'text-gray-700 dark:text-gray-300' ?>">
                                <?= htmlspecialchars($f['username']) ?> 
                                <?php if($is_admin): ?><i class="fas fa-check-circle text-blue-500 ml-1" title="Admin"></i><?php endif; ?>
                            </span>
                            <span class="mx-2">&bull;</span>
                            <span>Lvl <?= $f['level'] ?></span>
                            <span class="mx-2">&bull;</span>
                            <span><?= date('d M Y, H:i', strtotime($f['created_at'])) ?></span>
                            
                            <?php if($f['last_reply_at']): ?>
                                <span class="hidden md:inline">
                                    <span class="mx-2">&bull;</span>
                                    Dibalas: <?= date('d M Y', strtotime($f['last_reply_at'])) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>

        <?php if(empty($forums)): ?>
            <div class="glass p-12 rounded-3xl text-center">
                <i class="fas fa-comments text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700 dark:text-gray-200">Belum ada diskusi</h3>
                <p class="text-gray-500 mt-2">Jadilah yang pertama untuk memulai diskusi!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
