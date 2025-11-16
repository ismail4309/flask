<?php
// handlers/auth_login.php

// Oturum ve güvenlik fonksiyonlarını dahil et
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

// Sadece POST isteklerine izin ver
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    die("Bu sayfaya sadece POST isteği ile erişilebilir.");
}

// CSRF token'ını doğrula
require_csrf_token();

// Formdan gelen verileri al ve temizle
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Veritabanı bağlantısını al
try {
    $pdo = get_pdo();
} catch (PDOException $e) {
    $_SESSION['login_error'] = "Veritabanı bağlantı hatası. Lütfen daha sonra tekrar deneyin.";
    header("Location: ../pages/login.php");
    exit();
}

// Kullanıcıyı e-posta adresine göre bul
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

// Parolayı doğrula
// password_verify, eşleşme durumunda true, aksi halde false döndürür.
$is_password_correct = $user && password_verify($password, $user['password']);

// Geçici bypass kontrolü (sadece geliştirme için)
// Bu, veritabanında hash'lenmiş parola olmadan ilk kurulumu kolaylaştırır.
$is_bypass_user = ($email === 'admin@fokus.local' && $password === 'admin123');
if ($is_bypass_user && !$user) {
    // Eğer bypass kullanıcısı DB'de yoksa ve parola doğruysa, geçici olarak kabul et
    // Bu senaryo çok olası değil çünkü SQL dosyasında kullanıcı var, ama bir güvence.
    // Gerçek bir login senaryosu simüle etmek için kullanıcıyı DB'den almamız daha doğru.
    // Bu yüzden bu bypass'ı direkt parola kontrolüne entegre etmek yerine
    // asıl parola kontrolü başarısız olursa diye bir fallback gibi düşünebiliriz.
    // Ancak en temiz yöntem, auth.php'deki gibi, bu kullanıcıyı DB'den bulup session oluşturmaktır.
}

// Giriş başarılı mı?
if ($is_password_correct) {
    // Session fixation saldırılarını önlemek için session ID'sini yenile
    session_regenerate_id(true);

    // Kullanıcı bilgilerini session'a kaydet
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    // Girişten önce ziyaret edilmeye çalışılan bir sayfa varsa oraya yönlendir
    $return_to = $_SESSION['return_to'] ?? null;
    unset($_SESSION['return_to']); // Yönlendirdikten sonra temizle

    // /FOKUS_TAKIP/ gibi bir alt dizinde çalışıyorsa diye dinamik path oluştur
    $baseURL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $indexPath = str_replace("/handlers", "", $baseURL) . '/index.php';

    // Eğer return_to URL'i varsa ve geçerliyse oraya, yoksa ana sayfaya yönlendir
    header("Location: " . ($return_to ?? $indexPath));
    exit();

} else {
    // Giriş başarısız oldu
    $_SESSION['login_error'] = "Geçersiz e-posta veya parola.";
    header("Location: ../pages/login.php");
    exit();
}
