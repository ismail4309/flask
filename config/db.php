<?php
// config/db.php

// Veritabanı bağlantı bilgilerini tanımla
const DB_HOST = 'localhost'; // Genellikle localhost veya 127.0.0.1
const DB_NAME = 'fokus_takip';
const DB_USER = 'root'; // Geliştirme ortamı için genellikle 'root'
const DB_PASS = ''; // Geliştirme ortamı için genellikle boş parola

// Tek bir PDO bağlantı örneği tutmak için
$pdo = null;

/**
 * PDO Veritabanı bağlantısı oluşturur ve döndürür.
 * Bağlantı zaten varsa, mevcut olanı tekrar kullanır (Singleton Pattern).
 *
 * @return PDO PDO bağlantı nesnesi
 * @throws PDOException Bağlantı hatası durumunda
 */
function get_pdo() {
    global $pdo;

    // Eğer bağlantı zaten kurulmamışsa, yeni bir bağlantı oluştur
    if ($pdo === null) {
        // DSN (Data Source Name) dizesini oluştur
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

        // PDO seçeneklerini ayarla
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Hataları exception olarak yakala
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Sonuçları associative array olarak al
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Gerçek prepared statement'lar kullan
        ];

        try {
            // Yeni PDO nesnesini oluştur
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Bağlantı hatası durumunda, hata mesajını göster ve script'i durdur
            // Not: Üretim ortamında bu kadar detaylı hata mesajı gösterilmemelidir.
            // Bunun yerine loglama yapılmalıdır.
            error_log("Veritabanı bağlantı hatası: " . $e->getMessage());
            die("Veritabanı bağlantısı kurulamadı. Lütfen daha sonra tekrar deneyin.");
        }
    }

    // Mevcut veya yeni oluşturulan PDO nesnesini döndür
    return $pdo;
}
