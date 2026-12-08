<?php
/** CSRF helpers. Harus dipanggil setelah session_start() dari config/app.php. */
function hirakaseiCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function hirakaseiCsrfValid($submitted): bool {
    return is_string($submitted)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $submitted);
}
