<?php
/**
 * Satu aturan penerbitan badge untuk seluruh aplikasi Hirakasei.
 * Syarat kuis menghitung KUIS BERBEDA yang pernah lulus, bukan jumlah percobaan.
 * UNIQUE(user_id, badge_id) di database mencegah duplikasi fisik.
 */
function checkAndAwardBadges(PDO $db, int $user_id): array
{
    if ($user_id <= 0) {
        return [];
    }

    $userStmt = $db->prepare('SELECT xp, streak FROM users WHERE id = ?');
    $userStmt->execute([$user_id]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        return [];
    }

    $qStmt = $db->prepare('SELECT COUNT(DISTINCT quiz_id) FROM user_quiz_results WHERE user_id = ? AND is_passed = 1');
    $qStmt->execute([$user_id]);
    $quizzes = (int) $qStmt->fetchColumn();

    $mStmt = $db->prepare("SELECT COUNT(DISTINCT material_id) FROM user_progress WHERE user_id = ? AND status = 'completed'");
    $mStmt->execute([$user_id]);
    $materials = (int) $mStmt->fetchColumn();

    $stats = [
        'xp' => max(0, (int) $user['xp']),
        'streak' => max(0, (int) $user['streak']),
        'quiz' => $quizzes,
        'material' => $materials,
    ];
    $stmt = $db->prepare('SELECT b.* FROM badges b LEFT JOIN user_badges ub ON ub.badge_id = b.id AND ub.user_id = ? WHERE ub.id IS NULL ORDER BY b.id ASC');
    $stmt->execute([$user_id]);
    $candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $insert = $db->prepare('INSERT INTO user_badges (user_id, badge_id) VALUES (?, ?)');
    $awarded = [];
    foreach ($candidates as $badge) {
        $type = (string) $badge['requirement_type'];
        $required = max(1, (int) $badge['requirement_value']);
        if (!array_key_exists($type, $stats) || $stats[$type] < $required) {
            continue;
        }
        try {
            $insert->execute([$user_id, (int) $badge['id']]);
            $awarded[] = (int) $badge['id'];
            // Popup hanya untuk badge yang benar-benar baru tersimpan.
            $_SESSION['new_badges'] ??= [];
            $_SESSION['new_badges'][] = $badge;
        } catch (PDOException $e) {
            // Permintaan bersamaan bisa mengalahkan pemeriksaan SELECT di atas.
            // Hanya benturan unique key yang boleh diabaikan, bukan galat DB lainnya.
            if ($e->getCode() !== '23000' || (int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }
        }
    }
    return $awarded;
}
