<?php
/** Export CSV (hanya administrator) — Tahap 5.3 */
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/reporting.php';
requireAdmin();

$filters = hkReportFilters($_GET);
$type = isset($_GET['type']) && is_string($_GET['type']) ? $_GET['type'] : '';
if (!in_array($type, ['attempts', 'learners'], true)) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Jenis laporan tidak dikenal.');
}

// Hindari output lain sebelum header agar file CSV tidak rusak.
while (ob_get_level() > 0) {
    ob_end_clean();
}
$filename = 'hirakasei_' . ($type === 'attempts' ? 'hasil_kuis' : 'progres_pembelajar') . '_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, private');
header('Pragma: no-cache');

$out = fopen('php://output', 'w');
if ($out === false) {
    http_response_code(500);
    exit;
}
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM untuk Excel (huruf Jepang).
$delimiter = ','; // Sesuai pemisah daftar Excel pada komputer penguji; tetap UTF-8 BOM untuk huruf Jepang.

if ($type === 'attempts') {
    fputcsv($out, ['ID Hasil', 'Tanggal', 'Pembelajar', 'Kuis', 'Nilai', 'Batas Lulus', 'Status'], $delimiter);
    $stmt = hkReportAttemptRows($db, $filters, null);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, [
            (int)$row['id'],
            $row['completed_at'],
            hkReportCsvCell($row['username']),
            hkReportCsvCell($row['quiz_title']),
            (int)$row['score'],
            (int)$row['passing_score'],
            $row['is_passed'] ? 'Lulus' : 'Belum Lulus',
        ], $delimiter);
    }
} else {
    fputcsv($out, ['ID Pembelajar', 'Pembelajar', 'Materi Selesai (Total)', 'Percobaan Kuis (Filter)', 'Percobaan Lulus (Filter)', 'Nilai Terakhir (Filter)', 'Nilai Terbaik (Filter)', 'XP Total', 'Level'], $delimiter);
    $stmt = hkReportLearnerRows($db, $filters, null);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, [
            (int)$row['user_id'],
            hkReportCsvCell($row['username']),
            (int)$row['completed_materials'],
            (int)$row['attempts'],
            (int)$row['passed_attempts'],
            $row['last_score'] === null ? '' : (int)$row['last_score'],
            $row['best_score'] === null ? '' : (int)$row['best_score'],
            (int)$row['xp'],
            (int)$row['level'],
        ], $delimiter);
    }
}
fclose($out);
exit;
