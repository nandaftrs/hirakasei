
<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireGuest();

// Mengambil kembali email/username dari percobaan login sebelumnya.
$oldLoginId = isset($_SESSION['old_login_id'])
    ? (string) $_SESSION['old_login_id']
    : '';

unset($_SESSION['old_login_id']);

$errorMessage = isset($_SESSION['error'])
    ? (string) $_SESSION['error']
    : '';

$successMessage = isset($_SESSION['success'])
    ? (string) $_SESSION['success']
    : '';

unset($_SESSION['error'], $_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sakura: {
                            50: '#fff0f3',
                            100: '#ffe4e9',
                            200: '#ffc2d0',
                            300: '#ff9aae',
                            400: '#ff7b9c',
                            500: '#ff5c8a',
                            600: '#e64072',
                            700: '#c72d5c'
                        }
                    },
                    fontFamily: {
                        nunito: ['Nunito', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap"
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
            font-family: 'Nunito', sans-serif;
            background: #fff5f7;
        }

        .login-shell {
            animation: loginEnter .65s ease-out both;
        }

        .brand-panel {
            background:
                radial-gradient(circle at 10% 15%, rgba(255,255,255,.14), transparent 30%),
                radial-gradient(circle at 90% 85%, rgba(255,140,170,.22), transparent 35%),
                linear-gradient(145deg, #4b1832 0%, #761d45 55%, #a42e59 100%);
        }

        .brand-decoration {
            position: absolute;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            pointer-events: none;
        }

        .input-field {
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .input-field:focus {
            border-color: #ff7b9c;
            box-shadow: 0 0 0 4px rgba(255,123,156,.13);
            outline: none;
        }

        .login-button {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .login-button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(230,64,114,.25);
        }

        @keyframes loginEnter {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes softFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-9px);
            }
        }

        .floating-flower {
            animation: softFloat 5s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 sm:p-6">

    <main class="login-shell w-full max-w-6xl">

        <div class="grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl overflow-hidden shadow-2xl shadow-pink-200/50 border border-white">

            <!-- =====================================
                 PANEL KIRI: IDENTITAS HIRAKASEI
            ====================================== -->

            <section class="brand-panel relative overflow-hidden text-white p-7 sm:p-10 md:p-12 flex flex-col justify-between min-h-[260px] md:min-h-[650px]">

                <!-- Dekorasi -->
                <div class="brand-decoration w-72 h-72 -top-28 -right-28"></div>
                <div class="brand-decoration w-96 h-96 -bottom-48 -left-40"></div>
                <div class="brand-decoration w-40 h-40 top-1/2 right-8"></div>

                <div class="relative z-10">

                    <!-- Logo / Identitas -->
                    <a href="../index.php" class="inline-flex items-center gap-3 group">

                        <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center text-2xl group-hover:scale-105 transition">
                            🌸
                        </div>

                        <div>
                            <h1 class="text-2xl font-black tracking-wide">
                                Hirakasei
                            </h1>

                            <p class="text-xs text-pink-100 tracking-widest">
                                JAPANESE LEARNING MEDIA
                            </p>
                        </div>

                    </a>

                </div>

                <div class="relative z-10 mt-9 md:mt-0">

                    <div class="floating-flower text-5xl mb-5 hidden md:block">
                        🌸
                    </div>

                    <p class="text-pink-200 text-xs font-extrabold uppercase tracking-[.2em] mb-3">
                        ようこそ！
                    </p>

                    <h2 class="text-3xl md:text-4xl font-black leading-tight mb-5">
                        Selamat datang kembali!
                    </h2>

                    <p class="text-pink-100 leading-relaxed text-sm md:text-base max-w-md">
                        Lanjutkan perjalanan belajar bahasa Jepangmu.
                        Pelajari materi, perkaya kosakata, dan tingkatkan
                        kemampuanmu bersama Hirakasei.
                    </p>

                </div>

                <!-- Keunggulan -->
                <div class="relative z-10 mt-8 hidden sm:grid grid-cols-1 gap-4">

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center text-pink-200">
                            <i class="fas fa-book-open text-sm"></i>
                        </div>
                        <span class="text-sm font-bold text-pink-50">
                            Materi pembelajaran terstruktur
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center text-pink-200">
                            <i class="fas fa-layer-group text-sm"></i>
                        </div>
                        <span class="text-sm font-bold text-pink-50">
                            Flashcard dan latihan interaktif
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center text-pink-200">
                            <i class="fas fa-chart-line text-sm"></i>
                        </div>
                        <span class="text-sm font-bold text-pink-50">
                            Pantau perkembangan belajarmu
                        </span>
                    </div>

                </div>

                <p class="relative z-10 text-xs text-pink-200/70 mt-8 md:mt-10">
                    © <?= date('Y') ?> Hirakasei. Belajar sedikit demi sedikit.
                </p>

            </section>


            <!-- =====================================
                 PANEL KANAN: FORM LOGIN
            ====================================== -->

            <section class="p-7 sm:p-10 md:p-12 flex flex-col justify-center">

                <div class="max-w-md w-full mx-auto">

                    <div class="mb-8">

                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-sakura-50 text-sakura-600 text-xs font-extrabold mb-5">
                            <i class="fas fa-lock"></i>
                            AKSES AKUN
                        </span>

                        <h2 class="text-3xl font-black text-gray-800 mb-2">
                            Masuk
                        </h2>

                        <p class="text-gray-500 text-sm leading-relaxed">
                            Masukkan email atau username dan kata sandi
                            untuk melanjutkan aktivitas belajarmu.
                        </p>

                    </div>


                    <!-- Pesan Error -->
                    <?php if ($errorMessage !== ''): ?>

                        <div
                            id="loginAlert"
                            role="alert"
                            aria-live="polite"
                            class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700"
                        >

                            <div class="flex items-start gap-3">

                                <i class="fas fa-exclamation-circle mt-1"></i>

                                <div class="flex-1">

                                    <p class="font-extrabold text-sm mb-1">
                                        Login belum berhasil
                                    </p>

                                    <p class="text-sm leading-relaxed">
                                        <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <p class="text-xs text-red-500 mt-2">
                                        Silakan periksa kembali data yang dimasukkan.
                                        Kata sandi tidak disimpan demi keamanan.
                                    </p>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>


                    <!-- Pesan Sukses -->
                    <?php if ($successMessage !== ''): ?>

                        <div
                            role="status"
                            aria-live="polite"
                            class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700"
                        >

                            <div class="flex items-center gap-3">

                                <i class="fas fa-check-circle"></i>

                                <p class="text-sm font-semibold">
                                    <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
                                </p>

                            </div>

                        </div>

                    <?php endif; ?>


                    <!-- Form Login -->
                    <form
                        action="process-login.php"
                        method="POST"
                        id="loginForm"
                        class="space-y-5"
                    >

                        <!-- Email / Username -->
                        <div>

                            <label
                                for="login_id"
                                class="block text-sm font-extrabold text-gray-700 mb-2"
                            >
                                Email atau Username
                            </label>

                            <div class="relative">

                                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="login_id"
                                    name="login_id"
                                    value="<?= htmlspecialchars($oldLoginId, ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                    autocomplete="username"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    placeholder="Masukkan email atau username"
                                    class="input-field w-full pl-11 pr-4 py-3.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white text-sm text-gray-800"
                                >

                            </div>

                        </div>


                        <!-- Password -->
                        <div>

                            <div class="flex items-center justify-between mb-2">

                                <label
                                    for="password"
                                    class="block text-sm font-extrabold text-gray-700"
                                >
                                    Kata Sandi
                                </label>

                                <a
                                    href="forgot-password.php"
                                    class="text-xs font-bold text-sakura-600 hover:text-sakura-700 hover:underline"
                                >
                                    Lupa Password?
                                </a>

                            </div>

                            <div class="relative">

                                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi"
                                    class="input-field w-full pl-11 pr-12 py-3.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white text-sm text-gray-800"
                                >

                                <button
                                    type="button"
                                    id="togglePassword"
                                    aria-label="Tampilkan kata sandi"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-sakura-500 transition"
                                >
                                    <i class="fas fa-eye"></i>
                                </button>

                            </div>

                        </div>


                        <!-- Tombol Masuk -->
                        <button
                            type="submit"
                            id="loginSubmitBtn"
                            class="login-button w-full flex items-center justify-center gap-2 bg-gradient-to-r from-sakura-500 to-sakura-600 hover:from-sakura-600 hover:to-sakura-700 text-white font-extrabold py-3.5 px-5 rounded-xl shadow-lg shadow-pink-200/50"
                        >

                            <i class="fas fa-sign-in-alt"></i>

                            <span>Masuk ke Hirakasei</span>

                        </button>

                    </form>


                    <!-- Registrasi -->
                    <div class="mt-8 text-center">

                        <p class="text-sm text-gray-500">

                            Belum memiliki akun?

                            <a
                                href="register.php"
                                class="font-extrabold text-sakura-600 hover:text-sakura-700 hover:underline"
                            >
                                Daftar sekarang
                            </a>

                        </p>

                    </div>


                    <!-- Kembali -->
                    <div class="mt-6 pt-6 border-t border-gray-100 text-center">

                        <a
                            href="../index.php"
                            class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-sakura-600 transition"
                        >

                            <i class="fas fa-arrow-left"></i>

                            Kembali ke Beranda

                        </a>

                    </div>

                </div>

            </section>

        </div>

    </main>


    <script>
        // =====================================
        // TOGGLE VISIBILITAS PASSWORD
        // =====================================

        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            this.innerHTML = isHidden
                ? '<i class="fas fa-eye-slash"></i>'
                : '<i class="fas fa-eye"></i>';

            this.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );

        });


        // =====================================
        // STATUS LOADING SAAT LOGIN
        // =====================================

        const loginForm = document.getElementById('loginForm');
        const loginSubmitBtn = document.getElementById('loginSubmitBtn');

        loginForm.addEventListener('submit', function () {

            if (!loginForm.checkValidity()) {
                return;
            }

            loginSubmitBtn.disabled = true;

            loginSubmitBtn.classList.add('opacity-80', 'cursor-wait');

            loginSubmitBtn.innerHTML = `
                <i class="fas fa-circle-notch fa-spin"></i>
                <span>Memeriksa akun...</span>
            `;

        });


        // =====================================
        // SEMBUNYIKAN PESAN ERROR SAAT INPUT
        // MULAI DIPERBAIKI OLEH PENGGUNA
        // =====================================

        const loginAlert = document.getElementById('loginAlert');

        if (loginAlert) {

            const loginFields = [
                document.getElementById('login_id'),
                passwordInput
            ];

            loginFields.forEach(function (field) {

                field.addEventListener('input', function () {

                    loginAlert.classList.add('hidden');

                });

            });

        }
    </script>

</body>
</html>
