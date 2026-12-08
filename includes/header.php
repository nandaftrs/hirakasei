<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$base_path = $is_admin ? '../admin/' : '../user/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?><?= APP_NAME ?></title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        sakura: { 50: '#fff0f3', 100: '#ffe4e1', 200: '#ffb7b2', 300: '#ff9aae', 400: '#ff7b9c', 500: '#ff5c8a', 600: '#e64072' },
                        lavender: { 50: '#faf5ff', 100: '#f3e8ff', 500: '#a855f7' }
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8fafc;
        }
        .dark body {
            background-color: #0f172a;
            color: #f8fafc;
        }
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .dark .glass {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(255, 255, 255, 0.1);
        }
        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        @keyframes dash {
            to { stroke-dashoffset: 0; }
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden transition-colors duration-300">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Navbar -->
        <?php include 'navbar.php'; ?>
        
        <!-- Main Scrollable Area -->
        <main class="flex-1 overflow-y-auto p-4 pb-20 md:p-6 md:pb-10 lg:p-8 bg-gray-50 dark:bg-gray-900 transition-colors duration-300" style="scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">
