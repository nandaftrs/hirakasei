<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/material_admin.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}
if (!hirakaseiCsrfValid($_POST['csrf_token'] ?? null)) {
    http_response_code(403); exit('Token formulir tidak valid. Muat ulang halaman.');
}
try {
    $v = hkMaterialData($db, $_POST);
    $query = $db->prepare('SELECT id FROM materials WHERE slug = ? LIMIT 1');
    $query->execute([$v['slug']]);
    if ($query->fetchColumn()) {
        throw new DomainException('Slug materi sudah digunakan. Gunakan slug lain.');
    }
    $stmt = $db->prepare('INSERT INTO materials
        (category_id, title, slug, content, type, chapter_number, xp_reward, public_preview, created_at, updated_at)
        VALUES (:category_id, :title, :slug, :content, :type, :chapter_number, :xp_reward, :public_preview, NOW(), NOW())');
    $stmt->execute($v);
    $_SESSION['success'] = 'Materi berhasil ditambahkan.';
    header('Location: index.php'); exit;
} catch (DomainException $e) {
    $_SESSION['error'] = $e->getMessage();
} catch (PDOException $e) {
    error_log('Material store failed: ' . $e->getCode());
    $_SESSION['error'] = ($e->getCode() === '23000')
        ? 'Materi gagal disimpan karena slug atau kategori tidak valid.'
        : 'Gagal menyimpan materi. Pastikan migrasi 003 sudah diterapkan.';
}
header('Location: create.php'); exit;
