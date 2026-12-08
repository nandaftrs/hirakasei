<?php
require_once '../config/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $_SESSION['error'] = "Email wajib diisi.";
        header("Location: forgot-password.php");
        exit;
    }

    // Cek apakah email ada di database
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Buat token unik
        $token = bin2hex(random_bytes(32));
        
        // Simpan ke db
        $insert = $db->prepare("INSERT INTO password_resets (email, token) VALUES (?, ?)");
        $insert->execute([$email, $token]);

        $reset_link = APP_URL . "/auth/reset-password.php?token=" . $token . "&email=" . urlencode($email);

        // KARENA INI DEVELOPMENT/DEMO:
        // Kita tidak mengirim email sungguhan via SMTP agar tidak error di InfinityFree.
        // Kita langsung tampilkan linknya di notifikasi agar user bisa langsung klik.
        $_SESSION['success'] = "Karena ini versi demo, <strong><a href='{$reset_link}' class='underline text-blue-600 font-bold'>KLIK DI SINI</a></strong> untuk mereset password Anda.";
    } else {
        // Demi keamanan, tetap tampilkan pesan sukses agar orang tidak bisa menebak email mana yang terdaftar.
        // Namun di kasus demo kita tampilkan error jika tidak ada agar mempermudah testing.
        $_SESSION['error'] = "Email tidak terdaftar di sistem kami.";
    }

    header("Location: forgot-password.php");
    exit;
} else {
    header("Location: login.php");
    exit;
}
