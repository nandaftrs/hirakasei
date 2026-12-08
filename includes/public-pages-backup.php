<?php
/** Tampilan bersama untuk halaman PUBLIK. Meniru UI index.php/about.php Hirakasei asli. */
function publicEscape($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function publicText($html): string {
    $s = (string) $html;
    $s = preg_replace('/<(?:br\s*\/?|\/(?:p|div|h[1-6]|li|ul|ol|blockquote))\s*>/i', "\n", $s) ?? $s;
    $s = strip_tags($s);
    $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $s = preg_replace('/[ \t]+/u', ' ', $s) ?? $s;
    $s = preg_replace('/\n[ \t]*\n[ \t]*\n+/u', "\n\n", $s) ?? $s;
    return trim($s);
}
function publicExcerpt($html, int $length=150): string {
    $text = preg_replace('/\s+/u', ' ', publicText($html)) ?? publicText($html);
    $letters = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
    if (!is_array($letters)) return '';
    if (count($letters) <= $length) return $text;
    return implode('', array_slice($letters, 0, $length)) . '…';
}
function publicPageStart(string $title, string $active=''): void {
    $signed = !empty($_SESSION['user_id']);
    $dashboard = (($_SESSION['role'] ?? '') === 'admin') ? APP_URL . '/admin/dashboard.php' : APP_URL . '/user/dashboard.php';
    $links = [
        ['Beranda', APP_URL . '/index.php', 'home'],
        ['Materi Gratis', APP_URL . '/materi.php', 'materi'],
        // ['LPK HSG', APP_URL . '/lpk-hsg.php', 'lpk'],
        ['Tentang', APP_URL . '/about.php', 'about'],
    ];
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <meta name="description" content="Hirakasei: pembelajaran bahasa Jepang dasar, materi publik, latihan Hiragana, dan informasi LPK HSG Cirebon."> -->
    <title><?= publicEscape($title) ?> - <?= publicEscape(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    sakura: {100:'#ffe4e1',200:'#ffb7b2',300:'#ff9aae',400:'#ff7b9c',500:'#ff5c8a'},
                    lavender: {100:'#f3e8ff',500:'#a855f7'}
                }
            }}
        };
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {font-family:'Nunito', sans-serif; background-color:#fdfbfb; background-image:linear-gradient(120deg,#fdfbfb 0%,#ebedee 100%);}
        .glass {background:rgba(255,255,255,.7); backdrop-filter:blur(10px); -webkit-backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.3);}
        .sakura-gradient {background:linear-gradient(135deg,#ff9aae 0%,#a855f7 100%);}
        .jp-content {white-space:pre-line;overflow-wrap:anywhere;}
    </style>
</head>
<body class="text-gray-800 antialiased overflow-x-hidden min-h-screen">
    <a href="#main-public" class="sr-only focus:not-sr-only focus:absolute focus:top-24 focus:left-4 focus:z-50 bg-white p-3 rounded-xl">Langsung ke konten</a>
    <nav class="glass fixed w-full z-50 top-0 transition-all duration-300 border-b border-white/50" aria-label="Navigasi publik">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 gap-3">
                <a href="<?= publicEscape(APP_URL) ?>/index.php" class="text-2xl font-bold text-transparent bg-clip-text sakura-gradient whitespace-nowrap">🌸 Hirakasei</a>
                <div class="hidden md:flex gap-5 lg:gap-7 items-center">
                    <?php foreach ($links as [$label,$href,$key]): ?>
                        <a href="<?= publicEscape($href) ?>" class="font-semibold hover:text-sakura-500 transition <?= $active === $key ? 'text-sakura-500 font-bold' : 'text-gray-600' ?>" <?= $active === $key ? 'aria-current="page"' : '' ?>><?= publicEscape($label) ?></a>
                    <?php endforeach; ?>
                    <div class="flex gap-3 items-center">
                        <?php if ($signed): ?>
                            <a href="<?= publicEscape($dashboard) ?>" class="px-5 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 hover:bg-sakura-50 font-bold transition">Dashboard</a>
                        <?php else: ?>
                            <a href="<?= publicEscape(APP_URL) ?>/auth/login.php" class="px-5 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 hover:bg-sakura-50 font-bold transition">Masuk</a>
                            <a href="<?= publicEscape(APP_URL) ?>/auth/register.php" class="px-5 py-2 rounded-full sakura-gradient text-white font-bold shadow-lg hover:shadow-pink-300/50 transition">Daftar Gratis</a>
                        <?php endif; ?>
                    </div>
                </div>
                <details class="md:hidden relative ml-auto">
                    <summary class="cursor-pointer list-none px-3 py-2 glass rounded-xl border border-sakura-200 font-bold text-sakura-500 text-sm" aria-label="Buka navigasi"><i class="fas fa-bars mr-1" aria-hidden="true"></i> Menu</summary>
                    <div class="absolute right-0 top-full mt-3 w-60 glass rounded-2xl shadow-xl p-3 border border-sakura-100 flex flex-col gap-1 text-sm font-bold z-50">
                        <?php foreach ($links as [$label,$href,$key]): ?>
                            <a href="<?= publicEscape($href) ?>" class="px-3 py-2 hover:bg-sakura-100 rounded-xl <?= $active === $key ? 'text-sakura-500' : '' ?>"><?= publicEscape($label) ?></a>
                        <?php endforeach; ?>
                        <a href="<?= publicEscape(APP_URL) ?>/faq.php" class="px-3 py-2 hover:bg-sakura-100 rounded-xl">FAQ</a>
                        <?php if ($signed): ?>
                            <a href="<?= publicEscape($dashboard) ?>" class="px-3 py-2 hover:bg-sakura-100 rounded-xl">Dashboard</a>
                        <?php else: ?>
                            <a href="<?= publicEscape(APP_URL) ?>/auth/login.php" class="px-3 py-2 hover:bg-sakura-100 rounded-xl">Masuk</a>
                            <a href="<?= publicEscape(APP_URL) ?>/auth/register.php" class="px-3 py-2 hover:bg-sakura-100 rounded-xl">Daftar Gratis</a>
                        <?php endif; ?>
                    </div>
                </details>
            </div>
        </div>
    </nav>
    <!--  -->
    <main id="main-public" class="relative pt-32 pb-16 min-h-[65vh]">
<?php
}
function publicPageEnd(): void {
    ?>
    </main>
    <footer class="bg-gray-900 text-gray-300 py-12 border-t-4 border-sakura-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <a href="<?= publicEscape(APP_URL) ?>/index.php" class="text-2xl font-bold text-transparent bg-clip-text sakura-gradient mb-4 inline-block">🌸 Hirakasei</a>
                    <p class="text-gray-400 pr-8">Pembelajaran bahasa Jepang dasar dengan materi, latihan interaktif, flashcard, dan lite gamifikasi untuk belajar mandiri.</p>
                </div>
                <div>
                    <h4 class="text-white font-bold text-lg mb-4">Tautan</h4>
                    <ul class="space-y-2">
                        <li><a href="<?= publicEscape(APP_URL) ?>/index.php" class="text-gray-400 hover:text-sakura-400 transition">Beranda</a></li>
                        <li><a href="<?= publicEscape(APP_URL) ?>/materi.php" class="text-gray-400 hover:text-sakura-400 transition">Materi Gratis</a></li>
                        <!-- <li><a href="<?= publicEscape(APP_URL) ?>/lpk-hsg.php" class="text-gray-400 hover:text-sakura-400 transition">LPK HSG Cirebon</a></li> -->
                        <li><a href="<?= publicEscape(APP_URL) ?>/about.php" class="text-gray-400 hover:text-sakura-400 transition">Tentang</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold text-lg mb-4">Bantuan</h4>
                    <ul class="space-y-2">
                        <li><a href="<?= publicEscape(APP_URL) ?>/faq.php" class="text-gray-400 hover:text-sakura-400 transition">FAQ</a></li>
                        <li><a href="<?= publicEscape(APP_URL) ?>/privacy.php" class="text-gray-400 hover:text-sakura-400 transition">Kebijakan Privasi</a></li>
                        <li><a href="<?= publicEscape(APP_URL) ?>/contact.php" class="text-gray-400 hover:text-sakura-400 transition">Kontak</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-10 pt-8 text-center text-gray-500 text-sm">&copy; <?= date('Y') ?> Hirakasei. Dibuat dengan 🌸 untuk pembelajar bahasa Jepang.</div>
        </div>
    </footer>
</body>
</html>
<?php
}
