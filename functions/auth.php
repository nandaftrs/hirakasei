<?php
// functions/auth.php

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Silakan login terlebih dahulu.";
        header("Location: " . APP_URL . "/auth/login.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $_SESSION['error'] = "Akses ditolak. Anda bukan admin.";
        header("Location: " . APP_URL . "/user/dashboard.php");
        exit;
    }
}

function requireGuest() {
    if (isLoggedIn()) {
        if (isAdmin()) {
            header("Location: " . APP_URL . "/admin/dashboard.php");
        } else {
            header("Location: " . APP_URL . "/user/dashboard.php");
        }
        exit;
    }
}
