<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();
require_once '../../functions/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!hirakaseiCsrfValid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Permintaan tidak valid. Muat ulang formulir dan coba lagi.');
}

$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$slug = trim($_POST['slug'] ?? '');
$category_id = $_POST['category_id'] ?? null;
$type = $_POST['type'] ?? '';
$xp_reward = (int)($_POST['xp_reward'] ?? 50);
$content = $_POST['content'] ?? '';
$public_preview = isset($_POST['public_preview']) && $_POST['public_preview'] === '1' ? 1 : 0;

if ($id <= 0) {
    $_SESSION['error'] = "ID materi bab tidak valid.";
    header("Location: index.php");
    exit;
}

if (empty($title) || empty($slug) || empty($category_id) || empty($type) || empty($content)) {
    $_SESSION['error'] = "Semua bidang wajib diisi.";
    header("Location: edit.php?id=" . $id);
    exit;
}

// Format slug (lowercase and hyphenate just in case)
$slug = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '', str_replace(' ', '-', $slug)));

try {
    // Check if slug is unique for OTHER materials
    $stmt = $db->prepare("SELECT id FROM materials WHERE slug = ? AND id != ?");
    $stmt->execute([$slug, $id]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Slug URL '$slug' sudah digunakan oleh materi bab lain.";
        header("Location: edit.php?id=" . $id);
        exit;
    }

    // Update
    $stmtUpdate = $db->prepare("
        UPDATE materials 
        SET category_id = ?, title = ?, slug = ?, content = ?, type = ?, xp_reward = ?, public_preview = ?, updated_at = NOW() 
        WHERE id = ?
    ");
    $stmtUpdate->execute([$category_id, $title, $slug, $content, $type, $xp_reward, $public_preview, $id]);

    $_SESSION['success'] = "Materi bab berhasil diperbarui.";
    header("Location: index.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = "Gagal memperbarui. Periksa apakah migrasi database sudah dijalankan.";
    header("Location: edit.php?id=" . $id);
    exit;
}
