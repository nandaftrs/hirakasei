<?php
/**
 * HIRAKASEI — Detail materi gratis (akses pengunjung).
 * Lokasi: lmshirakasei/lms-japanese/materi-detail.php
 * Menggunakan config/app.php dan includes/public-pages.php yang sudah terpasang.
 * Tidak mengubah database, progres, XP, atau halaman belajar setelah login.
 *
 * Seluruh file sengaja memakai satu blok PHP tanpa ?> untuk mencegah
 * kode PHP tercetak sebagai teks akibat penutup blok yang salah posisi.
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/public-pages.php';

// Khusus fungsi yang tersedia di file ini; tidak ada fungsi global tambahan.
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

// Menampilkan HTML pelajaran sambil menghapus elemen/atribut berbahaya.
// Mempertahankan h2/h3, tabel, kotak catatan, serta kelas Tailwind biasa.
$renderMaterialHtml = static function (string $html) use ($escape): string {
    if (!class_exists('DOMDocument')) {
        // Tidak pernah mengeksekusi HTML mentah jika ekstensi DOM tidak aktif.
        return '<p>' . nl2br($escape(strip_tags($html))) . '</p>';
    }

    $source = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    try {
        $parsed = $source->loadHTML(
            '<?xml encoding="UTF-8"?><!DOCTYPE html><html><body>' . $html . '</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
        );
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
    }

    if (!$parsed) {
        return '<p>' . $escape(strip_tags($html)) . '</p>';
    }

    $safeUrl = static function (string $url, bool $image = false): bool {
        $url = trim($url);
        if ($url === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $url)) {
            return false;
        }
        if (preg_match('~^https?://[^/]+~i', $url)) {
            return true;
        }
        if (!$image && preg_match('~^mailto:[^@\s]+@[^@\s]+$~i', $url)) {
            return true;
        }
        if (str_starts_with($url, '//') || preg_match('~^[a-z][a-z0-9+.-]*:~i', $url)) {
            return false;
        }
        // Relative URL, root-local URL, atau anchor.
        return (bool) preg_match('~^(?:#|/(?!/)|[A-Za-z0-9_.-])[A-Za-z0-9_./?#=&%+,:;@\-]*$~D', $url);
    };

    $allowedTags = [
        'h1', 'h2', 'h3', 'h4', 'h5', 'p', 'div', 'span', 'br', 'hr',
        'strong', 'b', 'em', 'i', 'u', 's', 'small', 'sup', 'sub',
        'ul', 'ol', 'li', 'blockquote', 'code', 'pre',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'a', 'img'
    ];
    $blockedTags = [
        'script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button',
        'textarea', 'select', 'option', 'svg', 'math', 'video', 'audio',
        'source', 'link', 'meta', 'base', 'template', 'noscript'
    ];

    $safeDoc = new DOMDocument('1.0', 'UTF-8');
    $root = $safeDoc->createElement('div');
    $safeDoc->appendChild($root);

    $copyNode = null;
    $copyNode = static function (DOMNode $node, DOMNode $target) use (
        &$copyNode, $safeDoc, $safeUrl, $allowedTags, $blockedTags
    ): void {
        if ($node->nodeType === XML_TEXT_NODE) {
            $target->appendChild($safeDoc->createTextNode($node->nodeValue ?? ''));
            return;
        }
        if ($node->nodeType !== XML_ELEMENT_NODE) {
            return;
        }
        $tag = strtolower($node->nodeName);
        if (in_array($tag, $blockedTags, true)) {
            return; // Buang elemen berbahaya beserta seluruh isinya.
        }
        if (!in_array($tag, $allowedTags, true)) {
            // Elemen tidak dikenal dibuang, teksnya tetap dapat dibaca.
            foreach ($node->childNodes as $child) {
                $copyNode($child, $target);
            }
            return;
        }

        $new = $safeDoc->createElement($tag);
        if ($node->hasAttributes()) {
            foreach ($node->attributes as $attribute) {
                $name = strtolower($attribute->nodeName);
                $value = trim($attribute->nodeValue ?? '');
                if ($name === 'class') {
                    $tokens = preg_split('/\s+/u', $value) ?: [];
                    $tokens = array_values(array_filter($tokens, static function ($token): bool {
                        return strlen($token) <= 90
                            && (bool) preg_match('/^[a-zA-Z][a-zA-Z0-9_:\/%.\-]*$/D', $token);
                    }));
                    if ($tokens) {
                        $new->setAttribute('class', implode(' ', array_slice($tokens, 0, 60)));
                    }
                } elseif (in_array($name, ['title', 'lang'], true)) {
                    $new->setAttribute($name, $value);
                } elseif (in_array($tag, ['th', 'td'], true)
                    && in_array($name, ['colspan', 'rowspan'], true)
                    && ctype_digit($value) && (int) $value >= 1 && (int) $value <= 12) {
                    $new->setAttribute($name, $value);
                } elseif ($tag === 'th' && $name === 'scope'
                    && in_array($value, ['row', 'col'], true)) {
                    $new->setAttribute($name, $value);
                } elseif ($tag === 'a' && $name === 'href' && $safeUrl($value, false)) {
                    $new->setAttribute('href', $value);
                    $new->setAttribute('rel', 'noopener noreferrer');
                } elseif ($tag === 'img' && $name === 'src' && $safeUrl($value, true)) {
                    $new->setAttribute('src', $value);
                    $new->setAttribute('loading', 'lazy');
                } elseif ($tag === 'img' && $name === 'alt') {
                    $new->setAttribute('alt', $value);
                }
                // Atribut event onload/onclick, style, srcdoc, dll. tidak disalin.
            }
        }
        foreach ($node->childNodes as $child) {
            $copyNode($child, $new);
        }
        $target->appendChild($new);
    };

    $body = $source->getElementsByTagName('body')->item(0);
    if ($body !== null) {
        foreach ($body->childNodes as $child) {
            $copyNode($child, $root);
        }
    }
    $result = '';
    foreach ($root->childNodes as $child) {
        $result .= $safeDoc->saveHTML($child);
    }
    return $result;
};

$material = null;
$databaseError = false;
$slug = $_GET['slug'] ?? '';

if (is_string($slug) && strlen($slug) <= 255
    && preg_match('/^[a-zA-Z0-9-]+$/D', $slug)) {
    try {
        // Materi privat tetap tidak dapat diakses lewat URL publik.
        $statement = $db->prepare(
            'SELECT m.title, m.content, c.name AS category_name
             FROM materials AS m
             INNER JOIN categories AS c ON c.id = m.category_id
             WHERE m.slug = ? AND m.public_preview = 1
             LIMIT 1'
        );
        $statement->execute([$slug]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        if (is_array($row)) {
            $material = $row;
        }
    } catch (PDOException $exception) {
        error_log('Hirakasei: public material fetch failed, code=' . $exception->getCode());
        $databaseError = true;
    }
}

if ($material === null) {
    http_response_code($databaseError ? 503 : 404);
}

publicPageStart($material !== null ? (string) $material['title'] : 'Materi Tidak Tersedia', 'materi');

// Komponen dialog hanya aktif pada materi yang memuat blok .hk-dialog.
echo '<link rel="stylesheet" href="' . $escape(APP_URL . '/assets/css/material-dialog.css') . '">';

// CSS khusus konten pelajaran, selaras dengan user/materials/detail.php asli.
echo <<<'HTML'
<style>
    .lesson-content {color:#475569; font-size:1.04rem; line-height:1.85; overflow-wrap:break-word;}
    .lesson-content h1,.lesson-content h2 {font-size:1.55rem; font-weight:800; color:#e64072; border-bottom:2px dashed #ffb7b2; padding-bottom:.5rem; margin:1.8rem 0 .65rem; line-height:1.4;}
    .lesson-content h1:first-child,.lesson-content h2:first-child {margin-top:0;}
    .lesson-content h3 {font-size:1.24rem; font-weight:800; color:#a855f7; margin:1.5rem 0 .5rem;}
    .lesson-content h4,.lesson-content h5 {font-weight:800; color:#334155; margin:1rem 0 .4rem;}
    .lesson-content p {margin:.5rem 0 .85rem; color:#475569; line-height:1.8;}
    .lesson-content strong,.lesson-content b {font-weight:800;}
    .lesson-content em {font-style:italic;}
    .lesson-content ul,.lesson-content ol {padding-left:1.5rem; margin:.8rem 0 1.15rem;}
    .lesson-content ul {list-style:disc;} .lesson-content ol {list-style:decimal;}
    .lesson-content li {margin:.35rem 0;}
    .lesson-content .overflow-x-auto {max-width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch; margin:1.5rem 0; border-radius:12px;}
    .lesson-content table {width:100%; min-width:550px; border-collapse:collapse; margin:1.6rem 0; background:#fff; font-size:.96rem;}
    .lesson-content .overflow-x-auto table {margin:0;}
    .lesson-content th,.lesson-content td {padding:.85rem .7rem; border:1px solid #e2e8f0; text-align:center; vertical-align:middle;}
    .lesson-content th {background:#f8fafc; font-weight:800; color:#1f2937;}
    .lesson-content tbody tr:nth-child(even) {background:#fcfcfe;}
    .lesson-content tbody tr:hover {background:#fff1f5;}
    .lesson-content .text-sakura-500 {color:#ff5c8a;}
    .lesson-content .bg-blue-50 {background:#eff6ff;}
    .lesson-content .text-blue-800 {color:#1e40af;}
    .lesson-content .border-blue-500 {border-color:#3b82f6;}
    .lesson-content blockquote {border-left:4px solid #ff9aae; background:#fff0f3; padding:1rem 1.2rem; border-radius:.75rem; margin:1.4rem 0;}
    .lesson-content img {max-width:100%; height:auto; border-radius:12px;}
    .lesson-content a {color:#e64072; text-decoration:underline;}
    .lesson-content code {background:#fff0f3; border-radius:.3rem; padding:.1rem .3rem;}
    @media(max-width:640px) {
        .lesson-content {font-size:1rem;}
        .lesson-content h1,.lesson-content h2 {font-size:1.3rem;}
        .lesson-content h3 {font-size:1.1rem;}
        .lesson-content th,.lesson-content td {padding:.68rem .5rem;}
    }
</style>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
HTML;

if ($material === null) {
    $message = $databaseError
        ? 'Materi sedang tidak dapat dimuat'
        : 'Materi tidak tersedia';
    echo '<section class="glass p-8 md:p-12 rounded-3xl text-center shadow-sm">';
    echo '<div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-sakura-100 text-sakura-500 flex items-center justify-center text-2xl"><i class="fas fa-book-open" aria-hidden="true"></i></div>';
    echo '<h1 class="text-3xl font-extrabold text-gray-900 mb-3">' . $escape($message) . '</h1>';
    echo '<p class="text-gray-600 mb-7">' . ($databaseError
        ? 'Terjadi gangguan saat memuat materi. Silakan coba kembali.'
        : 'Materi belum diizinkan untuk publik atau alamatnya tidak sesuai.') . '</p>';
    echo '<a class="inline-flex rounded-full sakura-gradient text-white px-6 py-3 font-bold shadow-lg" href="'
        . $escape(APP_URL . '/materi.php') . '">Kembali ke Katalog Materi</a>';
    echo '</section>';
} else {
    $title = $escape($material['title']);
    $category = $escape($material['category_name']);
    $catalogUrl = $escape(APP_URL . '/materi.php');

    echo '<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-gray-500 mb-6">';
    echo '<a href="' . $catalogUrl . '" class="font-semibold hover:text-sakura-500">Materi Gratis</a>';
    echo '<span aria-hidden="true">/</span><span class="font-bold text-gray-700">' . $title . '</span></nav>';

    echo '<header class="glass p-6 md:p-8 rounded-3xl relative overflow-hidden mb-6 shadow-sm">';
    echo '<div class="absolute -top-10 -right-10 w-40 h-40 bg-sakura-200 rounded-full mix-blend-multiply blur-2xl opacity-50" aria-hidden="true"></div>';
    echo '<div class="relative z-10">';
    echo '<span class="inline-block px-3 py-1 mb-4 bg-sakura-100 text-sakura-500 rounded-full text-xs font-bold uppercase tracking-wider">' . $category . '</span>';
    echo '<h1 class="text-2xl md:text-4xl font-extrabold text-gray-900 mb-3">' . $title . '</h1>';
    echo '<p class="text-gray-500 text-sm">Pratinjau materi pembelajaran yang dapat diakses tanpa login.</p>';
    echo '</div></header>';

    echo '<article class="glass p-5 sm:p-8 rounded-3xl shadow-sm mb-6">';
    echo '<div class="lesson-content prose-sakura">';
    echo $renderMaterialHtml((string) $material['content']);
    echo '</div></article>';

    echo '<section class="glass p-5 sm:p-6 rounded-3xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm border border-sakura-200" aria-label="Langkah berikutnya">';
    echo '<div class="text-gray-500 text-sm sm:text-base font-semibold"><i class="fas fa-info-circle mr-2 text-sakura-500" aria-hidden="true"></i>Masuk untuk menyimpan progres belajar dan memperoleh XP.</div>';
    echo '<div class="flex flex-wrap gap-3">';
    echo '<a href="' . $catalogUrl . '" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white border border-sakura-200 text-sakura-500 font-bold hover:bg-sakura-50 transition">';
    echo '<i class="fas fa-arrow-left mr-2" aria-hidden="true"></i>Materi Lain</a>';

    if (!empty($_SESSION['user_id'])) {
        $dashboardUrl = (($_SESSION['role'] ?? '') === 'admin')
            ? APP_URL . '/admin/materials/index.php'
            : APP_URL . '/user/materials/detail.php?slug=' . rawurlencode((string) $slug);
        echo '<a href="' . $escape($dashboardUrl) . '" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-sakura-500 text-white font-bold hover:bg-sakura-600 transition">Buka di Dashboard <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i></a>';
    } else {
        echo '<a href="' . $escape(APP_URL . '/auth/register.php') . '" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-sakura-500 text-white font-bold hover:bg-sakura-600 transition">Daftar Gratis <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i></a>';
    }
    echo '</div></section>';
}

echo '</div>';
echo '<script src="' . $escape(APP_URL . '/assets/js/material-dialog.js') . '" defer></script>';
publicPageEnd();
