<?php
/**
 * Hirakasei - atribusi ilustrasi flashcard.
 * Dipisahkan dari admin_learning.php agar revisi soal Tahap 5.2.1 tidak tertimpa.
 */
if (!function_exists('hkFlashcardEscape')) {
    function hkFlashcardEscape($value): string {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
if (!function_exists('hkFlashcardLength')) {
    function hkFlashcardLength(string $value): int {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }
}
if (!function_exists('hkFlashcardSafeSourceUrl')) {
    function hkFlashcardSafeSourceUrl($value): ?string {
        if (!is_string($value)) return null;
        $url = trim($value);
        if ($url === '' || hkFlashcardLength($url) > 500 || preg_match('/[\x00-\x1F\x7F]/', $url)) return null;
        $parts = parse_url($url);
        if ($parts === false || !isset($parts['scheme'], $parts['host'])) return null;
        if (!in_array(strtolower($parts['scheme']), ['https', 'http'], true)) return null;
        if (!filter_var($url, FILTER_VALIDATE_URL)) return null;
        return $url;
    }
}
if (!function_exists('hkFlashcardSourceData')) {
    /** Kredit wajib setiap kali suatu kartu disimpan dengan ilustrasi. */
    function hkFlashcardSourceData(array $post, bool $hasImage): array {
        $credit = trim((string)($post['image_credit'] ?? ''));
        $rawUrl = trim((string)($post['image_source_url'] ?? ''));
        if (!$hasImage) {
            // Tidak menyimpan kredit tanpa gambar aktif.
            return [null, null];
        }
        if ($credit === '' || hkFlashcardLength($credit) > 160) {
            throw new InvalidArgumentException('Jika menggunakan ilustrasi, nama sumber/kredit wajib diisi (maksimal 160 karakter).');
        }
        if ($rawUrl !== '' && hkFlashcardSafeSourceUrl($rawUrl) === null) {
            throw new InvalidArgumentException('URL sumber harus berupa tautan http:// atau https:// yang valid (maksimal 500 karakter).');
        }
        return [$credit, $rawUrl !== '' ? $rawUrl : null];
    }
}
