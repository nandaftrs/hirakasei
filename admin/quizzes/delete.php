<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD']!=='POST' || !hirakaseiCsrfValid($_POST['csrf_token']??null)) {
    $_SESSION['error']='Permintaan hapus tidak valid.';
    header('Location: index.php');exit;
}
$id=h52PositiveId($_POST['id']??0);
if (!$id) {$_SESSION['error']='ID kuis tidak valid.';header('Location: index.php');exit;}
try {
    $c=$db->prepare('SELECT COUNT(*) FROM user_quiz_results WHERE quiz_id=?');
    $c->execute([$id]);
    if ((int)$c->fetchColumn()>0) {
        $_SESSION['error']='Kuis sudah memiliki hasil pengerjaan. Penghapusan diblokir agar riwayat pengguna tidak hilang.';
    } else {
        $st=$db->prepare('DELETE FROM quizzes WHERE id=?');$st->execute([$id]);
        $_SESSION['success']=$st->rowCount()?'Kuis dihapus.':'Kuis tidak ditemukan.';
    }
} catch (Throwable $e) {error_log('Hirakasei quiz delete: '.$e->getMessage());$_SESSION['error']='Kuis tidak dapat dihapus.';}
header('Location: index.php');exit;
