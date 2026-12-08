<?php
require_once 'config/app.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - <?= APP_NAME ?></title>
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

    <div class="pt-32 pb-20 max-w-4xl mx-auto px-4">
        <div class="glass p-10 rounded-3xl shadow-lg">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-6">Syarat & Ketentuan Layanan</h1>
            <div class="prose max-w-none text-gray-600 leading-relaxed space-y-4">
                <p>Selamat datang di Hirakasei!</p>
                <p>Dengan mengakses atau menggunakan platform pembelajaran ini, Anda setuju untuk terikat dengan ketentuan berikut:</p>
                <ol class="list-decimal pl-5 space-y-2 mt-4">
                    <li><strong>Penggunaan Platform:</strong> Hirakasei ditujukan sebagai alat bantu belajar bahasa Jepang. Tidak ada jaminan kelulusan tes JLPT resmi.</li>
                    <li><strong>Hak Cipta:</strong> Seluruh desain (Sakura Breeze), aset, animasi stroke, dan materi teks adalah hak milik dari Hirakasei dan penyedia pihak ketiga (misalnya KanjiVG). Anda dilarang mengkomersialkan materi kami tanpa izin.</li>
                    <li><strong>Perilaku Pengguna:</strong> Pengguna diharapkan bersikap sopan dalam forum interaksi (jika ada) dan tidak melakukan tindakan spam atau kecurangan pada kuis.</li>
                </ol>
            </div>
        </div>
    </div>
</body>
</html>
