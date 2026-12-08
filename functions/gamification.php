<?php
/**
 * Adapter kompatibilitas untuk fungsi lama checkAndGrantBadges($user_id, $db).
 * Semua aturan sebenarnya di functions/badge_system.php agar tidak bercabang.
 */
require_once __DIR__ . '/badge_system.php';

function checkAndGrantBadges(int $user_id, PDO $db): array
{
    $newIds = checkAndAwardBadges($db, $user_id);
    if (!$newIds) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($newIds), '?'));
    $stmt = $db->prepare('SELECT * FROM badges WHERE id IN (' . $placeholders . ') ORDER BY id ASC');
    $stmt->execute($newIds);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
