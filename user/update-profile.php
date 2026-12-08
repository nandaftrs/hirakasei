<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email)) {
        $_SESSION['error'] = "Username dan Email tidak boleh kosong.";
        header("Location: edit-profile.php");
        exit;
    }

    try {
        // Check if username/email exists for OTHER users
        $stmtCheck = $db->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmtCheck->execute([$username, $email, $user_id]);
        if ($stmtCheck->fetch()) {
            $_SESSION['error'] = "Username atau Email sudah digunakan oleh pengguna lain.";
            header("Location: edit-profile.php");
            exit;
        }

        // Handle Avatar Upload
        $avatar_query_part = "";
        $params = [$username, $email];

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
            $file_info = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($file_info, $_FILES['avatar']['tmp_name']);
            finfo_close($file_info);

            if (!in_array($mime_type, $allowed_types)) {
                $_SESSION['error'] = "Format gambar tidak didukung. Gunakan JPG/PNG.";
                header("Location: edit-profile.php");
                exit;
            }

            if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) { // 2MB
                $_SESSION['error'] = "Ukuran gambar terlalu besar (Maks 2MB).";
                header("Location: edit-profile.php");
                exit;
            }

            $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $new_filename = 'avatar_' . $user_id . '_' . time() . '.' . $ext;
            
            // Create dir if not exists (using constants defined in app.php/constants.php)
            if (!file_exists(AVATAR_DIR)) {
                mkdir(AVATAR_DIR, 0777, true);
            }

            if (move_uploaded_file($_FILES['avatar']['tmp_name'], AVATAR_DIR . '/' . $new_filename)) {
                // Delete old avatar if not default
                $stmtOld = $db->prepare("SELECT avatar FROM users WHERE id = ?");
                $stmtOld->execute([$user_id]);
                $old_avatar = $stmtOld->fetchColumn();
                
                if ($old_avatar && $old_avatar !== 'default.png' && file_exists(AVATAR_DIR . '/' . $old_avatar)) {
                    unlink(AVATAR_DIR . '/' . $old_avatar);
                }

                $avatar_query_part = ", avatar = ?";
                $params[] = $new_filename;
                $_SESSION['avatar'] = $new_filename; // Update session
            }
        }

        // Handle Password Update
        $password_query_part = "";
        if (!empty($new_password)) {
            if ($new_password !== $confirm_password) {
                $_SESSION['error'] = "Konfirmasi password baru tidak cocok.";
                header("Location: edit-profile.php");
                exit;
            }
            if (strlen($new_password) < 6) {
                $_SESSION['error'] = "Password minimal 6 karakter.";
                header("Location: edit-profile.php");
                exit;
            }
            $password_query_part = ", password = ?";
            $params[] = password_hash($new_password, PASSWORD_DEFAULT);
        }

        // Update User
        $params[] = $user_id; // For WHERE clause
        $query = "UPDATE users SET username = ?, email = ? {$avatar_query_part} {$password_query_part} WHERE id = ?";
        
        $update = $db->prepare($query);
        $update->execute($params);

        $_SESSION['username'] = $username; // Update session
        $_SESSION['success'] = "Profil berhasil diperbarui!";
        header("Location: profile.php");
        exit;

    } catch(PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan saat menyimpan data.";
        header("Location: edit-profile.php");
        exit;
    }

} else {
    header("Location: profile.php");
    exit;
}
