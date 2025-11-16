<?php
// includes/auth.php

// Oturumu güvenli ayarlarla başlat
function start_secure_session() {
    if (session_status() == PHP_SESSION_NONE) {
        $cookieParams = session_get_cookie_params();
        session_set_cookie_params([
            'lifetime' => $cookieParams['lifetime'],
            'path' => $cookieParams['path'],
            'domain' => $_SERVER['HTTP_HOST'],
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_name('FOKUS_TAKIP_SESSION');
        session_start();
    }
}

// Güvenli oturumu başlat
start_secure_session();

// Veritabanı bağlantısını dahil et
require_once __DIR__ . '/../config/db.php';

/**
 * Kullanıcının giriş yapıp yapmadığını kontrol eder.
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Giriş yapmamış kullanıcıları login sayfasına yönlendirir.
 * Bu fonksiyon, sadece giriş yapmış kullanıcıların erişebileceği sayfalarda çağrılmalıdır.
 */
function require_login() {
    if (!is_logged_in()) {
        // Geçici bypass: Eğer kullanıcı admin@fokus.local ise, otomatik giriş yap
        // Not: Bu sadece geliştirme ve ilk kurulum için geçici bir çözümdür.
        // Üretim ortamında kesinlikle kaldırılmalıdır.
        if (isset($_POST['email']) && $_POST['email'] === 'admin@fokus.local' && isset($_POST['password']) && $_POST['password'] === 'admin123') {
            try {
                $pdo = get_pdo();
                $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute(['admin@fokus.local']);
                $user = $stmt->fetch();
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    return; // Yönlendirmeden devam et
                }
            } catch (PDOException $e) {
                // Veritabanı hatası durumunda bypass çalışmaz
            }
        }

        // Mevcut URL'yi kaydet, böylece başarılı girişten sonra geri dönebilir
        $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];

        // /FOKUS_TAKIP/ gibi bir alt dizinde çalışıyorsa diye dinamik path oluştur
        $baseURL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $loginPath = $baseURL . '/pages/login.php';

        header("Location: " . $loginPath);
        exit();
    }
}

/**
 * Mevcut giriş yapmış kullanıcının bilgilerini döndürür.
 * @return array|null
 */
function get_current_user() {
    if (!is_logged_in()) {
        return null;
    }

    try {
        $pdo = get_pdo();
        $stmt = $pdo->prepare("SELECT id, username, email FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        // Hata durumunda null döndür
        error_log("Kullanıcı bilgisi alınamadı: " . $e->getMessage());
        return null;
    }
}

/**
 * Mevcut kullanıcının belirtilen role sahip olup olmadığını kontrol eder.
 * @param string $roleName Kontrol edilecek rol adı (örn: 'Admin', 'Technician')
 * @return bool
 */
function has_role($roleName) {
    if (!is_logged_in()) {
        return false;
    }

    try {
        $pdo = get_pdo();
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM user_roles ur
            JOIN roles r ON ur.role_id = r.id
            WHERE ur.user_id = ? AND r.name = ?
        ");
        $stmt->execute([$_SESSION['user_id'], $roleName]);
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Rol kontrolü hatası: " . $e->getMessage());
        return false;
    }
}
