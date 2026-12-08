
<?php

require_once '../config/app.php';

// Hanya menerima permintaan POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}


// =====================================
// MENGAMBIL DATA FORM
// =====================================

$login_id = isset($_POST['login_id']) && is_string($_POST['login_id'])
    ? trim($_POST['login_id'])
    : '';

$password = isset($_POST['password']) && is_string($_POST['password'])
    ? $_POST['password']
    : '';


// Simpan email/username agar tidak hilang ketika login gagal.
// Password tidak disimpan demi keamanan.
$_SESSION['old_login_id'] = $login_id;


// =====================================
// VALIDASI INPUT
// =====================================

if ($login_id === '' || $password === '') {

    $_SESSION['error'] = "Email/username dan kata sandi wajib diisi.";

    header("Location: login.php");
    exit;

}


try {

    // =====================================
    // MENCARI AKUN
    // =====================================

    $stmt = $db->prepare("
        SELECT *
        FROM users
        WHERE username = ? OR email = ?
        LIMIT 1
    ");

    $stmt->execute([$login_id, $login_id]);

    $user = $stmt->fetch();


    // =====================================
    // VERIFIKASI PASSWORD
    // =====================================

    if ($user && password_verify($password, $user['password'])) {


        // =====================================
        // PERHITUNGAN STREAK
        // =====================================

        $today = new DateTime('today');

        $last_login_date = $user['last_login']
            ? (new DateTime($user['last_login']))->setTime(0, 0, 0)
            : null;

        $new_streak = (int) $user['streak'];

        if ($last_login_date) {

            $today_str = $today->format('Y-m-d');

            $last_login_str = $last_login_date->format('Y-m-d');

            if ($today_str !== $last_login_str) {

                $yesterday_str = (new DateTime('yesterday'))->format('Y-m-d');

                if ($last_login_str === $yesterday_str) {

                    $new_streak++;

                } else {

                    $new_streak = 1;

                }

            }

        } else {

            $new_streak = 1;

        }


        // =====================================
        // UPDATE LAST LOGIN
        // =====================================

        $update = $db->prepare("
            UPDATE users
            SET last_login = NOW(), streak = ?
            WHERE id = ?
        ");

        $update->execute([
            $new_streak,
            $user['id']
        ]);


        // =====================================
        // REGENERASI SESSION
        // =====================================

        session_regenerate_id(true);


        // =====================================
        // MENYIMPAN DATA SESSION
        // =====================================

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['username'] = $user['username'];

        $_SESSION['role'] = $user['role'];

        $_SESSION['avatar'] = $user['avatar'];


        // Bersihkan data percobaan login sebelumnya.
        unset(
            $_SESSION['old_login_id'],
            $_SESSION['error'],
            $_SESSION['success']
        );


        // =====================================
        // REDIRECT BERDASARKAN ROLE
        // =====================================

        if ($user['role'] === 'admin') {

            header("Location: ../admin/dashboard.php");

        } else {

            header("Location: ../user/dashboard.php");

        }

        exit;


    } else {

        // =====================================
        // LOGIN GAGAL
        // =====================================

        $_SESSION['error'] =
            "Email/username atau kata sandi belum sesuai. "
            . "Silakan periksa kembali atau gunakan fitur Lupa Password.";

        header("Location: login.php");
        exit;

    }


} catch (PDOException $e) {

    // Jangan tampilkan detail database kepada pengguna.
    $_SESSION['error'] =
        "Maaf, terjadi kendala saat memproses login. "
        . "Silakan coba kembali beberapa saat lagi.";

    header("Location: login.php");
    exit;

}
