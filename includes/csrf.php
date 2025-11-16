<?php
// includes/csrf.php

// Oturumun başlatıldığından emin ol
if (session_status() == PHP_SESSION_NONE) {
    // Bu dosya auth.php'den sonra çağrılacağı için genelde oturum açık olur,
    // ama ne olur ne olmaz diye kontrol ekliyoruz.
    start_secure_session();
}

/**
 * Benzersiz bir CSRF token'ı oluşturur ve session'a kaydeder.
 * Eğer zaten bir token varsa, onu kullanır.
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        // Güçlü, rastgele bir token oluştur
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

/**
 * Formlarda kullanılmak üzere CSRF token'ını döndürür.
 * Eğer token yoksa, önce oluşturur.
 * @return string CSRF token
 */
function csrf_token() {
    generate_csrf_token();
    return $_SESSION['csrf_token'];
}

/**
 * Formlarda CSRF token'ını içeren bir hidden input alanı oluşturur.
 */
function csrf_input() {
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}


/**
 * Gönderilen CSRF token'ının session'daki ile eşleşip eşleşmediğini doğrular.
 * Genellikle POST, PUT, DELETE gibi istekleri işleyen handler'ların en başında çağrılmalıdır.
 *
 * @param string|null $token Formdan gelen token. Null ise, $_POST['csrf_token'] kullanılır.
 * @return bool Token geçerliyse true, değilse false.
 */
function verify_csrf($token = null) {
    if ($token === null) {
        // Formdan gelen token'ı al
        $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    }

    // Session'da token var mı ve gelen token boş değil mi kontrol et
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }

    // Zamanlama saldırılarına karşı güvenli karşılaştırma yap
    $is_valid = hash_equals($_SESSION['csrf_token'], $token);

    // Başarılı bir doğrulamadan sonra eski token'ı geçersiz kılmak ve yenisini oluşturmak
    // replay saldırılarını önler.
    if ($is_valid) {
        unset($_SESSION['csrf_token']); // Token'ı temizle
        generate_csrf_token(); // Bir sonraki istek için yenisini oluştur
    }

    return $is_valid;
}

/**
 * CSRF doğrulaması başarısız olursa, işlemi durdurur ve hata mesajı basar.
 *
 * @param string|null $token Formdan gelen token.
 */
function require_csrf_token($token = null) {
    if (!verify_csrf($token)) {
        // Hata durumunda işlemi durdur
        http_response_code(403); // Forbidden
        die("Geçersiz veya eksik güvenlik anahtarı (CSRF token). Lütfen formu tekrar gönderin.");
    }
}
