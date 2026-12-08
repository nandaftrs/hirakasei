<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hirakaseiCsrfValid($_POST['csrf_token'] ?? null)) {
    $_SESSION['error'] = 'Permintaan tidak valid. Muat ulang halaman badge.';
    header('Location: index.php');
    exit;
}
$name = trim((string) ($_POST['name'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$icon = trim((string) ($_POST['icon_path'] ?? 'fas fa-medal'));
$type = (string) ($_POST['requirement_type'] ?? '');
$value = filter_var($_POST['requirement_value'] ?? null, FILTER_VALIDATE_INT);

if ($name === '' || (function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name)) > 100 || (function_exists('mb_strlen') ? mb_strlen($description, 'UTF-8') : strlen($description)) > 2000
    || !in_array($type, ['xp', 'streak', 'quiz', 'material'], true)
    || $value === false || $value < 1 || $value > 1000000
    || strlen($icon) > 255
    || !preg_match('/^(?:fas|far|fab) fa-[a-z0-9-]+(?: fa-[a-z0-9-]+)*$/', $icon)) {
    $_SESSION['error'] = 'Isian badge tidak valid. Gunakan ikon FontAwesome, pilih syarat, dan isi nilai minimal 1.';
    header('Location: index.php');
    exit;
}
try {
    $stmt = $db->prepare('INSERT INTO badges (name, description, icon_path, requirement_type, requirement_value) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$name, $description, $icon, $type, $value]);
    $_SESSION['success'] = 'Badge berhasil dibuat!';
} catch (PDOException $e) {
    error_log('Hirakasei badge create failed: ' . $e->getCode());
    $_SESSION['error'] = 'Gagal menyimpan badge.';
}
header('Location: index.php');
exit;
