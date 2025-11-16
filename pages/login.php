<?php
// pages/login.php

// Oturum ve CSRF fonksiyonlarını dahil et
// Bu, session'ı başlatacak ve hata mesajlarını almamızı sağlayacak
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

// Eğer kullanıcı zaten giriş yapmışsa, dashboard'a yönlendir
if (is_logged_in()) {
    $baseURL = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $dashboardPath = str_replace("/pages", "", $baseURL) . '/pages/dashboard.php';
    header("Location: " . $dashboardPath);
    exit();
}

// CSRF token'ı oluştur
generate_csrf_token();

// Hata mesajını session'dan al (varsa)
$error_message = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']); // Mesajı gösterdikten sonra temizle

// Şirket adını al
try {
    $pdo = get_pdo();
    $stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'company_name'");
    $company_name = $stmt->fetchColumn();
} catch (PDOException $e) {
    $company_name = 'Fokus Takip';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - <?= htmlspecialchars($company_name) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-md">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($company_name) ?></h1>
            <p class="text-gray-600">Lütfen giriş yapın</p>
        </div>

        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?= htmlspecialchars($error_message) ?></span>
            </div>
        <?php endif; ?>

        <form action="../handlers/auth_login.php" method="POST">
            <?php csrf_input(); ?>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">E-posta Adresi</label>
                <input type="email" id="email" name="email" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                       placeholder="admin@fokus.local">
            </div>
            <div class="mb-6">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Parola</label>
                <input type="password" id="password" name="password" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline"
                       placeholder="admin123">
            </div>
            <div class="flex items-center justify-between">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                    Giriş Yap
                </button>
            </div>
        </form>
    </div>

</body>
</html>
