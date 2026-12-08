<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

$page_title = 'Flashcards';
include '../../includes/header.php';
?>

<div class="max-w-5xl mx-auto space-y-12">
    <!-- Header -->
    <div class="text-center space-y-4">
        <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-sakura-500 to-sakura-400">
            Latihan Flashcard
        </h1>
        <p class="text-gray-600 dark:text-gray-300 max-w-xl mx-auto">
            Uji daya ingat Anda! Pilih kategori di bawah ini untuk memulai latihan flashcard interaktif.
        </p>
    </div>

    <!-- Category Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
        
        <!-- Kosakata -->
        <a href="practice.php?category=vocabulary" class="glass rounded-3xl p-8 hover:-translate-y-2 hover:shadow-2xl transition duration-300 group border border-transparent hover:border-sakura-300 relative overflow-hidden">
            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-lavender-500 to-sakura-500 flex items-center justify-center text-white text-4xl mb-6"><i class="fas fa-book"></i></div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Kosakata Bab</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Kartu kosakata dan pola ungkapan dari materi pembelajaran.</p>
                <div class="mt-6 px-6 py-2 rounded-full bg-sakura-50 dark:bg-gray-800 text-sakura-500 font-bold text-sm">Mulai Latihan <i class="fas fa-arrow-right ml-1"></i></div>
            </div>
        </a>

        <!-- Hiragana -->
        <a href="practice.php?category=hiragana" class="glass rounded-3xl p-8 hover:-translate-y-2 hover:shadow-2xl transition duration-300 group border border-transparent hover:border-sakura-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-8 -mr-8 text-9xl font-black text-sakura-100 dark:text-gray-800/50 z-0 group-hover:scale-110 transition duration-500">あ</div>
            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-sakura-300 to-sakura-500 flex items-center justify-center text-white text-4xl shadow-lg mb-6 group-hover:rotate-12 transition">
                    あ
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Latihan Hiragana</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Hafalkan huruf-huruf dasar Hiragana dengan cepat.</p>
                <div class="mt-6 px-6 py-2 rounded-full bg-sakura-50 dark:bg-gray-800 text-sakura-500 font-bold text-sm group-hover:bg-sakura-500 group-hover:text-white transition">
                    Mulai Latihan <i class="fas fa-arrow-right ml-1"></i>
                </div>
            </div>
        </a>

        <!-- Katakana -->
        <a href="practice.php?category=katakana" class="glass rounded-3xl p-8 hover:-translate-y-2 hover:shadow-2xl transition duration-300 group border border-transparent hover:border-sakura-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-8 -mr-8 text-9xl font-black text-sakura-100 dark:text-gray-800/50 z-0 group-hover:scale-110 transition duration-500">ア</div>
            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-300 to-blue-500 flex items-center justify-center text-white text-4xl shadow-lg mb-6 group-hover:rotate-12 transition">
                    ア
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Latihan Katakana</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Latihan mengingat huruf Katakana untuk kata serapan.</p>
                <div class="mt-6 px-6 py-2 rounded-full bg-blue-50 dark:bg-gray-800 text-blue-500 font-bold text-sm group-hover:bg-blue-500 group-hover:text-white transition">
                    Mulai Latihan <i class="fas fa-arrow-right ml-1"></i>
                </div>
            </div>
        </a>

    </div>
</div>

<?php include '../../includes/footer.php'; ?>
