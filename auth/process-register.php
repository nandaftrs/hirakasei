
<?php

require_once '../config/app.php';
require_once '../functions/auth.php';

// Pastikan hanya pengguna yang belum login
// yang dapat melakukan registrasi.
requireGuest();


// =====================================
// VALIDASI METODE REQUEST
// =====================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: register.php");
    exit;

}


// =====================================
// MENGAMBIL DATA FORM
// =====================================

$username = isset($_POST['username']) && is_string($_POST['username'])
    ? trim($_POST['username'])
    : '';

$email = isset($_POST['email']) && is_string($_POST['email'])
    ? trim($_POST['email'])
    : '';

$password = isset($_POST['password']) && is_string($_POST['password'])
    ? $_POST['password']
    : '';

$confirm_password = isset($_POST['confirm_password']) && is_string($_POST['confirm_password'])
    ? $_POST['confirm_password']
    : '';


// Simpan kembali data non-sensitif.
// Password tidak pernah disimpan dalam session.
$_SESSION['old_username'] = $username;
$_SESSION['old_email'] = $email;


// =====================================
// VALIDASI CSRF TOKEN
// =====================================

$csrfToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
    ? $_POST['csrf_token']
    : '';

if (
    empty($_SESSION['csrf_register']) ||
    !is_string($_SESSION['csrf_register']) ||
    $csrfToken === '' ||
    !hash_equals($_SESSION['csrf_register'], $csrfToken)
) {

    unset($_SESSION['csrf_register']);

    $_SESSION['error'] =
        "Sesi pendaftaran tidak valid atau telah berakhir. Silakan coba kembali.";

    header("Location: register.php");
    exit;

}


// =====================================
// VALIDASI FIELD KOSONG
// =====================================

if (
    $username === '' ||
    $email === '' ||
    $password === '' ||
    $confirm_password === ''
) {

    $_SESSION['error'] =
        "Semua kolom wajib diisi. Silakan periksa kembali formulir.";

    header("Location: register.php");
    exit;

}


// =====================================
// VALIDASI PANJANG USERNAME
// =====================================

$usernameLength = function_exists('mb_strlen')
    ? mb_strlen($username, 'UTF-8')
    : strlen($username);

if ($usernameLength < 3 || $usernameLength > 50) {

    $_SESSION['error'] =
        "Username harus terdiri dari 3 sampai 50 karakter.";

    header("Location: register.php");
    exit;

}


// =====================================
// VALIDASI EMAIL
// =====================================

$emailLength = function_exists('mb_strlen')
    ? mb_strlen($email, 'UTF-8')
    : strlen($email);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $_SESSION['error'] =
        "Format email tidak valid. Silakan masukkan alamat email yang benar.";

    header("Location: register.php");
    exit;

}

if ($emailLength > 100) {

    $_SESSION['error'] =
        "Alamat email terlalu panjang.";

    header("Location: register.php");
    exit;

}


// =====================================
// VALIDASI PASSWORD
// =====================================

if (strlen($password) < 6) {

    $_SESSION['error'] =
        "Password harus memiliki minimal 6 karakter.";

    header("Location: register.php");
    exit;

}


// =====================================
// VALIDASI KONFIRMASI PASSWORD
// =====================================

if ($password !== $confirm_password) {

    $_SESSION['error'] =
        "Password dan konfirmasi password tidak cocok. Silakan periksa kembali.";

    header("Location: register.php");
    exit;

}


// =====================================
// PROSES PENDAFTARAN
// =====================================

try {

    // ---------------------------------
    // Periksa username dan email
    // ---------------------------------

    $stmt = $db->prepare("
        SELECT id, username, email
        FROM users
        WHERE username = ? OR email = ?
        LIMIT 1
    ");

    $stmt->execute([
        $username,
        $email
    ]);

    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($existingUser) {

        $usernameExists = strcasecmp(
            $existingUser['username'],
            $username
        ) === 0;

        $emailExists = strcasecmp(
            $existingUser['email'],
            $email
        ) === 0;


        if ($usernameExists && $emailExists) {

            $_SESSION['error'] =
                "Username dan email tersebut sudah digunakan.";

        } elseif ($usernameExists) {

            $_SESSION['error'] =
                "Username sudah digunakan. Silakan pilih username lain.";

        } else {

            $_SESSION['error'] =
                "Email sudah terdaftar. Silakan gunakan email lain.";

        }

        header("Location: register.php");
        exit;

    }


    // ---------------------------------
    // Hash password
    // ---------------------------------

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    // ---------------------------------
    // Simpan akun baru
    // ---------------------------------

    $insert = $db->prepare("
        INSERT INTO users (
            username,
            email,
            password,
            role
        )
        VALUES (?, ?, ?, 'user')
    ");

    $insert->execute([
        $username,
        $email,
        $hashedPassword
    ]);


    // ---------------------------------
    // Registrasi berhasil
    // ---------------------------------

    unset(
        $_SESSION['old_username'],
        $_SESSION['old_email'],
        $_SESSION['csrf_register']
    );

    $_SESSION['success'] =
        "Pendaftaran berhasil! Silakan masuk menggunakan akun yang telah dibuat.";

    header("Location: login.php");
    exit;


} catch (PDOException $e) {

    // Jangan tampilkan detail database kepada pengguna.
    error_log("Hirakasei registration error: " . $e->getMessage());

    // Tangani kemungkinan username/email digunakan
    // oleh proses pendaftaran lain secara bersamaan.
    if ($e->getCode() === '23000') {

        $_SESSION['error'] =
            "Username atau email sudah digunakan. Silakan periksa kembali.";

    } else {

        $_SESSION['error'] =
            "Maaf, terjadi kendala saat membuat akun. Silakan coba kembali.";

    }

    header("Location: register.php");
    exit;

}
