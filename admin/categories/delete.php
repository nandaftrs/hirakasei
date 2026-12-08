<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/material_admin.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {header('Location: index.php');exit;}
if (!hirakaseiCsrfValid($_POST['csrf_token'] ?? null)) {http_response_code(403);exit('Token formulir tidak valid.');}
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {$_SESSION['error']='ID kategori tidak valid.';header('Location: index.php');exit;}
try {
    $db->beginTransaction();
    // Lock baris induk: operasi INSERT materi yang memiliki FK ke kategori
    // membutuhkan shared lock dan menunggu hingga transaksi ini selesai.
    $stmt = $db->prepare('SELECT slug FROM categories WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $slug = $stmt->fetchColumn();
    if ($slug === false) throw new DomainException('Kategori tidak ditemukan.');
    if (hkReservedCategory($slug)) throw new DomainException('Kategori bawaan tidak dapat dihapus.');
    $count = $db->prepare('SELECT COUNT(*) FROM materials WHERE category_id = ?');
    $count->execute([$id]);
    if ((int)$count->fetchColumn() > 0) throw new DomainException('Kategori masih berisi materi. Pindahkan materi terlebih dahulu.');
    $stmt = $db->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $db->commit();
    $_SESSION['success'] = 'Kategori kosong berhasil dihapus.';
} catch (DomainException $e) {
    if ($db->inTransaction()) $db->rollBack();
    $_SESSION['error'] = $e->getMessage();
} catch (PDOException $e) {
    if ($db->inTransaction()) $db->rollBack();
    error_log('Category delete failed: ' . $e->getCode());
    $_SESSION['error'] = 'Kategori gagal dihapus. Pastikan kategori tidak digunakan materi.';
}
header('Location: index.php');exit;
