<?php
// handlers/send_test_email.php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/notify.php';
require_login();
if (!has_role('Admin')) die("Yetkisiz erişim.");

// CSRF token kontrolü
if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
    die("Geçersiz güvenlik anahtarı.");
}

// Mevcut kullanıcının e-postasını al
$current_user = get_current_user();
if (!$current_user || empty($current_user['email'])) {
    $_SESSION['error_message'] = "Test e-postası göndermek için kullanıcı e-posta adresi tanımlı olmalıdır.";
    header("Location: ../pages/ayarlar.php");
    exit();
}

$to_email = $current_user['email'];
$subject = "Fokus Takip - Test E-postası";
$body = "Bu, Fokus Takip uygulamasından gönderilmiş bir test e-postasıdır.<br>Eğer bu mesajı alıyorsanız, SMTP ayarlarınız doğru şekilde yapılandırılmıştır.";

if (send_notification_email($to_email, $subject, $body)) {
    $_SESSION['success_message'] = "Test e-postası başarıyla " . htmlspecialchars($to_email) . " adresine gönderildi. (Simülasyon)";
} else {
    $_SESSION['error_message'] = "Test e-postası gönderilemedi. Lütfen SMTP ayarlarınızı ve hata loglarını kontrol edin.";
}

header("Location: ../pages/ayarlar.php");
exit();
