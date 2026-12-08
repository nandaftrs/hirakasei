<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/material_admin.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {header('Location: index.php');exit;}
if (!hirakaseiCsrfValid($_POST['csrf_token'] ?? null)) {http_response_code(403);exit('Token formulir tidak valid.');}
try {
    $v = hkCategoryData($_POST);
    $stmt = $db->prepare('INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)');
    $stmt->execute($v);
    $_SESSION['success'] = 'Kategori berhasil dibuat. Sekarang Anda dapat memilihnya ketika mengedit materi.';
} catch (DomainException $e) {
    $_SESSION['error'] = $e->getMessage();
} catch (PDOException $e) {
    error_log('Category store failed: ' . $e->getCode());
    $_SESSION['error'] = $e->getCode() === '23000' ? 'Slug kategori sudah digunakan.' : 'Gagal membuat kategori.';
}
header('Location: index.php');exit;
