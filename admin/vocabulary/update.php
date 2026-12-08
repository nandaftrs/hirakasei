<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $kanji = trim($_POST['kanji'] ?? '');
    $onyomi = trim($_POST['onyomi'] ?? '');
    $kunyomi = trim($_POST['kunyomi'] ?? '');
    $hiragana = trim($_POST['hiragana'] ?? '');
    $romaji = trim($_POST['romaji'] ?? '');
    $meaning = trim($_POST['meaning'] ?? '');
    $example_sentence = trim($_POST['example_sentence'] ?? '');

    if (empty($kanji) || empty($hiragana) || empty($meaning)) {
        $_SESSION['error'] = "Mohon lengkapi semua field wajib.";
        header("Location: edit.php?id=" . $id);
        exit;
    }

    try {
        $stmt = $db->prepare("UPDATE vocabularies SET kanji = ?, onyomi = ?, kunyomi = ?, hiragana = ?, romaji = ?, meaning = ?, example_sentence = ? WHERE id = ?");
        $stmt->execute([$kanji, $onyomi, $kunyomi, $hiragana, $romaji, $meaning, $example_sentence, $id]);
        
        $_SESSION['success'] = "Kosakata berhasil diperbarui!";
        header("Location: index.php");
        exit;
    } catch(PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan sistem: " . $e->getMessage();
        header("Location: edit.php?id=" . $id);
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
