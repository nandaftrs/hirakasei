
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../functions/auth.php';

header('Cache-Control: no-store, private');


// ==========================================
// CEK STATUS LOGIN
// ==========================================

if (!isLoggedIn()) {

    header("Location: login.php");
    exit;

}


// Tentukan halaman dashboard berdasarkan role.
$dashboardUrl = isAdmin()
    ? '../admin/dashboard.php'
    : '../user/dashboard.php';

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$errorMessage = '';


// ==========================================
// PROSES LOGOUT MELALUI POST
// ==========================================

if ($requestMethod === 'POST') {

    $submittedToken = isset($_POST['csrf_token']) &&
                      is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';

    $sessionToken = isset($_SESSION['csrf_logout']) &&
                    is_string($_SESSION['csrf_logout'])
        ? $_SESSION['csrf_logout']
        : '';


    // ==========================================
    // VALIDASI CSRF TOKEN
    // ==========================================

    if (
        $submittedToken === '' ||
        $sessionToken === '' ||
        !hash_equals($sessionToken, $submittedToken)
    ) {

        http_response_code(403);

        $errorMessage =
            "Permintaan logout tidak valid atau sesi telah berubah. "
            . "Silakan konfirmasi kembali.";

    } else {

        // ==========================================
        // BERSIHKAN SELURUH DATA SESSION
        // ==========================================

        $_SESSION = [];


        // ==========================================
        // HAPUS COOKIE SESSION
        // ==========================================

        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );

        }


        // ==========================================
        // HANCURKAN SESSION
        // ==========================================

        session_destroy();


        // ==========================================
        // REDIRECT KE HALAMAN LOGIN
        // ==========================================

        header("Location: login.php", true, 303);
        exit;

    }

} elseif ($requestMethod !== 'GET') {

    header('Allow: GET, POST');
    http_response_code(405);
    exit('Metode permintaan tidak diizinkan.');

}


// ==========================================
// HALAMAN KONFIRMASI CADANGAN
// ==========================================

// Ditampilkan ketika halaman logout dibuka langsung
// atau SweetAlert2 tidak dapat digunakan.

$logoutToken = hkLogoutCsrfToken();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Konfirmasi Keluar - Hirakasei</title>

    <link
        rel="icon"
        type="image/png"
        href="../assets/images/hirakasei-icon-512.png"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <style>

        * {

            box-sizing: border-box;

        }

        body {

            margin: 0;

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 16px;

            font-family: 'Nunito', sans-serif;

            background: linear-gradient(
                135deg,
                #fdfbfb,
                #ffe4e1,
                #f3e8ff
            );

            color: #374151;

        }

        .logout-card {

            width: 100%;

            max-width: 420px;

            padding: 32px;

            border-radius: 28px;

            background: #ffffff;

            text-align: center;

            box-shadow: 0 20px 50px rgba(92, 67, 87, .10);

            animation: cardEnter .4s ease-out both;

        }

        .brand {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            margin-bottom: 20px;

            font-size: 20px;

            font-weight: 900;

            color: #5c4357;

        }

        .brand img {

            width: 48px;

            height: 48px;

            object-fit: contain;

        }

        .logout-icon {

            width: 76px;

            height: 76px;

            margin: 0 auto 24px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #fff0f3;

            color: #ff5c8a;

            font-size: 30px;

        }

        h1 {

            margin: 0 0 12px;

            font-size: 25px;

            font-weight: 900;

        }

        .description {

            margin: 0;

            color: #6b7280;

            line-height: 1.7;

            font-size: 14px;

        }

        .button-group {

            display: flex;

            gap: 12px;

            margin-top: 28px;

        }

        .button-group form {

            flex: 1;

            margin: 0;

            display: flex;

        }

        .button {

            flex: 1;

            display: flex;

            align-items: center;

            justify-content: center;

            min-height: 46px;

            padding: 12px 16px;

            border: none;

            border-radius: 12px;

            font: inherit;

            font-size: 14px;

            font-weight: 800;

            text-decoration: none;

            cursor: pointer;

            transition:
                transform .2s ease,
                background .2s ease,
                box-shadow .2s ease;

        }

        .button-cancel {

            background: #f1f5f9;

            color: #475569;

        }

        .button-cancel:hover {

            background: #e2e8f0;

        }

        .button-confirm {

            background: #c72d5c;

            color: #ffffff;

        }

        .button-confirm:hover {

            background: #ad254e;

            box-shadow: 0 8px 20px rgba(255, 92, 138, .25);

            transform: translateY(-1px);

        }

        .button:focus-visible {

            outline: 3px solid #a855f7;

            outline-offset: 3px;

        }

        .error-message {

            margin-top: 20px;

            padding: 12px;

            border-radius: 12px;

            background: #fef2f2;

            border: 1px solid #fecaca;

            color: #b91c1c;

            font-size: 13px;

            line-height: 1.6;

        }

        .footer-text {

            margin-top: 24px;

            font-size: 11px;

            color: #9ca3af;

        }


        /* Dark Mode */

        html.dark body {

            background: #0f172a;

            color: #f8fafc;

        }

        html.dark .logout-card {

            background: #1e293b;

        }

        html.dark .brand {

            color: #f9a8d4;

        }

        html.dark .description {

            color: #cbd5e1;

        }

        html.dark .logout-icon {

            background: rgba(255, 92, 138, .12);

        }

        html.dark .button-cancel {

            background: #334155;

            color: #f8fafc;

        }

        html.dark .button-cancel:hover {

            background: #475569;

        }

        html.dark .error-message {

            background: #422027;

            border-color: #7f1d1d;

            color: #fecaca;

        }


        /* Animasi */

        @keyframes cardEnter {

            from {

                opacity: 0;

                transform: translateY(12px);

            }

            to {

                opacity: 1;

                transform: translateY(0);

            }

        }


        /* Mobile */

        @media (max-width: 480px) {

            .logout-card {

                padding: 24px;

                border-radius: 22px;

            }

            h1 {

                font-size: 22px;

            }

            .button-group {

                gap: 8px;

            }

        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {

                animation: none !important;

                transition: none !important;

            }

        }

    </style>

    <script>

        // Mengikuti preferensi tema Hirakasei.
        try {

            const theme = localStorage.getItem('theme');

            if (
                theme === 'dark' ||
                (
                    !theme &&
                    window.matchMedia('(prefers-color-scheme: dark)').matches
                )
            ) {

                document.documentElement.classList.add('dark');

            }

        } catch (error) {

            // Tetap menggunakan light mode apabila
            // localStorage tidak dapat diakses.

        }

    </script>

</head>


<body>

    <main class="logout-card">

        <!-- Identitas Hirakasei -->
        <div class="brand">

            <img
                src="../assets/images/hirakasei-icon-512.png"
                alt="Logo Hirakasei"
            >

            <span>Hirakasei</span>

        </div>


        <!-- Ikon Logout -->
        <div class="logout-icon">

            <i class="fas fa-sign-out-alt" aria-hidden="true"></i>

        </div>


        <!-- Pesan Konfirmasi -->
        <h1>Keluar dari Hirakasei?</h1>

        <p class="description">

            Apakah kamu yakin ingin mengakhiri sesi saat ini?
            Kamu dapat masuk kembali kapan saja untuk melanjutkan
            aktivitas belajarmu.

        </p>


        <!-- Pesan Error -->
        <?php if ($errorMessage !== ''): ?>

            <div class="error-message" role="alert">

                <?= htmlspecialchars(
                    $errorMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

        <?php endif; ?>


        <!-- Tombol Konfirmasi -->
        <div class="button-group">

            <a
                href="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8') ?>"
                class="button button-cancel"
            >

                Batal

            </a>


            <form action="logout.php" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $logoutToken,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                <button
                    type="submit"
                    class="button button-confirm"
                >

                    Ya, Keluar

                </button>

            </form>

        </div>


        <p class="footer-text">

            © <?= date('Y') ?> Hirakasei

        </p>

    </main>

</body>
</html>
