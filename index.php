
<?php

require_once 'config/app.php';
require_once 'functions/auth.php';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Media Belajar Bahasa Jepang Dasar secara Mandiri</title>
    <meta name="description" content="Hirakasei merupakan media pembelajaran bahasa Jepang tingkat dasar berbasis web untuk mendukung belajar mandiri melalui materi bertahap, flashcard, kuis, dan gamifikasi ringan.">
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #fdfbfb;
            background-image: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .sakura-gradient {
            background: linear-gradient(135deg, #ff9aae 0%, #a855f7 100%);
        }
    </style>
</head>
<body class="text-gray-800 antialiased overflow-x-hidden">

    <!-- Navbar -->
    <nav class="glass fixed w-full z-50 top-0 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <a href="index.php" class="text-2xl font-bold text-transparent bg-clip-text sakura-gradient">
                        🌸 Hirakasei
                    </a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#features" class="text-gray-600 hover:text-sakura-500 font-semibold transition">Fitur</a>
                    <a href="materi.php" class="text-gray-600 hover:text-sakura-500 font-semibold transition">Materi Gratis</a>
                    <!-- <a href="lpk-hsg.php" class="text-gray-600 hover:text-sakura-500 font-semibold transition">LPK HSG</a> -->
                    <a href="about.php" class="text-gray-600 hover:text-sakura-500 font-semibold transition">Tentang</a>
                    <div class="flex space-x-4">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="<?= $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php' ?>" class="px-6 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 hover:bg-sakura-50 font-bold transition">Dashboard</a>
                            <a href="auth/logout.php" class="px-6 py-2 rounded-full bg-red-500 text-white hover:bg-red-600 font-bold shadow-lg transition">Logout</a>
                        <?php else: ?>
                            <a href="auth/login.php" class="px-6 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 hover:bg-sakura-50 font-bold transition">Masuk</a>
                            <a href="auth/register.php" class="px-6 py-2 rounded-full sakura-gradient text-white hover:shadow-lg hover:shadow-pink-300/50 font-bold transition transform hover:-translate-y-0.5">Daftar Gratis</a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Navigasi seluler: mengikuti gaya asli Hirakasei -->
                <details class="md:hidden relative ml-auto mr-3 group">
                    <summary class="cursor-pointer list-none px-3 py-2 rounded-xl glass border border-sakura-200 text-sakura-500 font-bold text-sm" aria-label="Buka navigasi">
                        <i class="fas fa-bars mr-1" aria-hidden="true"></i> Menu
                    </summary>
                    <div class="absolute right-0 top-full mt-3 w-60 glass rounded-2xl shadow-xl border border-sakura-100 p-3 flex flex-col gap-1 text-sm font-bold z-50">
                        <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="index.php">Beranda</a>
                        <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="materi.php">Materi Gratis</a>
                        <!-- <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="lpk-hsg.php">LPK HSG</a> -->
                        <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="about.php">Tentang</a>
                        <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="faq.php">FAQ</a>
                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="auth/register.php">Daftar Gratis</a>
                        <?php endif; ?>
                    </div>
                </details>
                <!-- Mobile Login/Dashboard Button -->
                <div class="md:hidden flex items-center">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?= $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php' ?>" class="px-5 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 hover:bg-sakura-50 font-bold transition text-sm">Dashboard</a>
                    <?php else: ?>
                        <a href="auth/login.php" class="px-5 py-2 rounded-full sakura-gradient text-white shadow-md font-bold transition text-sm">Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden min-h-screen flex items-center">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-8">
                    Belajar Bahasa Jepang <br>
                    <span class="text-transparent bg-clip-text sakura-gradient">Mulai dari Dasarnya</span>
                </h1>
                <p class="text-xl text-gray-600 mb-10 leading-relaxed">
                    Jelajahi pengenalan Hiragana, Katakana, kosakata, tata bahasa, dan kanji dasar melalui materi bertahap, flashcard, serta kuis. Hirakasei hadir sebagai pendamping pembelajaran mandiri bagi pemula.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="auth/register.php" class="px-8 py-4 rounded-full sakura-gradient text-white font-bold text-lg shadow-xl shadow-pink-300/40 hover:scale-105 transition transform flex items-center justify-center">
                        Mulai Belajar Sekarang <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="materi.php" class="px-8 py-4 rounded-full bg-white text-gray-700 font-bold text-lg shadow-md hover:bg-gray-50 transition flex items-center justify-center border border-gray-100">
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

    <!-- Features Section -->
    <div id="features" class="py-20 bg-white/50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Fitur Unggulan Hirakasei</h2>
                <div class="w-24 h-1 sakura-gradient mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Feature 1 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition duration-300 shadow-sm hover:shadow-xl">
                    <div class="w-16 h-16 rounded-2xl bg-sakura-100 text-sakura-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Materi Terstruktur</h3>
                    <p class="text-gray-600">Pelajari pengenalan huruf, kosakata, dan pola kalimat bahasa Jepang melalui materi tingkat dasar yang tersusun bertahap.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition duration-300 shadow-sm hover:shadow-xl">
                    <div class="w-16 h-16 rounded-2xl bg-lavender-100 text-lavender-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-clone"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Flashcard Interaktif</h3>
                    <p class="text-gray-600">Gunakan kartu dua sisi untuk meninjau karakter Jepang, romaji, arti, dan contoh penggunaannya.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="glass p-8 rounded-3xl hover:-translate-y-2 transition duration-300 shadow-sm hover:shadow-xl">
                    <div class="w-16 h-16 rounded-2xl bg-pink-100 text-pink-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Sistem Gamifikasi</h3>
                    <p class="text-gray-600">Pantau aktivitas belajar melalui XP, level, dan lencana yang diberikan berdasarkan pencapaian dalam sistem.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Materials Info Section -->
    <div id="materials" class="py-20 relative overflow-hidden bg-white/30 backdrop-blur-md border-t border-white/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2">
                    <img src="https://images.unsplash.com/photo-1528164344705-47542687000d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Japan Sakura" class="rounded-3xl shadow-2xl transform -rotate-2 hover:rotate-0 transition duration-500">
                </div>
                <div class="lg:w-1/2">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Materi Dasar yang Disusun Bertahap</h2>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        Hirakasei menyediakan pengenalan huruf, kosakata, dan tata bahasa sederhana sebagai pendamping belajar mandiri. Sebagian topik mengacu pada ruang lingkup pembelajaran dasar yang umum dikaitkan dengan tingkat N5. Hirakasei bukan program khusus persiapan, simulasi, maupun penyelenggara ujian JLPT.
                    </p>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center text-gray-700 font-semibold"><i class="fas fa-check-circle text-sakura-500 mr-3 text-xl"></i> Pengenalan Huruf Hiragana dan Katakana</li>
                        <li class="flex items-center text-gray-700 font-semibold"><i class="fas fa-check-circle text-sakura-500 mr-3 text-xl"></i> Huruf Turunan dan Bentuk Gabungan</li>
                        <li class="flex items-center text-gray-700 font-semibold"><i class="fas fa-check-circle text-sakura-500 mr-3 text-xl"></i> Kosakata, Kanji, dan Tata Bahasa Dasar</li>
                    </ul>
                    <a href="about.php" class="inline-flex items-center text-sakura-500 font-bold hover:text-sakura-600 transition text-lg group">
                        Pelajari selengkapnya tentang Hirakasei <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Akses publik dan konteks LPK: mengikuti gaya kartu lama -->
    <section class="py-20 bg-white/50 backdrop-blur-sm border-t border-white/50" aria-label="Akses materi dan informasi LPK">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Jelajahi Hirakasei Lebih Jauh</h2>
                <div class="w-24 h-1 sakura-gradient mx-auto rounded-full"></div>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                <article class="glass rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="w-16 h-16 rounded-2xl bg-sakura-100 text-sakura-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-book-open" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Belajar Tanpa Login</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">Coba pengenalan Hiragana dan baca materi yang dibuka untuk pengunjung. Daftarkan akun untuk menyimpan progres dan mendapatkan XP.</p>
                    <a href="materi.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-full sakura-gradient text-white font-bold shadow-lg shadow-pink-300/30 hover:shadow-xl transition">Jelajahi Materi <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </article>
                <!-- <article class="glass rounded-3xl p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="w-16 h-16 rounded-2xl bg-lavender-100 text-lavender-500 flex items-center justify-center text-2xl mb-6 shadow-sm">
                        <i class="fas fa-school" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Mengenal LPK HSG Cirebon</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">Kenali konteks lembaga yang menjadi salah satu sumber kebutuhan penelitian Hirakasei. Materi website tetap terbuka bagi pembelajar umum.</p>
                    <a href="lpk-hsg.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-sakura-500 font-bold border-2 border-sakura-300 hover:bg-sakura-50 transition">Informasi LPK <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </article> -->
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12 border-t-4 border-sakura-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <a href="index.php" class="text-2xl font-bold text-transparent bg-clip-text sakura-gradient mb-4 inline-block">
                        🌸 Hirakasei
                    </a>
                    <p class="text-gray-400 mb-4 pr-8">
                        Media pembelajaran bahasa Jepang berbasis web untuk mendukung belajar mandiri melalui materi dasar, flashcard, kuis, dan gamifikasi ringan.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-sakura-500 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-sakura-500 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-sakura-500 hover:text-white transition"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-white font-bold text-lg mb-4">Tautan</h4>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-400 hover:text-sakura-400 transition">Beranda</a></li>
                        <li><a href="about.php" class="text-gray-400 hover:text-sakura-400 transition">Tentang Kami</a></li>
                        <li><a href="materi.php" class="text-gray-400 hover:text-sakura-400 transition">Materi Gratis</a></li>
                        <!-- <li><a href="lpk-hsg.php" class="text-gray-400 hover:text-sakura-400 transition">LPK HSG Cirebon</a></li> -->
                        <li><a href="#features" class="text-gray-400 hover:text-sakura-400 transition">Fitur</a></li>
                        <li><a href="auth/login.php" class="text-gray-400 hover:text-sakura-400 transition">Masuk</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-bold text-lg mb-4">Bantuan</h4>
                    <ul class="space-y-2">
                        <li><a href="faq.php" class="text-gray-400 hover:text-sakura-400 transition">FAQ</a></li>
                        <li><a href="privacy.php" class="text-gray-400 hover:text-sakura-400 transition">Kebijakan Privasi</a></li>
                        <li><a href="terms.php" class="text-gray-400 hover:text-sakura-400 transition">Syarat & Ketentuan</a></li>
                        <li><a href="contact.php" class="text-gray-400 hover:text-sakura-400 transition">Hubungi Kami</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-10 pt-8 text-center text-gray-500 text-sm">
                &copy; <?= date('Y') ?> Hirakasei. Dibuat dengan 🌸 untuk pembelajar bahasa Jepang.
            </div>
        </div>
    </footer>

    <!-- Logout Confirmation -->
    <?php if (isLoggedIn()): ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php hkRenderLogoutConfirmation('auth/logout.php'); ?>

<?php endif; ?>

</body>
</html>