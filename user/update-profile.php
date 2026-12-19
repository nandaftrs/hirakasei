
<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: profile.php');
    exit;
}

// ========================================
// VALIDASI TOKEN FORMULIR
// ========================================

$submittedToken = (string) (
    $_POST['profile_csrf'] ?? ''
);

$sessionToken = (string) (
    $_SESSION['profile_csrf'] ?? ''
);

if (
    $sessionToken === '' ||
    !hash_equals($sessionToken, $submittedToken)
) {
    $_SESSION['error'] =
        'Sesi formulir tidak valid. Muat ulang halaman pengaturan dan coba lagi.';

    header('Location: edit-profile.php');
    exit;
}


// ========================================
// AMBIL DATA FORMULIR
// ========================================

$userId = (int) $_SESSION['user_id'];

$isLearner = (
    ($_SESSION['role'] ?? 'user') === 'user'
);

$username = trim((string) (
    $_POST['username'] ?? ''
));

$email = trim((string) (
    $_POST['email'] ?? ''
));

$newPassword = (string) (
    $_POST['new_password'] ?? ''
);

$confirmPassword = (string) (
    $_POST['confirm_password'] ?? ''
);


// ========================================
// VALIDASI AKUN
// ========================================

if (
    strlen($username) < 3 ||
    strlen($username) > 50 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 100
) {
    $_SESSION['error'] =
        'Periksa kembali username (3–50 karakter) dan alamat email.';

    header('Location: edit-profile.php');
    exit;
}

if ($newPassword !== '') {

    if (
        $newPassword !== $confirmPassword ||
        strlen($newPassword) < 6
    ) {
        $_SESSION['error'] =
            'Password baru minimal 6 karakter dan konfirmasinya harus sama.';

        header('Location: edit-profile.php');
        exit;
    }

}


// ========================================
// VALIDASI ALIAS DAN OPT-IN
// ========================================

$alias = null;
$optIn = 0;

if ($isLearner) {

    $rawAlias = trim((string) (
        $_POST['leaderboard_alias'] ?? ''
    ));

    // Rapikan spasi dalam alias.
    $rawAlias = preg_replace(
        '/\s+/u',
        ' ',
        $rawAlias
    );

    if ($rawAlias === null) {
        $_SESSION['error'] =
            'Nama alias tidak valid.';

        header('Location: edit-profile.php');
        exit;
    }

    $alias = ($rawAlias === '')
        ? null
        : $rawAlias;

    // Checkbox tidak dicentang = 0.
    $optIn = (
        ($_POST['leaderboard_opt_in'] ?? '') === '1'
    ) ? 1 : 0;

    // Alias hanya memuat karakter yang diizinkan.
    if (
        $alias !== null &&
        !preg_match(
            '/\A[\p{L}\p{N}_ -]{3,30}\z/u',
            $alias
        )
    ) {
        $_SESSION['error'] =
            'Alias harus 3–30 karakter, hanya huruf, angka, spasi, _ atau -.';

        header('Location: edit-profile.php');
        exit;
    }

    // Pengguna harus mempunyai alias untuk ikut.
    if ($optIn === 1 && $alias === null) {

        $_SESSION['error'] =
            'Isi nama alias sebelum mengaktifkan papan peringkat.';

        header('Location: edit-profile.php');
        exit;
    }

}


// ========================================
// PROSES PEMBARUAN
// ========================================

$newAvatarPath = null;
$oldAvatar = null;

try {

    // Periksa username/email pengguna lain.
    $check = $db->prepare("
        SELECT id
        FROM users
        WHERE (username = ? OR email = ?)
          AND id <> ?
        LIMIT 1
    ");

    $check->execute([
        $username,
        $email,
        $userId
    ]);

    if ($check->fetch()) {
        throw new RuntimeException(
            'Username atau email sudah digunakan pengguna lain.'
        );
    }


    // ====================================
    // CEK DUPLIKASI ALIAS AKTIF
    // ====================================

    if ($isLearner && $optIn === 1) {

        $checkAlias = $db->prepare("
            SELECT id
            FROM users
            WHERE leaderboard_opt_in = 1
              AND leaderboard_alias = ?
              AND id <> ?
            LIMIT 1
        ");

        $checkAlias->execute([
            $alias,
            $userId
        ]);

        if ($checkAlias->fetch()) {
            throw new RuntimeException(
                'Nama alias tersebut sudah dipakai peserta lain.'
            );
        }

    }


    // ====================================
    // SUSUN QUERY UPDATE
    // ====================================

    $setParts = [
        'username = ?',
        'email = ?'
    ];

    $params = [
        $username,
        $email
    ];


    // Tambahkan data leaderboard
    // hanya untuk role pembelajar.
    if ($isLearner) {

        $setParts[] = 'leaderboard_alias = ?';
        $setParts[] = 'leaderboard_opt_in = ?';

        $params[] = $alias;
        $params[] = $optIn;

    }


    // ====================================
    // UPLOAD AVATAR OPSIONAL
    // ====================================

    if (
        isset($_FILES['avatar']) &&
        $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if (
            $_FILES['avatar']['error'] !== UPLOAD_ERR_OK
        ) {
            throw new RuntimeException(
                'Upload foto profil gagal.'
            );
        }

        if (
            $_FILES['avatar']['size'] > 2 * 1024 * 1024
        ) {
            throw new RuntimeException(
                'Foto profil maksimal 2 MB.'
            );
        }

        $mime = (
            new finfo(FILEINFO_MIME_TYPE)
        )->file($_FILES['avatar']['tmp_name']);

        $extension = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png'
        ][$mime] ?? null;

        if ($extension === null) {
            throw new RuntimeException(
                'Format foto profil harus JPG atau PNG.'
            );
        }

        if (
            !is_dir(AVATAR_DIR) &&
            !mkdir(AVATAR_DIR, 0755, true) &&
            !is_dir(AVATAR_DIR)
        ) {
            throw new RuntimeException(
                'Folder avatar tidak dapat dibuat.'
            );
        }

        $newName = 'avatar_' .
            $userId . '_' .
            bin2hex(random_bytes(8)) .
            '.' . $extension;

        $newAvatarPath = rtrim(
            AVATAR_DIR,
            '/'
        ) . '/' . $newName;

        if (
            !move_uploaded_file(
                $_FILES['avatar']['tmp_name'],
                $newAvatarPath
            )
        ) {
            $newAvatarPath = null;

            throw new RuntimeException(
                'Foto profil tidak dapat disimpan.'
            );
        }

        // Simpan avatar sebelumnya untuk dibersihkan.
        $oldAvatarStmt = $db->prepare("
            SELECT avatar
            FROM users
            WHERE id = ?
        ");

        $oldAvatarStmt->execute([$userId]);

        $oldAvatar = $oldAvatarStmt->fetchColumn();

        $setParts[] = 'avatar = ?';
        $params[] = $newName;

    }


    // ====================================
    // UPDATE PASSWORD OPSIONAL
    // ====================================

    if ($newPassword !== '') {

        $setParts[] = 'password = ?';

        $params[] = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

    }


    // ====================================
    // SIMPAN KE DATABASE
    // ====================================

    $params[] = $userId;

    $sql = 'UPDATE users SET '
        . implode(', ', $setParts)
        . ' WHERE id = ?';

    $update = $db->prepare($sql);
    $update->execute($params);


    // ====================================
    // PERBARUI SESSION AVATAR
    // ====================================

    if ($newAvatarPath !== null) {

        $_SESSION['avatar'] = basename(
            $newAvatarPath
        );

        if (
            is_string($oldAvatar) &&
            $oldAvatar !== 'default.png' &&
            $oldAvatar !== 'default_admin.png'
        ) {

            $oldPath = rtrim(
                AVATAR_DIR,
                '/'
            ) . '/' . basename($oldAvatar);

            if (is_file($oldPath)) {
                @unlink($oldPath);
            }

        }

    }


    // ====================================
    // PERBARUI SESSION USER
    // ====================================

    $_SESSION['username'] = $username;

    $_SESSION['success'] =
        'Profil dan pengaturan privasi berhasil disimpan.';

    header('Location: profile.php');
    exit;


} catch (Throwable $e) {

    // Hapus file baru jika proses database gagal.
    if (
        $newAvatarPath !== null &&
        is_file($newAvatarPath)
    ) {
        @unlink($newAvatarPath);
    }

    $_SESSION['error'] = (
        $e instanceof RuntimeException
    )
        ? $e->getMessage()
        : 'Terjadi kesalahan saat menyimpan profil. Pastikan perubahan database sudah diterapkan.';

    header('Location: edit-profile.php');
    exit;

}
