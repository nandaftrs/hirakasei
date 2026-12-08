<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kanji = trim($_POST['kanji'] ?? '');
    $onyomi = trim($_POST['onyomi'] ?? '');
    $kunyomi = trim($_POST['kunyomi'] ?? '');
    $hiragana = trim($_POST['hiragana'] ?? '');
    $romaji = trim($_POST['romaji'] ?? '');
    $meaning = trim($_POST['meaning'] ?? '');
    $example_sentence = trim($_POST['example_sentence'] ?? '');

    if (empty($kanji) || empty($hiragana) || empty($meaning)) {
        $_SESSION['error'] = "Mohon lengkapi semua field wajib.";
        header("Location: create.php");
        exit;
    }

    try {
        $stmt = $db->prepare("INSERT INTO vocabularies (kanji, onyomi, kunyomi, hiragana, romaji, meaning, example_sentence) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kanji, $onyomi, $kunyomi, $hiragana, $romaji, $meaning, $example_sentence]);
        
        $_SESSION['success'] = "Kosakata berhasil ditambahkan!";
        header("Location: index.php");
        exit;
    } catch(PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan sistem: " . $e->getMessage();
        header("Location: create.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
