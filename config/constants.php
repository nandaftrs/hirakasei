<?php
// config/constants.php

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// Pisahkan hostname dari port (misalnya localhost:8080) untuk mendeteksi XAMPP lokal.
$hostname = strtolower((string) (parse_url('http://' . $host, PHP_URL_HOST) ?: $host));
define('APP_NAME', 'Hirakasei');

if (in_array($hostname, ['localhost', '127.0.0.1', '::1'], true)) {
    define('APP_URL', $protocol . '://' . $host . '/lmshirakasei/lms-japanese');
} else {
    // InfinityFree (root htdocs)
    define('APP_URL', $protocol . '://' . $host);
}
define('ASSETS_URL', APP_URL . '/assets');
define('UPLOADS_DIR', __DIR__ . '/../assets/uploads');
define('AVATAR_DIR', __DIR__ . '/../assets/images/avatars');

// Gamification constants
define('XP_PER_MATERIAL', 50);
define('XP_PER_QUIZ_PASS', 100);
define('XP_PER_FORUM_POST', 10);
define('LEVEL_MULTIPLIER', 100); // Level 2 needs 200XP, Level 3 needs 300XP, etc.
