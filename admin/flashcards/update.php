<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
require_once '../../functions/flashcard_sources.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD']!=='POST' || !hirakaseiCsrfValid($_POST['csrf_token']??null)) {
    $_SESSION['error']='Formulir tidak valid. Muat ulang halaman.';
    header('Location: index.php');exit;
}
$id=h52PositiveId($_POST['id']??0);
if(!$id){$_SESSION['error']='ID flashcard tidak valid.';header('Location: index.php');exit;}
$directory=__DIR__.'/../../assets/images/flashcards';
$newImage=null;
try {
    [$category,$materialId,$character,$romaji,$meaning,$word,$wordRomaji,$wordMeaning]=h52FlashcardData($db,$_POST);
    $q=$db->prepare('SELECT image_path FROM flashcards WHERE id=?');
    $q->execute([$id]);
    $existing=$q->fetch(PDO::FETCH_ASSOC);
    if(!$existing) throw new InvalidArgumentException('Flashcard tidak ditemukan.');
    $oldImage=$existing['image_path']??null;
    $removeImage=!empty($_POST['remove_image']);
    $hasUpload=isset($_FILES['flashcard_image']) && ($_FILES['flashcard_image']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE;
    $willHaveImage=$hasUpload || (!$removeImage && !empty($oldImage));
    [$credit,$source]=hkFlashcardSourceData($_POST,$willHaveImage);
    $newImage=h52UploadImage('flashcard_image',$directory,'fc_');
    $image=$newImage??($removeImage?null:$oldImage);
    $update=$db->prepare('UPDATE flashcards SET category=?,material_id=?,character_text=?,romaji=?,meaning=?,image_path=?,image_credit=?,image_source_url=?,example_word=?,example_romaji=?,example_meaning=? WHERE id=?');
    $update->execute([$category,$materialId,$character,$romaji,$meaning,$image,$credit,$source,$word,$wordRomaji,$wordMeaning,$id]);
    if($oldImage && $oldImage!==$image) h52RemoveImage($oldImage,$directory);
    $_SESSION['success']='Flashcard berhasil diperbarui.';
    header('Location: index.php');exit;
} catch (InvalidArgumentException $e) {
    $_SESSION['error']=$e->getMessage();
} catch (Throwable $e) {
    error_log('Hirakasei flashcard update: '.$e->getMessage());
    $_SESSION['error']='Flashcard belum dapat diperbarui. Pastikan migrasi sumber gambar sudah dijalankan.';
}
if($newImage) h52RemoveImage($newImage,$directory);
header('Location: edit.php?id='.$id);exit;
