<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';

requireAdmin();

$page_title = 'Kelola Kuis';
include '../../includes/header.php';

// Fetch quizzes with their category and question count
$stmt = $db->query("
    SELECT q.*, m.title AS related_material_title, 
    (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as question_count
    FROM quizzes q LEFT JOIN materials m ON m.id=q.material_id
    ORDER BY q.deadline ASC, q.created_at DESC
");
$quizzes = $stmt->fetchAll();
?>

<div class="space-y-6 max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Daftar Kuis</h2>
            <p class="text-gray-500 text-sm mt-1">Kelola kuis berdasarkan kategori (Hiragana, Katakana, Kanji, dan materi per bab).</p>
        </div>
        <a href="create.php" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-xl transition shadow-lg shadow-blue-300/30">
            <i class="fas fa-plus mr-2"></i> Tambah Kuis Baru
        </a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl" role="alert"><?= h52Escape($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= h52Escape($_SESSION['success']) ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($quizzes as $q): ?>
        <?php 
            $catColor = 'bg-gray-100 text-gray-600';
            if($q['category'] == 'hiragana') $catColor = 'bg-sakura-100 text-sakura-600';
            if($q['category'] == 'katakana') $catColor = 'bg-blue-100 text-blue-600';
            if($q['category'] == 'kanji') $catColor = 'bg-purple-100 text-purple-600';
        ?>
        <div class="glass p-6 rounded-2xl flex flex-col h-full border border-gray-100 dark:border-gray-700 relative overflow-hidden">
            <div class="flex justify-between items-start mb-4">
                <div class="<?= $catColor ?> px-3 py-1 rounded-full text-xs font-bold w-max capitalize">
                    <?= htmlspecialchars($q['category']) ?>
                </div>
                <div class="text-right">
                    <span class="text-sm font-bold text-yellow-500"><i class="fas fa-star"></i> <?= $q['xp_reward'] ?> XP</span>
                </div>
            </div>
            
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2"><?= htmlspecialchars($q['title']) ?></h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 flex-1 line-clamp-2"><?= htmlspecialchars($q['description']) ?></p>
            <?php if (!empty($q['related_material_title'])): ?>
                <p class="text-xs text-sakura-600 dark:text-sakura-300 mt-2"><i class="fas fa-link mr-1"></i><?= h52Escape($q['related_material_title']) ?></p>
            <?php endif; ?>
            
            <?php if($q['deadline']): ?>
                <div class="mt-3 text-xs font-bold <?= strtotime($q['deadline']) < time() ? 'text-red-500' : 'text-orange-500' ?>">
                    <i class="fas fa-clock mr-1"></i> Deadline: <?= date('d M Y, H:i', strtotime($q['deadline'])) ?>
                </div>
            <?php endif; ?>

            <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <span class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                    <i class="fas fa-list-ol mr-1"></i> <?= $q['question_count'] ?> Soal
                </span>
                
                <div class="flex space-x-2">
                    <a href="../questions/create.php?quiz_id=<?= $q['id'] ?>" class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-lg transition" title="Tambah Soal">
                        <i class="fas fa-plus"></i> Soal
                    </a>
                    <a href="edit.php?id=<?= (int)$q['id'] ?>" class="px-3 py-1.5 bg-sakura-50 text-sakura-600 hover:bg-sakura-100 text-xs font-bold rounded-lg transition" title="Edit Kuis"><i class="fas fa-edit"></i></a>
                    <form action="delete.php" method="POST" onsubmit="return confirm('Hapus kuis dan seluruh soalnya? Hanya bisa jika belum ada hasil kuis.');" class="inline">
                        <input type="hidden" name="csrf_token" value="<?= h52Escape(hirakaseiCsrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
                        <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-500 hover:bg-red-500 hover:text-white text-xs font-bold rounded-lg transition" title="Hapus Kuis"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if(empty($quizzes)): ?>
        <div class="col-span-full glass p-12 rounded-3xl text-center">
            <i class="fas fa-clipboard-list text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 dark:text-gray-200">Belum ada Kuis</h3>
            <p class="text-gray-500 mt-2">Silakan buat kuis baru.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
