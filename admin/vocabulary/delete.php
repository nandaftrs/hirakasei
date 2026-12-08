<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();

$id = $_GET['id'] ?? 0;

try {
    $stmt = $db->prepare("DELETE FROM vocabularies WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Kosakata berhasil dihapus.";
} catch(PDOException $e) {
    $_SESSION['error'] = "Gagal menghapus kosakata.";
}

header("Location: index.php");
exit;
