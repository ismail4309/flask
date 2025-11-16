<?php
// handlers/product_update.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("İzinsiz erişim.");
}

require_csrf_token();

// Form verilerini al
$id = (int)$_POST['id'];
$customer_id = (int)$_POST['customer_id'];
$model = trim($_POST['model']);
$serial_number = trim($_POST['serial_number']);
$install_date = !empty($_POST['install_date']) ? $_POST['install_date'] : null;
$warranty_end_date = !empty($_POST['warranty_end_date']) ? $_POST['warranty_end_date'] : null;

// Doğrulama
if ($id === 0 || $customer_id === 0 || empty($model) || empty($serial_number)) {
    $_SESSION['error_message'] = "Lütfen tüm zorunlu alanları doldurun.";
    header("Location: ../pages/urun_duzenle.php?id=" . $id);
    exit();
}

try {
    $pdo = get_pdo();
    $sql = "UPDATE products SET
                customer_id = :customer_id,
                model = :model,
                serial_number = :serial_number,
                install_date = :install_date,
                warranty_end_date = :warranty_end_date
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':customer_id' => $customer_id,
        ':model' => $model,
        ':serial_number' => $serial_number,
        ':install_date' => $install_date,
        ':warranty_end_date' => $warranty_end_date,
    ]);

    $_SESSION['success_message'] = "Ürün bilgileri başarıyla güncellendi.";
    header("Location: ../pages/urun_yonetimi.php");
    exit();

} catch (PDOException $e) {
    if ($e->getCode() == '23000') {
        $_SESSION['error_message'] = "Bu seri numarası başka bir ürüne ait.";
    } else {
        $_SESSION['error_message'] = "Veritabanı hatası: " . $e->getMessage();
    }
    header("Location: ../pages/urun_duzenle.php?id=" . $id);
    exit();
}
