<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
require_once '../../functions/flashcard_sources.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD']!=='POST' || !hirakaseiCsrfValid($_POST['csrf_token']??null)) {
    $_SESSION['error']='Formulir tidak valid. Muat ulang halaman.';
    header('Location: create.php');exit;
}
$directory=__DIR__.'/../../assets/images/flashcards';
$newImage=null;
try {
    [$category,$materialId,$character,$romaji,$meaning,$word,$wordRomaji,$wordMeaning]=h52FlashcardData($db,$_POST);
    $hasUpload=isset($_FILES['flashcard_image']) && ($_FILES['flashcard_image']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE;
    [$credit,$source]=hkFlashcardSourceData($_POST,$hasUpload);
    $newImage=h52UploadImage('flashcard_image',$directory,'fc_');
    $insert=$db->prepare('INSERT INTO flashcards (category,material_id,character_text,romaji,meaning,image_path,image_credit,image_source_url,example_word,example_romaji,example_meaning) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    $insert->execute([$category,$materialId,$character,$romaji,$meaning,$newImage,$credit,$source,$word,$wordRomaji,$wordMeaning]);
    $_SESSION['success']='Flashcard berhasil ditambahkan.';
    header('Location: index.php');exit;
} catch (InvalidArgumentException $e) {
    $_SESSION['error']=$e->getMessage();
} catch (Throwable $e) {
    error_log('Hirakasei flashcard create: '.$e->getMessage());
    $_SESSION['error']='Flashcard belum dapat disimpan. Pastikan migrasi sumber gambar sudah dijalankan.';
}
if($newImage) h52RemoveImage($newImage,$directory);
header('Location: create.php');exit;
