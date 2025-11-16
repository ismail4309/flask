<?php
// handlers/ticket_create.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("İzinsiz erişim.");
}

require_csrf_token();

// Form verilerini al
$customer_id = (int)($_POST['customer_id'] ?? 0);
$product_id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
$technician_id = !empty($_POST['technician_id']) ? (int)$_POST['technician_id'] : null;
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$priority = $_POST['priority'] ?? 'Orta';
$appointment_date = !empty($_POST['appointment_date']) ? $_POST['appointment_date'] : null;

// Durumu belirle: teknisyen atandıysa 'Atandı', değilse 'Açık'
$status = ($technician_id !== null) ? 'Atandı' : 'Açık';

// Zorunlu alan kontrolü
if ($customer_id === 0 || empty($title) || empty($description)) {
    $_SESSION['form_error'] = "Müşteri, Talep Başlığı ve Açıklama alanları zorunludur.";
    $_SESSION['form_data'] = $_POST;
    header("Location: ../pages/talep_olustur.php");
    exit();
}

try {
    $pdo = get_pdo();
    $sql = "INSERT INTO tickets (customer_id, product_id, technician_id, title, description, status, priority, appointment_date)
            VALUES (:customer_id, :product_id, :technician_id, :title, :description, :status, :priority, :appointment_date)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':customer_id' => $customer_id,
        ':product_id' => $product_id,
        ':technician_id' => $technician_id,
        ':title' => $title,
        ':description' => $description,
        ':status' => $status,
        ':priority' => $priority,
        ':appointment_date' => $appointment_date,
    ]);

    $_SESSION['success_message'] = "Destek talebi başarıyla oluşturuldu.";
    header("Location: ../pages/talep_listesi.php");
    exit();

} catch (PDOException $e) {
    $_SESSION['form_error'] = "Veritabanı hatası: " . $e->getMessage();
    $_SESSION['form_data'] = $_POST;
    header("Location: ../pages/talep_olustur.php");
    exit();
}
