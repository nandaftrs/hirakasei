<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hirakaseiCsrfValid($_POST['csrf_token'] ?? null)) {
    $_SESSION['error'] = 'Penghapusan dibatalkan: formulir tidak valid.';
    header('Location: index.php');
    exit;
}
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    $_SESSION['error'] = 'ID badge tidak valid.';
    header('Location: index.php');
    exit;
}
try {
    $stmt = $db->prepare('DELETE FROM badges WHERE id = ?');
    $stmt->execute([$id]);
    $_SESSION['success'] = $stmt->rowCount() ? 'Badge berhasil dihapus.' : 'Badge tidak ditemukan.';
} catch (PDOException $e) {
    error_log('Hirakasei badge delete failed: ' . $e->getCode());
    $_SESSION['error'] = 'Gagal menghapus badge.';
}
header('Location: index.php');
exit;
