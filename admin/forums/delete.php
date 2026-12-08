<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();

$id = $_GET['id'] ?? 0;

if ($id) {
    try {
        $stmt = $db->prepare("DELETE FROM forums WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Topik diskusi beserta komentarnya berhasil dihapus.";
    } catch(PDOException $e) {
        $_SESSION['error'] = "Gagal menghapus topik diskusi.";
    }
}
header("Location: index.php");
exit;
