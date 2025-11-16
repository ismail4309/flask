<?php
// handlers/ticket_update.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("İzinsiz erişim.");
}

require_csrf_token();

// Form verilerini al
$id = (int)($_POST['id'] ?? 0);
$product_id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
$technician_id = !empty($_POST['technician_id']) ? (int)$_POST['technician_id'] : null;
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$status = $_POST['status'] ?? 'Açık';
$priority = $_POST['priority'] ?? 'Orta';
$appointment_date = !empty($_POST['appointment_date']) ? $_POST['appointment_date'] : null;

// Doğrulama
if ($id === 0 || empty($title) || empty($description)) {
    $_SESSION['form_error'] = "Talep ID, Başlık ve Açıklama zorunludur.";
    header("Location: ../pages/talep_duzenle.php?id=" . $id);
    exit();
}

// Mantıksal kontrol: Eğer teknisyen atanmışsa ve durum hala 'Açık' ise, 'Atandı' yap.
if ($technician_id !== null && $status === 'Açık') {
    $status = 'Atandı';
}

try {
    $pdo = get_pdo();
    $sql = "UPDATE tickets SET
                product_id = :product_id,
                technician_id = :technician_id,
                title = :title,
                description = :description,
                status = :status,
                priority = :priority,
                appointment_date = :appointment_date
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':product_id' => $product_id,
        ':technician_id' => $technician_id,
        ':title' => $title,
        ':description' => $description,
        ':status' => $status,
        ':priority' => $priority,
        ':appointment_date' => $appointment_date,
    ]);

    $_SESSION['success_message'] = "Destek talebi başarıyla güncellendi.";
    header("Location: ../pages/talep_listesi.php");
    exit();

} catch (PDOException $e) {
    $_SESSION['form_error'] = "Veritabanı hatası: " . $e->getMessage();
    header("Location: ../pages/talep_duzenle.php?id=" . $id);
    exit();
}
