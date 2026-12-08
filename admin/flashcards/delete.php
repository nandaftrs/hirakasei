<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD']!=='POST' || !hirakaseiCsrfValid($_POST['csrf_token']??null)) {
    $_SESSION['error']='Permintaan hapus tidak valid.';header('Location: index.php');exit;
}
$id=h52PositiveId($_POST['id']??0);
if (!$id) {$_SESSION['error']='ID flashcard tidak valid.';header('Location: index.php');exit;}
try {
    $s=$db->prepare('SELECT image_path FROM flashcards WHERE id=?');$s->execute([$id]);$old=$s->fetch(PDO::FETCH_ASSOC);
    if (!$old) throw new InvalidArgumentException('Flashcard tidak ditemukan.');
    $d=$db->prepare('DELETE FROM flashcards WHERE id=?');$d->execute([$id]);
    if ($d->rowCount()) h52RemoveImage($old['image_path'],__DIR__.'/../../assets/images/flashcards');
    $_SESSION['success']='Flashcard dihapus.';
} catch (InvalidArgumentException $e) {$_SESSION['error']=$e->getMessage();}
catch (Throwable $e) {error_log('Hirakasei flashcard delete: '.$e->getMessage());$_SESSION['error']='Flashcard tidak dapat dihapus.';}
header('Location: index.php');exit;
