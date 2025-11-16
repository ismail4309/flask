<?php
// handlers/customer_create.php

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
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$tax_number = trim($_POST['tax_number'] ?? '');

// Zorunlu alan kontrolü
if (empty($name)) {
    // Hata mesajını session'a kaydet ve formu geri yönlendir
    $_SESSION['form_error'] = "Müşteri adı zorunludur.";
    $_SESSION['form_data'] = $_POST; // Kullanıcının girdiği verileri kaybetmemek için
    header("Location: ../pages/musteri_ekle.php");
    exit();
}

// Veritabanına ekleme işlemi
try {
    $pdo = get_pdo();
    $sql = "INSERT INTO customers (name, email, phone, address, tax_number) VALUES (:name, :email, :phone, :address, :tax_number)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':email' => !empty($email) ? $email : null, // Boşsa NULL olarak kaydet
        ':phone' => !empty($phone) ? $phone : null,
        ':address' => !empty($address) ? $address : null,
        ':tax_number' => !empty($tax_number) ? $tax_number : null,
    ]);

    // Başarı mesajı (opsiyonel)
    $_SESSION['success_message'] = "Müşteri başarıyla eklendi.";

    // Müşteri listesi sayfasına yönlendir
    header("Location: ../pages/musteri_listesi.php");
    exit();

} catch (PDOException $e) {
    // Hata yönetimi
    // 23000 SQLSTATE kodu, genellikle unique constraint ihlallerini belirtir (örn: aynı email)
    if ($e->getCode() == '23000') {
        $_SESSION['form_error'] = "Bu e-posta adresi veya vergi numarası zaten kayıtlı.";
    } else {
        $_SESSION['form_error'] = "Bir veritabanı hatası oluştu: " . $e->getMessage();
    }

    // Hata durumunda, kullanıcının girdiği verileri kaybetmemek için session'a kaydet
    $_SESSION['form_data'] = $_POST;

    // Form sayfasına geri yönlendir
    header("Location: ../pages/musteri_ekle.php");
    exit();
}
