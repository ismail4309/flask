<?php
$page_title = "Teknisyen Yönetimi";
require_once __DIR__ . '/../includes/drawer.php';
require_login();

// Sadece Admin rolündeki kullanıcılar erişebilir
if (!has_role('Admin')) {
    die("Bu sayfaya erişim yetkiniz yok.");
}

$pdo = get_pdo();

// POST isteğini işle (Yeni teknisyen ekleme)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_technician'])) {
    require_csrf_token();
    $name = trim($_POST['name'] ?? '');
    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO technicians (name) VALUES (?)");
            $stmt->execute([$name]);
            $_SESSION['success_message'] = "Teknisyen başarıyla eklendi.";
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Teknisyen eklenirken bir hata oluştu: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Teknisyen adı boş olamaz.";
    }
    // Sayfanın yeniden yüklenmesiyle formu temizle
    header("Location: teknisyen_yonetimi.php");
    exit();
}

// Mevcut teknisyenleri listele
$technicians = $pdo->query("SELECT * FROM technicians ORDER BY name ASC")->fetchAll();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Sol Taraf: Yeni Teknisyen Ekle -->
    <div class="md:col-span-1">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Yeni Teknisyen Ekle</h2>
            <form action="teknisyen_yonetimi.php" method="POST">
                <?php csrf_input(); ?>
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Teknisyen Adı Soyadı</label>
                    <input type="text" id="name" name="name" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" name="add_technician" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg w-full">
                    Ekle
                </button>
            </form>
        </div>
    </div>

    <!-- Sağ Taraf: Mevcut Teknisyenler Listesi -->
    <div class="md:col-span-2">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Teknisyen Listesi</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-200 text-gray-600">
                        <tr>
                            <th class="py-3 px-6 text-left">İsim</th>
                            <th class="py-3 px-6 text-center">Durum</th>
                            <th class="py-3 px-6 text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <?php if (empty($technicians)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-4">Kayıtlı teknisyen bulunmamaktadır.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($technicians as $tech): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-left"><?= htmlspecialchars($tech['name']) ?></td>
                                <td class="py-3 px-6 text-center">
                                    <?php if ($tech['is_active']): ?>
                                        <span class="bg-green-200 text-green-800 py-1 px-3 rounded-full text-xs">Aktif</span>
                                    <?php else: ?>
                                        <span class="bg-red-200 text-red-800 py-1 px-3 rounded-full text-xs">Pasif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <a href="../handlers/technician_toggle_active.php?id=<?= $tech['id'] ?>&csrf_token=<?= csrf_token() ?>"
                                       class="text-sm py-1 px-2 rounded <?= $tech['is_active'] ? 'bg-yellow-500 text-white hover:bg-yellow-600' : 'bg-green-500 text-white hover:bg-green-600' ?>">
                                       <?= $tech['is_active'] ? 'Pasif Yap' : 'Aktif Yap' ?>
                                    </a>
                                    <a href="#"
                                       class="text-sm bg-red-500 text-white hover:bg-red-600 py-1 px-2 rounded ml-2"
                                       data-confirm-message="'<?= htmlspecialchars($tech['name']) ?>' adlı teknisyeni silmek istediğinizden emin misiniz?"
                                       data-confirm-url="../handlers/technician_delete.php?id=<?= $tech['id'] ?>&csrf_token=<?= csrf_token() ?>">
                                       Sil
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<?php
require_once __DIR__ . '/../includes/footer.php';
?>