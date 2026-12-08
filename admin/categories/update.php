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
    $v = hkCategoryData($_POST);
    $stmt = $db->prepare('SELECT slug FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $oldSlug = $stmt->fetchColumn();
    if ($oldSlug === false) throw new DomainException('Kategori tidak ditemukan.');
    if (hkReservedCategory($oldSlug) && $v['slug'] !== $oldSlug) {
        throw new DomainException('Slug kategori sistem tidak boleh diubah.');
    }
    // Mengganti nama/deskripsi tidak menyentuh materi. Slug Minna dikunci
    // jika sudah memiliki materi bernomor bab, karena mempengaruhi validasi bab.
    if ($oldSlug === 'minna-no-nihongo-i' && $v['slug'] !== $oldSlug) {
        $check = $db->prepare('SELECT COUNT(*) FROM materials WHERE category_id = ? AND chapter_number IS NOT NULL');
        $check->execute([$id]);
        if ((int)$check->fetchColumn() > 0) {
            throw new DomainException('Slug Minna no Nihongo tidak dapat diganti selama ada materi bernomor bab.');
        }
    }
    $stmt = $db->prepare('UPDATE categories SET name = :name, slug = :slug, description = :description WHERE id = :id');
    $stmt->execute($v + ['id'=>$id]);
    $_SESSION['success'] = 'Kategori berhasil diperbarui tanpa memindahkan materi.';
    header('Location: index.php');exit;
} catch (DomainException $e) {
    $_SESSION['error'] = $e->getMessage();
} catch (PDOException $e) {
    error_log('Category update failed: ' . $e->getCode());
    $_SESSION['error'] = $e->getCode() === '23000' ? 'Slug kategori sudah digunakan.' : 'Gagal memperbarui kategori.';
}
header('Location: index.php?edit=' . $id);exit;
