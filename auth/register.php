
<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireGuest();

// Pertahankan data username dan email ketika registrasi gagal.
$oldUsername = isset($_SESSION['old_username'])
    ? (string) $_SESSION['old_username']
    : '';

$oldEmail = isset($_SESSION['old_email'])
    ? (string) $_SESSION['old_email']
    : '';

$errorMessage = isset($_SESSION['error'])
    ? (string) $_SESSION['error']
    : '';

$successMessage = isset($_SESSION['success'])
    ? (string) $_SESSION['success']
    : '';

// Bersihkan pesan sementara setelah diambil.
unset(
    $_SESSION['old_username'],
    $_SESSION['old_email'],
    $_SESSION['error'],
    $_SESSION['success']
);

// Token CSRF untuk perlindungan formulir.
if (
    empty($_SESSION['csrf_register']) ||
    !is_string($_SESSION['csrf_register'])
) {
    $_SESSION['csrf_register'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Daftar - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sakura: {
                            50: '#fff5f6',
                            100: '#ffe4e1',
                            200: '#ffb7b2',
                            300: '#ff9aae',
                            400: '#ff7b9c',
                            500: '#ff5c8a',
                            600: '#e64072',
                            700: '#c72d5c'
                        },
                        lavender: {
                            100: '#f3e8ff',
                            500: '#a855f7'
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
            background-color: #fdfbfb;
            background-image:
                linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
        }

        /* =================================
           BRAND PANEL
        ================================= */

        .brand-panel {
            background: linear-gradient(
                135deg,
                #ffe4e1 0%,
                #ffb7b2 48%,
                #f3e8ff 100%
            );

            color: #5c4357;
        }

        .brand-decoration {
            position: absolute;
            border: 1px solid rgba(168, 85, 247, 0.13);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-description {
            color: #755e72;
        }

        /* =================================
           FORM INPUT
        ================================= */

        .input-field {
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .input-field:focus {
            border-color: #ff7b9c;
            box-shadow: 0 0 0 4px rgba(255, 123, 156, .13);
            outline: none;
        }

        /* =================================
           BUTTON
        ================================= */

        .register-button {
            background: linear-gradient(
                135deg,
                #ff7b9c 0%,
                #ff5c8a 100%
            );

            transition:
                transform .2s ease,
                box-shadow .2s ease;
        }

        .register-button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(255, 92, 138, .25);
        }

        /* =================================
           ANIMATION
        ================================= */

        .register-shell {
            animation: registerEnter .55s ease-out both;
        }

        @keyframes registerEnter {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .floating-logo {
            animation: softFloat 5s ease-in-out infinite;
        }

        @keyframes softFloat {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }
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

<body class="min-h-screen flex items-start md:items-center justify-center p-3 sm:p-6">

    <main class="register-shell w-full max-w-6xl">

        <div class="grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl overflow-hidden shadow-xl shadow-pink-100/60 border border-white">

            <!-- =====================================
                 PANEL IDENTITAS HIRAKASEI
            ====================================== -->

            <section class="brand-panel relative overflow-hidden p-5 sm:p-8 md:p-12 flex flex-col justify-between min-h-0 md:min-h-[720px]">

                <!-- Dekorasi -->
                <div class="brand-decoration w-72 h-72 -top-28 -right-28"></div>

                <div class="brand-decoration w-96 h-96 -bottom-48 -left-40"></div>

                <div class="brand-decoration w-40 h-40 top-1/2 right-8"></div>


                <!-- Logo -->
                <div class="relative z-10">

                    <a
                        href="../index.php"
                        class="inline-flex items-center gap-2 sm:gap-3"
                    >

                        <img
                            src="../assets/images/hirakasei-icon-512.png"
                            alt="Logo Hirakasei"
                            class="w-14 h-14 sm:w-16 sm:h-16 object-contain floating-logo"
                        >

                        <div>

                            <h1 class="text-xl sm:text-2xl font-black tracking-wide text-[#5c4357]">
                                Hirakasei
                            </h1>

                            <p class="text-[9px] sm:text-[10px] font-bold tracking-[.13em] text-[#755e72]">
                                JAPANESE LEARNING MEDIA
                            </p>

                        </div>

                    </a>

                </div>


                <!-- Pesan Sambutan -->
                <div class="relative z-10 mt-5 sm:mt-7 md:mt-0">

                    <p class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[.2em] text-[#a855f7] mb-2 sm:mb-3">
                        はじめまして！
                    </p>

                    <h2 class="text-[1.4rem] sm:text-3xl md:text-4xl font-black leading-tight mb-2 sm:mb-5 text-[#5c4357]">
                        Mulai perjalanan belajarmu!
                    </h2>

                    <p class="brand-description text-xs sm:text-sm md:text-base leading-relaxed max-w-md">
                        Bergabunglah bersama Hirakasei dan mulai
                        mengenal bahasa Jepang melalui materi,
                        kosakata, flashcard, dan latihan interaktif.
                    </p>

                </div>


                <!-- Keunggulan: Desktop -->
                <div class="relative z-10 hidden md:grid grid-cols-1 gap-4 mt-8">

                    <div class="flex items-center gap-3">

                        <div class="w-9 h-9 rounded-xl bg-white/60 flex items-center justify-center text-[#a855f7]">
                            <i class="fas fa-book-open"></i>
                        </div>

                        <span class="text-sm font-bold text-[#694b68]">
                            Materi pembelajaran terstruktur
                        </span>

                    </div>

                    <div class="flex items-center gap-3">

                        <div class="w-9 h-9 rounded-xl bg-white/60 flex items-center justify-center text-[#a855f7]">
                            <i class="fas fa-layer-group"></i>
                        </div>

                        <span class="text-sm font-bold text-[#694b68]">
                            Flashcard dan latihan interaktif
                        </span>

                    </div>

                    <div class="flex items-center gap-3">

                        <div class="w-9 h-9 rounded-xl bg-white/60 flex items-center justify-center text-[#a855f7]">
                            <i class="fas fa-chart-line"></i>
                        </div>

                        <span class="text-sm font-bold text-[#694b68]">
                            Pantau perkembangan belajarmu
                        </span>

                    </div>

                </div>


                <!-- Copyright -->
                <p class="relative z-10 hidden md:block text-xs text-[#755e72]/80 mt-8">
                    © <?= date('Y') ?> Hirakasei. Belajar sedikit demi sedikit.
                </p>

            </section>


            <!-- =====================================
                 FORM REGISTRASI
            ====================================== -->

            <section class="p-5 sm:p-10 md:p-12 flex flex-col justify-center">

                <div class="max-w-md w-full mx-auto">

                    <!-- Heading -->
                    <div class="mb-6">

                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-sakura-50 text-sakura-600 text-xs font-extrabold mb-4">

                            <i class="fas fa-user-plus"></i>

                            PENDAFTARAN AKUN

                        </span>

                        <h2 class="text-2xl sm:text-3xl font-black text-gray-800 mb-2">
                            Buat Akun
                        </h2>

                        <p class="text-gray-500 text-xs sm:text-sm leading-relaxed">
                            Lengkapi informasi berikut untuk mulai
                            menggunakan Hirakasei.
                        </p>

                    </div>


                    <!-- Pesan Error -->
                    <?php if ($errorMessage !== ''): ?>

                        <div
                            id="registerAlert"
                            role="alert"
                            aria-live="polite"
                            class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700"
                        >

                            <div class="flex items-start gap-3">

                                <i class="fas fa-exclamation-circle mt-1"></i>

                                <div class="flex-1">

                                    <p class="font-extrabold text-sm mb-1">
                                        Registrasi belum berhasil
                                    </p>

                                    <p class="text-sm leading-relaxed">
                                        <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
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
                            class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700"
                        >

                            <div class="flex items-center gap-3">

                                <i class="fas fa-check-circle"></i>

                                <p class="text-sm font-semibold">
                                    <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
                                </p>

                            </div>

                        </div>

                    <?php endif; ?>


                    <!-- =====================================
                         FORM REGISTRASI
                    ====================================== -->

                    <form
                        action="process-register.php"
                        method="POST"
                        id="registerForm"
                        class="space-y-4"
                    >

                        <!-- CSRF Token -->
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_register'], ENT_QUOTES, 'UTF-8') ?>"
                        >


                        <!-- Username -->
                        <div>

                            <label
                                for="username"
                                class="block text-sm font-extrabold text-gray-700 mb-2"
                            >
                                Username
                            </label>

                            <div class="relative">

                                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="<?= htmlspecialchars($oldUsername, ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                    minlength="3"
                                    maxlength="50"
                                    autocomplete="username"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    placeholder="Pilih username"
                                    class="input-field w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white text-sm text-gray-800"
                                >

                            </div>

                            <p class="text-xs text-gray-400 mt-1.5">
                                Username minimal 3 karakter.
                            </p>

                        </div>


                        <!-- Email -->
                        <div>

                            <label
                                for="email"
                                class="block text-sm font-extrabold text-gray-700 mb-2"
                            >
                                Email
                            </label>

                            <div class="relative">

                                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="<?= htmlspecialchars($oldEmail, ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                    maxlength="100"
                                    autocomplete="email"
                                    placeholder="contoh@email.com"
                                    class="input-field w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white text-sm text-gray-800"
                                >

                            </div>

                        </div>


                        <!-- Password -->
                        <div>

                            <label
                                for="password"
                                class="block text-sm font-extrabold text-gray-700 mb-2"
                            >
                                Password
                            </label>

                            <div class="relative">

                                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    required
                                    minlength="6"
                                    autocomplete="new-password"
                                    placeholder="Minimal 6 karakter"
                                    class="input-field w-full pl-11 pr-12 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white text-sm text-gray-800"
                                >

                                <button
                                    type="button"
                                    class="password-toggle absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-sakura-500 transition"
                                    data-target="password"
                                    aria-label="Tampilkan password"
                                >

                                    <i class="fas fa-eye"></i>

                                </button>

                            </div>

                            <p class="text-xs text-gray-400 mt-1.5">
                                Gunakan minimal 6 karakter.
                            </p>

                        </div>


                        <!-- Konfirmasi Password -->
                        <div>

                            <label
                                for="confirm_password"
                                class="block text-sm font-extrabold text-gray-700 mb-2"
                            >
                                Konfirmasi Password
                            </label>

                            <div class="relative">

                                <i class="fas fa-shield-alt absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                                <input
                                    type="password"
                                    id="confirm_password"
                                    name="confirm_password"
                                    required
                                    minlength="6"
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="input-field w-full pl-11 pr-12 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white text-sm text-gray-800"
                                >

                                <button
                                    type="button"
                                    class="password-toggle absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-sakura-500 transition"
                                    data-target="confirm_password"
                                    aria-label="Tampilkan konfirmasi password"
                                >

                                    <i class="fas fa-eye"></i>

                                </button>

                            </div>

                            <p
                                id="passwordMatch"
                                aria-live="polite"
                                class="text-xs text-gray-400 mt-1.5"
                            >
                                Masukkan kembali password yang sama.
                            </p>

                        </div>


                        <!-- Tombol Registrasi -->
                        <button
                            type="submit"
                            id="registerSubmitBtn"
                            class="register-button w-full flex items-center justify-center gap-2 text-white font-extrabold py-3.5 px-5 rounded-xl shadow-lg shadow-pink-200/50 mt-2"
                        >

                            <i class="fas fa-user-plus"></i>

                            <span>Daftar Sekarang</span>

                        </button>

                    </form>


                    <!-- Login -->
                    <div class="mt-6 sm:mt-7 text-center">

                        <p class="text-sm text-gray-500">

                            Sudah punya akun?

                            <a
                                href="login.php"
                                class="font-extrabold text-sakura-600 hover:text-sakura-700 hover:underline"
                            >
                                Masuk di sini
                            </a>

                        </p>

                    </div>


                    <!-- Kembali ke Beranda -->
                    <div class="mt-5 pt-5 border-t border-gray-100 text-center">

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


    <!-- =====================================
         JAVASCRIPT
    ====================================== -->

    <script>

        // =====================================
        // TOGGLE PASSWORD
        // =====================================

        document.querySelectorAll('.password-toggle').forEach(function (button) {

            button.addEventListener('click', function () {

                const targetId = this.dataset.target;

                const input = document.getElementById(targetId);

                const icon = this.querySelector('i');

                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';

                icon.classList.toggle('fa-eye', !isHidden);

                icon.classList.toggle('fa-eye-slash', isHidden);

                this.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan password' : 'Tampilkan password'
                );

            });

        });


        // =====================================
        // VALIDASI KESESUAIAN PASSWORD
        // =====================================

        const passwordInput = document.getElementById('password');

        const confirmPasswordInput = document.getElementById('confirm_password');

        const passwordMatch = document.getElementById('passwordMatch');


        function validatePasswordMatch() {

            const password = passwordInput.value;

            const confirmation = confirmPasswordInput.value;


            if (confirmation === '') {

                confirmPasswordInput.setCustomValidity('');

                passwordMatch.textContent =
                    'Masukkan kembali password yang sama.';

                passwordMatch.className =
                    'text-xs text-gray-400 mt-1.5';

                return;

            }


            if (password === confirmation) {

                confirmPasswordInput.setCustomValidity('');

                passwordMatch.innerHTML =
                    '<i class="fas fa-check-circle mr-1"></i> Password sudah cocok.';

                passwordMatch.className =
                    'text-xs text-green-600 mt-1.5 font-semibold';

            } else {

                confirmPasswordInput.setCustomValidity(
                    'Konfirmasi password belum sesuai.'
                );

                passwordMatch.innerHTML =
                    '<i class="fas fa-exclamation-circle mr-1"></i> Password belum cocok.';

                passwordMatch.className =
                    'text-xs text-red-500 mt-1.5 font-semibold';

            }

        }


        passwordInput.addEventListener('input', validatePasswordMatch);

        confirmPasswordInput.addEventListener('input', validatePasswordMatch);


        // =====================================
        // HILANGKAN PESAN ERROR SAAT INPUT
        // DIPERBAIKI
        // =====================================

        const registerAlert = document.getElementById('registerAlert');

        if (registerAlert) {

            document.querySelectorAll(
                '#registerForm input:not([type="hidden"])'
            ).forEach(function (field) {

                field.addEventListener('input', function () {

                    registerAlert.classList.add('hidden');

                });

            });

        }


        // =====================================
        // LOADING STATE REGISTRASI
        // =====================================

        const registerForm = document.getElementById('registerForm');

        const registerSubmitBtn = document.getElementById('registerSubmitBtn');


        registerForm.addEventListener('submit', function (event) {

            validatePasswordMatch();

            if (!registerForm.checkValidity()) {

                return;

            }

            registerSubmitBtn.disabled = true;

            registerSubmitBtn.classList.add(
                'opacity-80',
                'cursor-wait'
            );

            registerSubmitBtn.innerHTML = `
                <i class="fas fa-circle-notch fa-spin"></i>
                <span>Memproses pendaftaran...</span>
            `;

        });

    </script>

</body>
</html>
