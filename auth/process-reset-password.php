<?php
require_once '../config/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($token) || empty($email) || empty($password) || empty($confirm)) {
        $_SESSION['error'] = "Semua kolom harus diisi.";
        header("Location: reset-password.php?token=$token&email=" . urlencode($email));
        exit;
    }

    if ($password !== $confirm) {
        $_SESSION['error'] = "Konfirmasi password tidak cocok.";
        header("Location: reset-password.php?token=$token&email=" . urlencode($email));
        exit;
    }

    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password minimal 6 karakter.";
        header("Location: reset-password.php?token=$token&email=" . urlencode($email));
        exit;
    }

    // Validasi token sekali lagi
    $stmt = $db->prepare("SELECT * FROM password_resets WHERE email = ? AND token = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$email, $token]);
    $reset = $stmt->fetch();

    if (!$reset) {
        $_SESSION['error'] = "Link reset password tidak valid atau sudah kadaluarsa.";
        header("Location: login.php");
        exit;
    }

    // Hash password baru
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $db->beginTransaction();

        // Update password user
        $update = $db->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->execute([$hashed_password, $email]);

        // Hapus token reset password
        $delete = $db->prepare("DELETE FROM password_resets WHERE email = ?");
        $delete->execute([$email]);

        $db->commit();

        $_SESSION['success'] = "Password Anda berhasil diperbarui! Silakan login dengan password baru.";
        header("Location: login.php");
        exit;
    } catch(PDOException $e) {
        $db->rollBack();
        $_SESSION['error'] = "Terjadi kesalahan sistem. Gagal mereset password.";
        header("Location: reset-password.php?token=$token&email=" . urlencode($email));
        exit;
    }

} else {
    header("Location: login.php");
    exit;
}
