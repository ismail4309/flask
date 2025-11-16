<?php
// handlers/stock_movement_create.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("İzinsiz erişim.");
}
require_csrf_token();

// Form verileri
$item_id = (int)$_POST['item_id'];
$type = $_POST['type'];
$quantity = (int)$_POST['quantity'];
$customer_id = !empty($_POST['customer_id']) ? (int)$_POST['customer_id'] : null;
$notes = trim($_POST['notes']);

// Doğrulama
if ($item_id === 0 || empty($type) || $quantity <= 0) {
    $_SESSION['error_message'] = "Geçersiz form verileri.";
    header("Location: ../pages/stok_hareket_ekle.php?item_id=" . $item_id);
    exit();
}

$pdo = get_pdo();
$pdo->beginTransaction();

try {
    // 1. Stok hareketini kaydet
    $sql_move = "INSERT INTO stock_movements (catalog_item_id, type, quantity, customer_id, notes)
                 VALUES (:item_id, :type, :quantity, :customer_id, :notes)";
    $stmt_move = $pdo->prepare($sql_move);
    $stmt_move->execute([
        ':item_id' => $item_id,
        ':type' => $type,
        ':quantity' => $quantity,
        ':customer_id' => $customer_id,
        ':notes' => $notes,
    ]);

    // 2. Stok seviyesini güncelle
    $update_sql = "";
    switch ($type) {
        case 'Giriş':
        case 'İade':
            $update_sql = "UPDATE stock_levels SET quantity = quantity + :quantity WHERE catalog_item_id = :item_id";
            break;
        case 'Satış/Çıkış':
            // Yeterli stok var mı kontrol et
            $current_stock = $pdo->query("SELECT quantity FROM stock_levels WHERE catalog_item_id = $item_id")->fetchColumn();
            if ($current_stock < $quantity) {
                throw new Exception("Yetersiz stok! Mevcut miktar: $current_stock");
            }
            $update_sql = "UPDATE stock_levels SET quantity = quantity - :quantity WHERE catalog_item_id = :item_id";
            break;
        case 'Düzeltme':
            // Miktarı direkt olarak ayarla
            $update_sql = "UPDATE stock_levels SET quantity = :quantity WHERE catalog_item_id = :item_id";
            break;
    }

    if (!empty($update_sql)) {
        $stmt_update = $pdo->prepare($update_sql);
        $stmt_update->execute([':quantity' => $quantity, ':item_id' => $item_id]);
    }

    $pdo->commit();
    $_SESSION['success_message'] = "Stok hareketi başarıyla kaydedildi.";
    header("Location: ../pages/stok_yonetimi.php");

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['error_message'] = "İşlem başarısız: " . $e->getMessage();
    header("Location: ../pages/stok_hareket_ekle.php?item_id=" . $item_id);
}
exit();
