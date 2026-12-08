<?php
require_once 'config/app.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - <?= APP_NAME ?></title>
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
                    <a href="about.php" class="text-gray-600 hover:text-sakura-500 font-semibold transition">Tentang</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="pt-32 pb-20 max-w-4xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-8 text-center">Frequently Asked Questions (FAQ)</h1>
        
        <div class="space-y-6">
            <div class="glass p-6 rounded-2xl shadow-sm">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Apakah Hirakasei gratis digunakan?</h3>
                <p class="text-gray-600">Pendaftaran akun tidak dikenakan biaya. Pengunjung dapat membaca materi yang tersedia sebagai pratinjau publik; beberapa fitur belajar memerlukan akun agar progres dapat disimpan.</p>
            </div>
            <div class="glass p-6 rounded-2xl shadow-sm">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Bagaimana cara menaikkan level?</h3>
                <p class="text-gray-600">XP dapat diperoleh dari penyelesaian materi dan keberhasilan menyelesaikan kuis sesuai ketentuan sistem. Akumulasi XP digunakan untuk menentukan level dan pencapaian lencana.</p>
            </div>
            <div class="glass p-6 rounded-2xl shadow-sm">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Apakah saya butuh kemampuan dasar bahasa Jepang?</h3>
                <p class="text-gray-600">Tidak harus. Hirakasei menyediakan materi pengenalan huruf dan konsep dasar bahasa Jepang sehingga dapat digunakan oleh pembelajar yang baru memulai.</p>
            </div>
            <div class="glass p-6 rounded-2xl shadow-sm">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Apakah Hirakasei dibuat khusus untuk persiapan JLPT N5?</h3>
                <p class="text-gray-600">Tidak. Hirakasei berfokus pada pembelajaran mandiri bahasa Jepang tingkat dasar. Sebagian topik mengacu pada cakupan umum tingkat N5, tetapi aplikasi ini bukan kelas persiapan, simulasi, atau jaminan kelulusan ujian JLPT.</p>
            </div>
        </div>
    </div>
</body>
</html>
