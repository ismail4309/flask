<?php
// handlers/auth_logout.php

// Oturumun başlatıldığından emin ol
// Bu, session değişkenlerine erişip onları temizleyebilmemiz için gereklidir.
if (session_status() == PHP_SESSION_NONE) {
    // auth.php'deki güvenli ayarları kullanmak en iyisi
    require_once __DIR__ . '/../includes/auth.php';
}

// 1. Tüm session değişkenlerini temizle
$_SESSION = [];

// 2. Session çerezini sil
// Bu, session'ı tamamen yok etmeye yardımcı olur, sadece session verisini değil.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Son olarak, session'ı yok et
session_destroy();

// Kullanıcıyı giriş sayfasına yönlendir
// /FOKUS_TAKIP/ gibi bir alt dizinde çalışıyorsa diye dinamik path oluştur
$baseURL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$loginPath = str_replace("/handlers", "", $baseURL) . '/pages/login.php';

header("Location: " . $loginPath);
exit();
