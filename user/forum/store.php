<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title) || empty($content)) {
        $_SESSION['error'] = "Judul dan Isi pesan wajib diisi.";
        header("Location: create.php");
        exit;
    }

    try {
        $db->beginTransaction();

        // Insert forum
        $insert = $db->prepare("INSERT INTO forums (user_id, title, content) VALUES (?, ?, ?)");
        $insert->execute([$user_id, $title, $content]);
        
        $forum_id = $db->lastInsertId();

        // Add XP to user
        $xp_reward = XP_PER_FORUM_POST;
        $stmtUser = $db->prepare("SELECT xp, level FROM users WHERE id = ?");
        $stmtUser->execute([$user_id]);
        $user = $stmtUser->fetch();

        $new_xp = $user['xp'] + $xp_reward;
        $current_level = $user['level'];
        $new_level = $current_level;

        while ($new_xp >= ($new_level * LEVEL_MULTIPLIER)) {
            $new_level++;
        }

        $updateUser = $db->prepare("UPDATE users SET xp = ?, level = ? WHERE id = ?");
        $updateUser->execute([$new_xp, $new_level, $user_id]);

        $db->commit();

        $_SESSION['success'] = "Diskusi berhasil diposting! Anda mendapat +{$xp_reward} XP.";
        header("Location: detail.php?id=" . $forum_id);
        exit;

    } catch(PDOException $e) {
        $db->rollBack();
        $_SESSION['error'] = "Terjadi kesalahan sistem.";
        header("Location: create.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
