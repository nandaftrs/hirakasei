<?php
/**
 * Mark a material completed exactly once, and grant XP once.
 * Uses the original user_progress UNIQUE(user_id, material_id).
 * Keeps current database schema and XP rules.
 */
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
requireLogin();

$redirect = 'index.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $redirect);
    exit;
}

$idRaw = $_POST['material_id'] ?? null;
if (!hirakaseiCsrfValid($_POST['csrf_token'] ?? null)) {
    $_SESSION['error'] = 'Permintaan tidak valid. Muat ulang halaman materi lalu coba kembali.';
    header('Location: ' . $redirect);
    exit;
}
if (!is_scalar($idRaw) || !ctype_digit((string) $idRaw) || (int) $idRaw < 1) {
    $_SESSION['error'] = 'ID materi tidak valid.';
    header('Location: ' . $redirect);
    exit;
}

$materialId = (int) $idRaw;
$userId = (int) $_SESSION['user_id'];
$committed = false;
try {
    $db->beginTransaction();

    // Lock user row first, serializing simultaneous submissions for this user.
    $userStmt = $db->prepare('SELECT xp, level FROM users WHERE id = ? FOR UPDATE');
    $userStmt->execute([$userId]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        throw new RuntimeException('Akun pengguna tidak ditemukan.');
    }

    $matStmt = $db->prepare('SELECT id, slug, xp_reward FROM materials WHERE id = ?');
    $matStmt->execute([$materialId]);
    $material = $matStmt->fetch(PDO::FETCH_ASSOC);
    if (!$material) {
        $db->rollBack();
        $_SESSION['error'] = 'Materi tidak ditemukan.';
        header('Location: index.php');
        exit;
    }
    $redirect = 'detail.php?slug=' . rawurlencode((string) $material['slug']);

    $progressStmt = $db->prepare('SELECT status FROM user_progress WHERE user_id = ? AND material_id = ? FOR UPDATE');
    $progressStmt->execute([$userId, $materialId]);
    $progress = $progressStmt->fetch(PDO::FETCH_ASSOC);
    if ($progress && $progress['status'] === 'completed') {
        $db->rollBack();
        $_SESSION['success'] = 'Materi ini sudah diselesaikan. XP tidak diberikan ulang.';
        header('Location: ' . $redirect);
        exit;
    }

    if ($progress) {
        $update = $db->prepare("UPDATE user_progress SET status = 'completed', completed_at = NOW() WHERE user_id = ? AND material_id = ?");
        $update->execute([$userId, $materialId]);
    } else {
        $insert = $db->prepare("INSERT INTO user_progress (user_id, material_id, status, completed_at) VALUES (?, ?, 'completed', NOW())");
        $insert->execute([$userId, $materialId]);
    }

    $reward = max(0, (int) $material['xp_reward']);
    $newXp = max(0, (int) $user['xp']) + $reward;
    // Preserve the original Hirakasei threshold: level 1 -> 2 at 100 XP.
    $multiplier = max(1, (int) LEVEL_MULTIPLIER);
    $newLevel = max(1, (int) $user['level'], intdiv($newXp, $multiplier) + 1);
    $updateUser = $db->prepare('UPDATE users SET xp = ?, level = ? WHERE id = ?');
    $updateUser->execute([$newXp, $newLevel, $userId]);

    $db->commit();
    $committed = true;

    $_SESSION['success'] = 'Materi selesai! +' . $reward . ' XP berhasil ditambahkan.';
    if ($newLevel > (int) $user['level']) {
        $_SESSION['level_up'] = $newLevel;
    }
    // Badge evaluation is a separate operation, so its failure cannot revoke completion.
    try {
        require_once '../../functions/badge_system.php';
        $badges = checkAndAwardBadges($db, $userId);
        if ($badges) {
            $_SESSION['success'] .= ' Anda juga memperoleh ' . count($badges) . ' badge baru!';
        }
    } catch (Throwable $badgeError) {
        error_log('Hirakasei material badge check: ' . $badgeError->getMessage());
    }
} catch (Throwable $e) {
    if (!$committed && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Hirakasei material completion failed: ' . $e->getMessage());
    $_SESSION['error'] = 'Gagal menyimpan penyelesaian materi. Silakan coba kembali.';
}
header('Location: ' . $redirect);
exit;
