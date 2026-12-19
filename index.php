<?php

require_once 'config/app.php';
require_once 'functions/auth.php';
require_once __DIR__ . '/includes/public-pages.php';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= APP_NAME ?> - Media Belajar Bahasa Jepang Dasar secara Mandiri</title>

    <meta
        name="description"
        content="Hirakasei merupakan media pembelajaran bahasa Jepang tingkat dasar berbasis web untuk mendukung belajar mandiri melalui materi bertahap, flashcard, kuis, dan gamifikasi ringan."
    >

    <!-- Favicon resmi Hirakasei -->
    <link
        rel="icon"
        type="image/png"
        href="<?= htmlspecialchars(rtrim(APP_URL, '/'), ENT_QUOTES, 'UTF-8') ?>/assets/images/hirakasei-favicon-1254.png?v=4"
    >

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sakura: {
                            100: '#ffe4e1',
                            200: '#ffb7b2',
                            300: '#ff9aae',
                            400: '#ff7b9c',
                            500: '#ff5c8a',
                        },
                        lavender: {
                            100: '#f3e8ff',
                            500: '#a855f7',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #fdfbfb;
            background-image: linear-gradient(
                120deg,
                #fdfbfb 0%,
                #ebedee 100%
            );
        }

        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .sakura-gradient {
            background: linear-gradient(
                135deg,
                #ff9aae 0%,
                #a855f7 100%
            );
        }
    </style>
</head>

<body class="text-gray-800 antialiased overflow-x-hidden">

    <!-- NAVBAR PUBLIK TERPUSAT -->
    <?php hirakaseiPublicHeader('home'); ?>


    <!-- =====================================
         HERO SECTION
    ====================================== -->

    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden min-h-screen flex items-center">

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">

            <div class="text-center max-w-3xl mx-auto">

                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-8">
                    Belajar Bahasa Jepang <br>
                    <span class="text-transparent bg-clip-text sakura-gradient">
                        Mulai dari Dasarnya
                    </span>
                </h1>

                <p class="text-xl text-gray-600 mb-10 leading-relaxed">
                    Jelajahi pengenalan Hiragana, Katakana, kosakata,
                    tata bahasa, dan kanji dasar melalui materi
                    bertahap, flashcard, serta kuis. Hirakasei hadir
                    sebagai pendamping pembelajaran mandiri bagi pemula.
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">

                    <a
                        href="auth/register.php"
                        class="px-8 py-4 rounded-full sakura-gradient text-white font-bold text-lg shadow-xl shadow-pink-300/40 hover:scale-105 transition transform flex items-center justify-center"
                    >
                        Mulai Belajar Sekarang
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>

                    <a
                        href="materi.php"
                        class="px-8 py-4 rounded-full bg-white text-gray-700 font-bold text-lg shadow-md hover:bg-gray-50 transition flex items-center justify-center border border-gray-100"
                    >
                        Coba Materi Gratis
                    </a>

                </div>

            </div>

        </div>

        <!-- Decorative blobs -->
        <div class="absolute top-0 right-0 -z-10 transform translate-x-1/3 -translate-y-1/4">
            <div class="w-[600px] h-[600px] rounded-full bg-gradient-to-br from-sakura-200/40 to-lavender-100/40 blur-3xl"></div>
        </div>

        <div class="absolute bottom-0 left-0 -z-10 transform -translate-x-1/3 translate-y-1/4">
            <div class="w-[500px] h-[500px] rounded-full bg-gradient-to-tr from-sakura-100/50 to-pink-100/50 blur-3xl"></div>
        </div>

    </div>


    <!-- =====================================
         FEATURES SECTION
    ====================================== -->

    <div id="features" class="py-20 bg-white/50 backdrop-blur-sm">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-16">

                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    Fitur Unggulan Hirakasei
                </h2>

                <div class="w-24 h-1 sakura-gradient mx-auto rounded-full"></div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <!-- Feature 1 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition duration-300 shadow-sm hover:shadow-xl">

                    <div class="w-16 h-16 rounded-2xl bg-sakura-100 text-sakura-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-layer-group"></i>
                    </div>

                    <h3 class="text-xl font-bold mb-3 text-gray-800">
                        Materi Terstruktur
                    </h3>

                    <p class="text-gray-600">
                        Pelajari pengenalan huruf, kosakata, dan pola kalimat
                        bahasa Jepang melalui materi tingkat dasar yang
                        tersusun bertahap.
                    </p>

                </div>

                <!-- Feature 2 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition duration-300 shadow-sm hover:shadow-xl">

                    <div class="w-16 h-16 rounded-2xl bg-lavender-100 text-lavender-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-clone"></i>
                    </div>

                    <h3 class="text-xl font-bold mb-3 text-gray-800">
                        Flashcard Interaktif
                    </h3>

                    <p class="text-gray-600">
                        Gunakan kartu dua sisi untuk meninjau karakter
                        Jepang, romaji, arti, dan contoh penggunaannya.
                    </p>

                </div>

                <!-- Feature 3 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition duration-300 shadow-sm hover:shadow-xl">

                    <div class="w-16 h-16 rounded-2xl bg-pink-100 text-pink-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-trophy"></i>
                    </div>

                    <h3 class="text-xl font-bold mb-3 text-gray-800">
                        Sistem Gamifikasi
                    </h3>

                    <p class="text-gray-600">
                        Pantau aktivitas belajar melalui XP, level, dan
                        lencana yang diberikan berdasarkan pencapaian
                        dalam sistem.
                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================
         MATERIALS INFO SECTION
    ====================================== -->

    <div
        id="materials"
        class="py-20 relative overflow-hidden bg-white/30 backdrop-blur-md border-t border-white/50"
    >

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <div class="flex flex-col lg:flex-row items-center gap-16">

                <div class="lg:w-1/2">

                    <img
                        src="https://images.unsplash.com/photo-1528164344705-47542687000d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                        alt="Japan Sakura"
                        class="rounded-3xl shadow-2xl transform -rotate-2 hover:rotate-0 transition duration-500"
                    >

                </div>

                <div class="lg:w-1/2">

                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        Materi Dasar yang Disusun Bertahap
                    </h2>

                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        Hirakasei menyediakan pengenalan huruf, kosakata,
                        dan tata bahasa sederhana sebagai pendamping
                        belajar mandiri. Sebagian topik mengacu pada
                        ruang lingkup pembelajaran dasar yang umum
                        dikaitkan dengan tingkat N5. Hirakasei bukan
                        program khusus persiapan, simulasi, maupun
                        penyelenggara ujian JLPT.
                    </p>

                    <ul class="space-y-4 mb-8">

                        <li class="flex items-center text-gray-700 font-semibold">
                            <i class="fas fa-check-circle text-sakura-500 mr-3 text-xl"></i>
                            Pengenalan Huruf Hiragana dan Katakana
                        </li>

                        <li class="flex items-center text-gray-700 font-semibold">
                            <i class="fas fa-check-circle text-sakura-500 mr-3 text-xl"></i>
                            Huruf Turunan dan Bentuk Gabungan
                        </li>

                        <li class="flex items-center text-gray-700 font-semibold">
                            <i class="fas fa-check-circle text-sakura-500 mr-3 text-xl"></i>
                            Kosakata, Kanji, dan Tata Bahasa Dasar
                        </li>

                    </ul>

                    <a
                        href="about.php"
                        class="inline-flex items-center text-sakura-500 font-bold hover:text-sakura-600 transition text-lg group"
                    >
                        Pelajari selengkapnya tentang Hirakasei

                        <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================
         AKSES PUBLIK DAN KONTEKS LPK
    ====================================== -->

    <section
        class="py-20 bg-white/50 backdrop-blur-sm border-t border-white/50"
        aria-label="Akses materi dan informasi LPK"
    >

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12">

                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    Jelajahi Hirakasei Lebih Jauh
                </h2>

                <div class="w-24 h-1 sakura-gradient mx-auto rounded-full"></div>

            </div>

            <div class="grid md:grid-cols-2 gap-8">

                <!-- BELAJAR TANPA LOGIN -->
                <article class="glass rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

                    <div class="w-16 h-16 rounded-2xl bg-sakura-100 text-sakura-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-book-open" aria-hidden="true"></i>
                    </div>

                    <h3 class="text-2xl font-bold text-gray-800 mb-3">
                        Belajar Tanpa Login
                    </h3>

                    <p class="text-gray-600 leading-relaxed mb-6">
                        Coba pengenalan Hiragana dan baca materi yang
                        dibuka untuk pengunjung. Daftarkan akun untuk
                        menyimpan progres dan mendapatkan XP.
                    </p>

                    <a
                        href="materi.php"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-full sakura-gradient text-white font-bold shadow-lg shadow-pink-300/30 hover:shadow-xl transition"
                    >
                        Jelajahi Materi

                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>

                </article>


                <!-- INFORMASI LPK HSG -->
                <article class="glass rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

                    <div class="w-16 h-16 rounded-2xl bg-lavender-100 text-lavender-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-school" aria-hidden="true"></i>
                    </div>

                    <h3 class="text-2xl font-bold text-gray-800 mb-3">
                        Mengenal LPK HSG Cirebon
                    </h3>

                    <p class="text-gray-600 leading-relaxed mb-6">
                        Kenali konteks lembaga yang menjadi salah satu
                        sumber kebutuhan penelitian Hirakasei.
                        Materi website tetap terbuka bagi pembelajar umum.
                    </p>

                    <a
                        href="lpk-hsg.php"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-sakura-500 font-bold border-2 border-sakura-300 hover:bg-sakura-50 transition"
                    >
                        Informasi LPK

                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>

                </article>

            </div>

        </div>

    </section>


    <!-- FOOTER PUBLIK TERPUSAT -->
    <?php hirakaseiPublicFooter(); ?>


    <!-- LOGOUT CONFIRMATION -->
    <?php if (isLoggedIn()): ?>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <?php hkRenderLogoutConfirmation('auth/logout.php'); ?>

    <?php endif; ?>

</body>
</html>
