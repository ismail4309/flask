<?php
$page_title = "Ayarlar";
require_once __DIR__ . '/../includes/drawer.php';
require_login();
if (!has_role('Admin')) die("Yetkisiz erişim.");

$pdo = get_pdo();

// Ayarları veritabanından çek
$settings_raw = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
$settings = [
    'company_name' => $settings_raw['company_name'] ?? 'Fokus Takip',
    'records_per_page' => $settings_raw['records_per_page'] ?? 25,
    'smtp_host' => $settings_raw['smtp_host'] ?? '',
    'smtp_port' => $settings_raw['smtp_port'] ?? 587,
    'smtp_user' => $settings_raw['smtp_user'] ?? '',
    'smtp_pass' => $settings_raw['smtp_pass'] ?? '',
    'smtp_secure' => $settings_raw['smtp_secure'] ?? 'tls',
];

// POST isteğini işle
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_token();

    // Gelen ayarları al
    $new_settings = [
        'company_name' => trim($_POST['company_name']),
        'records_per_page' => (int)$_POST['records_per_page'],
        'smtp_host' => trim($_POST['smtp_host']),
        'smtp_port' => (int)$_POST['smtp_port'],
        'smtp_user' => trim($_POST['smtp_user']),
        'smtp_pass' => trim($_POST['smtp_pass']), // Parola boş değilse güncelle
        'smtp_secure' => $_POST['smtp_secure'],
    ];

    // Parola alanı boş gönderildiyse mevcut parolayı koru
    if (empty($new_settings['smtp_pass'])) {
        $new_settings['smtp_pass'] = $settings['smtp_pass'];
    }

    try {
        $sql = "INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)
                ON DUPLICATE KEY UPDATE setting_value = :value";
        $stmt = $pdo->prepare($sql);

        foreach ($new_settings as $key => $value) {
            $stmt->execute([':key' => $key, ':value' => $value]);
        }
        $_SESSION['success_message'] = "Ayarlar başarıyla güncellendi.";
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Hata: " . $e->getMessage();
    }
    header("Location: ayarlar.php");
    exit();
}
?>

<div class="max-w-3xl mx-auto">
    <form method="POST" class="bg-white p-6 rounded-lg shadow-md">
        <?php csrf_input(); ?>

        <h2 class="text-2xl font-bold mb-6">Genel Ayarlar</h2>
        <div class="space-y-4">
            <div>
                <label for="company_name" class="block font-semibold">Firma Adı</label>
                <input type="text" name="company_name" value="<?= htmlspecialchars($settings['company_name']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
             <div>
                <label for="records_per_page" class="block font-semibold">Sayfa Başına Kayıt Sayısı</label>
                <input type="number" name="records_per_page" value="<?= $settings['records_per_page'] ?>" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
        </div>

        <hr class="my-8">

        <h2 class="text-2xl font-bold mb-6">SMTP E-posta Ayarları</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="smtp_host" class="block font-semibold">SMTP Host</label>
                <input type="text" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="smtp_port" class="block font-semibold">SMTP Port</label>
                <input type="number" name="smtp_port" value="<?= $settings['smtp_port'] ?>" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
             <div>
                <label for="smtp_user" class="block font-semibold">SMTP Kullanıcı Adı</label>
                <input type="text" name="smtp_user" value="<?= htmlspecialchars($settings['smtp_user']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
             <div>
                <label for="smtp_pass" class="block font-semibold">SMTP Parola</label>
                <input type="password" name="smtp_pass" placeholder="Değiştirmek için doldurun" class="w-full mt-1 border rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="smtp_secure" class="block font-semibold">Güvenlik</label>
                 <select name="smtp_secure" class="w-full mt-1 border rounded-lg px-3 py-2">
                    <option value="tls" <?= $settings['smtp_secure'] == 'tls' ? 'selected' : '' ?>>TLS</option>
                    <option value="ssl" <?= $settings['smtp_secure'] == 'ssl' ? 'selected' : '' ?>>SSL</option>
                    <option value="" <?= empty($settings['smtp_secure']) ? 'selected' : '' ?>>Yok</option>
                </select>
            </div>
        </div>

        <div class="mt-8 flex justify-between items-center">
            <a href="../handlers/send_test_email.php?csrf_token=<?= csrf_token() ?>" class="bg-gray-200 py-2 px-4 rounded-lg">Test Maili Gönder</a>
            <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg">Ayarları Kaydet</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
