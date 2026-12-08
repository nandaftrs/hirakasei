<?php
/** Fungsi pembantu administrasi akun pembelajar (tidak mengubah skema/database). */

function hkAdminUserEscape($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function hkAdminUserCsrfToken(): string
{
    if (!isset($_SESSION['hk_admin_user_csrf']) || !is_string($_SESSION['hk_admin_user_csrf']) || strlen($_SESSION['hk_admin_user_csrf']) !== 64) {
        $_SESSION['hk_admin_user_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['hk_admin_user_csrf'];
}

function hkAdminUserCsrfValid($provided): bool
{
    return is_string($provided) && hash_equals(hkAdminUserCsrfToken(), $provided);
}

function hkAdminUserValidId($value): int
{
    if (!is_scalar($value) || !preg_match('/^[1-9][0-9]{0,9}$/D', (string)$value)) {
        return 0;
    }
    $id = (int)$value;
    return $id > 0 && $id <= 2147483647 ? $id : 0;
}

/**
 * Riwayat pembelajar harus tetap utuh untuk pelaporan/penelitian.
 * Penghapusan hanya diperbolehkan jika SEMUA tabel aktivitas kosong untuk akun ini.
 */
function hkAdminUserHistoryCounts(PDO $db, int $userId): array
{
    $tables = [
        'user_progress' => 'Progres materi',
        'user_quiz_results' => 'Riwayat kuis',
        'user_badges' => 'Badge',
        'forums' => 'Topik forum',
        'forum_comments' => 'Komentar forum',
    ];
    $counts = [];
    foreach ($tables as $table => $description) {
        // Nama tabel bersifat statis, bukan berasal dari input pengguna.
        $stmt = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE user_id = ?');
        $stmt->execute([$userId]);
        $counts[$table] = (int)$stmt->fetchColumn();
    }
    return $counts;
}

function hkAdminUserHasHistory(array $counts): bool
{
    foreach ($counts as $count) {
        if ((int)$count > 0) {
            return true;
        }
    }
    return false;
}

function hkAdminUserHistoryLabel(array $counts): string
{
    $labels = [
        'user_progress' => 'progres materi',
        'user_quiz_results' => 'hasil kuis',
        'user_badges' => 'badge',
        'forums' => 'topik forum',
        'forum_comments' => 'komentar forum',
    ];
    $found = [];
    foreach ($labels as $key => $label) {
        if (!empty($counts[$key])) {
            $found[] = $label;
        }
    }
    return implode(', ', $found);
}
