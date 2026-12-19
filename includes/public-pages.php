<?php
// Pusat logo, header, dan footer Hirakasei.
function publicEscape($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function publicText($html): string {
    $s = (string) $html;

    $s = preg_replace(
        '/<(?:br\s*\/?|\/(?:p|div|h[1-6]|li|ul|ol|blockquote))\s*>/i',
        "\n",
        $s
    ) ?? $s;

    $s = strip_tags($s);
    $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $s = preg_replace('/[ \t]+/u', ' ', $s) ?? $s;
    $s = preg_replace('/\n[ \t]*\n[ \t]*\n+/u', "\n\n", $s) ?? $s;

    return trim($s);
}

function publicExcerpt($html, int $length = 150): string {
    $text = preg_replace(
        '/\s+/u',
        ' ',
        publicText($html)
    ) ?? publicText($html);

    $letters = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

    if (!is_array($letters)) {
        return '';
    }
    return count($letters) <= $length
        ? $text
        : implode('', array_slice($letters, 0, $length)) . '…';
}
// ============================================
// PENGATURAN LOGO HIRAKASEI
// ============================================
function hirakaseiLogo(string $place = 'header'): string {
    // Cukup ubah nama gambar di sini.
    $image = rtrim(APP_URL, '/')
        . '/assets/images/hirakasei-logo-transparan.png';

    $sizes = [
        'header'  => 'h-10 md:h-12 max-w-[200px]',
        'footer'  => 'h-12 md:h-14 max-w-[220px]',
        'sidebar' => 'h-10 max-w-[180px]',
    ];
    $size = $sizes[$place] ?? $sizes['header'];

    // Latar putih agar logo terlihat pada footer gelap.
    $background = '';
    return '<a href="'
        . publicEscape(rtrim(APP_URL, '/') . '/index.php')
        . '" class="inline-flex items-center'
        . $background
        . '" aria-label="Beranda Hirakasei">'
        . '<img src="'
        . publicEscape($image)
        . '" alt="Logo Hirakasei"'
        . ' class="w-auto object-contain '
        . $size
        . '">'
        . '</a>';
}
// ============================================
// HEADER PUBLIK
// ============================================
function hirakaseiPublicHeader(string $active = ''): void {
    $base = rtrim(APP_URL, '/');
    $signed = !empty($_SESSION['user_id']);

    $dashboard = $base . (
        ($_SESSION['role'] ?? '') === 'admin'
            ? '/admin/dashboard.php'
            : '/user/dashboard.php'
    );
    $links = [
        ['home', 'Beranda', $base . '/index.php'],
        ['features', 'Fitur', $base . '/index.php#features'],
        ['materi', 'Materi Gratis', $base . '/materi.php'],
        ['lpk', 'LPK HSG', $base . '/lpk-hsg.php'],
        ['about', 'Tentang', $base . '/about.php'],
    ];
    ?>
    <nav class="glass fixed w-full z-50 top-0 border-b border-white/50"
         aria-label="Navigasi utama">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-20 flex items-center justify-between gap-3">
                <?= hirakaseiLogo('header') ?>
                
                <!-- Navigasi Desktop -->
                <div class="hidden lg:flex items-center gap-4 xl:gap-6">
                    <?php foreach ($links as [$key, $label, $href]): ?>
                        <a
                            href="<?= publicEscape($href) ?>"
                            class="font-semibold hover:text-sakura-500 transition
                            <?= $active === $key
                                ? 'text-sakura-500'
                                : 'text-gray-600' ?>"
                        >
                            <?= publicEscape($label) ?>
                        </a>
                    <?php endforeach; ?>

                    <?php if ($signed): ?>
                        <a
                            href="<?= publicEscape($dashboard) ?>"
                            class="px-5 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 font-bold"
                        >
                            Dashboard
                        </a>

                    <?php else: ?>

                        <a
                            href="<?= publicEscape($base . '/auth/login.php') ?>"
                            class="px-5 py-2 rounded-full border-2 border-sakura-400 text-sakura-500 font-bold"
                        >
                            Masuk
                        </a>

                        <a
                            href="<?= publicEscape($base . '/auth/register.php') ?>"
                            class="px-5 py-2 rounded-full sakura-gradient text-white font-bold"
                        >
                            Daftar Gratis
                        </a>

                    <?php endif; ?>

                </div>

                <!-- Hamburger Menu -->
                <details class="lg:hidden relative ml-auto">

                    <summary
                        class="cursor-pointer list-none px-3 py-2 rounded-xl border border-sakura-200 bg-white/95 text-sakura-500 font-bold"
                        aria-label="Buka navigasi"
                    >
                        <i class="fas fa-bars mr-1" aria-hidden="true"></i>
                        Menu
                    </summary>

                    <div class="absolute right-0 top-full mt-3 w-60 rounded-2xl bg-white shadow-xl border border-sakura-100 p-3 flex flex-col gap-1 text-sm font-bold z-50">

                        <?php foreach ($links as [$key, $label, $href]): ?>

                            <a
                                href="<?= publicEscape($href) ?>"
                                class="px-3 py-2 hover:bg-sakura-100 rounded-xl"
                            >
                                <?= publicEscape($label) ?>
                            </a>

                        <?php endforeach; ?>

                        <a
                            href="<?= publicEscape($base . '/faq.php') ?>"
                            class="px-3 py-2 hover:bg-sakura-100 rounded-xl"
                        >
                            FAQ
                        </a>

                        <?php if ($signed): ?>

                            <a
                                href="<?= publicEscape($dashboard) ?>"
                                class="px-3 py-2 hover:bg-sakura-100 rounded-xl"
                            >
                                Dashboard
                            </a>

                        <?php else: ?>

                            <a
                                href="<?= publicEscape($base . '/auth/login.php') ?>"
                                class="px-3 py-2 hover:bg-sakura-100 rounded-xl"
                            >
                                Masuk
                            </a>

                            <a
                                href="<?= publicEscape($base . '/auth/register.php') ?>"
                                class="px-3 py-2 hover:bg-sakura-100 rounded-xl"
                            >
                                Daftar Gratis
                            </a>

                        <?php endif; ?>

                    </div>

                </details>

            </div>
        </div>
    </nav>

    <?php
}


// ============================================
// FOOTER PUBLIK
// ============================================

function hirakaseiPublicFooter(): void {

    $base = rtrim(APP_URL, '/');
    ?>

    <footer class="bg-gray-900 text-gray-300 py-12 border-t-4 border-sakura-500">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                <!-- Logo dan Deskripsi -->
                <div class="md:col-span-2">

                    <?= hirakaseiLogo('footer') ?>

                    <p class="text-gray-400 mt-4 pr-8 leading-relaxed">
                        Media pembelajaran bahasa Jepang berbasis web
                        untuk mendukung belajar mandiri melalui materi
                        dasar, flashcard, kuis, dan gamifikasi ringan.
                    </p>

                </div>

                <!-- Tautan -->
                <div>

                    <h4 class="text-white font-bold text-lg mb-4">
                        Tautan
                    </h4>

                    <ul class="space-y-2">

                        <li>
                            <a href="<?= publicEscape($base . '/index.php') ?>"
                               class="hover:text-sakura-400">
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="<?= publicEscape($base . '/about.php') ?>"
                               class="hover:text-sakura-400">
                                Tentang Kami
                            </a>
                        </li>

                        <li>
                            <a href="<?= publicEscape($base . '/materi.php') ?>"
                               class="hover:text-sakura-400">
                                Materi Gratis
                            </a>
                        </li>

                        <li>
                            <a href="<?= publicEscape($base . '/index.php#features') ?>"
                               class="hover:text-sakura-400">
                                Fitur
                            </a>
                        </li>

                    </ul>

                </div>

                <!-- Bantuan -->
                <div>

                    <h4 class="text-white font-bold text-lg mb-4">
                        Bantuan
                    </h4>

                    <ul class="space-y-2">

                        <li>
                            <a href="<?= publicEscape($base . '/faq.php') ?>"
                               class="hover:text-sakura-400">
                                FAQ
                            </a>
                        </li>

                        <li>
                            <a href="<?= publicEscape($base . '/privacy.php') ?>"
                               class="hover:text-sakura-400">
                                Kebijakan Privasi
                            </a>
                        </li>

                        <li>
                            <a href="<?= publicEscape($base . '/terms.php') ?>"
                               class="hover:text-sakura-400">
                                Syarat &amp; Ketentuan
                            </a>
                        </li>

                        <li>
                            <a href="<?= publicEscape($base . '/contact.php') ?>"
                               class="hover:text-sakura-400">
                                Hubungi Kami
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

            <div class="border-t border-gray-800 mt-10 pt-8 text-center text-gray-500 text-sm">
                &copy; <?= date('Y') ?> Hirakasei.
                Dibuat dengan 🌸 untuk pembelajar bahasa Jepang.
            </div>

        </div>

    </footer>

    <?php
}


// ============================================
// KOMPATIBILITAS HALAMAN PUBLIK LAMA
// Digunakan materi.php dan lpk-hsg.php.
// ============================================

function publicPageStart(
    string $title,
    string $active = ''
): void {
    ?>

    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta name="description"
              content="Hirakasei: media pembelajaran bahasa Jepang dasar untuk belajar mandiri.">

        <title><?= publicEscape($title) ?> - <?= publicEscape(APP_NAME) ?></title>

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
                                500: '#ff5c8a'
                            },
                            lavender: {
                                100: '#f3e8ff',
                                500: '#a855f7'
                            }
                        }
                    }
                }
            };
        </script>

        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        >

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
                background: rgba(255, 255, 255, .7);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, .3);
            }

            .sakura-gradient {
                background: linear-gradient(
                    135deg,
                    #ff9aae 0%,
                    #a855f7 100%
                );
            }

            .jp-content {
                white-space: pre-line;
                overflow-wrap: anywhere;
            }
        </style>
    
    
        <!-- Favicon Hirakasei -->
        <link
            rel="icon"
            type="image/png"
            sizes="1254x1254"
            href="<?= rtrim(APP_URL, '/') ?>/assets/images/hirakasei-favicon-1254.png"
        >


    </head>

    <body class="text-gray-800 antialiased overflow-x-hidden min-h-screen">

    <?php hirakaseiPublicHeader($active); ?>

    <main id="main-public" class="relative pt-32 pb-16 min-h-[65vh]">

    <?php
}

function publicPageEnd(): void {
    ?>

    </main>

    <?php hirakaseiPublicFooter(); ?>

    </body>
    </html>

    <?php
}
