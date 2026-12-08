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
$id=h52PositiveId($_POST['id']??0);
$back='create.php?quiz_id='.$quizId;
if (!$quizId || (!$id)) {$_SESSION['error']='ID soal/kuis tidak valid.';header('Location: ../quizzes/index.php');exit;}
$newImage=null;
$directory=__DIR__.'/../../assets/images/questions';
try {
    $exists=$db->prepare('SELECT id FROM quizzes WHERE id=?');$exists->execute([$quizId]);
    if (!$exists->fetchColumn()) throw new InvalidArgumentException('Kuis tidak ditemukan.');
    [$type,$question,$a,$b,$c,$d,$answer,$explanation,$mode,$orderingJson]=h52QuestionData($_POST);
    $existingStmt=$db->prepare('SELECT image_path FROM questions WHERE id=? AND quiz_id=?');
    $existingStmt->execute([$id,$quizId]);$old=$existingStmt->fetch(PDO::FETCH_ASSOC);
    if (!$old) throw new InvalidArgumentException('Soal tidak ditemukan pada kuis tersebut.');
    $currentImage=$old['image_path']??null;
    $newImage=h52UploadImage('question_image',$directory,'q_');
    $removeImage=!empty($_POST['remove_image']);
    $image=$newImage ?? ($removeImage ? null : $currentImage);
    $stmt=$db->prepare('UPDATE questions SET type=?,drag_drop_mode=?,ordering_tokens=?,question_text=?,image_path=?,option_a=?,option_b=?,option_c=?,option_d=?,correct_answer=?,explanation=? WHERE id=? AND quiz_id=?');
    $stmt->execute([$type,$mode,$orderingJson,$question,$image,$a,$b,$c,$d,$answer,$explanation,$id,$quizId]);
    if ($currentImage && $currentImage!==$image) h52RemoveImage($currentImage,$directory);
    $_SESSION['success']='Soal berhasil diperbarui.';
    header('Location: '.$back);exit;
} catch (InvalidArgumentException $e) {
    $_SESSION['error']=$e->getMessage();
} catch (Throwable $e) {
    error_log('Hirakasei questions save: '.$e->getMessage());
    $_SESSION['error']='Soal tidak dapat disimpan. Pastikan migrasi 005 sudah dijalankan dan tabel questions memiliki kolom image_path.';
}
if ($newImage) h52RemoveImage($newImage,$directory);
header('Location: edit.php?id=' . $id . '&quiz_id=' . $quizId);exit;
