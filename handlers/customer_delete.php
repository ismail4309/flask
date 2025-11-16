<?php
// handlers/customer_delete.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

// Sadece GET isteklerine izin ver (link ile silme)
// Form ile de yapılabilir, o zaman POST kontrolü eklenir.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    die("İzinsiz erişim.");
}

// CSRF token'ını URL'den doğrula
if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
    // CSRF token'ı uyuşmuyorsa işlemi durdur
    // Bu basit bir kontrol, normalde verify_csrf() fonksiyonunu kullanmak daha iyi
    // ama o POST için tasarlandı. Geçici olarak bu şekilde yapabiliriz.
    // Daha güvenli bir yöntem, silme işlemini bir form ve POST ile yapmaktır.
    die("Geçersiz güvenlik anahtarı.");
}

// Müşteri ID'sini al
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    $_SESSION['error_message'] = "Geçersiz müşteri ID'si.";
    header("Location: ../pages/musteri_listesi.php");
    exit();
}

// Veritabanından silme işlemi
try {
    $pdo = get_pdo();

    // İlişkili kayıtların silinmesi (eğer foreign key'lerde ON DELETE CASCADE ayarlı değilse)
    // Örnek:
    // $pdo->prepare("DELETE FROM products WHERE customer_id = ?")->execute([$id]);
    // $pdo->prepare("DELETE FROM tickets WHERE customer_id = ?")->execute([$id]);
    // Veritabanı şemasında ON DELETE CASCADE olduğu için bu adımlara gerek yok.

    $sql = "DELETE FROM customers WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    // Silme başarılı oldu mu kontrol et (etkilenen satır sayısı > 0)
    if ($stmt->rowCount() > 0) {
        $_SESSION['success_message'] = "Müşteri ve ilişkili tüm kayıtları başarıyla silindi.";
    } else {
        $_SESSION['error_message'] = "Müşteri bulunamadı veya silinemedi.";
    }

} catch (PDOException $e) {
    // Foreign key constraint hatası gibi durumları yakala
    $_SESSION['error_message'] = "Müşteri silinirken bir hata oluştu. Bu müşteriye bağlı kayıtlar olabilir. Hata: " . $e->getMessage();
}

// Müşteri listesi sayfasına geri yönlendir
header("Location: ../pages/musteri_listesi.php");
exit();
