<?php
// handlers/technician_delete.php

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

// CSRF token kontrolü
if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
    die("Geçersiz güvenlik anahtarı.");
}

$id = (int)$_GET['id'];

try {
    $pdo = get_pdo();
    $sql = "DELETE FROM technicians WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success_message'] = "Teknisyen başarıyla silindi.";
    } else {
        $_SESSION['error_message'] = "Teknisyen bulunamadı veya silinemedi.";
    }

} catch (PDOException $e) {
    // Genellikle, teknisyen başka bir tabloyla ilişkiliyse (ve ON DELETE SET NULL yoksa)
    // bu hata fırlatılır.
    $_SESSION['error_message'] = "Teknisyen silinirken bir hata oluştu. Bu teknisyene atanmış destek talepleri olabilir. Hata Kodu: " . $e->getCode();
}

header("Location: ../pages/teknisyen_yonetimi.php");
exit();
