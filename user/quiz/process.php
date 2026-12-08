<?php
/** Hirakasei Tahap 3: evaluasi kuis, transaksi XP, dan review per percobaan. */
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/quiz_rules.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$quizIdRaw = $_POST['quiz_id'] ?? null;
$quizId = is_scalar($quizIdRaw) && ctype_digit((string) $quizIdRaw) ? (int) $quizIdRaw : 0;
$userId = (int) ($_SESSION['user_id'] ?? 0);
$answers = $_POST['answers'] ?? [];
$nonce = $_POST['quiz_nonce'] ?? null;
$form = $_SESSION['quiz_attempt_forms'][$quizId] ?? null;

if ($quizId <= 0 || $userId <= 0 || !hirakaseiCsrfValid($_POST['csrf_token'] ?? null)
    || !is_array($answers) || !is_array($form)
    || !is_string($nonce) || !is_string($form['token'] ?? null)
    || !hash_equals($form['token'], $nonce)
    || (time() - (int) ($form['created_at'] ?? 0)) > 7200) {
    $_SESSION['error'] = 'Formulir kuis tidak valid atau kedaluwarsa. Silakan buka kuis kembali.';
    header('Location: index.php');
    exit;
}

try {
    $db->beginTransaction();

    // Mengunci satu baris pengguna akan menserialkan semua penyelesaian kuis oleh akun ini.
    $userStmt = $db->prepare('SELECT xp, level FROM users WHERE id = ? FOR UPDATE');
    $userStmt->execute([$userId]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        throw new RuntimeException('Akun pengguna tidak ditemukan.');
    }

    $quizStmt = $db->prepare('SELECT id, title, xp_reward, passing_score, deadline FROM quizzes WHERE id = ?');
    $quizStmt->execute([$quizId]);
    $quiz = $quizStmt->fetch(PDO::FETCH_ASSOC);
    if (!$quiz) {
        throw new RuntimeException('Kuis tidak ditemukan.');
    }
    if (!empty($quiz['deadline']) && strtotime((string) $quiz['deadline']) < time()) {
        throw new RuntimeException('Batas waktu kuis telah berakhir.');
    }

    // Pengecekan di dalam transaksi wajib dilakukan walau start.php sudah memeriksanya.
    $countStmt = $db->prepare('SELECT COUNT(*) FROM user_quiz_results WHERE user_id = ? AND quiz_id = ?');
    $countStmt->execute([$userId, $quizId]);
    if ((int) $countStmt->fetchColumn() >= HIRAKASEI_MAX_QUIZ_ATTEMPTS) {
        throw new RuntimeException('Batas tiga percobaan kuis sudah habis.');
    }

    $questionStmt = $db->prepare('SELECT * FROM questions WHERE quiz_id = ? ORDER BY id ASC');
    $questionStmt->execute([$quizId]);
    $questions = $questionStmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$questions) {
        throw new RuntimeException('Kuis belum memiliki soal.');
    }

    // Jangan menerima soal milik kuis lain atau daftar soal yang berubah di tengah pengerjaan.
    $expectedIds = array_map('intval', $form['question_ids'] ?? []);
    $actualIds = array_map(static fn($q): int => (int) $q['id'], $questions);
    sort($expectedIds);
    sort($actualIds);
    if ($expectedIds !== $actualIds) {
        throw new RuntimeException('Daftar soal telah diperbarui. Silakan mulai kuis kembali.');
    }
    if (!is_string($form['fingerprint'] ?? null) || !hash_equals($form['fingerprint'], hirakaseiQuizFingerprint($questions))) {
        throw new RuntimeException('Isi atau kunci soal berubah. Silakan mulai kuis kembali.');
    }

    $reviewItems = [];
    $correctCount = 0;
    foreach ($questions as $question) {
        $answer = $answers[(string) $question['id']] ?? $answers[(int) $question['id']] ?? null;
        $snapshot = hirakaseiQuizSnapshot($question, $answer);
        $reviewItems[] = $snapshot;
        $correctCount += $snapshot['is_correct'] ? 1 : 0;
    }
    $total = count($questions);
    $score = (int) round($correctCount * 100 / $total);
    $passed = $score >= (int) $quiz['passing_score'];

    $passedStmt = $db->prepare('SELECT COUNT(*) FROM user_quiz_results WHERE user_id = ? AND quiz_id = ? AND is_passed = 1');
    $passedStmt->execute([$userId, $quizId]);
    $everPassed = (int) $passedStmt->fetchColumn() > 0;

    $insert = $db->prepare('INSERT INTO user_quiz_results (user_id, quiz_id, score, is_passed) VALUES (?, ?, ?, ?)');
    $insert->execute([$userId, $quizId, $score, $passed ? 1 : 0]);
    $resultId = (int) $db->lastInsertId();

    // Tabel tambahan Tahap 3 menyimpan jawaban dan salinan soal per percobaan.
    $json = json_encode(['version' => 1, 'questions' => $reviewItems], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    $reviewStmt = $db->prepare('INSERT INTO quiz_attempt_reviews (result_id, review_json) VALUES (?, ?)');
    $reviewStmt->execute([$resultId, $json]);

    $xpEarned = 0;
    $levelUp = 0;
    if ($passed && !$everPassed) {
        $xpEarned = max(0, (int) $quiz['xp_reward']);
        $newXp = max(0, (int) $user['xp']) + $xpEarned;
        $multiplier = max(1, (int) LEVEL_MULTIPLIER);
        $newLevel = max(1, (int) $user['level'], intdiv($newXp, $multiplier) + 1);
        $update = $db->prepare('UPDATE users SET xp = ?, level = ? WHERE id = ?');
        $update->execute([$newXp, $newLevel, $userId]);
        if ($newLevel > (int) $user['level']) {
            $levelUp = $newLevel;
        }
    }

    $db->commit();
    unset($_SESSION['quiz_attempt_forms'][$quizId]); // Nonce sekali pakai; POST ulang tidak memberi nilai/XP lagi.
    $_SESSION['quiz_award_notice'][$resultId] = ['xp' => $xpEarned, 'level' => $levelUp];

    // Badge dihitung setelah commit, agar kegagalan badge tidak menggagalkan hasil kuis.
    try {
        require_once '../../functions/badge_system.php';
        $badges = checkAndAwardBadges($db, $userId);
        if ($badges) {
            $_SESSION['new_badges_unlocked'] = count($badges);
        }
    } catch (Throwable $badgeError) {
        error_log('Hirakasei quiz badge check failed: ' . $badgeError->getMessage());
    }

    header('Location: result.php?id=' . $resultId);
    exit;
} catch (PDOException $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Hirakasei quiz database failed: ' . $e->getCode());
    $_SESSION['error'] = 'Gagal menyimpan hasil kuis. Pastikan migrasi Tahap 3 sudah dijalankan.';
} catch (RuntimeException $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    $_SESSION['error'] = $e->getMessage();
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Hirakasei quiz process failed: ' . $e->getMessage());
    $_SESSION['error'] = 'Gagal menyimpan hasil kuis. Periksa apakah migrasi Tahap 3 sudah dijalankan.';
}
header('Location: index.php');
exit;
