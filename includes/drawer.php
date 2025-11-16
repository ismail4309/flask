<?php
// includes/drawer.php

// Oturum ve güvenlik fonksiyonlarını dahil et
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';

// Giriş yapmamış kullanıcılar için bu sayfa yüklenmemeli,
// ancak her sayfada require_login() çağrıldığı için bu bir ek güvencedir.
if (!is_logged_in() && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    // login.php'de drawer olmamalı, bu yüzden bu kontrol önemli.
    // Eğer bir şekilde login olmayan biri buraya gelirse, tekrar yönlendir.
    $baseURL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    header("Location: " . $baseURL . '/pages/login.php');
    exit();
}

// Ayarlardan şirket adını al
try {
    $pdo = get_pdo();
    $stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'company_name'");
    $company_name = $stmt->fetchColumn();
} catch (PDOException $e) {
    $company_name = 'Fokus Takip'; // Hata durumunda varsayılan isim
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Fokus Takip') . ' - ' . htmlspecialchars($company_name) ?></title>

    <!-- TailwindCSS from CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Modals CSS -->
    <link rel="stylesheet" href="../assets/modals.css">

    <style>
        /* Apply Inter font to the whole app */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Drawer transition */
        #drawer-menu {
            transition: transform 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Drawer Menu (Initially hidden) -->
    <div id="drawer-menu" class="fixed inset-0 bg-gray-800 bg-opacity-75 z-40 transform -translate-x-full md:hidden">
        <div class="relative w-64 h-full bg-white shadow-xl">
            <!-- Close Button -->
            <button id="close-drawer-btn" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="p-4">
                <h2 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($company_name) ?></h2>
            </div>
            <nav class="mt-4">
                <a href="../index.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Ana Sayfa</a>
                <a href="../pages/dashboard.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Dashboard</a>
                <a href="../pages/talep_listesi.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Talep Listesi</a>
                <a href="../pages/servis_takip.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Servis Takip</a>
                <a href="../pages/musteri_listesi.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Müşteri Listesi</a>
                <a href="../pages/urun_yonetimi.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Ürün Yönetimi</a>
                <a href="../pages/stok_yonetimi.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Stok Yönetimi</a>
                <a href="../pages/sozlesme_garanti.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Sözleşme & Garanti</a>
                <a href="../pages/raporlar.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Raporlar</a>
                <a href="../pages/ayarlar.php" class="block py-2 px-4 text-gray-700 hover:bg-gray-200">Ayarlar</a>
                <a href="../handlers/auth_logout.php" class="block py-2 px-4 text-red-600 hover:bg-red-100">Çıkış Yap</a>
            </nav>
        </div>
    </div>

    <div class="flex flex-col h-screen">
        <!-- Top Bar -->
        <header class="bg-white shadow-md z-30">
            <div class="container mx-auto px-4 py-3 flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <!-- Menu Button (Mobile) -->
                    <button id="open-drawer-btn" class="text-gray-600 md:hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <!-- Back Button -->
                    <button id="back-button" class="text-gray-600 hover:text-gray-800">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <!-- Page Title -->
                    <h1 class="text-xl font-semibold text-gray-800"><?= htmlspecialchars($page_title ?? 'Fokus Takip') ?></h1>
                </div>
                <!-- User Info could go here -->
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow p-4 md:p-6 lg:p-8 overflow-y-auto">
            <div class="container mx-auto">
                <!-- Content of the specific page will be injected here -->
