<?php
// handlers/product_delete.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    die("İzinsiz erişim.");
}

if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
    die("Geçersiz güvenlik anahtarı.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id === 0) {
    $_SESSION['error_message'] = "Geçersiz ürün ID'si.";
    header("Location: ../pages/urun_yonetimi.php");
    exit();
}

try {
    $pdo = get_pdo();
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['success_message'] = "Ürün başarıyla silindi.";
    } else {
        $_SESSION['error_message'] = "Ürün bulunamadı veya silinemedi.";
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Ürün silinirken bir hata oluştu. Bu ürüne bağlı kayıtlar olabilir. Hata: " . $e->getMessage();
}

header("Location: ../pages/urun_yonetimi.php");
exit();
