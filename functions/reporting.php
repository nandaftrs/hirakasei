<?php
/**
 * Hirakasei Tahap 5.3 — utilitas laporan administrator (PHP 7.4+).
 * Hanya membaca tabel yang sudah ada; tidak mengubah data pengguna.
 */

function hkReportEscape($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function hkReportValidDate($value): bool
{
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
        return false;
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

function hkReportPositiveId($value): int
{
    if (!is_scalar($value) || !preg_match('/^[1-9]\d{0,9}$/D', (string)$value)) {
        return 0;
    }
    $number = (int)$value;
    return $number >= 1 && $number <= 2147483647 ? $number : 0;
}

function hkReportFilters(array $input): array
{
    $warnings = [];
    $from = isset($input['from']) && is_string($input['from']) ? trim($input['from']) : '';
    $to = isset($input['to']) && is_string($input['to']) ? trim($input['to']) : '';
    if ($from !== '' && !hkReportValidDate($from)) {
        $warnings[] = 'Tanggal mulai tidak valid dan diabaikan.';
        $from = '';
    }
    if ($to !== '' && !hkReportValidDate($to)) {
        $warnings[] = 'Tanggal akhir tidak valid dan diabaikan.';
        $to = '';
    }
    if ($from !== '' && $to !== '' && $to < $from) {
        $warnings[] = 'Tanggal akhir mendahului tanggal mulai; tanggal akhir diabaikan.';
        $to = '';
    }
    $status = isset($input['status']) && is_string($input['status']) ? $input['status'] : 'all';
    if (!in_array($status, ['all', 'passed', 'failed'], true)) {
        $status = 'all';
    }
    $user = hkReportPositiveId($input['user_id'] ?? 0);
    $quiz = hkReportPositiveId($input['quiz_id'] ?? 0);
    if (isset($input['user_id']) && $input['user_id'] !== '' && (string)$input['user_id'] !== '0' && !$user) {
        $warnings[] = 'Filter pembelajar tidak valid dan diabaikan.';
    }
    if (isset($input['quiz_id']) && $input['quiz_id'] !== '' && (string)$input['quiz_id'] !== '0' && !$quiz) {
        $warnings[] = 'Filter kuis tidak valid dan diabaikan.';
    }
    return [
        'user_id' => $user,
        'quiz_id' => $quiz,
        'from' => $from,
        'to' => $to,
        'status' => $status,
        'warnings' => $warnings,
    ];
}

/** Filter dengan nama parameter unik sesuai prefix. */
function hkReportAttemptConditions(array $filters, string $alias = 'r', string $prefix = 'a', bool $withUser = true): array
{
    $conditions = [];
    $params = [];
    if ($withUser && $filters['user_id'] > 0) {
        $conditions[] = "$alias.user_id = :{$prefix}_user";
        $params["{$prefix}_user"] = $filters['user_id'];
    }
    if ($filters['quiz_id'] > 0) {
        $conditions[] = "$alias.quiz_id = :{$prefix}_quiz";
        $params["{$prefix}_quiz"] = $filters['quiz_id'];
    }
    if ($filters['from'] !== '') {
        $conditions[] = "$alias.completed_at >= :{$prefix}_from";
        $params["{$prefix}_from"] = $filters['from'] . ' 00:00:00';
    }
    if ($filters['to'] !== '') {
        $nextDay = (new DateTimeImmutable($filters['to']))->modify('+1 day')->format('Y-m-d') . ' 00:00:00';
        $conditions[] = "$alias.completed_at < :{$prefix}_to";
        $params["{$prefix}_to"] = $nextDay;
    }
    if ($filters['status'] !== 'all') {
        $conditions[] = "$alias.is_passed = :{$prefix}_passed";
        $params["{$prefix}_passed"] = $filters['status'] === 'passed' ? 1 : 0;
    }
    return [$conditions ? ' AND ' . implode(' AND ', $conditions) : '', $params];
}

function hkReportBind(PDOStatement $stmt, array $params): void
{
    foreach ($params as $key => $val) {
        $stmt->bindValue(':' . $key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
}

function hkReportOptions(PDO $db): array
{
    $users = $db->query("SELECT id, username FROM users WHERE role = 'user' ORDER BY username ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $quizzes = $db->query('SELECT id, title FROM quizzes ORDER BY title ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
    return [$users, $quizzes];
}

function hkReportGeneralTotals(PDO $db): array
{
    return $db->query("SELECT
        (SELECT COUNT(*) FROM users WHERE role = 'user') AS learners,
        (SELECT COUNT(*) FROM materials) AS materials,
        (SELECT COUNT(*) FROM quizzes) AS quizzes,
        (SELECT COUNT(*) FROM user_progress WHERE status = 'completed') AS completed_materials,
        (SELECT COUNT(*) FROM flashcards) AS flashcards
    ")->fetch(PDO::FETCH_ASSOC);
}

function hkReportAttemptSummary(PDO $db, array $filters): array
{
    [$where, $params] = hkReportAttemptConditions($filters);
    $sql = "SELECT
        COUNT(*) AS attempts,
        COUNT(DISTINCT r.user_id) AS participants,
        COUNT(DISTINCT CASE WHEN r.is_passed = 1 THEN r.user_id END) AS participants_passed,
        COALESCE(SUM(CASE WHEN r.is_passed = 1 THEN 1 ELSE 0 END), 0) AS passed_attempts,
        ROUND(AVG(r.score), 2) AS average_score
        FROM user_quiz_results r
        INNER JOIN users u ON u.id = r.user_id AND u.role = 'user'
        WHERE 1=1 $where";
    $stmt = $db->prepare($sql);
    hkReportBind($stmt, $params);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function hkReportAttemptCount(PDO $db, array $filters): int
{
    [$where, $params] = hkReportAttemptConditions($filters);
    $stmt = $db->prepare("SELECT COUNT(*) FROM user_quiz_results r JOIN users u ON u.id = r.user_id AND u.role='user' WHERE 1=1 $where");
    hkReportBind($stmt, $params);
    $stmt->execute();
    return (int)$stmt->fetchColumn();
}

function hkReportAttemptRows(PDO $db, array $filters, ?int $limit = 20, int $offset = 0): PDOStatement
{
    [$where, $params] = hkReportAttemptConditions($filters);
    $sql = "SELECT r.id, r.user_id, r.quiz_id, r.score, r.is_passed, r.completed_at,
                   u.username, q.title AS quiz_title, q.passing_score
            FROM user_quiz_results r
            INNER JOIN users u ON u.id=r.user_id AND u.role='user'
            INNER JOIN quizzes q ON q.id=r.quiz_id
            WHERE 1=1 $where
            ORDER BY r.completed_at DESC, r.id DESC";
    if ($limit !== null) {
        $sql .= ' LIMIT :report_limit OFFSET :report_offset';
    }
    $stmt = $db->prepare($sql);
    hkReportBind($stmt, $params);
    if ($limit !== null) {
        $stmt->bindValue(':report_limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':report_offset', $offset, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt;
}

/**
 * Per pembelajar: progres materi & XP = sepanjang waktu;
 * statistik kuis = mengikuti filter kuis/periode/status.
 */
function hkReportLearnerRows(PDO $db, array $filters, ?int $limit = 15, int $offset = 0): PDOStatement
{
    [$qWhere, $qParams] = hkReportAttemptConditions($filters, 'r', 'q', false);
    [$lWhere, $lParams] = hkReportAttemptConditions($filters, 'last_r', 'l', false);
    $outer = '';
    $outerParams = [];
    if ($filters['user_id'] > 0) {
        $outer = ' AND u.id = :outer_user';
        $outerParams['outer_user'] = $filters['user_id'];
    }
    $sql = "SELECT u.id AS user_id, u.username, u.xp, u.level,
                   COALESCE(mp.completed_materials,0) AS completed_materials,
                   COALESCE(qr.attempts,0) AS attempts,
                   COALESCE(qr.passed_attempts,0) AS passed_attempts,
                   qr.best_score,
                   last_result.score AS last_score,
                   last_result.completed_at AS last_completed_at
            FROM users u
            LEFT JOIN (
                SELECT user_id, COUNT(DISTINCT material_id) AS completed_materials
                FROM user_progress WHERE status='completed' GROUP BY user_id
            ) mp ON mp.user_id=u.id
            LEFT JOIN (
                SELECT r.user_id, COUNT(*) AS attempts,
                       SUM(CASE WHEN r.is_passed=1 THEN 1 ELSE 0 END) AS passed_attempts,
                       MAX(r.score) AS best_score
                FROM user_quiz_results r WHERE 1=1 $qWhere
                GROUP BY r.user_id
            ) qr ON qr.user_id=u.id
            LEFT JOIN user_quiz_results last_result
               ON last_result.id = (
                  SELECT last_r.id FROM user_quiz_results last_r
                  WHERE last_r.user_id=u.id $lWhere
                  ORDER BY last_r.completed_at DESC, last_r.id DESC LIMIT 1
               )
            WHERE u.role='user' $outer
            ORDER BY COALESCE(qr.attempts,0) DESC, u.xp DESC, u.id ASC";
    if ($limit !== null) {
        $sql .= ' LIMIT :report_limit OFFSET :report_offset';
    }
    $stmt = $db->prepare($sql);
    hkReportBind($stmt, $qParams + $lParams + $outerParams);
    if ($limit !== null) {
        $stmt->bindValue(':report_limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':report_offset', $offset, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt;
}

function hkReportLearnerCount(PDO $db, array $filters): int
{
    $sql = "SELECT COUNT(*) FROM users WHERE role='user'";
    if ($filters['user_id'] > 0) {
        $stmt = $db->prepare($sql . ' AND id=:user_id');
        $stmt->execute(['user_id' => $filters['user_id']]);
        return (int)$stmt->fetchColumn();
    }
    return (int)$db->query($sql)->fetchColumn();
}

function hkReportQuery(array $filters, array $extra = []): string
{
    $data = [
        'user_id' => $filters['user_id'] ?: null,
        'quiz_id' => $filters['quiz_id'] ?: null,
        'from' => $filters['from'] ?: null,
        'to' => $filters['to'] ?: null,
        'status' => $filters['status'] !== 'all' ? $filters['status'] : null,
    ];
    foreach ($extra as $k => $v) {
        $data[$k] = $v;
    }
    return http_build_query(array_filter($data, static function ($value) {
        return $value !== null && $value !== '';
    }));
}

function hkReportScore($score): string
{
    return $score === null ? '—' : number_format((float)$score, 0, ',', '.');
}

function hkReportCsvCell($value): string
{
    $text = (string)($value ?? '');
    // Cegah formula injection ketika file dibuka di Excel/LibreOffice.
    if (preg_match('/^[\s\x00-\x1F]*[=+\-@]/u', $text)) {
        return "'" . $text;
    }
    return $text;
}
