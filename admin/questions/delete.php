<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD']!=='POST' || !hirakaseiCsrfValid($_POST['csrf_token']??null)) {
    $_SESSION['error']='Permintaan hapus soal tidak valid.';
    header('Location: ../quizzes/index.php');exit;
}
$id=h52PositiveId($_POST['id']??0);$quizId=h52PositiveId($_POST['quiz_id']??0);
if (!$id || !$quizId) {$_SESSION['error']='ID soal tidak valid.';header('Location: ../quizzes/index.php');exit;}
try {
    $stmt=$db->prepare('SELECT image_path FROM questions WHERE id=? AND quiz_id=?');
    $stmt->execute([$id,$quizId]);$row=$stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) throw new InvalidArgumentException('Soal tidak ditemukan.');
    $del=$db->prepare('DELETE FROM questions WHERE id=? AND quiz_id=?');$del->execute([$id,$quizId]);
    if ($del->rowCount()) h52RemoveImage($row['image_path'],__DIR__.'/../../assets/images/questions');
    $_SESSION['success']='Soal berhasil dihapus.';
} catch (InvalidArgumentException $e) {$_SESSION['error']=$e->getMessage();}
catch (Throwable $e) {error_log('Hirakasei question delete: '.$e->getMessage());$_SESSION['error']='Soal tidak dapat dihapus.';}
header('Location: create.php?quiz_id='.$quizId);exit;
