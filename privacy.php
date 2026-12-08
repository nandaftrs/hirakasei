<?php
require_once 'config/app.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - <?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { sakura: { 100: '#ffe4e1', 200: '#ffb7b2', 300: '#ff9aae', 400: '#ff7b9c', 500: '#ff5c8a', }, lavender: { 100: '#f3e8ff', 500: '#a855f7', } } } } }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #fdfbfb; background-image: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%); }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .sakura-gradient { background: linear-gradient(135deg, #ff9aae 0%, #a855f7 100%); }
    </style>
</head>
<body class="text-gray-800 antialiased overflow-x-hidden">
    <!-- Navbar -->
    <nav class="glass fixed w-full z-50 top-0 transition-all duration-300 border-b border-white/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="index.php" class="text-2xl font-bold text-transparent bg-clip-text sakura-gradient">🌸 Hirakasei</a>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="index.php" class="text-gray-600 hover:text-sakura-500 font-semibold transition">Beranda</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="pt-32 pb-20 max-w-4xl mx-auto px-4">
        <div class="glass p-10 rounded-3xl shadow-lg">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-6">Kebijakan Privasi</h1>
            <div class="prose max-w-none text-gray-600 leading-relaxed space-y-4">
                <p>Terakhir diperbarui: <?= date('d M Y') ?></p>
                <p>Di Hirakasei, privasi pengunjung kami sangat penting. Dokumen kebijakan privasi ini menguraikan jenis informasi pribadi yang diterima dan dikumpulkan oleh Hirakasei dan bagaimana penggunaannya.</p>
                
                <h3 class="text-xl font-bold text-gray-800 mt-6">1. Pengumpulan Informasi</h3>
                <p>Kami mengumpulkan informasi dari Anda saat mendaftar di situs kami, seperti nama (username) dan email. Data aktivitas Anda seperti nilai kuis dan progres belajar juga disimpan murni untuk kebutuhan fitur gamifikasi dan pembelajaran Anda.</p>
                
                <h3 class="text-xl font-bold text-gray-800 mt-6">2. Penggunaan Informasi</h3>
                <p>Informasi yang kami kumpulkan dari Anda dapat digunakan untuk mempersonalisasi pengalaman Anda dan meningkatkan kualitas sistem pembelajaran kami.</p>

                <h3 class="text-xl font-bold text-gray-800 mt-6">3. Keamanan Data</h3>
                <p>Kami menerapkan berbagai langkah keamanan untuk menjaga keamanan informasi pribadi Anda. Kami tidak akan menjual, memperdagangkan, atau mentransfer informasi pribadi Anda kepada pihak luar mana pun.</p>
            </div>
        </div>
    </div>
</body>
</html>
