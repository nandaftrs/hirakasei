<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD']!=='POST' || !hirakaseiCsrfValid($_POST['csrf_token']??null)) {
    $_SESSION['error']='Formulir tidak valid. Silakan muat ulang.';
    header('Location: ../quizzes/index.php');exit;
}
$quizId=h52PositiveId($_POST['quiz_id']??0);
$id=0;
$back='create.php?quiz_id='.$quizId;
if (!$quizId || (false)) {$_SESSION['error']='ID soal/kuis tidak valid.';header('Location: ../quizzes/index.php');exit;}
$newImage=null;
$directory=__DIR__.'/../../assets/images/questions';
try {
    $exists=$db->prepare('SELECT id FROM quizzes WHERE id=?');$exists->execute([$quizId]);
    if (!$exists->fetchColumn()) throw new InvalidArgumentException('Kuis tidak ditemukan.');
    [$type,$question,$a,$b,$c,$d,$answer,$explanation,$mode,$orderingJson]=h52QuestionData($_POST);
    $currentImage=null;
    $newImage=h52UploadImage('question_image',$directory,'q_');
    $removeImage=!empty($_POST['remove_image']);
    $image=$newImage ?? ($removeImage ? null : $currentImage);
    $stmt=$db->prepare('INSERT INTO questions (quiz_id,type,drag_drop_mode,ordering_tokens,question_text,image_path,option_a,option_b,option_c,option_d,correct_answer,explanation) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$quizId,$type,$mode,$orderingJson,$question,$image,$a,$b,$c,$d,$answer,$explanation]);
    $_SESSION['success']='Soal berhasil ditambahkan.';
    header('Location: '.$back);exit;
} catch (InvalidArgumentException $e) {
    $_SESSION['error']=$e->getMessage();
} catch (Throwable $e) {
    error_log('Hirakasei questions save: '.$e->getMessage());
    $_SESSION['error']='Soal tidak dapat disimpan. Pastikan migrasi 005 sudah dijalankan dan tabel questions memiliki kolom image_path.';
}
if ($newImage) h52RemoveImage($newImage,$directory);
header('Location: ' . $back);exit;
