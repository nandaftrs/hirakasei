<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
require_once '../../functions/flashcard_sources.php';
requireAdmin();
$availableMaterials=$db->query('SELECT id,title,chapter_number FROM materials ORDER BY (chapter_number IS NULL),chapter_number ASC,title ASC')->fetchAll(PDO::FETCH_ASSOC);
$flashcard=[];
$page_title='Tambah Flashcard';
include '../../includes/header.php';
include __DIR__.'/_form.php';
include '../../includes/footer.php';
