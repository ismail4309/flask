<?php
// handlers/customer_update.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

// Sadece POST isteklerine izin ver
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("İzinsiz erişim.");
}

// CSRF token'ını doğrula
require_csrf_token();

// Form verilerini al ve temizle
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$tax_number = trim($_POST['tax_number'] ?? '');

// Zorunlu alan kontrolü
if ($id === 0 || empty($name)) {
    $_SESSION['form_error'] = "Müşteri ID'si ve adı zorunludur.";
    header("Location: ../pages/musteri_duzenle.php?id=" . $id);
    exit();
}

// Veritabanında güncelleme işlemi
try {
    $pdo = get_pdo();
    $sql = "UPDATE customers SET
                name = :name,
                email = :email,
                phone = :phone,
                address = :address,
                tax_number = :tax_number
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id,
        ':name' => $name,
        ':email' => !empty($email) ? $email : null,
        ':phone' => !empty($phone) ? $phone : null,
        ':address' => !empty($address) ? $address : null,
        ':tax_number' => !empty($tax_number) ? $tax_number : null,
    ]);

    // Başarı mesajı
    $_SESSION['success_message'] = "Müşteri bilgileri başarıyla güncellendi.";

    // Müşteri listesi sayfasına yönlendir
    header("Location: ../pages/musteri_listesi.php");
    exit();

} catch (PDOException $e) {
    // Hata yönetimi
    if ($e->getCode() == '23000') {
        $_SESSION['form_error'] = "Bu e-posta adresi veya vergi numarası başka bir müşteriye ait.";
    } else {
        $_SESSION['form_error'] = "Bir veritabanı hatası oluştu: " . $e->getMessage();
    }

    // Hata durumunda düzenleme sayfasına geri yönlendir
    header("Location: ../pages/musteri_duzenle.php?id=" . $id);
    exit();
}
