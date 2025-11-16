<?php
// handlers/contract_update.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') die("İzinsiz erişim.");
require_csrf_token();

$id = (int)$_POST['id'];
$customer_id = (int)$_POST['customer_id'];
$product_id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
$title = trim($_POST['title']);
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$status = $_POST['status'];
$notes = trim($_POST['notes']);

if ($id === 0 || $customer_id === 0 || empty($title) || empty($start_date) || empty($end_date)) {
    $_SESSION['error_message'] = "Zorunlu alanlar boş bırakılamaz.";
    header("Location: ../pages/sozlesme_garanti_duzenle.php?id=" . $id);
    exit();
}

try {
    $pdo = get_pdo();
    $sql = "UPDATE contracts SET
                customer_id = ?,
                product_id = ?,
                title = ?,
                start_date = ?,
                end_date = ?,
                status = ?,
                notes = ?
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$customer_id, $product_id, $title, $start_date, $end_date, $status, $notes, $id]);

    $_SESSION['success_message'] = "Sözleşme başarıyla güncellendi.";
    header("Location: ../pages/sozlesme_garanti.php");

} catch (PDOException $e) {
    $_SESSION['error_message'] = "Hata: " . $e->getMessage();
    header("Location: ../pages/sozlesme_garanti_duzenle.php?id=" . $id);
}
exit();
