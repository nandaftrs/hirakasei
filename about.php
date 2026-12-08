<?php
require_once 'config/app.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Hirakasei - <?= APP_NAME ?></title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .sakura-gradient {
            background: linear-gradient(135deg, #ff9aae 0%, #a855f7 100%);
        }
    </style>
</head>
<body class="text-gray-800 antialiased overflow-x-hidden">

    <!-- Navbar -->
    <nav class="glass fixed w-full z-50 top-0 transition-all duration-300 border-b border-white/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <a href="index.php" class="text-2xl font-bold text-transparent bg-clip-text sakura-gradient">
                        🌸 Hirakasei
                    </a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="index.php" class="text-gray-600 hover:text-sakura-500 font-semibold transition">Beranda</a>
                    <a href="index.php#features" class="text-gray-600 hover:text-sakura-500 font-semibold transition">Fitur</a>
                    <a href="materi.php" class="text-gray-600 hover:text-sakura-500 font-semibold transition">Materi Gratis</a>
                    <!-- <a href="lpk-hsg.php" class="text-gray-600 hover:text-sakura-500 font-semibold transition">LPK HSG</a> -->
                    <a href="about.php" class="text-sakura-500 font-bold transition">Tentang</a>
                    <div class="flex space-x-4">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="<?= $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php' ?>" class="px-6 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 hover:bg-sakura-50 font-bold transition">Dashboard</a>
                        <?php else: ?>
                            <a href="auth/login.php" class="px-6 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 hover:bg-sakura-50 font-bold transition">Masuk</a>
                            <a href="auth/register.php" class="px-6 py-2 rounded-full sakura-gradient text-white hover:shadow-lg hover:shadow-pink-300/50 font-bold transition transform hover:-translate-y-0.5">Daftar Gratis</a>
                        <?php endif; ?>
                    </div>
                </div>
                <details class="md:hidden relative ml-auto">
                    <summary class="cursor-pointer list-none px-4 py-2 rounded-xl glass border border-sakura-200 font-bold text-sakura-500" aria-label="Buka navigasi"><i class="fas fa-bars mr-1" aria-hidden="true"></i> Menu</summary>
                    <div class="absolute right-0 top-full mt-3 w-60 glass rounded-2xl shadow-xl border border-sakura-100 p-3 flex flex-col gap-1 text-sm font-bold z-50">
                        <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="index.php">Beranda</a>
                        <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="materi.php">Materi Gratis</a>
                        <!-- <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="lpk-hsg.php">LPK HSG</a> -->
                        <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="faq.php">FAQ</a>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="<?= ($_SESSION['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php' ?>">Dashboard</a>
                        <?php else: ?>
                            <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="auth/login.php">Masuk</a>
                            <a class="px-3 py-2 hover:bg-sakura-100 rounded-xl" href="auth/register.php">Daftar Gratis</a>
                        <?php endif; ?>
                    </div>
                </details>
            </div>
        </div>
    </nav>

    <!-- About Hero Section -->
    <div class="pt-32 pb-16 relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Mengenal <span class="text-transparent bg-clip-text sakura-gradient">Hirakasei</span></h1>
            <p class="text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto">
                Hirakasei merupakan sistem pembelajaran bahasa Jepang berbasis web yang dikembangkan untuk mendukung pembelajaran mandiri, terutama bagi pemula.
            </p>
        </div>
        <!-- Decorative blob -->
        <div class="absolute top-10 left-1/2 transform -translate-x-1/2 -z-10">
            <div class="w-[800px] h-[400px] rounded-full bg-gradient-to-br from-sakura-100/50 to-lavender-100/50 blur-3xl"></div>
        </div>
    </div>

    <!-- Mission Section -->
    <div class="py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass p-10 md:p-16 rounded-3xl shadow-xl flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <img src="https://images.unsplash.com/photo-1480796927426-f609979314bd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Japan Temple" class="rounded-2xl shadow-lg transform rotate-2 hover:-rotate-1 transition duration-500">
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-3xl font-bold text-gray-900">Tujuan Pengembangan</h2>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        Hirakasei menggabungkan materi bahasa Jepang tingkat dasar dengan latihan interaktif dalam satu website. Pembelajar dapat mengakses materi, meninjau flashcard, mengerjakan kuis, serta memantau progresnya.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Sistem ini dikembangkan sebagai pendamping belajar yang dapat digunakan sesuai kebutuhan pembelajar. XP, level, dan lencana berfungsi sebagai penanda aktivitas dan pencapaian di dalam aplikasi, bukan sebagai sertifikasi kemampuan bahasa.
                    </p>
                    <div class="rounded-2xl bg-sakura-100/60 border border-sakura-200 p-4 text-sm text-gray-700 leading-relaxed">
                        <p><strong>Cakupan materi:</strong> Sebagian topik dan tingkat kesulitan menyesuaikan pembelajaran bahasa Jepang dasar yang lazim dikaitkan dengan tingkat N5. Hirakasei tidak dikembangkan khusus sebagai kursus persiapan atau simulasi ujian JLPT dan tidak menjanjikan hasil ujian tertentu.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <div class="py-20 bg-white/30 backdrop-blur-sm border-y border-white/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Nilai Inti Kami</h2>
                <div class="w-24 h-1 sakura-gradient mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto rounded-full bg-sakura-100 text-sakura-500 flex items-center justify-center text-3xl mb-6">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Pembelajaran Asyik</h3>
                    <p class="text-gray-600">XP, level, dan lencana digunakan sebagai umpan balik aktivitas belajar dan pencapaian pengguna di dalam sistem.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto rounded-full bg-lavender-100 text-lavender-500 flex items-center justify-center text-3xl mb-6">
                        <i class="fas fa-magic"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Desain Elegan</h3>
                    <p class="text-gray-600">Tema Sakura Breeze mempertahankan tampilan yang konsisten dengan navigasi yang sederhana untuk mendukung penggunaan fitur.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto rounded-full bg-blue-100 text-blue-500 flex items-center justify-center text-3xl mb-6">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-800">Materi Terkurasi</h3>
                    <p class="text-gray-600">Materi berfokus pada pengenalan huruf, kosakata, kanji, dan tata bahasa dasar yang dapat dipelajari secara bertahap.</p>
                </div>
            </div>
        </div>
    </div>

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
                        <li><a href="index.php#features" class="text-gray-400 hover:text-sakura-400 transition">Fitur</a></li>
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
</body>
</html>
