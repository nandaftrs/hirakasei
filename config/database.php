<?php
// config/database.php

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if ($host === 'localhost' || $host === '127.0.0.1') {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'hirakasei_lms');
} else {
    // INFO UNTUK USER: Ganti XXXXX dengan detail database dari InfinityFree Anda!
    define('DB_HOST', 'sqlXXX.infinityfree.com'); // e.g., sql302.infinityfree.com
    define('DB_USER', 'if0_XXXXXX');
    define('DB_PASS', 'XXXXXX');
    define('DB_NAME', 'if0_XXXXXX_hirakasei');
}

function getDB() {
    static $conn;
    
    if ($conn === null) {
        try {
            $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // Set timezone to WIB (Waktu Indonesia Barat)
            $conn->exec("SET time_zone = '+07:00'");
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    return $conn;
}
