<?php
require_once '../config/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_id = trim($_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login_id) || empty($password)) {
        $_SESSION['error'] = "Silakan isi semua field.";
        header("Location: login.php");
        exit;
    }

    try {
        // Check by username or email
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$login_id, $login_id]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Hitung Streak
            $today = new DateTime('today');
            $last_login_date = $user['last_login'] ? (new DateTime($user['last_login']))->setTime(0, 0, 0) : null;
            $new_streak = $user['streak'];

            if ($last_login_date) {
                // Gunakan format string untuk perbandingan agar akurat di berbagai timezone
                $today_str = $today->format('Y-m-d');
                $last_login_str = $last_login_date->format('Y-m-d');
                
                if ($today_str !== $last_login_str) {
                    $yesterday_str = (new DateTime('yesterday'))->format('Y-m-d');
                    if ($last_login_str === $yesterday_str) {
                        $new_streak++;
                    } else {
                        $new_streak = 1; // Reset streak
                    }
                }
            } else {
                $new_streak = 1;
            }

            // Update last login & streak
            $update = $db->prepare("UPDATE users SET last_login = NOW(), streak = ? WHERE id = ?");
            $update->execute([$new_streak, $user['id']]);

            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['avatar'] = $user['avatar'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit;
        } else {
            $_SESSION['error'] = "Username/Email atau Password salah.";
            header("Location: login.php");
            exit;
        }
    } catch(PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan sistem.";
        header("Location: login.php");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
