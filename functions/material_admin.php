<?php
/** Utilitas validasi pengelolaan materi Hirakasei, Tahap 5.1. */
function hkEscape($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function hkTextLength(string $text): int {
    if (function_exists('mb_strlen')) return mb_strlen($text, 'UTF-8');
    $count = preg_match_all('/./us', $text);
    return $count === false ? strlen($text) : $count;
}

function hkSlug(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string)$text, '-');
}

function hkMaterialData(PDO $db, array $input): array {
    $title = trim((string)($input['title'] ?? ''));
    $slug = hkSlug((string)($input['slug'] ?? ''));
    $content = trim((string)($input['content'] ?? ''));
    $categoryId = filter_var($input['category_id'] ?? null, FILTER_VALIDATE_INT);
    $type = (string)($input['type'] ?? '');
    $xpRaw = trim((string)($input['xp_reward'] ?? ''));
    $chapterRaw = trim((string)($input['chapter_number'] ?? ''));

    if ($title === '' || hkTextLength($title) > 255) {
        throw new DomainException('Judul materi wajib diisi (maksimal 255 karakter).');
    }
    if ($slug === '' || strlen($slug) > 255) {
        throw new DomainException('Slug harus berisi huruf atau angka (maksimal 255 karakter).');
    }
    if ($content === '') {
        throw new DomainException('Isi materi tidak boleh kosong.');
    }
    if (strlen($content) > 2000000) {
        throw new DomainException('Isi materi terlalu panjang.');
    }
    if ($categoryId === false || $categoryId < 1) {
        throw new DomainException('Silakan pilih kategori yang valid.');
    }
    $categoryStmt = $db->prepare('SELECT slug FROM categories WHERE id = ?');
    $categoryStmt->execute([$categoryId]);
    $categorySlug = $categoryStmt->fetchColumn();
    if ($categorySlug === false) {
        throw new DomainException('Kategori tidak ditemukan. Pilih kategori yang tersedia.');
    }
    if (!in_array($type, ['hiragana', 'katakana', 'kanji', 'grammar', 'vocabulary'], true)) {
        throw new DomainException('Tipe konten tidak valid.');
    }
    if (!preg_match('/^[0-9]+$/', $xpRaw) || (int)$xpRaw < 10 || (int)$xpRaw > 500) {
        throw new DomainException('XP Reward harus berupa angka 10 sampai 500.');
    }
    $chapter = null;
    if ($categorySlug === 'minna-no-nihongo-i' && $chapterRaw !== '') {
        if (!preg_match('/^[0-9]+$/', $chapterRaw) || (int)$chapterRaw < 1 || (int)$chapterRaw > 25) {
            throw new DomainException('Nomor bab Minna no Nihongo I harus 1 sampai 25.');
        }
        $chapter = (int)$chapterRaw;
    }
    // Nomor bab tidak relevan pada kategori selain Minna no Nihongo I.
    return [
        'title'=>$title, 'slug'=>$slug, 'content'=>$content,
        'category_id'=>(int)$categoryId, 'type'=>$type,
        'xp_reward'=>(int)$xpRaw, 'public_preview'=>isset($input['public_preview']) && $input['public_preview'] === '1' ? 1 : 0,
        'chapter_number'=>$chapter,
    ];
}

function hkCategoryData(array $input): array {
    $name = trim((string)($input['name'] ?? ''));
    $slug = hkSlug((string)($input['slug'] ?? ''));
    $description = trim((string)($input['description'] ?? ''));
    if ($name === '' || hkTextLength($name) > 100) {
        throw new DomainException('Nama kategori wajib diisi (maksimal 100 karakter).');
    }
    if ($slug === '' || strlen($slug) > 100) {
        throw new DomainException('Slug kategori wajib diisi (maksimal 100 karakter).');
    }
    if (hkTextLength($description) > 2000) {
        throw new DomainException('Deskripsi kategori maksimal 2.000 karakter.');
    }
    return ['name'=>$name, 'slug'=>$slug, 'description'=>$description];
}

function hkReservedCategory(string $slug): bool {
    return in_array($slug, ['hiragana', 'katakana', 'kanji-n5', 'kanji'], true);
}
