<?php
// handlers/customer_export_csv.php

require_once __DIR__ . '/../includes/auth.php';
require_login();

// Veritabanı bağlantısı
$pdo = get_pdo();

// Arama terimini al (musteri_listesi.php ile aynı mantık)
$search_term = $_GET['search'] ?? '';
$search_param = "%{$search_term}%";

// Müşteri verilerini getiren sorgu (sayfalama olmadan tamamı)
$sql = "SELECT id, name, email, phone, address, tax_number, created_at
        FROM customers
        WHERE name LIKE :search
           OR email LIKE :search
           OR phone LIKE :search
           OR tax_number LIKE :search
        ORDER BY name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':search' => $search_param]);
$customers = $stmt->fetchAll();

// CSV dosyası için HTTP başlıklarını ayarla
$filename = "musteri_listesi_" . date('Y-m-d') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// BOM (Byte Order Mark) ekleyerek Excel'in UTF-8'i doğru tanımasını sağla
echo "\xEF\xBB\xBF";

// Çıktı akışını aç
$output = fopen('php://output', 'w');

// CSV başlık satırını yaz
fputcsv($output, [
    'ID',
    'İsim',
    'E-posta',
    'Telefon',
    'Adres',
    'Vergi Numarası',
    'Oluşturulma Tarihi'
]);

// Veritabanından gelen her müşteri için bir satır yaz
foreach ($customers as $customer) {
    fputcsv($output, [
        $customer['id'],
        $customer['name'],
        $customer['email'],
        $customer['phone'],
        $customer['address'],
        $customer['tax_number'],
        $customer['created_at']
    ]);
}

// Çıktı akışını kapat
fclose($output);
exit();
