
<?php
// config/constants.php

// ==========================================
// APPLICATION CONFIGURATION
// ==========================================

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'
    ? 'https'
    : 'http';

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Pisahkan hostname dari port untuk mendeteksi lingkungan lokal.
$hostname = strtolower((string) (
    parse_url('http://' . $host, PHP_URL_HOST) ?: $host
));

define('APP_NAME', 'Hirakasei');


// ==========================================
// APPLICATION URL
// ==========================================

if (in_array($hostname, ['localhost', '127.0.0.1', '::1', '[::1]'], true)) {

    // Localhost / XAMPP
    define('APP_URL', $protocol . '://' . $host . '/lms-japanese');

} else {

    // Production / InfinityFree (root htdocs)
    define('APP_URL', $protocol . '://' . $host);

}


// ==========================================
// ASSETS & UPLOAD DIRECTORIES
// ==========================================

define('ASSETS_URL', APP_URL . '/assets');

define('UPLOADS_DIR', __DIR__ . '/../assets/uploads');

define('AVATAR_DIR', __DIR__ . '/../assets/images/avatars');


// ==========================================
// GAMIFICATION CONSTANTS
// ==========================================

define('XP_PER_MATERIAL', 50);

define('XP_PER_QUIZ_PASS', 100);

define('XP_PER_FORUM_POST', 10);

define('LEVEL_MULTIPLIER', 100);

// Level 2 membutuhkan 200 XP,
// Level 3 membutuhkan 300 XP, dan seterusnya.
