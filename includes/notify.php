<?php
// includes/notify.php

// PHPMailer kütüphanesinin autoload dosyasını dahil et
// Projenize PHPMailer'ı composer ile eklediğinizi varsayıyoruz:
// composer require phpmailer/phpmailer
// require_once __DIR__ . '/../vendor/autoload.php';

// Geçici olarak PHPMailer sınıflarını manuel olarak dahil edebiliriz (eğer dosyalar mevcutsa)
// Bu ideal bir yöntem değildir. Composer kullanmak en doğrusu.
// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;


/**
 * Bildirim e-postası gönderir.
 *
 * @param string $to_email Alıcı e-posta adresi
 * @param string $subject E-posta konusu
 * @param string $body E-posta içeriği (HTML olabilir)
 * @return bool Gönderim başarılıysa true, değilse false
 */
function send_notification_email($to_email, $subject, $body) {
    // Bu fonksiyonun çalışması için PHPMailer'ın projeye dahil edilmesi gerekir.
    // Şimdilik sadece bir iskelet oluşturuyoruz.

    try {
        $pdo = get_pdo();
        $settings_raw = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);

        /*
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $settings_raw['smtp_host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $settings_raw['smtp_user'];
        $mail->Password   = $settings_raw['smtp_pass'];
        $mail->SMTPSecure = $settings_raw['smtp_secure']; // 'tls' or 'ssl'
        $mail->Port       = (int)$settings_raw['smtp_port'];
        $mail->CharSet    = 'UTF-8';

        // Gönderen ve Alıcılar
        $mail->setFrom($settings_raw['smtp_user'], $settings_raw['company_name']);
        $mail->addAddress($to_email);

        // İçerik
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        */

        // PHPMailer olmadan simülasyon:
        // Gerçekte, yukarıdaki kod bloğu çalıştırılmalıdır.
        // Şimdilik her zaman başarılı olduğunu varsayalım.
        if (empty($settings_raw['smtp_host'])) {
             error_log("SMTP ayarları yapılmadığı için test maili gönderilemedi.");
             return false;
        }
        error_log("E-posta gönderildi (Simülasyon): Kime=$to_email, Konu=$subject");
        return true;


    } catch (Exception $e) {
        // Hataları logla
        error_log("PHPMailer Hatası: {$e->getMessage()}");
        return false;
    }
}
