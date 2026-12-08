<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hirakaseiCsrfValid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Permintaan tidak valid. Muat ulang daftar materi.');
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    $_SESSION['error'] = 'ID materi tidak valid.';
    header('Location: index.php');
    exit;
}
try {
    $db->beginTransaction();
    // user_progress memiliki foreign key cascade, tetapi hapus eksplisit sesuai perilaku lama.
    $stmtProgress = $db->prepare('DELETE FROM user_progress WHERE material_id = ?');
    $stmtProgress->execute([$id]);
    $stmt = $db->prepare('DELETE FROM materials WHERE id = ?');
    $stmt->execute([$id]);
    $db->commit();
    $_SESSION['success'] = 'Materi berhasil dihapus.';
} catch (PDOException $e) {
    if ($db->inTransaction()) $db->rollBack();
    error_log('Material delete failed: ' . $e->getCode());
    $_SESSION['error'] = 'Gagal menghapus materi. Silakan periksa data terkait.';
}
header('Location: index.php');
exit;
