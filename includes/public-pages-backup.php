
<?php
/**
 * Komponen bersama halaman publik Hirakasei.
 * Digunakan oleh index.php, about.php, dan halaman yang memakai
 * publicPageStart() / publicPageEnd().
 */

function publicEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function publicText($html): string
{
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

function publicExcerpt($html, int $length = 150): string
{
    $text = preg_replace(
        '/\s+/u',
        ' ',
        publicText($html)
    ) ?? publicText($html);

    $letters = preg_split(
        '//u',
        $text,
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    if (!is_array($letters)) {
        return '';
    }

    return count($letters) <= $length
        ? $text
        : implode('', array_slice($letters, 0, $length)) . '…';
}


// =============================================
// LOGO RESMI HIRAKASEI
// PUSAT PENGATURAN LOGO
// =============================================

function hirakaseiLogo(string $place = 'header'): string
{
    $base = rtrim(APP_URL, '/');

    $logoUrl = $base
        . '/assets/images/hirakasei-logo-transparan.png';

    $sizes = [
        'header'  => 'h-10 md:h-12 max-w-[175px] xl:max-w-[200px]',
        'footer'  => 'h-12 md:h-14 max-w-[220px]',
        'sidebar' => 'h-10 max-w-[180px]',
    ];

    $size = $sizes[$place] ?? $sizes['header'];

    return '<a href="'
        . publicEscape($base . '/index.php')
        . '" class="inline-flex shrink-0 items-center"'
        . ' aria-label="Beranda Hirakasei">'
        . '<img src="'
        . publicEscape($logoUrl)
        . '" alt="Logo Hirakasei"'
        . ' class="w-auto object-contain '
        . $size
        . '">'
        . '</a>';
}


// =============================================
// NAVBAR PUBLIK
// DESKTOP DAN MOBILE
// =============================================

function hirakaseiPublicHeader(string $active = ''): void
{
    $base = rtrim(APP_URL, '/');

    $signed = !empty($_SESSION['user_id']);

    $dashboard = $base . (
        (($_SESSION['role'] ?? '') === 'admin')
            ? '/admin/dashboard.php'
            : '/user/dashboard.php'
    );

    // Menu yang sama digunakan pada desktop dan mobile.
    $links = [
        ['home', 'Beranda', $base . '/index.php'],
        ['features', 'Fitur', $base . '/index.php#features'],
        ['materi', 'Materi Gratis', $base . '/materi.php'],
        ['lpk', 'LPK HSG', $base . '/lpk-hsg.php'],
        ['about', 'Tentang', $base . '/about.php'],
    ];
    ?>

    <nav
        class="glass fixed top-0 z-50 w-full border-b border-white/50"
        aria-label="Navigasi publik"
    >

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex h-20 items-center justify-between gap-3">

                <!-- LOGO OFFICIAL -->
                <?= hirakaseiLogo('header') ?>


                <!-- =================================
                     NAVIGASI DESKTOP
                ================================== -->

                <div class="hidden lg:flex items-center gap-3 xl:gap-6">

                    <?php foreach ($links as [$key, $label, $href]): ?>

                        <a
                            href="<?= publicEscape($href) ?>"
                            class="whitespace-nowrap font-semibold hover:text-sakura-500 transition <?= $active === $key ? 'text-sakura-500' : 'text-gray-600' ?>"
                            <?= $active === $key ? 'aria-current="page"' : '' ?>
                        >
                            <?= publicEscape($label) ?>
                        </a>

                    <?php endforeach; ?>


                    <!-- TOMBOL AKUN -->
                    <?php if ($signed): ?>

                        <a
                            href="<?= publicEscape($dashboard) ?>"
                            class="whitespace-nowrap rounded-full border-2 border-sakura-400 px-5 py-2 font-bold text-sakura-500 hover:bg-sakura-50 transition"
                        >
                            Dashboard
                        </a>

                    <?php else: ?>

                        <a
                            href="<?= publicEscape($base . '/auth/login.php') ?>"
                            class="whitespace-nowrap rounded-full border-2 border-sakura-400 px-5 py-2 font-bold text-sakura-500 hover:bg-sakura-50 transition"
                        >
                            Masuk
                        </a>

                        <a
                            href="<?= publicEscape($base . '/auth/register.php') ?>"
                            class="whitespace-nowrap rounded-full sakura-gradient px-5 py-2.5 font-bold text-white hover:shadow-lg hover:shadow-pink-300/50 transition"
                        >
                            Daftar Gratis
                        </a>

                    <?php endif; ?>

                </div>


                <!-- =================================
                     HAMBURGER MENU MOBILE
                ================================== -->

                <details class="relative ml-auto lg:hidden">

                    <summary
                        class="cursor-pointer list-none rounded-xl border border-sakura-200 bg-white/95 px-3 py-2 text-sm font-bold text-sakura-500"
                        aria-label="Buka navigasi"
                    >
                        <i
                            class="fas fa-bars mr-1"
                            aria-hidden="true"
                        ></i>

                        Menu
                    </summary>

                    <div
                        class="absolute right-0 top-full z-50 mt-3 flex w-60 flex-col gap-1 rounded-2xl border border-sakura-100 bg-white p-3 text-sm font-bold shadow-xl"
                    >

                        <!-- MENU UTAMA -->
                        <?php foreach ($links as [$key, $label, $href]): ?>

                            <a
                                href="<?= publicEscape($href) ?>"
                                class="rounded-xl px-3 py-2 hover:bg-sakura-100 <?= $active === $key ? 'bg-sakura-50 text-sakura-500' : 'text-gray-700' ?>"
                                <?= $active === $key ? 'aria-current="page"' : '' ?>
                            >
                                <?= publicEscape($label) ?>
                            </a>

                        <?php endforeach; ?>


                        <!-- FAQ -->
                        <a
                            href="<?= publicEscape($base . '/faq.php') ?>"
                            class="rounded-xl px-3 py-2 text-gray-700 hover:bg-sakura-100"
                        >
                            FAQ
                        </a>


                        <!-- AKUN -->
                        <?php if ($signed): ?>

                            <a
                                href="<?= publicEscape($dashboard) ?>"
                                class="rounded-xl px-3 py-2 text-gray-700 hover:bg-sakura-100"
                            >
                                Dashboard
                            </a>

                        <?php else: ?>

                            <a
                                href="<?= publicEscape($base . '/auth/login.php') ?>"
                                class="rounded-xl px-3 py-2 text-gray-700 hover:bg-sakura-100"
                            >
                                Masuk
                            </a>

                            <a
                                href="<?= publicEscape($base . '/auth/register.php') ?>"
                                class="rounded-xl px-3 py-2 text-gray-700 hover:bg-sakura-100"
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


// =============================================
// FOOTER PUBLIK
// =============================================

function hirakaseiPublicFooter(): void
{
    $base = rtrim(APP_URL, '/');
    ?>

    <footer
        class="border-t-4 border-sakura-500 bg-gray-900 py-12 text-gray-300"
    >

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-8 md:grid-cols-4">


                <!-- =================================
                     IDENTITAS HIRAKASEI
                ================================== -->

                <div class="md:col-span-2">

                    <?= hirakaseiLogo('footer') ?>

                    <p class="mt-4 pr-8 leading-relaxed text-gray-400">

                        Media pembelajaran bahasa Jepang berbasis web
                        untuk mendukung belajar mandiri melalui materi
                        dasar, flashcard, kuis, dan gamifikasi ringan.

                    </p>

                </div>


                <!-- =================================
                     TAUTAN
                ================================== -->

                <div>

                    <h4 class="mb-4 text-lg font-bold text-white">
                        Tautan
                    </h4>

                    <ul class="space-y-2">

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/index.php') ?>"
                            >
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/about.php') ?>"
                            >
                                Tentang Kami
                            </a>
                        </li>

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/materi.php') ?>"
                            >
                                Materi Gratis
                            </a>
                        </li>

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/index.php#features') ?>"
                            >
                                Fitur
                            </a>
                        </li>

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/lpk-hsg.php') ?>"
                            >
                                LPK HSG
                            </a>
                        </li>

                    </ul>

                </div>


                <!-- =================================
                     BANTUAN
                ================================== -->

                <div>

                    <h4 class="mb-4 text-lg font-bold text-white">
                        Bantuan
                    </h4>

                    <ul class="space-y-2">

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/faq.php') ?>"
                            >
                                FAQ
                            </a>
                        </li>

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/privacy.php') ?>"
                            >
                                Kebijakan Privasi
                            </a>
                        </li>

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/terms.php') ?>"
                            >
                                Syarat &amp; Ketentuan
                            </a>
                        </li>

                        <li>
                            <a
                                class="text-gray-400 hover:text-sakura-400 transition"
                                href="<?= publicEscape($base . '/contact.php') ?>"
                            >
                                Hubungi Kami
                            </a>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- COPYRIGHT -->

            <div
                class="mt-10 border-t border-gray-800 pt-8 text-center text-sm text-gray-500"
            >

                &copy; <?= date('Y') ?> Hirakasei.

                Dibuat dengan 🌸 untuk pembelajar bahasa Jepang.

            </div>

        </div>

    </footer>

    <?php
}


// =============================================
// PEMBUKA HALAMAN PUBLIK
// Digunakan materi.php dan lpk-hsg.php.
// =============================================

function publicPageStart(
    string $title,
    string $active = ''
): void {
    ?>

    <!DOCTYPE html>
    <html lang="id">

    <head>

        <meta charset="UTF-8">

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0"
        >

        <meta
            name="description"
            content="Hirakasei, media pembelajaran bahasa Jepang dasar untuk mendukung belajar mandiri melalui materi, flashcard, kuis, dan gamifikasi ringan."
        >

        <title>
            <?= publicEscape($title) ?> - <?= publicEscape(APP_NAME) ?>
        </title>


        <!-- TAILWIND CSS -->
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


        <!-- FONT AWESOME -->
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        >


        <!-- GOOGLE FONTS -->
        <link
            href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap"
            rel="stylesheet"
        >


        <!-- FAVICON -->
        <link
            rel="icon"
            type="image/png"
            href="<?= publicEscape(rtrim(APP_URL, '/') . '/assets/images/hirakasei-favicon-1254.png') ?>"
        >


        <!-- CSS DASAR -->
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

                -webkit-backdrop-filter: blur(10px);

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

    </head>


    <body class="min-h-screen overflow-x-hidden text-gray-800 antialiased">

        <!-- AKSESIBILITAS -->
        <a
            href="#main-public"
            class="sr-only focus:not-sr-only focus:absolute focus:top-24 focus:left-4 focus:z-50 rounded-xl bg-white p-3"
        >
            Langsung ke konten
        </a>


        <!-- HEADER PUBLIK TERPUSAT -->
        <?php hirakaseiPublicHeader($active); ?>


        <!-- KONTEN HALAMAN -->
        <main
            id="main-public"
            class="relative min-h-[65vh] pt-32 pb-16"
        >

    <?php
}


// =============================================
// PENUTUP HALAMAN PUBLIK
// =============================================

function publicPageEnd(): void {
    ?>

        </main>


        <!-- FOOTER PUBLIK TERPUSAT -->
        <?php hirakaseiPublicFooter(); ?>


    </body>
    </html>

    <?php
}
