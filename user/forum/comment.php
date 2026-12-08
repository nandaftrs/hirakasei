<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $forum_id = $_POST['forum_id'] ?? 0;
    $content = trim($_POST['content'] ?? '');

    if (!$forum_id || empty($content)) {
        header("Location: index.php");
        exit;
    }

    try {
        // Insert comment
        $insert = $db->prepare("INSERT INTO forum_comments (forum_id, user_id, content) VALUES (?, ?, ?)");
        $insert->execute([$forum_id, $user_id, $content]);

        // Optional: Update forum updated_at to bump it to top
        $updateForum = $db->prepare("UPDATE forums SET updated_at = NOW() WHERE id = ?");
        $updateForum->execute([$forum_id]);

        $_SESSION['success'] = "Balasan berhasil dikirim!";
        header("Location: detail.php?id=" . $forum_id);
        exit;

    } catch(PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan sistem.";
        header("Location: detail.php?id=" . $forum_id);
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
