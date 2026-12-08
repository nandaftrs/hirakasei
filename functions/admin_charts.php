<?php
/** Grafik admin berbasis data database aktual; tanpa dependensi JavaScript eksternal. */
function hkAdminQuizMonthlyActivity(PDO $db, int $months = 6): array
{
    $months = max(1, min($months, 12));
    $current = new DateTimeImmutable('first day of this month 00:00:00');
    $first = $current->modify('-' . ($months - 1) . ' months');
    $afterLast = $current->modify('+1 month');
    $sql = "SELECT DATE_FORMAT(r.completed_at, '%Y-%m') AS month_key, COUNT(*) AS attempts
            FROM user_quiz_results r
            JOIN users u ON u.id = r.user_id AND u.role = 'user'
            WHERE r.completed_at >= :first_month AND r.completed_at < :after_last
            GROUP BY DATE_FORMAT(r.completed_at, '%Y-%m')";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        'first_month' => $first->format('Y-m-d H:i:s'),
        'after_last' => $afterLast->format('Y-m-d H:i:s'),
    ]);
    $counts = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $counts[(string)$row['month_key']] = (int)$row['attempts'];
    }
    $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $series = [];
    for ($i = 0; $i < $months; $i++) {
        $month = $first->modify('+' . $i . ' months');
        $key = $month->format('Y-m');
        $series[] = [
            'key' => $key,
            'label' => $labels[(int)$month->format('n') - 1] . ' ' . $month->format('Y'),
            'attempts' => $counts[$key] ?? 0,
        ];
    }
    return $series;
}

function hkAdminMaterialCompletion(PDO $db, int $limit = 8): array
{
    $limit = max(1, min($limit, 20));
    $stmt = $db->prepare("SELECT m.id, m.title, m.chapter_number,
                       COUNT(DISTINCT u.id) AS completed_learners
              FROM materials m
              LEFT JOIN user_progress p ON p.material_id = m.id AND p.status = 'completed'
              LEFT JOIN users u ON u.id = p.user_id AND u.role = 'user'
              GROUP BY m.id, m.title, m.chapter_number
              ORDER BY completed_learners DESC,
                       CASE WHEN m.chapter_number IS NULL THEN 1 ELSE 0 END,
                       m.chapter_number ASC, m.id ASC
              LIMIT :row_limit");
    $stmt->bindValue(':row_limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
