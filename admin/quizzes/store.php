<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hirakaseiCsrfValid($_POST['csrf_token']??null)) {
    $_SESSION['error']='Permintaan tidak valid. Muat ulang formulir.';
    header('Location: index.php'); exit;
}
try {
    [$category,$materialId,$title,$description,$xp,$passing,$deadline]=h52QuizData($db,$_POST);
    $stmt=$db->prepare('INSERT INTO quizzes (category,material_id,title,description,xp_reward,passing_score,deadline) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([$category,$materialId,$title,$description,$xp,$passing,$deadline]);
    $_SESSION['success']='Kuis berhasil ditambahkan. Silakan lengkapi soal.';
    header('Location: ../questions/create.php?quiz_id='.(int)$db->lastInsertId()); exit;
} catch (InvalidArgumentException $e) {
    $_SESSION['error']=$e->getMessage();
} catch (Throwable $e) {
    error_log('Hirakasei admin quiz save: '.$e->getMessage());
    $_SESSION['error']='Kuis belum dapat disimpan. Periksa pengaturan database.';
}
header('Location: create.php');exit;
