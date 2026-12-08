<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireAdmin();

$page_title = 'Kelola Notifikasi';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $type = $_POST['type'] ?? 'info';

    if (!empty($title) && !empty($message)) {
        try {
            $stmt = $db->prepare("INSERT INTO notifications (title, message, type, is_global) VALUES (?, ?, ?, 1)");
            $stmt->execute([$title, $message, $type]);
            $_SESSION['success'] = "Notifikasi global berhasil disiarkan!";
        } catch(PDOException $e) {
            $_SESSION['error'] = "Gagal membuat notifikasi.";
        }
    } else {
        $_SESSION['error'] = "Judul dan pesan tidak boleh kosong.";
    }
    header("Location: notifications.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $db->prepare("DELETE FROM notifications WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Notifikasi berhasil dihapus.";
    } catch(PDOException $e) {
        $_SESSION['error'] = "Gagal menghapus notifikasi.";
    }
    header("Location: notifications.php");
    exit;
}

// Fetch notifications
$notifications = $db->query("SELECT * FROM notifications ORDER BY created_at DESC")->fetchAll();
?>

<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Notifikasi Global</h2>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['success'] ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?= $_SESSION['error'] ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Add Notification -->
        <div class="lg:col-span-1">
            <div class="glass p-6 rounded-2xl sticky top-24 border border-blue-200 dark:border-blue-900">
                <h3 class="font-bold text-gray-800 dark:text-white mb-4">Siarkan Pengumuman</h3>
                <form action="notifications.php" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Judul Pengumuman</label>
                        <input type="text" name="title" required class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Pesan Lengkap</label>
                        <textarea name="message" rows="4" required class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Tipe Prioritas</label>
                        <select name="type" class="w-full px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 text-sm">
                            <option value="info">Info Umum (Biru)</option>
                            <option value="success">Kabar Baik (Hijau)</option>
                            <option value="warning">Penting/Peringatan (Kuning/Merah)</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2 bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-xl transition shadow-lg shadow-blue-300/30 mt-4">
                        <i class="fas fa-bullhorn mr-2"></i> Broadcast Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- List Notifications -->
        <div class="lg:col-span-2">
            <div class="space-y-4">
                <?php foreach($notifications as $n): 
                    $border_color = 'border-blue-400';
                    $bg_icon = 'bg-blue-100 text-blue-500';
                    $icon = 'fa-info-circle';
                    
                    if($n['type'] === 'success') {
                        $border_color = 'border-green-400';
                        $bg_icon = 'bg-green-100 text-green-500';
                        $icon = 'fa-check-circle';
                    } elseif($n['type'] === 'warning') {
                        $border_color = 'border-red-400';
                        $bg_icon = 'bg-red-100 text-red-500';
                        $icon = 'fa-exclamation-circle';
                    }
                ?>
                <div class="glass p-5 rounded-2xl flex items-start gap-4 relative border-l-4 <?= $border_color ?>">
                    <a href="notifications.php?delete=<?= $n['id'] ?>" onclick="return confirm('Hapus pengumuman ini?')" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition">
                        <i class="fas fa-trash"></i>
                    </a>
                    
                    <div class="w-10 h-10 rounded-full <?= $bg_icon ?> flex items-center justify-center text-xl shrink-0">
                        <i class="fas <?= $icon ?>"></i>
                    </div>
                    <div class="pr-6">
                        <h4 class="font-bold text-gray-800 dark:text-white"><?= htmlspecialchars($n['title']) ?></h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-2"><?= nl2br(htmlspecialchars($n['message'])) ?></p>
                        <span class="text-xs text-gray-400 font-semibold">
                            Disiarkan pada: <?= date('d M Y, H:i', strtotime($n['created_at'])) ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if(empty($notifications)): ?>
                <div class="glass p-12 text-center rounded-2xl">
                    <i class="fas fa-bell-slash text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Tidak ada pengumuman aktif.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
