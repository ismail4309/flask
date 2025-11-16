<?php
// handlers/technician_toggle_active.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

if (!has_role('Admin')) {
    die("Yetkisiz erişim.");
}

// Güvenlik kontrolleri
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !isset($_GET['id'])) {
    header("Location: ../pages/teknisyen_yonetimi.php");
    exit();
}

// CSRF token kontrolü (GET için basit)
if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
    die("Geçersiz güvenlik anahtarı.");
}

$id = (int)$_GET['id'];

try {
    $pdo = get_pdo();

    // Mevcut durumu tersine çevir
    // SQL'de direkt `is_active = NOT is_active` kullanımı daha verimlidir.
    $sql = "UPDATE technicians SET is_active = NOT is_active WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success_message'] = "Teknisyen durumu başarıyla güncellendi.";
    } else {
        $_SESSION['error_message'] = "Teknisyen bulunamadı veya durum güncellenemedi.";
    }

} catch (PDOException $e) {
    $_SESSION['error_message'] = "Veritabanı hatası: " . $e->getMessage();
}

header("Location: ../pages/teknisyen_yonetimi.php");
exit();
