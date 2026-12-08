<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
require_once '../../functions/flashcard_sources.php';
requireAdmin();
$id=h52PositiveId($_GET['id']??0);
if(!$id){$_SESSION['error']='ID flashcard tidak valid.';header('Location: index.php');exit;}
$q=$db->prepare('SELECT * FROM flashcards WHERE id=?');
$q->execute([$id]);
$flashcard=$q->fetch(PDO::FETCH_ASSOC);
if(!$flashcard){$_SESSION['error']='Flashcard tidak ditemukan.';header('Location: index.php');exit;}
$availableMaterials=$db->query('SELECT id,title,chapter_number FROM materials ORDER BY (chapter_number IS NULL),chapter_number ASC,title ASC')->fetchAll(PDO::FETCH_ASSOC);
$page_title='Edit Flashcard';
include '../../includes/header.php';
include __DIR__.'/_form.php';
include '../../includes/footer.php';
