<?php
require_once 'config/app.php';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulasi pengiriman pesan
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - <?= APP_NAME ?></title>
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

    <div class="pt-32 pb-20 max-w-3xl mx-auto px-4">
        <div class="glass p-10 rounded-3xl shadow-lg">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Hubungi Kami</h1>
                <p class="text-gray-500">Punya pertanyaan, kendala, atau sekadar ingin menyapa? Kirim pesan ke tim kami!</p>
            </div>

            <?php if($success): ?>
                <div class="p-4 bg-green-100 text-green-700 rounded-xl mb-6 font-bold text-center border border-green-200">
                    <i class="fas fa-check-circle mr-2"></i> Pesan Anda berhasil dikirim! Kami akan segera merespons.
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-sakura-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                    <input type="email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-sakura-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pesan / Kendala</label>
                    <textarea rows="5" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-sakura-300"></textarea>
                </div>
                <button type="submit" class="w-full py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/40">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</body>
</html>
