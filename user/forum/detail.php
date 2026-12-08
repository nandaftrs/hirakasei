<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

$forum_id = $_GET['id'] ?? 0;

if (!$forum_id) {
    header("Location: index.php");
    exit;
}

// Fetch forum post
$stmt = $db->prepare("
    SELECT f.*, u.username, u.avatar, u.role, u.level 
    FROM forums f 
    JOIN users u ON f.user_id = u.id 
    WHERE f.id = ?
");
$stmt->execute([$forum_id]);
$forum = $stmt->fetch();

if (!$forum) {
    header("Location: index.php");
    exit;
}

// Increment views (naive approach for simplicity)
$db->prepare("UPDATE forums SET views = views + 1 WHERE id = ?")->execute([$forum_id]);

// Fetch comments
$stmtC = $db->prepare("
    SELECT c.*, u.username, u.avatar, u.role, u.level 
    FROM forum_comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.forum_id = ? 
    ORDER BY c.created_at ASC
");
$stmtC->execute([$forum_id]);
$comments = $stmtC->fetchAll();

$page_title = 'Diskusi: ' . $forum['title'];
include '../../includes/header.php';
?>

<div class="max-w-4xl mx-auto space-y-6 pb-20">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-500 dark:text-gray-400">
        <a href="index.php" class="hover:text-sakura-500 transition">Forum</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800 dark:text-gray-200 font-semibold truncate"><?= htmlspecialchars($forum['title']) ?></span>
    </nav>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['success'] ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Main Post -->
    <div class="glass p-6 md:p-8 rounded-3xl relative overflow-hidden <?= $forum['role'] === 'admin' ? 'border-2 border-yellow-300 dark:border-yellow-600' : '' ?>">
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Author Info -->
            <div class="flex md:flex-col items-center gap-4 md:w-48 shrink-0">
                <img src="<?= APP_URL ?>/assets/images/avatars/<?= htmlspecialchars($forum['avatar']) ?>" class="w-16 h-16 md:w-24 md:h-24 rounded-full object-cover border-4 <?= $forum['role'] === 'admin' ? 'border-yellow-400' : 'border-sakura-300' ?>">
                <div class="text-left md:text-center">
                    <h3 class="font-bold text-gray-800 dark:text-white break-words">
                        <?= htmlspecialchars($forum['username']) ?>
                        <?php if($forum['role'] === 'admin'): ?><i class="fas fa-check-circle text-blue-500 ml-1" title="Admin"></i><?php endif; ?>
                    </h3>
                    <div class="flex items-center md:justify-center space-x-2 mt-1">
                        <span class="text-xs font-semibold bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">Lvl <?= $forum['level'] ?></span>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0 flex flex-col">
                <h1 class="text-2xl font-extrabold text-gray-800 dark:text-white mb-4 leading-tight">
                    <?= htmlspecialchars($forum['title']) ?>
                </h1>
                
                <div class="prose prose-sakura dark:prose-invert max-w-none flex-1 mb-6 text-gray-700 dark:text-gray-300 leading-relaxed">
                    <?= nl2br(htmlspecialchars($forum['content'])) ?>
                </div>
                
                <div class="flex items-center justify-between text-xs text-gray-500 border-t border-gray-100 dark:border-gray-700 pt-4 mt-auto">
                    <span><i class="far fa-clock mr-1"></i> <?= date('d M Y, H:i', strtotime($forum['created_at'])) ?></span>
                    <div class="space-x-3">
                        <span><i class="fas fa-eye mr-1"></i> <?= $forum['views'] + 1 ?></span>
                        <span><i class="fas fa-comment mr-1"></i> <?= count($comments) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments List -->
    <h3 class="text-xl font-bold text-gray-800 dark:text-white mt-8 mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">Balasan (<?= count($comments) ?>)</h3>
    
    <div class="space-y-4">
        <?php foreach($comments as $index => $c): 
            $is_admin = $c['role'] === 'admin';
            $is_author = $c['user_id'] === $forum['user_id'];
        ?>
            <div class="glass p-6 rounded-2xl flex flex-col sm:flex-row gap-4 <?= $is_admin ? 'border-l-4 border-l-yellow-400' : '' ?>">
                <div class="flex flex-col items-center sm:w-24 shrink-0">
                    <img src="<?= APP_URL ?>/assets/images/avatars/<?= htmlspecialchars($c['avatar']) ?>" class="w-12 h-12 rounded-full object-cover border-2 <?= $is_admin ? 'border-yellow-400' : 'border-gray-200 dark:border-gray-700' ?>">
                    <span class="text-xs font-bold text-gray-800 dark:text-gray-200 mt-2 truncate w-full text-center"><?= htmlspecialchars($c['username']) ?></span>
                    <?php if($is_author): ?>
                        <span class="text-[10px] bg-sakura-100 text-sakura-600 dark:bg-sakura-900/30 dark:text-sakura-400 px-2 py-0.5 rounded mt-1">Penanya</span>
                    <?php endif; ?>
                </div>
                
                <div class="flex-1 min-w-0">
                    <div class="text-gray-700 dark:text-gray-300 text-sm md:text-base leading-relaxed mb-3">
                        <?= nl2br(htmlspecialchars($c['content'])) ?>
                    </div>
                    <div class="text-xs text-gray-400 flex justify-between items-center">
                        <span><?= date('d M Y, H:i', strtotime($c['created_at'])) ?></span>
                        <span class="text-gray-300">#<?= $index + 1 ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if(empty($comments)): ?>
            <div class="text-center py-8 text-gray-500">
                Belum ada balasan. Jadilah yang pertama memberikan tanggapan!
            </div>
        <?php endif; ?>
    </div>

    <!-- Reply Form -->
    <div class="glass p-6 rounded-2xl mt-8 border border-sakura-200 dark:border-sakura-900">
        <h3 class="font-bold text-gray-800 dark:text-white mb-4">Tulis Balasan</h3>
        <form action="comment.php" method="POST">
            <input type="hidden" name="forum_id" value="<?= $forum['id'] ?>">
            <textarea name="content" rows="4" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-sakura-400 transition mb-4" placeholder="Ketik balasan Anda di sini..."></textarea>
            
            <div class="flex items-center justify-between">
                <p class="text-xs text-gray-500">Gunakan bahasa yang sopan dan saling membantu.</p>
                <button type="submit" class="px-6 py-2 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30">
                    Kirim Balasan
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
